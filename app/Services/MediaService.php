<?php

namespace App\Services;

use App\Enums\MediaType;
use App\Jobs\GenerateMediaConversions;
use App\Models\Media;
use App\Support\SvgSanitizer;
use Illuminate\Http\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Laravel\Facades\Image;
use InvalidArgumentException;

/**
 * Menyimpan unggahan ke pustaka media. Jenis berkas ditentukan dari ISI berkas (finfo), bukan nama/ekstensi,
 * sehingga skrip yang disamarkan (mis. shell.php.jpg) ditolak. Varian WebP dibuat di antrian.
 */
class MediaService
{
    public function __construct(private SvgSanitizer $svg) {}

    /** Simpan berkas unggahan (UploadedFile atau path lokal) sebagai Media. */
    public function store(UploadedFile|string $file, array $meta = [], bool $allowSvg = false): Media
    {
        $source = $file instanceof UploadedFile ? $file->getRealPath() : $file;
        if (! is_string($source) || ! is_file($source)) {
            throw new InvalidArgumentException('Berkas tidak ditemukan.');
        }

        $mime = $this->detectMime($source);
        $size = filesize($source) ?: 0;
        $disk = config('media.disk');
        $dir = 'media/'.now()->format('Y/m');

        if ($mime === config('media.svg_mime')) {
            if (! $allowSvg) {
                throw new InvalidArgumentException('SVG hanya boleh untuk logo.');
            }
            $this->assertSize($size, config('media.max_image_kb'));
            $clean = $this->svg->sanitize((string) file_get_contents($source));
            $path = $dir.'/'.Str::uuid().'.svg';
            Storage::disk($disk)->put($path, $clean);

            return Media::query()->create([...$this->metaFields($meta), 'type' => MediaType::Image, 'disk' => $disk, 'path' => $path,
                'mime' => $mime, 'size' => strlen($clean)]);
        }

        if (in_array($mime, config('media.image_mimes'), true)) {
            $this->assertSize($size, config('media.max_image_kb'));
            try {
                $image = Image::decodePath($source);
            } catch (\Throwable) {
                throw new InvalidArgumentException('Gambar rusak atau tidak bisa dibaca.');
            }
            $path = $dir.'/'.Str::uuid().'.'.$this->extension($mime);
            Storage::disk($disk)->putFileAs(dirname($path), new File($source), basename($path));

            $media = Media::query()->create([...$this->metaFields($meta), 'type' => MediaType::Image, 'disk' => $disk, 'path' => $path,
                'mime' => $mime, 'size' => $size, 'width' => $image->width(), 'height' => $image->height()]);
            GenerateMediaConversions::dispatch($media->id);

            return $media;
        }

        if (in_array($mime, config('media.video_mimes'), true)) {
            $this->assertSize($size, config('media.max_video_kb'));
            $path = $dir.'/'.Str::uuid().'.'.$this->extension($mime);
            Storage::disk($disk)->putFileAs(dirname($path), new File($source), basename($path));

            return Media::query()->create([...$this->metaFields($meta), 'type' => MediaType::Video, 'disk' => $disk, 'path' => $path,
                'mime' => $mime, 'size' => $size]);
        }

        throw new InvalidArgumentException('Jenis berkas tidak didukung. Gunakan JPG, PNG, WebP, MP4, atau WebM.');
    }

    /** Buat Media embed dari URL YouTube/Vimeo. */
    public function fromEmbedUrl(string $url, array $meta = []): Media
    {
        $embed = $this->parseEmbed($url);
        if (! $embed) {
            throw new InvalidArgumentException('URL harus tautan video YouTube atau Vimeo.');
        }

        return Media::query()->create([...$this->metaFields($meta), 'type' => MediaType::Embed, 'disk' => config('media.disk'), ...$embed]);
    }

    /**
     * Uraikan URL YouTube/Vimeo menjadi URL player + thumbnail. YouTube memakai domain youtube-nocookie.com
     * (tanpa cookie pelacak sampai video diputar).
     *
     * @return array{embed_provider: string, embed_id: string, embed_url: string, thumbnail_url: ?string}|null
     */
    public function parseEmbed(string $url): ?array
    {
        $url = trim($url);
        if (preg_match('~^(?:https?://)?(?:www\.|m\.)?(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtube-nocookie\.com/embed/|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return [
                'embed_provider' => 'youtube',
                'embed_id' => $m[1],
                'embed_url' => 'https://www.youtube-nocookie.com/embed/'.$m[1],
                'thumbnail_url' => 'https://i.ytimg.com/vi/'.$m[1].'/hqdefault.jpg',
            ];
        }
        if (preg_match('~^(?:https?://)?(?:www\.|player\.)?vimeo\.com/(?:video/|channels/[\w-]+/|groups/[\w-]+/videos/)?(\d{6,12})(?:[/?#]|$)~', $url, $m)) {
            return [
                'embed_provider' => 'vimeo',
                'embed_id' => $m[1],
                'embed_url' => 'https://player.vimeo.com/video/'.$m[1].'?dnt=1',
                'thumbnail_url' => null,
            ];
        }

        return null;
    }

    /** Buat varian WebP 400/800/1600 px (tidak memperbesar gambar kecil). Dipanggil dari antrian. */
    public function generateConversions(Media $media): void
    {
        if (! $media->isImage() || $media->isSvg() || ! $media->path) {
            return;
        }

        $disk = Storage::disk($media->disk);
        $source = $disk->path($media->path);
        if (! is_file($source)) {
            return;
        }

        // Kunci = lebar sebenarnya, agar srcset jujur. Gambar kecil tidak diperbesar.
        $conversions = [];
        $width = $media->width ?: Image::decodePath($source)->width();
        $disk->makeDirectory('media/conv');
        foreach (array_unique(array_map(fn ($s) => min($s, $width), Media::SIZES)) as $size) {
            $target = 'media/conv/'.$media->id.'-'.$size.'.webp';
            Image::decodePath($source)->scaleDown(width: $size)
                ->encode(new WebpEncoder(quality: config('media.webp_quality')))
                ->save($disk->path($target));
            $conversions[$size] = $target;
        }

        ksort($conversions);
        $media->forceFill(['conversions' => $conversions])->saveQuietly();
    }

    public function detectMime(string $path): string
    {
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path) ?: 'application/octet-stream';
        if (in_array($mime, ['text/xml', 'application/xml', 'text/plain', 'image/svg'], true)) {
            $head = (string) file_get_contents($path, false, null, 0, 2048);
            if (preg_match('/<svg[\s>]/i', $head) && ! preg_match('/<\?php/i', $head)) {
                return 'image/svg+xml';
            }
        }

        return $mime;
    }

    private function assertSize(int $bytes, int $maxKb): void
    {
        if ($bytes > $maxKb * 1024) {
            throw new InvalidArgumentException('Ukuran berkas melebihi batas '.round($maxKb / 1024).' MB.');
        }
    }

    private function extension(string $mime): string
    {
        return match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'video/mp4' => 'mp4',
            'video/webm' => 'webm',
            default => 'bin',
        };
    }

    private function metaFields(array $meta): array
    {
        return array_intersect_key($meta, array_flip(['title', 'alt', 'caption', 'poster_id', 'duration', 'uploaded_by']));
    }
}

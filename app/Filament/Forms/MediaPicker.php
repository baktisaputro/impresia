<?php

namespace App\Filament\Forms;

use App\Enums\MediaType;
use App\Models\Media;
use App\Services\MediaService;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Exceptions\Halt;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

/**
 * Satu field untuk semua slot media: pilih dari pustaka, unggah berkas baru, atau tempel URL YouTube/Vimeo.
 * Menyimpan id Media ke kolom yang diberikan.
 */
class MediaPicker
{
    /** @param 'any'|'image'|'video' $accept image = hanya gambar; video = video unggahan atau embed; any = semua. */
    public static function make(string $name, string $accept = 'any', bool $allowSvg = false): Select
    {
        return Select::make($name)
            ->searchable()
            ->native(false)
            ->allowHtml()
            ->placeholder('Pilih dari pustaka media')
            ->options(fn () => self::query($accept)->latest()->limit(30)->get()->mapWithKeys(fn (Media $m) => [$m->id => self::label($m)])->all())
            ->getSearchResultsUsing(fn (string $search) => self::query($accept)
                ->where(fn (Builder $q) => $q->where('title', 'like', "%{$search}%")->orWhere('alt', 'like', "%{$search}%"))
                ->latest()->limit(30)->get()->mapWithKeys(fn (Media $m) => [$m->id => self::label($m)])->all())
            ->getOptionLabelUsing(fn ($value) => ($m = Media::query()->find($value)) ? self::label($m) : null)
            ->helperText(match ($accept) {
                'image' => 'Gambar JPG, PNG, atau WebP'.($allowSvg ? ' (SVG untuk logo)' : '').'. Klik + untuk mengunggah baru.',
                'video' => 'Video MP4/WebM atau tautan YouTube/Vimeo. Klik + untuk menambah.',
                default => 'Gambar, video, atau tautan YouTube/Vimeo. Klik + untuk menambah.',
            })
            ->createOptionModalHeading('Tambah media')
            ->createOptionForm(self::createForm($accept, $allowSvg))
            ->createOptionUsing(fn (array $data) => self::create($data, $allowSvg));
    }

    /** @return array<int, Component|Field> */
    public static function createForm(string $accept = 'any', bool $allowSvg = false, bool $multiple = false): array
    {
        $mimes = match ($accept) {
            'image' => [...config('media.image_mimes'), ...($allowSvg ? [config('media.svg_mime')] : [])],
            'video' => config('media.video_mimes'),
            default => [...config('media.image_mimes'), ...config('media.video_mimes')],
        };
        $isUpload = fn (Get $get) => $get('source') !== 'embed';

        return array_values(array_filter([
            $accept === 'image' ? null : Radio::make('source')->label('Sumber')->inline()->live()->default('upload')
                ->options(['upload' => 'Unggah berkas', 'embed' => 'Tautan YouTube/Vimeo']),
            FileUpload::make('file')->label($multiple ? 'Berkas (boleh lebih dari satu)' : 'Berkas')
                ->disk('local')->directory('media-uploads')->visibility('private')
                ->multiple($multiple)->maxParallelUploads(2)
                ->acceptedFileTypes($mimes)
                ->maxSize(max(config('media.max_image_kb'), $accept === 'image' ? 0 : config('media.max_video_kb')))
                ->visible($isUpload)->required($isUpload),
            TextInput::make('url')->label('URL video')->url()->placeholder('https://www.youtube.com/watch?v=...')
                ->visible(fn (Get $get) => $get('source') === 'embed')->required(fn (Get $get) => $get('source') === 'embed')
                ->rule(fn () => function (string $attribute, $value, \Closure $fail) {
                    if ($value && ! app(MediaService::class)->parseEmbed($value)) {
                        $fail('Gunakan tautan video YouTube atau Vimeo.');
                    }
                }),
            TextInput::make('title')->label('Judul')->maxLength(255),
            TextInput::make('alt')->label('Teks alternatif')->maxLength(255)
                ->helperText('Jelaskan isi gambar untuk pembaca layar dan mesin pencari, mis. "Kru merekam wawancara di kantor Dinas".')
                ->visible($isUpload)->required($isUpload),
        ]));
    }

    /** Buat Media dari data form tambah; dipakai juga oleh halaman unggah di pustaka. */
    public static function create(array $data, bool $allowSvg = false): int
    {
        $service = app(MediaService::class);
        $meta = ['title' => $data['title'] ?? null, 'alt' => $data['alt'] ?? null, 'uploaded_by' => auth()->id()];

        try {
            if (($data['source'] ?? 'upload') === 'embed') {
                return $service->fromEmbedUrl($data['url'], $meta)->id;
            }

            $ids = [];
            foreach ((array) $data['file'] as $path) {
                $ids[] = $service->store(Storage::disk('local')->path($path), $meta, $allowSvg)->id;
                Storage::disk('local')->delete($path);
            }

            return end($ids);
        } catch (InvalidArgumentException $e) {
            Notification::make()->danger()->title('Media gagal disimpan')->body($e->getMessage())->send();

            throw new Halt;
        }
    }

    private static function query(string $accept): Builder
    {
        return Media::query()->when($accept === 'image', fn (Builder $q) => $q->where('type', MediaType::Image))
            ->when($accept === 'video', fn (Builder $q) => $q->whereIn('type', [MediaType::Video, MediaType::Embed]));
    }

    public static function label(Media $media): string
    {
        $thumb = $media->previewUrl(400);
        $img = $thumb
            ? '<img src="'.e($thumb).'" alt="" style="width:48px;height:32px;object-fit:cover;border-radius:4px;flex:none">'
            : '<span style="width:48px;height:32px;border-radius:4px;background:#e2e8f0;flex:none"></span>';
        $name = $media->title ?: $media->alt ?: ($media->path ? basename($media->path) : $media->embed_url);

        return '<span style="display:flex;gap:.6rem;align-items:center">'.$img.'<span>'.e(str($name)->limit(60)).' <small style="opacity:.7">· '.e($media->type->label()).'</small></span></span>';
    }
}

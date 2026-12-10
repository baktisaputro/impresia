<?php

namespace App\Models;

use App\Enums\MediaType;
use App\Models\Concerns\LogsContentActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Satu model untuk semua slot media: gambar, video unggahan, atau embed YouTube/Vimeo.
 * Varian WebP (400/800/1600 px) dibuat di antrian dan disimpan di kolom conversions.
 */
class Media extends Model
{
    use HasFactory, LogsContentActivity;

    public const SIZES = [400, 800, 1600];

    protected $table = 'media';

    protected $fillable = [
        'type', 'title', 'disk', 'path', 'embed_url', 'embed_provider', 'embed_id', 'thumbnail_url', 'poster_id',
        'mime', 'size', 'width', 'height', 'duration', 'alt', 'caption', 'conversions', 'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'type' => MediaType::class,
            'conversions' => 'array',
            'size' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
            'duration' => 'integer',
        ];
    }

    /**
     * Kolom yang menunjuk ke media, untuk "lihat pemakaian" dan pencegahan hapus.
     *
     * @var array<string, array<int, string>>
     */
    public const REFERENCES = [
        'media' => ['poster_id'],
        'pages' => ['og_image_id'],
        'sections' => ['media_id'],
        'section_items' => ['media_id'],
        'clients' => ['logo_media_id'],
        'projects' => ['cover_media_id', 'main_media_id', 'og_image_id'],
        'project_media' => ['media_id'],
        'progress_updates' => ['media_id'],
        'services' => ['media_id'],
        'testimonials' => ['photo_media_id'],
    ];

    public function poster(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'poster_id');
    }

    public function isImage(): bool
    {
        return $this->type === MediaType::Image;
    }

    public function isVideo(): bool
    {
        return $this->type === MediaType::Video;
    }

    public function isEmbed(): bool
    {
        return $this->type === MediaType::Embed;
    }

    public function isSvg(): bool
    {
        return $this->mime === 'image/svg+xml';
    }

    /** URL berkas asli (gambar/video), atau URL player untuk embed. */
    public function url(): ?string
    {
        if ($this->isEmbed()) {
            return $this->embed_url;
        }

        return $this->path ? Storage::disk($this->disk)->url($this->path) : null;
    }

    /** URL varian WebP terdekat yang lebarnya >= $width, atau berkas asli bila belum ada varian. */
    public function urlFor(int $width = 800): ?string
    {
        $conv = $this->conversions ?? [];
        foreach (self::SIZES as $size) {
            if ($size >= $width && isset($conv[$size])) {
                return Storage::disk($this->disk)->url($conv[$size]);
            }
        }
        if ($conv) {
            return Storage::disk($this->disk)->url(end($conv));
        }

        return $this->url();
    }

    /** Atribut srcset dari varian WebP; kosong bila belum ada varian. */
    public function srcset(): string
    {
        return collect($this->conversions ?? [])
            ->map(fn (string $path, $size) => Storage::disk($this->disk)->url($path).' '.$size.'w')
            ->implode(', ');
    }

    /** Gambar pratinjau: poster untuk video/embed, gambar itu sendiri untuk image. */
    public function previewUrl(int $width = 800): ?string
    {
        if ($this->isImage()) {
            return $this->urlFor($width);
        }
        if ($this->poster) {
            return $this->poster->urlFor($width);
        }

        return $this->isEmbed() ? $this->thumbnail_url : null;
    }

    /** Rasio aspek untuk mencegah pergeseran tata letak (CLS). */
    public function aspectRatio(): string
    {
        if ($this->width && $this->height) {
            return $this->width.' / '.$this->height;
        }
        if ($this->poster?->width && $this->poster?->height) {
            return $this->poster->width.' / '.$this->poster->height;
        }

        return '16 / 9';
    }

    /** Durasi dalam format mm:ss untuk kartu video. */
    public function durationLabel(): ?string
    {
        if (! $this->duration) {
            return null;
        }

        return sprintf('%02d:%02d', intdiv($this->duration, 60), $this->duration % 60);
    }

    /**
     * Daftar tempat media ini dipakai: [['table' => 'projects', 'column' => 'cover_media_id', 'count' => 2], ...].
     *
     * @return array<int, array{table: string, column: string, count: int}>
     */
    public function usages(): array
    {
        $out = [];
        foreach (self::REFERENCES as $table => $columns) {
            foreach ($columns as $column) {
                $count = DB::table($table)->where($column, $this->id)->count();
                if ($count > 0) {
                    $out[] = ['table' => $table, 'column' => $column, 'count' => $count];
                }
            }
        }
        $keys = Setting::query()->whereIn('key', Setting::MEDIA_KEYS)->get()
            ->filter(fn (Setting $s) => (int) $s->value === $this->id)->pluck('key');
        if ($keys->isNotEmpty()) {
            $out[] = ['table' => 'settings', 'column' => $keys->implode(', '), 'count' => $keys->count()];
        }

        return $out;
    }

    public function isUsed(): bool
    {
        return $this->usages() !== [];
    }

    /** Label pemakaian yang mudah dibaca untuk admin. */
    public function usageLabel(): string
    {
        $names = [
            'media' => 'poster video', 'pages' => 'gambar OG halaman', 'sections' => 'section halaman', 'section_items' => 'item section',
            'clients' => 'logo klien', 'projects' => 'portofolio', 'project_media' => 'galeri portofolio',
            'progress_updates' => 'pembaruan progres', 'services' => 'layanan', 'testimonials' => 'foto testimoni', 'settings' => 'pengaturan situs',
        ];

        return collect($this->usages())->map(fn ($u) => ($names[$u['table']] ?? $u['table']).' ('.$u['count'].')')->implode(', ') ?: 'Belum dipakai';
    }

    /** Semua path berkas milik media ini (asli + varian), untuk dihapus dari disk. */
    public function allPaths(): array
    {
        return array_values(array_filter([$this->path, ...array_values($this->conversions ?? [])]));
    }

    protected static function booted(): void
    {
        static::deleted(function (Media $media) {
            if ($media->allPaths()) {
                Storage::disk($media->disk)->delete($media->allPaths());
            }
        });
    }
}

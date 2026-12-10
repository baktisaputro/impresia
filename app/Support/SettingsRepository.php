<?php

namespace App\Support;

use App\Models\Media;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/**
 * Pengaturan situs dari tabel settings, di-cache sebagai satu array. Cache dibersihkan otomatis saat Setting disimpan/dihapus.
 * Pemakaian: setting('contact.whatsapp'), setting('site.name', 'Impresia').
 */
class SettingsRepository
{
    public const CACHE_KEY = 'settings.all';

    /** @var array<string, mixed>|null */
    private ?array $loaded = null;

    /** @return array<string, mixed> */
    public function all(): array
    {
        if ($this->loaded !== null) {
            return $this->loaded;
        }

        try {
            return $this->loaded = Cache::rememberForever(self::CACHE_KEY, fn () => Setting::query()->pluck('value', 'key')->all());
        } catch (\Throwable) {
            // Sebelum migrasi (mis. saat instalasi awal) tabel belum ada.
            return $this->loaded = [];
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $value = $this->all()[$key] ?? null;

        return ($value === null || $value === '' || $value === []) ? $default : $value;
    }

    public function set(string $key, mixed $value): void
    {
        Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        $this->flush();
    }

    /** @param  array<string, mixed>  $values */
    public function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
        $this->flush();
    }

    public function flush(): void
    {
        $this->loaded = null;
        Cache::forget(self::CACHE_KEY);
    }

    /** Media dari pengaturan yang berisi ID media (logo, favicon, OG). */
    public function media(string $key): ?Media
    {
        $id = $this->get($key);

        return $id ? Media::query()->find($id) : null;
    }

    public function logoUrl(bool $onDark = false): string
    {
        $media = $this->media($onDark ? 'site.logo_dark' : 'site.logo') ?? ($onDark ? $this->media('site.logo') : null);

        return $media?->url() ?? asset($onDark ? 'images/brand/impresia-logo-horizontal-white.svg' : 'images/brand/impresia-logo-horizontal.svg');
    }

    public static function tableExists(): bool
    {
        try {
            return Schema::hasTable('settings');
        } catch (\Throwable) {
            return false;
        }
    }
}

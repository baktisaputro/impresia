<?php

namespace App\Models;

use App\Models\Concerns\LogsContentActivity;
use App\Support\SettingsRepository;
use Illuminate\Database\Eloquent\Model;

/** Pengaturan situs key/value (JSON). Dibaca lewat SettingsRepository / helper setting(). */
class Setting extends Model
{
    use LogsContentActivity;

    /** Kunci yang berisi ID media (dicek saat media akan dihapus). */
    public const MEDIA_KEYS = ['site.logo', 'site.logo_dark', 'site.favicon', 'seo.og_image'];

    protected $fillable = ['key', 'value'];

    protected function casts(): array
    {
        return ['value' => 'json'];
    }

    protected static function booted(): void
    {
        static::saved(fn () => app(SettingsRepository::class)->flush());
        static::deleted(fn () => app(SettingsRepository::class)->flush());
    }
}

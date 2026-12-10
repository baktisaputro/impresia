<?php

namespace App\Models;

use App\Models\Concerns\LogsContentActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/** Halaman publik = kumpulan section tetap (home, about, services, portfolio, contact, privacy). */
class Page extends Model
{
    use HasFactory, LogsContentActivity;

    protected $fillable = ['slug', 'title', 'meta_title', 'meta_description', 'og_image_id'];

    public function sections(): HasMany
    {
        return $this->hasMany(Section::class)->orderBy('sort_order')->orderBy('id');
    }

    public function ogImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'og_image_id');
    }

    public static function bySlug(string $slug): ?self
    {
        return static::query()->where('slug', $slug)->first();
    }

    /** Section yang tampil, di-key per `key`, beserta item yang tampil. */
    public function visibleSections(): Collection
    {
        return $this->sections()->visible()->with([
            'media.poster',
            'items' => fn ($q) => $q->visible()->ordered()->with('media.poster'),
        ])->get()->keyBy('key')->toBase();
    }
}

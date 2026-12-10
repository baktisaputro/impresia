<?php

namespace App\Models;

use App\Models\Concerns\HasVisibility;
use App\Models\Concerns\LogsContentActivity;
use App\Models\Concerns\SanitizesRichText;
use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Section extends Model
{
    use HasFactory, HasVisibility, LogsContentActivity, SanitizesRichText, Sortable;

    /** @var array<int, string> */
    protected array $richText = ['body'];

    protected $fillable = ['page_id', 'key', 'title', 'subtitle', 'body', 'buttons', 'media_id', 'settings', 'is_visible', 'sort_order'];

    protected function casts(): array
    {
        return ['buttons' => 'array', 'settings' => 'array', 'is_visible' => 'boolean'];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SectionItem::class);
    }

    public function setting(string $key, mixed $default = null): mixed
    {
        return data_get($this->settings, $key, $default);
    }

    /** Tombol yang lengkap (label + URL). */
    public function validButtons(): array
    {
        return array_values(array_filter($this->buttons ?? [], fn ($b) => filled($b['label'] ?? null) && filled($b['url'] ?? null)));
    }
}

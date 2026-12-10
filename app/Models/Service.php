<?php

namespace App\Models;

use App\Models\Concerns\HasVisibility;
use App\Models\Concerns\LogsContentActivity;
use App\Models\Concerns\SanitizesRichText;
use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    use HasFactory, HasVisibility, LogsContentActivity, SanitizesRichText, Sortable;

    /** @var array<int, string> */
    protected array $richText = ['body'];

    protected $fillable = ['name', 'slug', 'icon', 'summary', 'body', 'deliverables', 'media_id', 'category_id', 'is_visible', 'sort_order'];

    protected function casts(): array
    {
        return ['deliverables' => 'array', 'is_visible' => 'boolean'];
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\HasVisibility;
use App\Models\Concerns\LogsContentActivity;
use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SectionItem extends Model
{
    use HasFactory, HasVisibility, LogsContentActivity, Sortable;

    protected $fillable = ['section_id', 'title', 'description', 'icon', 'value', 'media_id', 'link', 'is_visible', 'sort_order'];

    protected function casts(): array
    {
        return ['is_visible' => 'boolean'];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }
}

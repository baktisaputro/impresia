<?php

namespace App\Models;

use App\Models\Concerns\HasVisibility;
use App\Models\Concerns\LogsContentActivity;
use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory, HasVisibility, LogsContentActivity, Sortable;

    protected $fillable = ['name', 'logo_media_id', 'url', 'is_visible', 'sort_order'];

    protected function casts(): array
    {
        return ['is_visible' => 'boolean'];
    }

    public function logo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'logo_media_id');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}

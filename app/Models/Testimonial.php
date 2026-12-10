<?php

namespace App\Models;

use App\Models\Concerns\HasVisibility;
use App\Models\Concerns\LogsContentActivity;
use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Hanya testimoni nyata yang sudah diizinkan klien untuk dipublikasikan. Section tidak tampil bila kosong. */
class Testimonial extends Model
{
    use HasFactory, HasVisibility, LogsContentActivity, Sortable;

    protected $fillable = ['name', 'position', 'company', 'photo_media_id', 'quote', 'rating', 'is_visible', 'sort_order'];

    protected function casts(): array
    {
        return ['is_visible' => 'boolean', 'rating' => 'integer'];
    }

    public function photo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'photo_media_id');
    }
}

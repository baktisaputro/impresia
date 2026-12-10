<?php

namespace App\Models;

use App\Models\Concerns\HasVisibility;
use App\Models\Concerns\LogsContentActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Log pembaruan progres proyek berjalan, tampil sebagai linimasa di detail proyek. */
class ProgressUpdate extends Model
{
    use HasVisibility, LogsContentActivity;

    protected $fillable = ['project_id', 'date', 'percent', 'note', 'media_id', 'is_visible'];

    protected function casts(): array
    {
        return ['date' => 'date', 'percent' => 'integer', 'is_visible' => 'boolean'];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }
}

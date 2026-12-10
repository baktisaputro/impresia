<?php

namespace App\Models;

use App\Enums\ProgressStage;
use App\Models\Concerns\LogsContentActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectProgress extends Model
{
    use LogsContentActivity;

    protected $table = 'project_progress';

    protected $fillable = ['project_id', 'percent', 'stage', 'started_at', 'target_at', 'hide_client', 'hide_percent'];

    protected function casts(): array
    {
        return [
            'stage' => ProgressStage::class,
            'percent' => 'integer',
            'started_at' => 'date',
            'target_at' => 'date',
            'hide_client' => 'boolean',
            'hide_percent' => 'boolean',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}

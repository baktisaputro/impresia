<?php

namespace App\Jobs;

use App\Models\Media;
use App\Services\MediaService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/** Membuat varian WebP satu gambar per job (hemat CPU/RAM di shared hosting). */
class GenerateMediaConversions implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 120;

    public function __construct(public int $mediaId) {}

    public function handle(MediaService $service): void
    {
        $media = Media::query()->find($this->mediaId);
        if ($media) {
            $service->generateConversions($media);
        }
    }
}

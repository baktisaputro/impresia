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
        // Foto kamera 24 MP butuh ~100 MB di GD saat di-resize; batas CLI hosting sering 128 MB.
        if ((int) ini_get('memory_limit') !== -1 && (int) ini_get('memory_limit') < 512) {
            @ini_set('memory_limit', '512M');
        }

        $media = Media::query()->find($this->mediaId);
        if ($media) {
            $service->generateConversions($media);
        }
    }
}

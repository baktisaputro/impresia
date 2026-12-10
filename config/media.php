<?php

/** Batas & jenis berkas pustaka media (PRD §4 Pustaka media). Nilai KB, bisa diubah lewat .env. */
return [
    'disk' => env('MEDIA_DISK', 'public'),
    'max_image_kb' => (int) env('MEDIA_MAX_IMAGE_KB', 10240),
    'max_video_kb' => (int) env('MEDIA_MAX_VIDEO_KB', 102400),
    'webp_quality' => 80,
    'image_mimes' => ['image/jpeg', 'image/png', 'image/webp'],
    'svg_mime' => 'image/svg+xml',
    'video_mimes' => ['video/mp4', 'video/webm'],
];

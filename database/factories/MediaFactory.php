<?php

namespace Database\Factories;

use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Media> */
class MediaFactory extends Factory
{
    protected $model = Media::class;

    public function definition(): array
    {
        return ['type' => 'image', 'title' => fake()->words(3, true), 'disk' => 'public', 'path' => 'media/'.Str::random(10).'.jpg',
            'mime' => 'image/jpeg', 'size' => 120000, 'width' => 1600, 'height' => 900, 'alt' => fake()->sentence(4)];
    }

    public function embed(string $id = 'dQw4w9WgXcQ'): static
    {
        return $this->state(fn () => ['type' => 'embed', 'path' => null, 'mime' => null, 'embed_provider' => 'youtube', 'embed_id' => $id,
            'embed_url' => 'https://www.youtube-nocookie.com/embed/'.$id, 'thumbnail_url' => 'https://i.ytimg.com/vi/'.$id.'/hqdefault.jpg']);
    }
}

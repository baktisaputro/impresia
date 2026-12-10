<?php

namespace Database\Factories;

use App\Models\Page;
use App\Models\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Section> */
class SectionFactory extends Factory
{
    protected $model = Section::class;

    public function definition(): array
    {
        return ['page_id' => Page::factory(), 'key' => fake()->unique()->slug(2), 'title' => fake()->sentence(3), 'is_visible' => true];
    }
}

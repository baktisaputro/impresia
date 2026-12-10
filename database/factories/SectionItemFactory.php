<?php

namespace Database\Factories;

use App\Models\Section;
use App\Models\SectionItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SectionItem> */
class SectionItemFactory extends Factory
{
    protected $model = SectionItem::class;

    public function definition(): array
    {
        return ['section_id' => Section::factory(), 'title' => fake()->words(2, true), 'description' => fake()->sentence(), 'is_visible' => true];
    }
}

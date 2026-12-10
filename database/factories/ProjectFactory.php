<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Project> */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return ['title' => rtrim($title, '.'), 'slug' => Str::slug($title), 'year' => 2024, 'summary' => fake()->sentence(),
            'status' => 'completed', 'is_visible' => true];
    }

    public function ongoing(int $percent = 40): static
    {
        return $this->state(fn () => ['status' => 'ongoing'])
            ->afterCreating(fn (Project $p) => $p->progress()->create(['percent' => $percent, 'stage' => 'production']));
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => 'draft']);
    }

    public function hidden(): static
    {
        return $this->state(fn () => ['is_visible' => false]);
    }
}

<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Status;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Status>
 */
class StatusFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'name' => fake()->unique()->word(),
            'category' => fake()->randomElement(Status::CATEGORIES),
            'position' => 0,
            'color' => fake()->safeHexColor(),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\IssueType;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<IssueType>
 */
class IssueTypeFactory extends Factory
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
            'icon' => null,
            'color' => fake()->safeHexColor(),
            'is_subtask' => false,
        ];
    }

    /**
     * Indicate that the issue type represents a subtask.
     */
    public function subtask(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_subtask' => true,
        ]);
    }
}

<?php

namespace Database\Factories;

use App\Models\Issue;
use App\Models\IssueType;
use App\Models\Project;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Issue>
 */
class IssueFactory extends Factory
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
            'number' => fake()->unique()->numberBetween(1, 1_000_000),
            'type_id' => IssueType::factory(),
            'status_id' => Status::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'priority' => fake()->randomElement(Issue::PRIORITIES),
            'reporter_id' => User::factory(),
            'assignee_id' => null,
            'parent_id' => null,
            'epic_id' => null,
            'story_points' => null,
            'due_date' => null,
            'rank' => fake()->randomFloat(10, 0, 1000),
        ];
    }
}

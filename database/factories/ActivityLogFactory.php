<?php

namespace Database\Factories;

use App\Models\ActivityLog;
use App\Models\Issue;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ActivityLog>
 */
class ActivityLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'issue_id' => Issue::factory(),
            'user_id' => User::factory(),
            'event' => fake()->randomElement(['created', 'updated', 'moved', 'commented']),
            'field' => null,
            'old_value' => null,
            'new_value' => null,
        ];
    }
}

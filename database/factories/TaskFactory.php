<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\Target;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    protected $model = Task::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'target_id' => null,
            'title' => fake()->sentence(rand(3, 8)),
            'status' => fake()->randomElement(['todo', 'in_progress', 'done']),
            'due_date' => fake()->optional(0.7)->futureDate(),
            'is_archived' => false,
        ];
    }

    /**
     * Indicate that the task belongs to a target.
     */
    public function withTarget(Target $target): static
    {
        return $this->state(fn (array $attributes) => [
            'target_id' => $target->id,
        ]);
    }

    /**
     * Indicate that the task is archived.
     */
    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_archived' => true,
        ]);
    }
}

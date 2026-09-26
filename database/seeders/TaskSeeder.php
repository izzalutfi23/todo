<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\Target;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed 10 dummy tasks.
     */
    public function run(): void
    {
        $user = User::first();

        $tasks = [
            [
                'user_id' => $user->id,
                'target_id' => null,
                'title' => 'Belajar Laravel dasar',
                'status' => 'in_progress',
                'due_date' => now()->addDays(3),
                'is_archived' => false,
            ],
            [
                'user_id' => $user->id,
                'target_id' => null,
                'title' => 'Buat API authentication dengan Sanctum',
                'status' => 'todo',
                'due_date' => now()->addDays(7),
                'is_archived' => false,
            ],
            [
                'user_id' => $user->id,
                'target_id' => null,
                'title' => 'Setup database migration untuk project baru',
                'status' => 'done',
                'due_date' => now()->subDays(2),
                'is_archived' => false,
            ],
            [
                'user_id' => $user->id,
                'target_id' => null,
                'title' => 'Implementasi queue job untuk email notification',
                'status' => 'todo',
                'due_date' => now()->addDays(10),
                'is_archived' => false,
            ],
            [
                'user_id' => $user->id,
                'target_id' => null,
                'title' => 'Review dan optimize query Eloquent',
                'status' => 'in_progress',
                'due_date' => now()->addDays(5),
                'is_archived' => false,
            ],
            [
                'user_id' => $user->id,
                'target_id' => null,
                'title' => 'Buat unit test untuk TaskController',
                'status' => 'todo',
                'due_date' => now()->addDays(14),
                'is_archived' => false,
            ],
            [
                'user_id' => $user->id,
                'target_id' => null,
                'title' => 'Deploy aplikasi ke production server',
                'status' => 'todo',
                'due_date' => now()->addDays(21),
                'is_archived' => false,
            ],
            [
                'user_id' => $user->id,
                'target_id' => null,
                'title' => 'Setup Redis untuk caching',
                'status' => 'done',
                'due_date' => now()->subDays(5),
                'is_archived' => false,
            ],
            [
                'user_id' => $user->id,
                'target_id' => null,
                'title' => 'Dokumentasi API endpoints',
                'status' => 'in_progress',
                'due_date' => now()->addDays(8),
                'is_archived' => false,
            ],
            [
                'user_id' => $user->id,
                'target_id' => null,
                'title' => 'Refactor controller dengan service pattern',
                'status' => 'todo',
                'due_date' => now()->addDays(12),
                'is_archived' => false,
            ],
        ];

        // Jika ada target, assign beberapa task ke target
        $target = Target::first();
        if ($target) {
            $tasks[1]['target_id'] = $target->id; // API auth
            $tasks[5]['target_id'] = $target->id; // Unit test
            $tasks[9]['target_id'] = $target->id; // Refactor
        }

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}

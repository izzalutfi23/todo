<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Target;
use App\Models\Task;
use App\Models\Note;
use Carbon\Carbon;

class StatisticsController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $monthStart = $today->copy()->startOfMonth();
        $lastMonthStart = $monthStart->copy()->subMonth();

        // Get user IDs
        $userIds = User::where('role', 'user')->pluck('id');

        // Users
        $totalUsers = User::where('role', 'user')->count();
        $newUsersThisMonth = User::where('role', 'user')->where('created_at', '>=', $monthStart)->count();
        $newUsersLastMonth = User::where('role', 'user')
            ->whereBetween('created_at', [$lastMonthStart, $monthStart])->count();

        if ($newUsersLastMonth > 0) {
            $usersGrowth = round((($newUsersThisMonth - $newUsersLastMonth) / $newUsersLastMonth) * 100, 1);
        } elseif ($newUsersThisMonth > 0) {
            $usersGrowth = 100;
        } else {
            $usersGrowth = 0;
        }

        // Targets
        $totalTargets = Target::whereIn('user_id', $userIds)->count();
        $completedTargets = Target::whereIn('user_id', $userIds)->where('status', 'completed')->count();
        $activeTargets = Target::whereIn('user_id', $userIds)->where('status', '!=', 'completed')->count();

        // Tasks
        $totalTasks = Task::whereIn('user_id', $userIds)->count();
        $completedTasks = Task::whereIn('user_id', $userIds)->where('status', 'done')->count();
        $overdueTasks = Task::whereIn('user_id', $userIds)
            ->where('status', '!=', 'done')
            ->where('due_date', '<', $today)->count();

        $tasksCreatedThisMonth = Task::whereIn('user_id', $userIds)
            ->where('created_at', '>=', $monthStart)->count();
        $tasksCreatedLastMonth = Task::whereIn('user_id', $userIds)
            ->whereBetween('created_at', [$lastMonthStart, $monthStart])->count();

        if ($tasksCreatedLastMonth > 0) {
            $tasksGrowth = round(($tasksCreatedThisMonth - $tasksCreatedLastMonth) / $tasksCreatedLastMonth * 100, 1);
        } elseif ($tasksCreatedThisMonth > 0) {
            $tasksGrowth = 100;
        } else {
            $tasksGrowth = 0;
        }

        // Notes
        $totalNotes = Note::whereIn('user_id', $userIds)->count();
        $pinnedNotes = Note::whereIn('user_id', $userIds)->where('is_pinned', true)->count();
        $archivedNotes = Note::whereIn('user_id', $userIds)->where('is_archived', true)->count();

        // Completion Rate
        if ($totalTasks > 0) {
            $completionRate = round($completedTasks / $totalTasks, 1);
        } else {
            $completionRate = 0;
        }

        // Daily Tasks (7 days)
        $dailyCreated = [];
        $dailyCompleted = [];
        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $days[] = $date->format('D');
            $dailyCreated[] = Task::whereIn('user_id', $userIds)
                ->whereDate('created_at', $date)->count();
            $dailyCompleted[] = Task::whereIn('user_id', $userIds)
                ->whereDate('updated_at', $date)
                ->where('status', 'done')->count();
        }

        // Weekly Tasks (4 weeks)
        $weeklyData = [];
        for ($i = 3; $i >= 0; $i--) {
            $weekStart = $today->copy()->subWeeks($i)->startOfWeek();
            $weekEnd = $today->copy()->subWeeks($i)->endOfWeek();
            $weeklyData[] = [
                'label' => 'Week ' . (4 - $i),
                'created' => Task::whereIn('user_id', $userIds)
                    ->whereBetween('created_at', [$weekStart, $weekEnd])->count(),
                'completed' => Task::whereIn('user_id', $userIds)
                    ->whereBetween('updated_at', [$weekStart, $weekEnd])
                    ->where('status', 'done')->count(),
            ];
        }

        // Top Users
        $topUsers = User::where('role', 'user')
            ->withCount([
                'targets as completed_targets_count' => function ($q) {
                    $q->where('status', 'completed');
                }
            ])
            ->orderBy('completed_targets_count', 'desc')
            ->limit(10)
            ->get(['id', 'name', 'email', 'photo']);

        return view('admin.pages.statistics.index', [
            'totalUsers' => $totalUsers,
            'newUsersThisMonth' => $newUsersThisMonth,
            'usersGrowth' => $usersGrowth,
            'totalTargets' => $totalTargets,
            'completedTargets' => $completedTargets,
            'activeTargets' => $activeTargets,
            'totalTasks' => $totalTasks,
            'completedTasks' => $completedTasks,
            'overdueTasks' => $overdueTasks,
            'tasksCreatedThisMonth' => $tasksCreatedThisMonth,
            'tasksGrowth' => $tasksGrowth,
            'totalNotes' => $totalNotes,
            'pinnedNotes' => $pinnedNotes,
            'archivedNotes' => $archivedNotes,
            'completionRate' => $completionRate,
            'dailyCreated' => $dailyCreated,
            'dailyCompleted' => $dailyCompleted,
            'days' => $days,
            'weeklyData' => $weeklyData,
            'topUsers' => $topUsers,
        ]);
    }
}

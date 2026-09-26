<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Target;
use App\Models\Task;
use App\Models\Note;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();
        $monthStart = $today->copy()->startOfMonth();
        $lastMonthStart = $monthStart->copy()->subMonth();

        // User IDs with role 'user' only
        $userIds = User::where('role', 'user')->pluck('id');

        // User Stats (role 'user' only)
        $totalUsers = User::where('role', 'user')->count();

        // Active Users - based on latest activity in activity_log (role 'user' only)
        $activeUsers = \DB::table('activity_log')
            ->whereIn('causer_id', $userIds)
            ->where('created_at', '>=', $today->copy()->subDays(30))
            ->distinct('causer_id')
            ->count('causer_id');

        $newUsersThisMonth = User::where('role', 'user')
            ->where('created_at', '>=', $monthStart)
            ->count();

        $newUsersLastMonth = User::where('role', 'user')
            ->whereBetween('created_at', [$lastMonthStart, $monthStart])
            ->count();

        // Content Stats (from users with role 'user' only)
        $totalTargets = Target::whereIn('user_id', $userIds)->count();
        $activeTargets = Target::whereIn('user_id', $userIds)
            ->where('status', '!=', 'completed')
            ->where('is_archived', false)
            ->count();
        $completedTargets = Target::whereIn('user_id', $userIds)
            ->where('status', 'completed')
            ->count();

        $totalTasks = Task::whereIn('user_id', $userIds)->count();
        $completedTasks = Task::whereIn('user_id', $userIds)
            ->where('status', 'done')
            ->count();
        $overdueTasks = Task::whereIn('user_id', $userIds)
            ->where('status', '!=', 'done')
            ->where('due_date', '<', $today)
            ->count();

        $totalNotes = Note::whereIn('user_id', $userIds)->count();
        $pinnedNotes = Note::whereIn('user_id', $userIds)
            ->where('is_pinned', true)
            ->count();
        $archivedNotes = Note::whereIn('user_id', $userIds)
            ->where('is_archived', true)
            ->count();

        // Completion Rate
        $completionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0;

        // Growth Stats
        $tasksCreatedThisMonth = Task::whereIn('user_id', $userIds)
            ->where('created_at', '>=', $monthStart)
            ->count();
        $tasksCreatedLastMonth = Task::whereIn('user_id', $userIds)
            ->whereBetween('created_at', [$lastMonthStart, $monthStart])
            ->count();

        // Users Growth
        $usersGrowth = $newUsersLastMonth > 0
            ? round((($newUsersThisMonth - $newUsersLastMonth) / $newUsersLastMonth) * 100, 1)
            : ($newUsersThisMonth > 0 ? 100 : 0);

        // Tasks Growth
        $tasksGrowth = $tasksCreatedLastMonth > 0
            ? round((($tasksCreatedThisMonth - $tasksCreatedLastMonth) / $tasksCreatedLastMonth) * 100, 1)
            : ($tasksCreatedThisMonth > 0 ? 100 : 0);

        // Top Users (role 'user' only, by completed targets)
        $topUsers = User::where('role', 'user')
            ->withCount([
                'targets as completed_targets_count' => function ($query) {
                    $query->where('status', 'completed');
                }
            ])
            ->withCount('targets')
            ->withCount('notes')
            ->orderBy('completed_targets_count', 'desc')
            ->limit(5)
            ->get(['id', 'name', 'email', 'photo']);

        // Recent Activities (from users with role 'user' only)
        $recentTargets = Target::whereIn('user_id', $userIds)
            ->with('user:id,name,email')
            ->latest()
            ->limit(5)
            ->get();

        $recentTasks = Task::whereIn('user_id', $userIds)
            ->with('user:id,name,email', 'target:id,title')
            ->latest()
            ->limit(5)
            ->get();

        // Daily stats for last 7 days
        $dailyTasksCreated = [];
        $dailyTasksCompleted = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $dailyTasksCreated[] = Task::whereIn('user_id', $userIds)
                ->whereDate('created_at', $date)
                ->count();
            $dailyTasksCompleted[] = Task::whereIn('user_id', $userIds)
                ->whereDate('updated_at', $date)
                ->where('status', 'done')
                ->count();
        }

        return view('admin.pages.dashboard', compact(
            'totalUsers',
            'activeUsers',
            'newUsersThisMonth',
            'totalTargets',
            'activeTargets',
            'completedTargets',
            'totalTasks',
            'completedTasks',
            'overdueTasks',
            'totalNotes',
            'pinnedNotes',
            'archivedNotes',
            'completionRate',
            'usersGrowth',
            'tasksGrowth',
            'topUsers',
            'recentTargets',
            'recentTasks',
            'dailyTasksCreated',
            'dailyTasksCompleted',
            'tasksCreatedThisMonth'
        ));
    }
}

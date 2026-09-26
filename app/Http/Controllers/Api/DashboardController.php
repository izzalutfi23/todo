<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Target;
use App\Models\Note;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $today = Carbon::today();

        // === STATS ===
        $totalTargets = Target::where('user_id', $user->id)->count();
        $activeTargets = Target::where('user_id', $user->id)
            ->where('status', '!=', 'completed')
            ->count();

        $totalTasks = Task::where('user_id', $user->id)->count();
        $completedTasks = Task::where('user_id', $user->id)
            ->where('status', 'done')
            ->count();
        $overdueTasks = Task::where('user_id', $user->id)
            ->where('status', '!=', 'done')
            ->where('due_date', '<', $today)
            ->count();

        $totalNotes = Note::where('user_id', $user->id)->count();

        // === TODAY TASKS ===
        $todayTasks = Task::where('user_id', $user->id)
            ->whereDate('due_date', $today)
            ->where('status', '!=', 'done')
            ->with('target:id,title')
            ->orderBy('created_at', 'desc')
            ->get();

        // === OVERDUE TASKS ===
        $overdueTasksList = Task::where('user_id', $user->id)
            ->where('status', '!=', 'done')
            ->where('due_date', '<', $today)
            ->with('target:id,title')
            ->orderBy('due_date', 'asc')
            ->limit(10)
            ->get();

        // === UPCOMING DEADLINES (Targets) ===
        $upcomingTargets = Target::where('user_id', $user->id)
            ->where('status', '!=', 'completed')
            ->whereNotNull('deadline')
            ->where('deadline', '>=', $today)
            ->orderBy('deadline', 'asc')
            ->with(['tasks' => function ($q) {
                $q->select('id', 'target_id', 'status');
            }])
            ->limit(5)
            ->get()
            ->map(function ($target) {
                $totalTasks = $target->tasks->count();
                $completedTasks = $target->tasks->where('status', 'done')->count();
                $progress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

                return [
                    'id' => $target->id,
                    'title' => $target->title,
                    'deadline' => $target->deadline,
                    'progress' => $progress,
                    'total_tasks' => $totalTasks,
                    'completed_tasks' => $completedTasks,
                ];
            });

        // === PINNED NOTES ===
        $pinnedNotes = Note::where('user_id', $user->id)
            ->where('is_pinned', true)
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get(['id', 'title', 'updated_at']);

        // === RECENT TASKS ===
        $recentTasks = Task::where('user_id', $user->id)
            ->latest()
            ->limit(10)
            ->with('target:id,title')
            ->get();

        // === COMPLETED THIS WEEK ===
        $weekStart = $today->copy()->startOfWeek();
        $weekEnd = $today->copy()->endOfWeek();
        $completedThisWeek = Task::where('user_id', $user->id)
            ->where('status', 'done')
            ->whereBetween('updated_at', [$weekStart, $weekEnd])
            ->count();

        return response()->json([
            'status' => true,
            'message' => 'Dashboard berhasil diambil',
            'data' => [
                'stats' => [
                    'total_targets' => $totalTargets,
                    'active_targets' => $activeTargets,
                    'total_tasks' => $totalTasks,
                    'completed_tasks' => $completedTasks,
                    'overdue_tasks' => $overdueTasks,
                    'total_notes' => $totalNotes,
                    'completed_this_week' => $completedThisWeek,
                ],
                'today_tasks' => $todayTasks,
                'overdue_tasks' => $overdueTasksList,
                'upcoming_targets' => $upcomingTargets,
                'pinned_notes' => $pinnedNotes,
                'recent_tasks' => $recentTasks,
            ]
        ], 200);
    }
}

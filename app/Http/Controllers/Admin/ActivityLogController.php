<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Activitylog\Models\Activity;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::with('causer')->orderBy('created_at', 'desc');

        // Filter by log name
        if ($request->has('log_name') && $request->log_name !== 'all') {
            $query->where('log_name', $request->log_name);
        }

        // Filter by action type
        if ($request->has('action') && $request->action !== 'all') {
            $action = $request->action;
            $query->where(function ($q) use ($action) {
                switch ($action) {
                    case 'created':
                        $q->where('description', 'like', '%created%');
                        break;
                    case 'updated':
                        $q->where('description', 'like', '%updated%');
                        break;
                    case 'deleted':
                        $q->where('description', 'like', '%deleted%');
                        break;
                    case 'login':
                        $q->where('description', 'like', '%logged in%');
                        break;
                    case 'logout':
                        $q->where('description', 'like', '%logged out%');
                        break;
                }
            });
        }

        // Filter by date range
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $activities = $query->paginate($perPage);

        // Stats
        $today = Carbon::today();
        $weekStart = $today->copy()->startOfWeek();
        $monthStart = $today->copy()->startOfMonth();

        $stats = [
            'today' => Activity::whereDate('created_at', $today)->count(),
            'thisWeek' => Activity::whereBetween('created_at', [$weekStart, $today])->count(),
            'thisMonth' => Activity::whereBetween('created_at', [$monthStart, $today])->count(),
            'total' => Activity::count(),
        ];

        return view('admin.pages.activity-log.index', [
            'activities' => $activities,
            'stats' => $stats,
        ]);
    }
}

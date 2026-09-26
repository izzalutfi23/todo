<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Target;
use App\Models\Task;
use App\Models\Note;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'all');
        $search = $request->get('search');

        $query = User::where('role', 'user')->withCount(['targets', 'tasks']);

        // Search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        switch ($tab) {
            case 'active':
                $activeUserIds = \DB::table('activity_log')
                    ->where('causer_type', 'App\\Models\\User')
                    ->where('created_at', '>=', Carbon::now()->subDays(30))
                    ->distinct('causer_id')
                    ->pluck('causer_id');
                $query->whereIn('id', $activeUserIds);
                break;

            case 'new':
                $query->where('created_at', '>=', Carbon::now()->startOfMonth());
                break;

            default:
                break;
        }

        $users = $query->latest()->paginate(10);

        return view('admin.pages.users.index', compact('users', 'tab'));
    }

    public function deleted()
    {
        $users = User::onlyTrashed()
            ->withCount(['targets', 'tasks'])
            ->latest('deleted_at')
            ->paginate(10);

        return view('admin.pages.users.deleted', compact('users'));
    }

    public function show($id)
    {
        $user = User::withTrashed()->findOrFail($id);

        $stats = [
            'total_targets' => Target::where('user_id', $id)->count(),
            'completed_targets' => Target::where('user_id', $id)->where('status', 'completed')->count(),
            'total_tasks' => Task::where('user_id', $id)->count(),
            'completed_tasks' => Task::where('user_id', $id)->where('status', 'done')->count(),
            'total_notes' => Note::where('user_id', $id)->count(),
        ];

        $recentTargets = Target::where('user_id', $id)
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.pages.users.show', compact('user', 'stats', 'recentTargets'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Jangan hapus diri sendiri
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->back()->with('success', 'User berhasil direstore.');
    }

    public function forceDelete($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);

        // Jangan hapus diri sendiri
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $user->forceDelete();

        return redirect()->back()->with('success', 'User berhasil dihapus permanen.');
    }
}

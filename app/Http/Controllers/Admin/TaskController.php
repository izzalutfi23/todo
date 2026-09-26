<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $archive = $request->get('archive', 'active');

        // Get user IDs with role 'user'
        $userIds = User::where('role', 'user')->pluck('id');

        $query = Task::whereIn('user_id', $userIds)
            ->with(['user:id,name,email', 'target:id,title']);

        // Archive filter
        if ($archive === 'archived') {
            $query->where('is_archived', true);
        } else {
            $query->where('is_archived', false);
        }

        // Search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%');
            });
        }

        // Status filter
        if ($status) {
            if ($status === 'overdue') {
                $query->where('status', '!=', 'done')
                    ->where('due_date', '<', Carbon::today());
            } elseif ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        $tasks = $query->latest()->paginate(10);

        return view('admin.pages.tasks.index', compact('tasks', 'search', 'status', 'archive'));
    }

    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->back()->with('success', 'Task berhasil dihapus.');
    }
}

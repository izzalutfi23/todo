<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Target;
use Illuminate\Http\Request;

class TargetController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $archive = $request->get('archive', 'active');

        // Get user IDs with role 'user'
        $userIds = User::where('role', 'user')->pluck('id');

        $query = Target::whereIn('user_id', $userIds)
            ->with('user:id,name,email')
            ->withCount('tasks');

        // Archive filter
        if ($archive === 'archived') {
            $query->where('is_archived', true);
        } else {
            $query->where('is_archived', false);
        }

        // Search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Status filter
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $targets = $query->latest()->paginate(10);

        return view('admin.pages.targets.index', compact('targets', 'search', 'status', 'archive'));
    }

    public function destroy($id)
    {
        $target = Target::findOrFail($id);
        $target->delete();

        return redirect()->back()->with('success', 'Target berhasil dihapus.');
    }
}

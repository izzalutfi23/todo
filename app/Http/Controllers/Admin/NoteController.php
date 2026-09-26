<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $archive = $request->get('archive', 'active');

        // Get user IDs with role 'user'
        $userIds = User::where('role', 'user')->pluck('id');

        $query = Note::whereIn('user_id', $userIds)
            ->with('user:id,name,email');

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
                  ->orWhere('body', 'like', '%' . $search . '%');
            });
        }

        $notes = $query->latest()->paginate(12);

        return view('admin.pages.notes.index', compact('notes', 'search', 'archive'));
    }

    public function destroy($id)
    {
        $note = Note::findOrFail($id);
        $note->delete();

        return redirect()->back()->with('success', 'Note berhasil dihapus.');
    }
}

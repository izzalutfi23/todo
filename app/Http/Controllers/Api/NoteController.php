<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Models\Target;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $query = Note::with('target')
            ->where('user_id', $request->user()->id)
            ->notArchived()
            ->orderBy('is_pinned', 'desc')
            ->latest();

        if ($request->has('pinned')) {
            $query->where('is_pinned', filter_var($request->pinned, FILTER_VALIDATE_BOOLEAN));
        }

        $notes = $query->paginate(9);

        return response()->json([
            'status' => true,
            'message' => 'Berhasil mengambil daftar catatan',
            'data' => $notes->items(),
            'pagination' => [
                'current_page' => $notes->currentPage(),
                'per_page' => $notes->perPage(),
                'total' => $notes->total(),
                'last_page' => $notes->lastPage(),
            ]
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'target_id' => 'nullable|exists:targets,id',
            'title' => 'nullable|string|max:255',
            'body' => 'required|string',
            'is_pinned' => 'boolean',
            'is_archived' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors()
            ], 422);
        }

        if ($request->filled('target_id')) {
            $target = Target::where('id', $request->target_id)
                ->where('user_id', $request->user()->id)
                ->first();

            if (!$target) {
                return response()->json([
                    'status' => false,
                    'message' => 'Target tidak valid',
                    'data' => null
                ], 403);
            }
        }

        $note = Note::create(array_merge(
            $request->all(),
            ['user_id' => $request->user()->id]
        ));

        return response()->json([
            'status' => true,
            'message' => 'Catatan berhasil dibuat',
            'data' => $note
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $note = Note::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$note) {
            return response()->json([
                'status' => false,
                'message' => 'Data catatan tidak ditemukan',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail catatan berhasil diambil',
            'data' => $note
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $note = Note::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$note) {
            return response()->json([
                'status' => false,
                'message' => 'Data catatan tidak ditemukan',
                'data' => null
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'target_id' => 'nullable|exists:targets,id',
            'title' => 'nullable|string|max:255',
            'body' => 'sometimes|required|string',
            'is_pinned' => 'boolean',
            'is_archived' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors()
            ], 422);
        }

        if ($request->filled('target_id')) {
            $target = Target::where('id', $request->target_id)
                ->where('user_id', $request->user()->id)
                ->first();

            if (!$target) {
                return response()->json([
                    'status' => false,
                    'message' => 'Target tidak valid',
                    'data' => null
                ], 403);
            }
        }

        $note->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Catatan berhasil diperbarui',
            'data' => $note
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $note = Note::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$note) {
            return response()->json([
                'status' => false,
                'message' => 'Data catatan tidak ditemukan',
                'data' => null
            ], 404);
        }

        $note->delete();

        return response()->json([
            'status' => true,
            'message' => 'Catatan berhasil dihapus',
            'data' => null
        ], 200);
    }

    public function togglePin(Request $request, $id)
    {
        $note = Note::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$note) {
            return response()->json([
                'status' => false,
                'message' => 'Data catatan tidak ditemukan',
                'data' => null
            ], 404);
        }

        $note->update([
            'is_pinned' => !$note->is_pinned
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Status sematan catatan berhasil diubah',
            'data' => $note
        ], 200);
    }

    public function archived(Request $request)
    {
        $notes = Note::with('target')
            ->where('user_id', $request->user()->id)
            ->archived()
            ->orderBy('is_pinned', 'desc')
            ->latest()
            ->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'Berhasil mengambil daftar catatan terarsip',
            'data' => $notes->items(),
            'pagination' => [
                'current_page' => $notes->currentPage(),
                'per_page' => $notes->perPage(),
                'total' => $notes->total(),
                'last_page' => $notes->lastPage(),
            ]
        ], 200);
    }

    public function archive(Request $request, $id)
    {
        $note = Note::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->notArchived()
            ->first();

        if (!$note) {
            return response()->json([
                'status' => false,
                'message' => 'Data catatan tidak ditemukan',
                'data' => null
            ], 404);
        }

        $note->update([
            'is_archived' => true
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Catatan berhasil diarsipkan',
            'data' => $note
        ], 200);
    }

    public function unarchive(Request $request, $id)
    {
        $note = Note::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->archived()
            ->first();

        if (!$note) {
            return response()->json([
                'status' => false,
                'message' => 'Data catatan tidak ditemukan',
                'data' => null
            ], 404);
        }

        $note->update([
            'is_archived' => false
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Catatan berhasil dikembalikan dari arsip',
            'data' => $note
        ], 200);
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Target;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with('target')
            ->where('user_id', $request->user()->id)
            ->where('is_archived', false);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $tasks = $query->latest()->get();

        return response()->json([
            'status' => true,
            'message' => 'Berhasil mengambil daftar tugas',
            'data' => $tasks
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'target_id' => 'nullable|exists:targets,id',
            'title' => 'required|string|max:255',
            'status' => 'nullable|in:todo,in_progress,done',
            'due_date' => 'nullable|date',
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

        $task = Task::create(array_merge(
            $request->all(),
            ['user_id' => $request->user()->id]
        ));

        $task->load('target');

        return response()->json([
            'status' => true,
            'message' => 'Tugas berhasil dibuat',
            'data' => $task
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $task = Task::with('target')
            ->where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$task) {
            return response()->json([
                'status' => false,
                'message' => 'Data tugas tidak ditemukan',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail tugas berhasil diambil',
            'data' => $task
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $task = Task::with('target')
            ->where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$task) {
            return response()->json([
                'status' => false,
                'message' => 'Data tugas tidak ditemukan',
                'data' => null
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'target_id' => 'nullable|exists:targets,id',
            'title' => 'sometimes|required|string|max:255',
            'status' => 'sometimes|in:todo,in_progress,done',
            'due_date' => 'nullable|date',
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

        $task->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Tugas berhasil diperbarui',
            'data' => $task
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $task = Task::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$task) {
            return response()->json([
                'status' => false,
                'message' => 'Data tugas tidak ditemukan',
                'data' => null
            ], 404);
        }

        $task->delete();

        return response()->json([
            'status' => true,
            'message' => 'Tugas berhasil dihapus',
            'data' => null
        ], 200);
    }

    public function archived(Request $request)
    {
        $tasks = Task::with('target')
            ->where('user_id', $request->user()->id)
            ->where('is_archived', true)
            ->latest()
            ->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'Berhasil mengambil daftar tugas terarsip',
            'data' => $tasks->items(),
            'pagination' => [
                'current_page' => $tasks->currentPage(),
                'per_page' => $tasks->perPage(),
                'total' => $tasks->total(),
                'last_page' => $tasks->lastPage(),
            ]
        ], 200);
    }

    public function archive(Request $request, $id)
    {
        $task = Task::with('target')
            ->where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$task) {
            return response()->json([
                'status' => false,
                'message' => 'Data tugas tidak ditemukan',
                'data' => null
            ], 404);
        }

        $task->update([
            'is_archived' => true
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Tugas berhasil diarsipkan',
            'data' => $task
        ], 200);
    }

    public function unarchive(Request $request, $id)
    {
        $task = Task::with('target')
            ->where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$task) {
            return response()->json([
                'status' => false,
                'message' => 'Data tugas tidak ditemukan',
                'data' => null
            ], 404);
        }

        $task->update([
            'is_archived' => false
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Tugas berhasil dikembalikan dari arsip',
            'data' => $task
        ], 200);
    }

    public function updateStatus(Request $request, $id)
    {
        $task = Task::with('target')
            ->where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$task) {
            return response()->json([
                'status' => false,
                'message' => 'Data tugas tidak ditemukan',
                'data' => null
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:todo,in_progress,done'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors()
            ], 422);
        }

        $task->update([
            'status' => $request->status
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Status tugas berhasil diubah',
            'data' => $task
        ], 200);
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Target;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TargetController extends Controller
{
    public function index(Request $request)
    {
        $query = Target::where('user_id', $request->user()->id)
            ->notArchived()
            ->orderBy('deadline', 'asc')
            ->orderBy('id', 'desc');

        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter active only if requested
        if ($request->boolean('active_only')) {
            $query->active();
        }

        $targets = $query->paginate(6);

        return response()->json([
            'status' => true,
            'message' => 'Berhasil mengambil daftar target',
            'data' => $targets->items(),
            'pagination' => [
                'current_page' => $targets->currentPage(),
                'per_page' => $targets->perPage(),
                'total' => $targets->total(),
                'last_page' => $targets->lastPage(),
            ]
        ], 200);
    }

    public function archived(Request $request)
    {
        $targets = Target::where('user_id', $request->user()->id)
            ->archived()
            ->orderBy('deadline', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(6);

        return response()->json([
            'status' => true,
            'message' => 'Berhasil mengambil daftar target yang diarsipkan',
            'data' => $targets->items(),
            'pagination' => [
                'current_page' => $targets->currentPage(),
                'per_page' => $targets->perPage(),
                'total' => $targets->total(),
                'last_page' => $targets->lastPage(),
            ]
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'deadline' => 'nullable|date|after_or_equal:start_date',
            'status' => 'nullable|in:pending,in_progress,completed'
        ], [
            'title.required' => 'Judul target wajib diisi.',
            'title.max' => 'Judul target tidak boleh lebih dari 255 karakter.',
            'description.string' => 'Deskripsi harus berupa teks.',
            'start_date.date' => 'Tanggal mulai harus berupa format tanggal yang valid.',
            'deadline.date' => 'Tenggat waktu harus berupa format tanggal yang valid.',
            'deadline.after_or_equal' => 'Tenggat waktu harus sama dengan atau setelah tanggal mulai.',
            'status.in' => 'Status yang dipilih tidak valid. Pilih antara pending, in_progress, atau completed.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors()
            ], 422);
        }

        $target = Target::create(array_merge(
            $request->all(),
            ['user_id' => $request->user()->id]
        ));

        return response()->json([
            'status' => true,
            'message' => 'Target berhasil dibuat',
            'data' => $target
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $target = Target::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$target) {
            return response()->json([
                'status' => false,
                'message' => 'Data target tidak ditemukan',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail target berhasil diambil',
            'data' => $target
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $target = Target::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$target) {
            return response()->json([
                'status' => false,
                'message' => 'Data target tidak ditemukan',
                'data' => null
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'deadline' => 'nullable|date|after_or_equal:start_date',
            'status' => 'sometimes|in:pending,in_progress,completed'
        ], [
            'title.required' => 'Judul target wajib diisi.',
            'title.max' => 'Judul target tidak boleh lebih dari 255 karakter.',
            'description.string' => 'Deskripsi harus berupa teks.',
            'start_date.date' => 'Tanggal mulai harus berupa format tanggal yang valid.',
            'deadline.date' => 'Tenggat waktu harus berupa format tanggal yang valid.',
            'deadline.after_or_equal' => 'Tenggat waktu harus sama dengan atau setelah tanggal mulai.',
            'status.in' => 'Status yang dipilih tidak valid. Pilih antara pending, in_progress, atau completed.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors()
            ], 422);
        }

        $target->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Target berhasil diperbarui',
            'data' => $target
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $target = Target::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$target) {
            return response()->json([
                'status' => false,
                'message' => 'Data target tidak ditemukan',
                'data' => null
            ], 404);
        }

        $target->delete();

        return response()->json([
            'status' => true,
            'message' => 'Target berhasil dihapus',
            'data' => null
        ], 200);
    }

    public function updateStatus(Request $request, $id)
    {
        $target = Target::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$target) {
            return response()->json([
                'status' => false,
                'message' => 'Data target tidak ditemukan',
                'data' => null
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,in_progress,completed'
        ], [
            'status.required' => 'Status wajib diisi.',
            'status.in' => 'Status yang dipilih tidak valid. Pilih antara pending, in_progress, atau completed.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors()
            ], 422);
        }

        $target->update([
            'status' => $request->status
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Status target berhasil diperbarui',
            'data' => $target
        ], 200);
    }

    public function archive(Request $request, $id)
    {
        $target = Target::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->notArchived()
            ->first();

        if (!$target) {
            return response()->json([
                'status' => false,
                'message' => 'Data target tidak ditemukan',
                'data' => null
            ], 404);
        }

        $target->update([
            'is_archived' => true
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Target berhasil diarsipkan',
            'data' => $target
        ], 200);
    }

    public function unarchive(Request $request, $id)
    {
        $target = Target::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->archived()
            ->first();

        if (!$target) {
            return response()->json([
                'status' => false,
                'message' => 'Data target tidak ditemukan',
                'data' => null
            ], 404);
        }

        $target->update([
            'is_archived' => false
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Target berhasil dikembalikan dari arsip',
            'data' => $target
        ], 200);
    }

    public function options(Request $request)
    {
        $targets = Target::where('user_id', $request->user()->id)
            ->notArchived()
            ->orderBy('title', 'asc')
            ->select('id', 'title')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Berhasil mengambil daftar target',
            'data' => $targets
        ], 200);
    }
}
<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Services\Backup\DatabaseBackupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class BackupController extends Controller
{
    public function run(Request $request, DatabaseBackupService $backup): JsonResponse
    {
        $expected = (string) config('backup.token');
        $provided = (string) $request->header('X-Backup-Token', '');

        if ($expected === '' || ! hash_equals($expected, $provided)) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized.',
            ], 403);
        }

        try {
            $result = $backup->run();

            Log::info('Database backup ke Google Drive berhasil.', $result);

            return response()->json([
                'status' => true,
                'message' => 'Backup berhasil.',
                'data' => $result,
            ]);
        } catch (Throwable $e) {
            Log::error('Database backup ke Google Drive gagal: '.$e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Backup gagal: '.$e->getMessage(),
            ], 500);
        }
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    /**
     * Menyajikan file dari disk media (Backblaze B2 privat) atau disk `public`
     * lokal untuk file lama. Hanya folder yang diizinkan yang bisa diakses.
     */
    public function show(string $path): StreamedResponse
    {
        $path = ltrim($path, '/');

        if ($path === '' || Str::contains($path, '..')) {
            abort(404);
        }

        $allowedPrefixes = (array) config('filesystems.public_media_prefixes', ['profiles/', 'photos/']);

        if (! Str::startsWith($path, $allowedPrefixes)) {
            abort(404);
        }

        $headers = ['Cache-Control' => 'public, max-age=86400'];

        $mediaDisk = Storage::disk(config('filesystems.media_disk', 's3'));

        if ($mediaDisk->exists($path)) {
            return $mediaDisk->response($path, null, $headers);
        }

        // Fallback foto lama yang masih tersimpan di disk public lokal.
        $localDisk = Storage::disk('public');

        if ($localDisk->exists($path)) {
            return $localDisk->response($path, null, $headers);
        }

        abort(404);
    }
}

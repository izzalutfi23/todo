<?php

namespace App\Services;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class FileStorageService
{
    /**
     * Nama disk media (default: `s3` yang diarahkan ke Backblaze B2).
     */
    public function diskName(): string
    {
        return (string) config('filesystems.media_disk', 's3');
    }

    public function disk(): Filesystem
    {
        return Storage::disk($this->diskName());
    }

    /**
     * Simpan file upload ke disk media dan kembalikan path relatifnya.
     */
    public function upload(UploadedFile $file, string $directory = 'uploads'): string
    {
        $directory = trim($directory, '/');
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin');
        $filename = Str::uuid()->toString().'.'.$extension;

        $path = $this->disk()->putFileAs($directory, $file, $filename);

        if ($path === false) {
            throw new RuntimeException('Gagal menyimpan file ke storage.');
        }

        return $path;
    }

    /**
     * Hapus file dari disk media.
     *
     * URL absolut (mis. foto dari OAuth Google) bukan file yang kita kelola,
     * jadi diabaikan. Kegagalan hapus hanya dicatat agar tidak menggagalkan
     * proses utama (mis. ganti foto profil).
     */
    public function delete(?string $path): void
    {
        if (! $this->isManagedPath($path)) {
            return;
        }

        try {
            $this->disk()->delete(ltrim($path, '/'));
        } catch (Throwable $e) {
            Log::warning('Gagal menghapus file dari storage.', [
                'path' => $path,
                'disk' => $this->diskName(),
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function exists(?string $path): bool
    {
        if (! $this->isManagedPath($path)) {
            return false;
        }

        return $this->disk()->exists(ltrim($path, '/'));
    }

    /**
     * URL siap pakai untuk mengakses file.
     *
     * Path relatif dilayani lewat route `/media/{path}` (proxy Laravel) karena
     * bucket B2 bersifat privat. URL absolut dikembalikan apa adanya.
     */
    public function url(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (! $this->isManagedPath($path)) {
            return $path;
        }

        return url('/media/'.ltrim($path, '/'));
    }

    /**
     * Stream file privat dari disk media (fallback ke disk `public` lokal untuk
     * file lama). Mengembalikan null jika file tidak ditemukan.
     */
    public function response(?string $path, array $headers = []): ?StreamedResponse
    {
        if (! $this->isManagedPath($path)) {
            return null;
        }

        $path = ltrim($path, '/');
        $headers = $headers ?: ['Cache-Control' => 'private, max-age=3600'];

        if ($this->disk()->exists($path)) {
            return Storage::disk($this->diskName())->response($path, null, $headers);
        }

        $localDisk = Storage::disk('public');

        if ($localDisk->exists($path)) {
            return $localDisk->response($path, null, $headers);
        }

        return null;
    }

    /**
     * Apakah path merupakan file yang dikelola aplikasi (bukan URL eksternal).
     */
    public function isManagedPath(?string $path): bool
    {
        if (empty($path)) {
            return false;
        }

        return ! Str::startsWith($path, ['http://', 'https://', '//']);
    }
}

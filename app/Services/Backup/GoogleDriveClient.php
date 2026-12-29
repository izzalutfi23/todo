<?php

namespace App\Services\Backup;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GoogleDriveClient
{
    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';

    private const DRIVE_API = 'https://www.googleapis.com/drive/v3';

    private const UPLOAD_API = 'https://www.googleapis.com/upload/drive/v3';

    /**
     * Upload file ke Google Drive (scope drive.file).
     *
     * @return array<string, mixed>
     */
    public function upload(string $filename, string $contents, string $mimeType): array
    {
        $token = $this->accessToken();
        $folderId = $this->folderId($token);

        $boundary = '----todo-backup-'.bin2hex(random_bytes(12));
        $metadata = json_encode([
            'name' => $filename,
            'parents' => [$folderId],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $body = "--{$boundary}\r\n"
            ."Content-Type: application/json; charset=UTF-8\r\n\r\n"
            .$metadata."\r\n"
            ."--{$boundary}\r\n"
            ."Content-Type: {$mimeType}\r\n\r\n"
            .$contents."\r\n"
            ."--{$boundary}--";

        $response = $this->drive($token)
            ->withBody($body, "multipart/related; boundary={$boundary}")
            ->post(self::UPLOAD_API.'/files?uploadType=multipart&fields=id,name,size,createdTime');

        if ($response->failed()) {
            throw new RuntimeException('Upload ke Google Drive gagal: '.$response->body());
        }

        return $response->json();
    }

    /**
     * Hapus backup lama berdasarkan prefix nama file, sisakan $keep terbaru.
     *
     * @return array<int, string> Nama file yang dihapus
     */
    public function deleteOldBackups(int $keep, string $prefix): array
    {
        if ($keep < 1) {
            return [];
        }

        $token = $this->accessToken();
        $folderId = $this->folderId($token);

        $files = [];
        $pageToken = null;

        do {
            $params = [
                'q' => sprintf("'%s' in parents and trashed = false", $this->escapeQueryValue($folderId)),
                'fields' => 'nextPageToken,files(id,name,createdTime)',
                'pageSize' => 1000,
            ];

            if ($pageToken) {
                $params['pageToken'] = $pageToken;
            }

            $response = $this->drive($token)->get(self::DRIVE_API.'/files', $params);

            if ($response->failed()) {
                throw new RuntimeException('Gagal membaca daftar backup di Google Drive: '.$response->body());
            }

            foreach ((array) $response->json('files', []) as $file) {
                if (str_starts_with((string) ($file['name'] ?? ''), $prefix)) {
                    $files[] = $file;
                }
            }

            $pageToken = $response->json('nextPageToken');
        } while ($pageToken);

        usort($files, fn (array $a, array $b) => strcmp(
            (string) ($b['createdTime'] ?? ''),
            (string) ($a['createdTime'] ?? '')
        ));

        $deleted = [];

        foreach (array_slice($files, $keep) as $file) {
            $response = $this->drive($token)->delete(self::DRIVE_API.'/files/'.$file['id']);

            if ($response->failed() && $response->status() !== 404) {
                throw new RuntimeException(
                    'Gagal menghapus backup lama '.($file['name'] ?? $file['id']).': '.$response->body()
                );
            }

            $deleted[] = (string) $file['name'];
        }

        return $deleted;
    }

    private function drive(string $token): PendingRequest
    {
        return Http::withToken($token)
            ->acceptJson()
            ->timeout(180);
    }

    private function accessToken(): string
    {
        $clientId = (string) config('backup.drive.client_id');
        $clientSecret = (string) config('backup.drive.client_secret');
        $refreshToken = (string) config('backup.drive.refresh_token');

        if ($clientId === '' || $clientSecret === '' || $refreshToken === '') {
            throw new RuntimeException(
                'Kredensial Google Drive belum lengkap (GOOGLE_DRIVE_CLIENT_ID, GOOGLE_DRIVE_CLIENT_SECRET, GOOGLE_DRIVE_REFRESH_TOKEN).'
            );
        }

        $response = Http::asForm()->timeout(30)->post(self::TOKEN_URL, [
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'refresh_token' => $refreshToken,
            'grant_type' => 'refresh_token',
        ]);

        if ($response->failed()) {
            throw new RuntimeException('Gagal mengambil access token Google: '.$response->body());
        }

        $token = (string) $response->json('access_token');

        if ($token === '') {
            throw new RuntimeException('Google tidak mengembalikan access token.');
        }

        return $token;
    }

    private function folderId(string $token): string
    {
        $configured = trim((string) config('backup.drive.folder_id'));

        if ($configured !== '') {
            return $configured;
        }

        $folderName = (string) config('backup.drive.folder_name', 'Todo Database Backups');
        $query = sprintf(
            "name = '%s' and mimeType = 'application/vnd.google-apps.folder' and trashed = false and 'root' in parents",
            $this->escapeQueryValue($folderName)
        );

        $response = $this->drive($token)->get(self::DRIVE_API.'/files', [
            'q' => $query,
            'fields' => 'files(id,name)',
            'pageSize' => 1,
        ]);

        if ($response->failed()) {
            throw new RuntimeException('Gagal mencari folder backup di Google Drive: '.$response->body());
        }

        $existing = $response->json('files.0.id');

        if ($existing) {
            return (string) $existing;
        }

        $create = $this->drive($token)->post(self::DRIVE_API.'/files?fields=id', [
            'name' => $folderName,
            'mimeType' => 'application/vnd.google-apps.folder',
            'parents' => ['root'],
        ]);

        if ($create->failed()) {
            throw new RuntimeException('Gagal membuat folder backup di Google Drive: '.$create->body());
        }

        $id = (string) $create->json('id');

        if ($id === '') {
            throw new RuntimeException('Google Drive tidak mengembalikan ID folder backup.');
        }

        return $id;
    }

    private function escapeQueryValue(string $value): string
    {
        return str_replace(['\\', "'"], ['\\\\', "\\'"], $value);
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class GoogleDriveAuthCommand extends Command
{
    protected $signature = 'backup:drive-auth';

    protected $description = 'Membuat refresh token Google Drive untuk backup database';

    public function handle(): int
    {
        $clientId = (string) config('backup.drive.client_id');
        $clientSecret = (string) config('backup.drive.client_secret');
        $redirectUri = (string) config('backup.drive.redirect_uri');

        if ($clientId === '' || $clientSecret === '') {
            $this->error('Set GOOGLE_DRIVE_CLIENT_ID dan GOOGLE_DRIVE_CLIENT_SECRET di .env dulu.');

            return self::FAILURE;
        }

        $authUrl = 'https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'https://www.googleapis.com/auth/drive.file',
            'access_type' => 'offline',
            'prompt' => 'consent',
        ]);

        $this->line('1. Buka URL berikut di browser dan setujui akses Google Drive:');
        $this->line($authUrl);
        $this->newLine();
        $this->line("2. Setelah redirect ke {$redirectUri}, copy kode `code` dari URL (atau tempel seluruh URL).");

        $input = trim((string) $this->ask('Kode / URL redirect'));
        $code = $this->extractCode($input);

        if ($code === '') {
            $this->error('Kode tidak ditemukan.');

            return self::FAILURE;
        }

        $response = Http::asForm()->timeout(30)->post('https://oauth2.googleapis.com/token', [
            'code' => $code,
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri' => $redirectUri,
            'grant_type' => 'authorization_code',
        ]);

        if ($response->failed() || ! $response->json('refresh_token')) {
            $this->error('Gagal menukar code: '.$response->body());

            return self::FAILURE;
        }

        $this->newLine();
        $this->info('Refresh token berhasil dibuat. Simpan sebagai secret Wasmer:');
        $this->line('GOOGLE_DRIVE_REFRESH_TOKEN='.$response->json('refresh_token'));
        $this->newLine();
        $this->warn('Pastikan OAuth consent screen sudah di-publish (In production). Di mode Testing, refresh token kedaluwarsa setelah 7 hari.');

        return self::SUCCESS;
    }

    private function extractCode(string $input): string
    {
        if ($input === '') {
            return '';
        }

        if (str_starts_with($input, 'http://') || str_starts_with($input, 'https://')) {
            parse_str((string) parse_url($input, PHP_URL_QUERY), $query);

            return trim((string) ($query['code'] ?? ''));
        }

        if (str_contains($input, 'code=')) {
            parse_str(ltrim($input, '?'), $query);

            return trim((string) ($query['code'] ?? ''));
        }

        return $input;
    }
}

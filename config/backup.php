<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Token endpoint backup
    |--------------------------------------------------------------------------
    |
    | Endpoint POST /api/internal/backup/run hanya bisa dipanggil jika header
    | X-Backup-Token sama dengan nilai ini (set sebagai secret di Wasmer).
    |
    */

    'token' => env('BACKUP_TOKEN'),

    /*
    |--------------------------------------------------------------------------
    | Retensi backup
    |--------------------------------------------------------------------------
    |
    | Jumlah file backup terbaru yang disimpan di Google Drive. File yang lebih
    | lama dari jumlah ini akan dihapus otomatis setelah upload berhasil.
    |
    */

    'retention' => (int) env('BACKUP_RETENTION', 14),

    'drive' => [
        // Fallback ke kredensial Google OAuth yang sudah dipakai login Google.
        'client_id' => env('GOOGLE_DRIVE_CLIENT_ID') ?: env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_DRIVE_CLIENT_SECRET') ?: env('GOOGLE_CLIENT_SECRET'),
        'refresh_token' => env('GOOGLE_DRIVE_REFRESH_TOKEN'),

        // Kosongkan untuk memakai folder yang dibuat otomatis oleh aplikasi.
        'folder_id' => env('GOOGLE_DRIVE_FOLDER_ID'),
        'folder_name' => env('GOOGLE_DRIVE_FOLDER_NAME', 'Todo Database Backups'),

        // Harus terdaftar di Authorized redirect URIs pada Google Cloud OAuth client.
        'redirect_uri' => env('GOOGLE_DRIVE_REDIRECT_URI', 'http://localhost:8080/oauth2callback'),

        'file_prefix' => env('BACKUP_FILE_PREFIX', 'todo-db-'),
    ],

];

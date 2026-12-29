<?php

namespace App\Console\Commands;

use App\Services\Backup\DatabaseBackupService;
use Illuminate\Console\Command;
use Throwable;

class RunDatabaseBackupCommand extends Command
{
    protected $signature = 'backup:run {--keep= : Jumlah backup terbaru yang disimpan}';

    protected $description = 'Backup database ke Google Drive';

    public function handle(DatabaseBackupService $backup): int
    {
        $keep = $this->option('keep');

        try {
            $result = $backup->run($keep !== null ? (int) $keep : null);
        } catch (Throwable $e) {
            $this->error('Backup gagal: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info('Backup berhasil: '.$result['filename'].' ('.number_format($result['size']).' bytes)');

        if ($result['drive_file_id']) {
            $this->line('Google Drive file ID: '.$result['drive_file_id']);
        }

        if ($result['deleted_old_backups'] !== []) {
            $this->line('Backup lama dihapus: '.implode(', ', $result['deleted_old_backups']));
        }

        $this->line('Retensi: '.$result['retention'].' backup terbaru');

        return self::SUCCESS;
    }
}

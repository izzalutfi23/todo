<?php

namespace App\Services\Backup;

class DatabaseBackupService
{
    public function __construct(
        private readonly DatabaseDumper $dumper,
        private readonly GoogleDriveClient $drive,
    ) {}

    /**
     * @return array{filename: string, size: int, drive_file_id: string|null, deleted_old_backups: array<int, string>, retention: int}
     */
    public function run(?int $keep = null): array
    {
        $keep ??= max(1, (int) config('backup.retention', 14));
        $prefix = (string) config('backup.drive.file_prefix', 'todo-db-');

        $dump = $this->dumper->dump();
        $filename = $prefix.$dump['filename'];

        $uploaded = $this->drive->upload($filename, $dump['contents'], $dump['mime']);
        $deleted = $this->drive->deleteOldBackups($keep, $prefix);

        return [
            'filename' => $filename,
            'size' => strlen($dump['contents']),
            'drive_file_id' => $uploaded['id'] ?? null,
            'deleted_old_backups' => $deleted,
            'retention' => $keep,
        ];
    }
}

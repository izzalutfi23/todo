<?php

namespace Tests\Feature;

use App\Services\Backup\DatabaseBackupService;
use Mockery;
use Tests\TestCase;

class DatabaseBackupEndpointTest extends TestCase
{
    public function test_backup_endpoint_rejects_missing_or_wrong_token(): void
    {
        config(['backup.token' => 'secret-token']);

        $this->postJson('/api/internal/backup/run')->assertStatus(403);

        $this->postJson('/api/internal/backup/run', [], ['X-Backup-Token' => 'salah'])
            ->assertStatus(403);
    }

    public function test_backup_endpoint_rejects_when_token_not_configured(): void
    {
        config(['backup.token' => null]);

        $this->postJson('/api/internal/backup/run', [], ['X-Backup-Token' => ''])
            ->assertStatus(403);
    }

    public function test_backup_endpoint_runs_backup_with_valid_token(): void
    {
        config(['backup.token' => 'secret-token']);

        $service = Mockery::mock(DatabaseBackupService::class);
        $service->shouldReceive('run')->once()->andReturn([
            'filename' => 'todo-db-20261229-020000.sql.gz',
            'size' => 1234,
            'drive_file_id' => 'drive-file-id',
            'deleted_old_backups' => [],
            'retention' => 14,
        ]);

        $this->app->instance(DatabaseBackupService::class, $service);

        $this->postJson('/api/internal/backup/run', [], ['X-Backup-Token' => 'secret-token'])
            ->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.filename', 'todo-db-20261229-020000.sql.gz');
    }
}

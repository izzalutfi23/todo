<?php

namespace App\Services\Backup;

use Illuminate\Support\Facades\DB;
use PDO;
use RuntimeException;

class DatabaseDumper
{
    /**
     * Dump seluruh tabel database MySQL/MariaDB ke SQL (opsional di-gzip).
     *
     * @return array{filename: string, mime: string, contents: string}
     */
    public function dump(): array
    {
        $connection = DB::connection();
        $driver = $connection->getDriverName();

        if (! in_array($driver, ['mysql', 'mariadb'], true)) {
            throw new RuntimeException("Backup hanya mendukung MySQL/MariaDB, driver saat ini: {$driver}.");
        }

        $sql = $this->dumpMysql($connection->getPdo());
        $timestamp = now()->format('Ymd-His');

        if (function_exists('gzencode')) {
            return [
                'filename' => "db-{$timestamp}.sql.gz",
                'mime' => 'application/gzip',
                'contents' => gzencode($sql, 6),
            ];
        }

        return [
            'filename' => "db-{$timestamp}.sql",
            'mime' => 'application/sql',
            'contents' => $sql,
        ];
    }

    private function dumpMysql(PDO $pdo): string
    {
        $sql = '-- Database backup generated at '.now()->toDateTimeString()."\n";
        $sql .= "SET NAMES utf8mb4;\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        $tables = $pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")->fetchAll(PDO::FETCH_NUM);

        foreach ($tables as $row) {
            $table = (string) $row[0];
            $escapedTable = $this->escapeIdentifier($table);

            $create = $pdo->query("SHOW CREATE TABLE {$escapedTable}")->fetch(PDO::FETCH_NUM);

            if (! $create || ! isset($create[1])) {
                throw new RuntimeException("Gagal membaca struktur tabel {$table}.");
            }

            $sql .= "DROP TABLE IF EXISTS {$escapedTable};\n";
            $sql .= $create[1].";\n\n";

            $sql .= $this->dumpTableData($pdo, $escapedTable);
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        return $sql;
    }

    private function dumpTableData(PDO $pdo, string $escapedTable): string
    {
        $statement = $pdo->query("SELECT * FROM {$escapedTable}");
        $sql = '';
        $batch = [];
        $columns = null;

        while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
            if ($columns === null) {
                $columns = array_keys($row);
            }

            $values = [];

            foreach ($row as $value) {
                $values[] = $value === null ? 'NULL' : $pdo->quote((string) $value);
            }

            $batch[] = '('.implode(', ', $values).')';

            if (count($batch) >= 50) {
                $sql .= $this->insertStatement($escapedTable, $columns, $batch);
                $batch = [];
            }
        }

        if ($batch !== []) {
            $sql .= $this->insertStatement($escapedTable, $columns, $batch);
        }

        return $sql !== '' ? $sql."\n" : '';
    }

    /**
     * @param  array<int, string>  $columns
     * @param  array<int, string>  $rows
     */
    private function insertStatement(string $escapedTable, array $columns, array $rows): string
    {
        $escapedColumns = array_map(
            fn (string $column) => $this->escapeIdentifier($column),
            $columns
        );

        return 'INSERT INTO '.$escapedTable
            .' ('.implode(', ', $escapedColumns).') VALUES '
            .implode(",\n", $rows).";\n";
    }

    private function escapeIdentifier(string $identifier): string
    {
        return '`'.str_replace('`', '``', $identifier).'`';
    }
}

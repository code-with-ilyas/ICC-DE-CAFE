<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

class DatabaseBackupService
{
    public function backupDir(): string
    {
        $dir = storage_path('app/backups');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        return $dir;
    }

    public function findBinary(string $name): ?string
    {
        $candidates = glob('D:/laragon/bin/mysql/*/bin/' . $name . '.exe') ?: [];
        if (! empty($candidates)) {
            return $candidates[0];
        }
        $candidatesC = glob('C:/laragon/bin/mysql/*/bin/' . $name . '.exe') ?: [];
        if (! empty($candidatesC)) {
            return $candidatesC[0];
        }

        return null;
    }

    public function listBackups(): Collection
    {
        $dir = $this->backupDir();

        return collect(File::files($dir))
            ->filter(fn ($f) => strtolower($f->getExtension()) === 'sql')
            ->map(function ($f) {
                return [
                    'name' => $f->getFilename(),
                    'size' => $f->getSize(),
                    'modified' => date('Y-m-d H:i:s', $f->getMTime()),
                    'timestamp' => $f->getMTime(),
                ];
            })
            ->sortByDesc('timestamp')
            ->values();
    }

    public function createBackup(string $label = 'manual'): ?array
    {
        $cleanLabel = preg_replace('/[^a-zA-Z0-9_-]/', '', $label) ?: 'manual';
        $filename = 'backup_' . $cleanLabel . '_' . now()->format('Y-m-d_His') . '.sql';
        $fullPath = $this->backupDir() . DIRECTORY_SEPARATOR . $filename;

        if (! $this->createSqlDump($fullPath) || ! file_exists($fullPath) || filesize($fullPath) === 0) {
            return null;
        }

        return [
            'name' => $filename,
            'path' => $fullPath,
            'size' => filesize($fullPath),
        ];
    }

    public function restoreBackup(string $safeName): array
    {
        $path = $this->backupDir() . DIRECTORY_SEPARATOR . basename($safeName);
        if (! file_exists($path) || strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'sql') {
            return ['ok' => false, 'reason' => 'not_found', 'pre_restore' => null];
        }

        $pre = $this->createBackup('pre_restore');
        $preName = $pre['name'] ?? null;

        $ok = $this->restoreSqlFile($path);

        return ['ok' => $ok, 'reason' => $ok ? null : 'restore_failed', 'pre_restore' => $preName];
    }

    public function pruneOldAutoBackups(int $keep = 14): int
    {
        $autoFiles = collect(File::files($this->backupDir()))
            ->filter(fn ($f) => str_starts_with($f->getFilename(), 'backup_auto_') && strtolower($f->getExtension()) === 'sql')
            ->sortByDesc(fn ($f) => $f->getMTime())
            ->values();

        $deleted = 0;
        if ($autoFiles->count() > $keep) {
            foreach ($autoFiles->slice($keep) as $old) {
                if (@unlink($old->getPathname())) {
                    $deleted++;
                }
            }
        }

        return $deleted;
    }

    public function systemHealth(): array
    {
        $backups = $this->listBackups();
        $latest = $backups->first();
        $freeBytes = @disk_free_space(base_path()) ?: 0;

        $tablesCount = 0;
        try {
            $tablesCount = count(DB::select('SHOW TABLES'));
        } catch (\Throwable $e) {
            $tablesCount = 0;
        }

        return [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'db_name' => config('database.connections.mysql.database'),
            'db_tables' => $tablesCount,
            'disk_free_gb' => round($freeBytes / (1024 * 1024 * 1024), 2),
            'backup_count' => $backups->count(),
            'last_backup' => $latest['name'] ?? 'None',
            'last_backup_at' => $latest['modified'] ?? '—',
        ];
    }

    public function createSqlDump(string $outputPath): bool
    {
        $db = config('database.connections.mysql');
        $host = $db['host'] ?? '127.0.0.1';
        $port = (string) ($db['port'] ?? '3306');
        $database = $db['database'];
        $username = $db['username'];
        $password = (string) ($db['password'] ?? '');

        $mysqldump = $this->findBinary('mysqldump') ?? 'mysqldump';
        $cmd = [
            $mysqldump,
            '-h', $host,
            '-P', $port,
            '-u', $username,
            '--single-transaction',
            '--routines',
            '--triggers',
            $database,
            '--result-file=' . $outputPath,
        ];

        $env = $password !== '' ? ['MYSQL_PWD' => $password] : [];
        $process = new Process($cmd, base_path(), $env, null, 120);

        try {
            $process->run();
            if ($process->isSuccessful() && file_exists($outputPath) && filesize($outputPath) > 0) {
                return true;
            }
        } catch (\Throwable $e) {
            // Fall through to PHP PDO dump
        }

        return $this->phpPdoDump($outputPath, $database);
    }

    private function phpPdoDump(string $outputPath, string $database): bool
    {
        try {
            $pdo = DB::connection()->getPdo();
            $handle = fopen($outputPath, 'w');
            if (! $handle) {
                return false;
            }

            fwrite($handle, "-- ICC De Cafe PHP PDO Backup\n-- Database: {$database}\n-- Generated: " . now() . "\n\nSET FOREIGN_KEY_CHECKS=0;\n\n");

            $tables = $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);
            foreach ($tables as $table) {
                $createRow = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch(\PDO::FETCH_NUM);
                fwrite($handle, "DROP TABLE IF EXISTS `{$table}`;\n" . $createRow[1] . ";\n\n");

                $stmt = $pdo->query("SELECT * FROM `{$table}`");
                while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                    $cols = array_map(fn ($c) => "`{$c}`", array_keys($row));
                    $vals = array_map(function ($v) use ($pdo) {
                        if ($v === null) {
                            return 'NULL';
                        }

                        return $pdo->quote((string) $v);
                    }, array_values($row));

                    fwrite($handle, "INSERT INTO `{$table}` (" . implode(',', $cols) . ') VALUES (' . implode(',', $vals) . ");\n");
                }
                fwrite($handle, "\n");
            }

            fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
            fclose($handle);

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function restoreSqlFile(string $filePath): bool
    {
        $db = config('database.connections.mysql');
        $host = $db['host'] ?? '127.0.0.1';
        $port = (string) ($db['port'] ?? '3306');
        $database = $db['database'];
        $username = $db['username'];
        $password = (string) ($db['password'] ?? '');

        $mysql = $this->findBinary('mysql') ?? 'mysql';
        $cmd = [$mysql, '-h', $host, '-P', $port, '-u', $username, $database];
        $env = $password !== '' ? ['MYSQL_PWD' => $password] : [];

        try {
            $process = new Process($cmd, base_path(), $env, fopen($filePath, 'r'), 180);
            $process->run();
            if ($process->isSuccessful()) {
                return true;
            }
        } catch (\Throwable $e) {
            // Fall through to PDO restore
        }

        try {
            $sql = file_get_contents($filePath);
            DB::unprepared($sql);

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }
}

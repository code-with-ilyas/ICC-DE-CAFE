<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Services\DatabaseBackupService;
use Illuminate\Console\Command;

class RunDatabaseBackup extends Command
{
    protected $signature = 'icc:backup {--label=auto : Label prefix for the backup file} {--keep=14 : Auto backups to keep when pruning}';

    protected $description = 'Create an automated SQL backup of the ICC De Cafe database and prune older auto snapshots';

    public function handle(DatabaseBackupService $backups): int
    {
        $label = (string) $this->option('label');
        $keep = max(1, (int) $this->option('keep'));

        $created = $backups->createBackup($label);
        if (! $created) {
            $this->error('Database backup failed.');
            return self::FAILURE;
        }

        $pruned = $label === 'auto' ? $backups->pruneOldAutoBackups($keep) : 0;

        ActivityLog::record(
            'backups',
            'created',
            "CLI/Scheduled backup {$created['name']} (" . number_format($created['size'] / 1024, 1) . " KB)"
        );

        $this->info("Backup created: {$created['name']} (" . number_format($created['size'] / 1024, 1) . " KB)");
        if ($pruned > 0) {
            $this->line("Pruned {$pruned} older auto backups.");
        }

        return self::SUCCESS;
    }
}

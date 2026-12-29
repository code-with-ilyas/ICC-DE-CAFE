<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Services\DatabaseBackupService;
use Illuminate\Http\Request;

class BackupController extends Controller
{
    public function __construct(protected DatabaseBackupService $backups)
    {
    }

    public function index()
    {
        $files = $this->backups->listBackups();
        $health = $this->backups->systemHealth();

        return view('admin.backups.index', compact('files', 'health'));
    }

    public function store(Request $request)
    {
        $label = (string) $request->input('label', 'manual');
        $created = $this->backups->createBackup($label);

        if (! $created) {
            return back()->with('error', 'Failed to generate database backup.');
        }

        ActivityLog::record(
            'backups',
            'created',
            "Created database backup {$created['name']} (" . number_format($created['size'] / 1024, 1) . " KB)"
        );

        return redirect()->route('admin.backups.index')
            ->with('success', "Backup created successfully: {$created['name']}");
    }

    public function download(string $filename)
    {
        $safeName = basename($filename);
        $path = $this->backups->backupDir() . DIRECTORY_SEPARATOR . $safeName;

        if (! file_exists($path) || strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'sql') {
            abort(404, 'Backup file not found.');
        }

        ActivityLog::record('backups', 'downloaded', "Downloaded database backup {$safeName}");

        return response()->download($path);
    }

    public function restore(Request $request, string $filename)
    {
        $safeName = basename($filename);
        $result = $this->backups->restoreBackup($safeName);

        if (($result['reason'] ?? null) === 'not_found') {
            return back()->with('error', 'Backup file not found.');
        }

        $preName = $result['pre_restore'] ?? 'snapshot';
        if (! ($result['ok'] ?? false)) {
            return back()->with('error', "Restore failed. A safety snapshot ({$preName}) was preserved.");
        }

        ActivityLog::record(
            'backups',
            'restored',
            "Restored database from backup {$safeName} (pre-restore snapshot: {$preName})"
        );

        return redirect()->route('admin.backups.index')
            ->with('success', "Database restored from {$safeName}. Pre-restore snapshot saved as {$preName}.");
    }

    public function destroy(string $filename)
    {
        $safeName = basename($filename);
        $path = $this->backups->backupDir() . DIRECTORY_SEPARATOR . $safeName;

        if (! file_exists($path) || strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'sql') {
            return back()->with('error', 'Backup file not found.');
        }

        @unlink($path);
        ActivityLog::record('backups', 'deleted', "Deleted backup file {$safeName}");

        return redirect()->route('admin.backups.index')->with('success', "Backup {$safeName} deleted.");
    }
}

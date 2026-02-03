<?php

namespace App\Http\Controllers;

use App\Services\BackupService;
use App\Models\DatabaseBackup;
use Illuminate\Http\Request;

class BackupController extends Controller
{
    protected BackupService $backupService;

    public function __construct(BackupService $backupService)
    {
        $this->backupService = $backupService;
    }

    /**
     * Show backups list
     */
    public function index()
    {
        $backups = $this->backupService->listBackups();
        return view('backups.index', compact('backups'));
    }

    /**
     * Create a new backup
     */
    public function create()
    {
        $backup = $this->backupService->createBackup();

        if ($backup) {
            return back()->with('success', "Backup created: {$backup->filename} ({$backup->file_size})");
        }

        return back()->with('error', 'Failed to create backup.');
    }

    /**
     * Download a backup
     */
    public function download(DatabaseBackup $backup)
    {
        $path = $this->backupService->getBackupPath($backup->id);

        if ($path) {
            return response()->download($path, $backup->filename);
        }

        return back()->with('error', 'Backup file not found.');
    }
}

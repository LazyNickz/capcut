<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\DatabaseBackup;
use Illuminate\Support\Facades\DB;

class BackupService
{
    /**
     * Create a database backup
     */
    public function createBackup(): ?DatabaseBackup
    {
        $connection = config('database.default');
        $filename = 'backup_' . date('Y-m-d_His') . '.sql';
        $path = storage_path('backups/' . $filename);

        // Ensure backup directory exists
        if (!is_dir(storage_path('backups'))) {
            mkdir(storage_path('backups'), 0755, true);
        }

        try {
            if ($connection === 'sqlite') {
                return $this->createSqliteBackup($filename);
            }

            return $this->createMysqlBackup($filename);
        } catch (\Exception $e) {
            report($e);
            return null;
        }
    }

    /**
     * Create SQLite backup (simply copy the database file)
     */
    protected function createSqliteBackup(string $filename): ?DatabaseBackup
    {
        $dbPath = config('database.connections.sqlite.database');
        $backupPath = storage_path('backups/' . str_replace('.sql', '.sqlite', $filename));

        if (!file_exists($dbPath)) {
            return null;
        }

        // Copy the SQLite database file
        copy($dbPath, $backupPath);
        $size = filesize($backupPath);

        $backup = DatabaseBackup::create([
            'filename' => str_replace('.sql', '.sqlite', $filename),
            'size_bytes' => $size,
            'path' => $backupPath,
            'created_at' => now(),
        ]);

        ActivityLog::log(
            'backup.created',
            "SQLite backup created: {$backup->filename} ({$backup->file_size})",
            $backup
        );

        $this->cleanupOldBackups(7);

        return $backup;
    }

    /**
     * Create MySQL backup
     */
    protected function createMysqlBackup(string $filename): ?DatabaseBackup
    {
        $path = storage_path('backups/' . $filename);

        // Get database connection details
        $host = config('database.connections.mysql.host');
        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        $port = config('database.connections.mysql.port', 3306);

        // Build command with password handling
        $passwordPart = !empty($password) ? '-p' . escapeshellarg($password) : '';

        $command = sprintf(
            'mysqldump -h%s -P%s -u%s %s %s > %s 2>&1',
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($username),
            $passwordPart,
            escapeshellarg($database),
            escapeshellarg($path)
        );

        exec($command, $output, $returnVar);

        if ($returnVar !== 0 || !file_exists($path) || filesize($path) === 0) {
            // If it failed but created an error file, remove it
            if (file_exists($path) && filesize($path) < 1000) {
                $content = file_get_contents($path);
                if (str_contains($content, 'Error') || str_contains($content, 'Usage') || str_contains($content, 'mysqldump:')) {
                    unlink($path);
                }
            }

            // Fallback: Create a PHP-based backup
            return $this->createPhpMysqlBackup($filename);
        }

        $size = filesize($path);

        $backup = DatabaseBackup::create([
            'filename' => $filename,
            'size_bytes' => $size,
            'path' => $path,
            'created_at' => now(),
        ]);

        ActivityLog::log(
            'backup.created',
            "Database backup created: {$filename} ({$backup->file_size})",
            $backup
        );

        $this->cleanupOldBackups(7);

        return $backup;
    }

    /**
     * Create a PHP-based MySQL backup (for shared hosting without shell access)
     */
    protected function createPhpMysqlBackup(string $filename): ?DatabaseBackup
    {
        $path = storage_path('backups/' . $filename);

        try {
            $tables = DB::select('SHOW TABLES');
            $database = config('database.connections.mysql.database');
            $tableKey = "Tables_in_{$database}";

            $sql = "-- Database Backup\n";
            $sql .= "-- Generated: " . now()->toDateTimeString() . "\n\n";

            foreach ($tables as $table) {
                $tableName = $table->$tableKey;

                // Get create table statement
                $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
                $sql .= "\n\n-- Table: {$tableName}\n";
                $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                $sql .= $createTable[0]->{'Create Table'} . ";\n\n";

                // Get table data
                $rows = DB::table($tableName)->get();

                foreach ($rows as $row) {
                    $values = array_map(function ($value) {
                        if ($value === null) {
                            return 'NULL';
                        }
                        return "'" . addslashes($value) . "'";
                    }, (array) $row);

                    $sql .= "INSERT INTO `{$tableName}` VALUES (" . implode(', ', $values) . ");\n";
                }
            }

            file_put_contents($path, $sql);
            $size = filesize($path);

            $backup = DatabaseBackup::create([
                'filename' => $filename,
                'size_bytes' => $size,
                'path' => $path,
                'created_at' => now(),
            ]);

            ActivityLog::log(
                'backup.created',
                "Database backup created (PHP): {$filename}",
                $backup
            );

            $this->cleanupOldBackups(7);

            return $backup;
        } catch (\Exception $e) {
            report($e);
            return null;
        }
    }

    /**
     * Cleanup old backups
     */
    protected function cleanupOldBackups(int $keep = 7): void
    {
        $backups = DatabaseBackup::orderBy('created_at', 'desc')
            ->skip($keep)
            ->take(100)
            ->get();

        foreach ($backups as $backup) {
            if (file_exists($backup->path)) {
                unlink($backup->path);
            }
            $backup->delete();
        }
    }

    /**
     * Get list of backups
     */
    public function listBackups(): \Illuminate\Database\Eloquent\Collection
    {
        return DatabaseBackup::orderBy('created_at', 'desc')->get();
    }

    /**
     * Download a backup
     */
    public function getBackupPath(int $backupId): ?string
    {
        $backup = DatabaseBackup::find($backupId);

        if ($backup && file_exists($backup->path)) {
            return $backup->path;
        }

        return null;
    }
}

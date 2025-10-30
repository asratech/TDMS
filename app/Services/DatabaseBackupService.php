<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class DatabaseBackupService
{
    protected $backupPath;
    protected $maxBackups;

    public function __construct()
    {
        $this->backupPath = 'backups/database';
        $this->maxBackups = 10; // Keep only 10 latest backups
        
        // Ensure backup directory exists
        if (!Storage::disk('local')->exists($this->backupPath)) {
            Storage::disk('local')->makeDirectory($this->backupPath);
        }
    }

    /**
     * Create database backup
     */
    public function createBackup($description = null)
    {
        try {
            $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
            $filename = "backup_{$timestamp}.sql";
            $filepath = storage_path("app/{$this->backupPath}/{$filename}");

            // Get database configuration
            $database = config('database.connections.mysql.database');
            $username = config('database.connections.mysql.username');
            $password = config('database.connections.mysql.password');
            $host = config('database.connections.mysql.host');
            $port = config('database.connections.mysql.port', 3306);

            // Create mysqldump command with better error handling
            if (empty($password)) {
                $command = sprintf(
                    'mysqldump --user=%s --host=%s --port=%s --single-transaction --routines --triggers %s > %s 2>&1',
                    escapeshellarg($username),
                    escapeshellarg($host),
                    escapeshellarg($port),
                    escapeshellarg($database),
                    escapeshellarg($filepath)
                );
            } else {
                $command = sprintf(
                    'mysqldump --user=%s --password=%s --host=%s --port=%s --single-transaction --routines --triggers %s > %s 2>&1',
                    escapeshellarg($username),
                    escapeshellarg($password),
                    escapeshellarg($host),
                    escapeshellarg($port),
                    escapeshellarg($database),
                    escapeshellarg($filepath)
                );
            }

            // Execute backup command
            $output = [];
            $returnCode = 0;
            exec($command, $output, $returnCode);

            if ($returnCode !== 0) {
                Log::warning('mysqldump failed, trying PHP fallback method', [
                    'command' => $command,
                    'output' => $output,
                    'return_code' => $returnCode
                ]);

                // Try PHP fallback method
                return $this->createBackupWithPHP($description);
            }

            // Verify backup file was created and has content
            if (!file_exists($filepath) || filesize($filepath) === 0) {
                throw new \Exception('Backup file was not created or is empty');
            }

            // Create backup metadata
            $metadata = [
                'filename' => $filename,
                'filepath' => $filepath,
                'size' => filesize($filepath),
                'created_at' => Carbon::now()->toISOString(),
                'created_by' => auth()->user()->name ?? 'System',
                'description' => $description ?? 'Manual backup',
                'database' => $database,
                'tables_count' => $this->getTablesCount()
            ];

            // Save metadata
            $metadataFile = storage_path("app/{$this->backupPath}/{$timestamp}_metadata.json");
            file_put_contents($metadataFile, json_encode($metadata, JSON_PRETTY_PRINT));

            // Clean old backups
            $this->cleanOldBackups();

            Log::info('Database backup created successfully', $metadata);

            return [
                'success' => true,
                'message' => 'Backup berhasil dibuat',
                'filename' => $filename,
                'size' => $this->formatBytes($metadata['size']),
                'metadata' => $metadata
            ];

        } catch (\Exception $e) {
            Log::error('Database backup failed: ' . $e->getMessage());
            
            // Clean up failed backup file if exists
            if (isset($filepath) && file_exists($filepath)) {
                unlink($filepath);
            }

            return [
                'success' => false,
                'message' => 'Backup gagal: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Create backup using PHP (fallback method)
     */
    protected function createBackupWithPHP($description = null)
    {
        try {
            $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
            $filename = "backup_{$timestamp}.sql";
            $filepath = storage_path("app/{$this->backupPath}/{$filename}");

            // Get database configuration
            $database = config('database.connections.mysql.database');

            // Get all tables
            $tables = DB::select('SHOW TABLES');
            $tableColumn = 'Tables_in_' . $database;

            $sqlContent = "-- Database Backup Created: " . Carbon::now()->toDateTimeString() . "\n";
            $sqlContent .= "-- Database: {$database}\n";
            $sqlContent .= "-- Generated by: PHP Backup Method\n\n";
            $sqlContent .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

            foreach ($tables as $table) {
                $tableName = $table->$tableColumn;

                // Get table structure
                $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
                $sqlContent .= "-- Table structure for table `{$tableName}`\n";
                $sqlContent .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                $sqlContent .= $createTable[0]->{'Create Table'} . ";\n\n";

                // Get table data
                $rows = DB::table($tableName)->get();
                if ($rows->count() > 0) {
                    $sqlContent .= "-- Dumping data for table `{$tableName}`\n";
                    $sqlContent .= "INSERT INTO `{$tableName}` VALUES\n";

                    $values = [];
                    foreach ($rows as $row) {
                        $rowData = [];
                        foreach ($row as $value) {
                            if (is_null($value)) {
                                $rowData[] = 'NULL';
                            } else {
                                $rowData[] = "'" . addslashes($value) . "'";
                            }
                        }
                        $values[] = '(' . implode(',', $rowData) . ')';
                    }

                    $sqlContent .= implode(",\n", $values) . ";\n\n";
                }
            }

            $sqlContent .= "SET FOREIGN_KEY_CHECKS=1;\n";

            // Write to file
            if (file_put_contents($filepath, $sqlContent) === false) {
                throw new \Exception('Failed to write backup file');
            }

            // Verify backup file was created and has content
            if (!file_exists($filepath) || filesize($filepath) === 0) {
                throw new \Exception('Backup file was not created or is empty');
            }

            // Create backup metadata
            $metadata = [
                'filename' => $filename,
                'filepath' => $filepath,
                'size' => filesize($filepath),
                'created_at' => Carbon::now()->toISOString(),
                'created_by' => auth()->user()->name ?? 'System',
                'description' => $description ?? 'PHP fallback backup',
                'database' => $database,
                'tables_count' => count($tables),
                'method' => 'PHP'
            ];

            // Save metadata
            $metadataFile = storage_path("app/{$this->backupPath}/{$timestamp}_metadata.json");
            file_put_contents($metadataFile, json_encode($metadata, JSON_PRETTY_PRINT));

            // Clean old backups
            $this->cleanOldBackups();

            Log::info('Database backup created successfully using PHP method', $metadata);

            return [
                'success' => true,
                'message' => 'Backup berhasil dibuat (PHP method)',
                'filename' => $filename,
                'size' => $this->formatBytes($metadata['size']),
                'metadata' => $metadata
            ];

        } catch (\Exception $e) {
            Log::error('PHP backup method failed: ' . $e->getMessage());

            // Clean up failed backup file if exists
            if (isset($filepath) && file_exists($filepath)) {
                unlink($filepath);
            }

            return [
                'success' => false,
                'message' => 'PHP backup failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Restore database from backup
     */
    public function restoreBackup($filename)
    {
        try {
            $filepath = storage_path("app/{$this->backupPath}/{$filename}");

            if (!file_exists($filepath)) {
                throw new \Exception('Backup file not found');
            }

            // Get database configuration
            $database = config('database.connections.mysql.database');
            $username = config('database.connections.mysql.username');
            $password = config('database.connections.mysql.password');
            $host = config('database.connections.mysql.host');
            $port = config('database.connections.mysql.port', 3306);

            // Try mysql command first
            if (empty($password)) {
                $command = sprintf(
                    'mysql --user=%s --host=%s --port=%s %s < %s 2>&1',
                    escapeshellarg($username),
                    escapeshellarg($host),
                    escapeshellarg($port),
                    escapeshellarg($database),
                    escapeshellarg($filepath)
                );
            } else {
                $command = sprintf(
                    'mysql --user=%s --password=%s --host=%s --port=%s %s < %s 2>&1',
                    escapeshellarg($username),
                    escapeshellarg($password),
                    escapeshellarg($host),
                    escapeshellarg($port),
                    escapeshellarg($database),
                    escapeshellarg($filepath)
                );
            }

            // Execute restore command
            $output = [];
            $returnCode = 0;
            exec($command, $output, $returnCode);

            if ($returnCode !== 0) {
                Log::warning('mysql restore failed, trying PHP method', [
                    'command' => $command,
                    'output' => $output,
                    'return_code' => $returnCode
                ]);

                // Try PHP fallback method
                return $this->restoreWithPHP($filepath);
            }

            Log::info('Database restored successfully from: ' . $filename);

            return [
                'success' => true,
                'message' => 'Database berhasil direstore dari backup: ' . $filename
            ];

        } catch (\Exception $e) {
            Log::error('Database restore failed: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Restore gagal: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Restore database using PHP (fallback method)
     */
    protected function restoreWithPHP($filepath)
    {
        try {
            if (!file_exists($filepath)) {
                throw new \Exception('Backup file not found');
            }

            $sqlContent = file_get_contents($filepath);
            if ($sqlContent === false) {
                throw new \Exception('Failed to read backup file');
            }

            // Split SQL content into individual statements
            $statements = array_filter(
                array_map('trim', explode(';', $sqlContent)),
                function($statement) {
                    return !empty($statement) && !str_starts_with($statement, '--');
                }
            );

            DB::beginTransaction();

            try {
                // Disable foreign key checks
                DB::statement('SET FOREIGN_KEY_CHECKS=0');

                foreach ($statements as $statement) {
                    if (!empty(trim($statement))) {
                        DB::statement($statement);
                    }
                }

                // Re-enable foreign key checks
                DB::statement('SET FOREIGN_KEY_CHECKS=1');

                DB::commit();

                Log::info('Database restored successfully using PHP method from: ' . basename($filepath));

                return [
                    'success' => true,
                    'message' => 'Database berhasil direstore menggunakan PHP method dari backup: ' . basename($filepath)
                ];

            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error('PHP restore method failed: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'PHP restore failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get list of available backups
     */
    public function getBackupsList()
    {
        try {
            $backups = [];
            $files = Storage::disk('local')->files($this->backupPath);

            foreach ($files as $file) {
                if (str_ends_with($file, '.sql')) {
                    $filename = basename($file);
                    $filepath = storage_path("app/{$file}");
                    $metadataFile = str_replace('.sql', '_metadata.json', $filepath);

                    $backup = [
                        'filename' => $filename,
                        'size' => $this->formatBytes(filesize($filepath)),
                        'created_at' => Carbon::createFromTimestamp(filemtime($filepath))->toISOString(),
                        'created_at_formatted' => Carbon::createFromTimestamp(filemtime($filepath))->format('d/m/Y H:i:s'),
                        'description' => 'Manual backup'
                    ];

                    // Load metadata if exists
                    if (file_exists($metadataFile)) {
                        $metadata = json_decode(file_get_contents($metadataFile), true);
                        if ($metadata) {
                            $backup = array_merge($backup, $metadata);
                            $backup['created_at_formatted'] = Carbon::parse($metadata['created_at'])->format('d/m/Y H:i:s');
                            // Keep ISO format for parsing
                            $backup['created_at'] = $metadata['created_at'];
                        }
                    }

                    $backups[] = $backup;
                }
            }

            // Sort by creation date (newest first)
            usort($backups, function($a, $b) {
                $timeA = isset($a['created_at']) ? strtotime($a['created_at']) : 0;
                $timeB = isset($b['created_at']) ? strtotime($b['created_at']) : 0;
                return $timeB - $timeA;
            });

            return $backups;

        } catch (\Exception $e) {
            Log::error('Failed to get backups list: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Delete backup file
     */
    public function deleteBackup($filename)
    {
        try {
            $filepath = storage_path("app/{$this->backupPath}/{$filename}");
            $metadataFile = str_replace('.sql', '_metadata.json', $filepath);

            if (file_exists($filepath)) {
                unlink($filepath);
            }

            if (file_exists($metadataFile)) {
                unlink($metadataFile);
            }

            Log::info('Backup deleted: ' . $filename);

            return [
                'success' => true,
                'message' => 'Backup berhasil dihapus'
            ];

        } catch (\Exception $e) {
            Log::error('Failed to delete backup: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Gagal menghapus backup: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Download backup file
     */
    public function downloadBackup($filename)
    {
        $filepath = storage_path("app/{$this->backupPath}/{$filename}");

        if (!file_exists($filepath)) {
            return null;
        }

        return response()->download($filepath);
    }

    /**
     * Clean old backups (keep only latest N backups)
     */
    protected function cleanOldBackups()
    {
        try {
            $backups = $this->getBackupsList();

            if (count($backups) > $this->maxBackups) {
                $backupsToDelete = array_slice($backups, $this->maxBackups);

                foreach ($backupsToDelete as $backup) {
                    $this->deleteBackup($backup['filename']);
                }

                Log::info('Cleaned ' . count($backupsToDelete) . ' old backups');
            }

        } catch (\Exception $e) {
            Log::error('Failed to clean old backups: ' . $e->getMessage());
        }
    }

    /**
     * Get tables count in database
     */
    protected function getTablesCount()
    {
        try {
            $tables = DB::select('SHOW TABLES');
            return count($tables);
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Format bytes to human readable format
     */
    protected function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * Check if mysqldump is available
     */
    public function checkMysqlDumpAvailable()
    {
        $output = [];
        $returnCode = 0;
        exec('mysqldump --version 2>&1', $output, $returnCode);

        $available = $returnCode === 0;

        if (!$available) {
            Log::info('mysqldump not available, will use PHP fallback method for backups');
        }

        return $available;
    }

    /**
     * Get database info
     */
    public function getDatabaseInfo()
    {
        try {
            $database = config('database.connections.mysql.database');
            $tables = DB::select('SHOW TABLES');
            $size = DB::select("SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 1) AS 'size' FROM information_schema.tables WHERE table_schema = ?", [$database]);

            return [
                'database' => $database,
                'tables_count' => count($tables),
                'size' => ($size[0]->size ?? 0) . ' MB'
            ];

        } catch (\Exception $e) {
            return [
                'database' => config('database.connections.mysql.database'),
                'tables_count' => 0,
                'size' => 'Unknown'
            ];
        }
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DatabaseBackupService;
use App\Models\Configuration;
use Carbon\Carbon;

class CleanupBackupsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:cleanup {--force : Force cleanup without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up old database backups based on retention policy';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting backup cleanup...');

        $backupService = new DatabaseBackupService();
        
        // Get retention settings
        $retentionDays = (int) Configuration::getValue('backup_retention_days', '30');
        $maxBackups = (int) Configuration::getValue('max_backup_files', '10');

        $this->info("Retention policy: {$retentionDays} days, max {$maxBackups} files");

        // Get all backups
        $backups = $backupService->getBackupsList();
        $this->info("Found " . count($backups) . " backup files");

        if (empty($backups)) {
            $this->info('No backups found to clean up.');
            return 0;
        }

        $toDelete = [];

        // Check by retention days (if not 0)
        if ($retentionDays > 0) {
            $cutoffDate = Carbon::now()->subDays($retentionDays);
            
            foreach ($backups as $backup) {
                $backupDate = Carbon::parse($backup['created_at']);
                
                if ($backupDate->lt($cutoffDate)) {
                    $toDelete[] = [
                        'filename' => $backup['filename'],
                        'reason' => "older than {$retentionDays} days",
                        'date' => $backup['created_at']
                    ];
                }
            }
        }

        // Check by max files count
        if (count($backups) > $maxBackups) {
            $excessBackups = array_slice($backups, $maxBackups);
            
            foreach ($excessBackups as $backup) {
                // Avoid duplicates
                $alreadyMarked = false;
                foreach ($toDelete as $marked) {
                    if ($marked['filename'] === $backup['filename']) {
                        $alreadyMarked = true;
                        break;
                    }
                }
                
                if (!$alreadyMarked) {
                    $toDelete[] = [
                        'filename' => $backup['filename'],
                        'reason' => "exceeds max files limit ({$maxBackups})",
                        'date' => $backup['created_at']
                    ];
                }
            }
        }

        if (empty($toDelete)) {
            $this->info('✅ No backups need to be cleaned up.');
            return 0;
        }

        // Show files to be deleted
        $this->warn("Files to be deleted:");
        $this->table(
            ['Filename', 'Date', 'Reason'],
            array_map(function($item) {
                return [$item['filename'], $item['date'], $item['reason']];
            }, $toDelete)
        );

        // Confirm deletion
        if (!$this->option('force')) {
            if (!$this->confirm('Do you want to delete these ' . count($toDelete) . ' backup files?')) {
                $this->info('Cleanup cancelled.');
                return 0;
            }
        }

        // Delete files
        $deleted = 0;
        $failed = 0;

        foreach ($toDelete as $item) {
            $result = $backupService->deleteBackup($item['filename']);
            
            if ($result['success']) {
                $this->info("✅ Deleted: {$item['filename']}");
                $deleted++;
            } else {
                $this->error("❌ Failed to delete: {$item['filename']} - {$result['message']}");
                $failed++;
            }
        }

        $this->info("\n📊 Cleanup Summary:");
        $this->info("   Deleted: {$deleted} files");
        
        if ($failed > 0) {
            $this->warn("   Failed: {$failed} files");
        }

        $this->info("✅ Backup cleanup completed!");

        return 0;
    }
}

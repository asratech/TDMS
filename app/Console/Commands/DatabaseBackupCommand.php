<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DatabaseBackupService;

class DatabaseBackupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:database {--description= : Description for the backup}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a database backup';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting database backup...');

        $backupService = new DatabaseBackupService();
        $description = $this->option('description') ?? 'Automated backup via command';

        $result = $backupService->createBackup($description);

        if ($result['success']) {
            $this->info('✅ ' . $result['message']);
            $this->info('📁 Filename: ' . $result['filename']);
            $this->info('📊 Size: ' . $result['size']);
        } else {
            $this->error('❌ ' . $result['message']);
            return 1;
        }

        return 0;
    }
}

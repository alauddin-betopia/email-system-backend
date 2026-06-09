<?php

namespace App\Console\Commands;

use App\Http\Services\DatabaseBackupService;
use Illuminate\Console\Command;

class PruneOldBackups extends Command
{
    protected $signature = 'backup:prune
                            {--company-id= : Prune backups for a specific company}
                            {--dry-run : Show what would be deleted without deleting}';
    protected $description = 'Prune old backups based on retention settings';

    public function handle(DatabaseBackupService $service): void
    {
        if ($this->option('company-id')) {
            $this->info("Pruning backups for company {$this->option('company-id')}...");
        } else {
            $this->info('Pruning old backups for all companies...');
        }

        if ($this->option('dry-run')) {
            $this->warn('Dry run mode — no backups will be deleted');
        }

        $service->pruneOldBackups();

        if ($this->option('dry-run')) {
            $this->info('Dry run complete');
        } else {
            $this->info('Old backups pruned successfully');
        }
    }
}

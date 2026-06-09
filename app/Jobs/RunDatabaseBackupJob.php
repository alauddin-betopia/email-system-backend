<?php

namespace App\Jobs;

use App\Models\DatabaseBackup;
use App\Http\Services\DatabaseBackupService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RunDatabaseBackupJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public DatabaseBackup $backup;

    public function __construct(DatabaseBackup $backup)
    {
        $this->backup = $backup;
    }

    public function handle(DatabaseBackupService $service): void
    {
        $service->runBackup($this->backup);
    }
}

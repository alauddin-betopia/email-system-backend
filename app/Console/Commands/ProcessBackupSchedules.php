<?php

namespace App\Console\Commands;

use App\Models\BackupSchedule;
use App\Models\DatabaseBackup;
use App\Jobs\RunDatabaseBackupJob;
use Illuminate\Console\Command;

class ProcessBackupSchedules extends Command
{
    protected $signature = 'backup:process-schedules';
    protected $description = 'Process due backup schedules and trigger backups';

    public function handle(): void
    {
        $schedules = BackupSchedule::where('is_active', true)->get();

        foreach ($schedules as $schedule) {
            $nextRun = $schedule->next_run_at?->timestamp;

            if (!$nextRun || now()->timestamp < $nextRun) {
                continue;
            }

            $this->info("Triggering scheduled backup for company {$schedule->company_id}");

            $backup = DatabaseBackup::create([
                'company_id' => $schedule->company_id,
                'created_by' => $schedule->created_by,
                'name' => 'Scheduled Backup - ' . now()->format('Y-m-d H:i:s'),
                'type' => 'scheduled',
                'status' => 'pending',
                'database_driver' => config('database.default'),
                'database_name' => config('database.connections.' . config('database.default') . '.database'),
            ]);

            RunDatabaseBackupJob::dispatch($backup);

            $schedule->last_run_at = now();
            $schedule->next_run_at = app(\App\Http\Services\DatabaseBackupService::class)
                ->calculateNextRun($schedule);
            $schedule->save();
        }
    }
}

<?php

namespace App\Console\Commands;

use App\Models\Campaign;
use Illuminate\Console\Command;
use App\Models\CampaignSchedule;
use App\Models\CampaignRecipient;
use App\Jobs\SendCampaignEmailJob;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessCampaignSchedules extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'campaigns:process-schedules';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Find due campaign schedules and dispatch email jobs to the queue.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Processing campaign schedules...');

        // Log::info("Initial: Process Campaign Schedules");

        // Get all active schedules
        $schedules = CampaignSchedule::where('status', 1)
            ->with('campaign') // Eager load campaign
            ->get();

        $dueSchedules = $schedules->filter(function ($schedule) {
            // Get the current time in the schedule's timezone
            $nowInScheduleTz = now()->setTimezone($schedule->timezone);

            // Check if the schedule is due in its own timezone
            return $schedule->next_run_at->setTimezone($schedule->timezone) <= $nowInScheduleTz ||
                $schedule->scheduled_at->setTimezone($schedule->timezone) <= $nowInScheduleTz;
        });

        foreach ($dueSchedules as $schedule) {
            $campaign = $schedule->campaign;
            // Avoid processing if campaign is already being processed or completed
            if (in_array($campaign->status, ['sending', 'sent'])) {
                $this->line("Campaign ID {$campaign->id} is already '{$campaign->status}'. Skipping.");
                continue;
            }

            $this->info("Processing campaign: {$campaign->name} (ID: {$campaign->id})");

            // Update campaign status to 'sending' to prevent other processes from picking it up
            $campaign->update(['status' => Campaign::STATUS_RUNNING]);
            // Find all pending recipients for this campaign
            $pendingRecipients = $campaign->recipients()->where('status', 'pending')->get();

            if ($pendingRecipients->isEmpty()) {
                $this->line("No pending recipients for campaign ID {$campaign->id}. Marking as sent.");

                $campaign->update(['status' => Campaign::STATUS_COMPLETED]);
                continue;
            }

            // Dispatch a job for each recipient
            foreach ($pendingRecipients as $recipient) {
                $recipient->update(['status' => 'queued', 'queued_at' => now()]);

                // Log::info("Initial: Mail Dispatch", ['Campaign ' => $recipient]);

                SendCampaignEmailJob::dispatch($recipient);
            }

            $this->line("Dispatched {$pendingRecipients->count()} jobs for campaign ID {$campaign->id}.");

            // Update the schedule for the next run
            $this->updateSchedule($schedule);

            if ($schedule->schedule_type === CampaignSchedule::TYPE_ONE_TIME) {
                // For one-time schedules, mark the campaign as sent after processing
                $campaign->update(['status' => Campaign::STATUS_COMPLETED]);
            } else {
                // For recurring schedules, set campaign status back to 'scheduled'
                $campaign->update(['status' => Campaign::STATUS_SCHEDULED]);
            }
        }

        $this->info('Schedule processing complete.');
        return 0;
    }

    /**
     * Update the schedule for its next run time.
     *
     * @param \App\Models\CampaignSchedule $schedule
     * @return void
     */
    protected function updateSchedule(CampaignSchedule $schedule)
    {
        // Get the current time in the schedule's timezone
        $nowInScheduleTz = now()->setTimezone($schedule->timezone);

        // If it's a one-time schedule, deactivate it
        if (is_null($schedule->recurring_type)) {
            $schedule->update(['status' => 0]);
            return;
        }

        // Update next_run_at based on recurring type in the schedule's timezone
        switch ($schedule->recurring_type) {
            case CampaignSchedule::RECUR_DAILY:
                $nextRun = $nowInScheduleTz->copy()->addDay();
                break;
            case CampaignSchedule::RECUR_WEEKLY:
                $nextRun = $nowInScheduleTz->copy()->addWeek();
                break;
            case CampaignSchedule::RECUR_MONTHLY:
                $nextRun = $nowInScheduleTz->copy()->addMonth();
                break;
            case CampaignSchedule::RECUR_YEARLY:
                $nextRun = $nowInScheduleTz->copy()->addYear();
                break;
            default:
                $nextRun = $nowInScheduleTz->copy()->addDay();
                break;
        }

        // Convert back to UTC for storage
        $schedule->update(['next_run_at' => $nextRun->setTimezone('UTC')]);
    }
}

<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('campaigns:process-schedules')
    ->everyMinute()
    ->withoutOverlapping()
    ->runInBackground();

// SES SQS polling — only needed for "ses" or "hybrid" drivers
$trackingDriver = env('EMAIL_TRACKING_DRIVER', 'direct');
if ($trackingDriver !== 'direct') {
    Schedule::command('app:process-ses-campaign-email-queue')
        ->everyMinute()
        ->withoutOverlapping()
        ->runInBackground();

    Schedule::command('app:process-ses-email-queue')
        ->everyMinute()
        ->withoutOverlapping()
        ->runInBackground();
}

Schedule::command('backup:process-schedules')
    ->everyMinute()
    ->withoutOverlapping()
    ->runInBackground();

Schedule::command('backup:prune')
    ->daily()
    ->withoutOverlapping()
    ->runInBackground();

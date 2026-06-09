<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmailTrackingService
{
    /**
     * Record an email event based on the configured driver.
     *
     * Supported event types: Send, Delivery, Open, Bounce, Complaint, Reject, Click
     *
     * @param string $eventType  SES-compatible event type (Send, Delivery, Open, etc.)
     * @param array  $data       Context data: email_id, recipient_email, message_id, campaign_id, payload
     */
    public function recordEvent(string $eventType, array $data = []): void
    {
        $driver = config('email-tracking.driver', 'direct');

        if ($driver === 'ses') {
            // SES driver: events come from SQS polling only.
            // Do NOT insert directly here.
            return;
        }

        if (!config('email-tracking.insert_send_on_dispatch', true) && $eventType === 'Send') {
            return;
        }

        try {
            $payload = array_merge(
                ['event_type' => $eventType, 'recorded_via' => $driver],
                $data['payload'] ?? []
            );

            $row = [
                'message_id'      => $data['message_id'] ?? null,
                'event_type'      => $eventType,
                'recipient_email' => $data['recipient_email'] ?? null,
                'email_id'        => $data['email_id'] ?? null,
                'payload'         => json_encode($payload),
                'created_at'      => now(),
            ];

            DB::table('email_events')->insert($row);

            Log::debug('EmailTrackingService: event recorded', [
                'event_type' => $eventType,
                'email_id'   => $data['email_id'] ?? null,
            ]);
        } catch (\Throwable $e) {
            Log::error('EmailTrackingService: failed to record event', [
                'event_type' => $eventType,
                'error'      => $e->getMessage(),
            ]);
        }
    }
}

<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Email Tracking Driver
    |--------------------------------------------------------------------------
    |
    | Controls how email events (Send, Delivery, Open, Bounce) are recorded
    | into the email_events table.
    |
    | Supported drivers:
    |   "direct"  - Insert events synchronously from SendEmailJob.
    |               No AWS SES SQS polling needed. Works with any SMTP.
    |   "ses"     - Rely on AWS SES SNS -> SQS -> ProcessSesEmailQueue.
    |               Requires AWS SES for sending. No direct inserts.
    |   "hybrid"  - Insert Send directly from job + poll SES SQS for
    |               Delivery/Open/Bounce. Best of both worlds.
    |
    */
    'driver' => env('EMAIL_TRACKING_DRIVER', 'direct'),

    /*
    |--------------------------------------------------------------------------
    | Record "Send" event on email dispatch
    |--------------------------------------------------------------------------
    |
    | When true, SendEmailJob and SendCampaignEmailJob insert a "Send" event
    | into email_events / campaign_email_events right after sending.
    | Only applies to "direct" and "hybrid" drivers.
    |
    */
    'insert_send_on_dispatch' => env('EMAIL_TRACKING_INSERT_SEND', true),

    /*
    |--------------------------------------------------------------------------
    | Open Tracking Pixel
    |--------------------------------------------------------------------------
    |
    | When enabled, a 1x1 tracking pixel is appended to outgoing emails.
    | The pixel URL hits this app to record an "Open" event.
    |
    */
    'tracking_pixel_enabled' => env('EMAIL_TRACKING_PIXEL', true),
    'tracking_pixel_url' => env('EMAIL_TRACKING_PIXEL_URL', '/api/v1/email/track-open'),

    /*
    |--------------------------------------------------------------------------
    | AWS SES / SQS Configuration (for "ses" and "hybrid" drivers)
    |--------------------------------------------------------------------------
    |
    */
    'ses' => [
        'queue_url' => env('SES_EVENTS_SQS_URL', ''),
        'region'    => env('SES_EVENTS_SQS_REGION', 'us-east-1'),
        'key'       => env('SES_EVENTS_SQS_KEY', env('AWS_ACCESS_KEY_ID', '')),
        'secret'    => env('SES_EVENTS_SQS_SECRET', env('AWS_SECRET_ACCESS_KEY', '')),
    ],

    /*
    |--------------------------------------------------------------------------
    | Webhook Configuration (for "webhook" / "hybrid" drivers)
    |--------------------------------------------------------------------------
    |
    | When using Brevo/Sendinblue, configure their webhook to POST to
    | the endpoint below. The secret is used to validate signatures.
    |
    */
    'webhook' => [
        'brevo_secret' => env('BREVO_WEBHOOK_SECRET', ''),
        'endpoint'     => '/api/v1/email/webhooks/brevo',
    ],
];

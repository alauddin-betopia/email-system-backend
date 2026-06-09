<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use Aws\Ses\SesClient;
use Aws\Exception\AwsException;
use Aws\Sqs\SqsClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ProcessSesEmailQueue extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:process-ses-email-queue';

    protected $description = 'Process AWS SES events from SQS';

    public function handle()
    {
        try {

            $driver = config('email-tracking.driver', 'direct');
            $queueUrl = config('email-tracking.ses.queue_url');

            if ($driver === 'direct') {
                $this->info('Driver is set to "direct" — SES SQS polling not needed. Skipping.');
                return 0;
            }

            if (!$queueUrl) {
                $this->error('Missing SES_EVENTS_SQS_URL in .env');
                return 1;
            }

            $sqs = new SqsClient([
                'version' => 'latest',
                'region'  => config('email-tracking.ses.region', 'us-east-1'),
                'credentials' => [
                    'key'    => config('email-tracking.ses.key'),
                    'secret' => config('email-tracking.ses.secret'),
                ],
            ]);

            // Single poll (no loop in controller)
            $resp = $sqs->receiveMessage([
                'QueueUrl'            => $queueUrl,
                'MaxNumberOfMessages' => 10,
                'WaitTimeSeconds'     => 5,
                'VisibilityTimeout'   => 30,
            ]);

            $messages = $resp->get('Messages') ?? [];

            // if (empty($messages)) {
            //     return response()->json([
            //         'success' => true,
            //         'message' => 'No messages found'
            //     ]);
            // }

            if (empty($messages)) {
                $this->info(now()->toDateTimeString(). ' No messages found');
                return 0;
            }

            foreach ($messages as $m) {

                $receiptHandle = $m['ReceiptHandle'];
                // $body = json_decode($m['Body'], true);

                // if (!isset($body['Message'])) {
                //     continue;
                // }

                // $ses = json_decode($body['Message'], true);
                // if (!is_array($ses)) {
                //     continue;
                // }

                // $eventType  = $ses['eventType'] ?? null;

                $body = json_decode($m['Body'], true);

                // Ignore non-notification
                if (!isset($body['Type']) || $body['Type'] !== 'Notification') {
                    continue;
                }

                // Decode actual message
                $messageContent = $body['Message'] ?? null;

                if (!$messageContent) {
                    continue;
                }

                $ses = json_decode($messageContent, true);

                // 🔥 THIS IS IMPORTANT
                if (!isset($ses['eventType'])) {
                    continue; // not an SES event
                }

                $eventType = $ses['eventType'];

                $messageId  = $ses['mail']['messageId'] ?? null;
                $recipients = $ses['mail']['destination'] ?? [];
                $tags       = $ses['mail']['tags'] ?? [];

                $campaignId = $tags['campaign_id'][0] ?? null;
                $email_id = $tags['email_id'][0] ?? null;

                DB::transaction(function () use (
                    $ses,
                    $eventType,
                    $messageId,
                    $recipients,
                    $campaignId,
                    $email_id
                ) {

                    foreach ($recipients as $to) {

                        DB::table('email_events')->insert([
                            'message_id'      => $messageId,
                            'event_type'      => $eventType,
                            'recipient_email' => $to,
                            'email_id'        => $email_id,
                            'payload'         => json_encode(value: $ses),
                            'created_at'      => now(),
                            // 'updated_at'      => now(),
                        ]);
                    }
                });

                // Delete after successful processing
                $sqs->deleteMessage([
                    'QueueUrl'      => $queueUrl,
                    'ReceiptHandle' => $receiptHandle,
                ]);
            }

            // return response()->json([
            //     'success' => true,
            //     'message' => 'Messages processed successfully',
            //     'count'   => count($messages),
            //     'data'    => $messages
            // ]);
            $this->info(now()->toDateTimeString().  ' Messages processed successfully: ' . count($messages));
            return 0;
        } catch (\Throwable $e) {
            \Log::error('SES SQS Error: ' . $e->getMessage());
            $this->error('Error: ' . $e->getMessage());
            return 1;
        }
    }
}
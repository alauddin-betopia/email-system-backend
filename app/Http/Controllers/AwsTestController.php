<?php

namespace App\Http\Controllers;

use Aws\Ses\SesClient;
use Aws\Exception\AwsException;
use Aws\Sqs\SqsClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AwsTestController extends Controller
{
    public function testSesConnection1(): JsonResponse
    {
        try {

            // $client = new SesClient([
            //     'version' => 'latest',
            //     'region'  => config('services.aws.region'),
            //     'credentials' => [
            //         'key'    => config('services.aws.key'),
            //         'secret' => config('services.aws.secret'),
            //     ],
            // ]);

            $client = new SesClient([
                'version' => 'latest',
                'region'  => 'us-east-1',
                'credentials' => [
                    'key'    => 'AKIAZ5TC5IDCLO2MN4GN',
                    'secret' => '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',
                ],
            ]);

            // Lightweight call — just fetch identity list
            $result = $client->listIdentities([
                'MaxItems' => 1
            ]);

            return response()->json([
                'success' => true,
                'message' => 'AWS SES connection successful',
                'data'    => $result->get('Identities')
            ]);
        } catch (AwsException $e) {
            return response()->json([
                'success' => false,
                'message' => 'AWS connection failed',
                'error'   => $e->getAwsErrorMessage()
            ], 500);
        }
    }

    public function testSesConnection()
    {
        try {

            // $queueUrl = env('SES_EVENTS_SQS_URL');
            $queueUrl = 'https://sqs.us-east-1.amazonaws.com/682033496260/ses-events-queue';

            if (!$queueUrl) {
                return response()->json([
                    'success' => false,
                    'message' => 'Missing SES_EVENTS_SQS_URL in .env'
                ], 500);
            }

            $sqs = new SqsClient([
                'version' => 'latest',
                'region'  => 'us-east-1',
                'credentials' => [
                    'key'    => 'AKIAZ5TC5IDCLO2MN4GN',
                    'secret' => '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',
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

            if (empty($messages)) {
                return response()->json([
                    'success' => true,
                    'message' => 'No messages found'
                ]);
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
                            'campaign_id'     => $campaignId,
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

            return response()->json([
                'success' => true,
                'message' => 'Messages processed successfully',
                'count'   => count($messages),
                'data'    => $messages
            ]);
        } catch (\Throwable $e) {

            \Log::error('SES SQS Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }    
}

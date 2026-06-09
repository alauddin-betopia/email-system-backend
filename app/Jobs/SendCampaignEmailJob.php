<?php

namespace App\Jobs;

use Exception;
use App\Models\SendLog;
// use App\Models\Settings;
use Illuminate\Support\Str;
use App\Models\DeliveredMail;
use Illuminate\Bus\Queueable;
use App\Models\CampaignRecipient;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Config;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Mail\CampaignMailable; // We will create this next
use App\Models\Campaign;
use App\Models\SettingSmtp;
use App\Services\EmailTrackingService;

class SendCampaignEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [10, 30, 60]; // Retry delays in seconds

    protected CampaignRecipient $recipient;

    /**
     * Create a new job instance.
     */
    public function __construct(CampaignRecipient $recipient)
    {
        $this->recipient = $recipient;
        // Log::info("SendCampaignEmailJob: Initialized for recipient ID {$recipient->id}");
    }

    /**
     * Execute the job.
     */
    // public function handle()
    // {
    //     // Reload recipient with relationships to avoid N+1 queries
    //     $recipient = $this->recipient->load(['campaign.template', 'contact']);
    //     $companyId = $recipient->campaign->company_id;

    //     $campaignId = $recipient->campaign->id;

    //     // Log::info("SendCampaignEmailJob: Initialized for recipient {$recipient}");
    //     // Log::info("SendCampaignEmailJob: Initialized for campaign =={$recipient->campaign}");
    //     // Log::info("SendCampaignEmailJob: Initialized for campaign ID 3=={$campaignId}");

    //     if (!$recipient->contact) {
    //         $this->logResult($recipient->id, 'failed', 'Recipient contact not found.', $companyId ?? null);
    //         return;
    //     }


    //     // Override mail config from DB
    //     // if ($companyId) {
    //     //     }
    //     $this->setMailConfig();

    //     try {
    //         $mailable = new CampaignMailable($recipient->campaign, $recipient->contact, $recipient);

    //         Mail::to($recipient->contact->email)->send($mailable);

    //         // Update recipient status
    //         $recipient->update(['status' => 'sent', 'sent_at' => now()]);

    //         $this->logResult($campaignId, 'delivered', 'Email sent successfully.', $companyId);
    //         $this->deliveredLog($recipient->contact->id, $recipient->contact->email, $campaignId, $companyId);
    //     } catch (Exception $e) {
    //         // Mark failed
    //         $recipient->update(['status' => 'failed']);

    //         $this->logResult($campaignId, 'failed', $e->getMessage(), $companyId);

    //         // Let the queue handle retry
    //         throw $e;
    //     }
    // }

    public function handle()
    {
        // Reload recipient with relationships to avoid N+1 queries
        $recipient = $this->recipient->load(['campaign.template', 'contact']);

        if (!$recipient->contact) {
            $this->logResult($recipient->id, 'failed', 'Recipient contact not found.', null);
            logger()->warning('----- Recipient contact not found -----', [
                'recipient_id' => $recipient->id,
            ]);
            return;
        }

        $companyId = $recipient->contact->company_id;
        $campaignId = $recipient->campaign->id;

        logger()->info('----- SendCampaignEmailJob START -----', [
            'recipient' => $recipient,
            'recipient_id' => $recipient->id,
            'campaign_id'  => $campaignId,
            'company_id'   => $companyId,
        ]);

        // Load settings like before
        $settings = null;

        $campaign = Campaign::where('id', $campaignId)->first();

        // if ($companyId) {
        //     $settings = SettingSmtp::where('company_id', $companyId)->first();
        // }
        if ($campaign->setting_smtp_id) {
            $settings = SettingSmtp::where('id', $campaign->setting_smtp_id)->first();
        }

        // fallback to global settings
        if (!$campaign->setting_smtp_id) {
            $settings = SettingSmtp::first();
        }

        logger()->info('----- SMTP Settings Loaded -----', [
            'company_id' => $companyId,
            'from'       => $settings?->mail_from_address ?? 'not set',
            'mailer'     => $settings?->mail_mailer ?? 'default',
            'host'       => $settings?->mail_host ?? 'default',
        ]);

        try {
            // $mailable = new CampaignMailable($recipient->campaign, $recipient->contact, $recipient);

            // Use dynamic SMTP mailer per company
            // $mailer = app('mail.manager')->build([
            //     'transport'  => 'smtp',
            //     'host'       => $settings->mail_host,
            //     'port'       => $settings->mail_port,
            //     'username'   => $settings->mail_username,
            //     'password'   => $settings->mail_password,
            //     'encryption' => $settings->mail_encryption,
            //     'from'       => [
            //         'address' => $settings->mail_from_address,
            //         'name'    => $settings->mail_from_name,
            //     ],
            // ]);

            $mailer = app('mail.manager')->build([
                'transport'  => 'smtp',
                'host'       => $settings->mail_host,
                'port'       => $settings->mail_port,
                'username'   => $settings->mail_username,
                'password'   => $settings->mail_password,
                'encryption' => $settings->mail_encryption,
                'timeout'    => 30,
                'from'       => [
                    'address' => $settings->mail_from_address,
                    'name'    => $settings->mail_from_name,
                ],
            ]);



                $mailable = new \App\Mail\CampaignMailable($recipient->campaign, $recipient->contact, $recipient);

                $mailable->from(
                    $settings->mail_from_address,
                    $settings->mail_from_name
                );

                // Attach SES Configuration Set Header
                $mailable->withSymfonyMessage(function ($message) use ($campaignId) {
                    $message->getHeaders()->addTextHeader(
                        'X-SES-CONFIGURATION-SET',
                        'campaign-events'
                    );

                    // 2) Tags (become mail.tags in event payload)
                    $message->getHeaders()->addTextHeader(
                        'X-SES-MESSAGE-TAGS',
                        'campaign_id=' . $campaignId
                        // 'campaign_id=' . $this->emailId. ','.'email_id=' . $this->emailId
                    );
                });

                $mailer->to($recipient->contact->email)->send($mailable);

            // $mailer->to($recipient->contact->email)->send($mailable);

            // $mailer->to($recipient->contact->email)
            //     ->send(
            //         (new \App\Mail\CampaignMailable($recipient->campaign, $recipient->contact, $recipient))
            //             ->from($settings->mail_from_address, $settings->mail_from_name)
            //     );

            // Update recipient status
            $recipient->update(['status' => 'sent', 'sent_at' => now()]);

            $this->logResult($campaignId, 'delivered', 'Email sent successfully.', $companyId);
            $this->deliveredLog($recipient->contact->id, $recipient->contact->email, $campaignId, $companyId);

            // Record Send event via email tracking service
            try {
                app(EmailTrackingService::class)->recordEvent('Send', [
                    'email_id'        => $campaignId,
                    'recipient_email' => $recipient->contact->email,
                    'message_id'      => null,
                    'payload'         => [
                        'campaign_recipient_id' => $recipient->id,
                        'campaign_id'           => $campaignId,
                    ],
                ]);
            } catch (\Throwable $trackingError) {
                Log::warning('SendCampaignEmailJob: tracking error (non-fatal)', [
                    'error' => $trackingError->getMessage(),
                ]);
            }

            logger()->info('----- SendCampaignEmailJob SUCCESS -----', [
                'recipient_id' => $recipient->id,
                'campaign_id'  => $campaignId,
                'company_id'   => $companyId,
            ]);
        } catch (Exception $e) {
            // Mark failed
            $recipient->update(['status' => 'failed']);

            $this->logResult($campaignId, 'failed', $e->getMessage(), $companyId);

            logger()->error('----- SendCampaignEmailJob FAILED -----', [
                'recipient_id' => $recipient->id,
                'campaign_id'  => $campaignId,
                'company_id'   => $companyId,
                'error'        => $e->getMessage(),
            ]);

            // Let the queue handle retry
            throw $e;
        }

        logger()->info('----- SendCampaignEmailJob END -----', [
            'recipient_id' => $recipient->id,
            'campaign_id'  => $campaignId,
            'company_id'   => $companyId,
        ]);
    }


    /**
     * Set mail configuration dynamically from DB for the company.
     */

    protected function setMailConfig(): void
    {
        $settings = SettingSmtp::first();

        if (!$settings) return;

        Config::set('mail.default', $settings->mail_mailer);
        Config::set('mail.mailers.smtp.host', $settings->mail_host);
        Config::set('mail.mailers.smtp.port', $settings->mail_port);
        Config::set('mail.mailers.smtp.username', $settings->mail_username);
        Config::set('mail.mailers.smtp.password', $settings->mail_password);
        Config::set('mail.mailers.smtp.encryption', $settings->mail_encryption);
        Config::set('mail.from.address', $settings->mail_from_address);
        Config::set('mail.from.name', $settings->mail_from_name);

        Log::info("Mail config overridden from DB for Settings {$settings}");
    }


    protected function setMailConfig1(int $company_id): void
    {
        $settings = SettingSmtp::first();

        if (!$settings) return;

        Config::set('mail.default', $settings->mail_mailer);
        Config::set('mail.mailers.smtp.host', $settings->mail_host);
        Config::set('mail.mailers.smtp.port', $settings->mail_port);
        Config::set('mail.mailers.smtp.username', $settings->mail_username);
        Config::set('mail.mailers.smtp.password', $settings->mail_password);
        Config::set('mail.mailers.smtp.encryption', $settings->mail_encryption);
        Config::set('mail.from.address', $settings->mail_from_address);
        Config::set('mail.from.name', $settings->mail_from_name);

        Log::info("Mail config overridden from DB for Settings {$settings}");
        Log::info("Mail config overridden from DB for company {$company_id}");
    }
    /**
     * Log the sending result.
     */
    protected function logResult(int $campaignId, string $result, string $message, ?int $companyId)
    {
        SendLog::create([
            'campaign_id'  => $campaignId,
            'result'       => $result,
            'raw_response' => json_encode(['message' => $message]),
            'occurred_at'  => now(),
            'company_id'   => $companyId,
        ]);
    }

    /**
     * Log delivered email.
     */
    protected function deliveredLog(int $contactId, string $email, int $campaignId, ?int $companyId)
    {
        DeliveredMail::create([
            'code'        => 'DLV-' . rand(1000, 9999) . time(),
            'uuid'        => Str::uuid(),
            'contact_id'  => $contactId,
            'email'       => $email,
            'status'      => DeliveredMail::STATUS_UNREAD,
            'campaign_id' => $campaignId,
            'company_id'  => $companyId,
        ]);
    }
}

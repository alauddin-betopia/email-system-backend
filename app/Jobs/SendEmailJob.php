<?php

namespace App\Jobs;

use App\Models\Email;
use App\Mail\SendMail;
use App\Mail\SendEmail;
use App\Models\SendLog;
// use App\Models\Setting;
use Illuminate\Support\Str;
use App\Models\DeliveredMail;
use App\Models\EmailTemplate;
use Illuminate\Bus\Queueable;
use App\Models\EmailRecipient;
use App\Models\SettingSmtp;
use App\Services\EmailTrackingService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Config;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\Console\Output\ConsoleOutput;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [30, 60, 120];

    protected $emailId;
    protected $recipientId;
    protected $attachments;

    public function __construct(int $emailId, int $recipientId, array $attachments = [])
    {
        $this->emailId = $emailId;
        $this->recipientId = $recipientId;
        $this->attachments = $attachments;
    }

    // public function handle()
    // {
    //     try {
    //         // Load email and recipient
    //         $email = Email::with(['template', 'attachments'])->findOrFail($this->emailId);
    //         $recipient = EmailRecipient::with('contact')->findOrFail($this->recipientId);

    //         // // ========================
    //         // // 1️⃣ Override mail config from DB
    //         // // ========================
    //         $settings = null;

    //         if ($email->company_id) {
    //             $settings = Settings::where('company_id', $email->company_id)->first();
    //         }

    //         if (!$settings) {
    //             // fallback to global settings (super admin)
    //             $settings = Settings::first();
    //         }

    //         // $user = Auth::user();
    //         // $companyId = $user->company_id;
    //         // logger()->info('users', $user ?? []);

    //         // Load SMTP settings for that company
    //         // $settings = Settings::where('company_id', 2)->first();

    //         // Log mail_from_address even before checking if $settings exists
    //         logger()->info('SMTP from address before applying config', [
    //             'mail_from_address' => $settings?->mail_from_address ?? 'not set',
    //         ]);

    //         logger()->info('Settings', $settings?->toArray() ?? []);

    //         if ($settings) {
    //             Config::set('mail.default', $settings->mail_mailer);
    //             Config::set('mail.mailers.smtp.host', $settings->mail_host);
    //             Config::set('mail.mailers.smtp.port', $settings->mail_port);
    //             Config::set('mail.mailers.smtp.username', $settings->mail_username);
    //             Config::set('mail.mailers.smtp.password', $settings->mail_password);
    //             Config::set('mail.mailers.smtp.encryption', $settings->mail_encryption);
    //             Config::set('mail.from.address', $settings->mail_from_address);
    //             Config::set('mail.from.name', $settings->mail_from_name);


    //             // config([
    //             //     'mail.default' => $settings->mail_mailer,
    //             //     'mail.mailers.smtp.host' => $settings->mail_host,
    //             //     'mail.mailers.smtp.port' => $settings->mail_port,
    //             //     'mail.mailers.smtp.username' => $settings->mail_username,
    //             //     'mail.mailers.smtp.password' => $settings->mail_password,
    //             //     'mail.mailers.smtp.encryption' => $settings->mail_encryption,
    //             //     'mail.from.address' => $settings->mail_from_address,
    //             //     'mail.from.name' => $settings->mail_from_name,
    //             // ]);

    //             // // ✅ Log the overridden config for debugging
    //             logger()->info('Mail config loaded from DB', [
    //                 'company_id' => $email->company_id,
    //                 'mailer'     => config('mail.default'),
    //                 'host'       => config('mail.mailers.smtp.host'),
    //                 'port'       => config('mail.mailers.smtp.port'),
    //                 'username'   => config('mail.mailers.smtp.username'),
    //                 'encryption' => config('mail.mailers.smtp.encryption'),
    //                 'from'       => config('mail.from.address'),
    //                 'from_name'  => config('mail.from.name'),
    //             ]);
    //         } else {
    //             logger()->warning("No settings found for company_id {$email->company_id}, using default mail config.");
    //         }

    //         // ========================
    //         // 2️⃣ Send the email
    //         // ========================
    //         Mail::to($recipient->email)
    //             ->send(new \App\Mail\SendEmail($email, $recipient, $this->attachments));

    //         // Update recipient status
    //         $recipient->update([
    //             'status' => 'sent',
    //             'sent_at' => now(),
    //         ]);

    //         // Log successful send
    //         SendLog::create([
    //             'email_recipient_id' => $recipient->id,
    //             'company_id'         => $email->company_id,
    //             'result'             => 'sent',
    //             'occurred_at'        => now(),
    //         ]);

    //         // logger()->info("SendEmailJob successfully sent email to company_id {$email->company_id}");

    //         $this->deliveredLog($recipient->contact_id, $recipient->email, $email->company_id);
    //     } catch (\Exception $e) {
    //         $recipient = EmailRecipient::find($this->recipientId);
    //         if ($recipient) {
    //             $recipient->update([
    //                 'status'    => 'failed',
    //                 'failed_at' => now(),
    //             ]);
    //         }

    //         SendLog::create([
    //             'email_recipient_id' => $this->recipientId,
    //             'company_id'         => $email->company_id ?? null,
    //             'result'             => 'failed',
    //             'error_message'      => $e->getMessage(),
    //             'occurred_at'        => now(),
    //         ]);

    //         // logger()->error("SendEmailJob failed for Email ID: {$this->emailId}, Recipient ID: {$this->recipientId}, Error: {$e->getMessage()}");

    //         throw $e;
    //     }
    // }

    public function handle()
    {
        try {
            // logger()->info('----- START SendEmailJob -----');

            // Load email and recipient
            $email = Email::with(['template', 'attachments'])->findOrFail($this->emailId);
            $recipient = EmailRecipient::with('contact')->findOrFail($this->recipientId);

            logger()->info('----- Loaded Email and Recipient -----', [
                'email_id' => $email->id,
                'recipient_id' => $recipient->id,
            ]);

            // ========================
            // 1️⃣ Override mail config from DB dynamically
            // ========================
            $settings = null;

            // if ($email->company_id) {
            //     $settings = SettingSmtp::where('company_id', $email->company_id)->first();
            // }
            if ($email->setting_smtp_id) {
                $settings = SettingSmtp::where('id', $email->setting_smtp_id)->first();
            }

            if (!$email->setting_smtp_id) {
                // fallback to global settings (super admin)
                $settings = SettingSmtp::first();
            }

            logger()->info('----- SMTP Settings Before Applying -----', [
                'mail_from_address' => $settings?->mail_from_address ?? 'not set',
            ]);

            logger()->info('----- Settings Loaded -----', $settings?->toArray() ?? []);

            if ($settings) {
                // Build a dynamic SMTP mailer
                $mailer = app('mail.manager')->build([
                    'transport'  => 'smtp',
                    'host'       => $settings->mail_host,
                    'port'       => $settings->mail_port,
                    'username'   => $settings->mail_username,
                    'password'   => $settings->mail_password,
                    'encryption' => $settings->mail_encryption,
                    'timeout'    => 30,
                ]);

                logger()->info('----- Mail Config Loaded from DB -----', [
                    'company_id' => $email->company_id,
                    'mailer'     => $settings->mail_mailer,
                    'host'       => $settings->mail_host,
                    'port'       => $settings->mail_port,
                    'username'   => $settings->mail_username,
                    'encryption' => $settings->mail_encryption,
                    'from'       => $settings->mail_from_address,
                    'from_name'  => $settings->mail_from_name,
                ]);

                // ========================
                // 2️⃣ Send the email via dynamic mailer
                // ========================
                logger()->info('----- Sending Email -----', [
                    'to' => $recipient->email,
                ]);

                // $mailer->to($recipient->email)
                //     ->send(
                //         (new \App\Mail\SendEmail($email, $recipient, $this->attachments))
                //             ->from($settings->mail_from_address, $settings->mail_from_name)
                //     );

                $mailable = new \App\Mail\SendEmail($email,  $this->attachments, $recipient);

                $mailable->from(
                    $settings->mail_from_address,
                    $settings->mail_from_name
                );

                // Attach SES Configuration Set Header
                $mailable->withSymfonyMessage(function ($message) use ($settings) {
                    $message->getHeaders()->addTextHeader(
                        'X-SES-CONFIGURATION-SET',
                        'campaign-events'
                    );

                    // 2) Tags (become mail.tags in event payload)
                    $message->getHeaders()->addTextHeader(
                        'X-SES-MESSAGE-TAGS',
                        'email_id=' . $this->emailId
                        // 'campaign_id=' . $this->emailId. ','.'email_id=' . $this->emailId
                    );
                });

                $mailer->to($recipient->email)->send($mailable);


                // logger()->info('----- Email Sent Successfully -----', [
                //     'to' => $recipient->email,
                // ]);
            } else {
                // logger()->warning("----- No settings found for company_id {$email->company_id}, using default mail config -----");
            }

            // Update recipient status
            $recipient->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);

            // Log successful send
            SendLog::create([
                'email_recipient_id' => $recipient->id,
                'company_id'         => $email->company_id,
                'result'             => 'sent',
                'occurred_at'        => now(),
            ]);

            // Record Send event via email tracking service
            try {
                app(EmailTrackingService::class)->recordEvent('Send', [
                    'email_id'        => $email->id,
                    'recipient_email' => $recipient->email,
                    'message_id'      => null,
                    'payload'         => [
                        'recipient_id' => $recipient->id,
                        'email_subject' => $email->subject,
                    ],
                ]);
            } catch (\Throwable $trackingError) {
                Log::warning('SendEmailJob: tracking error (non-fatal)', [
                    'error' => $trackingError->getMessage(),
                ]);
            }

            // $this->deliveredLog($recipient->contact_id, $recipient->email, $email->company_id);

            logger()->info('----- END SendEmailJob -----');
        } catch (\Exception $e) {
            logger()->info('----- ERROR SendEmailJob -----', [
                'error' => $e->getMessage(),
            ]);

            $recipient = EmailRecipient::find($this->recipientId);
            if ($recipient) {
                $recipient->update([
                    'status'    => 'failed',
                    'failed_at' => now(),
                ]);
            }

            SendLog::create([
                'email_recipient_id' => $this->recipientId,
                'company_id'         => $email->company_id ?? null,
                'result'             => 'failed',
                'error_message'      => $e->getMessage(),
                'occurred_at'        => now(),
            ]);

            throw $e;
        }
    }


    public function failed(\Exception $exception)
    {
        $recipient = EmailRecipient::find($this->recipientId);
        if ($recipient) {
            $recipient->update([
                'status' => 'failed',
                'failed_at' => now(),
            ]);
        }

        SendLog::create([
            'email_recipient_id' => $this->recipientId,
            'result' => 'failed_permanently',
            'error_message' => $exception->getMessage(),
            'occurred_at' => now(),
        ]);

        // logger()->error("SendEmailJob permanently failed for Email ID: {$this->emailId}, Recipient ID: {$this->recipientId}, Error: {$exception->getMessage()}");
    }

    protected function deliveredLog($contactId, $email, $company_id)
    {

        (new ConsoleOutput())->writeln(
            "<info>[DeliveredLog]</info> Email ID: {$this->emailId}, Contact ID: {$contactId}"
        );

        DeliveredMail::withoutGlobalScope('company')
            ->updateOrCreate(
                [
                    'email_id' => $this->emailId,
                    'contact_id' => $contactId,
                    // 'email_recipient_id' => $this->recipientId,
                ],
                [
                    'code'        => 'DLV-' . rand(1000, 9999) . time(),
                    'uuid'        => Str::uuid(),
                    'contact_id'  => $contactId,
                    'email'       => $email,
                    'company_id'  => $company_id,
                    'status'      => DeliveredMail::STATUS_UNREAD,
                ]
            );
    }

    // protected function deliveredLog($contactId, $email,$company_id)
    // {
    //     \App\Models\DeliveredMail::create([
    //         'code' => 'DLV-' . rand(1000, 9999) . time(),
    //         'uuid' => Str::uuid(),
    //         'contact_id' => $contactId,
    //         'email' => $email,
    //         'contact_id'=> $this->emailId,
    //         'company_id'=> $company_id ?? null,
    //         'status' => \App\Models\DeliveredMail::STATUS_UNREAD,
    //         'email_recipient_id' => $this->recipientId,
    //     ]);
    // }
}

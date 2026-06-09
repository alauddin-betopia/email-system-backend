<?php

namespace App\Mail;

use App\Models\Contact;
use App\Models\Campaign;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use App\Helpers\EmailTemplateHelper;
use App\Models\CampaignRecipient;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\Storage;
use Illuminate\Mail\Mailables\Attachment;

class CampaignMailable extends Mailable
{
    use Queueable, SerializesModels;

    public Campaign $campaign;
    public Contact $contact;
    public string $body;
    public CampaignRecipient $recipient;

    /**
     * Create a new message instance.
     *
     * @param Campaign $campaign
     * @param Contact $contact
     */
    public function __construct(Campaign $campaign, Contact $contact, CampaignRecipient $recipient)
    {

        $campaign->load(['attachments', 'template']);

        $this->campaign = $campaign;
        $this->contact  = $contact;
        $this->recipient = $recipient;

        // Log::info('Campaign mail initialized', [
        //     'campaign_id' => $campaign->id,
        //     'contact_id'  => $contact->id,
        //     'attachment_count' => $campaign->attachments->count(),
        //     'recipient'=>$recipient->id,
        //     'company_id'=>$campaign->company_id,
        //     'campaign'=>$campaign

        // ]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->campaign->subject ?? $this->campaign->name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // 🔹 Email body from DB
        $body = $this->campaign->template->body ?? 'No email body defined';

        $email_default_header_status = $this->campaign->template->email_default_header_status ?? '';
        $email_default_footer_status = $this->campaign->template->email_default_footer_status ?? '';

        // Prepare variables
        $variables = EmailTemplateHelper::defaultVariables(
            $this->contact,
            $this->campaign,
            $this->recipient,
        );

        // Replace placeholders
        $this->body = EmailTemplateHelper::render($body, $variables);

        return new Content(
            view: 'emails.campaign',
            with: [
                'body'     => $this->body,
                'contact'  => $this->contact,
                'campaign' => $this->campaign,
                'recipient' => $this->recipient,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */


    public function attachments(): array
    {
        $mailAttachments = [];

        if ($this->campaign->attachments->count() > 0) {

            foreach ($this->campaign->attachments as $attachmentRecord) {

                $filePath = $attachmentRecord->file_path; // ✅ use file_path now

                if ($filePath && Storage::disk('public')->exists($filePath)) {

                    $fullPath = Storage::disk('public')->path($filePath);

                    $mailAttachments[] = Attachment::fromPath($fullPath)
                        ->as($attachmentRecord->original_name) // ✅ show real user filename
                        ->withMime($attachmentRecord->mime_type ?? Storage::disk('public')->mimeType($filePath));

                    Log::info('Attachment added to email', [
                        'campaign_id' => $this->campaign->id,
                        'file_path'   => $filePath,
                    ]);
                } else {

                    Log::warning('Attachment file not found on disk', [
                        'campaign_id' => $this->campaign->id,
                        'file_path'   => $filePath,
                    ]);
                }
            }
        }

        return $mailAttachments;
    }

    // public function attachments(): array
    // {
    //     $mailAttachments = [];

    //     if ($this->campaign->attachments->count() > 0) {
    //         foreach ($this->campaign->attachments as $attachmentRecord) {
    //             $filePath = $attachmentRecord->file_name;

    //             if (Storage::disk('public')->exists($filePath)) {
    //                 $fullPath = Storage::disk('public')->path($filePath);

    //                 // This is the correct syntax for Laravel 9
    //                 $mailAttachments[] = Attachment::fromPath($fullPath)
    //                     ->as(basename($filePath)) // Use ->as() for Laravel 9
    //                     ->withMime(Storage::disk('public')->mimeType($filePath));

    //                 Log::info('Attachment added to email', [
    //                     'campaign_id' => $this->campaign->id,
    //                     'file_path' => $filePath,
    //                 ]);
    //             } else {
    //                 Log::warning('Attachment file not found on disk', [
    //                     'campaign_id' => $this->campaign->id,
    //                     'file_path' => $filePath,
    //                 ]);
    //             }
    //         }
    //     }

    //     return $mailAttachments;
    // }


}

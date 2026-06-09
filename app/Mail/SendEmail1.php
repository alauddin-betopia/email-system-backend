<?php

namespace App\Mail;

use App\Helpers\EmailTemplateHelper;
use App\Models\Email;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use App\Models\EmailRecipient;
use App\Models\EmailAttachment;
use Illuminate\Mail\Attachment;
use Illuminate\Support\Facades\Log;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\Storage;

class SendEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $email;
    public $recipient;
    public $body;
    public $customAttachments;


    /**
     * Create a new message instance.
     *
     * @param Email $email
     * @param EmailRecipient $recipient
     * @return void
     */
    public function __construct(Email $email, EmailRecipient $recipient, array $attachments = [])
    {
        $this->email = $email;
        $this->recipient = $recipient;
        $this->customAttachments = $attachments;
    }


    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: $this->email->subject,
            cc: $this->email->cc_emails ?? [],
            bcc: $this->email->bcc_emails ?? [],
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */


    // public function content_1(): Content
    // {
    //     // 🔹 Email body from DB
    //     $body = $this->campaign->template->body ?? 'No email body defined';

    //     // Prepare variables
    //     $variables = EmailTemplateHelper::defaultVariables(
    //         $this->contact,
    //         $this->campaign,
    //         $this->recipient,
    //     );

    //     // Replace placeholders
    //     $this->body = EmailTemplateHelper::render($body, $variables);

    //     return new Content(
    //         view: 'emails.campaign',
    //         with: [
    //             'body'     => $this->body,
    //             'contact'  => $this->contact,
    //             'campaign' => $this->campaign,
    //             'recipient' => $this->recipient,
    //         ]
    //     );
    // }


    // public function content_2()
    // {
    //     logger()->info("template: {$this->email}");
    //     // 🔹 Email body from DB
    //     if ($this->email->template_id == null) {
    //         $body = $this->email->body;
    //         logger()->info(" Email body: {$this->email->body}");
    //     } else {
    //         // Use template
    //         $template = $this->email->template;
    //         $body = $template->body ?? '';
    //         // logger()->info("Template body: {$template->body}");
    //     }


    //     logger()->info("final body: {$body}");



    //     // Prepare variables
    //     $variables = $this->prepareVariables();

    //     // Replace placeholders
    //     $this->body = $this->replacePlaceholders($body, $variables);

    //     return new Content(
    //         view: 'emails.email',
    //         with: [
    //             'body'     => $this->body,
    //             'subject'  => $this->email->subject,
    //             'recipient'  => $this->recipient,
    //             'email'    => $this->email,
    //         ]
    //     );
    // }

    public function content(): Content
    {
        // Log::info('template:', $this->email->toArray());

        /*
    |--------------------------------------------------------------------------
    | 1. Resolve email body (same logic, just cleaner)
    |--------------------------------------------------------------------------
    */
        if ($this->email->template_id === null) {
            $body = $this->email->body ?? '';
            // Log::info('Email body used (direct)', ['body' => $body]);
        } else {
            $template = $this->email->template;
            $body = $template->body ?? '';
            // Log::info('Template body used', ['body' => $body]);
        }

    /*
    |--------------------------------------------------------------------------
    | 2. Prepare variables via helper (SAME AS content_old)
    |--------------------------------------------------------------------------
    */
        $variables = EmailTemplateHelper::defaultVariables(
            $this->recipient->contact ?? null,
            $this->email->campaign ?? null,
            $this->recipient
        );

        /*
    |--------------------------------------------------------------------------
    | 3. Render body via helper
    |--------------------------------------------------------------------------
    */
        $this->body = EmailTemplateHelper::render($body, $variables);

        // Log::info('Final rendered body', ['body' => $this->body]);


    /*
    |--------------------------------------------------------------------------
    | 4. Return content
    |--------------------------------------------------------------------------
    */
        return new Content(
            view: 'emails.email',
            with: [
                'body'      => $this->body,
                'subject'   => $this->email->subject,
                'recipient' => $this->recipient,
                'email'     => $this->email,
            ]
        );
    }
    /**
     * Prepare variables for placeholder replacement
     *
     * @return array
     */
    protected function prepareVariables()
    {
        $contactName = $this->recipient->contact->name ?? 'Valued Customer';
        $nameParts = explode(' ', $contactName);

        return [
            '[Name]' => $contactName,
            '[Email]' => $this->recipient->contact->email ?? '',
            '[FirstName]' => $nameParts[0] ?? 'Valued',
            '[LastName]' => count($nameParts) > 1 ? $nameParts[1] : '',
        ];
    }

    /**
     * Replace placeholders in the email body
     *
     * @param string $body
     * @param array $variables
     * @return string
     */
    protected function replacePlaceholders($body, $variables)
    {
        foreach ($variables as $placeholder => $value) {
            $body = str_replace($placeholder, $value, $body);
        }

        return $body;
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */


    public function attachments(): array
    {
        $mailAttachments = [];
        foreach ($this->customAttachments as $attachment) {

            if (Storage::disk('public')->exists($attachment['path'])) {

                $mailAttachments[] = Attachment::fromPath(
                    Storage::disk('public')->path($attachment['path'])
                )
                    ->as($attachment['name'])
                    ->withMime($attachment['mime']);
            }
        }

        return $mailAttachments;
    }
}

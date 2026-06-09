<?php

namespace App\Mail;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $voter; // <-- Add this

    /**
     * Create a new message instance.
     */
    public function __construct($voter)
    {
        $this->voter = $voter; // <-- Set the voter
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Registration Confirmation',
            from: env('MAIL_FROM_ADDRESS', 'info@example.com')
        );
    }

    /**
     * Get the message content definition.
     */
    // public function content(): Content
    // {
    //     return new Content(
    //         html: "<p>Hello, this is a test email!</p>"
    //     );
    // }

    public function build()
    {
        $pdf = Pdf::loadView('pdf.registration_confirmation', ['voter' => $this->voter]);

        return $this->subject('Voter Registration Confirmation')
            ->view('pdf.registration_confirmation', ['voter' => $this->voter]) // proper Blade
            ->attachData($pdf->output(), 'Voter_Registration.pdf', [
                'mime' => 'application/pdf',
            ]);
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

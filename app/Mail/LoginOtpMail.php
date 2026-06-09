<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User; // Make sure to import the User model

class LoginOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otpCode; // Public property to hold the OTP code
    public $user;    // Public property to hold the User object

    /**
     * Create a new message instance.
     *
     * @param string $otpCode The 6-digit OTP.
     * @param User $user The authenticated User model instance.
     */
    public function __construct($otpCode, User $user)
    {
        $this->otpCode = $otpCode;
        $this->user = $user;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Login One-Time Password (OTP)', // Correct subject for an OTP email
            from: env('MAIL_FROM_ADDRESS', 'no-reply@zhbsolutions.com')
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            // The error trace points to 'pdf/login_otp.blade.php'.
            // Ensure this is the correct path to your email template.
            // If your templates are generally in 'resources/views/emails/',
            // you might want to change this to 'emails.login-otp'.
            view: 'pdf.login_otp',
            with: [
                'otpCode' => $this->otpCode, // Pass the OTP code
                'user' => $this->user,       // Pass the User object
            ],
        );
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

<?php

namespace App\Jobs;

use App\Http\Services\MailSender;
use App\Models\MailQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class MailSendingProcess implements ShouldQueue
{
    use MailSender, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $subject;
    public $body;
    public $chunks;

    public function __construct($subject, $body, $chunks)
    {
        $this->subject   = $subject;
        $this->body      = $body;
        $this->chunks    = $chunks;
    }

    public function handle(): void
    {
        foreach ( $this->chunks as $chunk ) {
            $mailableData = [
                'mail_to'    => $chunk->email,
                'template'   => 'emails.template_sender',
                'subject'    => $this->subject,
                'body'       => $this->body,
                'employee_id'=> $chunk->id,
                'name'       => $chunk->name,
            ];
            
            $this->emailSend($mailableData);

            MailQueue::where('employee_id', $chunk->id)
                ->update([
                    'status'  => 'Sent',
                    'sent_on' => now(),
                ]);
        }
    }
}

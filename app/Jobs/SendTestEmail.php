<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Helpers\EmailTemplateHelper;
use Symfony\Component\Mime\Part\TextPart;

class SendTestEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $recipient;
    protected $subject;
    protected $html;
    protected $vars;
    protected $userId;

    public function __construct(string $recipient, string $subject, string $html, array $vars = [], ?int $userId = null)
    {
        $this->recipient = $recipient;
        $this->subject = $subject;
        $this->html = $html;
        $this->vars = $vars;
        $this->userId = $userId;
    }

    public function handle()
    {
        try {
            $html = $this->html;
            if (!empty($this->vars)) {
                $html = EmailTemplateHelper::render($html, $this->vars);
            }

            Mail::send([], [], function ($message) use ($html) {
                $message->to($this->recipient)
                        ->subject($this->subject);
                // set HTML body using a TextPart for Symfony Mime
                $symfony = $message->getSymfonyMessage();
                $part = new TextPart($html, 'utf-8', 'html');
                $symfony->setBody($part);
                // Add test header
                $symfony->getHeaders()->addTextHeader('X-Test-Send', '1');
            });

            Log::info('SendTestEmail: test message sent', ['to' => $this->recipient, 'user_id' => $this->userId]);
        } catch (\Exception $e) {
            Log::error('SendTestEmail failed: ' . $e->getMessage(), ['to' => $this->recipient]);
            throw $e;
        }
    }
}

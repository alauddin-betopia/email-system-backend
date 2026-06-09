<?php

namespace App\Jobs;

use App\Contracts\AIService;
use App\Models\Email;
use App\Models\EmailSummary;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class AISummarizeEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;
    public array $backoff = [30];

    protected int $emailId;
    protected string $body;
    protected ?int $maxLength;
    protected ?int $userId;

    public function __construct(int $emailId, string $body, ?int $maxLength = null, ?int $userId = null)
    {
        $this->emailId = $emailId;
        $this->body = $body;
        $this->maxLength = $maxLength;
        $this->userId = $userId;
    }

    public function handle(AIService $ai): void
    {
        try {
            $summary = $ai->summarizeText($this->body, [
                'max_length' => $this->maxLength ?? 150,
            ]);

            EmailSummary::updateOrCreate(
                ['email_id' => $this->emailId],
                [
                    'summary' => $summary,
                    'original_body' => $this->body,
                    'created_by' => $this->userId,
                ]
            );
        } catch (\Exception $e) {
            Log::error('AISummarizeEmailJob failed', [
                'email_id' => $this->emailId,
                'error' => $e->getMessage(),
            ]);
            $this->fail($e);
        }
    }

    public function failed(\Throwable $e): void
    {
        Log::error('AISummarizeEmailJob permanently failed', [
            'email_id' => $this->emailId,
            'error' => $e->getMessage(),
        ]);
    }
}

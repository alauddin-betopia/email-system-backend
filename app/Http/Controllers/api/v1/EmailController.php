<?php

namespace App\Http\Controllers\api\v1;

use App\Contracts\AIService;
use App\Exceptions\AIException;
use App\Http\Controllers\Controller;
use  App\Http\Requests\EmailRequest;
use App\Http\Requests\EmailSummarizeRequest;
use App\Http\Requests\GenerateReplyRequest;
use App\Http\Requests\RewriteRequest;
use App\Http\Requests\ComposeRequest;
use App\Http\Requests\GenerateSubjectRequest;
use App\Http\Responses\EmailSummaryResponseHandler;
use App\Http\Responses\GenerateReplyResponseHandler;
use App\Http\Responses\RewriteResponseHandler;
use App\Http\Responses\ComposeResponseHandler;
use App\Http\Responses\GenerateSubjectResponseHandler;
use App\Models\AiUsageLog;
// use App\app\Http\Requests\UpdateEmailRequest;
// use App\app\Http\Responses\EmailResource;
use  App\Http\Services\EmailService;
use  Illuminate\Http\Request;
use App\Jobs\AISummarizeEmailJob;
use App\Services\EmailTrackingService;
use App\Models\EmailTemplate;
use App\Helpers\EmailTemplateHelper;
use Illuminate\Support\Facades\Mail;
use App\Jobs\SendTestEmail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class EmailController extends Controller
{
        protected $EmailService;
        protected $AIService;

        public function __construct(EmailService $EmailService, AIService $AIService)
        {
                $this->EmailService = $EmailService;
                $this->AIService = $AIService;
        }

        public function index(Request $request)
        {
                return $this->EmailService->index($request);
        }
        public function store(EmailRequest $r)
        {
                return $this->EmailService->create($r);
        }
        public function show($id)
        {
                return $this->EmailService->show($id);
        }
        public function showCampaignRecipients(Request $request, $id)
        {
                return $this->EmailService->showCampaignRecipients($request, $id);
        }
        public function get_recipients($id)
        {
                return $this->EmailService->get_recipients($id);
        }
        public function download($emailId, $attachmentId)
        {
                return $this->EmailService->download($emailId, $attachmentId);
        }

        /**
         * Preview rendered HTML and plaintext for a template or email
         */
        public function preview(Request $request)
        {
                $templateId = $request->input('template_id');
                $emailId = $request->input('email_id');
                $vars = $request->input('vars', []);

                try {
                        $body = '';
                        $subject = $request->input('subject', 'No Subject');

                        $renderer = new \App\Services\EmailRenderer();
                        $result = $renderer->render([ 'template_id' => $templateId, 'email_id' => $emailId, 'html' => $request->input('html'), 'vars' => $vars ]);

                        return response()->json([
                                'html' => $result['html'],
                                'text' => $result['text'],
                                'subject' => $request->input('subject', $request->input('subject', 'No Subject')),
                                'success' => true,
                        ], 200);
                } catch (\Exception $e) {
                        \Log::error('Preview error: ' . $e->getMessage());
                        return response()->json(['message' => 'Failed to render preview', 'success' => false], 500);
                }
        }

        /**
         * Basic spam check heuristic (pluggable later)
         */
        public function spamCheck(Request $request)
        {
                $html = $request->input('html');
                $templateId = $request->input('template_id');
                $emailId = $request->input('email_id');
                $vars = $request->input('vars', []);

                try {
                        if (!$html) {
                                if ($templateId) {
                                        $template = EmailTemplate::find($templateId);
                                        if (!$template) return response()->json(['message' => 'Template not found', 'success' => false], 404);
                                        $html = $template->body ?? '';
                                } elseif ($emailId) {
                                        $email = \App\Models\Email::with('template')->find($emailId);
                                        if (!$email) return response()->json(['message' => 'Email not found', 'success' => false], 404);
                                        $html = $email->template_id ? ($email->template->body ?? '') : ($email->body ?? '');
                                } else {
                                        return response()->json(['message' => 'html or template_id or email_id is required', 'success' => false], 400);
                                }
                        }

                        // Render if variables provided
                        if (!empty($vars) && is_array($vars)) {
                                $html = EmailTemplateHelper::render($html, $vars);
                        }

                        $checker = new \App\Services\SpamChecker();
                        $result = $checker->check($html);

                        return response()->json(array_merge($result, ['success' => true]), 200);
                } catch (\Exception $e) {
                        \Log::error('Spam check error: ' . $e->getMessage());
                        return response()->json(['message' => 'Spam check failed', 'success' => false], 500);
                }
        }

        /**
         * Enqueue a single test send to a specified address. Adds X-Test-Send header.
         */
        public function testSend(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'recipient' => 'required|email',
                        'template_id' => 'nullable|integer',
                        'email_id' => 'nullable|integer',
                        'vars' => 'nullable|array',
                        'confirm' => 'required|boolean',
                ]);

                if ($validator->fails()) {
                        return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors(), 'success' => false], 422);
                }

                if (!$request->input('confirm')) {
                        return response()->json(['message' => 'Confirmation required to send test email', 'success' => false], 400);
                }

                $recipient = $request->input('recipient');
                $templateId = $request->input('template_id');
                $emailId = $request->input('email_id');
                $vars = $request->input('vars', []);

                // Render using EmailRenderer
                $renderer = new \App\Services\EmailRenderer();
                $rendered = $renderer->render(['template_id' => $templateId, 'email_id' => $emailId, 'vars' => $vars, 'html' => $request->input('html')]);

                $subject = $request->input('subject', 'Test Email');
                if ($templateId) {
                        $t = EmailTemplate::find($templateId);
                        if ($t) $subject = $t->name ?? $subject;
                }

                try {
                        SendTestEmail::dispatch($recipient, $subject, $rendered['html'], $vars, auth()->id() ?? null);
                        return response()->json(['message' => 'Test send enqueued', 'success' => true], 200);
                } catch (\Exception $e) {
                        \Log::error('Test send enqueue error: ' . $e->getMessage());
                        return response()->json(['message' => 'Failed to enqueue test send', 'success' => false], 500);
                }
        }
        public function update(EmailRequest $r, $id)
        {
                return $this->EmailService->update($r, $id);
        }
        public function destroy($id)
        {
                $this->EmailService->destroy($id);
        }

        public function summarize(EmailSummarizeRequest $request)
        {
                $body = $request->input('body');
                $emailId = $request->input('email_id');
                $maxLength = $request->input('max_length', 150);

                $start = hrtime(true);

                try {
                        $summary = $this->AIService->summarizeText($body, [
                            'max_length' => $maxLength,
                        ]);

                        $this->logUsage($request, 'summarize', $body, $start, true);

                        if ($emailId) {
                            AISummarizeEmailJob::dispatch($emailId, $body, $maxLength, $request->user()?->id);
                        }

                        return EmailSummaryResponseHandler::sendSummaryResponse($summary, $emailId);
                } catch (AIException $e) {
                        $this->logUsage($request, 'summarize', $body, $start, false, $e->getMessage());
                        return response()->json(['message' => $e->getMessage(), 'success' => false], $e->getCode());
                }
        }

        public function generateReply(GenerateReplyRequest $request)
        {
                $conversation = $request->input('conversation');
                $tone = $request->input('tone', 'professional');

                $start = hrtime(true);

                try {
                        $reply = $this->AIService->generateReply($conversation, $tone);

                        $this->logUsage($request, 'reply', $conversation, $start, true);

                        return GenerateReplyResponseHandler::sendReplyResponse($reply);
                } catch (AIException $e) {
                        $this->logUsage($request, 'reply', $conversation, $start, false, $e->getMessage());
                        return response()->json(['message' => $e->getMessage(), 'success' => false], $e->getCode());
                }
        }

        public function rewrite(RewriteRequest $request)
        {
                $text = $request->input('text');
                $tone = $request->input('tone', 'professional');
                $action = $request->input('action', 'rewrite');

                $start = hrtime(true);

                try {
                        $rewritten = $this->AIService->rewriteText($text, $tone, $action);

                        $this->logUsage($request, 'rewrite', $text, $start, true);

                        return RewriteResponseHandler::sendRewriteResponse($rewritten);
                } catch (AIException $e) {
                        $this->logUsage($request, 'rewrite', $text, $start, false, $e->getMessage());
                        return response()->json(['message' => $e->getMessage(), 'success' => false], $e->getCode());
                }
        }

        public function generateSubject(GenerateSubjectRequest $request)
        {
                $body = $request->input('body');

                $start = hrtime(true);

                try {
                        $subject = $this->AIService->generateSubject($body);

                        $this->logUsage($request, 'generate_subject', $body, $start, true);

                        return GenerateSubjectResponseHandler::sendSubjectResponse($subject);
                } catch (AIException $e) {
                        $this->logUsage($request, 'generate_subject', $body, $start, false, $e->getMessage());
                        return response()->json(['message' => $e->getMessage(), 'success' => false], $e->getCode());
                }
        }

        public function compose(ComposeRequest $request)
        {
                $prompt = $request->input('prompt');
                $tone = $request->input('tone', 'professional');

                $start = hrtime(true);

                try {
                        $emailContent = $this->AIService->composeEmail($prompt, $tone);

                        $this->logUsage($request, 'compose', $prompt, $start, true);

                        return ComposeResponseHandler::sendComposeResponse($emailContent);
                } catch (AIException $e) {
                        $this->logUsage($request, 'compose', $prompt, $start, false, $e->getMessage());
                        return response()->json(['message' => $e->getMessage(), 'success' => false], $e->getCode());
                }
        }

        protected function logUsage(Request $request, string $featureType, ?string $promptText, int|float $start, bool $success, ?string $errorMessage = null): void
        {
                try {
                        $duration = is_array($start) ? (hrtime(true) - $start) / 1e6 : 0;

                        AiUsageLog::create([
                            'user_id' => $request->user()?->id,
                            'company_id' => $request->user()?->company_id,
                            'feature_type' => $featureType,
                            'prompt_preview' => $promptText ? substr($promptText, 0, 500) : null,
                            'duration_ms' => (int) $duration,
                            'success' => $success,
                            'error_message' => $errorMessage,
                            'model' => config('services.llm.model'),
                        ]);
                } catch (\Throwable $e) {
                        \Illuminate\Support\Facades\Log::warning('Failed to log AI usage', [
                            'error' => $e->getMessage(),
                        ]);
                }
        }

        /**
         * Tracking pixel endpoint — records an "Open" event.
         * Public route (no auth) so email clients can load the 1x1 image.
         */
        public function trackOpen(Request $request, $entityType, $entityId, $recipientId)
        {
                if (!config('email-tracking.tracking_pixel_enabled', false)) {
                        return $this->pixelResponse();
                }

                try {
                        $emailId = null;
                        $campaignId = null;

                        if ($entityType === 'email') {
                                $emailId = $entityId;
                        } elseif ($entityType === 'campaign') {
                                $campaignId = $entityId;
                        }

                        app(EmailTrackingService::class)->recordEvent('Open', [
                            'email_id'        => $emailId,
                            'campaign_id'     => $campaignId,
                            'recipient_email' => null,
                            'message_id'      => null,
                            'payload'         => [
                                'entity_type'  => $entityType,
                                'entity_id'    => $entityId,
                                'recipient_id' => $recipientId,
                            ],
                        ]);
                } catch (\Throwable $e) {
                        \Illuminate\Support\Facades\Log::warning('Track open error', [
                            'error' => $e->getMessage(),
                        ]);
                }

                return $this->pixelResponse();
        }

        /**
         * Return a 1x1 transparent GIF.
         */
        private function pixelResponse()
        {
                $pixel = base64_decode(
                    'R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7'
                );
                return response($pixel, 200)->header('Content-Type', 'image/gif');
        }

        /**
         * Handle Brevo/Sendinblue webhook callbacks.
         * Brevo POSTs event notifications here for delivery, open, bounce, etc.
         * https://help.brevo.com/hc/en-us/articles/115003980188-Webhooks
         */
        public function handleBrevoWebhook(Request $request)
        {
                $secret = config('email-tracking.webhook.brevo_secret');

                // Optional: validate Brevo signature if secret is configured
                if ($secret) {
                        $signature = $request->header('X-Brevo-Signature');
                        $payload = $request->getContent();
                        $expected = hash_hmac('sha256', $payload, $secret);
                        if ($signature !== $expected) {
                                \Log::warning('Brevo webhook: invalid signature');
                                return response('unauthorized', 401);
                        }
                }

                $events = $request->input('events', []);

                if (empty($events)) {
                        // Brevo may send a single event object instead of an array
                        $singleEvent = $request->all();
                        if (isset($singleEvent['event'])) {
                                $events = [$singleEvent];
                        }
                }

                $mapping = [
                    'delivered'   => 'Delivery',
                    'opened'      => 'Open',
                    'clicked'     => 'Click',
                    'hard_bounce' => 'Bounce',
                    'soft_bounce' => 'Bounce',
                    'spam'        => 'Complaint',
                    'unsubscribed' => 'Unsubscribe',
                    'blocked'     => 'Reject',
                    'invalid'     => 'Bounce',
                ];

                foreach ($events as $event) {
                        $brevoEvent = $event['event'] ?? null;
                        $eventType  = $mapping[$brevoEvent] ?? $brevoEvent;

                        if (!$eventType) {
                                continue;
                        }

                        try {
                                app(EmailTrackingService::class)->recordEvent($eventType, [
                                    'email_id'        => $event['email_id'] ?? null,
                                    'recipient_email' => $event['email'] ?? $event['recipient'] ?? null,
                                    'message_id'      => $event['message_id'] ?? null,
                                    'payload'         => $event,
                                ]);
                        } catch (\Throwable $e) {
                                \Log::error('Brevo webhook: failed to record event', [
                                    'event' => $brevoEvent,
                                    'error' => $e->getMessage(),
                                ]);
                        }
                }

                return response('ok', 200);
        }
}

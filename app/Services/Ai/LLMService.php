<?php

namespace App\Services\Ai;

use App\Contracts\AIService;
use App\Exceptions\AIException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

class LLMService implements AIService
{
    protected Client $client;
    protected string $model;
    protected array $config;

    public function __construct()
    {
        $this->config = config('services.llm');
        $this->model = $this->config['model'];

        $this->client = new Client([
            'base_uri' => rtrim($this->config['api_url'], '/') . '/',
            'timeout' => (int) $this->config['request_timeout'],
            'http_errors' => false,
        ]);
    }

    public function summarizeText(string $text, array $options = []): string
    {
        $maxLength = $options['max_length'] ?? 150;

        $prompt = <<<PROMPT
You are an AI assistant that summarizes email conversations. 
Given the email content below, provide a concise summary with key points in bullet form.
Keep the summary under {$maxLength} words. Focus on the main message, action items, and decisions.

IMPORTANT: Preserve all template variables exactly as they appear (e.g. {{name}}, {{company}}, {{email}}, [Name]). Do NOT modify, remove, or move any text inside double curly braces {{...}} or square brackets [...].

EMAIL CONTENT:
{$text}

SUMMARY:
PROMPT;

        return $this->sendPrompt($prompt);
    }

    public function generateReply(string $conversation, string $tone = 'professional', array $options = []): array
    {
        $toneDescriptions = [
            'professional' => 'professional, polite, and business-appropriate',
            'friendly' => 'warm, friendly, and approachable',
            'concise' => 'short, direct, and to the point',
            'formal' => 'highly formal and respectful',
        ];

        $toneDesc = $toneDescriptions[$tone] ?? $toneDescriptions['professional'];

        $prompt = <<<PROMPT
You are an AI email reply assistant. Given the conversation below, generate:

1. A suggested reply in a {$toneDesc} tone
2. Two smart follow-up suggestions the sender might want to ask

IMPORTANT: Preserve all template variables exactly as they appear (e.g. {{name}}, {{company}}, {{email}}, [Name]). Do NOT modify, remove, or move any text inside double curly braces {{...}} or square brackets [...].

Format your response exactly as:

REPLY:
[your suggested reply here]

FOLLOW_UP_1:
[first follow-up suggestion]

FOLLOW_UP_2:
[second follow-up suggestion]

CONVERSATION:
{$conversation}
PROMPT;

        $response = $this->sendPrompt($prompt);

        return $this->parseReplyResponse($response);
    }

    public function rewriteText(string $text, string $tone = 'professional', string $action = 'rewrite'): string
    {
        $toneDescriptions = [
            'professional' => 'professional, polished, and business-appropriate',
            'friendly' => 'warm, friendly, and approachable',
            'concise' => 'short, direct, and to the point',
            'formal' => 'highly formal and respectful',
        ];

        $toneDesc = $toneDescriptions[$tone] ?? $toneDescriptions['professional'];

        $actionInstructions = [
            'rewrite' => 'Rewrite the entire text to be more professional and clear. Improve sentence structure, word choice, and flow while preserving the original meaning and key information.',
            'improve_grammar' => 'Fix all grammar, spelling, and punctuation errors in the text. Improve sentence structure where needed but keep the same style, tone, and voice.',
            'change_tone' => 'Rewrite the entire text to use a ' . $toneDesc . ' tone throughout. Adjust greetings, word choice, sentence structure, and closing to match this tone while preserving the original meaning and all key information.',
        ];

        $instruction = $actionInstructions[$action] ?? $actionInstructions['rewrite'];

        $systemPrompt = <<<SYSTEM
You are an expert email editor. Your task is to edit the email provided by the user.

{$instruction}

Rules:
- Preserve all template variables exactly as they appear (e.g. {{name}}, {{company}}, {{email}}, [Name]). Do NOT modify, remove, or move any text inside double curly braces {{...}} or square brackets [...].
- Return only the rewritten text without any explanations, prefixes, or quotes.
- You MUST return a modified version. Do NOT return the original text unchanged.
SYSTEM;

        $userPrompt = <<<USER
TEXT:
{$text}

REWRITTEN TEXT:
USER;

        return $this->sendPrompt($systemPrompt, $userPrompt);
    }

    public function generateSubject(string $body): string
    {
        $systemPrompt = <<<SYSTEM
You are a expert email copywriter. Generate a single compelling subject line from the email body below.

Rules:
- Maximum 10 words, maximum 100 characters
- Match the tone of the body (professional, urgent, friendly, formal, promotional, etc.)
- Be specific and contextual — no generic subjects like "Welcome" or "New User"
- Use power words that drive opens when appropriate
- Return ONLY the subject line — no quotes, no prefixes like "SUBJECT:", no extra text
- NEVER wrap the subject in quotes, asterisks, or any punctuation
- Do NOT include any template variables (e.g. {{name}}, [Name]) — plain text only
SYSTEM;

        $userPrompt = <<<USER
EMAIL BODY:
{$body}

SUBJECT:
USER;

        return $this->sendPrompt($systemPrompt, $userPrompt);
    }

    public function composeEmail(string $text, string $tone = 'professional'): string
    {
        $toneDescriptions = [
            'professional' => 'professional and business-appropriate',
            'friendly' => 'warm, friendly, and approachable',
            'concise' => 'short, direct, and to the point',
            'formal' => 'highly formal and respectful',
        ];

        $toneDesc = $toneDescriptions[$tone] ?? $toneDescriptions['professional'];

        $systemPrompt = <<<SYSTEM
You are an expert email composer. Given a user's request, generate a complete, well-structured email.
The response must include a subject line on the first line prefixed with "SUBJECT:".
After the subject, include the full email body with proper paragraph breaks and formatting.
Use a {$toneDesc} tone throughout.

Rules:
- Always start with "SUBJECT:" on the first line
- Use proper greeting and closing
- Keep paragraphs concise and scannable
- Do NOT include any explanations or meta-commentary
- Preserve all template variables (e.g. {{name}}, [Name]) exactly as-is
SYSTEM;

        return $this->sendPrompt($systemPrompt, $text);
    }

    protected function sendPrompt(string $systemOrPrompt, ?string $userMessage = null): string
    {
        $messages = [];

        if ($userMessage !== null) {
            $messages[] = ['role' => 'system', 'content' => $systemOrPrompt];
            $messages[] = ['role' => 'user', 'content' => $userMessage];
        } else {
            $messages[] = ['role' => 'user', 'content' => $systemOrPrompt];
        }

        try {
            $response = $this->client->post('chat/completions', [
                'json' => [
                    'model' => $this->model,
                    'messages' => $messages,
                    'stream' => false,
                ],
            ]);

            $statusCode = $response->getStatusCode();
            $body = json_decode($response->getBody(), true);

            if ($statusCode !== 200 || !isset($body['choices'][0]['message']['content'])) {
                $errorMsg = $body['error']['message'] ?? 'Unknown LLM API error';
                Log::error('LLM API error', [
                    'status' => $statusCode,
                    'response' => $body,
                ]);
                throw new AIException('AI service error: ' . $errorMsg);
            }

            return trim($body['choices'][0]['message']['content']);
        } catch (GuzzleException $e) {
            Log::error('LLM request failed', [
                'error' => $e->getMessage(),
            ]);
            throw new AIException('AI service temporarily unavailable. Please try again later.');
        }
    }

    protected function parseReplyResponse(string $response): array
    {
        $result = [
            'suggested_reply' => '',
            'follow_up_suggestions' => [],
        ];

        if (preg_match('/REPLY:\s*(.+?)(?=FOLLOW_UP_1:|$)/s', $response, $replyMatch)) {
            $result['suggested_reply'] = trim($replyMatch[1]);
        }

        if (preg_match('/FOLLOW_UP_1:\s*(.+?)(?=FOLLOW_UP_2:|$)/s', $response, $f1Match)) {
            $result['follow_up_suggestions'][] = trim($f1Match[1]);
        }

        if (preg_match('/FOLLOW_UP_2:\s*(.+?)$/s', $response, $f2Match)) {
            $result['follow_up_suggestions'][] = trim($f2Match[1]);
        }

        return $result;
    }
}

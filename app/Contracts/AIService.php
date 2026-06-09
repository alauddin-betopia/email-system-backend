<?php

namespace App\Contracts;

interface AIService
{
    public function summarizeText(string $text, array $options = []): string;

    public function generateReply(string $conversation, string $tone = 'professional', array $options = []): array;

    public function rewriteText(string $text, string $tone = 'professional', string $action = 'rewrite'): string;

    public function composeEmail(string $prompt, string $tone = 'professional'): string;

    public function generateSubject(string $body): string;
}

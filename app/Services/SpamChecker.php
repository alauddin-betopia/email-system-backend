<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class SpamChecker
{
    public function check(string $html): array
    {
        $provider = config('email_preview.spamcheck_provider', 'none');

        if ($provider === 'postmark' && config('email_preview.spamcheck_api_key')) {
            try {
                $apiKey = config('email_preview.spamcheck_api_key');
                $resp = Http::withHeaders([
                    'Accept' => 'application/json',
                    'X-Postmark-Server-Token' => $apiKey,
                ])->post('https://api.postmarkapp.com/email/validate', [
                    'HtmlBody' => $html,
                ]);

                if ($resp->ok()) {
                    $body = $resp->json();
                    // Postmark returns score-like fields; normalize minimally
                    return [
                        'score' => $body['SpamAssassinScore'] ?? 0,
                        'verdict' => ($body['IsSpam'] ?? false) ? 'fail' : 'pass',
                        'suggestions' => $body['Suggestions'] ?? [],
                    ];
                }
            } catch (\Exception $e) {
                \Log::warning('Postmark spamcheck failed: '.$e->getMessage());
                // fallback to heuristic
            }
        }

        // Fallback local heuristic (same as controller but reusable)
        $score = 100;
        $suggestions = [];
        $lower = strtolower(strip_tags($html));
        $spamWords = ['free', 'buy now', 'act now', 'click here', 'limited time', 'guarantee', 'winner', 'urgent'];
        foreach ($spamWords as $w) {
            if (strpos($lower, $w) !== false) {
                $score -= 10;
                $suggestions[] = "Avoid overusing the phrase: {$w}";
            }
        }
        $exclamations = substr_count($html, '!');
        if ($exclamations > 3) {
            $score -= min(20, ($exclamations - 3) * 5);
            $suggestions[] = 'Reduce excessive exclamation marks';
        }
        if (preg_match_all('/\b[A-Z]{4,}\b/', $html, $caps) && count($caps[0]) > 5) {
            $score -= 10;
            $suggestions[] = 'Avoid ALL CAPS words';
        }

        return [
            'score' => max(0, $score),
            'verdict' => $score >= 60 ? 'pass' : 'fail',
            'suggestions' => array_values(array_unique($suggestions)),
        ];
    }
}

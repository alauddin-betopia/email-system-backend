<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class AIRateLimitMiddleware
{
    protected int $maxAttempts = 30;

    protected int $decayMinutes = 1;

    public function handle(Request $request, Closure $next, ?string $maxAttempts = null, ?string $decayMinutes = null): Response
    {
        $max = (int) ($maxAttempts ?? $this->maxAttempts);
        $decay = (int) ($decayMinutes ?? $this->decayMinutes);

        $user = $request->user();
        $key = 'ai_rate_limit:' . ($user?->id ?? $request->ip());

        $current = (int) Cache::get($key, 0);

        if ($current >= $max) {
            return response()->json([
                'message' => 'Too many AI requests. Please wait before trying again.',
                'success' => false,
                'retry_after_seconds' => Cache::ttl($key),
            ], 429);
        }

        Cache::add($key, 0, now()->addMinutes($decay));
        Cache::increment($key);

        return $next($request);
    }
}

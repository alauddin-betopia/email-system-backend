<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Add your Stripe webhook route here:
        'api/v1/stripe/webhook', // Or whatever your actual webhook route is, e.g., 'api/stripe-webhook'
    ];
}
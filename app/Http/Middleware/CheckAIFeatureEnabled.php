<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\SettingApplication;
use Symfony\Component\HttpFoundation\Response;

class CheckAIFeatureEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && !$user->isSuperAdmin()) {
            $setting = SettingApplication::where('company_id', $user->company_id)->first();
            if ($setting && !$setting->ai_features_enabled) {
                return response()->json([
                    'message' => 'AI features are disabled for your company.',
                    'success' => false,
                ], 403);
            }
        }

        return $next($request);
    }
}

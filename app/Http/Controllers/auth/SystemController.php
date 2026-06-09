<?php

namespace App\Http\Controllers\auth;

use App\Helper\JwtHelper;
use Illuminate\Http\Request;
use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Mail\LoginOtpMail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

class SystemController extends Controller
{

 /**
     * Trigger voter secret generation in Service 2
     */
    public function generateVoterSecrets(Request $request)
    {
        // Only super admin can trigger
        // abort_unless(auth()->user()->is_super_admin, 403);

        // Service 2 (Election) base URL from config
        $electionBaseUrl = config('services.election_panel.url');

        // JWT token of current admin user
        $token = $request->bearerToken();

        // Call 6-digit secret generation
        $sixResponse = Http::withToken($token)
            ->post("{$electionBaseUrl}/voters/secrets/six");

        // Call 8-digit secret generation
        $eightResponse = Http::withToken($token)
            ->post("{$electionBaseUrl}/voters/secrets/eight");

        return response()->json([
            'six_digit' => $sixResponse->json(),
            'eight_digit' => $eightResponse->json(),
        ]);
    }

}

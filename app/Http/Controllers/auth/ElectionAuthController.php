<?php

namespace App\Http\Controllers\auth;

use App\Models\User;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;
use Tymon\JWTAuth\Exceptions\JWTException;

class ElectionAuthController extends Controller
{


    // public function generateSSOToken(Request $request)
    // {
    //     $user = auth()->user();

    //     if (!$user) {
    //         return response()->json(['error' => 'Unauthorized'], 401);
    //     }

    //     // Generate token with short expiry for SSO (5-10 minutes)
    //     $token = JWTAuth::claims([
    //         'sso' => true,
    //         'iss' => config('app.url'), // Issuer
    //         'aud' => config('services.election_panel.url'), // Audience
    //         'redirect_to' => $request->get('redirect_to', '/dashboard')
    //     ])->fromUser($user);

    //     // Encrypt the token for additional security
    //     $encryptedToken = Crypt::encryptString($token);

    //     return response()->json([
    //         'token' => $encryptedToken,
    //         'expires_in' => 10 * 60, // 10 minutes
    //         'redirect_url' => config('services.election_panel.url') . '/sso/callback'
    //     ]);
    // }

    public function handleLoginFromElection(Request $request)
    {
        $validatedData = $request->validate([
            'token' => 'required|string',
        ]);
        $token = $validatedData['token'];

        try {
            // Set the token and authenticate
            $user = JWTAuth::setToken($token)->authenticate();

            if (!$user) {
                return response()->json(['error' => 'User not found'], 404);
            }
            // Manually login the user and generate a new token
            auth()->login($user);
            // Generate fresh token for voting system
            $getUserdata = User::with(['panel'])->find($user->id);
            $roles = $getUserdata->getRoleNames();
            $permissions = $getUserdata->getAllPermissions()->pluck('name');

            activity('login')
                ->causedBy($user)
                ->withProperties([
                    'ip' => $request->ip(),
                    'user_agent' => $request->header('User-Agent')
                ])
                ->log('User logged in (MFA disabled)'); // Log for direct login

            return response()->json([
                'token' => $token,
                'user' => $user,
                'panel' => $getUserdata->panel,
                'roles' => $roles,
                'permissions' => $permissions,
                'status' => 200
            ]);
        } catch (JWTException $e) {
            return response()->json(['error' => 'Invalid token: ' . $e->getMessage()], 401);
        }
    }

    // public function validateToken(Request $request)
    // {
    //      try {
    //     // Get token from Authorization header automatically
    //     $token = JWTAuth::getToken();

    //     if (!$token) {
    //         return response()->json(['valid' => false, 'error' => 'Token not provided'], 401);
    //     }

    //     $user = JWTAuth::authenticate($token);

    //     if ($user) {
    //         // Optionally generate a new token
    //         $newToken = JWTAuth::fromUser($user);

    //         return response()->json([
    //             'valid' => true,
    //             'token' => $newToken,
    //             'user' => [
    //                 'id' => $user->id,
    //                 'name' => $user->name,
    //                 'email' => $user->email,
    //             ]
    //         ]);
    //     }

    //     return response()->json(['valid' => false, 'error' => 'Invalid token'], 401);

    //     } catch (JWTException $e) {
    //         return response()->json([
    //             'valid' => false,
    //             'error' => $e->getMessage()
    //         ], 401);
    //     }
    // }


}

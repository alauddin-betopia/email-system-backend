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
use Illuminate\Support\Facades\Mail;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

class AuthController extends Controller
{

    public function verifyToken(Request $request)
    {
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json(['success' => false, 'message' => 'Token missing'], 401);
        }

        $decoded = JwtHelper::verifyToken($token);

        if (! $decoded) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired token'], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Token verified successfully.',
            'data' => $decoded,
        ]);
    }

    // public function login(Request $request)
    // {
    //     $credentials = $request->only('email', 'password');

    //     $userInfo = User::where('email', $credentials['email'])->first();

    //     if (!$userInfo) {
    //         activity()
    //             ->causedBy(null)
    //             ->withProperties([
    //                 'email' => $request->email,
    //                 'ip' => $request->ip(),
    //                 'user_agent' => $request->header('User-Agent')
    //             ])
    //             ->log('Failed login attempt');

    //         return response()->json(['error' => 'invalid_credentials'], 401);
    //     }

    //     $ttl = 1440; //1 day in minutes


    //     if ($userInfo->ttl) {
    //         $ttl = $userInfo->ttl;
    //     }

    //     config(['jwt.ttl' => $ttl]);

    //     // try {
    //     //     if (!$token = JWTAuth::attempt($credentials)) {
    //     //         config(['jwt.ttl' => env('JWT_TTL', 1440)]);
    //     //         return response()->json(['error' => 'invalid_credentials'], 401);
    //     //     }
    //     // } catch (JWTException $e) {
    //     //     config(['jwt.ttl' => env('JWT_TTL', 1440)]);
    //     //     return response()->json(['error' => 'could_not_create_token'], 500);
    //     // }


    //     try {
    //         if (!$token = JWTAuth::attempt($credentials)) {
    //             activity()
    //                 ->causedBy($userInfo)
    //                 ->withProperties([
    //                     'email' => $request->email,
    //                     'ip' => $request->ip(),
    //                     'user_agent' => $request->header('User-Agent')
    //                 ])
    //                 ->log('Failed login attempt');

    //             config(['jwt.ttl' => env('JWT_TTL', 1440)]);
    //             return response()->json(['error' => 'invalid_credentials'], 401);
    //         }
    //     } catch (JWTException $e) {
    //         config(['jwt.ttl' => env('JWT_TTL', 1440)]);
    //         return response()->json(['error' => 'could_not_create_token'], 500);
    //     }

    //     // Get the authenticated user
    //     $user = Auth::user();
    //     $getUserdata = User::with(['panel'])->find($user->id);
    //     $roles = $getUserdata->getRoleNames(); // Spatie method to fetch user roles
    //     $permissions = $getUserdata->getAllPermissions()->pluck('name');


    //     // Log successful login using Spatie
    //     activity('login')
    //         ->causedBy($user)
    //         ->withProperties([
    //             'ip' => $request->ip(),
    //             'user_agent' => $request->header('User-Agent')
    //         ])
    //         ->log('User logged in');

    //     // Return the token and user details
    //     return response()->json([
    //         'token' => $token,
    //         'user' => $user,
    //         'panel' => $getUserdata->panel,
    //         'roles' => $roles,
    //         'permissions' => $permissions,
    //         'status' => 200
    //     ]);
    // }

    public function login(Request $request)
    {
        // Accept email and password in the request.
        // If either is missing, return a 422 validation error.
        if (! $request->has('email') || ! $request->has('password')) {
            return response()->json(['message' => 'Email and password are required.'], 422);
        }

        $credentials = $request->only('email', 'password');

        // Look up the user by email.
        $userInfo = User::where('email', $credentials['email'])->first();

        // If the user does not exist, return a 404 error.
        if (! $userInfo) {
            activity()
                ->causedBy(null)
                ->withProperties([
                    'email' => $request->email,
                    'ip' => $request->ip(),
                    'user_agent' => $request->header('User-Agent')
                ])
                ->log('Failed login attempt - User not found');

            return response()->json(['error' => 'User not found.'], 404);
        }

        $ttl = 1440; // 1 day in minutes

        if ($userInfo->ttl) {
            $ttl = $userInfo->ttl;
        }

        config(['jwt.ttl' => $ttl]);

        try {
            // Attempt to authenticate the user with JWTAuth.
            // If the password is incorrect, JWTAuth::attempt will return false,
            // which satisfies the requirement to return a 401 error for incorrect passwords.
            if (! $token = JWTAuth::attempt($credentials)) {
                activity()
                    ->causedBy($userInfo)
                    ->withProperties([
                        'email' => $request->email,
                        'ip' => $request->ip(),
                        'user_agent' => $request->header('User-Agent')
                    ])
                    ->log('Failed login attempt - Invalid credentials');

                config(['jwt.ttl' => env('JWT_TTL', 1440)]);
                return response()->json(['error' => 'invalid_credentials'], 401);
            }
        } catch (JWTException $e) {
            config(['jwt.ttl' => env('JWT_TTL', 1440)]);
            return response()->json(['error' => 'could_not_create_token'], 500);
        }

        // --- MFA STATUS CHECK LOGIC STARTS HERE ---
        if ($userInfo->mfa_status === true) {
            // If the user has MFA enabled, send an OTP
            $otp = strval(rand(100000, 999999));

            $userInfo->login_otp = $otp;
            $userInfo->otp_expires_at = Carbon::now()->addMinutes(10);
            $userInfo->save();

            Mail::to($userInfo->email)->send(new LoginOtpMail($otp, $userInfo));

            return response()->json([
                'message' => 'OTP sent successfully. Please check your email.',
                'status' => 200
            ]);
        } else {
            // If MFA is NOT enabled, directly log the user in and return the token
            // Get the authenticated user
            // $user = Auth::user(); // This will be the user successfully authenticated by JWTAuth::attempt($credentials)
            // $getUserdata = User::with('company')->find($user->id);
            // $roles = $getUserdata->getRoleNames();
            // $permissions = $getUserdata->getAllPermissions()->pluck('name');

            // activity('login')
            //     ->causedBy($user)
            //     ->withProperties([
            //         'ip' => $request->ip(),
            //         'user_agent' => $request->header('User-Agent')
            //     ])
            //     ->log('User logged in (MFA disabled)'); // Log for direct login

            // // Create a refresh token (rotate-able)
            // $rawRefresh = Str::random(64);
            // $hash = hash('sha256', $rawRefresh);
            // $expiresAt = now()->addDays(30);

            // DB::table('refresh_tokens')->insert([
            //     'user_id' => $user->id,
            //     'token_hash' => $hash,
            //     'expires_at' => $expiresAt,
            //     'created_ip' => $request->ip(),
            //     'created_at' => now(),
            //     'updated_at' => now(),
            // ]);

            // return response()->json([
            //     'token' => $token,
            //     'refresh_token' => $rawRefresh,
            //     'refresh_expires_at' => $expiresAt->toDateTimeString(),
            //     'user' => $user,
            //     // 'panel' => $getUserdata->panel,
            //     'roles' => $roles,
            //     'permissions' => $permissions,
            //     'status' => 200
            // ]);


            // After successful JWTAuth::attempt($credentials)
            $user = Auth::user();

            // Load user with company
            $getUserdata = User::with('company')->find($user->id);

            // Get roles and permissions (Spatie helpers)
            $roles = $getUserdata->getRoleNames();              // ["Company Admin"]
            $permissions = $getUserdata->getAllPermissions()->pluck('name');  // ["dashboard-view", ...]

            // Hide the Eloquent roles relationship to avoid nested objects in the user
            $getUserdata->makeHidden(['roles']);

            // Log activity
            activity('login')
                ->causedBy($user)
                ->withProperties([
                    'ip' => $request->ip(),
                    'user_agent' => $request->header('User-Agent')
                ])
                ->log('User logged in');

            // Create refresh token
            $rawRefresh = Str::random(64);
            $hash = hash('sha256', $rawRefresh);
            $expiresAt = now()->addDays(30);

            DB::table('refresh_tokens')->insert([
                'user_id' => $user->id,
                'token_hash' => $hash,
                'expires_at' => $expiresAt,
                'created_ip' => $request->ip(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'token' => $token,
                'refresh_token' => $rawRefresh,
                'refresh_expires_at' => $expiresAt->toDateTimeString(),
                'user' => $getUserdata,    // includes company
                'roles' => $roles,         // only names
                'permissions' => $permissions,
                'status' => 200
            ]);
        }
        // --- MFA STATUS CHECK LOGIC ENDS HERE ---
    }

    /**
     * Handles the OTP verification process.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyOtp(Request $request)
    {
        // Accept email and otp in the request.
        // If either is missing, return a 422 validation error.
        if (! $request->has('email') || ! $request->has('otp')) {
            return response()->json(['message' => 'Email and OTP are required.'], 422);
        }

        // Find the user by email.
        $user = User::where('email', $request->input('email'))->first();

        // If user does not exist, return a 404 error.
        if (! $user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        // If the OTP is missing, invalid, or expired, return an appropriate error (401 or 410).
        // Check if OTP was even generated
        if (is_null($user->login_otp)) {
            return response()->json(['error' => 'OTP not generated or already used.'], 401);
        }

        // Check if the provided OTP matches the stored OTP
        if ($user->login_otp !== $request->input('otp')) {
            return response()->json(['error' => 'Invalid OTP.'], 401);
        }

        // Check if OTP has expired
        if (Carbon::now()->greaterThan($user->otp_expires_at)) {
            // Clear expired OTP to prevent reuse, as per good practice
            $user->login_otp = null;
            $user->otp_expires_at = null;
            $user->save();
            return response()->json(['error' => 'OTP has expired.'], 410);
        }

        // If valid:
        // Clear the OTP fields from the database.
        $user->login_otp = null;
        $user->otp_expires_at = null;
        $user->save();

        // Log the user in or return a Sanctum API token.
        // Using JWTAuth to generate a token as per the existing logic.
        try {
            $token = JWTAuth::fromUser($user); // Generate a token for the user
        } catch (JWTException $e) {
            return response()->json(['error' => 'could_not_create_token'], 500);
        }

        // Get the authenticated user details, roles, and permissions for the response,
        // similar to the original successful login in the provided snippet.
        $getUserdata = User::find($user->id);
        $roles = $getUserdata->getRoleNames(); // Spatie method to fetch user roles
        $permissions = $getUserdata->getAllPermissions()->pluck('name');

        // Log successful login using Spatie Activitylog
        activity('login')
            ->causedBy($user)
            ->withProperties([
                'ip' => $request->ip(),
                'user_agent' => $request->header('User-Agent')
            ])
            ->log('User logged in via OTP');

        // Return: { "message": "Login successful.", "token": "<token>" }
        // issue refresh token for OTP flow as well
        $rawRefresh = Str::random(64);
        $hash = hash('sha256', $rawRefresh);
        $expiresAt = now()->addDays(30);

        DB::table('refresh_tokens')->insert([
            'user_id' => $user->id,
            'token_hash' => $hash,
            'expires_at' => $expiresAt,
            'created_ip' => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Login successful.',
            'token' => $token,
            'refresh_token' => $rawRefresh,
            'refresh_expires_at' => $expiresAt->toDateTimeString(),
            'user' => $user,
            // 'panel' => $getUserdata->panel,
            'roles' => $roles,
            'permissions' => $permissions,
            'status' => 200
        ]);
    }




    public function user_login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // $ttl = 5256000; //10 years in minutes
        $userInfo = User::where('email', $credentials['email'])->first();

        if (!$userInfo) {
            return response()->json(['error' => 'invalid_credentials'], 401);
        }

        $ttl = 1440; //1 day in minutes


        if ($userInfo->ttl) {
            $ttl = $userInfo->ttl;
        }

        config(['jwt.ttl' => $ttl]);

        try {
            if (!$token = JWTAuth::attempt($credentials)) {
                config(['jwt.ttl' => env('JWT_TTL', 1440)]);
                return response()->json(['error' => 'invalid_credentials'], 401);
            }
        } catch (JWTException $e) {
            config(['jwt.ttl' => env('JWT_TTL', 1440)]);
            return response()->json(['error' => 'could_not_create_token'], 500);
        }

        // Get the authenticated user
        $user = Auth::user();

        // Return the token and user details
        return response()->json([
            'token' => $token,
            'user' => $user,
            'status' => 200
        ]);
    }

    public function logout(Request $request)
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
        } catch (\Exception $e) {
            // token may be missing/invalid
        }

        // If client provided refresh token, revoke it
        $refresh = $request->input('refresh_token');
        if ($refresh) {
            $hash = hash('sha256', $refresh);
            DB::table('refresh_tokens')
                ->where('token_hash', $hash)
                ->update(['revoked_at' => now(), 'updated_at' => now()]);
        }

        return response()->json(['message' => 'Successfully logged out']);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    public function resendOtp(Request $request)
    {

        $credentials = $request->only('email', 'password');
        // Look up the user by email.
        $userInfo = User::where('email', $credentials['email'])->first();
        // --- MFA STATUS CHECK LOGIC STARTS HERE ---
        if ($userInfo->mfa_status === true) {
            // If the user has MFA enabled, send an OTP
            $otp = strval(rand(100000, 999999));
            $userInfo->login_otp = $otp;
            $userInfo->otp_expires_at = Carbon::now()->addMinutes(10);
            $userInfo->save();
            Mail::to($userInfo->email)->send(new LoginOtpMail($otp, $userInfo));
            return response()->json([
                'message' => 'OTP resent successfully. Please check your email.',
                'status' => 200
            ]);
        } else {
            return response()->json([
                'message' => 'MFA is not enabled for this user.',
                'status' => 400
            ]);
        }
    }

    /**
     * Refresh JWT using a valid refresh token.
     */
    public function refresh(Request $request)
    {
        $refresh = $request->input('refresh_token');
        if (! $refresh) {
            return response()->json(['message' => 'refresh_token required'], 422);
        }

        $hash = hash('sha256', $refresh);

        $row = DB::table('refresh_tokens')
            ->where('token_hash', $hash)
            ->whereNull('revoked_at')
            ->first();

        if (! $row) {
            return response()->json(['message' => 'Invalid refresh token'], 401);
        }

        if ($row->expires_at && now()->greaterThan($row->expires_at)) {
            return response()->json(['message' => 'Refresh token expired'], 401);
        }

        // Load user
        $user = \App\Models\User::find($row->user_id);
        if (! $user) return response()->json(['message' => 'User not found'], 404);

        // Issue new JWT
        try {
            $token = JWTAuth::fromUser($user);
        } catch (JWTException $e) {
            return response()->json(['message' => 'Could not create token'], 500);
        }

        // Rotate refresh token: revoke old and create new
        DB::table('refresh_tokens')->where('id', $row->id)->update(['revoked_at' => now(), 'updated_at' => now()]);

        $newRaw = Str::random(64);
        $newHash = hash('sha256', $newRaw);
        $expiresAt = now()->addDays(30);

        DB::table('refresh_tokens')->insert([
            'user_id' => $user->id,
            'token_hash' => $newHash,
            'expires_at' => $expiresAt,
            'created_ip' => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'token' => $token,
            'refresh_token' => $newRaw,
            'refresh_expires_at' => $expiresAt->toDateTimeString(),
        ]);
    }
}

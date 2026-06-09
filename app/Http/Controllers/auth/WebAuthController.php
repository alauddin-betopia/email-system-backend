<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class WebAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Get the authenticated user
            $user = Auth::user();
            $getUserdata = User::find($user->id);

            // If you're using Spatie's permission package and want to use roles/permissions in your web views
            if (method_exists($getUserdata, 'getRoleNames')) {
                $roles = $getUserdata->getRoleNames();
                $permissions = $getUserdata->getAllPermissions()->pluck('name');

                // Store roles and permissions in the session if needed
                session(['user_roles' => $roles]);
                session(['user_permissions' => $permissions]);
            }

            return redirect()->to('/telescope');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

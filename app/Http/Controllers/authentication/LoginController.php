<?php

namespace App\Http\Controllers\authentication;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Models\User;

class LoginController extends Controller
{
    /**
     * Show the login form, or redirect authenticated users to their dashboard.
     */
    public function login(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();

            // If account is deactivated, terminate session immediately
            if ((int) $user->status !== 1) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return view('authentication.login');
            }

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('dashboard');
        }

        return view('authentication.login');
    }

    /**
     * Process an authentication request with rate limiting and role-based redirection.
     */
    public function process_login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $email = $request->input('email');
        $password = $request->input('password');

        // Throttle key unique to the client's email (lowercased) and IP address
        $throttleKey = Str::transliterate(Str::lower($email) . '|' . $request->ip());

        // Check if user has exceeded maximum login attempts (5 attempts per minute)
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return redirect()->back()
                ->withInput($request->only('email'))
                ->with('danger', "Too many login attempts. Please try again in {$seconds} seconds.");
        }

        // Check if user exists in database
        $user = User::where('email', $email)->first();

        // If credentials are valid but account is deactivated
        if ($user && Hash::check($password, $user->password)) {
            if ((int) $user->status !== 1) {
                RateLimiter::hit($throttleKey, 60);

                return redirect()->back()
                    ->withInput($request->only('email'))
                    ->with('danger', 'Your account has been deactivated. Please contact an administrator.');
            }
        }

        $credentials = [
            'email' => $email,
            'password' => $password,
            'status' => 1,
        ];

        if (Auth::attempt($credentials)) {
            // Clear failed attempts counter on successful login
            RateLimiter::clear($throttleKey);

            $request->session()->regenerate();

            session()->flash('success', 'Logged in successfully.');

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('dashboard');
        }

        // Record failed attempt
        RateLimiter::hit($throttleKey, 60);

        return redirect()->back()
            ->withInput($request->only('email'))
            ->with('danger', 'Invalid username or password.');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }
}

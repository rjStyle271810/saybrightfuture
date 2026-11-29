<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Crypt;

class AuthController extends Controller
{
    private const SAVED_LOGIN_COOKIE = 'sbf_saved_login';
    private const SAVED_LOGIN_LIFETIME = 43200;

    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return Auth::user()->canAccessAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('home');
        }

        $savedEmail = null;
        $savedPassword = null;
        $savedRemember = false;

        $cookie = $request->cookie(self::SAVED_LOGIN_COOKIE);
        if ($cookie) {
            try {
                $decoded = json_decode(Crypt::decryptString($cookie), true);
            } catch (\Throwable $e) {
                $decoded = null;
            }

            if (is_array($decoded) && isset($decoded['email'], $decoded['password'])) {
                $savedEmail = $decoded['email'];
                $savedPassword = $decoded['password'];
                $savedRemember = true;
            }
        }

        return view('auth.login', [
            'savedEmail' => $savedEmail,
            'savedPassword' => $savedPassword,
            'savedRemember' => $savedRemember,
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if ($user->status !== 'active') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account is deactivated. Please contact an administrator.']);
            }

            $user->update(['last_login_at' => now()]);
            $request->session()->regenerate();

            if ($remember) {
                Cookie::queue(Cookie::make(
                    self::SAVED_LOGIN_COOKIE,
                    Crypt::encryptString(json_encode([
                        'email' => $credentials['email'],
                        'password' => $credentials['password'],
                    ])),
                    self::SAVED_LOGIN_LIFETIME,
                    null,
                    null,
                    null,
                    true
                ));
            } else {
                Cookie::queue(Cookie::forget(self::SAVED_LOGIN_COOKIE));
            }

            if (!$user->canAccessAdmin()) {
                return redirect()->route('home')->with('success', 'Welcome back, ' . $user->name . '!');
            }

            return redirect()->intended(route('admin.dashboard'))->with('success', 'Welcome back, ' . $user->name . '!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'terms' => ['accepted'],
        ]);

        $user = \App\Models\User::create([
            'name' => $validated['name'],
            'display_name' => $validated['name'],
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'role' => 'editor',
            'status' => 'active',
            'last_login_at' => now(),
        ]);

        Auth::login($user);

        return redirect()->route('admin.dashboard')->with('success', 'Account created successfully! Welcome to Sayo Bright Future.');
    }

    public function showForgotPassword()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.forgot-password');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        return back()->with('status', 'If your account is registered, a password reset link has been dispatched to your email address.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }
}

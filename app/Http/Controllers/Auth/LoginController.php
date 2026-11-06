<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::lower($request->input('email')).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            return back()->withErrors(['email' => trans('auth.throttle', ['seconds' => RateLimiter::availableIn($throttleKey)])])->withInput();
        }

        $remember = (bool) $request->boolean('remember');
        if (Auth::attempt($request->only('email', 'password'), $remember)) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();
            // Redirect to intended localized page or home
            return redirect()->intended(\App\Helpers\CustomUrl::url('/'));
        }

        RateLimiter::hit($throttleKey, 60);
        return back()->withErrors(['email' => trans('auth.failed')])->withInput();
    }
}

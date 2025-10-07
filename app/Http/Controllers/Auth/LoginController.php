<?php

namespace App\Http\Controllers\Auth;

use Inertia\Inertia;
use App\Models\Tenant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class LoginController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        $data = [
            'appName' => strtoupper(config('app.name'))
        ];
        $tenant = Tenant::first();
        return Inertia::render('Login', ['appName'=>$data, 'tenant'=>$tenant]);
    }

    /**
     * Handle an authentication attempt.
     */
    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            activity()->causedBy(Auth::user())->log('User '.auth()->user()->name.' Melakukan Login');
            $request->session()->regenerate();

            return redirect()->intended();
        }

        return to_route('login')->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(): RedirectResponse
    {
        Auth::logout();

        return redirect()->route('login');
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\PermintaanLogin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(Request $request): View
    {
        $rememberedEmail = $request->cookie('remember_email');
        return view('auth.masuk', compact('rememberedEmail'));
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(PermintaanLogin $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Handle "Remember Me" email cookie
        if ($request->boolean('remember')) {
            Cookie::queue('remember_email', $request->email, 60 * 24 * 30); // 30 hari
        } else {
            Cookie::queue(Cookie::forget('remember_email'));
        }

        // Buat token Sanctum untuk user
        $request->user()->tokens()->delete(); // Hapus token lama jika ada
        $token = $request->user()->createToken('auth_token')->plainTextToken;
        $request->session()->put('api_token', $token);

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        if ($request->user()) {
            $request->user()->tokens()->delete();
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}

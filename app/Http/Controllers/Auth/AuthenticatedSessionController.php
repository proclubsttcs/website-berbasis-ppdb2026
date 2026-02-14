<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // === LOGIKA BARU: CEK ROLE ===
        $user = $request->user();

        if ($user->role === 'siswa') {
            // Kalau Siswa, lempar ke Dashboard Siswa
            return redirect()->intended(route('siswa.dashboard', absolute: false));
        } elseif ($user->role === 'admin') {
            // Kalau Admin, lempar ke Dashboard Admin (Default Laravel)
            return redirect()->intended(route('dashboard', absolute: false));
        }

        // Default kalau role tidak dikenal
        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}

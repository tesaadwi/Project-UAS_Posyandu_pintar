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
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        // proses autentikasi
        $request->authenticate();

        // regenerate session (security penting)
        $request->session()->regenerate();

        // AMBIL USER DENGAN AMAN
        $user = $request->user();

        // 🔥 safety check biar tidak NULL error
        if (!$user) {
            return redirect()->route('login')->withErrors([
                'email' => 'Login gagal, user tidak ditemukan.'
            ]);
        }

        // 🔥 redirect berdasarkan role
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'kader') {
            return redirect()->route('kader.dashboard');
        }

        return redirect()->route('orangtua.dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Menangani permintaan autentikasi.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Catat login berhasil
        ActivityLogService::log('Login berhasil ke sistem', 'login');

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Menghancurkan sesi autentikasi.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Catat logout sebelum menghancurkan sesi
        ActivityLogService::log('Logout dari sistem', 'logout');
        
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}

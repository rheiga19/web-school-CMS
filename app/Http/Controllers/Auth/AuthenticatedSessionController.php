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
public function store(LoginRequest $request)
{
    try {
        $request->authenticate();
        $request->session()->regenerate();
        
        // Catat login berhasil
        ActivityLogService::log('Login berhasil ke sistem', 'login');
        
        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }
        
        return redirect()->intended(RouteServiceProvider::HOME);
    } catch (\Exception $e) {
        if ($request->ajax()) {
            return response()->json(['success' => false, 'message' => 'Email atau password salah'], 422);
        }
        
        return back()->withErrors([
            'email' => 'Email atau password salah',
        ]);
    }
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

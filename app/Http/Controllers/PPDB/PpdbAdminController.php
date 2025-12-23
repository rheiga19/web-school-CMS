<?php

namespace App\Http\Controllers\PPDB;

use App\Http\Controllers\Controller;
use App\Models\PpdbRegistration;
use Illuminate\Http\Request;

class PpdbAdminController extends Controller
{
    /**
     * List pendaftar PPDB
     */
    public function index()
    {
        $registrations = PpdbRegistration::with([
            'wave.setting',
            'document',
            'user'
        ])->latest()->paginate(10);

        return view('ppdb.admin.index', compact('registrations'));
    }

    /**
     * Detail pendaftaran
     */
    public function show(PpdbRegistration $ppdb)
    {
        $ppdb->load([
            'wave.setting',
            'document',
            'user'
        ]);

        return view('ppdb.admin.show', compact('ppdb'));
    }

    /**
     * Verifikasi pendaftaran
     */
    public function verify(Request $request, PpdbRegistration $ppdb)
    {
        $ppdb->update([
            'status' => 'verified',
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()
            ->route('ppdb.admin.index')
            ->with('success', 'Pendaftaran diverifikasi');
    }

    /**
     * Tolak pendaftaran
     */
    public function reject(Request $request, PpdbRegistration $ppdb)
    {
        $request->validate([
            'catatan_admin' => 'required'
        ]);

        $ppdb->update([
            'status' => 'rejected',
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()
            ->route('ppdb.admin.index')
            ->with('error', 'Pendaftaran ditolak');
    }
}

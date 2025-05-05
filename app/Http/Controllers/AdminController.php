<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $admins = User::all();
        return view('backend.Admin.admin', compact('admins'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $admin = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Catat aktivitas ini
        ActivityLogService::log("Menambahkan admin baru: {$admin->name}", 'create');

        return redirect()->route('dashboard.admin')->with('success', 'Admin berhasil ditambahkan');
    }

    public function update(Request $request, User $admin)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $admin->id,
        ]);

        $admin->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);
        
        // Catat aktivitas ini
        ActivityLogService::log("Mengubah data admin: {$admin->name}", 'update');
        
        return redirect()->route('dashboard.admin')->with('success', 'Data admin berhasil diperbarui');
    }

    public function destroy(User $admin)
    {
        $adminName = $admin->name;
        $admin->delete();
        
        // Catat aktivitas ini
        ActivityLogService::log("Menghapus admin: {$adminName}", 'delete');
        
        return redirect()->route('dashboard.admin')->with('success', 'Admin berhasil dihapus');
    }

    public function updatePassword(Request $request, User $admin)
    {
        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $admin->update([
            'password' => Hash::make($validated['password']),
        ]);
        
        // Catat aktivitas ini
        ActivityLogService::log("Mengubah password admin: {$admin->name}", 'update');
        
        return redirect()->route('dashboard.admin')->with('success', 'Password admin berhasil diperbarui');
    }
}

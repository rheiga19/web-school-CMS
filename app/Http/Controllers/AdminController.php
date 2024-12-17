<?php

namespace App\Http\Controllers;

use App\Models\User;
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

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('dashboard.admin')->with('success', 'Admin berhasil ditambahkan');
    }

    public function update(Request $request, User $admin)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $admin->id,
        ]);

        $admin->update($validated);

        return redirect()->route('dashboard.admin')->with('success', 'Data admin berhasil diperbarui');
    }

    public function destroy(User $admin)
    {
        if ($admin->id === auth()->id()) {
            return redirect()->route('dashboard.admin')
                ->with('error', 'Tidak dapat menghapus akun yang sedang digunakan');
        }
    
        $admin->delete();
        return redirect()->route('dashboard.admin')
            ->with('success', 'Admin berhasil dihapus');
    }

    public function updatePassword(Request $request, User $admin)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed'
        ]);

        $admin->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('dashboard.admin')->with('success', 'Password berhasil diperbarui');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        // Show only admin accounts to admin users; regular users see all accounts
        $currentRole = auth()->user()->role ?? 'user';
        if (in_array($currentRole, ['admin', 'super-admin'])) {
            $admins = User::whereIn('role', ['admin', 'super-admin'])->get();
        } else {
            $admins = User::all();
        }
        $roles = Role::all();

        // User counts grouped by role
        $userCounts = User::select('role', DB::raw('count(*) as total'))
            ->groupBy('role')
            ->get()
            ->pluck('total', 'role')
            ->toArray();

        return view('backend.Admin.admin', compact('admins', 'roles', 'userCounts'));
    }

    // New: show user management page
    public function users()
    {
        $users = User::latest()->get();
        return view('backend.User.index', compact('users'));
    }

    public function editUser(User $user)
    {
        $roles = Role::all();
        return view('backend.User.edit', compact('user', 'roles'));
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'role' => 'nullable|string|exists:roles,name',
            'status' => 'nullable|string|in:active,inactive',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'] ?? $user->role,
            'status' => $validated['status'] ?? $user->status,
        ]);

        return redirect()->route('dashboard.users')->with('success', 'Pengguna diperbarui');
    }

    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('dashboard.users')->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $name = $user->name;
        $user->delete();
        ActivityLogService::log("Menghapus pengguna: {$name}", 'delete');

        return redirect()->route('dashboard.users')->with('success', 'Pengguna dihapus');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'nullable|string|exists:roles,name',
        ]);

        $admin = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'] ?? 'admin',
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
            'role' => 'nullable|string|exists:roles,name',
        ]);

        $admin->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'] ?? $admin->role,
        ]);
        
        // Catat aktivitas ini
        ActivityLogService::log("Mengubah data admin: {$admin->name}", 'update');
        
        return redirect()->route('dashboard.admin')->with('success', 'Data admin berhasil diperbarui');
    }

    public function destroy(User $admin)
    {
        if ($admin->id === auth()->id()) {
            return redirect()->route('dashboard.admin')->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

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

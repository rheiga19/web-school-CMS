<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleRequest;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(): View
    {
        $roles = Role::latest()->paginate(15);
        $availablePermissions = $this->availablePermissions();
        return view('backend.Role.role', compact('roles', 'availablePermissions'));
    }

    public function create(): View
    {
        $availablePermissions = $this->availablePermissions();
        return view('backend.Role.role', compact('availablePermissions'));
    }

    public function store(RoleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['permissions'] = $request->input('permissions', []);
        Role::create($data);
        return redirect()->route('roles.index')->with('success', 'Role created.');
    }

    public function show(Role $role): View
    {
        return view('backend.Role.show', compact('role'));
    }

    public function edit(Role $role): View
    {
        return view('roles.edit', compact('role'));
    }

    public function update(RoleRequest $request, Role $role): RedirectResponse
    {
        $data = $request->validated();
        $data['permissions'] = $request->input('permissions', []);
        $role->update($data);
        return redirect()->route('roles.index')->with('success', 'Role updated.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Role deleted.');
    }

    // Define available permissions centrally
    protected function availablePermissions(): array
    {
        return [
            'manage_users' => 'Manage Users (create/update/delete users)',
            'manage_roles' => 'Manage Roles',
            'manage_content' => 'Manage Content (blogs, events, gallery)',
            'manage_settings' => 'Manage Site Settings',
        ];
    }
}

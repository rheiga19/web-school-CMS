<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'super-admin', 'label' => 'Super Admin', 'description' => 'Full access to the system'],
            ['name' => 'admin', 'label' => 'Admin', 'description' => 'Administrative user'],
            ['name' => 'user', 'label' => 'User', 'description' => 'Regular user'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['name' => $role['name']], $role);
        }
    }
}

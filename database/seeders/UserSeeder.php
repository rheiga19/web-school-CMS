<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        User::create([
            'name' => 'admin3',
            'email' => 'admin@example.id',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'name' => 'admin2',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);
    }
}

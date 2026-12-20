<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            BlogSeeder::class,
            EventSeeder::class,
            GallerySeeder::class,
            VideoGallerySeeder::class,
        ]);
    }
}

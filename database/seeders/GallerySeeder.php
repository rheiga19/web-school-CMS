<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            Gallery::create([
                'title'       => 'Gallery Foto Ke-' . $i,
                'image'       => 'images/gallery/dummy-' . $i . '.jpg',
                'description' => fake()->sentence(12),
                'category'    => fake()->randomElement([
                    'kegiatan',
                    'event',
                    'dokumentasi',
                    'lainnya'
                ]),
                'order'       => $i,
                'is_active'   => true,
            ]);
        }
    }
}

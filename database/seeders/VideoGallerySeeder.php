<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VideoGallery;

class VideoGallerySeeder extends Seeder
{
    public function run(): void
    {
        $videos = [
            'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'https://youtu.be/9bZkp7q19f0',
            'https://www.youtube.com/watch?v=9bZkp7q19f0',
            'https://www.youtube.com/watch?v=3tmd-ClpJxA',
        ];

        foreach ($videos as $index => $url) {
            VideoGallery::create([
                'title'       => 'Video Gallery Ke-' . ($index + 1),
                'video_url'   => $url, // mutator extract ID
                'description' => fake()->sentence(14),
                'status'      => 'publish', // ✅ SESUAI ENUM
            ]);
        }
    }
}

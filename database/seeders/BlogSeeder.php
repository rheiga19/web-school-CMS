<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first(); // ensure at least one user exists

        if (!$user) {
            return;
        }

        $categories = ['Teknologi', 'Event', 'Berita', 'Tutorial'];
        $statuses   = ['draft', 'published'];

        for ($i = 1; $i <= 10; $i++) {

            $title = "Contoh Blog Ke-{$i}";

            Blog::create([
                'title'    => $title,
                'slug'     => Str::slug($title) . '-' . $i,
                'content'  => fake()->paragraphs(5, true),
                'user_id'  => $user->id,
                'image'    => 'default.jpg',
                'category' => $categories[array_rand($categories)],
                'status'   => $statuses[array_rand($statuses)],
                'created_at' => now()->subDays(rand(1, 30)),
            ]);
        }
    }
}

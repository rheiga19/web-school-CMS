<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['upcoming', 'ongoing', 'completed'];

        for ($i = 1; $i <= 10; $i++) {
            Event::create([
                'name'        => 'Event Contoh Ke-' . $i,
                'description' => fake()->paragraphs(3, true),
                'event_date'  => now()->addDays($i),
                'location'    => 'Yogyakarta',
                'image'       => null,
                'status'      => $statuses[array_rand($statuses)],
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}

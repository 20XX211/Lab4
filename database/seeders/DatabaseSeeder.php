<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            'draft',
            'published',
            'cancelled',
            'completed',
        ];

        foreach ($statuses as $status) {
            Event::factory()
                ->count(3)
                ->create([
                    'status' => $status,
                ]);
        }

        Event::all()->each(function ($event) {
            $registrationCount = fake()->numberBetween(
                1,
                min(5, $event->capacity)
            );

            Registration::factory()
                ->count($registrationCount)
                ->create([
                    'event_id' => $event->id,
                ]);
        });
    }
}


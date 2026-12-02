<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'starts_at' => fake()->dateTimeBetween('now', '+6 months'),
            'venue' => fake()->city(),
            'capacity' => fake()->numberBetween(20, 100),
            'status' => fake()->randomElement([
                'draft',
                'published',
                'cancelled',
                'completed',
            ]),
        ];
    }
}

<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EventItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->catchPhrase,
            'summary' => $this->faker->paragraph(2),
            'location' => $this->faker->city,
            'start' => $this->faker->dateTimeBetween('-1 year', '+1 year'),
            'end' => $this->faker->optional()->dateTimeBetween('now', '+2 years'),
            'image' => $this->faker->optional()->imageUrl(800, 400, 'events'),
            'status' => $this->faker->randomElement(['draft', 'published']),
        ];
    }
}

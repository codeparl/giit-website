<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GalleryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'filename' => $this->faker->unique()->word . '.jpg',
            'url' => $this->faker->imageUrl(800, 600, 'gallery'),
            'category' => $this->faker->randomElement(['gallery', 'event', 'product']),
            'caption' => $this->faker->sentence(6),
            'uploaded_at' => $this->faker->dateTimeBetween('-2 years', 'now'),
        ];
    }
}

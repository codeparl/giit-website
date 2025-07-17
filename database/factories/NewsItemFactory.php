<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class NewsItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(6),
            'summary' => $this->faker->paragraph(3),
            'content' => $this->faker->paragraphs(10, true),
            'author' => $this->faker->optional()->name,
            'image' => $this->faker->optional()->imageUrl(800, 400, 'news'),
            'date' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}

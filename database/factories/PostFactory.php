<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'slug' => $this->faker->unique()->slug,
            'content' => $this->faker->paragraphs(5, true),
            'author_id' => 1, // or use factory if needed
            'image' => $this->faker->optional()->imageUrl(800, 400, 'posts'),
            'excerpt' => $this->faker->sentence(10),
            'status' => $this->faker->randomElement(['published', 'draft']),
            'published_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}

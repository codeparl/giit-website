<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'position' => $this->faker->randomElement(['Alumni', 'Student', 'Staff']),
            'story' => $this->faker->paragraphs(3, true),
            'image' => $this->faker->optional()->imageUrl(400, 400, 'people'),
            'rating' => $this->faker->numberBetween(1, 5),
            'is_featured' => $this->faker->boolean,
        ];
    }
}

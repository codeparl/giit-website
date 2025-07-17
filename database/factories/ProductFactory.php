<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->word . ' Product',
            'category' => $this->faker->randomElement(['General', 'Tech', 'Art']),
            'description' => $this->faker->sentence(8),
            'content' => $this->faker->paragraphs(2, true),
            'image' => $this->faker->optional()->imageUrl(600, 400, 'products'),
            'student_name' => $this->faker->name,
            'course' => $this->faker->randomElement(['CS101', 'ART202', 'TECH303']),
            'is_featured' => $this->faker->boolean,
            'price' => $this->faker->randomFloat(2, 10, 1000),
        ];
    }
}

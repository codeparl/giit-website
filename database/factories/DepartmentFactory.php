<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class DepartmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->company . ' Department',
            'image' => $this->faker->optional()->imageUrl(600, 400, 'departments'),
            'description' => $this->faker->sentence(8),
            'content' => $this->faker->paragraphs(3, true),
            'head' => $this->faker->name,
        ];
    }
}

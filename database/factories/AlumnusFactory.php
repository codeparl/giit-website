<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AlumnusFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'bio' => $this->faker->paragraph(2),
            'story' => $this->faker->optional()->paragraphs(2, true),
            'image' => $this->faker->optional()->imageUrl(400, 400, 'people'),
            'year' => $this->faker->date(),
        ];
    }
}

<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(2),
            'content' => $this->faker->paragraphs(3, true),
            'credits' => $this->faker->numberBetween(1, 6),
            'code' => strtoupper($this->faker->unique()->bothify('??###')),
            'department_id' => 1, // or use factory if needed
            'image' => $this->faker->optional()->imageUrl(600, 400, 'courses'),
            'duration' => $this->faker->randomElement(['3 months', '6 months', '1 year']),
            'level' => $this->faker->randomElement(['short course', 'certificate', 'diploma']),
            'menu_group' => $this->faker->randomElement(['main', 'side']),
            'is_active' => $this->faker->boolean,
            'capacity' => $this->faker->numberBetween(10, 100),
            'fee' => $this->faker->randomFloat(2, 100, 2000),
        ];
    }
}

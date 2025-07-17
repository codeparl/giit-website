<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StaffFactory extends Factory
{
    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->optional()->phoneNumber,
            'department_id' => 1, // or use factory if needed
            'position' => $this->faker->jobTitle,
            'photo' => $this->faker->optional()->imageUrl(400, 400, 'people'),
            'hire_date' => $this->faker->date(),
            'status' => $this->faker->randomElement(['active', 'inactive']),
            'bio' => $this->faker->paragraph(2),
        ];
    }
}

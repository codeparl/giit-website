<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GuildMemberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'position' => $this->faker->randomElement(['President', 'Vice President', 'Secretary', 'Treasurer']),
            'bio' => $this->faker->optional()->paragraph(2),
            'image' => $this->faker->optional()->imageUrl(400, 400, 'people'),
            'is_active' => $this->faker->boolean,
            'order' => $this->faker->numberBetween(1, 10),
        ];
    }
}

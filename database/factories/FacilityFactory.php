<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FacilityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->word . ' Facility',
            'description' => $this->faker->sentence(8),
            'image' => $this->faker->optional()->imageUrl(600, 400, 'facilities'),
            'position' => $this->faker->numberBetween(1, 10),
            'is_active' => $this->faker->boolean,
        ];
    }
}

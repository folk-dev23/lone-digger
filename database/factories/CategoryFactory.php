<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => fake()->unique()->randomElement(['Club Night', 'Concert', 'Techno', 'House', 'Jazz', 'Hip Hop', 'Festival', 'Rooftop', 'Pool Party', 'After Hours'])];
    }
}

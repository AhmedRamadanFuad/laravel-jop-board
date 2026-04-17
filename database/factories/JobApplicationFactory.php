<?php

namespace Database\Factories;

use App\Models\JopApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JopApplication>
 */
class JobApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'expected_salary' => fake()->numberBetween(4_000, 170_000),
        ];
    }
}

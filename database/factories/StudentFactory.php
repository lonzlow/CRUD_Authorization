<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'birthday' => fake()->date('Y-m-d', '2005-01-01'),
            'gender' => fake()->randomElement(['Male', 'Female']),
            'course' => fake()->randomElement(['BSIT', 'BSCS', 'BSBA', 'BSED', 'BSN']),
            'year_level' => fake()->numberBetween(1, 4),
        ];
    }
}

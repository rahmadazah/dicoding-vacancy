<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class VacancyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->jobTitle(),
            'position' => $this->faker->jobTitle(),
            'employment_type' => $this->faker->randomElement(['Full-time', 'Part-time', 'Contract']),
            'candidate_needed' => $this->faker->numberBetween(1, 10),
            'expired_at' => $this->faker->dateTimeBetween('+1 week', '+1 month'),
            'location' => $this->faker->city(),
            'is_remote' => $this->faker->boolean(),
            'description' => $this->faker->paragraph(),
            'salary_min' => $this->faker->numberBetween(3000000, 5000000),
            'salary_max' => $this->faker->numberBetween(6000000, 15000000),
            'show_salary' => $this->faker->boolean(),
            'min_experience' => $this->faker->randomElement(['0-1 year', '1-3 years', '4-5 years']),
        ];
    }
}
<?php

namespace Database\Factories;

use App\Models\LabModule;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabModule> */
class LabModuleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(),
            'title' => fake()->sentence(3),
            'owasp_category' => 'A03:2025 Injection',
            'difficulty' => 'mudah',
            'points' => 100,
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}

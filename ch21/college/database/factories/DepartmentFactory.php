<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->lexify('D???'),
            'name' => fake()->words(2, true),
        ];
    }
}

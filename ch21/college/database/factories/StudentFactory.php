<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'roll_no' => fake()->unique()->numerify('TS-###'),
            'name' => fake()->name(),
            'department_id' => Department::factory(),
            'marks' => fake()->numberBetween(0, 100),
        ];
    }
}

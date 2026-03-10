<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Teacher;
use App\Models\AcademicPeriod;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true),
            'code' => 'C-' . $this->faker->unique()->numberBetween(100, 999),
            'description' => $this->faker->sentence(),
            'credits' => $this->faker->numberBetween(1, 6),
            'teacher_id' => Teacher::query()->inRandomOrder()->value('id'),
            'academic_periods_id' => AcademicPeriod::query()->inRandomOrder()->value('id'),
            'capacity' => $this->faker->numberBetween(10, 50),
            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
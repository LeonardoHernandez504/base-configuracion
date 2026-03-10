<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Student;
use App\Models\Course;

class EnrollmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'enrollment_date' => $this->faker->date(),
            'status' => $this->faker->randomElement(['inscrito', 'retirado', 'finalizado']),
            'final_average' => $this->faker->optional()->randomFloat(2, 60, 100),
            'student_id' => Student::query()->inRandomOrder()->value('id'),
            'course_id' => Course::query()->inRandomOrder()->value('id'),
        ];
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Enrollment;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
        FacultySeeder::class,
        AcademicPeriodSeeder::class,
        TeacherSeeder::class,
        StudentSeeder::class,
        CourseSeeder::class,
        EnrollmentSeeder::class,
        GradeSeeder::class,
        ]);
    }
}
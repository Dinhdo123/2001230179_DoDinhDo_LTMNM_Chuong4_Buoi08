<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentCourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tạo 3 môn học
        $courses = Course::factory(3)->create();

        // Tạo 10 sinh viên
        $students = Student::factory(10)->create();

        // Gán ngẫu nhiên 1-3 môn cho mỗi sinh viên
        foreach ($students as $student) {
            $randomCourses = $courses->random(rand(1, 3));
            $student->courses()->attach($randomCourses);
        }
    }
}


<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Course;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $student1 = Student::create([
            'name' => 'Ali',
            'email' => 'ali@gmail.com'
        ]);

        $student2 = Student::create([
            'name' => 'Ahmed',
            'email' => 'ahmed@gmail.com'
        ]);

        $course1 = Course::create(['name'=>'Laravel']);
        $course2 = Course::create(['name'=>'React']);

        $course1->students()->attach([$student1->id,$student2->id]);
        $course2->students()->attach([$student1->id]);
    }
}
<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

/**
 * Optional standalone seeder — useful if you want to re-seed
 * only the courses without touching students.
 */
class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['title'=>'Introduction to Computer Science','code'=>'CS-101','description'=>'Fundamentals of programming, algorithms, and data structures.','instructor'=>'Dr. Alan Turing','color'=>'#6366f1'],
            ['title'=>'Web Development Bootcamp','code'=>'WD-201','description'=>'Full-stack development with Laravel, Vue, and Tailwind CSS.','instructor'=>'Prof. Lara Croft','color'=>'#0ea5e9'],
            ['title'=>'Data Science & Machine Learning','code'=>'DS-301','description'=>'Statistical modelling, Python, and neural network fundamentals.','instructor'=>'Dr. Grace Hopper','color'=>'#10b981'],
            ['title'=>'Cybersecurity Fundamentals','code'=>'SEC-401','description'=>'Ethical hacking, cryptography, and network defence strategies.','instructor'=>'Prof. Kevin Mitnick','color'=>'#f59e0b'],
            ['title'=>'Cloud Architecture & DevOps','code'=>'CLD-501','description'=>'AWS, Docker, Kubernetes, and CI/CD pipeline design.','instructor'=>'Dr. Werner Vogels','color'=>'#ec4899'],
        ];
        foreach ($courses as $data) {
            Course::create($data);
        }
    }
}

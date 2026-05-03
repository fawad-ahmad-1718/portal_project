<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Students ────────────────────────────────────────────────────────
        $students = collect([
            ['name' => 'Alice Johnson',   'email' => 'alice@portal.test'],
            ['name' => 'Bob Martinez',    'email' => 'bob@portal.test'],
            ['name' => 'Carol White',     'email' => 'carol@portal.test'],
            ['name' => 'David Kim',       'email' => 'david@portal.test'],
            ['name' => 'Eva Patel',       'email' => 'eva@portal.test'],
            ['name' => 'Frank Liu',       'email' => 'frank@portal.test'],
            ['name' => 'Grace Okonkwo',   'email' => 'grace@portal.test'],
            ['name' => 'Henry Brooks',    'email' => 'henry@portal.test'],
        ])->map(fn ($s) => Student::create($s));

        // ── Courses ─────────────────────────────────────────────────────────
        $courses = [
            [
                'title'      => 'Introduction to Computer Science',
                'code'       => 'CS-101',
                'description'=> 'Fundamentals of programming, algorithms, and data structures.',
                'instructor' => 'Dr. Alan Turing',
                'color'      => '#6366f1',
            ],
            [
                'title'      => 'Web Development Bootcamp',
                'code'       => 'WD-201',
                'description'=> 'Full-stack development with Laravel, Vue, and Tailwind CSS.',
                'instructor' => 'Prof. Lara Croft',
                'color'      => '#0ea5e9',
            ],
            [
                'title'      => 'Data Science & Machine Learning',
                'code'       => 'DS-301',
                'description'=> 'Statistical modelling, Python, and neural network fundamentals.',
                'instructor' => 'Dr. Grace Hopper',
                'color'      => '#10b981',
            ],
            [
                'title'      => 'Cybersecurity Fundamentals',
                'code'       => 'SEC-401',
                'description'=> 'Ethical hacking, cryptography, and network defence strategies.',
                'instructor' => 'Prof. Kevin Mitnick',
                'color'      => '#f59e0b',
            ],
            [
                'title'      => 'Cloud Architecture & DevOps',
                'code'       => 'CLD-501',
                'description'=> 'AWS, Docker, Kubernetes, and CI/CD pipeline design.',
                'instructor' => 'Dr. Werner Vogels',
                'color'      => '#ec4899',
            ],
        ];

        foreach ($courses as $data) {
            Course::create($data);
        }

        // ── Enrolments (Many-to-Many via pivot) ─────────────────────────────
        $cs  = Course::where('code', 'CS-101')->first();
        $wd  = Course::where('code', 'WD-201')->first();
        $ds  = Course::where('code', 'DS-301')->first();
        $sec = Course::where('code', 'SEC-401')->first();
        $cld = Course::where('code', 'CLD-501')->first();

        // attach(id, pivot_data) – pivot includes enrolled_at date
        $cs->students()->attach([
            $students[0]->id => ['enrolled_at' => '2024-09-01'],
            $students[1]->id => ['enrolled_at' => '2024-09-01'],
            $students[2]->id => ['enrolled_at' => '2024-09-02'],
            $students[3]->id => ['enrolled_at' => '2024-09-03'],
            $students[6]->id => ['enrolled_at' => '2024-09-04'],
        ]);

        $wd->students()->attach([
            $students[1]->id => ['enrolled_at' => '2024-09-01'],
            $students[3]->id => ['enrolled_at' => '2024-09-01'],
            $students[4]->id => ['enrolled_at' => '2024-09-02'],
            $students[5]->id => ['enrolled_at' => '2024-09-03'],
            $students[7]->id => ['enrolled_at' => '2024-09-04'],
        ]);

        $ds->students()->attach([
            $students[0]->id => ['enrolled_at' => '2024-09-01'],
            $students[4]->id => ['enrolled_at' => '2024-09-01'],
            $students[5]->id => ['enrolled_at' => '2024-09-02'],
            $students[6]->id => ['enrolled_at' => '2024-09-02'],
        ]);

        $sec->students()->attach([
            $students[2]->id => ['enrolled_at' => '2024-09-01'],
            $students[3]->id => ['enrolled_at' => '2024-09-01'],
            $students[7]->id => ['enrolled_at' => '2024-09-03'],
        ]);

        $cld->students()->attach([
            $students[0]->id => ['enrolled_at' => '2024-09-01'],
            $students[1]->id => ['enrolled_at' => '2024-09-02'],
            $students[4]->id => ['enrolled_at' => '2024-09-02'],
            $students[5]->id => ['enrolled_at' => '2024-09-03'],
            $students[6]->id => ['enrolled_at' => '2024-09-04'],
            $students[7]->id => ['enrolled_at' => '2024-09-04'],
        ]);
    }
}

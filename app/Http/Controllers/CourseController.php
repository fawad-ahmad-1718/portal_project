<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\View\View;

class CourseController
{
    /**
     * Display a listing of all courses with their enrolled students.
     *
     * ✅ EAGER LOADING: Course::with('students') fires exactly TWO queries:
     *    1. SELECT * FROM courses
     *    2. SELECT * FROM students WHERE id IN (...)  ← one shot for ALL courses
     *
     * ❌ WITHOUT eager loading (lazy loading) every iteration of the Blade
     *    @foreach would fire its own SELECT, causing the classic N+1 problem.
     */
    public function index(): View
    {
        $courses = Course::with('students')   // <-- Eager Load ✅
                         ->orderBy('code')
                         ->get();

        return view('courses.index', compact('courses'));
    }
}

<?php

use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to the courses listing
Route::get('/', fn () => redirect()->route('courses.index'));

// The main page – all courses with eagerly-loaded students
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');

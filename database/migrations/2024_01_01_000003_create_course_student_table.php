<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * This is the PIVOT TABLE that powers the Many-to-Many
     * relationship between courses and students.
     *
     * Laravel convention: alphabetical order of the two model
     * names in snake_case → course_student
     */
    public function up(): void
    {
        Schema::create('course_student', function (Blueprint $table) {
            $table->id();

            // Foreign key to courses
            $table->foreignId('course_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Foreign key to students
            $table->foreignId('student_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Optional pivot column – e.g. enrolment date
            $table->date('enrolled_at')->nullable();

            // Prevent duplicate enrolments
            $table->unique(['course_id', 'student_id']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_student');
    }
};

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'code', 'description', 'instructor', 'color'];

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    /**
     * A course has many students through the pivot table.
     *
     * Using Eager Loading in the controller (Course::with('students'))
     * ensures ALL student records are fetched in ONE extra query,
     * completely eliminating the N+1 problem.
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class)
                    ->withPivot('enrolled_at')
                    ->withTimestamps();
    }
}

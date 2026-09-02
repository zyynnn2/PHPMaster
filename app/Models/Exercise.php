<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_id',
        'title',
        'description',
        'difficulty',
        'instructions',
        'starter_code',
        'exercise_number',
        
    ];

    /**
     * Exercise belongs to a lesson.
     */
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * Exercise completions.
     */
    public function completions()
    {
        return $this->hasMany(ExerciseCompletion::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'objectives',
        'difficulty',
        'duration',
        'assessment_passing_score',
    ];

    protected $casts = [
        'objectives' => 'array',
        'assessment_passing_score' => 'integer',
    ];

    /**
     * A lesson has many modules.
     */
    public function modules(): HasMany
    {
        return $this->hasMany(LessonModule::class)
            ->orderBy('module_number');
    }

    /**
     * Existing direct relationship to pages.
     *
     * Kept for compatibility with the current system.
     */
    public function pages(): HasMany
    {
        return $this->hasMany(LessonPage::class)
            ->orderBy('page_number');
    }

    public function exercises(): HasMany
    {
        return $this->hasMany(Exercise::class)
            ->orderBy('exercise_number');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(LessonQuestion::class)
            ->orderBy('type')
            ->orderBy('question_number');
    }

    public function assessmentAttempts(): HasMany
    {
        return $this->hasMany(LessonAssessmentAttempt::class)
            ->latest();
    }
}
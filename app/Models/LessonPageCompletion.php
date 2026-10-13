<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonPageCompletion extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'lesson_id',
        'lesson_page_id',
        'completion_type',
        'quiz_score',
        'points_earned',
        'passed',
        'completed_at',
    ];

    protected $casts = [
        'passed' => 'boolean',
        'quiz_score' => 'integer',
        'points_earned' => 'integer',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function lessonPage(): BelongsTo
    {
        return $this->belongsTo(LessonPage::class);
    }
}
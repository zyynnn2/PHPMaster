<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LessonPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_id',
        'lesson_module_id',
        'lesson_topic_id',
        'page_number',
        'activity_number',
        'title',
        'content',
        'activity_type',
    ];

    protected $casts = [
        'page_number' => 'integer',
        'activity_number' => 'integer',
    ];

    /**
     * A page belongs to one lesson.
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * A page belongs to one module.
     */
    public function module(): BelongsTo
    {
        return $this->belongsTo(
            LessonModule::class,
            'lesson_module_id'
        );
    }

    /**
     * A page belongs to one topic.
     */
    public function topic(): BelongsTo
    {
        return $this->belongsTo(
            LessonTopic::class,
            'lesson_topic_id'
        );
    }

    /**
     * A page can have many completion records.
     */
    public function completions(): HasMany
    {
        return $this->hasMany(
            LessonPageCompletion::class,
            'lesson_page_id'
        );
    }
}
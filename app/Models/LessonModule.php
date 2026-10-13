<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LessonModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_id',
        'module_number',
        'title',
        'description',
    ];

    protected $casts = [
        'module_number' => 'integer',
    ];

    /**
     * A module belongs to one lesson.
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * A module has many topics.
     */
    public function topics(): HasMany
    {
        return $this->hasMany(LessonTopic::class)
            ->orderBy('topic_number');
    }

    /**
     * A module can have many activities/pages.
     */
    public function pages(): HasMany
    {
        return $this->hasMany(LessonPage::class)
            ->orderBy('page_number');
    }
}
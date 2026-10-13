<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LessonTopic extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_module_id',
        'topic_number',
        'title',
        'description',
    ];

    protected $casts = [
        'topic_number' => 'integer',
    ];

    /**
     * A topic belongs to one module.
     */
    public function module(): BelongsTo
    {
        return $this->belongsTo(LessonModule::class, 'lesson_module_id');
    }

    /**
     * A topic has many activities/pages.
     */
    public function pages(): HasMany
    {
        return $this->hasMany(LessonPage::class)
            ->orderBy('page_number');
    }
}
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
        'difficulty',
        'duration',
    ];

    /**
     * A lesson has many pages.
     */
    public function pages(): HasMany
    {
        return $this->hasMany(LessonPage::class)
            ->orderBy('page_number');
    }

    /**
     * A lesson has many exercises.
     */
    public function exercises(): HasMany
    {
        return $this->hasMany(Exercise::class);
    }
}
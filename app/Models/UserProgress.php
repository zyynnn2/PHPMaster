<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProgress extends Model
{
    protected $table = 'user_progress';

    protected $fillable = [
        'user_id',
        'lessons_completed',
        'exercises_solved',
        'practice_minutes',
        'overall_progress',
    ];

    protected $casts = [
        'lessons_completed' => 'integer',
        'exercises_solved' => 'integer',
        'practice_minutes' => 'integer',
        'overall_progress' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
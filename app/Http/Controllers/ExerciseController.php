<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\LessonCompletion;
use App\Models\ExerciseCompletion;
use Illuminate\Support\Facades\Auth;

class ExerciseController extends Controller
{
    /**
     * Display all exercises for students.
     */
    public function index()
    {
        $exercises = Exercise::orderBy('id')->get();

        $userId = Auth::id();

        foreach ($exercises as $exercise) {

            // Exercise 1 requires Lesson 1
            // Exercise 2 requires Lesson 2
            // Exercise 3 requires Lesson 3
            $requiredLessonId = $exercise->id;

            // Check if required lesson is completed
            $exercise->unlocked = LessonCompletion::where('user_id', $userId)
                ->where('lesson_id', $requiredLessonId)
                ->exists();

            // Check if exercise is already completed
            $exercise->completed = ExerciseCompletion::where('user_id', $userId)
                ->where('exercise_id', $exercise->id)
                ->exists();
        }

        return view('exercises', compact('exercises'));
    }

    /**
     * Display one exercise.
     */
    public function show(Exercise $exercise)
    {
        $userId = Auth::id();

        // The exercise requires the lesson with the same ID
        $requiredLessonId = $exercise->id;

        // Check lesson completion
        $lessonCompleted = LessonCompletion::where('user_id', $userId)
            ->where('lesson_id', $requiredLessonId)
            ->exists();

        // Prevent access if lesson is not completed
        if (!$lessonCompleted) {
            return redirect()
                ->route('exercises.index')
                ->with('error', 'Please complete the required lesson first.');
        }

        // Check whether exercise is already completed
        $completed = ExerciseCompletion::where('user_id', $userId)
            ->where('exercise_id', $exercise->id)
            ->exists();

        return view('exercise-detail', compact(
            'exercise',
            'completed'
        ));
    }
}
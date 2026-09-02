<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\Lesson;
use App\Models\LessonCompletion;
use App\Models\ExerciseCompletion;
use Illuminate\Support\Facades\Auth;

class StudentExerciseController extends Controller
{
    /**
     * Display all exercises with unlock status.
     */
    public function index()
    {
        $userId = Auth::id();

        $lessons = Lesson::orderBy('id')->get();

        $exercises = Exercise::with('lesson')
            ->orderBy('lesson_id')
            ->orderBy('exercise_number')
            ->get();

        foreach ($exercises as $exercise) {

            $lesson = $exercise->lesson;

            $lessonCompleted = false;

            if ($lesson) {
                $lessonCompleted = LessonCompletion::where('user_id', $userId)
                    ->where('lesson_id', $lesson->id)
                    ->exists();
            }

            /*
             * Exercise unlock rule:
             *
             * Exercise 1 of Lesson 1:
             * unlocked after Lesson 1 is completed.
             *
             * Exercise 2, 3, etc.:
             * unlocked after their lesson is completed.
             *
             * Since your design is one exercise per lesson,
             * this is enough.
             */
            $exercise->is_unlocked = $lessonCompleted;

            $exercise->is_completed = ExerciseCompletion::where(
                'user_id',
                $userId
            )
                ->where('exercise_id', $exercise->id)
                ->where('passed', true)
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

        $lesson = $exercise->lesson;

        if (!$lesson) {
            abort(404);
        }

        /*
         * Exercise can only be opened
         * after its lesson is completed.
         */
        $lessonCompleted = LessonCompletion::where(
            'user_id',
            $userId
        )
            ->where('lesson_id', $lesson->id)
            ->exists();

        if (!$lessonCompleted) {
            return redirect()
                ->route('exercises')
                ->with(
                    'error',
                    'Complete the required lesson first.'
                );
        }

        $isCompleted = ExerciseCompletion::where(
            'user_id',
            $userId
        )
            ->where('exercise_id', $exercise->id)
            ->where('passed', true)
            ->exists();

        return view(
            'exercise-detail',
            compact(
                'exercise',
                'isCompleted'
            )
        );
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\LessonCompletion;
use App\Models\Exercise;
use App\Models\ExerciseCompletion;
use Illuminate\Support\Facades\Auth;

class LessonController extends Controller
{
    /**
     * Display all lessons.
     */
    public function index()
    {
        $userId = Auth::id();

        $lessons = Lesson::with('pages')
            ->orderBy('id')
            ->get();

        foreach ($lessons as $index => $lesson) {

            /*
             * First lesson is always unlocked.
             */
            if ($index === 0) {

                $lesson->is_unlocked = true;

            } else {

                /*
                 * Get the previous lesson.
                 */
                $previousLesson = $lessons->get($index - 1);

                /*
                 * Find the exercise belonging
                 * to the previous lesson.
                 */
                $previousExercise = Exercise::where(
                    'lesson_id',
                    $previousLesson->id
                )
                    ->orderBy('exercise_number')
                    ->first();

                /*
                 * Lesson is unlocked only when
                 * the previous exercise has been passed.
                 */
                $previousExercisePassed = false;

                if ($previousExercise) {

                    $previousExercisePassed =
                        ExerciseCompletion::where(
                            'user_id',
                            $userId
                        )
                            ->where(
                                'exercise_id',
                                $previousExercise->id
                            )
                            ->where('passed', true)
                            ->exists();
                }

                $lesson->is_unlocked = $previousExercisePassed;
            }

            /*
             * Check whether this lesson
             * has already been completed.
             */
            $lesson->is_completed =
                LessonCompletion::where('user_id', $userId)
                    ->where('lesson_id', $lesson->id)
                    ->exists();
        }

        return view(
            'lessons',
            compact('lessons')
        );
    }

    /**
     * Display one lesson.
     */
    public function show(Lesson $lesson)
    {
        $userId = Auth::id();

        $lessons = Lesson::orderBy('id')->get();

        $currentIndex = $lessons->search(
            function ($item) use ($lesson) {
                return $item->id === $lesson->id;
            }
        );

        if ($currentIndex === false) {
            abort(404);
        }

        /*
         * Lesson 1 is always unlocked.
         */
        if ($currentIndex === 0) {

            $isUnlocked = true;

        } else {

            /*
             * Get previous lesson.
             */
            $previousLesson = $lessons->get(
                $currentIndex - 1
            );

            /*
             * Get previous lesson's exercise.
             */
            $previousExercise = Exercise::where(
                'lesson_id',
                $previousLesson->id
            )
                ->orderBy('exercise_number')
                ->first();

            $previousExercisePassed = false;

            if ($previousExercise) {

                $previousExercisePassed =
                    ExerciseCompletion::where(
                        'user_id',
                        $userId
                    )
                        ->where(
                            'exercise_id',
                            $previousExercise->id
                        )
                        ->where('passed', true)
                        ->exists();
            }

            $isUnlocked = $previousExercisePassed;
        }

        /*
         * Prevent direct access to locked lessons.
         */
        if (!$isUnlocked) {

            return redirect()
                ->route('lessons')
                ->with(
                    'error',
                    'Complete the previous exercise first.'
                );
        }

        $lesson->load('pages');

        $isCompleted =
            LessonCompletion::where('user_id', $userId)
                ->where('lesson_id', $lesson->id)
                ->exists();

        return view(
            'lesson-view',
            compact(
                'lesson',
                'isCompleted'
            )
        );
    }

    /**
     * Mark lesson as completed.
     */
    public function complete(Lesson $lesson)
    {
        $userId = Auth::id();

        LessonCompletion::firstOrCreate(
            [
                'user_id' => $userId,
                'lesson_id' => $lesson->id,
            ],
            [
                'completed_at' => now(),
            ]
        );

        return redirect()
    ->route('lessons')
    ->with('success', 'Lesson completed successfully.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Exercise;
use App\Models\LessonCompletion;
use App\Models\ExerciseCompletion;
use App\Models\UserProgress;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    /**
     * Display student progress page.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $progress = UserProgress::firstOrCreate(
            ['user_id' => $user->id],
            [
                'lessons_completed' => 0,
                'exercises_solved' => 0,
                'practice_minutes' => 0,
                'overall_progress' => 0,
            ]
        );

        $this->updateProgress($progress, $user->id);

        $totalLessons = Lesson::count();
        $totalExercises = Exercise::count();

        $achievements = $this->getAchievements(
            $progress->lessons_completed,
            $progress->exercises_solved,
            $progress->practice_minutes,
            (float) $progress->overall_progress
        );

        return view('progress', compact(
            'progress',
            'totalLessons',
            'totalExercises',
            'achievements'
        ));
    }

    /**
     * Return progress data as JSON.
     */
    public function data(Request $request)
    {
        $user = $request->user();

        $progress = UserProgress::firstOrCreate(
            ['user_id' => $user->id],
            [
                'lessons_completed' => 0,
                'exercises_solved' => 0,
                'practice_minutes' => 0,
                'overall_progress' => 0,
            ]
        );

        $this->updateProgress($progress, $user->id);

        $totalLessons = Lesson::count();
        $totalExercises = Exercise::count();

        $achievements = $this->getAchievements(
            $progress->lessons_completed,
            $progress->exercises_solved,
            $progress->practice_minutes,
            (float) $progress->overall_progress
        );

        return response()->json([
            'lessons_completed' => $progress->lessons_completed,
            'total_lessons' => $totalLessons,

            'exercises_solved' => $progress->exercises_solved,
            'total_exercises' => $totalExercises,

            'practice_minutes' => $progress->practice_minutes,

            'overall_progress' => (float) $progress->overall_progress,

            'achievements' => $achievements,
        ]);
    }

    /**
     * Update the user's progress.
     */
    private function updateProgress(
        UserProgress $progress,
        int $userId
    ) {
        /*
        |--------------------------------------------------------------------------
        | Count completed lessons
        |--------------------------------------------------------------------------
        */

        $lessonsCompleted = LessonCompletion::where(
            'user_id',
            $userId
        )
            ->distinct()
            ->count('lesson_id');

        /*
        |--------------------------------------------------------------------------
        | Count completed exercises
        |--------------------------------------------------------------------------
        |
        | Only exercises marked as passed are counted.
        |
        */

        $exercisesSolved = ExerciseCompletion::where(
            'user_id',
            $userId
        )
            ->where('passed', true)
            ->distinct()
            ->count('exercise_id');

        /*
        |--------------------------------------------------------------------------
        | Practice time
        |--------------------------------------------------------------------------
        */

        $practiceMinutes = (int) $progress->practice_minutes;

        /*
        |--------------------------------------------------------------------------
        | Total available content
        |--------------------------------------------------------------------------
        */

        $totalLessons = Lesson::count();
        $totalExercises = Exercise::count();

        /*
        |--------------------------------------------------------------------------
        | Calculate progress
        |--------------------------------------------------------------------------
        |
        | Lessons = 50%
        | Exercises = 50%
        |
        */

        $lessonProgress = $totalLessons > 0
            ? ($lessonsCompleted / $totalLessons) * 50
            : 0;

        $exerciseProgress = $totalExercises > 0
            ? ($exercisesSolved / $totalExercises) * 50
            : 0;

        $overallProgress = min(
            100,
            round(
                $lessonProgress + $exerciseProgress,
                2
            )
        );

        /*
        |--------------------------------------------------------------------------
        | Save latest values
        |--------------------------------------------------------------------------
        */

        $progress->update([
            'lessons_completed' => $lessonsCompleted,
            'exercises_solved' => $exercisesSolved,
            'practice_minutes' => $practiceMinutes,
            'overall_progress' => $overallProgress,
        ]);

        $progress->refresh();
    }

    /**
     * Generate achievements.
     */
    private function getAchievements(
        int $lessonsCompleted,
        int $exercisesSolved,
        int $practiceMinutes,
        float $overallProgress
    ): array {
        $achievements = [];

        /*
        |--------------------------------------------------------------------------
        | First Lesson
        |--------------------------------------------------------------------------
        */

        if ($lessonsCompleted >= 1) {
            $achievements[] = [
                'title' => 'First Steps',
                'description' => 'Complete your first lesson.',
                'icon' => 'fa-shoe-prints',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | 5 Exercises
        |--------------------------------------------------------------------------
        */

        if ($exercisesSolved >= 5) {
            $achievements[] = [
                'title' => 'Getting Started',
                'description' => 'Solve 5 exercises.',
                'icon' => 'fa-star',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | 10 Exercises
        |--------------------------------------------------------------------------
        */

        if ($exercisesSolved >= 10) {
            $achievements[] = [
                'title' => 'PHP Beginner',
                'description' => 'Solve 10 exercises.',
                'icon' => 'fa-medal',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | 25 Exercises
        |--------------------------------------------------------------------------
        */

        if ($exercisesSolved >= 25) {
            $achievements[] = [
                'title' => 'PHP Practitioner',
                'description' => 'Solve 25 exercises.',
                'icon' => 'fa-trophy',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | 60 Minutes
        |--------------------------------------------------------------------------
        */

        if ($practiceMinutes >= 60) {
            $achievements[] = [
                'title' => 'Dedicated Learner',
                'description' => 'Practice for at least 60 minutes.',
                'icon' => 'fa-clock',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | 100% Progress
        |--------------------------------------------------------------------------
        */

        if ($overallProgress >= 100) {
            $achievements[] = [
                'title' => 'PHP Master',
                'description' => 'Complete all available lessons and exercises.',
                'icon' => 'fa-crown',
            ];
        }

        return $achievements;
    }
}
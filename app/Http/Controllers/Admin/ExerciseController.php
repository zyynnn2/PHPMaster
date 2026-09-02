<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\Lesson;
use Illuminate\Http\Request;
class ExerciseController extends Controller
{
    /**
     * Display exercise management page.
     */
   public function page()
{
    $lessons = Lesson::orderBy('id')->get();

    return view('admin.exercises', compact('lessons'));
}

    /**
     * Return all exercises.
     */
    public function index()
    {
        $exercises = Exercise::with('lesson')
            ->orderBy('lesson_id')
            ->orderBy('exercise_number')
            ->get();

        return response()->json($exercises);
    }

    /**
     * Store a new exercise.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'lesson_id' => [
                'required',
                'exists:lessons,id'
            ],

            'title' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'difficulty' => [
                'required',
                'in:easy,medium,hard'
            ],

            'instructions' => [
                'nullable',
                'string'
            ],

            'starter_code' => [
                'nullable',
                'string'
            ],

            

            'exercise_number' => [
                'required',
                'integer',
                'min:1'
            ],

            
        ]);

        /*
        |--------------------------------------------------------------------------
        | Prevent duplicate exercise numbers inside the same lesson
        |--------------------------------------------------------------------------
        */

        $exists = Exercise::where('lesson_id', $validated['lesson_id'])
            ->where('exercise_number', $validated['exercise_number'])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'This exercise number already exists in the selected lesson.'
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Create exercise
        |--------------------------------------------------------------------------
        */

        $exercise = Exercise::create([
            'lesson_id' => $validated['lesson_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'difficulty' => $validated['difficulty'],
            'instructions' => $validated['instructions'] ?? null,
            'starter_code' => $validated['starter_code'] ?? null,
            
            'exercise_number' => $validated['exercise_number'],
            
        ]);

        $exercise->load('lesson');

        return response()->json([
            'message' => 'Exercise created successfully.',
            'exercise' => $exercise
        ], 201);
    }

    /**
     * Display one exercise.
     */
    public function show(Exercise $exercise)
    {
        $exercise->load('lesson');

        return response()->json($exercise);
    }

    /**
     * Update an exercise.
     */
    public function update(
        Request $request,
        Exercise $exercise
    ) {
        $validated = $request->validate([
            'lesson_id' => [
                'required',
                'exists:lessons,id'
            ],

            'title' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'difficulty' => [
                'required',
                'in:easy,medium,hard'
            ],

            'instructions' => [
                'nullable',
                'string'
            ],

            'starter_code' => [
                'nullable',
                'string'
            ],

            

            'exercise_number' => [
                'required',
                'integer',
                'min:1'
            ],

            
        ]);

        /*
        |--------------------------------------------------------------------------
        | Prevent duplicate exercise numbers
        |--------------------------------------------------------------------------
        */

        $exists = Exercise::where('lesson_id', $validated['lesson_id'])
            ->where('exercise_number', $validated['exercise_number'])
            ->where('id', '!=', $exercise->id)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'This exercise number already exists in the selected lesson.'
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Update
        |--------------------------------------------------------------------------
        */

        $exercise->update([
            'lesson_id' => $validated['lesson_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'difficulty' => $validated['difficulty'],
            'instructions' => $validated['instructions'] ?? null,
            'starter_code' => $validated['starter_code'] ?? null,
            'exercise_number' => $validated['exercise_number'],
            
        ]);

        $exercise->load('lesson');

        return response()->json([
            'message' => 'Exercise updated successfully.',
            'exercise' => $exercise
        ]);
    }

    /**
     * Delete an exercise.
     */
    public function destroy(Exercise $exercise)
    {
        $exercise->delete();

        return response()->json([
            'message' => 'Exercise deleted successfully.'
        ]);
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LessonController extends Controller
{
    /**
     * Get all lessons.
     */
    public function index()
    {
        return response()->json(
            Lesson::with('pages')
                ->latest()
                ->get()
        );
    }

    /**
     * Create a new lesson with pages.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'difficulty' => 'required|in:beginner,intermediate,advanced',
            'duration' => 'nullable|string|max:100',

            'pages' => 'required|array|min:1',
            'pages.*.title' => 'required|string|max:255',
            'pages.*.content' => 'required|string',
        ]);

        try {
            $lesson = DB::transaction(function () use ($validated) {

                /*
                 * Create lesson
                 */
                $lesson = Lesson::create([
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'difficulty' => $validated['difficulty'],
                    'duration' => $validated['duration'] ?? null,
                ]);

                /*
                 * Create lesson pages
                 */
                foreach ($validated['pages'] as $index => $page) {
                    $lesson->pages()->create([
                        'page_number' => $index + 1,
                        'title' => $page['title'],
                        'content' => $page['content'],
                    ]);
                }

                return $lesson;
            });

            return response()->json([
                'message' => 'Lesson created successfully.',
                'lesson' => $lesson->load('pages'),
            ], 201);

        } catch (\Throwable $e) {

            return response()->json([
                'message' => 'Failed to create lesson.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get one lesson with pages.
     */
    public function show(Lesson $lesson)
    {
        return response()->json(
            $lesson->load('pages')
        );
    }

    /**
     * Update lesson and its pages.
     */
    public function update(Request $request, Lesson $lesson)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'difficulty' => 'required|in:beginner,intermediate,advanced',
            'duration' => 'nullable|string|max:100',

            'pages' => 'required|array|min:1',
            'pages.*.title' => 'required|string|max:255',
            'pages.*.content' => 'required|string',
        ]);

        try {

            DB::transaction(function () use ($validated, $lesson) {

                /*
                 * Update lesson information
                 */
                $lesson->update([
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'difficulty' => $validated['difficulty'],
                    'duration' => $validated['duration'] ?? null,
                ]);

                /*
                 * Remove old pages
                 */
                $lesson->pages()->delete();

                /*
                 * Create updated pages
                 */
                foreach ($validated['pages'] as $index => $page) {
                    $lesson->pages()->create([
                        'page_number' => $index + 1,
                        'title' => $page['title'],
                        'content' => $page['content'],
                    ]);
                }
            });

            return response()->json([
                'message' => 'Lesson updated successfully.',
                'lesson' => $lesson->load('pages'),
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'message' => 'Failed to update lesson.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete lesson.
     *
     * Lesson pages are automatically deleted because
     * lesson_pages.lesson_id uses cascadeOnDelete().
     */
    public function destroy(Lesson $lesson)
    {
        $lesson->delete();

        return response()->json([
            'message' => 'Lesson deleted successfully.'
        ]);
    }
}
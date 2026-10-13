<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\LessonPage;
use App\Models\LessonQuestion;
use App\Models\LessonTopic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LessonController extends Controller
{
    /**
     * Get all lessons (used by the "Existing Lessons" list).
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
     * Create a lesson with topics, pages, quizzes and summative questions.
     */
    public function store(Request $request)
    {
        $validated = $this->validateLesson($request);

        if ($error = $this->contentError($validated)) {
            return response()->json(['message' => $error], 422);
        }

        try {
            $lesson = DB::transaction(function () use ($validated) {
                $lesson = Lesson::create($this->lessonAttributes($validated));

                $this->syncContent($lesson, $validated);

                return $lesson;
            });

            return response()->json([
                'message' => 'Lesson created successfully.',
                'lesson'  => $this->payload($lesson),
            ], 201);

        } catch (\Throwable $e) {

            return response()->json([
                'message' => 'Failed to create lesson.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get one lesson in the shape the edit form needs.
     */
    public function show(Lesson $lesson)
    {
        return response()->json($this->payload($lesson));
    }

    /**
     * Update a lesson.
     *
     * Existing topics and pages are updated by id (not deleted and
     * recreated), so student progress on those pages is kept.
     */
    public function update(Request $request, Lesson $lesson)
    {
        $validated = $this->validateLesson($request);

        if ($error = $this->contentError($validated)) {
            return response()->json(['message' => $error], 422);
        }

        try {
            DB::transaction(function () use ($validated, $lesson) {
                $lesson->update($this->lessonAttributes($validated));

                $this->syncContent($lesson, $validated);
            });

            return response()->json([
                'message' => 'Lesson updated successfully.',
                'lesson'  => $this->payload($lesson->fresh()),
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'message' => 'Failed to update lesson.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete lesson.
     *
     * Modules, topics, pages, questions and completions are removed
     * by the cascadeOnDelete() foreign keys.
     */
    public function destroy(Lesson $lesson)
    {
        $lesson->delete();

        return response()->json([
            'message' => 'Lesson deleted successfully.'
        ]);
    }

    // =========================================================
    // VALIDATION
    // =========================================================

    private function validateLesson(Request $request): array
    {
        $questionRules = function (string $prefix): array {
            return [
                "$prefix.question"       => 'required|string',
                "$prefix.option_a"       => 'required|string|max:255',
                "$prefix.option_b"       => 'required|string|max:255',
                "$prefix.option_c"       => 'required|string|max:255',
                "$prefix.option_d"       => 'required|string|max:255',
                "$prefix.correct_answer" => 'required|in:a,b,c,d',
            ];
        };

        return $request->validate(array_merge([
            'title'                    => 'required|string|max:255',
            'description'              => 'nullable|string',
            'difficulty'               => 'required|in:beginner,intermediate,advanced',
            'duration'                 => 'nullable|string|max:100',
            'assessment_passing_score' => 'nullable|integer|min:1|max:100',

            'objectives'               => 'nullable|array',
            'objectives.*'             => 'nullable|string|max:255',

            'topics'                       => 'required|array|min:1',
            'topics.*.id'                  => 'nullable|integer',
            'topics.*.title'               => 'required|string|max:255',
            'topics.*.pages'               => 'required|array|min:1',
            'topics.*.pages.*.id'          => 'nullable|integer',
            'topics.*.pages.*.title'       => 'required|string|max:255',
            'topics.*.pages.*.content'     => 'required|string',
            'topics.*.pages.*.activity_type' => 'required|in:reading,quiz,coding',
            'topics.*.pages.*.questions'   => 'nullable|array',

            'summative_questions'          => 'required|array|min:1',
        ],
            $questionRules('topics.*.pages.*.questions.*'),
            $questionRules('summative_questions.*')
        ));
    }

    /**
     * Extra rule: every Quiz page needs at least one question.
     */
    private function contentError(array $data): ?string
    {
        foreach ($data['topics'] as $topic) {
            foreach ($topic['pages'] as $page) {
                if (
                    $page['activity_type'] === 'quiz'
                    && empty($page['questions'])
                ) {
                    return 'Page "' . $page['title']
                        . '" is a Quiz page and needs at least one question.';
                }
            }
        }

        return null;
    }

    private function lessonAttributes(array $data): array
    {
        $objectives = collect($data['objectives'] ?? [])
            ->map(fn ($item) => trim((string) $item))
            ->filter()
            ->values()
            ->all();

        return [
            'title'                    => $data['title'],
            'description'              => $data['description'] ?? null,
            'difficulty'               => $data['difficulty'],
            'duration'                 => $data['duration'] ?? null,
            'assessment_passing_score' => $data['assessment_passing_score'] ?? 80,
            'objectives'               => $objectives,
        ];
    }

    // =========================================================
    // SAVE TOPICS / PAGES / QUESTIONS
    // =========================================================

    private function syncContent(Lesson $lesson, array $data): void
    {
        // Students see topics -> pages, so one hidden default module
        // holds every topic of the lesson.
        $module = $lesson->modules()->firstOrCreate(
            ['module_number' => 1],
            ['title' => $lesson->title]
        );

        $moduleIds = $lesson->modules()->pluck('id');

        $existingTopics = LessonTopic::whereIn('lesson_module_id', $moduleIds)
            ->get()
            ->keyBy('id');

        $existingPages = LessonPage::where('lesson_id', $lesson->id)
            ->get()
            ->keyBy('id');

        // Move current numbers out of the way so reordering never hits
        // the unique (lesson_id, page_number) / (module, topic_number) keys.
        LessonTopic::whereIn('lesson_module_id', $moduleIds)
            ->update(['topic_number' => DB::raw('topic_number + 100000')]);

        LessonPage::where('lesson_id', $lesson->id)
            ->update(['page_number' => DB::raw('page_number + 100000')]);

        // Questions are rebuilt from the form (no student data points at them).
        LessonQuestion::where('lesson_id', $lesson->id)->delete();

        $keptTopicIds = [];
        $keptPageIds  = [];
        $pageNumber   = 1;
        $quizNumber   = 1;

        foreach ($data['topics'] as $topicIndex => $topicData) {

            $topicAttributes = [
                'lesson_module_id' => $module->id,
                'topic_number'     => $topicIndex + 1,
                'title'            => $topicData['title'],
            ];

            $topic = isset($topicData['id'])
                ? $existingTopics->get($topicData['id'])
                : null;

            if ($topic) {
                $topic->update($topicAttributes);
            } else {
                $topic = LessonTopic::create($topicAttributes);
            }

            $keptTopicIds[] = $topic->id;

            foreach ($topicData['pages'] as $pageIndex => $pageData) {

                $pageAttributes = [
                    'lesson_id'        => $lesson->id,
                    'lesson_module_id' => $module->id,
                    'lesson_topic_id'  => $topic->id,
                    'page_number'      => $pageNumber++,
                    'activity_number'  => $pageIndex + 1,
                    'title'            => $pageData['title'],
                    'content'          => $pageData['content'],
                    'activity_type'    => $pageData['activity_type'],
                ];

                $page = isset($pageData['id'])
                    ? $existingPages->get($pageData['id'])
                    : null;

                if ($page) {
                    $page->update($pageAttributes);
                } else {
                    $page = LessonPage::create($pageAttributes);
                }

                $keptPageIds[] = $page->id;

                // Quick quiz questions (Quiz pages only)
                if ($pageData['activity_type'] === 'quiz') {
                    foreach ($pageData['questions'] ?? [] as $question) {
                        LessonQuestion::create(
                            $this->questionAttributes(
                                $lesson,
                                $question,
                                'quick_quiz',
                                $quizNumber++,
                                $page->id
                            )
                        );
                    }
                }
            }
        }

        // Summative assessment questions
        foreach ($data['summative_questions'] as $index => $question) {
            LessonQuestion::create(
                $this->questionAttributes(
                    $lesson,
                    $question,
                    'summative',
                    $index + 1,
                    null
                )
            );
        }

        // Remove pages and topics that were deleted in the form.
        LessonPage::where('lesson_id', $lesson->id)
            ->whereNotIn('id', $keptPageIds)
            ->delete();

        LessonTopic::whereIn('lesson_module_id', $moduleIds)
            ->whereNotIn('id', $keptTopicIds)
            ->delete();
    }

    private function questionAttributes(
        Lesson $lesson,
        array $question,
        string $type,
        int $number,
        ?int $pageId
    ): array {
        return [
            'lesson_id'       => $lesson->id,
            'lesson_page_id'  => $pageId,
            'type'            => $type,
            'question_number' => $number,
            'question'        => $question['question'],
            'option_a'        => $question['option_a'],
            'option_b'        => $question['option_b'],
            'option_c'        => $question['option_c'],
            'option_d'        => $question['option_d'],
            'correct_answer'  => $question['correct_answer'],
        ];
    }

    // =========================================================
    // DATA FOR THE EDIT FORM
    // =========================================================

    private function payload(Lesson $lesson): array
    {
        $lesson->load('pages');

        $questions = $lesson->questions()->get();

        $mapQuestion = fn ($q) => [
            'question'       => $q->question,
            'option_a'       => $q->option_a,
            'option_b'       => $q->option_b,
            'option_c'       => $q->option_c,
            'option_d'       => $q->option_d,
            'correct_answer' => $q->correct_answer,
        ];

        $quizByPage = $questions
            ->where('type', 'quick_quiz')
            ->groupBy('lesson_page_id');

        $topicTitles = LessonTopic::whereIn(
            'id',
            $lesson->pages->pluck('lesson_topic_id')->filter()->unique()->values()
        )->pluck('title', 'id');

        // Pages without a topic (older lessons) go under one topic
        // called "Lesson Pages" so they can still be edited.
        $topics = $lesson->pages
            ->groupBy(fn ($page) => $page->lesson_topic_id ?? 0)
            ->map(function ($pages, $topicId) use ($topicTitles, $quizByPage, $mapQuestion) {
                return [
                    'id'    => $topicId ?: null,
                    'title' => $topicTitles[$topicId] ?? 'Lesson Pages',
                    'pages' => $pages->map(fn ($page) => [
                        'id'            => $page->id,
                        'title'         => $page->title,
                        'content'       => $page->content,
                        'activity_type' => $page->activity_type ?? 'reading',
                        'questions'     => ($quizByPage->get($page->id) ?? collect())
                            ->map($mapQuestion)
                            ->values()
                            ->all(),
                    ])->values()->all(),
                ];
            })
            ->values()
            ->all();

        return [
            'id'                       => $lesson->id,
            'title'                    => $lesson->title,
            'description'              => $lesson->description,
            'difficulty'               => $lesson->difficulty,
            'duration'                 => $lesson->duration,
            'assessment_passing_score' => $lesson->assessment_passing_score ?? 80,
            'objectives'               => $lesson->objectives ?? [],
            'topics'                   => $topics,
            'summative_questions'      => $questions
                ->where('type', 'summative')
                ->map($mapQuestion)
                ->values()
                ->all(),
        ];
    }
}
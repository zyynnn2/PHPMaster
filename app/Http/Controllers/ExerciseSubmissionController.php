<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\ExerciseSubmission;
use App\Models\UserProgress;
use App\Models\ExerciseCompletion;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class ExerciseSubmissionController extends Controller
{
    /**
     * Submit an exercise and let Gemini evaluate it.
     */
    public function store(Request $request, Exercise $exercise)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
            ],
        ]);

        $code = $validated['code'];

        /*
        |--------------------------------------------------------------------------
        | 1. Save student's submission
        |--------------------------------------------------------------------------
        */

        $submission = ExerciseSubmission::updateOrCreate(
    [
        'user_id' => Auth::id(),
        'exercise_id' => $exercise->id,
    ],
    [
        'code' => $code,
        'status' => 'submitted',
        'result' => null,
    ]
);

        /*
        |--------------------------------------------------------------------------
        | 2. Send code to Gemini
        |--------------------------------------------------------------------------
        */

        try {
            $gemini = app(GeminiService::class);

            $prompt = $this->buildEvaluationPrompt(
                $exercise,
                $code
            );

            $aiResponse = $gemini->generate($prompt);

            $evaluation = $this->parseEvaluation($aiResponse);

        } catch (\Throwable $e) {

            /*
            |--------------------------------------------------------------------------
            | Gemini unavailable
            |--------------------------------------------------------------------------
            */

            return response()->json([
                'success' => false,
                'message' => 'Exercise submitted, but AI evaluation is currently unavailable.',
                'submission' => $submission,
            ], 201);
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Save Gemini evaluation
        |--------------------------------------------------------------------------
        */

        $submission->update([
            'status' => $evaluation['status'],
            'result' => json_encode([
                'feedback' => $evaluation['feedback'],
                'error' => $evaluation['error'],
                'suggestion' => $evaluation['suggestion'],
            ]),
        ]);

        /*
        |--------------------------------------------------------------------------
        | 4. Update exercise progress
        |--------------------------------------------------------------------------
        */

        if ($evaluation['status'] === 'passed') {

            ExerciseCompletion::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'exercise_id' => $exercise->id,
                ],
                [
                    'passed' => true,
                    'completed_at' => now(),
                ]
            );

            $this->updateProgress();
        }

        /*
        |--------------------------------------------------------------------------
        | 5. Return result
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'success' => true,
            'message' => 'Exercise evaluated successfully.',
            'submission' => $submission->fresh(),
            'evaluation' => $evaluation,
        ], 201);
    }


    /**
     * Build Gemini evaluation prompt.
     */
    private function buildEvaluationPrompt(
        Exercise $exercise,
        string $code
    ): string {
        return <<<PROMPT
You are the PHP exercise evaluator for PHP Master.

Your ONLY programming language is PHP.

Evaluate the student's PHP exercise submission.

EXERCISE:

Title:
{$exercise->title}

Description:
{$exercise->description}

STUDENT PHP CODE:

{$code}

IMPORTANT RULES:

1. Evaluate ONLY PHP code.
2. Do not evaluate HTML, CSS, JavaScript, Python, Java, C, C++, or other languages.
3. Determine whether the student's PHP solution correctly solves the exercise.
4. Do not invent errors.
5. If the code correctly solves the exercise, mark it as passed.
6. If the code does not correctly solve the exercise, mark it as failed.
7. Consider PHP syntax errors, obvious logic errors, missing requirements, and whether the solution satisfies the exercise.
8. Be fair to beginners.
9. Do not require an exact coding style.
10. Explain the result using simple language.
11. Give useful feedback that helps the student learn.
12. Do not provide corrected code.
13. Do not provide a score or percentage.
14. Do not mention Gemini or the AI model.

Return EXACTLY this structure:

STATUS:
[passed or failed]

FEEDBACK:
[Short explanation of whether the student's solution is correct.]

ERROR:
[Actual PHP error or problem, or "None"]

SUGGESTION:
[Short explanation of what the student should improve, or "No changes needed."]

Now evaluate the student's submission.

PROMPT;
    }


    /**
     * Parse Gemini evaluation.
     */
    /**
 * Parse Gemini evaluation response.
 */
private function parseEvaluation(string $response): array
{
    // Clean the response
    $response = trim($response);

    // Remove Markdown code fences if Gemini adds them
    $response = preg_replace('/```(?:text|markdown)?/i', '', $response);
    $response = str_replace('```', '', $response);

    // Default values
    $status = 'failed';

    $feedback = 'Unable to determine the evaluation.';

    $error = 'Unable to determine the error.';

    $suggestion = 'Review the PHP solution.';


    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    |
    | Handles:
    |
    | STATUS: passed
    | STATUS: **passed**
    | STATUS: PASSed
    | STATUS:
    | **passed**
    |
    */

    if (preg_match(
        '/STATUS\s*:\s*\**\s*(passed|failed)\s*\**/i',
        $response,
        $matches
    )) {
        $status = strtolower(trim($matches[1]));
    }


    /*
    |--------------------------------------------------------------------------
    | FEEDBACK
    |--------------------------------------------------------------------------
    */

    if (preg_match(
        '/FEEDBACK\s*:\s*(.*?)(?=\s*ERROR\s*:|\s*SUGGESTION\s*:|\z)/is',
        $response,
        $matches
    )) {
        $feedback = trim($matches[1]);

        // Remove surrounding Markdown formatting
        $feedback = trim($feedback, "* \t\n\r");
    }


    /*
    |--------------------------------------------------------------------------
    | ERROR
    |--------------------------------------------------------------------------
    */

    if (preg_match(
        '/ERROR\s*:\s*(.*?)(?=\s*SUGGESTION\s*:|\z)/is',
        $response,
        $matches
    )) {
        $error = trim($matches[1]);

        // Remove surrounding Markdown formatting
        $error = trim($error, "* \t\n\r");
    }


    /*
    |--------------------------------------------------------------------------
    | SUGGESTION
    |--------------------------------------------------------------------------
    */

    if (preg_match(
        '/SUGGESTION\s*:\s*(.*?)(?=\z)/is',
        $response,
        $matches
    )) {
        $suggestion = trim($matches[1]);

        // Remove surrounding Markdown formatting
        $suggestion = trim($suggestion, "* \t\n\r");
    }


    /*
    |--------------------------------------------------------------------------
    | Clean common Markdown formatting
    |--------------------------------------------------------------------------
    */

    $feedback = preg_replace('/\*\*(.*?)\*\*/s', '$1', $feedback);
    $error = preg_replace('/\*\*(.*?)\*\*/s', '$1', $error);
    $suggestion = preg_replace('/\*\*(.*?)\*\*/s', '$1', $suggestion);


    /*
    |--------------------------------------------------------------------------
    | Final safety check
    |--------------------------------------------------------------------------
    */

    if (!in_array($status, ['passed', 'failed'], true)) {
        $status = 'failed';
    }


    return [
        'status' => $status,
        'feedback' => trim($feedback),
        'error' => trim($error),
        'suggestion' => trim($suggestion),
    ];
}


    /**
     * Update student's exercise progress.
     */
    private function updateProgress(): void
    {
        $user = Auth::user();

        $progress = UserProgress::firstOrCreate(
            [
                'user_id' => $user->id,
            ],
            [
                'lessons_completed' => 0,
                'exercises_solved' => 0,
                'practice_minutes' => 0,
                'overall_progress' => 0,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Count unique exercises passed
        |--------------------------------------------------------------------------
        */

        $solvedExercises = ExerciseSubmission::where(
            'user_id',
            $user->id
        )
            ->where('status', 'passed')
            ->distinct()
            ->count('exercise_id');


        $progress->update([
            'exercises_solved' => $solvedExercises,
        ]);
    }

    public function destroy($id)
{
    $submission = ExerciseSubmission::findOrFail($id);

    // Make sure the submission belongs to the logged-in user
    if ($submission->user_id !== Auth::id()) {
    abort(403);
}

    // Only passed submissions can be deleted
    if ($submission->status !== 'passed') {
        return back()->with(
            'error',
            'Only passed submissions can be deleted.'
        );
    }

    $submission->delete();

    return redirect()
        ->route('submissions.history')
        ->with(
            'success',
            'Passed submission deleted successfully.'
        );
}

    /**
     * Show submission history.
     */
    public function history()
    {
        $submissions = ExerciseSubmission::with('exercise')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view(
            'submissions.history',
            compact('submissions')
        );
    }


    /**
     * Show a single submission.
     */
    public function show(ExerciseSubmission $submission)
    {
        if ($submission->user_id !== Auth::id()) {
            abort(403);
        }

        $submission->load('exercise');

        return view(
            'submissions.show',
            compact('submission')
        );
    }
}
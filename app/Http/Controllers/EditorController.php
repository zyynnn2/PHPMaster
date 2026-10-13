<?php

namespace App\Http\Controllers;

use App\Models\UserFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\GeminiService;
use Illuminate\Support\Facades\Log;

class EditorController extends Controller
{
    protected GeminiService $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }

    /**
     * Find the PHP executable.
     */
    private function findPhpBinary(): ?string
    {
        $phpBinary = PHP_BINARY;

        if ($phpBinary && is_executable($phpBinary)) {
            return $phpBinary;
        }

        // Windows / XAMPP fallback.
        if (PHP_OS_FAMILY === 'Windows') {
            $candidates = [
                'D:\\xampp\\php\\php.exe',
                'C:\\xampp\\php\\php.exe',
            ];

            foreach ($candidates as $candidate) {
                if (is_file($candidate)) {
                    return $candidate;
                }
            }
        }

        // Unix / Linux fallback.
        $found = trim((string) shell_exec('command -v php'));

        return $found && is_executable($found)
            ? $found
            : null;
    }

    /**
     * RUN PHP CODE
     */
    public function run(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50000',
        ]);

        $code = $validated['code'];
        $phpBinary = $this->findPhpBinary();

        if (!$phpBinary) {
            return response()->json([
                'success' => false,
                'output' => '',
                'errors' => 'PHP executable could not be found.',
                'exit_code' => 1,
            ], 500);
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'php_master_');

        if ($tempPath === false) {
            return response()->json([
                'success' => false,
                'output' => '',
                'errors' => 'Unable to create temporary PHP file.',
                'exit_code' => 1,
            ], 500);
        }

        try {
            if (file_put_contents($tempPath, $code) === false) {
                return response()->json([
                    'success' => false,
                    'output' => '',
                    'errors' => 'Unable to write temporary PHP file.',
                    'exit_code' => 1,
                ], 500);
            }

            $command = escapeshellarg($phpBinary)
                . ' -n '
                . escapeshellarg($tempPath)
                . ' 2>&1';

            $output = [];
            $exitCode = 0;

            exec($command, $output, $exitCode);

            $result = implode("\n", $output);

            return response()->json([
                'success' => $exitCode === 0,
                'output' => $exitCode === 0 ? $result : '',
                'errors' => $exitCode !== 0 ? $result : '',
                'exit_code' => $exitCode,
            ]);
        } catch (\Throwable $e) {
            Log::error('PHP execution failed', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'output' => '',
                'errors' => 'Unable to execute PHP code.',
                'exit_code' => 1,
            ], 500);
        } finally {
            if (file_exists($tempPath)) {
                unlink($tempPath);
            }
        }
    }

    /**
     * LIVE PHP SYNTAX CHECK
     *
     * Uses php -l to check syntax without executing
     * the submitted PHP program.
     */
    public function checkSyntax(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50000',
        ]);

        $code = $validated['code'];
        $phpBinary = $this->findPhpBinary();

        if (!$phpBinary) {
            return response()->json([
                'success' => false,
                'message' => 'PHP executable could not be found.',
                'errors' => [],
            ], 500);
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'php_lint_');

        if ($tempPath === false) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to create temporary file.',
                'errors' => [],
            ], 500);
        }

        try {
            if (file_put_contents($tempPath, $code) === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to write temporary file.',
                    'errors' => [],
                ], 500);
            }

            $command = escapeshellarg($phpBinary)
                . ' -n -l '
                . escapeshellarg($tempPath)
                . ' 2>&1';

            $output = [];
            $exitCode = 0;

            exec($command, $output, $exitCode);

            $message = implode("\n", $output);
            $errors = [];

            if ($exitCode !== 0) {
                preg_match(
                    '/on line (\d+)/i',
                    $message,
                    $lineMatch
                );

                $errors[] = [
                    'line' => isset($lineMatch[1])
                        ? (int) $lineMatch[1]
                        : 1,
                    'message' => $message,
                ];
            }

            return response()->json([
                'success' => $exitCode === 0,
                'message' => $exitCode === 0
                    ? 'No syntax errors detected.'
                    : $message,
                'errors' => $errors,
            ]);
        } catch (\Throwable $e) {
            Log::error('PHP syntax check failed', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to check PHP syntax.',
                'errors' => [],
            ], 500);
        } finally {
            if (file_exists($tempPath)) {
                unlink($tempPath);
            }
        }
    }

    /**
     * AI PHP CODE ANALYSIS - GEMINI
     */
    public function analyze(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50000',
            'output' => 'nullable|string',
            'errors' => 'nullable|string',
            'exit_code' => 'nullable',
        ]);

        $code = $validated['code'];
        $output = $validated['output'] ?? '';
        $errors = $validated['errors'] ?? '';
        $exitCode = $validated['exit_code'] ?? null;

        $prompt = <<<PROMPT
You are the PHP Master AI Code Tutor.

Analyze only the PHP code and PHP execution result below.

PHP CODE:
{$code}

EXECUTION OUTPUT:
{$output}

EXECUTION ERRORS:
{$errors}

EXIT CODE:
{$exitCode}

RULES:
- Discuss PHP programming only.
- Explain the code in beginner-friendly language.
- Use actual errors and output; do not invent errors.
- Identify line numbers when possible.
- If there is no PHP error, say "No error detected."
- Do not provide corrected code.
- Do not mention Gemini, Ollama, or CodeLlama.
- If the request is unrelated to PHP, say:
"PHP Master focuses only on PHP programming."

Return exactly this structure:

CODE EXPLANATION:
Explain what the PHP code does.

WHAT WENT WRONG:
Explain the actual PHP error, or say "No error detected."

WHY IT HAPPENED:
Explain why the error happened, or say "Not applicable."

HOW TO FIX IT:
Explain how the student should fix the problem, or say "No fix needed."

LEARNING TIP:
Give one short PHP learning tip.
PROMPT;

        try {
            $response = $this->gemini->generate($prompt);

            return response()->json([
                'success' => true,
                'response' => $response,
            ]);
        } catch (\Throwable $e) {
            Log::error('PHP code analysis failed', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to connect to the AI PHP tutor.',
            ], 500);
        }
    }

    /**
     * EDITOR PAGE
     */
    public function index(Request $request)
    {
        $template = null;

        if ($request->filled('template')) {
            $template = \App\Models\Template::find(
                $request->input('template')
            );
        }

        return view('editor', compact('template'));
    }

    /**
     * SAVE PHP CODE
     */
    public function save(Request $request)
    {
        $validated = $request->validate([
            'filename' => 'required|string|max:255',
            'code' => 'required|string|max:50000',
        ]);

        $filename = basename($validated['filename']);

        if (!str_ends_with(strtolower($filename), '.php')) {
            $filename .= '.php';
        }

        $file = UserFile::create([
            'user_id' => Auth::id(),
            'filename' => $filename,
            'code' => $validated['code'],
            'language' => 'php',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'File saved successfully.',
            'file' => $file,
        ]);
    }
}

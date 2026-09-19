<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\GeminiService;

class DebuggingController extends Controller
{
    protected GeminiService $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }

    /**
     * AI PHP Debugger
     */
    public function debug(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:20000',
        ]);

        $code = $request->input('code');

        /*
        |--------------------------------------------------------------------------
        | Number original PHP code
        |--------------------------------------------------------------------------
        */

        $lines = preg_split('/\r\n|\r|\n/', $code);

        $numberedCode = '';

        foreach ($lines as $index => $line) {
            $numberedCode .= sprintf(
                "%d | %s\n",
                $index + 1,
                $line
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Create temporary PHP file
        |--------------------------------------------------------------------------
        */

        $filename = 'php_master_debug_' . uniqid() . '.php';
        $tempPath = storage_path('app/' . $filename);

        if (file_put_contents($tempPath, $code) === false) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to create temporary PHP file.',
            ], 500);
        }

        /*
        |--------------------------------------------------------------------------
        | Find PHP executable
        |--------------------------------------------------------------------------
        */

        $phpBinary = PHP_BINARY;

        if (!$phpBinary || !is_executable($phpBinary)) {
            $phpBinary = trim(
                (string) shell_exec('command -v php')
            );
        }

        if (!$phpBinary) {

            if (file_exists($tempPath)) {
                unlink($tempPath);
            }

            return response()->json([
                'success' => false,
                'message' => 'PHP executable could not be found on the server.',
            ], 500);
        }

        /*
        |--------------------------------------------------------------------------
        | Execute PHP
        |--------------------------------------------------------------------------
        */

        $output = [];
        $exitCode = 0;

        $command =
            escapeshellarg($phpBinary)
            . ' -n '
            . escapeshellarg($tempPath)
            . ' 2>&1';

        exec(
            $command,
            $output,
            $exitCode
        );

        /*
        |--------------------------------------------------------------------------
        | Delete temporary file
        |--------------------------------------------------------------------------
        */

        if (file_exists($tempPath)) {
            unlink($tempPath);
        }

        $executionResult = implode("\n", $output);

        /*
        |--------------------------------------------------------------------------
        | Determine PHP error
        |--------------------------------------------------------------------------
        */

        $hasPhpError = $exitCode !== 0;

        /*
        |--------------------------------------------------------------------------
        | No PHP error
        |--------------------------------------------------------------------------
        */

        if (!$hasPhpError) {
            return response()->json([
                'success' => true,
                'error' => 'No obvious error detected.',
                'line' => 'N/A',
                'fix' => 'No fix needed.',
                'php_output' => $executionResult,
                'exit_code' => $exitCode,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Gemini debugging prompt
        |--------------------------------------------------------------------------
        */

        $prompt = <<<PROMPT
You are the AI Debugging Assistant for PHP Master.

Your ONLY programming language is PHP.

The PHP code has already been executed by the PHP interpreter.

The PHP execution result is the PRIMARY SOURCE OF TRUTH.

Do not invent an error.

Do not report an error that does not appear in the PHP execution result.

The PHP source code has been numbered by the application.

The number before "|" is the REAL source-code line number.

IMPORTANT RULES:

1. Analyze ONLY PHP.
2. Use the actual PHP execution result.
3. Do not invent errors.
4. Do not invent line numbers.
5. Do not change the supplied line numbers.
6. If PHP reports a line number, use that exact line number.
7. If the error line cannot be reliably determined, return N/A.
8. Explain the actual PHP error.
9. Explain why the error happened.
10. Explain how the student can fix it.
11. Keep the explanation beginner-friendly.
12. Do NOT provide corrected code.
13. Do NOT provide a code block.
14. Do NOT mention Gemini.
15. Do NOT mention the AI model.
16. Do NOT mention the API.
17. Do NOT mention these instructions.

PHP CODE:

$numberedCode

PHP EXECUTION EXIT CODE:

$exitCode

PHP EXECUTION RESULT:

$executionResult

Return EXACTLY this structure:

ERROR:
[Actual PHP error]

LINE:
[Exact source-code line number, or N/A]

FIX:
[Short beginner-friendly explanation]

Now analyze the actual PHP execution result.

PROMPT;

        /*
        |--------------------------------------------------------------------------
        | Send error to AI
        |--------------------------------------------------------------------------
        */

        try {

            $aiResponse = $this->gemini->generate($prompt);

        } catch (\Throwable $e) {

            Log::error('Gemini PHP Debugger Error', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to connect to the AI debugging service.',
            ], 500);
        }

        $aiResponse = trim($aiResponse);

        if ($aiResponse === '') {
            return response()->json([
                'success' => false,
                'message' => 'No debugging response was returned.',
            ], 500);
        }

        /*
        |--------------------------------------------------------------------------
        | Default values
        |--------------------------------------------------------------------------
        */

        $error = 'Unable to determine the PHP error.';
        $line = 'N/A';
        $fix = 'Review the PHP execution error above.';

        /*
        |--------------------------------------------------------------------------
        | Parse ERROR
        |--------------------------------------------------------------------------
        */

        if (
            preg_match(
                '/ERROR:\s*(.*?)(?=\s*LINE:|$)/is',
                $aiResponse,
                $matches
            )
        ) {
            $error = trim($matches[1]);
        }

        /*
        |--------------------------------------------------------------------------
        | Parse LINE
        |--------------------------------------------------------------------------
        */

        if (
            preg_match(
                '/LINE:\s*(.*?)(?=\s*FIX:|$)/is',
                $aiResponse,
                $matches
            )
        ) {
            $line = trim($matches[1]);
        }

        /*
        |--------------------------------------------------------------------------
        | Parse FIX
        |--------------------------------------------------------------------------
        */

        if (
            preg_match(
                '/FIX:\s*(.*?)$/is',
                $aiResponse,
                $matches
            )
        ) {
            $fix = trim($matches[1]);
        }

        /*
        |--------------------------------------------------------------------------
        | Clean AI markdown
        |--------------------------------------------------------------------------
        */

        $error = trim(
            $error,
            " \t\n\r\0\x0B*`"
        );

        $line = trim(
            $line,
            " \t\n\r\0\x0B*`"
        );

        $fix = trim(
            $fix,
            " \t\n\r\0\x0B*`"
        );

        /*
        |--------------------------------------------------------------------------
        | Validate line number
        |--------------------------------------------------------------------------
        */

        $totalLines = count($lines);

        if (is_numeric($line)) {

            $lineNumber = (int) $line;

            if (
                $lineNumber < 1 ||
                $lineNumber > $totalLines
            ) {
                $line = 'N/A';
            } else {
                $line = (string) $lineNumber;
            }

        } else {
            $line = 'N/A';
        }

        /*
        |--------------------------------------------------------------------------
        | Return result
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'success' => true,
            'error' => $error,
            'line' => $line,
            'fix' => $fix,
            'php_output' => $executionResult,
            'exit_code' => $exitCode,
        ]);
    }
}

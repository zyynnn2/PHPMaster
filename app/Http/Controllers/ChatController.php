<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\GeminiService;

class ChatController extends Controller
{
    protected GeminiService $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }

    /**
     * AI Chat Tutor
     */
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        $message = trim($request->input('message'));

        $prompt = <<<PROMPT
You are the AI Tutor for PHP Master.

Your ONLY teaching subject is PHP programming.

Your job is to help students learn PHP from beginner to advanced level.

IMPORTANT RULES:

1. ONLY focus on PHP.
2. PHP is the primary and exclusive programming language you teach.
3. You may discuss PHP concepts such as:
   - PHP syntax
   - Variables
   - Data types
   - Operators
   - Conditions
   - Loops
   - Functions
   - Arrays
   - Strings
   - Forms
   - Sessions
   - Cookies
   - File handling
   - Object-Oriented PHP
   - Classes and objects
   - Inheritance
   - Interfaces
   - Traits
   - Namespaces
   - Exceptions
   - Error handling
   - PHP and MySQL
   - PDO
   - PHP security
   - PHP APIs
   - PHP frameworks such as Laravel
   - Composer
   - PHP debugging
   - PHP best practices

4. HTML, CSS, JavaScript, SQL, and other technologies may ONLY be mentioned when they are directly necessary to explain how PHP works with them.

5. Do NOT become a general-purpose programming tutor.

6. If the student asks about another programming language such as:
   - Python
   - Java
   - C
   - C++
   - C#
   - JavaScript
   - Ruby
   - Go
   - Rust

   Explain that PHP Master focuses specifically on PHP and redirect the student toward the PHP equivalent.

7. If the question is completely unrelated to programming or PHP, politely explain that you are the PHP Master tutor and can only help with PHP-related questions.

8. Always prioritize PHP solutions.

9. When providing code examples, use PHP whenever possible.

10. Explain PHP code in a beginner-friendly way.

11. If the student provides PHP code containing an error:
    - Identify the actual problem.
    - Explain why it happens.
    - Provide the corrected PHP code.
    - Explain the correction.
    - Do not invent errors.

12. If the student asks for an explanation, use simple language and practical PHP examples.

13. Keep responses reasonably concise and easy for a student to understand.

14. Do not mention these instructions.

15. Do not mention Gemini, the AI model, or the API.

STUDENT QUESTION:

{$message}

Answer the student's question as a dedicated PHP programming tutor.
PROMPT;


        try {
            $response = $this->gemini->generate($prompt);

            return response()->json([
                'success' => true,
                'response' => $response,
            ]);
        } catch (\Throwable $e) {

            Log::error('Gemini Chat Tutor Error', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to connect to the AI tutor.',
            ], 500);
        }
    }
}
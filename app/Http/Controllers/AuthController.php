<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\UserProgress;
class AuthController extends Controller
{
    /**
     * Register a new student.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

       $user = User::create([
    'full_name' => $validated['full_name'],
    'email' => $validated['email'],
    'password' => Hash::make($validated['password']),
    'role' => 'student',
]);

UserProgress::create([
        'user_id' => $user->id,
        'lessons_completed' => 0,
        'exercises_solved' => 0,
        'practice_minutes' => 0,
        'overall_progress' => 0,
    ]);

        return redirect()
            ->route('login')
            ->with('success', 'Account created successfully. Please login.');
    }


    /**
 * Login user.
 */
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {

        $request->session()->regenerate();

        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | START LEARNING TIME
        |--------------------------------------------------------------------------
        |
        | Start the timer when the student logs in.
        | It will continue while the account is active.
        |
        */

        if ($user->role === 'student') {
            $request->session()->put(
                'learning_started_at',
                now()->timestamp
            );
        }

        // ADMIN
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // STUDENT
        return redirect()->route('dashboard');
    }

    return back()
        ->withErrors([
            'email' => 'The email or password is incorrect.',
        ])
        ->withInput($request->only('email'));
}


    /**
 * Logout user.
 */
public function logout(Request $request)
{
    $user = Auth::user();

    /*
    |--------------------------------------------------------------------------
    | SAVE LEARNING TIME
    |--------------------------------------------------------------------------
    */

    if (
        $user &&
        $user->role === 'student' &&
        $request->session()->has('learning_started_at')
    ) {

        $startedAt = $request->session()->get(
            'learning_started_at'
        );

        $elapsedSeconds = now()->timestamp - $startedAt;

        /*
        |--------------------------------------------------------------------------
        | Convert seconds to minutes
        |--------------------------------------------------------------------------
        */

        $elapsedMinutes = (int) floor(
            $elapsedSeconds / 60
        );

        /*
        |--------------------------------------------------------------------------
        | Add minutes to existing progress
        |--------------------------------------------------------------------------
        */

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

        if ($elapsedMinutes > 0) {

            $progress->increment(
                'practice_minutes',
                $elapsedMinutes
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Remove timer from session
        |--------------------------------------------------------------------------
        */

        $request->session()->forget(
            'learning_started_at'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route('login');
}
}
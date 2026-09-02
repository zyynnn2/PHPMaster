<?php

namespace App\Http\Controllers;

use App\Models\UserProgress;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $progress = UserProgress::firstOrCreate(
            ['user_id' => Auth::id()],
            [
                'lessons_completed' => 0,
                'exercises_solved' => 0,
                'practice_minutes' => 0,
                
            ]
        );

        return view('dashboard', compact('progress'));
    }
}
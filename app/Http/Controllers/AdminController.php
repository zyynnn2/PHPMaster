<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Exercise;

class AdminController extends Controller
{
    public function dashboard()
    {
        $lessons = Lesson::latest()->get();
        $exercises = Exercise::latest()->get();

        return view('admin.dashboard', compact(
            'lessons',
            'exercises'
        ));
    }
}
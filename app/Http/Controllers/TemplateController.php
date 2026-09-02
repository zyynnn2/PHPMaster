<?php

namespace App\Http\Controllers;

use App\Models\Template;

class TemplateController extends Controller
{
    /**
     * Display all PHP templates.
     */
    public function index()
    {
        $templates = Template::where('language', 'php')
            ->orderBy('id')
            ->get();

        return view('templates', compact('templates'));
    }
}
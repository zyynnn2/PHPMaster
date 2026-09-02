<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    /**
     * Show Manage Templates page
     */
    public function page()
    {
        return view('admin.templates');
    }

    /**
     * Get all templates
     */
    public function index()
    {
        $templates = Template::latest()->get();

        return response()->json($templates);
    }

    /**
     * Store a new template
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'required|string',
            'language' => 'nullable|string|max:50',
        ]);

        $template = Template::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'code' => $validated['code'],
            'language' => $validated['language'] ?? 'php',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Template created successfully.',
            'template' => $template,
        ], 201);
    }

    /**
     * Show one template
     */
    public function show(Template $template)
    {
        return response()->json($template);
    }

    /**
     * Update a template
     */
    public function update(Request $request, Template $template)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'required|string',
            'language' => 'nullable|string|max:50',
        ]);

        $template->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'code' => $validated['code'],
            'language' => $validated['language'] ?? 'php',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Template updated successfully.',
            'template' => $template->fresh(),
        ]);
    }

    /**
     * Delete a template
     */
    public function destroy(Template $template)
    {
        $template->delete();

        return response()->json([
            'success' => true,
            'message' => 'Template deleted successfully.',
        ]);
    }
}
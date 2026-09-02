<?php

namespace App\Http\Controllers;

use App\Models\UserFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FilesController extends Controller
{
    /**
     * Show Files page
     */
    public function index()
    {
        return view('files');
    }


    /**
     * Get user's files
     */
    public function list()
    {
        $files = UserFile::where('user_id', Auth::id())
            ->orderBy('updated_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'files' => $files
        ]);
    }


    /**
     * Create a new file
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'filename' => 'required|string|max:255',
            'code' => 'required|string',
        ]);

        $filename = trim($validated['filename']);

        /*
         * Automatically add .php
         */
        if (!str_ends_with(strtolower($filename), '.php')) {
            $filename .= '.php';
        }

        /*
         * Prevent duplicate filename for this user
         */
        $exists = UserFile::where('user_id', Auth::id())
            ->where('filename', $filename)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'A file with this name already exists.'
            ], 422);
        }

        $file = UserFile::create([
            'user_id' => Auth::id(),
            'filename' => $filename,
            'code' => $validated['code'],
            'language' => 'php',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'File created successfully.',
            'file' => $file
        ]);
    }


    /**
     * Get one file
     */
    public function show(UserFile $file)
    {
        /*
         * Make sure the file belongs to
         * the currently logged-in user.
         */
        if ($file->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'file' => $file
        ]);
    }


    /**
     * Update file
     */
    public function update(Request $request, UserFile $file)
    {
        if ($file->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.'
            ], 403);
        }

        $validated = $request->validate([
            'filename' => 'required|string|max:255',
            'code' => 'required|string',
        ]);

        $filename = trim($validated['filename']);

        if (!str_ends_with(strtolower($filename), '.php')) {
            $filename .= '.php';
        }

        /*
         * Check duplicate filename,
         * excluding current file.
         */
        $exists = UserFile::where('user_id', Auth::id())
            ->where('filename', $filename)
            ->where('id', '!=', $file->id)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'A file with this name already exists.'
            ], 422);
        }

        $file->update([
            'filename' => $filename,
            'code' => $validated['code'],
            'language' => 'php',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'File updated successfully.',
            'file' => $file->fresh()
        ]);
    }


    /**
     * Delete file
     */
    public function destroy(UserFile $file)
    {
        if ($file->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.'
            ], 403);
        }

        $file->delete();

        return response()->json([
            'success' => true,
            'message' => 'File deleted successfully.'
        ]);
    }
}
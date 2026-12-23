<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    /**
     * Display notes dashboard
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // New accounts start empty — no demo/sample notes are created.
        $notes = $user->notes()
            ->orderByDesc('is_pinned')
            ->orderByDesc('id')
            ->get();

        return view('notes.index', compact('notes'));
    }

    /**
     * Serve full-screen note writing pages (bulb, typo, harbor/modern)
     */
    public function showPage(string $page)
    {
        $pages = [
            'bulb' => 'bulb.html',
            'typo' => 'typo.html',
            'modern' => 'harbor.html',
            'harbor' => 'harbor.html',
        ];

        if (!isset($pages[$page])) {
            abort(404);
        }

        $filePath = public_path('notes-pages/' . $pages[$page]);
        if (!file_exists($filePath)) {
            abort(404);
        }

        return response()->file($filePath, [
            'Content-Type' => 'text/html; charset=utf-8',
            'X-Frame-Options' => 'SAMEORIGIN',
        ]);
    }

    /**
     * Store a newly created note
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'nullable|string|max:5000',
            'color' => 'nullable|string|in:amber,coral,lime,violet,cyan',
            'type' => 'nullable|string|in:modern,typo,bulb',
        ]);

        $note = Auth::user()->notes()->create([
            'title' => $validated['title'],
            'body' => $validated['body'] ?? '',
            'color' => $validated['color'] ?? 'amber',
            'type' => $validated['type'] ?? 'modern',
            'is_pinned' => false,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'note' => $note]);
        }

        return redirect()->route('notes.index')->with('success', 'Note created successfully.');
    }

    /**
     * Update an existing note
     */
    public function update(Request $request, Note $note)
    {
        if ($note->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'nullable|string|max:5000',
            'color' => 'nullable|string|in:amber,coral,lime,violet,cyan',
            'type' => 'nullable|string|in:modern,typo,bulb',
        ]);

        $note->update([
            'title' => $validated['title'],
            'body' => $validated['body'] ?? '',
            'color' => $validated['color'] ?? $note->color,
            'type' => $validated['type'] ?? $note->type,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'note' => $note]);
        }

        return redirect()->route('notes.index')->with('success', 'Note updated successfully.');
    }

    /**
     * Delete a note
     */
    public function destroy(Request $request, Note $note)
    {
        if ($note->user_id !== Auth::id()) {
            abort(403);
        }

        $note->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('notes.index')->with('success', 'Note deleted successfully.');
    }

    /**
     * Toggle note pin state
     */
    public function togglePin(Request $request, Note $note)
    {
        if ($note->user_id !== Auth::id()) {
            abort(403);
        }

        $note->update([
            'is_pinned' => !$note->is_pinned,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'is_pinned' => $note->is_pinned]);
        }

        return redirect()->route('notes.index')->with('success', $note->is_pinned ? 'Note pinned.' : 'Note unpinned.');
    }
}

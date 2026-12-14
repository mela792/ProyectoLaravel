<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{

    public function index()
    {
        $notes = Note::all();

        return view('notes.index', compact('notes'));
    }

    public function create()
    {
        return view('notes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'nullable|date',
        ]);

        Note::create([
            'title' => $request->title,
            'description' => $request->description,
            'done' => $request->has('done'),
            'deadline' => $request->deadline,
        ]);

        return redirect()->route('notes.index');
    }

    public function show(string $id)
    {
        $note = Note::findOrFail($id);

        return view('notes.show', compact('note'));
    }

    public function edit(string $id)
    {
        $note = Note::findOrFail($id);

        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'nullable|date',
        ]);

        $note = Note::findOrFail($id);

        $note->update([
            'title' => $request->title,
            'description' => $request->description,
            'done' => $request->has('done'),
            'deadline' => $request->deadline,
        ]);

        return redirect()->route('notes.index');
    }

    public function destroy(string $id)
    {
        $note = Note::findOrFail($id);

        $note->delete();

        return redirect()->route('notes.index');
    }
}

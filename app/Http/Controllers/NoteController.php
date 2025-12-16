<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use Illuminate\Support\Facades\Storage;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::all();
        return view('notes.index', ['notes' => $notes]);
    }

    public function show(int $id)
    {
        $note = Note::findOrFail($id);
        return view('notes.show', ['note' => $note]);
    }

    public function create()
    {
        return view('notes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|min:2',
            'subtitle' => 'nullable|min:2',
            'content' => 'required|min:5',
            'date' => 'required|date',
            'img' => 'nullable|image|max:2048',
            'img_description' => 'nullable|string',
        ]);

        if ($request->hasFile('img')) {
            $data['img'] = $request->file('img')->store('notes_images', 'public');
        }

        $note = Note::create($data);

        return redirect()->route('notes.index')
            ->with('feedback.message', 'La nota "'.e($note->title).'" se publicó con éxito.');
    }

    public function edit(int $id)
    {
        $note = Note::findOrFail($id);
        return view('notes.edit', ['note' => $note]);
    }

    public function update(Request $request, int $id)
    {
        $note = Note::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|min:2',
            'subtitle' => 'nullable|min:2',
            'content' => 'required|min:5',
            'date' => 'required|date',
            'img' => 'nullable|image|max:2048',
            'img_description' => 'nullable|string',
        ]);

        if ($request->hasFile('img')) {

            if ($note->img && Storage::disk('public')->exists($note->img)) {
                Storage::disk('public')->delete($note->img);
            }

            $data['img'] = $request->file('img')->store('notes_images', 'public');
        }

        $note->update($data);

        return redirect()->route('notes.index')
            ->with('feedback.message', 'La nota "'.e($note->title).'" se actualizó con éxito.');
    }

    public function destroy(int $id)
    {
        $note = Note::findOrFail($id);

        if ($note->img && Storage::disk('public')->exists($note->img)) {
            Storage::disk('public')->delete($note->img);
        }

        $note->delete();

        return redirect()->route('notes.index')
            ->with('feedback.message', 'La nota "'.e($note->title).'" fue eliminada con éxito.');
    }
}

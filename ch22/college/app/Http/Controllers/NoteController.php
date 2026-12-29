<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class NoteController extends Controller
{
    private const RULES = ['text' => 'required|string|max:200'];

    public function index(Request $request): View
    {
        return view('notes.index',
            ['notes' => $request->user()->notes()->latest('id')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->notes()->create($request->validate(self::RULES));
        return to_route('notes.index');
    }

    public function edit(Note $note): View
    {
        Gate::authorize('update', $note);
        return view('notes.edit', ['note' => $note]);
    }

    public function update(Request $request, Note $note): RedirectResponse
    {
        Gate::authorize('update', $note);
        $note->update($request->validate(self::RULES));
        return to_route('notes.index')->with('message', 'The note is changed.');
    }

    public function destroy(Note $note): RedirectResponse
    {
        Gate::authorize('delete', $note);
        $note->delete();
        return to_route('notes.index')->with('message', 'The note is deleted.');
    }
}

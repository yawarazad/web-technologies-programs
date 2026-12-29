<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $word = $request->validate(['word' => 'nullable|string|max:50'])['word'] ?? '';
        $events = Event::withCount('students')
            ->whereLike('title', '%' . addcslashes($word, '\\%_') . '%')
            ->orderBy('starts_at')->orderBy('id')->get();
        return view('events.index', ['word' => $word, 'events' => $events]);
    }

    public function show(Event $event): View
    {
        return view('events.show', ['event' => $event->loadCount('students')]);
    }

    public function store(Request $request, Event $event): RedirectResponse
    {
        $data = $request->validate([
            'roll_no' => 'required|string',
            'email' => 'required|email',
        ]);
        $student = User::where($data)->first();
        if ($student === null) {
            return back()->withInput()->withErrors(
                ['roll_no' => 'No student has this roll number and address.']);
        }
        try {
            $event->register($student);
        } catch (DomainException $error) {
            return back()->withInput()->withErrors(['roll_no' => $error->getMessage()]);
        }
        return to_route('events.show', $event)
            ->with('message', "You are registered, $student->name.");
    }
}

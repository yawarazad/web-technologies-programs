<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventList;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function __construct(private EventList $events)
    {
    }

    public function index(Request $request): View
    {
        $word = $this->word($request);
        return view('events.index',
            ['word' => $word, 'events' => $this->events->search($word)]);
    }

    public function json(Request $request): array
    {
        return $this->events->search($this->word($request));
    }

    public function show(int $id): View
    {
        return view('events.show', ['event' => $this->event($id)]);
    }

    public function store(Request $request, int $id): RedirectResponse
    {
        $event = $this->event($id);
        if (!$event->isOpen()) {
            return to_route('events.show', $id)->with('message',
                'Registration is not possible: ' . $event->seatsText() . '.');
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'roll_no' => ['required', 'regex:/^[A-Z]{2}-\d{3}$/D'],
            'email' => ['required', 'email', 'max:120'],
            'mobile' => ['nullable', 'regex:/^[6-9]\d{9}$/D'],
            'rules' => ['accepted'],
        ], ['roll_no.regex' => 'Two capital letters, a hyphen and three digits']);

        return to_route('events.show', $id)
            ->with('message', "Thank you, {$data['name']}. The form is complete.");
    }

    private function event(int $id): Event
    {
        return $this->events->find($id) ?? abort(404);
    }

    private function word(Request $request): string
    {
        return $request->validate(['word' => 'nullable|string|max:50'])['word'] ?? '';
    }
}

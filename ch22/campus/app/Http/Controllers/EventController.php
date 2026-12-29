<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        return view('events.index', ['word' => $request->input('word'),
            'events' => $this->events($request)]);
    }

    public function json(Request $request): AnonymousResourceCollection
    {
        return EventResource::collection($this->events($request));
    }

    public function show(Event $event): View
    {
        return view('events.show', ['event' => $event->loadCount('students')]);
    }

    public function create(): View
    {
        Gate::authorize('manage-events');
        return view('events.form', ['event' => new Event()]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $event = Event::create($request->values());
        return to_route('events.show', $event)->with('message', 'The event is saved.');
    }

    public function edit(Event $event): View
    {
        Gate::authorize('manage-events');
        return view('events.form', ['event' => $event]);
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $event->update($request->values());
        return to_route('events.show', $event)->with('message', 'The event is saved.');
    }

    private function events(Request $request): Collection
    {
        $word = $request->validate(['word' => 'nullable|string|max:50'])['word'] ?? '';
        return Event::withCount('students')
            ->whereLike('title', '%' . addcslashes($word, '\\%_') . '%')
            ->orderBy('starts_at')->orderBy('id')->get();
    }
}

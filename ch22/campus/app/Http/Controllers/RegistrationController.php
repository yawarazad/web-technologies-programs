<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(User $student): View
    {
        Gate::authorize('see-registrations', $student);
        return view('registrations',
            ['events' => $student->events()->orderBy('starts_at')->get()]);
    }

    public function store(Request $request, Event $event): RedirectResponse
    {
        Gate::authorize('register');
        try {
            $event->register($request->user());
        } catch (DomainException $error) {
            abort(409, $error->getMessage());
        }
        return to_route('registrations.index', $request->user())
            ->with('message', "You are registered for $event->title.");
    }

    public function destroy(Request $request, Event $event): RedirectResponse
    {
        Gate::authorize('register');
        $cancelled = $event->students()->detach($request->user());
        abort_if($cancelled === 0, 404);
        return to_route('registrations.index', $request->user())
            ->with('message', 'The registration is cancelled.');
    }
}

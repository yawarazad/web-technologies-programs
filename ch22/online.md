# Authentication, APIs and Testing in Laravel: Online Programs

These programs continue Section 22.12.

### Program 22.5 Tests for the Login and the Notes

**Problem.** Write feature tests for the login and for the notes of Program 22.2.

**The file `tests/Feature/NoteTest.php`**

```php
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_is_sent_to_the_login(): void
    {
        $this->get('/notes')->assertRedirect('/login');
    }

    public function test_the_login_leads_to_the_requested_page(): void
    {
        $user = User::factory()->create(['password' => 'river-42-lamp-post']);
        $this->get('/notes');
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => $user->email, 'password' => 'river-42-lamp-post'])
            ->assertRedirect('/notes');
        $this->assertAuthenticatedAs($user);
    }

    public function test_only_the_owner_can_change_a_note(): void
    {
        [$owner, $other] = User::factory()->count(2)->create();
        $note = $owner->notes()->create(['text' => 'Return the book']);

        $this->actingAs($other)->get('/notes')->assertDontSee('Return the book');
        $this->put("/notes/$note->id", ['text' => 'x'])->assertForbidden();
        $this->delete("/notes/$note->id")->assertForbidden();
        $this->assertDatabaseHas('notes', ['text' => 'Return the book']);

        $this->actingAs($owner)->put("/notes/$note->id", ['text' => 'Done'])
            ->assertRedirect('/notes');
        $this->assertSame('Done', $note->refresh()->text);
    }
}
```

**Explanation.** The first test proves that a visitor is redirected. The second one opens a protected page, enters a wrong and then the correct password, and expects the redirect to the page that was requested. In the third test, two users are created. `assertForbidden` tests the status 403, and `assertDatabaseHas` proves that the note was not changed. `refresh` reads the note again from the database.

### Program 22.6 Reminder by Email

**Problem.** On the evening before an event, all registered students receive an email.

**The file `routes/console.php`** (application `campus`)

```php
<?php

use App\Mail\EventReminder;
use App\Models\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schedule;

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

Artisan::command('user:password {email}', function (string $email) {
    $user = User::where('email', $email)->firstOrFail();
    $password = $this->secret('New password');
    if (Validator::make(['p' => $password], ['p' => Password::min(15)])->fails()) {
        $this->error('At least 15 characters are needed.');
        return 1;
    }
    $user->update(['password' => $password]);
    $this->info("Password of $user->name stored");
    return 0;
})->purpose('Set the password of a user');

Artisan::command('events:remind', function () {
    $day = now('Asia/Kolkata')->addDay()->startOfDay();
    $events = Event::with('students')->where('starts_at', '>=', $day->copy()->utc())
        ->where('starts_at', '<', $day->copy()->addDay()->utc())->get();
    foreach ($events as $event) {
        foreach ($event->students as $student) {
            Mail::to($student)->queue(new EventReminder($event, $student));
        }
        $this->info("$event->title: {$event->students->count()} reminders");
    }
})->purpose('Send reminders for the events of tomorrow');

Schedule::command('events:remind')->dailyAt('18:00')->timezone('Asia/Kolkata');
```

**The file `app/Mail/EventReminder.php`**

```php
<?php

namespace App\Mail;

use App\Models\Event;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventReminder extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Event $event, public User $student)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Tomorrow: ' . $this->event->title);
    }

    public function content(): Content
    {
        return new Content(text: 'mail.reminder');
    }
}
```

**The view `mail/reminder.blade.php`**

```php
Dear {!! $student->name !!},

you are registered for {!! $event->title !!}.
Time:  {!! $event->indiaTime() !!}
Venue: {!! $event->venue !!}

If you cannot come, please cancel the registration.
```

**Output** of `php artisan events:remind` on 9 February 2027

```text
Web Design Workshop: 2 reminders
```

**Explanation.** *Tomorrow* is calculated in Indian Standard Time and then converted to UTC, because the times are stored in UTC. The emails are placed in the queue. The view is plain text (`text:`) and not HTML, therefore `{!! !!}` is correct here. With `{{ }}`, the character `&` would be displayed as `&amp;`. The first command of the file sets the password of a user.

## Case Study: the Pages of the Organiser

These files complete the site of Section 22.11.

**The file `EventController.php`**

```php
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
```

**The file `app/Http/Requests/EventRequest.php`**

```php
<?php

namespace App\Http\Requests;

use App\Models\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-events');
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(['technical', 'cultural', 'sports'])],
            'venue' => ['required', 'string', 'max:80'],
            'starts_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'capacity' => ['nullable', 'integer', 'between:0,99999'],
            'status' => ['required', Rule::enum(Status::class)],
        ];
    }

    public function values(): array                  // tested values, time in UTC
    {
        $time = Carbon::parse($this->validated('starts_at'), 'Asia/Kolkata')->utc();
        return [...$this->validated(), 'starts_at' => $time];
    }
}
```

**The view `events/form.blade.php`**

```php
<x-layout :title="$event->exists ? 'Change an Event' : 'Add an Event'">
  <form method="post" action="{{ $event->exists
      ? route('events.update', $event) : route('events.store') }}">
    @csrf
    @if ($event->exists) @method('PUT') @endif
    <p><label for="title">Title:</label>
      <input id="title" name="title" value="{{ old('title', $event->title) }}"></p>
    <p><label for="venue">Venue:</label>
      <input id="venue" name="venue" value="{{ old('venue', $event->venue) }}"></p>
    <p><label for="starts_at">Date and time (IST):</label>
      <input type="datetime-local" id="starts_at" name="starts_at"
        value="{{ old('starts_at',
          $event->starts_at?->timezone('Asia/Kolkata')->format('Y-m-d\TH:i')) }}"></p>
    <p><label for="capacity">Seats (empty: no limit):</label>
      <input id="capacity" name="capacity" value="{{ old('capacity', $event->capacity) }}"></p>
    @foreach (['category' => ['technical', 'cultural', 'sports'],
               'status' => ['open', 'closed']] as $name => $choices)
      <p><label for="{{ $name }}">{{ ucfirst($name) }}:</label>
        <select id="{{ $name }}" name="{{ $name }}">
          @foreach ($choices as $c)
            <option @selected($c === old($name,
              $name === 'status' ? $event->status?->value : $event->category))>{{ $c }}</option>
          @endforeach
        </select></p>
    @endforeach
    @foreach ($errors->all() as $message)
      <p class="error">{{ $message }}</p>
    @endforeach
    <p><button>Save</button></p>
  </form>
</x-layout>
```

**The file `app/Http/Resources/EventResource.php`**

```php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'category' => $this->category,
            'venue' => $this->venue,
            'startsAt' => $this->starts_at->format('Y-m-d\TH:i:s\Z'),
            'capacity' => $this->capacity,
            'registered' => $this->students_count,
            'status' => $this->status,
        ];
    }
}
```

**Browser View**

![The form Change an Event with the title, venue, date and time, seats, category and status of the Web Design Workshop](figures/event-form.png)

**Explanation.** A **form request** contains the permission and the rules of a form. Laravel tests both before the action of the controller begins. The time is entered in Indian Standard Time and stored in UTC. An empty box for the seats becomes `null`, which means *no limit*, whereas `0` means that no seats are offered.

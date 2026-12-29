<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class AcceptanceTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;                      // starts from the seeder

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2027-02-01 00:00:00'));
    }

    private function event(string $title): Event
    {
        return Event::where('title', $title)->withCount('students')->firstOrFail();
    }

    private function user(string $name): User
    {
        return User::where('email', "$name@example.edu")->firstOrFail();
    }

    private function register(string $name, string $title): TestResponse
    {
        return $this->actingAs($this->user($name))
            ->post(route('registrations.store', $this->event($title)));
    }

    public function test_seats_are_listed(): void
    {
        $this->get('/')->assertSeeTextInOrder(['Republic Day Run', 'Seats left: 99',
            'Web Design Workshop', 'Seats left: 1', 'Coding Contest', 'Registration closed',
            'Chess Tournament', 'Full', 'Guest Lecture', 'No seats offered',
            'Annual Day', 'No limit on seats']);
    }

    public function test_the_last_seat_is_given_once(): void
    {
        $this->register('neha', 'Web Design Workshop')->assertRedirect();
        $this->assertSame('Full', $this->event('Web Design Workshop')->seatsText());
        $this->register('ravi', 'Web Design Workshop')->assertConflict()->assertSee('Full.');
        $this->assertSame(3, $this->event('Web Design Workshop')->students_count);
    }

    public function test_registrations_are_refused(): void
    {
        $this->register('asha', 'Web Design Workshop')->assertConflict()
            ->assertSee('You are already registered.');
        $cases = ['Chess Tournament' => 'Full.', 'Guest Lecture' => 'No seats offered.',
            'Coding Contest' => 'Registration closed.',
            'Republic Day Run' => 'The event has already begun.'];
        foreach ($cases as $title => $reason) {
            $this->register('neha', $title)->assertConflict()->assertSee($reason);
        }
        $this->assertDatabaseCount('registrations', 6);
    }

    public function test_registration_ends_when_the_event_begins(): void
    {
        $start = $this->event('Annual Day')->starts_at;
        $this->travelTo($start->copy()->subSecond());
        $this->register('neha', 'Annual Day')->assertRedirect();
        $this->travelTo($start);
        $this->register('ravi', 'Annual Day')->assertConflict()
            ->assertSee('The event has already begun.');
    }

    public function test_a_student_sees_only_their_registrations(): void
    {
        $this->actingAs($this->user('asha'));
        $this->get(route('registrations.index', $this->user('asha')))
            ->assertOk()->assertSee('Annual Day');
        $this->get(route('registrations.index', $this->user('imran')))->assertForbidden();
    }

    public function test_a_registration_can_be_cancelled_once(): void
    {
        $path = route('registrations.destroy', $this->event('Annual Day'));
        $this->actingAs($this->user('asha'))->delete($path)->assertRedirect();
        $this->delete($path)->assertNotFound();
        $this->assertDatabaseCount('registrations', 5);
    }

    public function test_only_the_organiser_saves_events(): void
    {
        $title = '<b>Quiz</b> & "Fun"';
        $data = ['title' => $title, 'category' => 'cultural', 'venue' => 'Lab 1',
            'starts_at' => '2027-02-14T10:30', 'capacity' => '', 'status' => 'open'];
        $this->post('/events', $data)->assertRedirect('/login');
        $this->actingAs($this->user('asha'))->post('/events', $data)->assertForbidden();

        $this->actingAs($this->user('organiser'))->post('/events', $data)->assertRedirect();
        $this->get('/')->assertSee($title)->assertDontSee('<b>Quiz', escape: false);
        $event = $this->event($title);
        $this->assertSame('2027-02-14 05:00:00', $event->starts_at->toDateTimeString());
        $this->assertNull($event->capacity);

        $this->put("/events/$event->id", ['title' => ''])->assertSessionHasErrors('title');
        $this->put("/events/$event->id", [...$data, 'capacity' => '0'])->assertRedirect();
        $this->assertSame(0, $event->refresh()->capacity);
    }

    public function test_search_text_is_not_executed(): void
    {
        $this->get('/?word=' . urlencode("' OR '1'='1"))->assertOk()->assertSee('Events: 0');
    }

    public function test_a_registration_without_an_event_is_refused(): void
    {
        $this->actingAs($this->user('neha'))->post('/events//registration')->assertNotFound();
        $this->post('/events/999/registration')->assertNotFound();
        $this->assertDatabaseCount('registrations', 6);
    }
}

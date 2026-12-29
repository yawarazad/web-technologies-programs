<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function user(string $name): User
    {
        return User::where('email', "$name@example.edu")->firstOrFail();
    }

    public function test_every_page_has_the_security_headers(): void
    {
        $response = $this->get('/');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString("frame-ancestors 'none'",
            $response->headers->get('Content-Security-Policy'));
        $response->assertHeaderMissing('Strict-Transport-Security');
        $this->get('https://localhost/')->assertHeader('Strict-Transport-Security');
    }

    public function test_the_session_cookie_is_protected(): void
    {
        $cookie = $this->get('/')->getCookie(config('session.cookie'));
        $this->assertTrue($cookie->isHttpOnly());
        $this->assertSame('lax', $cookie->getSameSite());
    }

    public function test_registrations_are_private(): void
    {
        $page = route('registrations.index', $this->user('asha'));
        $this->get($page)->assertRedirect('/login');
        $this->actingAs($this->user('imran'))->get($page)->assertForbidden()
            ->assertDontSee('Annual Day');
        $this->actingAs($this->user('organiser'))->get($page)->assertForbidden();
        $this->actingAs($this->user('asha'))->get($page)->assertOk();
    }

    public function test_only_the_organiser_sees_the_names(): void
    {
        $page = route('events.show', Event::where('title', 'Annual Day')->first());
        $this->get($page)->assertDontSee('Asha Verma');
        $this->actingAs($this->user('imran'))->get($page)->assertDontSee('Asha Verma');
        $this->actingAs($this->user('organiser'))->get($page)->assertSee('Asha Verma');
    }

    public function test_failed_logins_are_logged_without_the_password(): void
    {
        Log::spy();
        $this->post('/login', ['email' => 'asha@example.edu', 'password' => 'guess-1']);
        Log::shouldHaveReceived('warning')->once()->withArgs(fn ($text, $data) =>
            $text === 'Login failed' && !str_contains(json_encode($data), 'guess-1'));
    }
}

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

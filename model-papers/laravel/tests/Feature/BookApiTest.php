<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_book_is_stored_and_returned(): void
    {
        $this->postJson('/api/books', ['title' => 'Networks', 'copies' => 2])
            ->assertStatus(201)->assertJsonPath('title', 'Networks');
        $this->getJson('/api/books')->assertOk()->assertJsonPath('data.0.copies', 2);
    }

    public function test_wrong_data_are_refused(): void
    {
        $this->postJson('/api/books', ['title' => ''])
            ->assertStatus(422)->assertJsonValidationErrors(['title', 'copies']);
        $this->assertDatabaseCount('books', 0);
    }

    public function test_an_unknown_book_gives_404(): void
    {
        $this->getJson('/api/books/99')->assertNotFound();
    }
}

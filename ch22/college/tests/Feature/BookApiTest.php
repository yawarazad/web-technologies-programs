<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookApiTest extends TestCase
{
    use RefreshDatabase;

    private const BOOK = ['title' => 'Learning PHP', 'author' => 'R. Mehta', 'year' => 2024];

    private function login(string $role): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => $role]));
    }

    public function test_everybody_can_read_books(): void
    {
        $book = Book::factory()->create(self::BOOK);
        $this->getJson('/api/books')->assertOk()->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Learning PHP');
        $this->getJson("/api/books/$book->id")->assertOk()
            ->assertExactJson(['data' => ['id' => $book->id, ...self::BOOK]]);
        $this->getJson('/api/books/0')->assertNotFound();
    }

    public function test_only_teachers_can_change_books(): void
    {
        $this->postJson('/api/books', self::BOOK)->assertUnauthorized();
        $this->login('student');
        $this->postJson('/api/books', self::BOOK)->assertForbidden();
        $this->assertDatabaseCount('books', 0);
    }

    public function test_a_teacher_adds_changes_and_deletes_a_book(): void
    {
        $this->login('teacher');
        $id = $this->postJson('/api/books', self::BOOK)->assertCreated()->json('data.id');
        $this->assertDatabaseHas('books', self::BOOK);
        $this->putJson("/api/books/$id", [...self::BOOK, 'year' => 2025])
            ->assertOk()->assertJsonPath('data.year', 2025);
        $this->deleteJson("/api/books/$id")->assertNoContent();
        $this->assertDatabaseEmpty('books');
    }

    public function test_wrong_data_are_refused(): void
    {
        $this->login('teacher');
        $this->postJson('/api/books', ['title' => '', 'year' => 'x'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'author', 'year']);
    }
}

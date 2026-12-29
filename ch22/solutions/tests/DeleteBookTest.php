<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Tests\TestCase;

class DeleteBookTest extends TestCase
{
    public function test_only_old_books_can_be_deleted_by_teachers(): void
    {
        $teacher = User::factory()->make(['role' => 'teacher']);
        $student = User::factory()->make(['role' => 'student']);
        $old = new Book(['year' => now()->year - 11]);
        $new = new Book(['year' => now()->year - 10]);

        $this->assertTrue($teacher->can('delete-book', $old));
        $this->assertFalse($teacher->can('delete-book', $new));
        $this->assertFalse($student->can('delete-book', $old));
    }
}

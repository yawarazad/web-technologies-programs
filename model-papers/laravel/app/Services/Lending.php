<?php

namespace App\Services;

use App\Models\Book;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class Lending
{
    public function borrow(User $user, int $bookId): void
    {
        DB::transaction(function () use ($user, $bookId) {
            $book = Book::lockForUpdate()->findOrFail($bookId);
            if ($book->loans()->where('user_id', $user->id)->exists()) {
                throw new DomainException('You already have this book.');
            }
            if ($book->loans()->count() >= $book->copies) {
                throw new DomainException('No copy is available.');
            }
            $book->loans()->create(['user_id' => $user->id]);
        });
    }
}

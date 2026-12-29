<?php

use App\Models\Book;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

// in the method boot of AppServiceProvider
Gate::define('delete-book', fn (User $user, Book $book) =>
    $user->role === 'teacher' && $book->year < now()->year - 10);

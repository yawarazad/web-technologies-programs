<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookApiController extends Controller
{
    public function index()
    {
        return Book::select('id', 'title', 'copies')->orderBy('id')->paginate(20);
    }

    public function show(Book $book)
    {
        return $book->only(['id', 'title', 'copies']);
    }

    public function store(Request $request)
    {
        $book = Book::create($request->validate([
            'title' => 'required|string|max:100',
            'copies' => 'required|integer|min:0|max:1000',
        ]));
        return response()->json($book->only(['id', 'title', 'copies']), 201);
    }
}

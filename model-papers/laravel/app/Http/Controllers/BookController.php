<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    private function data(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:100',
            'copies' => 'required|integer|min:0|max:1000',
        ]);
    }

    public function index()
    {
        return view('books.index', ['books' => Book::orderBy('title')->paginate(10)]);
    }

    public function create()
    {
        return view('books.form', ['book' => new Book()]);
    }

    public function store(Request $request)
    {
        Book::create($this->data($request));
        return redirect()->route('books.index')->with('status', 'The book was added.');
    }

    public function edit(Book $book)
    {
        return view('books.form', ['book' => $book]);
    }

    public function update(Request $request, Book $book)
    {
        $book->update($this->data($request));
        return redirect()->route('books.index')->with('status', 'The book was changed.');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('status', 'The book was deleted.');
    }
}

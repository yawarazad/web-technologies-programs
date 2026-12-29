<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class BookController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $word = $request->validate(['word' => 'nullable|string|max:50'])['word'] ?? '';
        return BookResource::collection(Book::query()
            ->whereLike('title', '%' . addcslashes($word, '\\%_') . '%')
            ->orderBy('title')->orderBy('id')->paginate(20)->withQueryString());
    }

    public function show(Book $book): BookResource
    {
        return new BookResource($book);
    }

    public function store(Request $request): JsonResponse
    {
        $book = Book::create($this->tested($request));
        return (new BookResource($book))->response()                 // status 201
            ->header('Location', route('books.show', $book));
    }

    public function update(Request $request, Book $book): BookResource
    {
        $book->update($this->tested($request));
        return new BookResource($book);
    }

    public function destroy(Book $book): Response
    {
        $book->delete();
        return response()->noContent();                              // status 204
    }

    private function tested(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:100',
            'author' => 'required|string|max:60',
            'year' => 'required|integer|between:1450,2100',
        ]);
    }
}

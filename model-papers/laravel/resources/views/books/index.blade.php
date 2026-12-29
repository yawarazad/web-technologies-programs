<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Books</title></head>
<body>
<p role="status">{{ session('status') }}</p>
<p><a href="{{ route('books.create') }}">New book</a></p>
@foreach ($books as $book)
  <form method="post" action="{{ route('books.destroy', $book) }}">
    @csrf
    @method('DELETE')
    {{ $book->title }} ({{ $book->copies }})
    <a href="{{ route('books.edit', $book) }}">Edit</a>
    <button>Delete</button>
  </form>
@endforeach
{{ $books->links() }}
</body>
</html>

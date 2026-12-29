<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Book</title></head>
<body>
<form method="post" action="{{ $book->exists ? route('books.update', $book) : route('books.store') }}">
  @csrf
  @if ($book->exists) @method('PUT') @endif
  <label>Title <input name="title" value="{{ old('title', $book->title) }}"></label>
  @error('title') {{ $message }} @enderror
  <label>Copies <input name="copies" value="{{ old('copies', $book->copies) }}"></label>
  @error('copies') {{ $message }} @enderror
  <button>Save</button>
</form>
</body>
</html>

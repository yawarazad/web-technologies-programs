<x-layout title="Library">
  @foreach ($books as $book)
    <h2>{{ $book->title }}: {{ $book->copies }} left</h2>
    @foreach ($book->students as $student)
      <form method="post" action="{{ route('library.return', [$book, $student]) }}">
        @csrf
        @method('DELETE')
        {{ $student->name }} <button>Return</button>
      </form>
    @endforeach
  @endforeach
  <h2>Issue a Book</h2>
  <form method="post" action="{{ route('library') }}">
    @csrf
    <select name="book" aria-label="Book">
      @foreach ($books as $book)
        <option value="{{ $book->id }}" @selected($book->id == old('book'))>{{
          $book->title }}</option>
      @endforeach
    </select>
    <label>Roll number: <input name="roll_no" value="{{ old('roll_no') }}"></label>
    <button>Issue</button>
  </form>
  @foreach ($errors->all() as $message)
    <p class="error">{{ $message }}</p>
  @endforeach
</x-layout>

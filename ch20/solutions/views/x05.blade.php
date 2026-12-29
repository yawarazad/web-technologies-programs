<x-layout title="Guest Room">
  <form method="post">
    @csrf
    <p><label>Arrival:
      <input type="date" name="arrival" value="{{ old('arrival') }}"></label></p>
    <p><label>Departure:
      <input type="date" name="departure" value="{{ old('departure') }}"></label></p>
    <p><label>Guests: <input name="guests" value="{{ old('guests', 1) }}"></label></p>
    @foreach ($errors->all() as $message)
      <p class="error">{{ $message }}</p>
    @endforeach
    <button>Book</button>
  </form>
</x-layout>

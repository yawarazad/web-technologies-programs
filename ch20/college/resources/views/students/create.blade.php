<x-layout title="Add a Student">
  <form method="post" action="{{ route('students.store') }}">
    @csrf
    <p><label>Roll number: <input name="roll_no" value="{{ old('roll_no') }}"></label>
      @error('roll_no') <span class="error">{{ $message }}</span> @enderror</p>
    <p><label>Name: <input name="name" value="{{ old('name') }}"></label>
      @error('name') <span class="error">{{ $message }}</span> @enderror</p>
    <p><label>Marks: <input name="marks" value="{{ old('marks') }}"></label>
      @error('marks') <span class="error">{{ $message }}</span> @enderror</p>
    <button>Add</button>
  </form>
</x-layout>

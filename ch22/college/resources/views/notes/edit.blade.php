<x-layout title="Change a Note">
  <form method="post" action="{{ route('notes.update', $note) }}">
    @csrf
    @method('PUT')
    <p><label>Note: <input name="text" value="{{ old('text', $note->text) }}"></label>
      @error('text') <span class="error">{{ $message }}</span> @enderror</p>
    <button>Save</button>
  </form>
</x-layout>

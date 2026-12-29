<x-layout title="My Notes">
  <form method="post" action="{{ route('notes.store') }}">
    @csrf
    <x-field name="text" label="New note" />
    <button>Add</button>
  </form>
  @foreach ($notes as $note)
    <form method="post" action="{{ route('notes.destroy', $note) }}">
      @csrf
      @method('DELETE')
      <p>{{ $note->text }} <a href="{{ route('notes.edit', $note) }}">Change</a>
        <button>Delete</button></p>
    </form>
  @endforeach
</x-layout>

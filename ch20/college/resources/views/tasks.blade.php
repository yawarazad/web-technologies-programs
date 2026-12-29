<x-layout title="Tasks">
  <ul>
    @forelse ($tasks as $key => $text)
      <li>{{ $text }}
        <form method="post" action="{{ route('tasks.destroy', $key) }}">
          @csrf
          @method('DELETE')
          <button>Delete</button>
        </form></li>
    @empty
      <li>No tasks</li>
    @endforelse
  </ul>
  <form method="post" action="{{ route('tasks.store') }}">
    @csrf
    <label>New task: <input name="text" value="{{ old('text') }}"></label>
    <button>Add</button>
    @error('text') <span class="error">{{ $message }}</span> @enderror
  </form>
</x-layout>

<x-layout title="My Registrations">
  <table>
    <thead><tr><th>Event</th><th>Time</th><th>Action</th></tr></thead>
    <tbody>
      @foreach ($events as $event)
        <tr>
          <td>{{ $event->title }}</td>
          <td>{{ $event->indiaTime() }}</td>
          <td><form method="post" action="{{ route('registrations.destroy', $event) }}">
            @csrf
            @method('DELETE')
            <button>Cancel</button>
          </form></td>
        </tr>
      @endforeach
    </tbody>
  </table>
</x-layout>

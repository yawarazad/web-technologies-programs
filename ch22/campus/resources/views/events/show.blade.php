<x-layout :title="$event->title">
  <p>{{ $event->indiaTime() }}, {{ $event->venue }}</p>
  <p><strong>{{ $event->problem() ?? $event->seatsText() }}</strong></p>
  @guest
    <p><a href="{{ route('login') }}">Log in</a> to register.</p>
  @endguest
  @can('register')
    <form method="post" action="{{ route('registrations.store', $event) }}">
      @csrf
      <p><button>Register</button></p>
    </form>
  @endcan
  @can('manage-events')
    <p><a href="{{ route('events.edit', $event) }}">Change this event</a></p>
    <h2>Registered Students</h2>
    <ul>
      @foreach ($event->students->sortBy('roll_no') as $student)
        <li>{{ $student->roll_no }} {{ $student->name }}</li>
      @endforeach
    </ul>
  @endcan
</x-layout>

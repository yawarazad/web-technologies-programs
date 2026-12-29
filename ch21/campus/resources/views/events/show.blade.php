<x-layout :title="$event->title">
  <p>{{ $event->indiaTime() }}, {{ $event->venue }}</p>
  <p><strong>{{ $event->problem() ?? $event->seatsText() }}</strong></p>
  @if ($event->problem() === null)
    <form method="post" action="{{ route('events.register', $event) }}">
      @csrf
      <x-field name="roll_no" label="Roll number" />
      <x-field name="email" label="Email" type="email" />
      <p><button>Register</button></p>
    </form>
  @endif
</x-layout>

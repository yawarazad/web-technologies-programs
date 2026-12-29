<x-layout :title="$event->title">
  <p>{{ $event->indiaTime() }}, {{ $event->venue }}</p>
  <p><strong>{{ $event->seatsText() }}</strong></p>
  @if ($event->isOpen())
    <form method="post" action="{{ route('events.register', $event->id) }}">
      @csrf
      <x-field name="name" label="Name" />
      <x-field name="roll_no" label="Roll number" />
      <x-field name="email" label="Email" type="email" />
      <x-field name="mobile" label="Mobile (optional)" type="tel" />
      <p><label><input type="checkbox" name="rules" value="yes">
          I have read the rules</label>
        @error('rules') <span class="error">{{ $message }}</span> @enderror</p>
      <p><button>Register</button></p>
    </form>
  @endif
</x-layout>

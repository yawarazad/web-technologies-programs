<x-layout :title="$event->exists ? 'Change an Event' : 'Add an Event'">
  <form method="post" action="{{ $event->exists
      ? route('events.update', $event) : route('events.store') }}">
    @csrf
    @if ($event->exists) @method('PUT') @endif
    <p><label for="title">Title:</label>
      <input id="title" name="title" value="{{ old('title', $event->title) }}"></p>
    <p><label for="venue">Venue:</label>
      <input id="venue" name="venue" value="{{ old('venue', $event->venue) }}"></p>
    <p><label for="starts_at">Date and time (IST):</label>
      <input type="datetime-local" id="starts_at" name="starts_at"
        value="{{ old('starts_at',
          $event->starts_at?->timezone('Asia/Kolkata')->format('Y-m-d\TH:i')) }}"></p>
    <p><label for="capacity">Seats (empty: no limit):</label>
      <input id="capacity" name="capacity" value="{{ old('capacity', $event->capacity) }}"></p>
    @foreach (['category' => ['technical', 'cultural', 'sports'],
               'status' => ['open', 'closed']] as $name => $choices)
      <p><label for="{{ $name }}">{{ ucfirst($name) }}:</label>
        <select id="{{ $name }}" name="{{ $name }}">
          @foreach ($choices as $c)
            <option @selected($c === old($name,
              $name === 'status' ? $event->status?->value : $event->category))>{{ $c }}</option>
          @endforeach
        </select></p>
    @endforeach
    @foreach ($errors->all() as $message)
      <p class="error">{{ $message }}</p>
    @endforeach
    <p><button>Save</button></p>
  </form>
</x-layout>

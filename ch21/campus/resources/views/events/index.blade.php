<x-layout title="Campus Events">
  <form method="get">
    <p><label for="word">Search for a title:</label>
      <input type="search" id="word" name="word" value="{{ $word }}"></p>
  </form>
  <section class="events">
    <h2>Events: {{ count($events) }}</h2>
    @foreach ($events as $event)
      <article>
        <h3><a href="{{ route('events.show', $event->id) }}">{{ $event->title }}</a></h3>
        <p>{{ $event->indiaTime() }}, {{ $event->venue }}.
          <strong>{{ $event->seatsText() }}</strong></p>
      </article>
    @endforeach
  </section>
</x-layout>

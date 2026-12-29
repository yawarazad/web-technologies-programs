<x-layout title="Example College">
  @guest <p>Please log in.</p> @endguest
  @auth <p>Welcome, {{ auth()->user()->name }}.</p> @endauth
</x-layout>

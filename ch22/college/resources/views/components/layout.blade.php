@props(['title'])
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $title }}</title>
  <link rel="stylesheet" href="/college.css">
</head>
<body>
  <nav>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('books') }}">Books</a>
    @guest
      <a href="{{ route('login') }}">Log in</a>
      <a href="{{ route('register') }}">Register</a>
    @endguest
    @auth
      <a href="{{ route(auth()->user()->role) }}">My page</a>
      <a href="{{ route('notes.index') }}">Notes</a>
      <form method="post" action="{{ route('logout') }}">
        @csrf
        <button>Log out {{ auth()->user()->name }}</button>
      </form>
    @endauth
  </nav>
  <h1>{{ $title }}</h1>
  @session('message')
    <p role="status">{{ $value }}</p>
  @endsession
  {{ $slot }}
</body>
</html>

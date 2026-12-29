@props(['title'])
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title }} - Example College</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
  <header>
    <h1>{{ $title }}</h1>
    <nav>
      <a href="{{ route('events.index') }}">Home</a>
      @guest <a href="{{ route('login') }}">Log in</a> @endguest
      @can('register')
        <a href="{{ route('registrations.index', auth()->user()) }}">My registrations</a>
      @endcan
      @can('manage-events') <a href="{{ route('events.create') }}">Add event</a> @endcan
      @auth
        <form method="post" action="{{ route('logout') }}">
          @csrf
          <button>Log out {{ auth()->user()->name }}</button>
        </form>
      @endauth
    </nav>
  </header>
  <main>
    @session('message')
      <p role="status"><strong>{{ $value }}</strong></p>
    @endsession
    {{ $slot }}
  </main>
  <footer>
    <p>Questions: <a href="mailto:events@example.edu">events@example.edu</a></p>
  </footer>
</body>
</html>

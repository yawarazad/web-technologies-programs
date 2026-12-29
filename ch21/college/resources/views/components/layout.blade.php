@props(['title'])
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title }}</title>
  <link rel="stylesheet" href="/college.css">
</head>
<body>
  <nav>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('students.index') }}">Students</a>
  </nav>
  <h1>{{ $title }}</h1>
  @session('message')
    <p role="status">{{ $value }}</p>
  @endsession
  {{ $slot }}
</body>
</html>

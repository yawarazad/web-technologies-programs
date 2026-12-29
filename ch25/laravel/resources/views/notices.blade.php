<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Notices</title></head>
<body>
<h1>Notices</h1>
<form method="post" action="/notices">
  @csrf
  <label>Title <input name="title" value="{{ old('title') }}"></label>
  <button>Add</button>
  @error('title') <p>{{ $message }}</p> @enderror
</form>
<ul>
  @forelse ($notices as $notice)
    <li>{{ $notice->title }}</li>
  @empty
    <li>No notices</li>
  @endforelse
</ul>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Simple interest</title></head>
<body>
<form action="/interest">
  @foreach (['principal' => 'Principal', 'rate' => 'Rate', 'years' => 'Years'] as $name => $label)
    <p><label>{{ $label }} <input name="{{ $name }}" value="{{ old($name, request($name)) }}"></label>
      @error($name) {{ $message }} @enderror</p>
  @endforeach
  <button>Calculate</button>
</form>
@isset($interest)
  <p>Interest: Rs. {{ number_format($interest, 2) }}</p>
@endisset
</body>
</html>

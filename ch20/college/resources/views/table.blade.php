<x-layout :title="'Table of ' . $number">
  <ul>
    @for ($i = 1; $i <= $rows; $i++)
      <li>{{ $number }} × {{ $i }} = {{ $number * $i }}</li>
    @endfor
  </ul>
  <p>
    @if ($number > 0)
      <a href="{{ route('table', $number - 1) }}">Table of {{ $number - 1 }}</a>
    @endif
    @if ($number < 99)
      <a href="{{ route('table', $number + 1) }}">Table of {{ $number + 1 }}</a>
    @endif
  </p>
</x-layout>

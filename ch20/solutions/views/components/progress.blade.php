@props(['value', 'max' => 100, 'label'])
@php
  $percent = $max > 0 ? round(min(max($value / $max, 0), 1) * 100) : 0;
@endphp
<p><label>{{ $label }}: <progress value="{{ $percent }}" max="100"></progress></label>
  {{ $percent }} %</p>

@props(['kind' => 'info', 'heading' => null])
@php
  $words = ['info' => 'Note', 'success' => 'Success', 'error' => 'Error'];
@endphp
<div {{ $attributes->merge(['class' => 'alert']) }}
     role="{{ $kind === 'error' ? 'alert' : 'status' }}">
  <p><strong>{{ $heading ?? $words[$kind] }}</strong></p>
  {{ $slot }}
</div>

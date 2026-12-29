@props(['name', 'label', 'type' => 'text'])
<p><label>{{ $label }}:
    <input type="{{ $type }}" name="{{ $name }}" {{ $attributes }}
      @if ($type !== 'password') value="{{ old($name) }}" @endif></label>
  @error($name) <span class="error">{{ $message }}</span> @enderror</p>

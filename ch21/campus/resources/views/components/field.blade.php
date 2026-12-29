@props(['name', 'label'])
<p><label for="{{ $name }}">{{ $label }}:</label>
  <input id="{{ $name }}" name="{{ $name }}" value="{{ old($name) }}"
    {{ $attributes }}
    @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
  @error($name) <span class="error" id="{{ $name }}-error">{{ $message }}</span> @enderror
</p>

<x-layout title="Calculator">
  <form method="get" action="{{ route('calculator') }}">
    <input name="a" size="6" aria-label="First number" value="{{ old('a') }}">
    <select name="operation" aria-label="Operation">
      @foreach ($operations as $name => $sign)
        <option value="{{ $name }}"
          @selected(old('operation') === $name)>{{ $sign }}</option>
      @endforeach
    </select>
    <input name="b" size="6" aria-label="Second number" value="{{ old('b') }}">
    <button>Calculate</button>
  </form>
  @foreach ($errors->all() as $message)
    <p class="error">{{ $message }}</p>
  @endforeach
  @if ($result !== null)
    <p>Result: {{ $result }}</p>
  @endif
</x-layout>

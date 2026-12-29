<x-layout title="Feedback">
  <form method="post">
    @csrf
    <p><label>Name: <input name="name" value="{{ old('name') }}"></label>
      @error('name') <span class="error">{{ $message }}</span> @enderror</p>
    <p>Mark:
      @for ($i = 1; $i <= 5; $i++)
        <label><input type="radio" name="mark" value="{{ $i }}"
          @checked(old('mark') == $i)> {{ $i }}</label>
      @endfor
      @error('mark') <span class="error">{{ $message }}</span> @enderror</p>
    <p><label>Comment:<br>
      <textarea name="comment" rows="3" cols="35">{{ old('comment') }}</textarea></label>
      <br>
      @error('comment') <span class="error">{{ $message }}</span> @enderror</p>
    <button>Send</button>
  </form>
</x-layout>

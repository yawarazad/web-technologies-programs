<x-layout :title="'Courses of ' . $student->name">
  <form method="post">
    @csrf
    @method('PUT')
    @foreach ($courses as $course)
      <p><label><input type="checkbox" name="courses[]" value="{{ $course->id }}"
          @checked(in_array($course->id, old('courses', $chosen)))>
        {{ $course->title }}</label></p>
    @endforeach
    @error('courses') <p class="error">{{ $message }}</p> @enderror
    <button>Save</button>
  </form>
</x-layout>

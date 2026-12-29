<x-layout :title="$student->exists ? 'Change a Student' : 'Add a Student'">
  <form method="post" action="{{ $student->exists
      ? route('students.update', $student) : route('students.store') }}">
    @csrf
    @if ($student->exists) @method('PUT') @endif
    @foreach (['roll_no' => 'Roll number', 'name' => 'Name', 'marks' => 'Marks'] as $f => $text)
      <p><label>{{ $text }}:
          <input name="{{ $f }}" value="{{ old($f, $student->$f) }}"></label>
        @error($f) <span class="error">{{ $message }}</span> @enderror</p>
    @endforeach
    <p><label>Department:
        <select name="department_id">
          @foreach ($departments as $d)
            <option value="{{ $d->id }}"
              @selected($d->id == old('department_id', $student->department_id))>{{
                $d->name }}</option>
          @endforeach
        </select></label>
      @error('department_id') <span class="error">{{ $message }}</span> @enderror</p>
    <button>Save</button>
  </form>
</x-layout>

<x-layout :title="$student->name">
  <p>{{ $student->roll_no }}, {{ $student->department->name }}</p>
  <p>Marks: {{ $student->marks ?? '-' }}, {{ $student->result() }}</p>
  <p><a href="{{ route('students.edit', $student) }}">Change</a>
    <a href="{{ route('students.courses', $student) }}">Courses</a></p>
  <form method="post" action="{{ route('students.destroy', $student) }}">
    @csrf
    @method('DELETE')
    <button>Delete</button>
  </form>
</x-layout>

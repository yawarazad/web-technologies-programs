<x-layout title="Students">
  <ol>
    @forelse ($students as $roll => $student)
      <li><a href="{{ route('students.show', $roll) }}">{{ $student['name'] }}</a></li>
    @empty
      <li>No students</li>
    @endforelse
  </ol>
  <p><a href="{{ route('students.create') }}">Add a student</a></p>
</x-layout>

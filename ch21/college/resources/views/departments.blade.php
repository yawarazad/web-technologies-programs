<x-layout title="Departments">
  @foreach ($departments as $department)
    <h2>{{ $department->name }} ({{ $department->students_count }})</h2>
    <ul>
      @foreach ($department->students as $student)
        <li>{{ $student->roll_no }} {{ $student->name }}</li>
      @endforeach
    </ul>
  @endforeach
</x-layout>

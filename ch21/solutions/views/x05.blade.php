<x-layout title="Departments">
  @foreach ($departments as $department)
    <form method="post" action="{{ route('department-list.destroy', $department) }}">
      @csrf
      @method('DELETE')
      {{ $department->name }}: {{ $department->students_count }} students
      @if ($department->students_count === 0) <button>Delete</button> @endif
    </form>
  @endforeach
</x-layout>

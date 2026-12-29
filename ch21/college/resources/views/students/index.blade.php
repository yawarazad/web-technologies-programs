<x-layout title="Students">
  <form method="get">
    <label>Name: <input name="word" value="{{ $search['word'] ?? '' }}"></label>
    <select name="department" aria-label="Department">
      <option value="">All departments</option>
      @foreach ($departments as $d)
        <option value="{{ $d->id }}"
          @selected($d->id == ($search['department'] ?? null))>{{ $d->name }}</option>
      @endforeach
    </select>
    <button>Search</button>
  </form>
  <table>
    <tr><th>Roll No.</th><th>Name</th><th>Department</th><th>Result</th></tr>
    @foreach ($students as $student)
      <tr>
        <td>{{ $student->roll_no }}</td>
        <td><a href="{{ route('students.show', $student) }}">{{ $student->name }}</a></td>
        <td>{{ $student->department->code }}</td>
        <td>{{ $student->result() }}</td>
      </tr>
    @endforeach
  </table>
  <x-pages :list="$students" />
  <p><a href="{{ route('students.create') }}">Add a student</a></p>
</x-layout>

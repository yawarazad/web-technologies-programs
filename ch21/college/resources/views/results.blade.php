<x-layout title="Department-wise Result">
  <table>
    <tr><th>Department</th><th>Students</th><th>Present</th>
        <th>Average</th><th>Highest</th></tr>
    @foreach ($rows as $row)
      <tr><td>{{ $row->code }}</td><td>{{ $row->students }}</td>
        <td>{{ $row->present }}</td><td>{{ $row->average ?? '-' }}</td>
        <td>{{ $row->highest ?? '-' }}</td></tr>
    @endforeach
  </table>
</x-layout>

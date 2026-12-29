<x-layout title="Marks Sheet">
  <p>Name: {{ $name }}</p>
  <table>
    <tr><th>No.</th><th>Subject</th><th>Marks</th><th>Result</th></tr>
    @foreach ($marks as $subject => $m)
      <tr @class(['fail' => $m < 40])>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $subject }}</td>
        <td>{{ $m }}</td>
        <td>{{ $m < 40 ? 'Fail' : 'Pass' }}</td>
      </tr>
    @endforeach
  </table>
  <p>Total: {{ $marks->sum() }} of {{ $marks->count() * 100 }},
    percentage: {{ number_format($percent, 1) }}, grade: {{ $grade }}</p>
</x-layout>

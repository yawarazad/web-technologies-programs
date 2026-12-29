<x-layout :title="$student['name']">
  <p>Roll number: {{ $roll }}</p>
  <p>Marks: {{ $student['marks'] }},
    @if ($student['marks'] >= 40) Pass @else Fail @endif
  </p>
</x-layout>

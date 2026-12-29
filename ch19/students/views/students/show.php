  <p>Roll number: <?= e($student->rollNo) ?></p>
  <p>Marks: <?= e($student->marks) ?>,
    <?= $student->hasPassed() ? 'Pass' : 'Fail' ?></p>

  <ul>
<?php foreach ($students as $student): ?>
    <li><a href="/students/<?= e(rawurlencode($student->rollNo)) ?>"><?=
      e($student->name) ?></a></li>
<?php endforeach; ?>
  </ul>

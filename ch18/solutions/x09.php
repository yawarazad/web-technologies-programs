<?php
// To be placed in the folder of the case study as categories.php.
declare(strict_types=1);
require __DIR__ . '/common.php';

needUser('organiser');
$rows = run('SELECT e.category, COUNT(DISTINCT e.id) AS events, COUNT(r.user_id) AS registrations
             FROM events AS e LEFT JOIN registrations AS r ON r.event_id = e.id
             GROUP BY e.category ORDER BY e.category');

$title = 'Categories';
require __DIR__ . '/header.php';
?>
    <table>
      <thead><tr><th>Category</th><th>Events</th><th>Registrations</th></tr></thead>
      <tbody>
<?php foreach ($rows as $row): ?>
        <tr><td><?= e($row['category']) ?></td><td><?= e($row['events']) ?></td>
          <td><?= e($row['registrations']) ?></td></tr>
<?php endforeach; ?>
      </tbody>
    </table>
<?php
require __DIR__ . '/footer.php';

<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
$title = 'Live Search';
require __DIR__ . '/header.php';
?>
<label>Name: <input id="word" autocomplete="off"></label>
<p id="status" role="status"></p>
<ul id="list"></ul>
<script>
  const word = document.querySelector('#word');
  const list = document.querySelector('#list');
  const status = document.querySelector('#status');
  let latest = 0;

  word.addEventListener('input', async () => {
    const number = ++latest;
    try {
      const query = new URLSearchParams({ word: word.value });
      const response = await fetch('students-json.php?' + query);
      if (!response.ok) throw new Error('Status ' + response.status);
      const students = await response.json();
      if (number !== latest) return;          // a newer search has started
      list.replaceChildren(...students.map((s) => {
        const item = document.createElement('li');
        item.textContent = s.name + ', ' + (s.marks ?? 'absent');
        return item;
      }));
      status.textContent = 'Found: ' + students.length;
    } catch (error) {
      if (number === latest) status.textContent = 'The search failed.';
    }
  });
</script>
<?php
require __DIR__ . '/footer.php';

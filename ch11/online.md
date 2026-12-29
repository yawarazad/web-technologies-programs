# The Document Object Model and Events: Online Programs

These programs continue Section 11.13.

### Program 11.6 To-do List

**Problem.** Write a page where the user can add tasks, mark them as done and delete them, with a count of the tasks left.

**Method.** Handle the `submit` event of the form to add a task. Use event delegation on the list for the check boxes and Delete buttons.

```html
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>To-do list</title>
  <style>
    .done label { text-decoration: line-through; }
  </style>
</head>
<body>
  <h1>To-do List</h1>
  <form id="form">
    <label for="task">New task:</label>
    <input id="task">
    <button>Add</button>
  </form>
  <ul id="tasks"></ul>
  <p>Tasks left: <output id="left">0</output></p>

  <script>
    const box = document.querySelector('#task');
    const tasks = document.querySelector('#tasks');

    function countLeft() {
      document.querySelector('#left').textContent =
        tasks.querySelectorAll('li:not(.done)').length;
    }

    document.querySelector('#form').addEventListener('submit', (event) => {
      event.preventDefault();
      const text = box.value.trim();
      if (text === '') return;

      const item = document.createElement('li');
      const label = document.createElement('label');
      const check = document.createElement('input');
      const remove = document.createElement('button');
      check.type = 'checkbox';
      remove.type = 'button';
      remove.textContent = 'Delete';
      label.append(check, ' ' + text + ' ');
      item.append(label, remove);
      tasks.append(item);

      box.value = '';
      box.focus();
      countLeft();
    });

    tasks.addEventListener('change', (event) => {
      event.target.closest('li').classList.toggle('done', event.target.checked);
      countLeft();
    });
    tasks.addEventListener('click', (event) => {
      if (event.target.tagName === 'BUTTON') {
        event.target.closest('li').remove();
        countLeft();
      }
    });
  </script>
</body>
</html>
```

**Browser View** (two tasks added, the first marked as done)

![Read Chapter 11 is ticked and struck through; the task typed with b tags is shown as typed; tasks left 1](figures/s06.png)

**Explanation.** Blank tasks are ignored. The second task was typed with tags, and it appears exactly as typed because `append` inserts a string as text. `toggle` with a second argument adds the class when the argument is `true` and removes it when it is `false`. The count is always calculated from the list, so the two always agree.

### Program 11.7 Adding and Deleting Table Rows

**Problem.** Enter names and marks into a table, delete rows, and display the average.

**Method.** Insert a row with `insertRow` and `insertCell` when the form is submitted. Recalculate the average after each change, and treat an empty table separately.

```html
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Marks table</title>
  <style>
    table { border-collapse: collapse; margin-top: 12px; }
    th, td { border: 1px solid black; padding: 4px 10px; }
  </style>
</head>
<body>
  <h1>Marks</h1>
  <form id="form">
    <label>Name: <input id="name" required></label>
    <label>Marks:
      <input id="marks" type="number" min="0" max="100" required></label>
    <button>Add row</button>
  </form>
  <table>
    <thead><tr><th>Name</th><th>Marks</th><th>Action</th></tr></thead>
    <tbody id="rows"></tbody>
  </table>
  <p id="average">No marks entered</p>

  <script>
    const form = document.querySelector('#form');
    const rows = document.querySelector('#rows');

    function showAverage() {
      let sum = 0;
      for (const row of rows.rows) {
        sum += Number(row.cells[1].textContent);
      }
      document.querySelector('#average').textContent = rows.rows.length === 0
        ? 'No marks entered'
        : 'Average: ' + (sum / rows.rows.length).toFixed(2);
    }

    form.addEventListener('submit', (event) => {
      event.preventDefault();
      const row = rows.insertRow();
      row.insertCell().textContent = document.querySelector('#name').value;
      row.insertCell().textContent = document.querySelector('#marks').value;
      const button = document.createElement('button');
      button.type = 'button';
      button.textContent = 'Delete';
      row.insertCell().append(button);
      form.reset();
      showAverage();
    });

    rows.addEventListener('click', (event) => {
      if (event.target.tagName === 'BUTTON') {
        event.target.closest('tr').remove();
        showAverage();
      }
    });
  </script>
</body>
</html>
```

**Browser View** (after two rows)

![A table with Asha 72 and Imran 65, and the average 68.50](figures/s07.png)

**Explanation.** The attributes `required`, `min` and `max` make the browser check the form, and the `submit` event does not occur until the values are valid. `Number` converts the text of a cell before it is added; without it, `+=` would join strings. With no rows, the average would be 0/0, which is `NaN`, so a message is shown instead.

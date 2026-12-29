# Form Validation and Browser Objects: Online Programs

These programs continue Section 12.12.

### Program 12.5 Form in Two Steps

**Problem.** Write an application form in two steps. The second step is displayed only if the first is valid. The step must be kept when the page is loaded again.

```html
<h1>Application</h1>
<p id="title" role="status"></p>
<form action="show.html">
  <fieldset>
    <legend>Person</legend>
    <p><label>Name: <input name="name" required></label></p>
    <p><label>Email: <input type="email" name="email" required></label></p>
  </fieldset>
  <fieldset>
    <legend>Course</legend>
    <p><label>Reason: <input name="reason" required></label></p>
  </fieldset>
  <button type="button" id="back">Back</button>
  <button id="next">Next</button>
</form>

<script>
  const form = document.querySelector('form');
  const steps = [...form.querySelectorAll('fieldset')];
  let step = 0;

  function show(n) {
    step = n;
    steps.forEach((s, i) => { s.hidden = i !== n; s.disabled = i !== n; });
    document.querySelector('#title').textContent = `Step ${n + 1} of ${steps.length}`;
    document.querySelector('#back').hidden = n === 0;
    document.querySelector('#next').textContent = n === steps.length - 1 ? 'Send' : 'Next';
    sessionStorage.setItem('step', n);
  }

  function restore() {
    const data = JSON.parse(sessionStorage.getItem('form') ?? '{}');
    for (const [name, value] of Object.entries(data)) form.elements[name].value = value;
  }

  form.addEventListener('input', () => {
    const data = JSON.parse(sessionStorage.getItem('form') ?? '{}');
    Object.assign(data, Object.fromEntries(new FormData(form)));
    sessionStorage.setItem('form', JSON.stringify(data));
  });
  document.querySelector('#back').addEventListener('click', () => show(step - 1));
  form.addEventListener('submit', (event) => {
    if (step < steps.length - 1) {
      event.preventDefault();
      if (form.reportValidity()) show(step + 1);
      return;
    }
    for (const s of steps) s.disabled = false;
    sessionStorage.removeItem('form');
    sessionStorage.removeItem('step');
  });

  restore();
  show(Number(sessionStorage.getItem('step') ?? 0));
</script>
```

**Browser View** (second step)

![The heading Application, the text Step 2 of 2, a box for the reason and the buttons Back and Send](figures/s05.png)

**Explanation.** Each step is a `fieldset`. The one that is not displayed has the property `disabled`, so its controls are not checked by the browser. Before the form is sent, all steps are enabled again, because disabled controls are not sent. `reportValidity` checks the first step and displays the message of the browser.

### Program 12.6 Finding Email Addresses in a Text

**Problem.** Find all email addresses in a text, without repetition, in alphabetical order.

```js
const text = `Write to Asha@example.edu or library@example.edu.
The office (office.head@cs.example.edu) also answers asha@example.edu, not @example.`;

const found = text.toLowerCase().match(/[\w.+-]+@[\w-]+(\.[\w-]+)*\.[a-z]{2,}/g) ?? [];
for (const address of [...new Set(found)].sort()) console.log(address);
```

**Output**

```text
asha@example.edu
library@example.edu
office.head@cs.example.edu
```

**Explanation.** The pattern has no `^` and `$`, because the addresses are parts of a longer text. The last part `[a-z]{2,}` must contain letters only, so the full stop at the end of a sentence is not included. The addresses are converted to small letters, so that the two forms of the first address are recognised as equal.

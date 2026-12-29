const form = document.querySelector('main form');
const STORE = 'registration';
form.noValidate = true;

function messageFor(control) {
  const v = control.validity;
  if (v.valid) return '';
  if (v.valueMissing) return 'Fill in this item.';
  if (v.typeMismatch) return 'Enter an address such as name@example.edu.';
  if (v.patternMismatch) return control.title;
  return control.validationMessage;
}

function check(control) {
  const id = control.id + '-error';
  let box = document.getElementById(id);
  if (!box) {
    box = document.createElement('span');
    box.id = id;
    box.className = 'error';
    control.setAttribute('aria-describedby', id);
    control.parentElement.append(box);
  }
  box.textContent = messageFor(control);
  control.setAttribute('aria-invalid', !control.validity.valid);
  return control.validity.valid;
}

const controls = [...form.elements].filter((c) => c.name && c.type !== 'hidden');

form.addEventListener('change', (event) => check(event.target));

form.addEventListener('submit', (event) => {
  const wrong = controls.filter((c) => !check(c));
  if (wrong.length > 0) {
    event.preventDefault();
    wrong[0].focus();
  } else {
    sessionStorage.removeItem(STORE);
  }
});

// Keep the entries of an unfinished form
form.addEventListener('input', () => {
  const data = Object.fromEntries(new FormData(form));
  delete data.rules;
  delete data.token;
  sessionStorage.setItem(STORE, JSON.stringify(data));
});

const saved = JSON.parse(sessionStorage.getItem(STORE) ?? '{}');
for (const [name, value] of Object.entries(saved)) {
  form.elements[name].value = value;
}

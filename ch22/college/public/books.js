'use strict';

const list = document.querySelector('#list');
const message = document.querySelector('#message');
const word = document.querySelector('#word');
const add = document.querySelector('#add');                // null without permission
let latest = 0;

async function api(path, method = 'GET', data = null) {
  const headers = { Accept: 'application/json' };
  if (method !== 'GET') {
    headers['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;
  }
  if (data) headers['Content-Type'] = 'application/json';
  const response = await fetch(`/api/${path}`,
    { method, headers, body: data && JSON.stringify(data) });
  const reply = response.status === 204 ? null : await response.json();
  if (!response.ok) throw new Error(reply.message);
  return reply;
}

async function show() {
  const number = ++latest;
  const { data } = await api(`books?word=${encodeURIComponent(word.value)}`);
  if (number !== latest) return;                           // a newer search was started
  list.replaceChildren(...data.map((book) => {
    const li = document.createElement('li');
    li.textContent = `${book.title}, ${book.author}, ${book.year} `;
    if (add) {
      const button = document.createElement('button');
      button.textContent = 'Delete';
      button.ariaLabel = `Delete ${book.title}`;
      button.addEventListener('click', () => run(async () => {
        await api(`books/${book.id}`, 'DELETE');
        await show();
      }));
      li.append(button);
    }
    return li;
  }));
}

async function run(action) {
  message.textContent = '';
  try {
    await action();
  } catch (error) {
    message.textContent = error.message;
  }
}

word.addEventListener('input', () => run(show));
add?.addEventListener('submit', (event) => {
  event.preventDefault();
  run(async () => {
    await api('books', 'POST', Object.fromEntries(new FormData(add)));
    add.reset();
    await show();
  });
});
run(show);

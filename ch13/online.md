# Asynchronous JavaScript, JSON and Ajax: Online Programs

These programs continue Section 13.12.

### Program 13.5 Displaying an XML Document as a Table

**Problem.** Load `books.xml` of Example 13.8 and display the books in a table.

```css
table { border-collapse: collapse; }
th, td { border: 1px solid black; padding: 4px 8px; text-align: left; }
```

```html
<h1>Books</h1>
<p id="message" role="status"></p>
<table>
  <thead><tr><th>Title</th><th>Authors</th><th>Price (Rs.)</th></tr></thead>
  <tbody></tbody>
</table>

<script>
  async function showBooks() {
    const response = await fetch('books.xml');
    if (!response.ok) throw new Error(`Status ${response.status}`);
    const text = await response.text();
    const xml = new DOMParser().parseFromString(text, 'application/xml');
    if (xml.querySelector('parsererror')) throw new Error('Not well-formed');

    for (const book of xml.querySelectorAll('book')) {
      const authors = [...book.querySelectorAll('author')].map((a) => a.textContent);
      const row = document.querySelector('tbody').insertRow();
      row.insertCell().textContent = book.querySelector('title').textContent;
      row.insertCell().textContent = authors.join(', ');
      row.insertCell().textContent = book.querySelector('price')?.textContent ?? 'not given';
    }
  }

  showBooks().catch((error) => {
    console.error(error);
    document.querySelector('#message').textContent = 'The books could not be loaded.';
  });
</script>
```

**Browser View**

![A table with the titles, authors and prices of two books; the second has no price](figures/s05.png)

**Explanation.** If the document is not well-formed, `parseFromString` does not throw an exception. It returns a document with an element `parsererror`, which must be looked for. The price is optional in the DTD, so `?.` is used.

### Program 13.6 Repeating a Failed Request

**Problem.** Write a function that repeats a task up to a stated number of times, with a longer pause after each failure.

```js
const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

async function repeat(task, times, pause) {
  for (let i = 1; ; i++) {
    try {
      return await task();
    } catch (error) {
      console.log(`Attempt ${i}: ${error.message}`);
      if (i === times) throw error;
      await wait(pause * 2 ** (i - 1));
    }
  }
}

let calls = 0;
async function request() {
  calls++;
  if (calls < 3) throw new Error('no reply');
  return 'data received';
}

repeat(request, 4, 50).then((result) => console.log(result));
```

**Output**

```text
Attempt 1: no reply
Attempt 2: no reply
data received
```

**Explanation.** The pause is doubled after each failure, so that a server with too many requests is not loaded further. Only requests that can be repeated without harm, such as GET, should be repeated automatically.

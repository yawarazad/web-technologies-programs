const text = `Write to Asha@example.edu or library@example.edu.
The office (office.head@cs.example.edu) also answers asha@example.edu, not @example.`;

const found = text.toLowerCase().match(/[\w.+-]+@[\w-]+(\.[\w-]+)*\.[a-z]{2,}/g) ?? [];
for (const address of [...new Set(found)].sort()) console.log(address);

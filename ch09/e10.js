let line = '';
for (let i = 1; i <= 5; i++) {
  line = line + i + ' ';
}
console.log('for:', line);

let n = 16;
while (n > 1) {
  n = n / 2;
}
console.log('while:', n);

let count = 0;
do {
  count++;
} while (count < 0);
console.log('do while:', count);

for (const letter of 'Web') {
  console.log('for of:', letter);
}

const marks = { HTML: 78, CSS: 85 };
for (const subject in marks) {
  console.log('for in:', subject, marks[subject]);
}

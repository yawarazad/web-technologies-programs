const n = 10;

let factorial = 1;
for (let i = 2; i <= n; i++) {
  factorial *= i;
}
console.log(`${n}! = ${factorial}`);

let first = 0;
let second = 1;
let series = '';
for (let i = 1; i <= n; i++) {
  series += first + ' ';
  const next = first + second;
  first = second;
  second = next;
}
console.log(series);

const marks = [70, 80, 90];
let total = 0;

for (let i = 1; i < marks.length; i++) {
  total = total + marks[i];
}
console.log('Average:', total / marks.length);

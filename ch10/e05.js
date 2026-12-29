const marks = [78, 35, 91, 52];

const withBonus = marks.map((m) => m + 5);
const passed = marks.filter((m) => m >= 40);
const total = marks.reduce((sum, m) => sum + m, 0);

console.log(withBonus.join(', '));
console.log(passed.join(', '));
console.log(total, total / marks.length);
console.log(marks.find((m) => m < 40), marks.some((m) => m > 90), marks.every((m) => m >= 40));
console.log(marks.join(', '));

const numbers = [100, 9, 25, 1];
numbers.sort();
console.log(numbers.join(' '));
numbers.sort((a, b) => a - b);
console.log(numbers.join(' '));
numbers.sort((a, b) => b - a);
console.log(numbers.join(' '));

const names = ['ravi', 'Imran', 'asha'];
console.log(names.toSorted().join(' '));
console.log(names.toSorted((a, b) => a.localeCompare(b)).join(' '));

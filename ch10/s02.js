function uniqueByLoop(values) {
  const result = [];
  for (const value of values) {
    if (!result.includes(value)) result.push(value);
  }
  return result;
}
const uniqueBySet = (values) => [...new Set(values)];

const rolls = [12, 7, 12, 30, 7, 5];
console.log(uniqueByLoop(rolls).join(' '));
console.log(uniqueBySet(rolls).join(' '));

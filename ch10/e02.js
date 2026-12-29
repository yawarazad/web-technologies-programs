function interest(principal, years = 1, rate = 7) {
  return principal * years * rate / 100;
}
console.log(interest(10000));
console.log(interest(10000, 2));
console.log(interest(10000, undefined, 8));

function sum(...numbers) {
  let total = 0;
  for (const n of numbers) total += n;
  return total;
}
console.log(sum(), sum(5), sum(5, 10, 15));

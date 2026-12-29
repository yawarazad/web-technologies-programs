function add(a, b) {                   // declaration
  return a + b;
}
const subtract = function (a, b) {     // function expression
  return a - b;
};
const multiply = (a, b) => a * b;      // arrow function

console.log(add(8, 3), subtract(8, 3), multiply(8, 3));

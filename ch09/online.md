# JavaScript Basics: Online Programs

These programs continue Section 9.12.

### Program 9.6 Palindrome Numbers

**Problem.** State whether a number is a palindrome, that is, whether it is the same when its digits are read from right to left.

**Method.** The last digit is `n % 10`. The other digits are the integer part of `n / 10`. The reversed number is built digit by digit.

```js
for (const number of [12321, 12345, 7, 1200]) {
  let n = number;
  let reversed = 0;

  while (n > 0) {
    reversed = reversed * 10 + n % 10;
    n = Math.trunc(n / 10);
  }
  console.log(number, reversed === number ? 'is a palindrome' : 'is not a palindrome');
}
```

**Output**

```text
12321 is a palindrome
12345 is not a palindrome
7 is a palindrome
1200 is not a palindrome
```

**Explanation.** The value of `number` is needed for the comparison at the end, so the loop works on the copy `n`. The method is meant for integers that are not negative.

### Program 9.7 Armstrong Numbers

**Problem.** Display all numbers of three digits that are equal to the sum of the cubes of their digits.

```js
for (let n = 100; n <= 999; n++) {
  const a = Math.trunc(n / 100);
  const b = Math.trunc(n / 10) % 10;
  const c = n % 10;

  if (a ** 3 + b ** 3 + c ** 3 === n) {
    console.log(n);
  }
}
```

**Output**

```text
153
370
371
407
```

**Explanation.** For 153: 1 + 125 + 27 = 153. The operator `**` has a higher precedence than `+`, so no parentheses are needed.

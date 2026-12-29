for (const number of [12321, 12345, 7, 1200]) {
  let n = number;
  let reversed = 0;

  while (n > 0) {
    reversed = reversed * 10 + n % 10;
    n = Math.trunc(n / 10);
  }
  console.log(number, reversed === number ? 'is a palindrome' : 'is not a palindrome');
}

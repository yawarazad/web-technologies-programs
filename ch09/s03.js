let primes = '';

for (let n = 2; n <= 50; n++) {
  let isPrime = true;
  for (let d = 2; d * d <= n; d++) {
    if (n % d === 0) {
      isPrime = false;
      break;
    }
  }
  if (isPrime) primes += n + ' ';
}
console.log(primes);

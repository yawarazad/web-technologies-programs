for (let n = 100; n <= 999; n++) {
  const a = Math.trunc(n / 100);
  const b = Math.trunc(n / 10) % 10;
  const c = n % 10;

  if (a ** 3 + b ** 3 + c ** 3 === n) {
    console.log(n);
  }
}

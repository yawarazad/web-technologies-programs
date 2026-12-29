let a = 48;
let b = 18;
while (b !== 0) {
  const r = a % b;
  console.log(a, b, r);
  a = b;
  b = r;
}
console.log('GCD:', a);

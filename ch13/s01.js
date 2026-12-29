console.log('A');
setTimeout(() => console.log('B'), 0);

async function work() {
  console.log('C');
  await null;
  console.log('D');
}
work();
Promise.resolve().then(() => console.log('E'));
console.log('F');

console.log('1 begin');
setTimeout(() => console.log('2 timer'), 0);
Promise.resolve().then(() => console.log('3 promise'));
console.log('4 end');

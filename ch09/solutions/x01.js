const n = 7;                      // in the page: Number(prompt('Number:'))
if (!Number.isInteger(n)) console.log('Not an integer');
else console.log(n % 2 === 0 ? 'Even' : 'Odd');

# Functions, Arrays and Objects: Online Programs

These programs continue Section 10.13.

### Program 10.5 Digital Date

**Problem.** Write a function that returns a date and time in the form `10-02-2027 09:05:07`.

```js
function dateTimeText(date) {
  const two = (n) => String(n).padStart(2, '0');
  const day = [two(date.getDate()), two(date.getMonth() + 1), date.getFullYear()];
  const time = [two(date.getHours()), two(date.getMinutes()), two(date.getSeconds())];
  return `${day.join('-')} ${time.join(':')}`;
}
console.log(dateTimeText(new Date(2027, 1, 10, 9, 5, 7)));
```

**Output**

```text
10-02-2027 09:05:07
```

**Explanation.** The inner function `two` fills a number up to two digits. The month is increased by 1, because `getMonth` counts from 0. The functions use the local time of the computer. For a clock, the function is called every second with `setInterval` (Section 11.10).

### Program 10.6 Bank Account with a Closure

**Problem.** Represent an account without a class. The balance must not be accessible from outside.

```js
function openAccount(balance = 0) {
  return {
    deposit(amount) {
      if (!(amount > 0)) throw new RangeError('The amount must be greater than 0');
      balance += amount;
    },
    withdraw(amount) {
      if (!(amount > 0)) throw new RangeError('The amount must be greater than 0');
      if (amount > balance) throw new Error('The balance is not sufficient');
      balance -= amount;
    },
    show: () => `Rs. ${balance}`,
  };
}

const account = openAccount(500);
account.deposit(250);
account.withdraw(100);
console.log(account.show(), account.balance);
try {
  account.withdraw(1000);
} catch (error) {
  console.log(error.message, '-', account.show());
}
```

**Output**

```text
Rs. 650 undefined
The balance is not sufficient - Rs. 650
```

**Explanation.** The three methods share the variable `balance`, which belongs to the closure. `account.balance` is `undefined`, since the object has no such property. The same is obtained with a private field in a class (Program 10.3).

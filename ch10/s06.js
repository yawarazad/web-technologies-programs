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

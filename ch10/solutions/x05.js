class Account {
  #balance = 0;
  get balance() { return this.#balance; }
  deposit(amount) {
    if (!(amount > 0)) throw new RangeError('Wrong amount');
    this.#balance += amount;
  }
  withdraw(amount) {
    if (!(amount > 0)) throw new RangeError('Wrong amount');
    if (amount > this.#balance) throw new Error('Overdraft');
    this.#balance -= amount;
  }
}
const a = new Account();
a.deposit(500);
a.withdraw(500);
console.log(a.balance);
try { a.withdraw(1); } catch (e) { console.log(e.message); }

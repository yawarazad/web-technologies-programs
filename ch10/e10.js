class Person {
  constructor(name) {
    this.name = name;
  }
  describe() {
    return this.name;
  }
}

class Student extends Person {
  #fees = 0;
  constructor(name, roll) {
    super(name);
    this.roll = roll;
  }
  pay(amount) {
    this.#fees += amount;
  }
  get fees() {
    return this.#fees;
  }
  describe() {
    return `${super.describe()} (${this.roll})`;
  }
  static compare(a, b) {
    return a.name.localeCompare(b.name);
  }
}

const list = [new Student('Neha', 'IT-101'), new Student('Asha', 'CS-101')];
list[0].pay(5000);
list.sort(Student.compare);
for (const s of list) console.log(s.describe(), s.fees);
console.log(list[0] instanceof Student, list[0] instanceof Person);

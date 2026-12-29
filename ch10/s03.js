class Student {
  #marks = [];
  constructor(roll, name) {
    this.roll = roll;
    this.name = name;
  }
  addMarks(...values) {
    for (const m of values) {
      if (!(m >= 0 && m <= 100)) throw new RangeError(`Wrong marks: ${m}`);
    }
    this.#marks.push(...values);
  }
  get average() {
    if (this.#marks.length === 0) return 0;
    return this.#marks.reduce((sum, m) => sum + m, 0) / this.#marks.length;
  }
  get grade() {
    if (this.average >= 80) return 'A';
    if (this.average >= 60) return 'B';
    return this.average >= 40 ? 'C' : 'F';
  }
}

const asha = new Student('CS-101', 'Asha Verma');
const imran = new Student('CS-102', 'Imran Khan');
const neha = new Student('IT-101', 'Neha Gupta');
asha.addMarks(72, 81, 66);
imran.addMarks(88, 91, 79);

try {
  neha.addMarks(50, 120);
} catch (error) {
  console.log(error.message);
}

const merit = [asha, imran, neha].sort((a, b) => b.average - a.average);
for (const s of merit) console.log(s.roll, s.name, s.average, s.grade);

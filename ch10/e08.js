const student = {
  name: 'Asha',
  marks: { HTML: 78, CSS: 86 },
  average() {
    const values = Object.values(this.marks);
    return values.reduce((sum, m) => sum + m, 0) / values.length;
  },
};

student.roll = 'CS-101';             // a new property
student.marks.CSS = 90;
console.log(student.name, student['roll'], student.average());

delete student.roll;
console.log(Object.keys(student).join(', '), 'roll' in student);
console.log(student.address?.city);
for (const [subject, m] of Object.entries(student.marks)) {
  console.log(subject, m);
}

interface Student {
  name: string;
  marks: number[];
}

function average(student: Student): number {
  return student.marks.reduce((sum, m) => sum + m, 0) / student.marks.length;
}

console.log(average({ name: 'Asha', marks: [70, 80] }));
console.log(average({ name: 'Imran', marks: '75' }));

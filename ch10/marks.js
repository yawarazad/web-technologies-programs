export const PASS = 40;

export function average(marks) {
  return marks.reduce((sum, m) => sum + m, 0) / marks.length;
}

export default function grade(mark) {
  if (mark >= 80) return 'A';
  if (mark >= 60) return 'B';
  return mark >= PASS ? 'C' : 'F';
}

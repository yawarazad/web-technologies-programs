const student = {
  name: 'Asha',
  marks: [78, 91],
  guide: undefined,
  joined: new Date('2026-08-01T00:00:00Z'),
};

const text = JSON.stringify(student);
console.log(text);

const copy = JSON.parse(text);
console.log(copy.marks[1], 'guide' in copy, typeof copy.joined);
console.log(new Date(copy.joined).getUTCFullYear());

try {
  JSON.parse("{ 'name': 'Asha' }");
} catch (error) {
  console.log(error.name);
}

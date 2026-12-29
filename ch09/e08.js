const marks = 57;
let division;

if (marks >= 60) {
  division = 'First division';
} else if (marks >= 50) {
  division = 'Second division';
} else if (marks >= 40) {
  division = 'Third division';
} else {
  division = 'Fail';
}
console.log(`${marks}: ${division}`);

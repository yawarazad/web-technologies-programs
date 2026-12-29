const typed = '';
const capacity = 0;

console.log(typed || 'Guest');
console.log(capacity || 'No limit');
console.log(capacity ?? 'No limit');
console.log(null ?? 'No limit');

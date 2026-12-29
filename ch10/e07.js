const typed = '  asha   VERMA ';

const words = typed.trim().toLowerCase().split(/\s+/);
const name = words.map((w) => w[0].toUpperCase() + w.slice(1)).join(' ');
const initials = words.map((w) => w[0].toUpperCase()).join('');

console.log(`[${name}] has ${name.length} characters`);
console.log(`Initials: ${initials}`);
console.log(name.replace('Verma', 'Sharma'), name.includes('Asha'));

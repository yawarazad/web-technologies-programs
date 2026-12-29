const [first, second, ...rest] = ['Asha', 'Imran', 'Neha', 'Ravi'];
console.log(first, second, rest.length);

const event = { title: 'Annual Day', venue: 'Main Ground' };
const { title, room = 'not given' } = event;
console.log(title, room);

const show = ({ title, venue }) => `${title} at ${venue}`;
console.log(show(event));

const a = [1, 2];
const b = [...a, 3];
const changed = { ...event, venue: 'Hall' };
console.log(a.length, b.length, event.venue, changed.venue);

let x = 1;
let y = 2;
[x, y] = [y, x];
console.log(x, y);

const start = new Date('2027-02-10T10:00:00+05:30');
const end = new Date('2027-03-05T17:00:00+05:30');

const days = (end - start) / (1000 * 60 * 60 * 24);
console.log(Math.floor(days), 'days');

const options = { timeZone: 'Asia/Kolkata', dateStyle: 'long' };
console.log(start.toLocaleDateString('en-IN', options));
console.log(start.toLocaleDateString('hi-IN', options));

const last = new Date(2027, 2, 0);   // day 0 of March
console.log(last.getDate(), last.getMonth());

const COLLEGE = 'Example College';
let seats = 40;
let hall;

console.log(COLLEGE, seats, hall);

seats = seats - 1;
hall = 'Lab 2';
console.log(seats, hall);

{
  let inner = 'known only in this block';
  console.log(inner);
}
console.log(typeof inner);

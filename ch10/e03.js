console.log(greet('Asha'));          // called before the declaration

const place = 'global';

function greet(name) {
  const place = 'function';          // hides the global name
  if (name) {
    const place = 'block';
    console.log(place);
  }
  console.log(place);
  return 'Welcome, ' + name;
}
console.log(place);

try {
  console.log(later);                // temporal dead zone
  let later = 1;
} catch (error) {
  console.log(error.name);
}

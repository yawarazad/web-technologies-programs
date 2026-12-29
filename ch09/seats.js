const titles = ['Web Design Workshop', 'Annual Day', 'Chess Tournament', 'Guest Lecture'];
const capacities = [3, null, 2, 0];
const registrations = [2, 1, 2, 0];

for (let i = 0; i < titles.length; i++) {
  const capacity = capacities[i];
  let text;

  if (capacity === null) {
    text = 'No limit on seats';
  } else if (capacity === 0) {
    text = 'No seats offered';
  } else {
    const left = capacity - registrations[i];
    text = left > 0 ? `${left} ${left === 1 ? 'seat' : 'seats'} left` : 'Full';
  }
  console.log(`${titles[i]}: ${text}`);
}

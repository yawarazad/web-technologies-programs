function seatsText(event) {
  if (event.status === 'closed') return 'Registration closed';
  if (event.capacity === null) return 'No limit on seats';
  if (event.capacity === 0) return 'No seats offered';
  const left = event.capacity - event.registered;
  return left > 0 ? `Seats left: ${left}` : 'Full';
}

function dateText(event) {
  return new Date(event.startsAt).toLocaleString('en-IN',
    { timeZone: 'Asia/Kolkata', dateStyle: 'long', timeStyle: 'short' });
}

const events = [
  { id: 1, title: 'Web Design Workshop', category: 'technical',
    startsAt: '2027-02-10T04:30:00Z', capacity: 3 },
  { id: 2, title: 'Annual Day', category: 'cultural',
    startsAt: '2027-03-05T11:30:00Z', capacity: null },
  { id: 3, title: 'Chess Tournament', category: 'sports',
    startsAt: '2027-02-15T05:00:00Z', capacity: 2 },
  { id: 4, title: 'Guest Lecture', category: 'technical',
    startsAt: '2027-02-20T06:00:00Z', capacity: 0 },
  { id: 6, title: 'Republic Day Run', category: 'sports',
    startsAt: '2027-01-26T01:30:00Z', capacity: 100 },
];

function eventsOf(list, category) {
  return list
    .filter((event) => event.category === category)
    .sort((a, b) => new Date(a.startsAt) - new Date(b.startsAt));
}

function dateText(event) {
  return new Date(event.startsAt).toLocaleDateString('en-IN',
    { timeZone: 'Asia/Kolkata', day: 'numeric', month: 'long' });
}

for (const category of ['technical', 'sports', 'music']) {
  const found = eventsOf(events, category);
  console.log(`${category}: ${found.length} event(s)`);
  for (const event of found) console.log(`  ${dateText(event)}: ${event.title}`);
}

const votes = ['Asha', 'Ravi', 'Asha', 'Neha', 'Asha', 'Ravi'];

const count = new Map();
for (const name of votes) {
  count.set(name, (count.get(name) ?? 0) + 1);
}
for (const [name, n] of count) console.log(name, n);

const candidates = new Set(votes);
console.log(count.size, candidates.size, candidates.has('Imran'));

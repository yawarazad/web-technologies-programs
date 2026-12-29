function countWords(text) {
  const words = text.toLowerCase().match(/[a-z]+/g) ?? [];
  const counts = new Map();
  for (const word of words) {
    counts.set(word, (counts.get(word) ?? 0) + 1);
  }
  return { total: words.length, counts };
}

const result = countWords('The page is short. The style of the page is plain.');
console.log('Words:', result.total);
const sorted = [...result.counts].sort((a, b) => b[1] - a[1]);
for (const [word, n] of sorted) console.log(word, n);
console.log('Empty text:', countWords('').total);

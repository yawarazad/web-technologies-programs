function multiply(a, b) {
  if (a[0].length !== b.length) throw new Error('Wrong orders');
  return a.map((row) => b[0].map((_, j) => row.reduce((sum, x, k) => sum + x * b[k][j], 0)));
}
console.log(multiply([[1, 2], [3, 4]], [[5, 6], [7, 8]]).map((r) => r.join(' ')).join(' / '));
try { multiply([[1, 2]], [[1, 2]]); } catch (e) { console.log(e.message); }

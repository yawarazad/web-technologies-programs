function addMatrices(a, b) {
  if (a.length !== b.length || a[0].length !== b[0].length) {
    throw new Error('The orders are different');
  }
  return a.map((row, i) => row.map((value, j) => value + b[i][j]));
}

const sum = addMatrices([[1, 2, 3], [4, 5, 6]], [[10, 20, 30], [40, 50, 60]]);
for (const row of sum) console.log(row.join(' '));

try {
  addMatrices([[1, 2]], [[1], [2]]);
} catch (error) {
  console.log(error.message);
}

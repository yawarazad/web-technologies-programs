// Experiment 6, Problem 4: position of x in a sorted array, or -1
function search(a, x) {
  let low = 0, high = a.length - 1;
  while (low <= high) {
    const middle = Math.floor((low + high) / 2);
    if (a[middle] === x) return middle;
    if (a[middle] < x) low = middle + 1;
    else high = middle - 1;
  }
  return -1;
}

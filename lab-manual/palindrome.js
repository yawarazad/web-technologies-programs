// Experiment 6, Problem 2: only letters and digits are compared
function isPalindrome(text) {
  const t = text.toLowerCase().replace(/[^a-z0-9]/g, '');
  return t !== '' && t === [...t].reverse().join('');
}

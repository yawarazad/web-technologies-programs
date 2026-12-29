function isDate(text) {
  const parts = text.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
  if (!parts) return false;
  const [day, month, year] = parts.slice(1).map(Number);
  const d = new Date(year, month - 1, day);
  return d.getFullYear() === year && d.getMonth() === month - 1 && d.getDate() === day;
}
console.log(isDate('29/02/2028'), isDate('29/02/2027'), isDate('31/04/2027'), isDate('31/12/2027'));

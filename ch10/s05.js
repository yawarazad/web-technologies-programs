function dateTimeText(date) {
  const two = (n) => String(n).padStart(2, '0');
  const day = [two(date.getDate()), two(date.getMonth() + 1), date.getFullYear()];
  const time = [two(date.getHours()), two(date.getMinutes()), two(date.getSeconds())];
  return `${day.join('-')} ${time.join(':')}`;
}
console.log(dateTimeText(new Date(2027, 1, 10, 9, 5, 7)));

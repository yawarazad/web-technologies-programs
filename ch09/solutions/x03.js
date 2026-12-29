for (const year of [2024, 2026, 1900, 2000]) {
  const leap = (year % 4 === 0 && year % 100 !== 0) || year % 400 === 0;
  console.log(year, leap ? 'leap year' : 'not a leap year');
}

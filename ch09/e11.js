for (let i = 1; i <= 10; i++) {
  if (i % 2 === 0) continue;   // leave out even numbers
  if (i > 7) break;            // stop after 7
  console.log(i);
}

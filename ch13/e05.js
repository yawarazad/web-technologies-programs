const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));
const seconds = (start) => ((Date.now() - start) / 1000).toFixed(1);

async function compare() {
  let start = Date.now();
  await wait(200);
  await wait(300);
  console.log('One after another:', seconds(start), 's');

  start = Date.now();
  await Promise.all([wait(200), wait(300)]);
  console.log('Together:', seconds(start), 's');
}
compare();

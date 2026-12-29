const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));
async function count() {
  for (let i = 1; i <= 3; i++) {
    await wait(1000);
    console.log(i);
  }
}
count();

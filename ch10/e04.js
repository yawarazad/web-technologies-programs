function makeCounter() {
  let count = 0;
  return () => {
    count++;
    return count;
  };
}

const visitors = makeCounter();
const downloads = makeCounter();
visitors();
visitors();
console.log(visitors(), downloads());

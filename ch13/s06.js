const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

async function repeat(task, times, pause) {
  for (let i = 1; ; i++) {
    try {
      return await task();
    } catch (error) {
      console.log(`Attempt ${i}: ${error.message}`);
      if (i === times) throw error;
      await wait(pause * 2 ** (i - 1));
    }
  }
}

let calls = 0;
async function request() {
  calls++;
  if (calls < 3) throw new Error('no reply');
  return 'data received';
}

repeat(request, 4, 50).then((result) => console.log(result));

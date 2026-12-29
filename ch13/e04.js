const marks = { 'CS-101': 78, 'CS-102': 91, 'IT-101': 66 };

const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

async function readMarks(roll) {
  await wait(100);
  if (!(roll in marks)) throw new Error('No student ' + roll);
  return marks[roll];
}

async function total(...rolls) {
  try {
    let sum = 0;
    for (const roll of rolls) sum += await readMarks(roll);
    console.log('Total:', sum);
  } catch (error) {
    console.log(error.message);
  }
}

total('CS-101', 'CS-102', 'IT-101');
total('CS-101', 'CS-999');
console.log('Reading ...');

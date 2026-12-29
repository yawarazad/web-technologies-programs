const marks = { 'CS-101': 78, 'CS-102': 91, 'IT-101': 66 };

function readMarks(roll) {
  return new Promise((resolve, reject) => {
    setTimeout(() => {
      if (roll in marks) resolve(marks[roll]);
      else reject(new Error('No student ' + roll));
    }, 100);
  });
}

let total = 0;
readMarks('CS-101')
  .then((m) => { total += m; return readMarks('CS-102'); })
  .then((m) => { total += m; return readMarks('IT-101'); })
  .then((m) => console.log('Total:', total + m))
  .then(() => readMarks('CS-999'))
  .then((m) => console.log('Marks:', m))
  .catch((error) => console.log(error.message))
  .finally(() => console.log('Finished'));

const marks = { 'CS-101': 78, 'CS-102': 91, 'IT-101': 66 };

function readMarks(roll, callback) {
  setTimeout(() => {
    if (roll in marks) callback(null, marks[roll]);
    else callback(new Error('No student ' + roll));
  }, 100);
}

readMarks('CS-101', (error, a) => {
  if (error) return console.log(error.message);
  readMarks('CS-102', (error, b) => {
    if (error) return console.log(error.message);
    readMarks('IT-101', (error, c) => {
      if (error) return console.log(error.message);
      console.log('Total:', a + b + c);
    });
  });
});
console.log('Reading ...');

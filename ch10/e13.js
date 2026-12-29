function average(marks) {
  if (marks.length === 0) throw new Error('No marks are given');
  return marks.reduce((sum, m) => sum + m, 0) / marks.length;
}

for (const data of [[60, 80], [], null]) {
  try {
    console.log('Average:', average(data));
  } catch (error) {
    if (error instanceof TypeError) console.log('Wrong data:', error.name);
    else console.log(error.message);
  } finally {
    console.log('Checked');
  }
}

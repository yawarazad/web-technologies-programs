import grade, { PASS, average } from './marks.js';

const mean = average([78, 45, 90]);
console.log('Pass mark:', PASS);
console.log('Average:', mean);
console.log('Grade:', grade(mean));

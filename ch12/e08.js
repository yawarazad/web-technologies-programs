const settings = { theme: 'dark', size: 18 };
const stored = JSON.stringify(settings);
console.log(typeof stored, stored);

// localStorage.setItem('settings', stored);
// const text = localStorage.getItem('settings');
const read = JSON.parse(stored);
console.log(read.theme, read.size + 2);
console.log(String(settings));

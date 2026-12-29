const vehicle = /^[A-Z]{2}\d{2}[A-Z]{1,3}\d{4}$/;
const date = /^\d{2}\/\d{2}\/\d{4}$/;
const pdf = /^[^\/\\]+\.pdf$/i;
console.log(vehicle.test('JK01AB1234'), vehicle.test('JK1AB1234'));
console.log(date.test('10/02/2027'), date.test('10-02-2027'));
console.log(pdf.test('notes.PDF'), pdf.test('notes.pdf.exe'));

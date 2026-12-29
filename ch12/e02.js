const mobile = /^[6-9]\d{9}$/;
console.log(mobile.test('9000000001'), mobile.test('90000'), mobile.test('90000000012'));

const name = /^[\p{L}\p{M}][\p{L}\p{M} .'-]*$/u;
console.log(name.test("Maria D'Souza"), name.test('आशा वर्मा'), name.test('R2D2'));

const parts = '10-02-2027'.match(/^(\d{2})-(\d{2})-(\d{4})$/);
console.log(parts[1], parts[2], parts[3]);
console.log('10-02-2027'.replace(/^(\d{2})-(\d{2})-(\d{4})$/, '$3-$2-$1'));

const text = 'Seats: 40, 60 and 30';
console.log(text.match(/\d+/g).join(' '), text.match(/[xyz]/));
console.log('too   many    spaces'.replace(/\s+/g, ' '));

const rectangle = (length, breadth) => ({ area: length * breadth, perimeter: 2 * (length + breadth) });
const { area, perimeter } = rectangle(5, 3);
console.log(area, perimeter);

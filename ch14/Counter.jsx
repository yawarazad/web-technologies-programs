import { useState } from 'react';

export default function Counter() {
  const [count, setCount] = useState(0);

  return (
    <div>
      <p>Clicks: {count}</p>
      <button type="button" onClick={() => setCount(count + 1)}>Click me</button>
      <button type="button" onClick={() => setCount(0)} disabled={count === 0}>Reset</button>
    </div>
  );
}

<?php
declare(strict_types=1);

class Stack implements Countable, IteratorAggregate
{
    private array $items = [];

    public function push(mixed $item): void
    {
        $this->items[] = $item;
    }

    public function pop(): mixed
    {
        $top = $this->peek();
        array_pop($this->items);
        return $top;
    }

    public function peek(): mixed
    {
        if ($this->items === []) {
            throw new UnderflowException('The stack is empty');
        }
        return array_last($this->items);
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function getIterator(): Generator
    {
        for ($i = count($this->items) - 1; $i >= 0; $i--) {
            yield $this->items[$i];
        }
    }
}

$pages = new Stack();
foreach (['home', 'events', 'register'] as $page) {
    $pages->push($page);
}
foreach ($pages as $page) {
    echo $page, ' ';
}
echo "\n", $pages->pop(), ', ', $pages->peek(), ', ', count($pages), "\n";
$pages->pop();
$pages->pop();
try {
    $pages->pop();
} catch (UnderflowException $error) {
    echo $error->getMessage(), "\n";
}

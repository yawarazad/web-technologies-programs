<?php
declare(strict_types=1);

class Container
{
    private array $makers = [];
    private array $objects = [];

    public function set(string $name, Closure $maker): void
    {
        $this->makers[$name] = $maker;
        unset($this->objects[$name]);
    }

    public function get(string $name): object
    {
        if (!isset($this->makers[$name])) {
            throw new OutOfBoundsException("$name is not known");
        }
        return $this->objects[$name] ??= ($this->makers[$name])($this);
    }
}
$c = new Container();
$c->set('list', fn (): ArrayObject => new ArrayObject([1, 2]));
$c->set('twice', fn (Container $c): ArrayObject => new ArrayObject([...$c->get('list'), 3]));
var_dump($c->get('list') === $c->get('list'), count($c->get('twice')));

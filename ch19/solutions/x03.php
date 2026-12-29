<?php
declare(strict_types=1);

trait KeepsLog
{
    private array $log = [];

    protected function note(string $text): void
    {
        $this->log[] = date('H:i:s') . ' ' . $text;
    }

    public function log(): array
    {
        return $this->log;
    }
}

class Door
{
    use KeepsLog;

    public function open(): void
    {
        $this->note('opened');
    }
}

class Lamp
{
    use KeepsLog;

    public function switchOn(): void
    {
        $this->note('on');
    }
}
$door = new Door();
$door->open();
$door->open();
$lamp = new Lamp();
$lamp->switchOn();
echo count($door->log()), ' ', count($lamp->log()), ' ', substr($lamp->log()[0], 9), "\n";

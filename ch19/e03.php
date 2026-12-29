<?php
declare(strict_types=1);

enum Status: string
{
    case Open = 'open';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Registration is open',
            self::Closed => 'Registration is closed',
        };
    }
}

readonly class Event
{
    public function __construct(public string $title, public Status $status)
    {
    }

    public function close(): self
    {
        return new self($this->title, Status::Closed);
    }
}

$event = new Event('Chess Tournament', Status::from('open'));
$closed = $event->close();
echo $event->status->label(), "\n", $closed->status->label(), "\n";
var_dump(Status::tryFrom('opne'), $closed->status === Status::Closed);
echo implode(', ', array_column(Status::cases(), 'value')), "\n";

try {
    $event->title = 'Chess';
} catch (Error $error) {
    echo $error->getMessage(), "\n";
}

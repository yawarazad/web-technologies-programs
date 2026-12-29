<?php
declare(strict_types=1);

namespace App\Models;

use DateTimeImmutable;
use DateTimeZone;
use JsonSerializable;

readonly class Event implements JsonSerializable
{
    public function __construct(
        public int $id,
        public string $title,
        public string $category,
        public string $venue,
        public DateTimeImmutable $startsAt,          // UTC
        public ?int $capacity,
        public int $registered,
        public Status $status,
    ) {
    }

    public static function fromRow(array $row): self
    {
        return new self($row['id'], $row['title'], $row['category'], $row['venue'],
            new DateTimeImmutable($row['starts_at'], new DateTimeZone('UTC')),
            $row['capacity'], $row['registered'], Status::from($row['status']));
    }

    public function seatsText(): string
    {
        return match (true) {
            $this->status === Status::Closed => 'Registration closed',
            $this->capacity === null => 'No limit on seats',
            $this->capacity === 0 => 'No seats offered',
            $this->registered >= $this->capacity => 'Full',
            default => 'Seats left: ' . ($this->capacity - $this->registered),
        };
    }

    public function isOpen(): bool
    {
        return $this->status === Status::Open
            && ($this->capacity === null || $this->registered < $this->capacity);
    }

    public function indiaTime(): string
    {
        return $this->startsAt->setTimezone(new DateTimeZone('Asia/Kolkata'))
            ->format('j F Y, g:i a');
    }

    public function jsonSerialize(): array
    {
        return [...get_object_vars($this),
                'startsAt' => $this->startsAt->format('Y-m-d\TH:i:s\Z')];
    }
}

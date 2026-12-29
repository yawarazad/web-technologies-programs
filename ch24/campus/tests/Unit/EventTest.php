<?php

namespace Tests\Unit;

use App\Models\Event;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class EventTest extends TestCase
{
    public static function cases(): array            // capacity, registered, expected
    {
        return [
            'no limit' => [null, 500, 'No limit on seats'],
            'none offered' => [0, 0, 'No seats offered'],
            'one left' => [3, 2, 'Seats left: 1'],
            'full' => [3, 3, 'Full'],
        ];
    }

    #[DataProvider('cases')]
    public function test_text_for_the_seats(?int $capacity, int $registered, string $text): void
    {
        $event = new Event(['capacity' => $capacity, 'status' => 'open']);
        $event->students_count = $registered;
        $this->assertSame($text, $event->seatsText());
    }
}

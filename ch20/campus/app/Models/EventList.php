<?php

namespace App\Models;

class EventList
{
    public function all(): array
    {
        return array_map(Event::fromRow(...), require database_path('events.php'));
    }

    public function search(string $word): array
    {
        return collect($this->all())
            ->filter(fn (Event $e) => mb_stripos($e->title, $word) !== false)
            ->sortBy('startsAt')
            ->values()
            ->all();
    }

    public function find(int $id): ?Event
    {
        return array_find($this->all(), fn (Event $e) => $e->id === $id);
    }
}

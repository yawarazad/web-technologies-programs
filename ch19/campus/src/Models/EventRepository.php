<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class EventRepository
{
    private const QUERY =
        'SELECT e.*, (SELECT COUNT(*) FROM registrations AS r
                      WHERE r.event_id = e.id) AS registered
         FROM events AS e ';

    public function __construct(private PDO $db)
    {
    }

    public function search(string $word): array
    {
        $find = $this->db->prepare(self::QUERY
            . 'WHERE e.title LIKE ? ORDER BY e.starts_at, e.id');
        $find->execute(['%' . addcslashes($word, '\\%_') . '%']);
        return array_map(Event::fromRow(...), $find->fetchAll());
    }

    public function find(int $id): ?Event
    {
        $find = $this->db->prepare(self::QUERY . 'WHERE e.id = ?');
        $find->execute([$id]);
        $row = $find->fetch();
        return $row === false ? null : Event::fromRow($row);
    }
}

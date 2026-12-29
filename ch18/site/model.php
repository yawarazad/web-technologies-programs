<?php
declare(strict_types=1);

const EVENT_QUERY =
    'SELECT e.*, (SELECT COUNT(*) FROM registrations AS r
                  WHERE r.event_id = e.id) AS registered
     FROM events AS e ';

function now(): string                          // the present time in UTC
{
    return gmdate('Y-m-d H:i:s');
}

function findEvents(string $word): array
{
    return run(EVENT_QUERY . 'WHERE e.title LIKE ? ORDER BY e.starts_at, e.id',
        ['%' . addcslashes($word, '\\%_') . '%'])->fetchAll();
}

function findEvent(int $id): array
{
    return run(EVENT_QUERY . 'WHERE e.id = ?', [$id])->fetch()
        ?: throw new Refused('There is no such event.', 404);
}

function registerStudent(int $eventId, int $studentId): void
{
    db()->beginTransaction();
    try {
        // The lock: other registrations for this event wait here.
        run('SELECT id FROM events WHERE id = ? FOR UPDATE', [$eventId]);
        $event = findEvent($eventId);
        $already = run('SELECT 1 FROM registrations
                        WHERE event_id = ? AND user_id = ?',
            [$eventId, $studentId])->fetchColumn();
        $full = $event['capacity'] !== null
            && $event['registered'] >= $event['capacity'];

        $problem = match (true) {
            $already !== false => 'you are already registered',
            $event['starts_at'] <= now() => 'the event has already begun',
            $event['status'] === 'closed', $full => seatsText($event),
            default => null,
        };
        if ($problem !== null) {
            throw new Refused("Registration is not possible: $problem.", 409);
        }
        run('INSERT INTO registrations (event_id, user_id, registered_at)
             VALUES (?, ?, ?)', [$eventId, $studentId, now()]);
        db()->commit();
    } catch (Throwable $error) {
        if (db()->inTransaction()) {
            db()->rollBack();
        }
        throw $error;
    }
}

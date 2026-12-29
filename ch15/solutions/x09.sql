SELECT u.name, a.title AS first, b.title AS second
FROM registrations AS ra
JOIN registrations AS rb ON rb.user_id = ra.user_id AND ra.event_id < rb.event_id
JOIN events AS a ON a.id = ra.event_id
JOIN events AS b ON b.id = rb.event_id
JOIN users AS u ON u.id = ra.user_id
WHERE DATE(CONVERT_TZ(a.starts_at, '+00:00', '+05:30'))
    = DATE(CONVERT_TZ(b.starts_at, '+00:00', '+05:30'));

<?php
class Incident
{
    const CATEGORIES = ['request', 'people_affected', 'damage', 'help_offered', 'not_actionable'];
    const URGENCIES = ['critical', 'high', 'medium', 'low'];
    const STATUSES = ['new', 'verified', 'assigned', 'on_the_way', 'resolved', 'fake'];

    // which status can follow which (same rules as Status.java in the Admin Desk)
    const NEXT_STATUS = [
        'new' => ['verified', 'fake'],
        'verified' => ['assigned', 'resolved', 'fake'],
        'assigned' => ['on_the_way', 'resolved'],
        'on_the_way' => ['resolved'],
        'resolved' => [],
        'fake' => ['new'],
    ];

    const SELECT = 'SELECT i.*, p.name AS place_name, p.district, p.lat, p.lng FROM incidents i LEFT JOIN places p ON p.id = i.place_id';

    public static function find($id)
    {
        return Database::fetch(self::SELECT . ' WHERE i.id = ?', [$id]);
    }

    public static function create($d)
    {
        Database::query(
            'INSERT INTO incidents (category, needs, urgency, place_id, people_count, summary) VALUES (?, ?, ?, ?, ?, ?)',
            [$d['category'], $d['needs'], $d['urgency'], $d['place_id'], $d['people_count'], $d['summary']]
        );
        return Database::lastId();
    }

    public static function addHistory($id, $from, $to, $userId, $note)
    {
        Database::query(
            'INSERT INTO status_history (incident_id, from_status, to_status, changed_by, note) VALUES (?, ?, ?, ?, ?)',
            [$id, $from, $to, $userId, $note]
        );
    }

    public static function history($id)
    {
        return Database::fetchAll(
            'SELECT h.*, u.name AS user_name FROM status_history h LEFT JOIN users u ON u.id = h.changed_by
             WHERE h.incident_id = ? ORDER BY h.changed_at, h.id',
            [$id]
        );
    }
}

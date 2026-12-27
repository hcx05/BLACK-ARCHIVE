<?php
// Support tickets written at this terminal. The older ones come with the
// content pack; these are added in front of them.

const TICKET_DB = 'sqlite:/var/lib/roster/roster.db';
const TICKET_BASE = 3318; // the last number in the content pack
const TICKET_TEAMS = array('facilities', 'systems', 'security');
const TICKET_LIMIT = 200;

// Who writes for a section in the tickets that come with the content pack.
const STAFF = array('facilities' => 'Hollis', 'systems' => 'Lam', 'records' => 'Ekberg', 'cases' => 'Moreau', 'hr' => 'Quinlan', 'security' => 'Duarte', 'dock' => 'Tully');

function ticket_db(): PDO {
    $db = new PDO(TICKET_DB, null, null, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5));
    $db->exec('CREATE TABLE IF NOT EXISTS tickets (n INTEGER PRIMARY KEY AUTOINCREMENT, team TEXT, title TEXT, body TEXT, at INTEGER)');
    $db->exec('CREATE TABLE IF NOT EXISTS handover (ref TEXT PRIMARY KEY, at INTEGER)');
    return $db;
}

// Newest first, in the shape of $TICKETS.
function tickets_written(string $auto): array {
    try {
        $rows = ticket_db()->query('SELECT * FROM tickets ORDER BY n DESC')->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException) {
        return array();
    }
    return array_map(fn($t) => array(
        'id' => 'SUP-' . (TICKET_BASE + $t['n']), 'date' => STATION_DATE, 'state' => 'open', 'team' => $t['team'], 'priority' => 'normal', 'title' => $t['title'],
        'log' => array(
            array('at' => $t['at'], 'who' => 'you', 'text' => $t['body']),
            array('at' => $t['at'], 'who' => $t['team'], 'text' => $auto),
        ),
    ), $rows);
}

// Files a ticket and returns its number, or null if it was not accepted.
function ticket_write(string $team, string $title, string $body): ?string {
    $title = trim(preg_replace('/\s+/u', ' ', $title) ?? '');
    $body = trim($body);
    if (!in_array($team, TICKET_TEAMS, true) || $title === '' || $body === '' || strlen($title) > 320 || strlen($body) > 8000) {
        return null;
    }
    try {
        $db = ticket_db();
        if ($db->query('SELECT count(*) FROM tickets')->fetchColumn() >= TICKET_LIMIT) {
            return null;
        }
        $db->prepare('INSERT INTO tickets (team, title, body, at) VALUES (?, ?, ?, ?)')->execute(array($team, $title, $body, time()));
        return 'SUP-' . (TICKET_BASE + $db->lastInsertId());
    } catch (PDOException) {
        return null;
    }
}

// Handover items that were signed for at this terminal: reference => time.
function handover_signed(): array {
    try {
        return ticket_db()->query('SELECT ref, at FROM handover')->fetchAll(PDO::FETCH_KEY_PAIR);
    } catch (PDOException) {
        return array();
    }
}

// The first signature stays; $refs are the items that can be signed.
function handover_sign(string $ref, array $refs): void {
    if (!in_array($ref, $refs, true)) {
        return;
    }
    try {
        ticket_db()->prepare('INSERT OR IGNORE INTO handover (ref, at) VALUES (?, ?)')->execute(array($ref, time()));
    } catch (PDOException) {
        // The page then still shows the button.
    }
}

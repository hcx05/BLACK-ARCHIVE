<?php
// What the status service measured last (see monitor/statusd.py).

const STATUS_FILE = '/var/lib/status/status.json';
const STATUS_SLOW = 1000; // ms

// State and response times per service. A service with an open incident is
// never better than degraded, however fast it answers.
function service_states(array $services, array $tickets): array {
    $open = array_column(array_filter($tickets, fn($t) => $t['state'] === 'open'), 'id');
    $seen = is_file(STATUS_FILE) ? json_decode((string) file_get_contents(STATUS_FILE), true) : null;
    $fresh = is_array($seen) && time() - $seen['at'] < 60;
    foreach ($services as &$svc) {
        $ms = $fresh ? $seen['ms'][$svc['id']] ?? array() : array();
        [$before, $last] = array_slice(array(null, null, ...$ms), -2);
        $svc['ms'] = $ms;
        $svc['status'] = match (true) {
            !$ms => 'unknown',
            $last === null && $before === null => 'down',
            $last === null, $last > STATUS_SLOW, in_array($svc['incident'] ?? null, $open, true) => 'degraded',
            default => 'ok',
        };
    }
    return $services;
}

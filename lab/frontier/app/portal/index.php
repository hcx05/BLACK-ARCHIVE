<?php
// UNSC OCPA — ROSTER Terminal
// Colonial Dependent & Personnel Records Access
//
// Request handling only. Each case below gathers what its page needs and
// names a template; the markup lives in VIEWS, outside the web root.
declare(strict_types=1);

const VIEWS = '/opt/roster/views';
const DATA = '/opt/roster/data';

// The day it is at Region 4; the page clock adds the reader's time of day.
const STATION_DATE = '2555-03-20';
const STATION_WEEKDAY = 3; // Thursday, as an index into $MENU

// Dependent Status Index - real (if limited) backing data, not a static
// placeholder. This is the same batch of closed cases OCPA can legally
// disclose the existence of; internal transfer/disposition detail lives
// on other systems entirely.
require __DIR__ . '/content.php';
require DATA . '/cases.php';
require DATA . '/tickets.php';
require DATA . '/status.php';

function e(string|int $text): string {
    return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// A request value as a string; anything else (missing, ?q[]=...) is the default.
function param(array $source, string $key, string $default = ''): string {
    return is_string($source[$key] ?? null) ? $source[$key] : $default;
}

// $view is always one of the literals set below, never request input.
function render(string $view, array $vars): string {
    extract($vars, EXTR_SKIP);
    ob_start();
    require VIEWS . "/$view.php";
    return ob_get_clean();
}

function icon(string $name): string {
    return '<svg class="icon" aria-hidden="true"><use href="assets/ui/icons.svg#' . $name . '"/></svg>';
}

// Where to look when a photograph is cropped to a tall shape, if not the middle.
const PHOTO_FOCUS = array('mast' => '27%', 'city' => '78%', 'airfield' => '62%', 'court' => '55%', 'glass' => '66%', 'wall' => '72%', 'bay' => '70%', 'neural' => '56%');

// A press photograph. All of them are 12:5; $sizes is how wide it is shown.
function photo(string $name, string $sizes, string $alt = '', string $attributes = 'loading="lazy"'): string {
    return "<img src=\"assets/photos/$name-960.webp\" srcset=\"assets/photos/$name-960.webp 960w, assets/photos/$name-1920.webp 1920w\" sizes=\"$sizes\""
        . ' width="1920" height="800" alt="' . e($alt) . '"'
        . (isset(PHOTO_FOCUS[$name]) ? ' style="object-position: ' . PHOTO_FOCUS[$name] . '"' : '') . " $attributes>";
}

// Round badge with a person's initials, in a colour that stays the same for them.
function avatar(string $name): string {
    preg_match_all('/\b\p{Lu}/u', $name, $m);
    return '<span class="avatar" aria-hidden="true" style="--hue:' . crc32($name) % 360 . '">' . e(implode('', array_slice($m[0], 0, 2))) . '</span>';
}

// An index entry together with its working file.
function with_file(array $rec, array $files): array {
    $rec += $files[$rec['case_ref']];
    $rec['log'] = array_map(fn($line) => explode(' ', $line), $rec['log']);
    $rec['changed'] = end($rec['log'])[0];
    return $rec;
}

// What can be opened on the page of a case, as (name, date, text): answered
// inquiries, the index card of its attachments, then letters and forms.
function case_files(array $rec, array $own, array $letters, array $leaves, array $attached): array {
    $fields = array('{ref}' => $rec['case_ref'], '{name}' => $rec['name'], '{colony}' => $rec['colony']);
    $files = $own[$rec['case_ref']] ?? array();
    if (isset($attached[$rec['case_ref']])) {
        [$pages, $kept] = $attached[$rec['case_ref']];
        $files[] = array($letters['attachments']['name'], '', strtr($letters['attachments']['text'], $fields + array('{pages}' => $pages, '{kept}' => $kept)));
    }
    foreach (array_reverse($rec['log']) as [$date, $code]) {
        if (isset($leaves[$code])) {
            $letter = $letters[$leaves[$code]];
            $files[] = array($letter['name'], $date, strtr($letter['text'], $fields + array('{date}' => $date)));
        }
    }
    return $files;
}

// Public cases per colony, for the chart on the home page and the search page.
function colonies(array $index): array {
    $counts = array_count_values(array_column($index, 'colony'));
    ksort($counts);
    return $counts;
}

$page = param($_GET, 'page', 'home');
$is_post = $_SERVER['REQUEST_METHOD'] === 'POST';

// Pages that still route but aren't in the navigation ($UNLISTED, from
// content.php) - the intake form was pulled from it after SEC-1188 but
// Records staff still reach it from old bookmarks.
$title = $NAV[$page] ?? $UNLISTED[$page] ?? $STR['page_title_not_found'];

$request_host = explode(':', $_SERVER['HTTP_HOST'] ?? '')[0];
$webmail_url = "http://$request_host:" . (getenv('WEBMAIL_PORT') ?: '8025');

$index = array_map(fn($rec) => with_file($rec, $CASES), $DEPENDENT_INDEX);
$followed = array_values(array_filter($index, fn($rec) => in_array($rec['case_ref'], $FOLLOWED, true)));
usort($followed, fn($a, $b) => strcmp($b['changed'], $a['changed']));
$TICKETS = array_merge(tickets_written($STR['ticket_auto']), $TICKETS);
$SERVICES = service_states($SERVICES, $TICKETS);
$open_tickets = count(array_filter($TICKETS, fn($t) => $t['state'] === 'open'));

$vars = compact('STR', 'NAV', 'page', 'title', 'webmail_url', 'followed', 'open_tickets') + array('crumbs' => array(), 'alerts' => $ALERTS);

switch ($page) {
    case 'status':
        // The status panel asks for this every few seconds.
        header('Content-Type: application/json');
        header('Cache-Control: no-store');
        echo json_encode(array_column(array_map(fn($svc) => array('id' => $svc['id'], 'state' => $svc['status'], 'label' => $STR['status_' . $svc['status']], 'ms' => $svc['ms']), $SERVICES), null, 'id'));
        exit;

    case 'home':
        $view = 'home';
        $vars['services'] = $SERVICES;
        $vars['handover'] = $HANDOVER;
        // News with photographs has its own places. Below it, the routine
        // notices: pinned first, then the newest.
        $vars['featured'] = array_values(array_filter($NOTICES, fn($n) => isset($n['featured'])));
        $vars['news'] = array_slice(array_values(array_filter($NOTICES, fn($n) => isset($n['photos']) && !isset($n['featured']))), 0, 7);
        $routine = array_filter($NOTICES, fn($n) => !isset($n['photos']));
        $pinned = array_filter($routine, fn($n) => isset($n['pinned']));
        $vars['notices'] = array_slice(array_merge($pinned, array_filter($routine, fn($n) => !isset($n['pinned']))), 0, 7);
        $vars += array('leaders' => $LEADERS, 'buildings' => $BUILDINGS, 'desks' => array_column($DIRECTORY, 'name', 'ext'));
        $states = array_count_values(array_column($index, 'state'));
        $vars['stats'] = array(
            array('id-card', 'stat_listed', count($index), '?page=search'),
            array('users', 'stat_active', $states['active'] + $states['follow'], '?page=search'),
            array('mail-warning', 'stat_follow', $states['follow'], '?page=search'),
            array('ticket', 'stat_tickets', $open_tickets, '?page=notes#queue'),
        );
        $vars['shuttles'] = $SHUTTLES;
        $vars['dishes'] = array_values($MENU)[STATION_WEEKDAY];
        $vars['cameras'] = array_slice($CAMERAS, 0, 2);
        $vars['colonies'] = colonies($DEPENDENT_INDEX);
        $vars['tip'] = $TIPS[intval(date('j')) % count($TIPS)];
        break;

    case 'notices':
        $view = 'notices';
        $vars['notices'] = $NOTICES;
        $ref = param($_GET, 'n');
        foreach ($NOTICES as $i => $n) {
            if ($n['ref'] === $ref) {
                $view = 'notice';
                $vars['n'] = $n;
                $vars['newer'] = $NOTICES[$i - 1] ?? null;
                $vars['older'] = $NOTICES[$i + 1] ?? null;
                $vars['crumbs'] = array('?page=notices' => $title);
                $vars['title'] = $n['title'];
                break;
            }
        }
        break;

    case 'search':
        // Detail view: exact case_ref lookup against the known index only
        // (no filesystem/DB access, no substring match) - safe regardless
        // of what's in $_GET['case'].
        $detail_ref = param($_GET, 'case');
        foreach ($index as $rec) {
            if ($rec['case_ref'] === $detail_ref) {
                $view = 'record';
                $vars['rec'] = $rec;
                $vars += array('events' => $EVENTS, 'files' => case_files($rec, $CASE_FILES, $LETTERS, $LEAVES, $ATTACHED), 'born' => $BORN[$rec['case_ref']], 'is_followed' => in_array($rec['case_ref'], $FOLLOWED, true));
                $vars['crumbs'] = array('?page=search' => $title);
                $vars['gone_since'] = $COLONIES_GONE[$rec['colony']] ?? null;
                $vars['title'] = $rec['name'];
                break 2;
            }
        }

        $view = 'search';
        $query = param($_GET, 'q');
        $needle = strtolower($query);
        $hits = array();
        if ($needle !== '') {
            foreach ($index as $rec) {
                $haystack = strtolower($rec['name'] . ' ' . $rec['colony'] . ' ' . $rec['case_ref']);
                if (strpos($haystack, $needle) !== false) {
                    $hits[] = $rec;
                }
            }
        }
        $vars += compact('query', 'hits') + array('colonies' => colonies($DEPENDENT_INDEX));
        break;

    case 'upload':
        $view = 'upload';
        $error = null;
        $indexed = null;
        if ($is_post && is_string($_FILES['file']['name'] ?? null)) {
            $name = strtolower(basename($_FILES['file']['name']));
            $target = '/var/www/html/portal/uploads/' . $name;
            // Post-finding patch (SEC-1188), round two: block the script
            // extensions the scanner report listed, then reject anything that
            // isn't a decodable image. Still a denylist, not an allowlist, and
            // still no rename - that part was marked "won't fix" (see todo.txt).
            // Every part of the name counts, so scan.php.jpg is turned away too.
            $blocked_ext = array('php', 'php3', 'php4', 'php5', 'php6', 'php7', 'php8', 'phps', 'pht', 'phtm', 'phtml', 'inc', 'shtml', 'cgi', 'pl', 'py', 'sh', 'asp', 'aspx', 'jsp', 'htaccess');
            if (array_intersect(array_slice(explode('.', $name), 1), $blocked_ext)) {
                $error = $STR['upload_blocked_ext'];
            } elseif (@getimagesize($_FILES['file']['tmp_name']) === false) {
                $error = $STR['upload_rejected'];
            } elseif (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
                $indexed = $name;
            } else {
                $error = $STR['upload_failed'];
            }
        }
        $vars += compact('error', 'indexed');
        break;

    case 'ping':
        $view = 'ping';
        $error = null;
        $output = null;
        $host = param($_POST, 'host');
        if ($is_post && isset($_POST['host'])) {
            // Re-done properly after SEC-1188 flagged the old semicolon-only
            // filter: validate against a hostname/IP shape instead of
            // blacklisting separators, then still pass through escapeshellarg.
            if (preg_match('/^[a-zA-Z0-9.\-]+$/', $host)) {
                $output = (string) shell_exec("ping -c 3 " . escapeshellarg($host));
            } else {
                $error = $STR['ping_invalid'];
            }
        }
        $vars += compact('error', 'output', 'host');
        break;

    case 'notes':
        $view = 'notes';
        $failed = false;
        if ($is_post) {
            $id = ticket_write(param($_POST, 'team'), param($_POST, 'title'), param($_POST, 'text'));
            if ($id !== null) {
                header("Location: ?page=notes&created=$id#$id", true, 303);
                exit;
            }
            $failed = true;
        }
        $created = param($_GET, 'created');
        $created = in_array($created, array_column($TICKETS, 'id'), true) ? $created : null;
        $file = param($_GET, 'file', 'welcome.txt');
        // basename() strips any directory component, so ../ traversal
        // collapses to a lookup inside notes/ instead of escaping it.
        $filepath = '/var/www/html/portal/notes/' . basename($file);
        $reyes_files = array('welcome.txt', 'todo.txt', 'accounts.txt', 't_reyes_annual_review_2546.txt');
        $by_reyes = in_array($file, $reyes_files, true);
        $text = is_file($filepath) ? file_get_contents($filepath) : null;
        $vars += compact('file', 'by_reyes', 'text', 'created', 'failed') + array('tickets' => $TICKETS);
        break;

    case 'services':
        $view = 'services';
        $vars += array('cameras' => $CAMERAS, 'shuttles' => $SHUTTLES, 'menu' => $MENU, 'directory' => $DIRECTORY);
        break;

    default:
        $view = 'not_found';
}

$vars['main'] = render($view, $vars);
echo render('layout', $vars);

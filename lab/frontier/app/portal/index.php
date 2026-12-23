<?php
// UNSC OCPA — ROSTER Terminal
// Colonial Dependent & Personnel Records Access

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Dependent Status Index - real (if limited) backing data, not a static
// placeholder. This is the same batch of closed cases OCPA can legally
// disclose the existence of; internal transfer/disposition detail lives
// on other systems entirely.
require __DIR__ . '/content.php';

// Pages that still route but aren't in the sidebar ($UNLISTED, from
// content.php) - the intake form was pulled from navigation after SEC-1188
// but Records staff still reach it from old bookmarks.
if (isset($NAV[$page])) {
    $page_title = $NAV[$page];
} elseif (isset($UNLISTED[$page])) {
    $page_title = $UNLISTED[$page];
} else {
    $page_title = $STR['page_title_not_found'];
}

// One case's fields, shared by the result list and the detail view.
function record_fields($rec, $STR) {
    $rows = array('field_colony' => 'colony', 'field_case_ref' => 'case_ref',
                  'field_status' => 'status', 'field_transfer_ref' => 'transfer_ref');
    $out = '<dl class="fields">';
    foreach ($rows as $label => $key) {
        if (isset($rec[$key])) {
            $out .= '<div><dt>' . htmlspecialchars($STR[$label]) . '</dt> <dd>' . htmlspecialchars($rec[$key]) . '</dd></div>';
        }
    }
    return $out . '</dl>';
}

$tip = $TIPS[intval(date('j')) % count($TIPS)];
?>
<!DOCTYPE html>
<html lang="<?php echo $STR['lang']; ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($STR['html_title']); ?></title>
    <link rel="icon" type="image/png" href="assets/ocpa_seal.png">
    <link rel="stylesheet" href="assets/ui/visr.css">
    <script type="module" src="assets/ui/visr.js"></script>
</head>
<body>
<div class="classbar"><?php echo $STR['topbar']; ?></div>
<header class="masthead">
    <a class="brand" href="?page=home">
        <img src="assets/ui/unsc.svg" width="42" height="55" alt="UNSC">
        <span>
            <b><?php echo htmlspecialchars($STR['brand_name']); ?></b>
            <small><?php echo $STR['brand_sub']; ?></small>
        </span>
    </a>
    <nav class="tabs" aria-label="ROSTER">
        <kbd aria-hidden="true">Q</kbd>
<?php foreach ($NAV as $key => $label): ?>
        <a href="?page=<?php echo $key; ?>"<?php echo ($key === $page) ? ' aria-current="page"' : ''; ?><?php echo ($key === 'notes') ? ' data-alert' : ''; ?>><?php echo htmlspecialchars($label); ?></a>
<?php endforeach; ?>
        <kbd aria-hidden="true">E</kbd>
    </nav>
    <div class="session">
        <span><?php echo htmlspecialchars($STR['sidefoot_session']); ?></span>
        <span><?php echo htmlspecialchars($STR['sidefoot_lastlogin']); ?></span>
    </div>
</header>

<div class="deck<?php echo $page === 'home' ? ' deck-home' : ''; ?>">
    <main class="content">
        <div class="plate">
            <h1><?php echo htmlspecialchars($page_title); ?></h1>
            <p><?php echo $STR['breadcrumb_root']; ?> <b><?php echo htmlspecialchars($page_title); ?></b></p>
        </div>
<?php
switch($page) {
    case 'home':
        echo '<dl class="stats">';
        foreach (array('stat_active_cases' => 142, 'stat_closed_quarter' => 38, 'stat_pending_review' => 6, 'stat_open_tickets' => 3) as $key => $num) {
            echo '<div><dt>' . htmlspecialchars($STR[$key]) . '</dt><dd>' . $num . '</dd></div>';
        }
        echo '</dl>';

        echo '<h2>' . htmlspecialchars($STR['system_notices']) . '</h2>';
        echo '<ul class="board">';
        foreach (array('2555-03-19', '2555-03-18', '2555-03-14', '2555-03-11', '2555-03-09', '2555-03-06', '2555-02-27', '2555-02-19') as $i => $date) {
            echo '<li><time>' . $date . '</time><span>' . htmlspecialchars($STR['notice_' . ($i + 1)]) . '</span></li>';
        }
        echo '</ul>';

        echo '<h2>' . htmlspecialchars($STR['quick_links']) . '</h2>';
        echo '<div class="quicklinks">';
        echo '<a href="?page=search">' . htmlspecialchars($STR['quicklink_search']) . '</a>';
        echo '<a href="?page=notes">' . htmlspecialchars($STR['quicklink_notes']) . '</a>';
        $request_host = explode(':', $_SERVER['HTTP_HOST'])[0];
        $webmail_port = getenv('WEBMAIL_PORT') ?: '8025';
        echo '<a href="http://' . htmlspecialchars($request_host) . ':' . htmlspecialchars($webmail_port) . '">' . htmlspecialchars($STR['quicklink_webmail']) . '</a>';
        echo '</div>';
        break;

    case 'search':
        // Detail view: exact case_ref lookup against the known index only
        // (no filesystem/DB access, no substring match) - safe regardless
        // of what's in $_GET['case'].
        $detail_ref = isset($_GET['case']) ? $_GET['case'] : '';
        $detail_rec = null;
        if ($detail_ref !== '') {
            foreach ($DEPENDENT_INDEX as $rec) {
                if ($rec['case_ref'] === $detail_ref) {
                    $detail_rec = $rec;
                    break;
                }
            }
        }
        if ($detail_rec) {
            echo '<a class="back" href="?page=search">' . $STR['search_back'] . '</a>';
            echo '<article class="dossier">';
            echo '<img src="assets/' . htmlspecialchars($detail_rec['image']) . '" width="560" height="620" alt="">';
            echo '<div>';
            echo '<h2>' . htmlspecialchars($detail_rec['name']) . '</h2>';
            echo record_fields($detail_rec, $STR);
            echo '</div></article>';
            break;
        }

        $query = isset($_GET['q']) ? $_GET['q'] : '';
        echo '<p>' . htmlspecialchars($STR['search_intro']) . '</p>';
        echo '<form method="GET" class="query" role="search">';
        echo '<input type="hidden" name="page" value="search">';
        echo '<input type="text" name="q" aria-label="' . htmlspecialchars($STR['search_placeholder']) . '" placeholder="' . htmlspecialchars($STR['search_placeholder']) . '" value="' . htmlspecialchars($query) . '">';
        echo ' <input type="submit" value="' . htmlspecialchars($STR['search_submit']) . '">';
        echo '</form>';
        if ($query) {
            $needle = strtolower($query);
            $hits = array();
            foreach ($DEPENDENT_INDEX as $rec) {
                $haystack = strtolower($rec['name'] . ' ' . $rec['colony'] . ' ' . $rec['case_ref']);
                if ($needle !== '' && strpos($haystack, $needle) !== false) {
                    $hits[] = $rec;
                }
            }
            echo '<p class="tally">' . htmlspecialchars($STR['search_results_for']) . ' <b>' . htmlspecialchars($query) . '</b> <span>' . sprintf('%02d', count($hits)) . '</span></p>';
            if (count($hits) > 0) {
                echo '<div class="results">';
                foreach ($hits as $rec) {
                    echo '<a class="result" href="?page=search&case=' . urlencode($rec['case_ref']) . '">';
                    echo '<img src="assets/' . $rec['image'] . '" width="560" height="620" alt="">';
                    echo '<div>';
                    echo '<h2>' . htmlspecialchars($rec['name']) . '</h2>';
                    echo record_fields($rec, $STR);
                    echo '</div></a>';
                }
                echo '</div>';
            } else {
                echo '<p class="empty">' . htmlspecialchars($STR['search_no_results']) . '</p>';
            }
        }
        break;

    case 'upload':
        echo '<div class="panel">';
        echo '<p>' . htmlspecialchars($STR['upload_intro']) . '</p>';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
            $target = '/var/www/html/portal/uploads/' . basename($_FILES['file']['name']);
            // Post-finding patch (SEC-1188), round two: block the script
            // extensions the scanner report listed, then reject anything that
            // isn't a decodable image. Still a denylist, not an allowlist, and
            // still no rename - that part was marked "won't fix" (see todo.txt).
            $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
            $blocked_ext = array('php', 'php3', 'php4', 'php5', 'php7', 'php8', 'phps', 'pht', 'phtml', 'shtml', 'cgi', 'pl', 'py', 'sh', 'htaccess');
            if (in_array($ext, $blocked_ext, true)) {
                echo "<p class='warning'>" . htmlspecialchars($STR['upload_blocked_ext']) . "</p>";
            } elseif (@getimagesize($_FILES['file']['tmp_name']) === false) {
                echo "<p class='warning'>" . htmlspecialchars($STR['upload_rejected']) . "</p>";
            } elseif (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
                echo "<p>" . htmlspecialchars($STR['upload_indexed']) . " <a href='/uploads/" . basename($_FILES['file']['name']) . "'>" . htmlspecialchars($_FILES['file']['name']) . "</a></p>";
            } else {
                echo "<p class='warning'>" . htmlspecialchars($STR['upload_failed']) . "</p>";
            }
        }
        echo '<form method="POST" enctype="multipart/form-data">';
        echo '<input type="file" name="file" aria-label="' . htmlspecialchars($page_title) . '">';
        echo '<input type="submit" value="' . htmlspecialchars($STR['upload_submit']) . '">';
        echo '</form>';
        echo '</div>';
        break;

    case 'ping':
        echo '<p>' . htmlspecialchars($STR['ping_intro']) . '</p>';
        echo '<form method="POST" class="query">';
        echo '<input type="text" name="host" aria-label="' . htmlspecialchars($STR['ping_placeholder']) . '" placeholder="' . htmlspecialchars($STR['ping_placeholder']) . '">';
        echo ' <input type="submit" value="' . htmlspecialchars($STR['ping_submit']) . '">';
        echo '</form>';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['host'])) {
            $host = $_POST['host'];
            // Re-done properly after SEC-1188 flagged the old semicolon-only
            // filter: validate against a hostname/IP shape instead of
            // blacklisting separators, then still pass through escapeshellarg.
            if (preg_match('/^[a-zA-Z0-9.\-]+$/', $host)) {
                $output = shell_exec("ping -c 3 " . escapeshellarg($host));
                echo '<pre>' . htmlspecialchars($output) . '</pre>';
            } else {
                echo '<p class="warning">' . htmlspecialchars($STR['ping_invalid']) . '</p>';
            }
        }
        break;

    case 'notes':
        $file = isset($_GET['file']) ? $_GET['file'] : 'welcome.txt';
        echo '<ul class="tickets">';
        foreach (array('welcome.txt' => htmlspecialchars($STR['notes_link_welcome']), 'todo.txt' => $STR['notes_link_todo']) as $name => $label) {
            echo '<li><a href="?page=notes&file=' . $name . '"' . ($file === $name ? ' aria-current="true"' : '') . '>' . $label . '</a></li>';
        }
        echo '</ul>';
        // basename() strips any directory component, so ../ traversal
        // collapses to a lookup inside notes/ instead of escaping it.
        $filepath = '/var/www/html/portal/notes/' . basename($file);
        $reyes_files = array('welcome.txt', 'todo.txt', 'accounts.txt', 't_reyes_annual_review_2546.txt');
        if (in_array($file, $reyes_files, true)) {
            echo '<div class="author">';
            echo '<a href="assets/t_reyes.jpg" target="_blank" rel="noopener"><img src="assets/t_reyes.jpg" width="420" height="524" alt=""></a>';
            echo '<p><b>' . htmlspecialchars($STR['notes_reyes_name']) . '</b><small>' . $STR['notes_reyes_dept'] . '</small></p>';
            echo '</div>';
        }
        if (file_exists($filepath)) {
            echo "<pre>" . htmlspecialchars(file_get_contents($filepath)) . "</pre>";
        } else {
            echo "<p>" . htmlspecialchars($STR['notes_not_found']) . "</p>";
        }
        break;

    default:
        echo "<p>" . htmlspecialchars($STR['page_not_found']) . "</p>";
}
?>
    </main>
    <aside class="rail">
        <section class="chart">
            <h2><?php echo htmlspecialchars($STR['rail_regional_network']); ?></h2>
            <div class="projection"><canvas class="holo" aria-hidden="true"></canvas><?php readfile(__DIR__ . '/assets/ui/region4.svg'); ?></div>
        </section>
        <section class="status">
            <h2><?php echo htmlspecialchars($STR['rail_system_status']); ?></h2>
            <ul>
<?php foreach ($SERVICES as $svc): ?>
                <li class="<?php echo $svc['status']; ?>"><?php echo htmlspecialchars($svc['name']); ?> <span><?php echo htmlspecialchars($STR['status_' . $svc['status']]); ?></span></li>
<?php endforeach; ?>
            </ul>
        </section>
        <section class="tip">
            <h2><?php echo htmlspecialchars($STR['rail_terminal_tip']); ?></h2>
            <p><b><?php echo $STR['tip_label']; ?></b> <?php echo htmlspecialchars($tip); ?></p>
        </section>
    </aside>
</div>
<footer class="foot"><?php echo $STR['footer']; ?></footer>
</body>
</html>

<?php $current = fn(string $key): string => $key === $page ? ' aria-current="page"' : ''; ?>
<!DOCTYPE html>
<html lang="<?= e($STR['lang']) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="dark">
  <title><?= e($title) ?> | <?= e($STR['html_title']) ?></title>
  <link rel="icon" type="image/png" href="assets/ocpa_seal.png">
  <link rel="stylesheet" href="assets/ui/roster.css">
  <script type="module" blocking="render" src="assets/ui/shell.js"></script>
  <script type="module" src="assets/ui/roster.js"></script>
</head>
<body>
<a class="skip" href="#main"><?= e($STR['skip']) ?></a>
<header class="top">
  <div class="strip">
    <p class="banner"><?= e($STR['topbar']) ?></p>
    <p id="clock" data-date="<?= e(STATION_DATE) ?>" hidden><span><?= e($STR['topclock']) ?></span> <time></time></p>
    <button type="button" popovertarget="cases"><?= icon('folder-open') ?><span><?= e($STR['side_followed']) ?></span></button>
    <button type="button" id="bell" popovertarget="alerts"><?= icon('bell') ?><span><?= e($STR['alerts']) ?></span><output><?= count($alerts) ?></output></button>
    <button type="button" popovertarget="account"><?= icon('user-round') ?><span><?= e($STR['account']) ?></span></button>
  </div>
  <div class="mast">
    <a class="brand" href="?page=home">
      <img src="assets/ocpa_seal.png" width="480" height="480" alt="">
      <span><strong><?= e($STR['brand_name']) ?></strong> <?= e($STR['brand_sub']) ?></span>
    </a>
    <search>
      <form method="GET">
        <input type="hidden" name="page" value="search">
        <input type="search" name="q" id="top-search" placeholder="<?= e($STR['top_search']) ?>" aria-label="<?= e($STR['top_search']) ?>">
        <button type="submit"><?= icon('search') ?><span><?= e($STR['search_submit']) ?></span></button>
      </form>
    </search>
  </div>
</header>
<nav class="tabs" aria-label="<?= e($STR['nav_label']) ?>">
  <ul>
<?php foreach (array('home', 'notices', 'search', 'notes', 'services', 'ping') as $key): ?>
    <li><a href="?page=<?= $key ?>"<?= $current($key) ?>><?= e($NAV[$key]) ?><?php if ($key === 'notes'): ?> <b class="count"><?= $open_tickets ?></b><?php endif ?></a></li>
<?php endforeach ?>
    <li class="apart"><a href="<?= e($webmail_url) ?>"><?= icon('mail') ?><?= e($STR['quicklink_webmail']) ?></a></li>
  </ul>
</nav>

<div class="sheet" id="cases" popover>
  <h2><?= e($STR['side_followed']) ?></h2>
  <ul id="followed" data-updated="<?= e($STR['side_updated']) ?>">
<?php foreach ($followed as $rec): ?>
    <li data-ref="<?= e($rec['case_ref']) ?>" data-changed="<?= e($rec['changed']) ?>"><a href="?page=search&amp;case=<?= e($rec['case_ref']) ?>"><?= avatar($rec['name']) ?><span><?= e($rec['name']) ?></span></a></li>
<?php endforeach ?>
  </ul>
  <h2 class="recent" hidden><?= e($STR['side_recent']) ?></h2>
  <ul id="recent" hidden></ul>
</div>
<div class="sheet" id="alerts" popover>
  <div class="bar"><h2><?= e($STR['alerts']) ?></h2><button type="button" class="text" id="alerts-read" hidden><?= e($STR['alerts_read']) ?></button></div>
  <ul>
<?php foreach ($alerts as $a): ?>
    <li><a href="<?= e($a['href']) ?>"><?= icon($a['icon']) ?><span><strong><?= e($a['title']) ?></strong> <?= e($a['text']) ?> <small><?= e($a['when']) ?></small></span></a></li>
<?php endforeach ?>
  </ul>
</div>
<div class="sheet" id="account" popover>
  <h2><?= e($STR['account_name']) ?> <small><?= e($STR['account_id']) ?></small></h2>
  <p class="small"><?= e($STR['account_note']) ?></p>
  <p class="small"><?= e($STR['last_login']) ?></p>
  <ul>
    <li><button type="button" class="motion" data-play="<?= e($STR['play_motion']) ?>" hidden><?= icon('pause') ?><span><?= e($STR['pause_motion']) ?></span></button></li>
    <li><label hidden><?= icon('rows-3') ?><span><?= e($STR['density']) ?></span><input type="checkbox" class="switch" id="density"></label></li>
    <li><a href="<?= e($webmail_url) ?>"><?= icon('mail') ?><span><?= e($STR['quicklink_webmail']) ?></span></a></li>
  </ul>
</div>

<main id="main">
<?php if ($page !== 'home'): ?>
  <header class="head stamp <?= array('notices' => 'eagle', 'search' => 'seal', 'notes' => 'weave', 'services' => 'routes', 'ping' => 'weave')[$page] ?? 'rosette' ?>">
    <nav class="crumbs" aria-label="<?= e($STR['crumbs_label']) ?>">
      <ol>
        <li><a href="?page=home"><?= e($STR['crumb_root']) ?></a></li>
<?php foreach ($crumbs as $href => $label): ?>
        <li><a href="<?= e($href) ?>"><?= e($label) ?></a></li>
<?php endforeach ?>
        <li aria-current="page"><?= e($title) ?></li>
      </ol>
    </nav>
    <h1><?= e($title) ?></h1>
  </header>
<?php endif ?>
<?= $main ?>
</main>
<footer class="site-foot">
  <div class="marks">
    <img src="assets/ui/unsc.svg" width="633" height="828" alt="UNSC">
    <img src="assets/ui/ueg.webp" width="200" height="200" alt="UEG">
    <p><strong><?= e($STR['footer_version']) ?></strong> <?= e($STR['footer']) ?></p>
    <p class="banner"><?= e($STR['topbar']) ?></p>
  </div>
  <nav aria-label="<?= e($STR['foot_label']) ?>">
    <ul>
<?php foreach ($NAV as $key => $label): ?>
      <li><a href="?page=<?= e($key) ?>"><?= e($label) ?></a></li>
<?php endforeach ?>
      <li><a href="<?= e($webmail_url) ?>"><?= e($STR['quicklink_webmail']) ?></a></li>
    </ul>
    <ul aria-label="<?= e($STR['foot_services']) ?>">
<?php foreach (array('cameras' => 'cams_heading', 'shuttles' => 'shuttle_heading', 'directory' => 'dir_heading', 'cafeteria' => 'menu_heading') as $id => $label): ?>
      <li><a href="?page=services#<?= $id ?>"><?= e($STR[$label]) ?></a></li>
<?php endforeach ?>
    </ul>
  </nav>
</footer>
<div id="toast" popover="manual" role="status"></div>
</body>
</html>

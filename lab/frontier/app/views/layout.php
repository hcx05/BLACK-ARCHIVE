<!DOCTYPE html>
<html lang="<?= e($STR['lang']) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="dark">
  <title><?= e($title) ?> | <?= e($STR['html_title']) ?></title>
  <link rel="icon" type="image/png" href="assets/ocpa_seal.png">
  <link rel="stylesheet" href="assets/ui/roster.css">
  <script type="module" src="assets/ui/roster.js"></script>
</head>
<body>
<a class="skip" href="#main"><?= e($STR['skip']) ?></a>
<p class="notice-bar"><?= e($STR['topbar']) ?></p>
<header class="site">
  <a class="brand" href="?page=home">
    <img src="assets/ocpa_seal.png" width="480" height="480" alt="">
    <span><strong><?= e($STR['brand_name']) ?></strong> <?= e($STR['brand_sub']) ?></span>
  </a>
  <ul class="session">
    <li id="clock" data-date="<?= e(STATION_DATE) ?>" hidden><?= e($STR['topclock']) ?> <time></time></li>
    <li><?= e($STR['session']) ?></li>
    <li><?= e($STR['last_login']) ?></li>
    <li><a href="<?= e($webmail_url) ?>"><?= e($STR['quicklink_webmail']) ?></a></li>
  </ul>
</header>
<nav class="primary" aria-label="<?= e($STR['nav_label']) ?>">
  <ul>
<?php foreach ($NAV as $key => $label): ?>
    <li><a href="?page=<?= e($key) ?>"<?= $key === $page ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
<?php endforeach ?>
  </ul>
</nav>
<main id="main">
<?php if ($page !== 'home'): ?>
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
<?php endif ?>
<?= $main ?>
</main>
<footer class="site-foot">
  <img src="assets/ui/unsc.svg" width="633" height="828" alt="UNSC">
  <img src="assets/ui/ueg.webp" width="200" height="200" alt="UEG">
  <p><strong><?= e($STR['footer_version']) ?></strong> <?= e($STR['footer']) ?></p>
</footer>
</body>
</html>

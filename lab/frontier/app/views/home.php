<section class="opening">
  <div class="desk stamp seal">
    <div class="greet">
      <h1 data-morning="<?= e($STR['good_morning']) ?>" data-afternoon="<?= e($STR['good_afternoon']) ?>" data-evening="<?= e($STR['good_evening']) ?>"><?= e($STR['account_name']) ?></h1>
      <p class="with-icon"><?= icon('cloud-snow') ?> <?= e($STR['weather']) ?></p>
    </div>
    <section class="handover" id="handover">
      <h2><?= e($STR['handover_heading']) ?></h2>
      <p class="small"><?= e($STR['handover_from']) ?></p>
      <ul>
<?php foreach ($handover as $item): ?>
        <li><time><?= e($item['when']) ?></time> <p><?= e($item['text']) ?> <a href="<?= e($item['href']) ?>"><?= e($item['ref']) ?></a></p></li>
<?php endforeach ?>
      </ul>
    </section>
    <ul class="quick">
      <li><a href="?page=search"><?= icon('folder-search') ?><?= e($STR['q_index']) ?></a></li>
      <li><a href="?page=notes#queue"><?= icon('ticket') ?><?= e($STR['quicklink_notes']) ?></a></li>
      <li><a href="?page=services#shuttles"><?= icon('bus') ?><?= e($STR['q_shuttles']) ?></a></li>
      <li><a href="?page=services#directory"><?= icon('contact') ?><?= e($STR['q_directory']) ?></a></li>
    </ul>
  </div>

  <section class="hero" aria-roledescription="carousel" aria-label="<?= e($STR['hero_label']) ?>">
    <div class="track" tabindex="0" role="group" aria-label="<?= e($STR['hero_label']) ?>">
<?php foreach ($featured as $i => $n): ?>
      <article class="slide" role="group" aria-roledescription="<?= e($STR['slide']) ?>" aria-label="<?= e(sprintf($STR['slide_of'], $i + 1, count($featured))) ?>">
        <div class="frame" data-photo="<?= e($n['ref']) ?>"><?= photo(array_key_first($n['photos']), '(width >= 64rem) 70rem, 160vw', '', $i ? 'fetchpriority="low"' : 'fetchpriority="high"') ?></div>
        <div class="caption">
          <p class="small"><time datetime="<?= e($n['date']) ?>"><?= e($n['date']) ?></time> <?= e($STR['nf_press']) ?></p>
          <h2><a href="?page=notices&amp;n=<?= e($n['ref']) ?>"><?= e($n['title']) ?></a></h2>
          <p><?= e($n['body'][0]) ?></p>
        </div>
      </article>
<?php endforeach ?>
    </div>
    <div class="controls" hidden>
      <p class="counter" aria-hidden="true"><b>01</b> / <?= sprintf('%02d', count($featured)) ?></p>
      <div class="dots">
<?php foreach ($featured as $i => $n): ?>
        <button type="button" aria-label="<?= e(sprintf($STR['slide_of'], $i + 1, count($featured))) ?>: <?= e($n['title']) ?>"></button>
<?php endforeach ?>
      </div>
      <button type="button" class="motion key" data-play="<?= e($STR['play_motion']) ?>" hidden><?= icon('pause') ?><?= icon('play') ?><span><?= e($STR['pause_motion']) ?></span></button>
      <button type="button" class="key" data-step="-1" aria-label="<?= e($STR['previous']) ?>"><?= icon('chevron-left') ?></button>
      <button type="button" class="key" data-step="1" aria-label="<?= e($STR['next']) ?>"><?= icon('chevron-right') ?></button>
    </div>
    <p class="unseen" role="status"></p>
  </section>
</section>

<div class="board">
  <section>
    <h2><?= e($STR['rail_system_status']) ?></h2>
    <dl class="services" data-label="<?= e($STR['latency']) ?>">
<?php foreach ($services as $svc): ?>
      <div data-service="<?= e($svc['id']) ?>"><dt><?= e($svc['name']) ?></dt> <dd class="state <?= e($svc['status']) ?>"><?= e($STR['status_' . $svc['status']]) ?></dd></div>
<?php endforeach ?>
    </dl>
  </section>
  <section>
    <h2><?= e($STR['next_shuttles']) ?></h2>
    <ul class="departures" data-in="<?= e($STR['shuttle_in']) ?>" data-every="<?= e($STR['shuttle_every_n']) ?>">
<?php foreach ($shuttles as $s): ?>
      <li data-every="<?= e($s['every']) ?>" data-offset="<?= e($s['offset']) ?>" data-late="<?= e($s['late']) ?>"><span class="line <?= e($s['line']) ?>"></span><span><?= e($s['to']) ?></span> <b><?= e(sprintf($STR['shuttle_every_n'], $s['every'])) ?></b></li>
<?php endforeach ?>
    </ul>
  </section>
  <section>
    <h2><?= e($STR['today_menu']) ?></h2>
    <ul class="dishes">
<?php foreach ($dishes as $dish): ?>
      <li><?= e($dish) ?></li>
<?php endforeach ?>
    </ul>
  </section>
  <section>
    <h2><?= e($STR['rail_terminal_tip']) ?></h2>
    <p class="small"><?= e($tip) ?></p>
  </section>
</div>

<section class="sec">
  <header><h2><?= e($STR['system_notices']) ?></h2><a class="more" href="?page=notices"><?= e($STR['notices_all']) ?><?= icon('arrow-right') ?></a></header>
  <?= render('notice_list', compact('STR', 'notices')) ?>
</section>

<section class="sec">
  <header><h2><?= e($STR['side_followed']) ?></h2></header>
  <ul class="people">
<?php foreach ($followed as $rec): ?>
    <li><a href="?page=search&amp;case=<?= e($rec['case_ref']) ?>"><?= avatar($rec['name']) ?><strong><?= e($rec['name']) ?></strong> <span><?= e($rec['colony']) ?></span> <time datetime="<?= e($rec['changed']) ?>"><?= e($rec['changed']) ?></time></a></li>
<?php endforeach ?>
  </ul>
</section>

<section class="band">
  <?= photo('lake', '100vw') ?>
  <h2><?= e($STR['stats_heading']) ?></h2>
  <ul class="stats">
<?php foreach ($stats as [, $label, $number, $href]): ?>
    <li><a href="<?= e($href) ?>"><strong><?= e($number) ?></strong> <span><?= e($STR[$label]) ?></span></a></li>
<?php endforeach ?>
  </ul>
</section>

<section class="colonies">
  <div>
    <h2><?= e($STR['map_heading']) ?></h2>
    <p><?= e($STR['map_help']) ?></p>
  </div>
  <?= render('colonies', compact('STR', 'colonies')) ?>
</section>

<section class="sec">
  <header><h2><?= e($STR['news_heading']) ?></h2><a class="more" href="?page=notices"><?= e($STR['notices_all']) ?><?= icon('arrow-right') ?></a></header>
  <ul class="news">
<?php foreach ($news as $i => $n): ?>
    <li>
      <div>
        <time datetime="<?= e($n['date']) ?>"><?= e($n['date']) ?></time>
        <h3><a href="?page=notices&amp;n=<?= e($n['ref']) ?>"><?= e($n['title']) ?></a></h3>
        <p><?= e($n['body'][0]) ?></p>
      </div>
      <div class="zoom" data-photo="<?= e($n['ref']) ?>"><?= photo(array_key_first($n['photos']), $i ? '(width >= 48rem) 22rem, 100vw' : '(width >= 48rem) 64rem, 100vw') ?></div>
    </li>
<?php endforeach ?>
  </ul>
</section>

<section class="sec">
  <header><h2><?= e($STR['cams_heading']) ?></h2><a class="more" href="?page=services#cameras"><?= e($STR['cams_all']) ?><?= icon('arrow-right') ?></a></header>
  <?= render('cameras', compact('STR', 'cameras')) ?>
</section>

<section class="sec">
  <header><h2><?= e($STR['leaders_heading']) ?></h2></header>
  <ul class="leaders">
<?php foreach ($leaders as $i => $who): ?>
    <li>
      <div class="zoom"><img src="assets/photos/<?= $who['photo'] ?>-640.webp" width="640" height="800" alt="" loading="lazy"></div>
      <div>
<?php if ($i === 0): ?>
        <blockquote><?= e($STR['leader_quote']) ?></blockquote>
<?php endif ?>
        <h3><?= e($who['role']) ?></h3>
        <p><?= e($who['text']) ?></p>
<?php if ($i === 0): ?>
        <a class="more" href="?page=notices&amp;n=<?= e($news[0]['ref']) ?>"><?= e($STR['leader_link']) ?><?= icon('arrow-right') ?></a>
<?php else: ?>
        <a class="more" href="?page=services#ext-<?= e($who['ext']) ?>"><?= e(sprintf($STR['extension'], $who['ext'])) ?><?= icon('arrow-right') ?></a>
<?php endif ?>
      </div>
    </li>
<?php endforeach ?>
  </ul>
</section>

<section class="sites">
  <h2><?= e($STR['buildings_heading']) ?></h2>
  <ul class="buildings">
<?php foreach ($buildings as $b): ?>
    <li>
      <div class="zoom"><?= photo($b['photo'], '(width >= 48rem) 60rem, 170vw') ?></div>
      <h3><?= e($b['name']) ?></h3>
      <p><?= e($b['text']) ?></p>
      <p class="links"><?php foreach ($b['ext'] as $ext): ?><a href="?page=services#ext-<?= e($ext) ?>"><?= e($desks[$ext]) ?></a> <?php endforeach ?></p>
    </li>
<?php endforeach ?>
  </ul>
</section>

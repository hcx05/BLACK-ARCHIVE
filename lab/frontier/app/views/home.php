<section class="greet">
  <div>
    <h1 data-morning="<?= e($STR['good_morning']) ?>" data-afternoon="<?= e($STR['good_afternoon']) ?>" data-evening="<?= e($STR['good_evening']) ?>"><?= e($STR['account_name']) ?></h1>
    <p class="with-icon"><?= icon('cloud-snow') ?> <?= e($STR['weather']) ?></p>
  </div>
  <p class="pills">
    <a href="?page=search"><?= icon('folder-search') ?><?= e($STR['q_index']) ?></a>
    <a href="?page=notes#queue"><?= icon('ticket') ?><?= e($STR['quicklink_notes']) ?></a>
    <a href="?page=services#shuttles"><?= icon('bus') ?><?= e($STR['q_shuttles']) ?></a>
    <a href="?page=services#directory"><?= icon('contact') ?><?= e($STR['q_directory']) ?></a>
  </p>
</section>

<section class="card seal handover" id="handover">
  <h2><?= e($STR['handover_heading']) ?></h2>
  <p class="small"><?= e($STR['handover_from']) ?></p>
  <ul>
<?php foreach ($handover as $item): ?>
    <li><time><?= e($item['when']) ?></time> <p><?= e($item['text']) ?> <a href="<?= e($item['href']) ?>"><?= e($item['ref']) ?></a></p>
<?php if (isset($signed[$item['ref']])): ?>
      <p class="small"><?= icon('check') ?><?= e($STR['handover_signed']) ?> <time data-at="<?= e($signed[$item['ref']]) ?>"><?= e(substr(STATION_DATE, 5) . gmdate(' H:i', $signed[$item['ref']])) ?></time></p>
<?php else: ?>
      <form method="POST" action="?page=home"><button type="submit" class="chip" name="sign" value="<?= e($item['ref']) ?>" aria-label="<?= e($STR['handover_sign'] . ' ' . $item['ref']) ?>"><?= e($STR['handover_sign']) ?></button></form>
<?php endif ?>
    </li>
<?php endforeach ?>
  </ul>
</section>

<section class="hero" aria-roledescription="carousel" aria-label="<?= e($STR['hero_label']) ?>">
  <div class="track" tabindex="0" role="group" aria-label="<?= e($STR['hero_label']) ?>">
<?php foreach ($featured as $i => $n): ?>
    <article class="slide" role="group" aria-roledescription="<?= e($STR['slide']) ?>" aria-label="<?= e(sprintf($STR['slide_of'], $i + 1, count($featured))) ?>">
      <div class="frame" data-photo="<?= e($n['ref']) ?>"><?= photo(array_key_first($n['photos']), '(width >= 64rem) 75vw, 170vw', '', $i ? 'fetchpriority="low"' : 'fetchpriority="high"') ?></div>
      <div class="caption">
        <p class="small"><?= e($STR['nf_' . $n['from']]) ?> <time datetime="<?= e($n['date']) ?>"><?= e($n['date']) ?></time></p>
        <h2><a href="?page=notices&amp;n=<?= e($n['ref']) ?>"><?= e($n['title']) ?></a></h2>
        <p><?= e($n['body'][0]) ?></p>
        <span class="more" aria-hidden="true"><?= e($STR['read_more']) ?><?= icon('arrow-right') ?></span>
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
    <button type="button" class="motion round" data-play="<?= e($STR['play_motion']) ?>" hidden><?= icon('pause') ?><?= icon('play') ?><span><?= e($STR['pause_motion']) ?></span></button>
    <button type="button" class="round" data-step="-1" aria-label="<?= e($STR['previous']) ?>"><?= icon('chevron-left') ?></button>
    <button type="button" class="round" data-step="1" aria-label="<?= e($STR['next']) ?>"><?= icon('chevron-right') ?></button>
  </div>
  <p class="unseen" role="status"></p>
</section>

<section class="reveal">
  <div class="bar"><h2><?= e($STR['news_heading']) ?></h2><a class="more" href="?page=notices"><?= e($STR['notices_all']) ?><?= icon('arrow-right') ?></a></div>
  <ul class="news">
<?php foreach ($news as $i => $n): ?>
    <li<?= $i ? '' : ' class="eagle"' ?>>
      <div class="zoom" data-photo="<?= e($n['ref']) ?>"><?= photo(array_key_first($n['photos']), $i ? '(width >= 64rem) 28rem, 170vw' : '(width >= 64rem) 75vw, 170vw') ?></div>
      <div>
        <time datetime="<?= e($n['date']) ?>"><?= e($n['date']) ?></time>
        <h3><a href="?page=notices&amp;n=<?= e($n['ref']) ?>"><?= e($n['title']) ?></a></h3>
        <p><?= e($n['body'][0]) ?></p>
      </div>
    </li>
<?php endforeach ?>
  </ul>
</section>

<section class="band reveal">
  <?= photo('lake', '(width >= 64rem) 75vw, 170vw') ?>
  <h2><?= e($STR['stats_heading']) ?></h2>
  <ul class="stats">
<?php foreach ($stats as [$icon, $label, $number, $href]): ?>
    <li><a href="<?= e($href) ?>"><?= icon($icon) ?><strong><?= e($number) ?></strong> <span><?= e($STR[$label]) ?></span></a></li>
<?php endforeach ?>
  </ul>
</section>

<div class="columns">
  <div>
    <section class="card seal">
      <div class="bar"><h2><?= e($STR['system_notices']) ?></h2><a href="?page=notices"><?= e($STR['notices_all']) ?></a></div>
      <?= render('notice_list', compact('STR', 'notices')) ?>
    </section>
  </div>
  <aside>
    <section class="card eagle teal">
      <h2><?= e($STR['side_followed']) ?></h2>
      <ul class="people">
<?php foreach ($followed as $rec): ?>
        <li><a href="?page=search&amp;case=<?= e($rec['case_ref']) ?>"><?= avatar($rec['name']) ?><span><strong><?= e($rec['name']) ?></strong> <?= e($rec['colony']) ?></span><time datetime="<?= e($rec['changed']) ?>"><?= e(substr($rec['changed'], 5)) ?></time></a></li>
<?php endforeach ?>
      </ul>
    </section>
    <section class="card weave">
      <h2><?= e($STR['rail_system_status']) ?></h2>
      <dl class="services" data-label="<?= e($STR['latency']) ?>">
<?php foreach ($services as $svc): ?>
        <div data-service="<?= e($svc['id']) ?>"><dt><?= e($svc['name']) ?></dt> <dd class="state <?= e($svc['status']) ?>"><?= e($STR['status_' . $svc['status']]) ?></dd></div>
<?php endforeach ?>
      </dl>
    </section>
  </aside>
</div>

<section class="reveal">
  <h2><?= e($STR['leaders_heading']) ?></h2>
  <ul class="leaders">
<?php foreach ($leaders as $i => $who): ?>
    <li<?= $i ? '' : ' class="laurel"' ?>>
      <div class="zoom"><img src="assets/photos/<?= $who['photo'] ?>-640.webp" width="640" height="800" alt="" loading="lazy"></div>
      <div>
        <h3><?= e($who['role']) ?></h3>
        <p><?= e($who['text']) ?></p>
<?php if ($i === 0): ?>
        <blockquote><?= e($STR['leader_quote']) ?></blockquote>
        <a class="more" href="?page=notices&amp;n=<?= e($news[0]['ref']) ?>"><?= e($STR['leader_link']) ?><?= icon('arrow-right') ?></a>
<?php else: ?>
        <a class="more" href="?page=services#ext-<?= e($who['ext']) ?>"><?= e(sprintf($STR['extension'], $who['ext'])) ?><?= icon('arrow-right') ?></a>
<?php endif ?>
      </div>
    </li>
<?php endforeach ?>
  </ul>
</section>

<div class="columns">
  <div>
    <section class="card colonies">
      <div>
        <h2><?= e($STR['map_heading']) ?></h2>
        <p><?= e($STR['map_help']) ?></p>
      </div>
      <?= render('colonies', compact('STR', 'colonies')) ?>
    </section>
    <section class="card slate">
      <div class="bar"><h2><?= e($STR['cams_heading']) ?></h2><a href="?page=services#cameras"><?= e($STR['cams_all']) ?></a></div>
      <?= render('cameras', compact('STR', 'cameras')) ?>
    </section>
  </div>
  <aside>
    <section class="card routes">
      <div class="bar"><h2><?= e($STR['next_shuttles']) ?></h2></div>
      <ul class="departures" data-in="<?= e($STR['shuttle_in']) ?>" data-every="<?= e($STR['shuttle_every_n']) ?>">
<?php foreach ($shuttles as $s): ?>
        <li data-every="<?= e($s['every']) ?>" data-offset="<?= e($s['offset']) ?>" data-late="<?= e($s['late']) ?>"><span class="line <?= e($s['line']) ?>"></span><span><?= e($s['to']) ?></span> <b><?= e(sprintf($STR['shuttle_every_n'], $s['every'])) ?></b></li>
<?php endforeach ?>
      </ul>
    </section>
    <section class="card meal">
      <h2><?= e($STR['today_menu']) ?></h2>
      <ul class="dishes">
<?php foreach ($dishes as $dish): ?>
        <li><?= icon('utensils') ?><?= e($dish) ?></li>
<?php endforeach ?>
      </ul>
    </section>
    <section class="card tip rosette">
      <h2 class="with-icon"><?= icon('circle-help') ?> <?= e($STR['rail_terminal_tip']) ?></h2>
      <p><?= e($tip) ?></p>
    </section>
  </aside>
</div>

<section class="reveal">
  <h2><?= e($STR['buildings_heading']) ?></h2>
  <ul class="buildings">
<?php foreach ($buildings as $b): ?>
    <li class="zoom">
      <?= photo($b['photo'], '(width >= 64rem) 28rem, 170vw') . "\n" ?>
      <div>
        <h3><?= e($b['name']) ?></h3>
        <p><?= e($b['text']) ?></p>
        <p class="pills"><?php foreach ($b['ext'] as $ext): ?><a href="?page=services#ext-<?= e($ext) ?>"><?= e($desks[$ext]) ?></a><?php endforeach ?></p>
      </div>
    </li>
<?php endforeach ?>
  </ul>
</section>

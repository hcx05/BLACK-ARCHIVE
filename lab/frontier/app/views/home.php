<section class="banner">
  <video src="assets/ui/elysium_city.webm" poster="assets/ui/elysium_city.webp" width="1600" height="560" autoplay muted loop playsinline aria-hidden="true"></video>
  <div>
    <h1 data-morning="<?= e($STR['good_morning']) ?>" data-afternoon="<?= e($STR['good_afternoon']) ?>" data-evening="<?= e($STR['good_evening']) ?>"><?= e($STR['account_name']) ?></h1>
    <p class="with-icon"><?= icon('cloud-snow') ?> <?= e($STR['weather']) ?></p>
    <p class="pills">
      <a href="?page=search"><?= icon('folder-search') ?><?= e($STR['q_index']) ?></a>
      <a href="?page=notes#queue"><?= icon('ticket') ?><?= e($STR['quicklink_notes']) ?></a>
      <a href="?page=services#shuttles"><?= icon('bus') ?><?= e($STR['q_shuttles']) ?></a>
      <a href="?page=services#directory"><?= icon('contact') ?><?= e($STR['q_directory']) ?></a>
    </p>
  </div>
  <button type="button" class="motion chip" data-play="<?= e($STR['play_motion']) ?>" hidden><?= icon('pause') ?><span><?= e($STR['pause_motion']) ?></span></button>
</section>

<ul class="stats">
<?php foreach ($stats as [$icon, $label, $number, $href]): ?>
  <li><a href="<?= e($href) ?>"><span class="tile"><?= icon($icon) ?></span><strong><?= e($number) ?></strong> <span><?= e($STR[$label]) ?></span></a></li>
<?php endforeach ?>
</ul>

<div class="columns">
  <div>
    <section class="card">
      <div class="bar"><h2><?= e($STR['system_notices']) ?></h2><a href="?page=notices"><?= e($STR['notices_all']) ?></a></div>
      <?= render('notice_list', compact('STR', 'notices')) ?>
    </section>
    <section class="card colonies">
      <div>
        <h2><?= e($STR['map_heading']) ?></h2>
        <p><?= e($STR['map_help']) ?></p>
      </div>
      <?= render('colonies', compact('STR', 'colonies')) ?>
    </section>
    <section class="card">
      <div class="bar"><h2><?= e($STR['cams_heading']) ?></h2><a href="?page=services#cameras"><?= e($STR['cams_all']) ?></a></div>
      <?= render('cameras', compact('STR', 'cameras')) ?>
    </section>
  </div>
  <aside>
    <section class="card">
      <h2><?= e($STR['side_followed']) ?></h2>
      <ul class="people">
<?php foreach ($followed as $rec): ?>
        <li><a href="?page=search&amp;case=<?= e($rec['case_ref']) ?>"><?= avatar($rec['name']) ?><span><strong><?= e($rec['name']) ?></strong> <?= e($rec['colony']) ?></span><time datetime="<?= e($rec['changed']) ?>"><?= e(substr($rec['changed'], 5)) ?></time></a></li>
<?php endforeach ?>
      </ul>
    </section>
    <section class="card">
      <h2><?= e($STR['rail_system_status']) ?></h2>
      <dl class="services" data-label="<?= e($STR['latency']) ?>">
<?php foreach ($services as $svc): ?>
        <div data-latency="<?= e($svc['base']) ?>"><dt><?= e($svc['name']) ?></dt> <dd class="state <?= e($svc['status']) ?>"><?= e($STR['status_' . $svc['status']]) ?></dd></div>
<?php endforeach ?>
      </dl>
    </section>
    <section class="card">
      <div class="bar"><h2><?= e($STR['next_shuttles']) ?></h2></div>
      <ul class="departures" data-in="<?= e($STR['shuttle_in']) ?>" data-every="<?= e($STR['shuttle_every_n']) ?>">
<?php foreach ($shuttles as $s): ?>
        <li data-every="<?= e($s['every']) ?>" data-offset="<?= e($s['offset']) ?>" data-late="<?= e($s['late']) ?>"><span class="line <?= e($s['line']) ?>"></span><span><?= e($s['to']) ?></span> <b><?= e(sprintf($STR['shuttle_every_n'], $s['every'])) ?></b></li>
<?php endforeach ?>
      </ul>
    </section>
    <section class="card">
      <h2><?= e($STR['today_menu']) ?></h2>
      <ul class="dishes">
<?php foreach ($dishes as $dish): ?>
        <li><?= icon('utensils') ?><?= e($dish) ?></li>
<?php endforeach ?>
      </ul>
    </section>
    <section class="card tip">
      <h2 class="with-icon"><?= icon('circle-help') ?> <?= e($STR['rail_terminal_tip']) ?></h2>
      <p><?= e($tip) ?></p>
    </section>
  </aside>
</div>

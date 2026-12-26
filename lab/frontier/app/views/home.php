<section class="lookup">
  <video src="assets/ui/elysium_city.webm" poster="assets/ui/elysium_city.webp" width="1600" height="560" autoplay muted loop playsinline aria-hidden="true"></video>
  <div>
    <h1><?= e($STR['quicklink_search']) ?></h1>
    <p><?= e($STR['search_intro']) ?></p>
    <?= render('search_form', array('STR' => $STR, 'query' => '')) ?>
  </div>
  <button type="button" class="motion" data-play="<?= e($STR['play_motion']) ?>" hidden><?= e($STR['pause_motion']) ?></button>
</section>
<section class="colonies">
  <div>
    <h2><?= e($STR['map_heading']) ?></h2>
    <p><?= e($STR['map_help']) ?></p>
  </div>
  <?= render('colonies', compact('STR', 'colonies')) ?>
</section>
<div class="columns">
  <section>
    <h2><?= e($STR['system_notices']) ?></h2>
    <fieldset class="chips">
      <legend><?= e($STR['notice_filter']) ?></legend>
<?php foreach (array('all', 'facilities', 'systems', 'hr', 'security', 'records') as $from): ?>
      <label><input type="radio" name="from" value="<?= $from ?>"<?= $from === 'all' ? ' checked' : '' ?>><?= e($STR["nf_$from"]) ?></label>
<?php endforeach ?>
    </fieldset>
    <ul class="notices">
<?php foreach ($notices as $n): ?>
      <li data-from="<?= e($n['from']) ?>"><time datetime="<?= e($n['date']) ?>"><?= e($n['date']) ?></time> <p><?= e($n['text']) ?></p></li>
<?php endforeach ?>
    </ul>
  </section>
  <aside>
    <section>
      <h2><?= e($STR['stats_heading']) ?></h2>
      <dl class="figures">
<?php foreach ($stats as $label => $number): ?>
        <div><dt><?= e($label) ?></dt> <dd><?= e($number) ?></dd></div>
<?php endforeach ?>
      </dl>
    </section>
    <section>
      <h2><?= e($STR['rail_system_status']) ?></h2>
      <dl class="figures services" data-label="<?= e($STR['latency']) ?>">
<?php foreach ($services as $svc): ?>
        <div data-latency="<?= e($svc['base']) ?>"><dt><?= e($svc['name']) ?></dt> <dd class="<?= e($svc['status']) ?>"><?= e($STR['status_' . $svc['status']]) ?></dd></div>
<?php endforeach ?>
      </dl>
    </section>
    <section>
      <h2><?= e($STR['quick_links']) ?></h2>
      <ul class="links">
        <li><a href="?page=search"><?= e($STR['quicklink_search']) ?></a></li>
        <li><a href="?page=notes"><?= e($STR['quicklink_notes']) ?></a></li>
        <li><a href="<?= e($webmail_url) ?>"><?= e($STR['quicklink_webmail']) ?></a></li>
      </ul>
    </section>
    <section>
      <h2><?= e($STR['rail_terminal_tip']) ?></h2>
      <p><?= e($tip) ?></p>
    </section>
  </aside>
</div>
<section class="cameras">
  <h2><?= e($STR['cams_heading']) ?></h2>
  <?= render('cameras', compact('STR', 'cameras')) ?>
  <p><a href="?page=services"><?= e($STR['cams_all']) ?></a></p>
</section>

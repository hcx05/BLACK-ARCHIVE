<section class="lookup">
  <img src="assets/ui/elysium_city.webp" width="1800" height="560" alt="">
  <div>
    <h1><?= e($STR['quicklink_search']) ?></h1>
    <p><?= e($STR['search_intro']) ?></p>
    <?= render('search_form', array('STR' => $STR, 'query' => '')) ?>
  </div>
</section>
<div class="columns">
  <section>
    <h2><?= e($STR['system_notices']) ?></h2>
    <ul class="notices">
<?php foreach ($notices as $date => $text): ?>
      <li><time datetime="<?= e($date) ?>"><?= e($date) ?></time> <p><?= e($text) ?></p></li>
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
      <dl class="figures">
<?php foreach ($services as $svc): ?>
        <div><dt><?= e($svc['name']) ?></dt> <dd class="<?= e($svc['status']) ?>"><?= e($STR['status_' . $svc['status']]) ?></dd></div>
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

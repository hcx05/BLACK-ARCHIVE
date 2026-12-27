<p><?= e($STR['services_intro']) ?></p>
<section class="card slate" id="cameras">
  <div class="bar"><h2><?= e($STR['cams_heading']) ?></h2><button type="button" class="motion chip" data-play="<?= e($STR['play_motion']) ?>" hidden><?= icon('pause') ?><span><?= e($STR['pause_motion']) ?></span></button></div>
  <?= render('cameras', compact('STR', 'cameras')) ?>
</section>
<section class="card routes" id="shuttles">
  <h2><?= e($STR['shuttle_heading']) ?></h2>
  <table class="results shuttles" data-in="<?= e($STR['shuttle_in']) ?>" data-boarding="<?= e($STR['shuttle_boarding']) ?>" data-ontime="<?= e($STR['shuttle_ontime']) ?>" data-late="<?= e($STR['shuttle_late']) ?>">
    <thead>
      <tr><?php foreach (array('route', 'to', 'bay', 'every') as $c): ?><th scope="col"><?= e($STR["shuttle_$c"]) ?></th><?php endforeach ?><th scope="col" class="live" hidden><?= e($STR['shuttle_next']) ?></th><th scope="col" class="live" hidden><?= e($STR['shuttle_status']) ?></th></tr>
    </thead>
    <tbody>
<?php foreach ($shuttles as $s): ?>
      <tr data-every="<?= e($s['every']) ?>" data-offset="<?= e($s['offset']) ?>" data-late="<?= e($s['late']) ?>">
        <th scope="row"><span class="line <?= e($s['line']) ?>"></span><?= e($s['route']) ?></th>
        <td data-label="<?= e($STR['shuttle_to']) ?>"><?= e($s['to']) ?></td>
        <td data-label="<?= e($STR['shuttle_bay']) ?>"><?= e($s['bay']) ?></td>
        <td data-label="<?= e($STR['shuttle_every']) ?>"><?= e(sprintf($STR['shuttle_every_n'], $s['every'])) ?></td>
        <td data-label="<?= e($STR['shuttle_next']) ?>" class="live next" hidden></td>
        <td data-label="<?= e($STR['shuttle_status']) ?>" class="live" hidden><span></span></td>
      </tr>
<?php endforeach ?>
    </tbody>
  </table>
</section>
<div class="columns">
  <section class="card eagle teal" id="directory">
    <h2><?= e($STR['dir_heading']) ?></h2>
    <search class="inline" hidden>
      <label for="dir"><?= e($STR['dir_filter']) ?></label>
      <input type="search" id="dir" autocomplete="off">
    </search>
    <table class="results directory">
      <thead><tr><?php foreach (array('field_name_dept', 'dir_ext', 'dir_where', 'dir_hours') as $c): ?><th scope="col"><?= e($STR[$c]) ?></th><?php endforeach ?></tr></thead>
      <tbody>
<?php foreach ($directory as $d): ?>
        <tr id="ext-<?= e($d['ext']) ?>"><th scope="row"><?= e($d['name']) ?><?php if (isset($d['about'])): ?> <small><?= e($d['about']) ?></small><?php endif ?></th><td data-label="<?= e($STR['dir_ext']) ?>"><?= e($d['ext']) ?></td><td data-label="<?= e($STR['dir_where']) ?>"><?= e($d['where']) ?></td><td data-label="<?= e($STR['dir_hours']) ?>"><?= e($d['hours']) ?></td></tr>
<?php endforeach ?>
      </tbody>
    </table>
    <p class="empty" id="dir-none" hidden><?= e($STR['dir_none']) ?></p>
  </section>
  <section class="card meal" id="cafeteria">
    <h2><?= e($STR['menu_heading']) ?></h2>
    <div class="folds">
<?php $i = 0; foreach ($menu as $day => $dishes): ?>
      <details name="menu"<?= $i++ === STATION_WEEKDAY ? ' open' : '' ?>>
        <summary><span><?= e($day) ?></span><?= icon('chevron-down') ?></summary>
        <ul>
<?php foreach ($dishes as $dish): ?>
          <li><?= e($dish) ?></li>
<?php endforeach ?>
        </ul>
      </details>
<?php endforeach ?>
    </div>
  </section>
</div>

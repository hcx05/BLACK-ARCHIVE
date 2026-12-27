<nav class="jump" aria-label="<?= e($STR['foot_services']) ?>">
  <p><?= e($STR['services_intro']) ?></p>
  <ul>
<?php foreach (array('cameras' => array('cctv', 'cams_heading'), 'shuttles' => array('bus', 'shuttle_heading'), 'directory' => array('contact', 'dir_heading'), 'cafeteria' => array('utensils', 'menu_heading')) as $id => [$icon, $label]): ?>
    <li><a href="#<?= $id ?>"><?= icon($icon) ?><?= e($STR[$label]) ?></a></li>
<?php endforeach ?>
  </ul>
</nav>
<section class="sec" id="cameras">
  <header><h2><?= e($STR['cams_heading']) ?></h2><button type="button" class="motion plain" data-play="<?= e($STR['play_motion']) ?>" hidden><?= icon('pause') ?><span><?= e($STR['pause_motion']) ?></span></button></header>
  <?= render('cameras', compact('STR', 'cameras')) ?>
</section>
<section class="sec" id="shuttles">
  <header><h2><?= e($STR['shuttle_heading']) ?></h2></header>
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
        <td data-label="<?= e($STR['shuttle_status']) ?>" class="live" hidden></td>
      </tr>
<?php endforeach ?>
    </tbody>
  </table>
</section>
<section class="sec" id="directory">
  <header>
    <h2><?= e($STR['dir_heading']) ?></h2>
    <search class="stacked" hidden>
      <label for="dir"><?= e($STR['dir_filter']) ?></label>
      <input type="search" id="dir" autocomplete="off">
    </search>
  </header>
  <div>
    <table class="results directory">
      <thead><tr><?php foreach (array('field_name_dept', 'dir_ext', 'dir_where', 'dir_hours') as $c): ?><th scope="col"><?= e($STR[$c]) ?></th><?php endforeach ?></tr></thead>
      <tbody>
<?php foreach ($directory as $d): ?>
        <tr id="ext-<?= e($d['ext']) ?>"><th scope="row"><?= e($d['name']) ?></th><td data-label="<?= e($STR['dir_ext']) ?>"><?= e($d['ext']) ?></td><td data-label="<?= e($STR['dir_where']) ?>"><?= e($d['where']) ?></td><td data-label="<?= e($STR['dir_hours']) ?>"><?= e($d['hours']) ?></td></tr>
<?php endforeach ?>
      </tbody>
    </table>
    <p class="empty" id="dir-none" hidden><?= e($STR['dir_none']) ?></p>
  </div>
</section>
<section class="sec" id="cafeteria">
  <header><h2><?= e($STR['menu_heading']) ?></h2></header>
  <ul class="week">
<?php $i = 0; foreach ($menu as $day => $dishes): ?>
    <li<?= $i++ === STATION_WEEKDAY ? ' aria-current="date"' : '' ?>>
      <h3><?= e($day) ?></h3>
      <ul class="dishes">
<?php foreach ($dishes as $dish): ?>
        <li><?= e($dish) ?></li>
<?php endforeach ?>
      </ul>
    </li>
<?php endforeach ?>
  </ul>
</section>

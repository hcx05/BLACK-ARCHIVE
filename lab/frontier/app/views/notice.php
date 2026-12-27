<article class="card letter <?= isset($n['photos']) ? 'seal' : 'eagle' ?>">
<?php if (isset($n['photos'])): $lead = array_key_first($n['photos']) ?>
  <figure class="lead">
    <a class="zoom" href="assets/photos/<?= $lead ?>-1920.webp" data-photo="<?= e($n['ref']) ?>" title="<?= e($STR['photo_enlarge']) ?>"><?= photo($lead, '(width >= 64rem) 64rem, 100vw', $n['photos'][$lead], 'fetchpriority="high"') ?></a>
    <figcaption><?= e($n['photos'][$lead]) ?> <small><?= e($n['credit'] ?? $STR['photo_credit']) ?></small></figcaption>
  </figure>
<?php endif ?>
  <dl class="fields">
    <div><dt><?= e($STR['notice_ref']) ?></dt> <dd><?= e($n['ref']) ?></dd></div>
    <div><dt><?= e($STR['notice_date']) ?></dt> <dd><?= e($n['date']) ?></dd></div>
    <div><dt><?= e($STR['notice_from']) ?></dt> <dd><?= e($STR['nf_' . $n['from']]) ?></dd></div>
    <div><dt><?= e($STR['notice_for']) ?></dt> <dd><?= e($n['for']) ?></dd></div>
  </dl>
<?php foreach ($n['body'] as $paragraph): ?>
  <p><?= e($paragraph) ?></p>
<?php endforeach ?>
<?php if (count($n['photos'] ?? array()) > 1): ?>
  <ul class="album">
<?php foreach (array_slice($n['photos'], 1) as $name => $caption): ?>
    <li><figure><a class="zoom" href="assets/photos/<?= $name ?>-1920.webp" title="<?= e($STR['photo_enlarge']) ?>"><?= photo($name, '(width >= 64rem) 30rem, 100vw', $caption) ?></a><figcaption><?= e($caption) ?></figcaption></figure></li>
<?php endforeach ?>
  </ul>
<?php endif ?>
  <p class="small"><?= e($STR['notice_foot']) ?> <a href="?page=notices#past"><?= e($STR['past_heading']) ?></a></p>
</article>
<?php if (isset($n['photos'])): ?>
<dialog class="viewer" id="viewer" closedby="any" aria-label="<?= e($n['title']) ?>">
  <img src="data:," width="1920" height="800" alt="">
  <p aria-live="polite"><b></b> <span></span></p>
  <form method="dialog"><button class="round" aria-label="<?= e($STR['close']) ?>"><?= icon('x') ?></button></form>
  <button type="button" class="round" data-step="-1" aria-label="<?= e($STR['previous']) ?>"><?= icon('chevron-left') ?></button>
  <button type="button" class="round" data-step="1" aria-label="<?= e($STR['next']) ?>"><?= icon('chevron-right') ?></button>
</dialog>
<?php endif ?>
<p class="pills spread">
<?php foreach (array('newer' => $newer, 'older' => $older) as $way => $other): if ($other): ?>
  <a href="?page=notices&amp;n=<?= e($other['ref']) ?>"><?= e($STR["notice_$way"]) ?>: <?= e($other['title']) ?></a>
<?php endif; endforeach ?>
</p>

<article class="card letter">
  <dl class="fields">
    <div><dt><?= e($STR['notice_ref']) ?></dt> <dd><?= e($n['ref']) ?></dd></div>
    <div><dt><?= e($STR['notice_date']) ?></dt> <dd><?= e($n['date']) ?></dd></div>
    <div><dt><?= e($STR['notice_from']) ?></dt> <dd><?= e($STR['nf_' . $n['from']]) ?></dd></div>
    <div><dt><?= e($STR['notice_for']) ?></dt> <dd><?= e($n['for']) ?></dd></div>
  </dl>
<?php foreach ($n['body'] as $paragraph): ?>
  <p><?= e($paragraph) ?></p>
<?php endforeach ?>
  <p class="small"><?= e($STR['notice_foot']) ?></p>
</article>
<p class="pills spread">
<?php foreach (array('newer' => $newer, 'older' => $older) as $way => $other): if ($other): ?>
  <a href="?page=notices&amp;n=<?= e($other['ref']) ?>"><?= e($STR["notice_$way"]) ?>: <?= e($other['title']) ?></a>
<?php endif; endforeach ?>
</p>

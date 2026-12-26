<ul class="notices">
<?php foreach ($notices as $n): ?>
  <li data-from="<?= e($n['from']) ?>">
    <span class="tile <?= e($n['from']) ?>"><?= icon(TEAM_ICONS[$n['from']]) ?></span>
    <div>
      <h3><a href="?page=notices&amp;n=<?= e($n['ref']) ?>"><?= e($n['title']) ?></a></h3>
      <p><?= e($n['body'][0]) ?></p>
    </div>
<?php if (isset($n['photos'])): ?>
    <span class="thumb" data-photo="<?= e($n['ref']) ?>"><?= photo(array_key_first($n['photos']), '9rem') ?></span>
<?php endif ?>
    <p class="meta"><?php if (isset($n['pinned'])): ?><span class="badge"><?= icon('pin') ?><?= e($STR['pinned']) ?></span> <?php endif ?><time datetime="<?= e($n['date']) ?>"><?= e($n['date']) ?></time></p>
  </li>
<?php endforeach ?>
</ul>

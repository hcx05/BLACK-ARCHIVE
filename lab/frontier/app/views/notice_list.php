<ul class="notices">
<?php foreach ($notices as $n): ?>
  <li data-from="<?= e($n['from']) ?>">
    <p class="meta"><time datetime="<?= e($n['date']) ?>"><?= e($n['date']) ?></time> <span class="team <?= e($n['from']) ?>"><?= icon(TEAM_ICONS[$n['from']]) ?><?= e($STR['nf_' . $n['from']]) ?></span></p>
    <div>
      <h3><a href="?page=notices&amp;n=<?= e($n['ref']) ?>"><?= e($n['title']) ?></a><?php if (isset($n['pinned'])): ?> <span class="badge"><?= icon('pin') ?><?= e($STR['pinned']) ?></span><?php endif ?></h3>
      <p><?= e($n['body'][0]) ?></p>
    </div>
<?php if (isset($n['photos'])): ?>
    <span class="thumb" data-photo="<?= e($n['ref']) ?>"><?= photo(array_key_first($n['photos']), '12rem') ?></span>
<?php endif ?>
  </li>
<?php endforeach ?>
</ul>

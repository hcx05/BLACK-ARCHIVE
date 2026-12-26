<ul class="chart">
<?php foreach ($colonies as $colony => $count): ?>
  <li><a href="?page=search&amp;q=<?= e(urlencode($colony)) ?>"><?= e($colony) ?> <span><?= e($count) ?> <?= e($STR[$count === 1 ? 'map_case' : 'map_cases']) ?></span></a></li>
<?php endforeach ?>
</ul>

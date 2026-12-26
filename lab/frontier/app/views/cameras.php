<div class="feeds">
<?php foreach ($cameras as $cam): ?>
  <figure class="feed<?= $cam['file'] === '' ? ' down' : '' ?>">
<?php if ($cam['file'] !== ''): ?>
    <video src="assets/ui/<?= e($cam['file']) ?>.webm" poster="assets/ui/<?= e($cam['file']) ?>.webp" width="640" height="360" autoplay muted loop playsinline loading="lazy" preload="none" aria-label="<?= e($cam['name']) ?>"></video>
    <button type="button" class="enlarge round" hidden aria-label="<?= e($STR['cam_enlarge']) ?>" title="<?= e($STR['cam_enlarge']) ?>"><?= icon('maximize') ?></button>
<?php else: ?>
    <canvas width="160" height="90" aria-hidden="true"></canvas>
    <p><?= e($STR['cam_offline']) ?></p>
<?php endif ?>
    <figcaption><span><?= e($STR['cam']) ?> <?= e($cam['no']) ?>, <?= e($cam['name']) ?></span> <time></time></figcaption>
  </figure>
<?php endforeach ?>
</div>

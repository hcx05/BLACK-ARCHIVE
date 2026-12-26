<article class="record">
  <dl class="fields">
<?php foreach (array('field_case_ref' => 'case_ref', 'field_colony' => 'colony', 'field_status' => 'status', 'field_transfer_ref' => 'transfer_ref') as $label => $key): ?>
<?php if (isset($rec[$key])): ?>
    <div><dt><?= e($STR[$label]) ?></dt> <dd><?= e($rec[$key]) ?></dd></div>
<?php endif ?>
<?php endforeach ?>
  </dl>
  <figure>
    <div class="scan">
      <a href="assets/<?= e($rec['image']) ?>"><img src="assets/<?= e($rec['image']) ?>" width="560" height="620" alt="<?= e($STR['file_card']) ?>"></a>
    </div>
    <figcaption><?= e($STR['file_card']) ?></figcaption>
    <button type="button" id="reread" data-ref="<?= e($rec['case_ref']) ?>" data-reading="<?= e($STR['scan_reading']) ?>" data-failed="<?= e($STR['scan_failed']) ?>" hidden><?= e($STR['scan_reread']) ?></button>
    <p id="reread-state" role="status"></p>
  </figure>
</article>

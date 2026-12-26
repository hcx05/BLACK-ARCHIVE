<article class="record">
  <dl class="fields">
<?php foreach (array('field_case_ref' => 'case_ref', 'field_colony' => 'colony', 'field_status' => 'status', 'field_transfer_ref' => 'transfer_ref') as $label => $key): ?>
<?php if (isset($rec[$key])): ?>
    <div><dt><?= e($STR[$label]) ?></dt> <dd><?= e($rec[$key]) ?></dd></div>
<?php endif ?>
<?php endforeach ?>
  </dl>
  <figure>
    <a href="assets/<?= e($rec['image']) ?>"><img src="assets/<?= e($rec['image']) ?>" width="560" height="620" alt="<?= e($STR['file_card']) ?>"></a>
    <figcaption><?= e($STR['file_card']) ?></figcaption>
  </figure>
</article>

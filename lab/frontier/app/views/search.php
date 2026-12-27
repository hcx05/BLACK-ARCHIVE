<section class="card seal">
  <p><?= e($STR['search_intro']) ?></p>
  <?= render('search_form', compact('STR', 'query')) ?>
</section>
<?php if ($missing !== ''): ?>
<p class="card message" role="status"><?= e(sprintf($STR['case_missing'], $missing)) ?></p>
<?php endif ?>
<?php if ($query === '' && $listed === null): ?>
<section class="card colonies">
  <div>
    <h2><?= e($STR['browse']) ?></h2>
    <p><?= e($STR['map_help']) ?></p>
  </div>
  <?= render('colonies', compact('STR', 'colonies')) ?>
</section>
<?php elseif (!$hits): ?>
<p class="card nothing rosette"><?= icon('folder-search') ?><?= e($STR['search_no_results']) ?> <span><?= e($STR['search_elsewhere']) ?> <a href="?page=notices"><?= e($STR['notices_all']) ?></a> <a href="?page=notes"><?= e($STR['quicklink_notes']) ?></a></span></p>
<?php else:
    // The transfer reference is blank on almost every case, so its column
    // only appears when something in the result set carries one.
    $columns = array('field_case_ref' => 'case_ref', 'field_colony' => 'colony', 'field_status' => 'status');
    if ($listed !== null) {
        $columns['case_changed'] = 'changed';
    } elseif (array_filter($hits, fn($rec) => isset($rec['transfer_ref']))) {
        $columns['field_transfer_ref'] = 'transfer_ref';
    } ?>
<div class="card eagle">
<table class="results sortable" data-sort="<?= e($STR['sort']) ?>">
  <caption><?php if ($listed !== null): ?><b><?= e($STR[$listed]) ?></b><?php else: ?><?= e($STR['search_results_for']) ?> <b><?= e($query) ?></b><?php endif ?> (<?= count($hits) ?>)</caption>
  <thead>
    <tr><th scope="col"><?= e($STR['field_name']) ?></th><?php foreach ($columns as $label => $key): ?><th scope="col"><?= e($STR[$label]) ?></th><?php endforeach ?></tr>
  </thead>
  <tbody>
<?php foreach ($hits as $rec): ?>
    <tr>
      <th scope="row"><a class="person" href="?page=search&amp;case=<?= e(urlencode($rec['case_ref'])) ?>"><?= avatar($rec['name']) ?><span><?= e($rec['name']) ?></span></a></th>
<?php foreach ($columns as $label => $key): ?>
      <td data-label="<?= e($STR[$label]) ?>"><?php if ($key === 'status'): ?><span class="state <?= e($rec['state']) ?>"><?= e($rec['status']) ?></span><?php else: ?><?= e($rec[$key] ?? '') ?><?php endif ?></td>
<?php endforeach ?>
    </tr>
<?php endforeach ?>
  </tbody>
</table>
</div>
<?php endif ?>

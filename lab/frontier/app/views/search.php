<p><?= e($STR['search_intro']) ?></p>
<?= render('search_form', compact('STR', 'query')) ?>
<?php if ($query !== '' && !$hits): ?>
<p class="empty"><?= e($STR['search_no_results']) ?></p>
<?php elseif ($hits):
    // The transfer reference is blank on almost every case, so its column
    // only appears when something in the result set carries one.
    $columns = array('field_case_ref' => 'case_ref', 'field_colony' => 'colony', 'field_status' => 'status');
    if (array_filter($hits, fn($rec) => isset($rec['transfer_ref']))) {
        $columns['field_transfer_ref'] = 'transfer_ref';
    } ?>
<table class="results">
  <caption><?= e($STR['search_results_for']) ?> <b><?= e($query) ?></b> (<?= count($hits) ?>)</caption>
  <thead>
    <tr><th scope="col"><?= e($STR['field_name']) ?></th><?php foreach ($columns as $label => $key): ?><th scope="col"><?= e($STR[$label]) ?></th><?php endforeach ?></tr>
  </thead>
  <tbody>
<?php foreach ($hits as $rec): ?>
    <tr>
      <th scope="row"><a href="?page=search&amp;case=<?= e(urlencode($rec['case_ref'])) ?>"><?= e($rec['name']) ?></a></th>
<?php foreach ($columns as $label => $key): ?>
      <td data-label="<?= e($STR[$label]) ?>"><?= e($rec[$key] ?? '') ?></td>
<?php endforeach ?>
    </tr>
<?php endforeach ?>
  </tbody>
</table>
<?php endif ?>

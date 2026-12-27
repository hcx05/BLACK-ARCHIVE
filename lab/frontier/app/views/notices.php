<?php if ($missing !== ''): ?>
<p class="card message" role="status"><?= e(sprintf($STR['notice_missing'], $missing)) ?></p>
<?php endif ?>
<section class="card seal">
  <fieldset class="chips">
    <legend><?= e($STR['notice_filter']) ?></legend>
<?php foreach (array('all', 'facilities', 'systems', 'hr', 'security', 'records', 'medical', 'press') as $from): ?>
    <label><input type="radio" name="from" value="<?= $from ?>"<?= $from === 'all' ? ' checked' : '' ?>><?= e($STR["nf_$from"]) ?></label>
<?php endforeach ?>
  </fieldset>
  <?= render('notice_list', compact('STR', 'notices')) ?>
  <h2 id="past"><?= e($STR['past_heading']) ?></h2>
  <p class="small"><?= e($STR['past_note']) ?></p>
  <?= render('notice_list', array('STR' => $STR, 'notices' => $past)) ?>
</section>

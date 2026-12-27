<section class="sec">
<p class="aside"><?= e($STR['upload_intro']) ?></p>
<div>
<?php if ($error !== null): ?>
<p class="message error" role="alert"><?= e($error) ?></p>
<?php elseif ($indexed !== null): ?>
<p class="message success" role="status"><?= e($STR['upload_indexed']) ?> <a href="/uploads/<?= e(rawurlencode($indexed)) ?>"><?= e($indexed) ?></a></p>
<?php endif ?>
<form method="POST" enctype="multipart/form-data" class="stacked">
  <label for="file"><?= e($STR['upload_label']) ?></label>
  <input type="file" id="file" name="file" required>
  <button type="submit"><?= e($STR['upload_submit']) ?></button>
</form>
</div>
</section>

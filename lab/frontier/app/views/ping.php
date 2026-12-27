<section class="sec">
<p class="aside"><?= e($STR['ping_intro']) ?></p>
<div>
<form method="POST" class="inline">
  <label for="host"><?= e($STR['ping_label']) ?></label>
  <input type="text" id="host" name="host" value="<?= e($host) ?>" autocapitalize="none" spellcheck="false" required>
  <button type="submit"><?= icon('activity') ?><?= e($STR['ping_submit']) ?></button>
</form>
<?php if ($error !== null): ?>
<p class="message error" role="alert"><?= e($error) ?></p>
<?php elseif ($output !== null): ?>
<pre class="output stream" tabindex="0"><?= e($output) ?></pre>
<?php endif ?>
</div>
</section>

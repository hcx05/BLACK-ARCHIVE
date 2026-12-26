<search>
  <form method="GET" class="inline">
    <input type="hidden" name="page" value="search">
    <label for="q"><?= e($STR['search_label']) ?></label>
    <input type="search" id="q" name="q" value="<?= e($query) ?>">
    <button type="submit"><?= icon('search') ?><?= e($STR['search_submit']) ?></button>
  </form>
</search>

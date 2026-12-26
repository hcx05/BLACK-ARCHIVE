<div class="tickets">
  <nav aria-label="<?= e($title) ?>">
    <ul>
<?php foreach (array('welcome.txt' => $STR['notes_link_welcome'], 'todo.txt' => $STR['notes_link_todo']) as $name => $label): ?>
      <li><a href="?page=notes&amp;file=<?= e($name) ?>"<?= $file === $name ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
<?php endforeach ?>
    </ul>
  </nav>
  <article>
<?php if ($by_reyes): ?>
    <div class="author">
      <a href="assets/t_reyes.jpg"><img src="assets/t_reyes.jpg" width="420" height="524" alt=""></a>
      <p><strong><?= e($STR['notes_reyes_name']) ?></strong> <?= e($STR['notes_reyes_dept']) ?></p>
    </div>
<?php endif ?>
<?php if ($text !== null): ?>
    <pre tabindex="0"><?= e($text) ?></pre>
<?php else: ?>
    <p><?= e($STR['notes_not_found']) ?></p>
<?php endif ?>
  </article>
</div>
<section class="part queue">
  <h2><?= e($STR['queue_heading']) ?></h2>
  <label class="check"><input type="checkbox"> <?= e($STR['queue_only_open']) ?></label>
  <div class="folds">
<?php foreach ($tickets as $t): ?>
    <details data-state="<?= e($t['state']) ?>">
      <summary><span><?= e($t['id']) ?></span> <span><?= e($t['title']) ?></span> <span class="<?= $t['state'] === 'open' ? 'degraded' : 'empty' ?>"><?= e($STR['queue_' . $t['state']]) ?></span></summary>
      <p class="empty"><?= e($t['date']) ?>, <?= e($t['team']) ?></p>
      <dl class="log">
<?php foreach ($t['log'] as $entry): ?>
        <div><dt><?= e($entry['who']) ?></dt> <dd><?= e($entry['text']) ?></dd></div>
<?php endforeach ?>
      </dl>
    </details>
<?php endforeach ?>
  </div>
</section>

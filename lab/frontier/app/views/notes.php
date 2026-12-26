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

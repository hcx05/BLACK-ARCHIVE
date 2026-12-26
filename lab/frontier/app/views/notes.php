<?php $who = fn(string $key): string => $STR["nf_$key"] ?? $STR["who_$key"]; ?>
<section class="card queue weave" id="queue">
  <div class="bar">
    <h2><?= e($STR['queue_heading']) ?></h2>
    <label class="check"><span><?= e($STR['queue_only_open']) ?></span><input type="checkbox" class="switch"></label>
    <button type="button" id="ticket-new" command="show-modal" commandfor="ticket-form" hidden><?= icon('plus') ?><?= e($STR['ticket_new']) ?></button>
  </div>
  <div class="folds" id="tickets">
<?php foreach ($tickets as $t): ?>
    <details id="<?= e($t['id']) ?>" name="ticket" data-state="<?= e($t['state']) ?>">
      <summary>
        <span class="tile <?= e($t['team']) ?>"><?= icon(TEAM_ICONS[$t['team']]) ?></span>
        <span><strong><?= e($t['title']) ?></strong> <small><?= e($t['id']) ?>, <?= e($STR['nf_' . $t['team']]) ?>, <?= e($t['date']) ?></small></span>
<?php if ($t['priority'] === 'high'): ?>
        <span class="badge high"><?= e($STR['prio_high']) ?></span>
<?php endif ?>
        <span class="state <?= $t['state'] === 'open' ? 'follow' : 'closed' ?>"><?= e($STR['queue_' . $t['state']]) ?></span>
        <?= icon('chevron-down') ?>

      </summary>
      <ol class="log">
<?php foreach ($t['log'] as $entry): ?>
        <li><strong><?= e($who($entry['who'])) ?></strong> <time><?= e($entry['when']) ?></time> <p><?= e($entry['text']) ?></p></li>
<?php endforeach ?>
      </ol>
    </details>
<?php endforeach ?>
  </div>
</section>
<section class="card tickets rosette">
  <nav aria-labelledby="shared">
    <h2 id="shared"><?= e($STR['shared_notes']) ?></h2>
    <ul>
<?php foreach (array('welcome.txt' => $STR['notes_link_welcome'], 'todo.txt' => $STR['notes_link_todo']) as $name => $label): ?>
      <li><a href="?page=notes&amp;file=<?= e($name) ?>"<?= $file === $name ? ' aria-current="page"' : '' ?>><?= icon('file-text') ?><span><?= e($label) ?></span></a></li>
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
</section>
<dialog id="ticket-form" aria-labelledby="ticket-heading" data-done="<?= e($STR['ticket_done']) ?>" data-auto="<?= e($STR['ticket_auto']) ?>" data-you="<?= e($STR['ticket_you']) ?>">
  <form method="dialog" class="stacked">
    <h2 id="ticket-heading"><?= e($STR['ticket_new']) ?></h2>
    <label for="t-title"><?= e($STR['ticket_title']) ?></label>
    <input type="text" id="t-title" maxlength="80" autocomplete="off" required>
    <label for="t-team"><?= e($STR['ticket_team']) ?></label>
    <select id="t-team">
<?php foreach (array('facilities', 'systems', 'security') as $team): ?>
      <option value="<?= $team ?>" data-icon="<?= TEAM_ICONS[$team] ?>"><?= e($STR["nf_$team"]) ?></option>
<?php endforeach ?>
    </select>
    <label for="t-text"><?= e($STR['ticket_text']) ?></label>
    <textarea id="t-text" rows="5" required></textarea>
    <div class="actions">
      <button type="submit" value="send"><?= e($STR['ticket_send']) ?></button>
      <button type="submit" value="" class="chip" formnovalidate><?= e($STR['cancel']) ?></button>
    </div>
  </form>
</dialog>

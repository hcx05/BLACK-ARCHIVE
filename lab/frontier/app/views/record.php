<svg width="0" height="0" style="position: absolute" aria-hidden="true">
  <filter id="ink" x="-2%" y="-2%" width="104%" height="104%">
    <feTurbulence type="fractalNoise" baseFrequency=".035 .05" numOctaves="2" seed="9"/>
    <feColorMatrix values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 1.1 0 0 0 .42" result="wear"/>
    <feComposite in="SourceGraphic" in2="wear" operator="in"/>
  </filter>
</svg>
<div class="case-head">
  <?= avatar($rec['name']) ?>
  <p><span class="state <?= e($rec['state']) ?>"><?= e($rec['status']) ?></span></p>
  <div class="actions" hidden>
    <button type="button" class="chip" id="follow" aria-pressed="<?= $is_followed ? 'true' : 'false' ?>" data-ref="<?= e($rec['case_ref']) ?>" data-name="<?= e($rec['name']) ?>" data-changed="<?= e($rec['changed']) ?>" data-on="<?= e($STR['following']) ?>" data-off="<?= e($STR['follow']) ?>"><?= icon('star') ?><span><?= e($STR[$is_followed ? 'following' : 'follow']) ?></span></button>
    <button type="button" class="chip" id="copy" data-text="<?= e($rec['case_ref']) ?>" data-done="<?= e($STR['copied']) ?>"><?= icon('copy') ?><span><?= e($STR['copy']) ?></span></button>
  </div>
</div>
<div class="record">
  <div>
    <section class="card seal">
      <h2><?= e($STR['case_details']) ?></h2>
      <dl class="fields">
<?php foreach (array('field_case_ref' => 'case_ref', 'field_colony' => 'colony', 'field_status' => 'status', 'field_transfer_ref' => 'transfer_ref') as $label => $key): ?>
<?php if (isset($rec[$key])): ?>
        <div><dt><?= e($STR[$label]) ?></dt> <dd><?= e($rec[$key]) ?><?php if ($key === 'colony' && $gone_since): ?> <a class="small" href="?page=notices&amp;n=REC-2555-006"><?= e(sprintf($STR['colony_gone'], $gone_since)) ?></a><?php endif ?></dd></div>
<?php endif ?>
<?php endforeach ?>
        <div><dt><?= e($STR['case_desk']) ?></dt> <dd><?= e($rec['desk'] ? sprintf($STR['case_desk_n'], $rec['desk']) : $STR['case_desk_0']) ?></dd></div>
        <div><dt><?= e($STR['case_ext']) ?></dt> <dd><?php $ext = $rec['desk'] ? 4100 + $rec['desk'] : 4120 ?><a href="?page=services#ext-<?= $ext ?>"><?= $ext ?></a></dd></div>
<?php if ($next): ?>
        <div><dt><?= e($STR['case_contact']) ?></dt> <dd><?= e($STR['case_contact_text']) ?></dd></div>
        <div><dt><?= e($STR['case_next']) ?></dt> <dd><?= e($STR["next_$next[0]"]) ?></dd></div>
        <div><dt><?= e($STR['case_due']) ?></dt> <dd><?= e($next[1]) ?></dd></div>
<?php endif ?>
        <div><dt><?= e($STR['case_changed']) ?></dt> <dd><?= e($rec['changed']) ?></dd></div>
      </dl>
    </section>
    <section class="card contours teal">
      <h2><?= e($STR['case_history']) ?></h2>
      <ol class="timeline">
<?php foreach (array_reverse($rec['log']) as [$date, $code]): ?>
        <li><span class="tile"><?= icon(EVENT_ICONS[$code]) ?></span><span><?= e($events[$code]) ?></span> <time datetime="<?= e($date) ?>"><?= e($date) ?></time></li>
<?php endforeach ?>
      </ol>
<?php if ($rec['log'][0][1] === 'migrated'): ?>
      <p class="small"><?= e($STR['case_history_note']) ?></p>
<?php endif ?>
    </section>
    <section class="card rosette">
      <h2><?= e($STR['case_letters']) ?></h2>
<?php if (!$files): ?>
      <p class="empty"><?= e($STR['case_letters_none']) ?></p>
<?php else: ?>
      <ul class="files">
<?php foreach ($files as $i => $file): [$name, $date, $text] = $file; $scan = $file[3] ?? null ?>
        <li>
          <button type="button" command="show-modal" commandfor="letter-<?= $i ?>"><?= icon('file-text') ?><span><strong><?= e($name) ?></strong> <?= e($date) ?></span></button>
          <dialog class="<?= $scan ? 'paper scanned' : 'paper' ?>" id="letter-<?= $i ?>" closedby="any" aria-label="<?= e($name) ?>">
            <button type="button" class="round" command="close" commandfor="letter-<?= $i ?>" aria-label="<?= e($STR['close']) ?>"><?= icon('x') ?></button>
<?php if ($scan): ?>
            <img src="assets/letters/<?= e($scan) ?>" width="1084" height="1446" loading="lazy" alt="<?= e($text) ?>">
<?php else: ?>
            <?php [$head, $body] = explode("\n", $text, 2) ?>
            <pre tabindex="0"><b><?= e($head) ?></b><?= e($body) ?></pre>
<?php endif ?>
          </dialog>
        </li>
<?php endforeach ?>
      </ul>
<?php endif ?>
    </section>
  </div>
  <figure class="card weave">
    <h2><?= e($STR['file_card']) ?></h2>
    <div class="scan">
      <a href="assets/<?= e($rec['image']) ?>"><img src="assets/<?= e($rec['image']) ?>" width="560" height="620" alt="<?= e($STR['file_card']) ?>"></a>
    </div>
    <button type="button" class="chip" id="reread" data-ref="<?= e($rec['case_ref']) ?>" data-reading="<?= e($STR['scan_reading']) ?>" data-born="<?= e($born) ?>" data-result="<?= e($STR['scan_result']) ?>" hidden><?= icon('refresh-cw') ?><?= e($STR['scan_reread']) ?></button>
    <p id="reread-state" role="status"></p>
  </figure>
</div>

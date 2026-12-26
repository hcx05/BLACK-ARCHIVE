// Reading mail works without this file: rows link to #m1, #m2, ... and CSS
// shows the one that is targeted. This adds the rest of a mail client. What
// the reader does (stars, trash, drafts, sent mail) is kept in this browser.
const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
const ui = JSON.parse($('#words').textContent);
const ME = 'sysadmin@ocpa.unsc.mil';
const TODAY = '2555-03-20';
const list = $('#messages');
const filter = $('#filter');
const nothing = $('#nothing');
const main = $('main');
const baseTitle = document.title;
const put = (text, ...values) => values.reduce((t, v) => t.replace(/%[sd]/, () => v), text);
const now = () => `${TODAY} ${new Date().toTimeString().slice(0, 5)}`;

const KEY = 'ocpa-mail';
const store = { read: [], star: [], trash: [], own: [], ...JSON.parse(localStorage.getItem(KEY) ?? '{}') };
const save = () => localStorage.setItem(KEY, JSON.stringify(store));
const has = (set, id) => store[set].includes(id);
const flag = (set, id, on) => {
  store[set] = store[set].filter((other) => other !== id);
  if (on) store[set].push(id);
  save();
};
let folder = 'inbox';
let label = '';
let arrived = false;

/* ---- rows and messages ---- */
const rows = () => [...list.children];
const own = (id) => store.own.find((mail) => mail.id === id);

function where(row) {
  const { id } = row.dataset;
  if (has('trash', id)) return 'trash';
  return own(id)?.folder ?? 'inbox';
}

function build(mail) {
  $(`li[data-id="${mail.id}"]`, list)?.remove();
  document.getElementById(mail.id)?.remove();
  const row = $('#t-row').content.cloneNode(true).firstElementChild;
  row.dataset.id = mail.id;
  if (mail.folder === 'inbox') row.dataset.unread = '';
  $('a', row).setAttribute('href', `#${mail.id}`);
  const who = mail.folder === 'inbox' ? mail.from : mail.to || '-';
  $('.from', row).textContent = who.split('@')[0];
  $('.snippet', row).textContent = mail.body.trim().replace(/\s+/g, ' ').slice(0, 160);
  $('time', row).textContent = mail.date.slice(11);
  $('.subject', row).textContent = mail.subject || ui.no_subject;
  list.prepend(row);
  const article = $('#t-article').content.cloneNode(true).firstElementChild;
  article.id = mail.id;
  $('h2', article).textContent = mail.subject || ui.no_subject;
  for (const [badge, name] of [[$('.avatar', row), who], [$('.avatar', article), mail.from]]) {
    badge.textContent = name[0].toUpperCase();
    badge.style.setProperty('--hue', [...name].reduce((sum, c) => sum * 31 + c.charCodeAt() >>> 0, 0) % 360);
  }
  $('.f', article).textContent = mail.from;
  $('.t', article).textContent = mail.to;
  $('.date', article).textContent = mail.date;
  $('.run', article).textContent = mail.body;
  if (mail.folder !== 'drafts') $('[data-do="edit"]', article).remove();
  main.append(article);
  dress(row, article);
}

// Show the controls that need this script.
function dress(row, article) {
  $('.star', row).hidden = false;
  for (const button of $$('[data-do]', article)) button.hidden = false;
}

function refresh() {
  const query = filter.value.trim().toLowerCase();
  const totals = { inbox: 0, starred: 0, drafts: 0, sent: 0, trash: 0 };
  let shown = 0;
  for (const row of rows()) {
    const { id } = row.dataset;
    const place = where(row);
    const unread = 'unread' in row.dataset && !has('read', id);
    const starred = has('star', id);
    const waiting = 'late' in row.dataset && !arrived && !has('read', id) && !has('trash', id);
    row.classList.toggle('unread', unread);
    $('.star', row).setAttribute('aria-pressed', starred);
    row.hidden = waiting || !(folder === 'starred' ? starred && place !== 'trash' : place === folder)
      || (label && row.dataset.label !== label)
      || !document.getElementById(id).textContent.toLowerCase().includes(query);
    if (!row.hidden) shown++;
    if (waiting) continue;
    if (place === 'inbox' ? unread : true) totals[place]++;
    if (starred && place !== 'trash') totals.starred++;
  }
  for (const button of $$('[data-folder]')) $('output', button).value = totals[button.dataset.folder] || '';
  nothing.hidden = shown > 0;
  nothing.textContent = query || label ? nothing.dataset.noMatch : nothing.dataset.empty;
  $('#count').value = shown;
  const open = $('article:target');
  document.title = (totals.inbox ? `(${totals.inbox}) ` : '') + (open ? `${$('h2', open).textContent} | ${ui.page_title}` : baseTitle);
}

function select() {
  const open = $('article:target');
  if (open) flag('read', open.id, true);
  for (const row of rows()) {
    const link = $('a', row);
    if (open && row.dataset.id === open.id) {
      link.setAttribute('aria-current', 'true');
      link.scrollIntoView({ block: 'nearest' });
      const label = $('[data-do="trash"]', open);
      const back = has('trash', open.id);
      label.title = $('.label', label).textContent = back ? ui.restore : ui.delete;
      $('use', label).setAttribute('href', `/ui/icons.svg#${back ? 'undo-2' : 'trash-2'}`);
    } else link.removeAttribute('aria-current');
  }
  refresh();
}

// Labels narrow the open folder; choosing a folder clears them.
function pick(name) {
  label = name;
  for (const button of $$('button[data-label]')) button.setAttribute('aria-pressed', button.dataset.label === name);
}

function go(name) {
  pick('');
  folder = name;
  for (const button of $$('[data-folder]')) button.setAttribute('aria-pressed', button.dataset.folder === name);
  $('#folder-name').textContent = $(`[data-folder="${name}"] span`).textContent;
  filter.value = '';
  refresh();
}

const toast = $('#toast');
let hide;
function say(text) {
  toast.textContent = text;
  toast.showPopover();
  clearTimeout(hide);
  hide = setTimeout(() => toast.hidePopover(), 5000);
}

function step(by) {
  const visible = rows().filter((row) => !row.hidden);
  const at = visible.findIndex((row) => row.dataset.id === location.hash.slice(1));
  const next = visible[at < 0 ? 0 : at + by];
  if (next) location.replace($('a', next).hash);
}

/* ---- writing ---- */
const compose = $('#compose');
let editing = null;
function write({ id = null, to = '', subject = '', body = '' } = {}) {
  editing = id;
  $('#c-to').value = to;
  $('#c-subject').value = subject;
  $('#c-body').value = body;
  compose.returnValue = '';
  compose.showModal();
  (to ? $('#c-body') : $('#c-to')).focus();
  $('#c-body').setSelectionRange(0, 0);
}
function keep(mail) {
  store.own = store.own.filter((other) => other.id !== mail.id);
  store.own.push(mail);
  save();
  build(mail);
}
function drop(id) {
  store.own = store.own.filter((mail) => mail.id !== id);
  for (const set of ['read', 'star', 'trash']) flag(set, id, false);
  $(`li[data-id="${id}"]`, list)?.remove();
  document.getElementById(id)?.remove();
}
compose.addEventListener('close', () => {
  const how = compose.returnValue;
  const mail = { id: editing ?? `w${Date.now()}`, from: ME, to: $('#c-to').value, subject: $('#c-subject').value, body: $('#c-body').value, date: now() };
  if (how === 'draft') {
    keep({ ...mail, folder: 'drafts' });
    say(ui.saved);
  } else if (how === 'send') {
    keep({ ...mail, folder: 'sent' });
    say(ui.sent);
    setTimeout(() => {
      keep({ id: `b${Date.now()}`, folder: 'inbox', from: 'mailer-daemon@ocpa.unsc.mil', to: ME, date: now(),
        subject: put(ui.bounce_subject, mail.subject || ui.no_subject), body: put(ui.bounce_body, mail.to) });
      say(`${ui.new_mail} mailer-daemon`);
      select();
    }, 4000);
  }
  select();
});

const actions = {
  print: () => print(),
  edit: (article) => write(own(article.id)),
  reply(article) {
    const [from, , date] = $$('header dd', article).map((dd) => dd.textContent);
    const quoted = $$('.run', article).flatMap((run) => run.textContent.split('\n').map((line) => `>${'>'.repeat(run.dataset.quote)} ${line}`));
    const subject = $('h2', article).textContent;
    write({ to: from, subject: /^re:/i.test(subject) ? subject : `RE: ${subject}`, body: `\n\n${put(ui.quote, date, from)}\n${quoted.join('\n')}` });
  },
  trash(article) {
    const back = has('trash', article.id);
    if (!back && own(article.id)?.folder === 'drafts') drop(article.id);
    else flag('trash', article.id, !back);
    if (!back) say(ui.deleted);
    location.hash = 'messages';
    refresh();
  },
};

/* ---- events ---- */
main.addEventListener('click', (event) => {
  const button = event.target.closest('[data-do]');
  if (button) actions[button.dataset.do](button.closest('article'));
  const picture = event.target.closest('.file a');
  if (picture) {
    event.preventDefault();
    $('#viewer img').src = picture.href;
    $('#viewer').showModal();
  }
});
list.addEventListener('click', (event) => {
  const star = event.target.closest('.star');
  if (!star) return;
  const { id } = star.closest('li').dataset;
  flag('star', id, !has('star', id));
  refresh();
});
for (const dialog of $$('dialog')) dialog.addEventListener('click', (event) => {
  if (event.target === dialog && dialog.id === 'viewer') dialog.close();
});
for (const button of $$('[data-folder]')) button.addEventListener('click', () => {
  location.hash = 'messages';
  go(button.dataset.folder);
});
for (const button of $$('button[data-label]')) button.addEventListener('click', () => {
  location.hash = 'messages';
  pick(label === button.dataset.label ? '' : button.dataset.label);
  refresh();
});
$('#new').addEventListener('click', () => write());
$('#sign-out').addEventListener('click', () => {
  document.cookie = 'roster_session=; Path=/; Max-Age=0';
  location.assign('/');
});
filter.addEventListener('input', refresh);
addEventListener('hashchange', select);
addEventListener('keydown', (event) => {
  if (event.ctrlKey || event.metaKey || event.altKey || event.target.closest('input, textarea, dialog')) return;
  const open = $('article:target');
  const act = {
    j: () => step(1), k: () => step(-1), c: () => write(),
    ArrowDown: () => list.contains(document.activeElement) && step(1), ArrowUp: () => list.contains(document.activeElement) && step(-1),
    r: () => open && $('[data-do="reply"]', open) && actions.reply(open), s: () => open && (flag('star', open.id, !has('star', open.id)), refresh()),
    Delete: () => open && actions.trash(open), '/': () => filter.focus(),
  }[event.key];
  if (!act) return;
  event.preventDefault();
  act();
});

/* ---- start ---- */
filter.closest('search').hidden = $('#new').hidden = $('#sign-out').hidden = $('#labels').hidden = $('.labels').hidden = false;
for (const row of rows()) dress(row, document.getElementById(row.dataset.id));
const late = $('[data-late]', list);
list.prepend(late);
for (const mail of store.own) build(mail);
select();

// One more message comes in while the inbox is open.
if (!has('read', late.dataset.id) && !has('trash', late.dataset.id)) setTimeout(() => {
  arrived = true;
  const time = now();
  $('time', late).textContent = time.slice(11);
  $('.date', document.getElementById(late.dataset.id)).textContent = time;
  list.prepend(late);
  refresh();
  if (!matchMedia('(prefers-reduced-motion: reduce)').matches) late.animate([{ opacity: 0, translate: '0 -1rem' }, { opacity: 1, translate: '0 0' }], { duration: 300, easing: 'ease-out' });
  say(`${ui.new_mail} ${$('.from', late).textContent}`);
}, 35000);

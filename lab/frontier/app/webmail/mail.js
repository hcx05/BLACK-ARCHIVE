// Reading mail works without this file: rows link to #m1, #m2, ... and CSS
// shows the one that is targeted. This adds the rest of a mail client. What
// the reader does (stars, trash, drafts, sent mail) is kept by the gateway.
const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
const ui = JSON.parse($('#words').textContent);
const TODAY = '2555-03-20';
const list = $('#messages');
const filter = $('#filter');
const nothing = $('#nothing');
const main = $('main');
const baseTitle = document.title;
const put = (text, ...values) => values.reduce((t, v) => t.replace(/%[sd]/, () => v), text);
// The time of day at Region 4, as roster.js has it.
const stamp = (at) => {
  const time = new Date(at * 1000);
  if (time.getHours() < 9) time.setHours(time.getHours() + 9);
  return `${TODAY} ${time.toTimeString().slice(0, 5)}`;
};

let store = JSON.parse($('#state').textContent);
let calls = 0;
// Answers carry the whole state, so a page left open catches up as well.
async function call(path, data) {
  calls++;
  const reply = await fetch(`/mail/${path}`, data && { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) }).catch(() => null);
  calls--;
  if (reply?.status === 401) location.assign('/login?expired');
  return reply;
}
const has = (set, id) => store[set].includes(id);
const flag = (set, id, on) => {
  store[set] = store[set].filter((other) => other !== id);
  if (on) store[set].push(id);
  call('flag', { set, id, on }).then((reply) => reply?.ok || say(ui.failed));
};
let folder = 'inbox';
let label = '';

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
  row.dataset.label = mail.label;
  if (mail.folder === 'inbox') row.dataset.unread = '';
  $('a', row).setAttribute('href', `#${mail.id}`);
  const who = mail.folder === 'inbox' ? mail.from : mail.to || '-';
  $('.from', row).textContent = who.split('@')[0];
  $('.snippet', row).textContent = mail.body.trim().replace(/\s+/g, ' ').slice(0, 160);
  $('time', row).textContent = stamp(mail.at).slice(11);
  $('.subject', row).textContent = mail.subject || ui.no_subject;
  // Newest first; the archive below is older than anything kept here.
  const older = rows().find((other) => !own(other.dataset.id) || own(other.dataset.id).at <= mail.at && other.dataset.id !== mail.id);
  list.insertBefore(row, older ?? null);
  const article = $('#t-article').content.cloneNode(true).firstElementChild;
  article.id = mail.id;
  $('h2', article).textContent = mail.subject || ui.no_subject;
  if (mail.label) $('h2', article).append(' ', Object.assign(document.createElement('span'), { className: `tag ${mail.label}`, textContent: ui[`l_${mail.label}`] }));
  for (const [badge, name] of [[$('.avatar', row), who], [$('.avatar', article), mail.from]]) {
    badge.textContent = name[0].toUpperCase();
    badge.style.setProperty('--hue', mail.hue);
  }
  $('.f', article).textContent = mail.from;
  $('.t', article).textContent = mail.to;
  $('.date', article).textContent = stamp(mail.at);
  $('.body', article).append(...mail.runs.map(([depth, text]) => {
    const run = Object.assign(document.createElement('div'), { className: 'run', textContent: text });
    run.dataset.quote = depth;
    return run;
  }));
  if (mail.folder !== 'drafts') $('[data-do="edit"]', article).remove();
  if (mail.folder !== 'inbox' || mail.from.startsWith('mailer-daemon')) $('[data-do="reply"]', article).remove();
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
    row.classList.toggle('unread', unread);
    $('.star', row).setAttribute('aria-pressed', starred);
    row.hidden = !(folder === 'starred' ? starred && place !== 'trash' : place === folder)
      || (label && row.dataset.label !== label)
      || !document.getElementById(id).textContent.toLowerCase().includes(query);
    if (!row.hidden) shown++;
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
  if (open && !has('read', open.id)) flag('read', open.id, true);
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
// Bring the page in line with what the gateway holds.
function take(state) {
  const before = store;
  store = state;
  for (const { id } of before.own) {
    if (own(id)) continue;
    $(`li[data-id="${id}"]`, list)?.remove();
    document.getElementById(id)?.remove();
  }
  const added = store.own.filter(({ id }) => !before.own.some((mail) => mail.id === id));
  added.forEach(build);
  // A message named in the address may only exist from here on.
  if (added.some(({ id }) => id === location.hash.slice(1))) location.replace(location.hash);
  select();
  return added;
}
compose.addEventListener('close', async () => {
  const how = compose.returnValue;
  if (how !== 'draft' && how !== 'send') return;
  const mail = { id: editing, to: $('#c-to').value, subject: $('#c-subject').value, body: $('#c-body').value };
  const reply = await call(how, mail);
  if (reply?.ok) {
    take(await reply.json());
    say(how === 'send' ? ui.sent : ui.saved);
    if (how === 'send') setTimeout(look, 4500);
    return;
  }
  // Nothing written is lost: the window opens again with the text in it.
  write(mail);
  say(reply?.status === 502 ? ui.gateway_down : reply?.status === 400 ? ui.bad_address : ui.failed);
});

const actions = {
  print: () => print(),
  edit: (article) => write(own(article.id)),
  reply(article) {
    const [from, , date] = $$('header dd', article).map((dd) => dd.textContent);
    const quoted = $$('.run', article).flatMap((run) => run.textContent.split('\n').map((line) => `>${'>'.repeat(run.dataset.quote)} ${line}`));
    const subject = $('h2', article).firstChild.textContent.trim();
    write({ to: from, subject: /^re:/i.test(subject) ? subject : `RE: ${subject}`, body: `\n\n${put(ui.quote, date, from)}\n${quoted.join('\n')}` });
  },
  trash(article) {
    const back = has('trash', article.id);
    if (!back && own(article.id)?.folder === 'drafts') call('drop', { id: article.id }).then(async (reply) => (reply?.ok ? take(await reply.json()) : say(ui.failed)));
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
filter.closest('search').hidden = $('#new').hidden = $('#labels').hidden = $('.labels').hidden = false;
for (const row of rows()) dress(row, document.getElementById(row.dataset.id));
for (const mail of store.own) build(mail);
// :target was settled before these messages were on the page.
if (own(location.hash.slice(1))) location.replace(location.hash);
select();

/* ---- new mail ---- */
// Asking does not keep the session open. Only somebody at the page does.
let present = false;
for (const type of ['pointerdown', 'keydown', 'wheel']) addEventListener(type, () => { present = true; }, { passive: true });
async function look() {
  if (calls) return;
  const reply = await call(present ? 'state' : 'state?idle');
  if (!reply?.ok) return;
  present = false;
  const state = await reply.json();
  if (calls) return; // something changed meanwhile, the next look is current
  const [mail] = take(state).filter(({ folder }) => folder === 'inbox');
  if (!mail) return;
  if (!matchMedia('(prefers-reduced-motion: reduce)').matches) $(`li[data-id="${mail.id}"]`, list).animate([{ opacity: 0, translate: '0 -1rem' }, { opacity: 1, translate: '0 0' }], { duration: 300, easing: 'ease-out' });
  say(`${ui.new_mail} ${mail.from.split('@')[0]}`);
}
setInterval(look, 8000);

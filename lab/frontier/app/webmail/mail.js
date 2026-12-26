// Reading mail works without this file: rows link to #m1, #m2, ... and CSS
// shows the one that is targeted. This adds what needs a script.
const $ = (selector) => document.querySelector(selector);
const rows = [...document.querySelectorAll('#messages li')];
const folders = [...document.querySelectorAll('[data-folder]')];
const filter = $('#filter');
const nothing = $('#nothing');
const baseTitle = document.title;
let folder = 'inbox';

// What a row is matched against: its message's full text.
const text = new Map(rows.map((row) => [row, $(row.firstElementChild.hash).textContent.toLowerCase()]));

function refresh() {
  const query = filter.value.trim().toLowerCase();
  let shown = 0;
  for (const row of rows) {
    row.hidden = folder !== 'inbox' || !text.get(row).includes(query);
    if (!row.hidden) shown++;
  }
  nothing.hidden = shown > 0;
  nothing.textContent = folder === 'inbox' ? nothing.dataset.noMatch : nothing.dataset.empty;
  $('#count').value = shown;
}

function select() {
  const open = document.querySelector('article:target');
  for (const { firstElementChild: link } of rows) {
    if (open && link.hash === `#${open.id}`) {
      link.setAttribute('aria-current', 'true');
      link.scrollIntoView({ block: 'nearest' });
    } else {
      link.removeAttribute('aria-current');
    }
  }
  document.title = open ? `${open.querySelector('h2').textContent} | ${baseTitle}` : baseTitle;
}

filter.closest('search').hidden = false;
filter.addEventListener('input', refresh);

for (const button of folders) {
  button.addEventListener('click', () => {
    folder = button.dataset.folder;
    for (const b of folders) b.setAttribute('aria-pressed', b === button);
    $('#folder-name').textContent = button.textContent.trim();
    filter.value = '';
    location.hash = 'messages';
    refresh();
  });
}

$('#messages').addEventListener('keydown', (event) => {
  const step = { ArrowDown: 1, ArrowUp: -1 }[event.key];
  const visible = rows.filter((row) => !row.hidden);
  const next = visible[visible.indexOf(event.target.closest('li')) + step];
  if (!step || !next) return;
  event.preventDefault();
  next.firstElementChild.focus();
  location.replace(next.firstElementChild.hash);
});

for (const button of document.querySelectorAll('.print')) {
  button.hidden = false;
  button.addEventListener('click', () => print());
}

const signOut = $('#sign-out');
signOut.hidden = false;
signOut.addEventListener('click', () => {
  document.cookie = 'roster_session=; Path=/; Max-Age=0';
  location.assign('/');
});

addEventListener('hashchange', select);
select();

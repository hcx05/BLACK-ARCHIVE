// The frame around every page: tabs, followed cases, notifications, account.
// Runs before the first paint, so nothing jumps. What the reader chooses here
// is kept in this browser.
const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
const root = document.documentElement;
const recall = (key, otherwise) => JSON.parse(localStorage.getItem(key) ?? 'null') ?? otherwise;
const remember = (key, value) => localStorage.setItem(key, JSON.stringify(value));

/* ---- tabs ---- */
// On a narrow screen the row of tabs scrolls: start at the current one.
const tab = $('.tabs [aria-current]');
if (tab) tab.closest('ul').scrollLeft = tab.offsetLeft - (innerWidth - tab.offsetWidth) / 2;
document.addEventListener('keydown', (event) => {
  if (event.key === '/' && !event.target.closest('input, textarea, select, dialog')) {
    event.preventDefault();
    $('#top-search').focus();
  }
});

/* ---- followed and recent cases ---- */
const followed = $('#followed');
const recent = $('#recent');
const model = $('li', followed).cloneNode(true);
const row = ({ ref, name, changed, hue, initials }) => {
  const item = model.cloneNode(true);
  item.dataset.ref = ref;
  item.dataset.changed = changed ?? '';
  $('a', item).href = `?page=search&case=${encodeURIComponent(ref)}`;
  $('a', item).classList.remove('dot');
  $('a > span:last-child', item).textContent = name;
  const badge = $('.avatar', item);
  badge.textContent = initials;
  badge.style.setProperty('--hue', hue);
  return item;
};
const describe = (item) => ({
  ref: item.dataset.ref, changed: item.dataset.changed, name: $('a > span:last-child', item).textContent,
  initials: $('.avatar', item).textContent, hue: $('.avatar', item).style.getPropertyValue('--hue'),
});
const seen = recall('seen', {});
const follow = $('#follow');
if (follow) {
  // Opening a case marks its last change as read and puts it in the list.
  const badge = $('.case-head .avatar');
  const { ref, name, changed } = follow.dataset;
  const here = { ref, name, changed, initials: badge.textContent, hue: badge.style.getPropertyValue('--hue') };
  seen[ref] = changed;
  remember('seen', seen);
  remember('recent', [here, ...recall('recent', []).filter((other) => other.ref !== ref)].slice(0, 4));
  follow.closest('.actions').hidden = false;
  const list = () => recall('followed', $$('li', followed).map(describe));
  const show = () => {
    const on = list().some((other) => other.ref === ref);
    follow.setAttribute('aria-pressed', on);
    $('span', follow).textContent = on ? follow.dataset.on : follow.dataset.off;
  };
  follow.addEventListener('click', () => {
    const others = list().filter((other) => other.ref !== ref);
    remember('followed', follow.getAttribute('aria-pressed') === 'true' ? others : [here, ...others]);
    lists();
    show();
  });
  show();
}
function lists() {
  const chosen = recall('followed', null);
  if (chosen) followed.replaceChildren(...chosen.map(row));
  for (const item of $$('li', followed)) {
    const news = item.dataset.changed >= '2555-03-01' && seen[item.dataset.ref] !== item.dataset.changed;
    const link = $('a', item);
    link.classList.toggle('dot', news);
    news ? (link.title = followed.dataset.updated) : link.removeAttribute('title');
  }
  const opened = recall('recent', []);
  recent.hidden = $('#cases .recent').hidden = !opened.length;
  recent.replaceChildren(...opened.map(row));
}
lists();

/* ---- notifications ---- */
const bell = $('#bell');
const alerts = $$('#alerts li a');
const allRead = $('#alerts-read');
const key = (link) => link.getAttribute('href');
const count = () => {
  const read = recall('alerts', []);
  let unread = 0;
  for (const link of alerts) {
    const fresh = !read.includes(key(link)) && !(link.href === location.href);
    link.classList.toggle('new', fresh);
    if (fresh) unread++;
  }
  $('output', bell).value = unread || '';
  allRead.hidden = !unread;
};
const mark = (links) => {
  remember('alerts', [...new Set([...recall('alerts', []), ...links.map(key)])]);
  count();
};
for (const link of alerts) link.addEventListener('click', () => mark([link]));
allRead.addEventListener('click', () => mark(alerts));
count();

/* ---- density ---- */
const density = $('#density');
density.closest('label').hidden = false;
density.checked = recall('compact', false);
const setDensity = () => root.classList.toggle('compact', density.checked);
setDensity();
density.addEventListener('change', () => { remember('compact', density.checked); setDensity(); });

/* ---- a news photograph travels between its card and its page ---- */
// Either address may name the item: the one being left or the one opened.
const photoOf = (...urls) => {
  for (const url of urls) {
    const ref = url && new URL(url).searchParams.get('n');
    const found = ref && $$('[data-photo]').find((el) => {
      const box = el.getBoundingClientRect();
      return el.dataset.photo === ref && box.bottom > 0 && box.top < innerHeight && box.right > 0 && box.left < innerWidth;
    });
    if (found) return found;
  }
};
const carry = (transition, el) => {
  if (!el) return;
  el.style.viewTransitionName = 'photo';
  transition.finished.finally(() => { el.style.viewTransitionName = ''; }).catch(() => {});
};
addEventListener('pageswap', (event) => {
  if (event.viewTransition) carry(event.viewTransition, photoOf(event.activation?.entry.url, location.href));
});
addEventListener('pagereveal', (event) => {
  if (event.viewTransition) carry(event.viewTransition, photoOf(location.href, navigation.activation?.from?.url));
});

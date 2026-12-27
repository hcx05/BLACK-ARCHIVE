// The frame around every page: sidebar, notifications, account menu. Runs
// before the first paint, so the sidebar does not jump. What the reader
// chooses here is kept in this browser.
const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
const root = document.documentElement;
const recall = (key, otherwise) => JSON.parse(localStorage.getItem(key) ?? 'null') ?? otherwise;
const remember = (key, value) => localStorage.setItem(key, JSON.stringify(value));

/* ---- dialogs, for browsers without `command` and `closedby` ---- */
// Firefox has them since 144; the long-term release before that does not.
if (!('commandForElement' in HTMLButtonElement.prototype)) {
  document.addEventListener('click', (event) => {
    const button = event.target.closest('[commandfor]');
    const dialog = button && document.getElementById(button.getAttribute('commandfor'));
    if (dialog) button.getAttribute('command') === 'close' ? dialog.close() : dialog.showModal();
  });
}
if (!('closedBy' in HTMLDialogElement.prototype)) {
  document.addEventListener('click', (event) => {
    if (!event.target.matches('dialog[open][closedby="any"]')) return;
    const box = event.target.getBoundingClientRect();
    if (event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom) event.target.close();
  });
}

/* ---- sidebar ---- */
const side = $('#side');
const toggle = $('#side-toggle');
const wide = matchMedia('(width >= 64rem)');
const rest = [$('.top'), $('.page')];
const setRail = (on) => {
  root.classList.toggle('rail', on);
  toggle.setAttribute('aria-expanded', !on);
};
const adapt = () => {
  if (wide.matches) {
    if (side.matches(':popover-open')) side.hidePopover();
    side.removeAttribute('role');
    setRail(recall('rail', false));
  } else {
    side.setAttribute('role', 'dialog');
    toggle.removeAttribute('aria-expanded');
  }
};
wide.addEventListener('change', adapt);
adapt();
toggle.addEventListener('click', (event) => {
  if (!wide.matches) return; // the popover opens by itself
  event.preventDefault();
  remember('rail', !recall('rail', false));
  setRail(recall('rail', false));
});
// While it is a drawer it behaves like a dialog.
side.addEventListener('toggle', (event) => {
  const open = event.newState === 'open';
  for (const part of rest) part.inert = open;
  open ? side.setAttribute('aria-modal', 'true') : side.removeAttribute('aria-modal');
  open ? $('a', side).focus() : toggle.focus({ preventScroll: true }); // a link may be scrolling the page
});
document.addEventListener('click', (event) => {
  if (side.matches(':popover-open') && (!side.contains(event.target) || event.target.closest('a')) && !toggle.contains(event.target)) side.hidePopover();
});
document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape' && side.matches(':popover-open')) side.hidePopover();
  if (event.key === '/' && !event.target.closest('input, textarea, select, dialog')) {
    event.preventDefault();
    $('#top-search').focus();
  }
});
const folded = recall('folded', []);
for (const group of $$('.group', side)) {
  const part = $('div', group);
  const label = $('a', group).title;
  const button = document.createElement('button');
  button.type = 'button';
  button.className = 'fold';
  button.setAttribute('aria-label', label);
  button.innerHTML = '<svg class="icon" aria-hidden="true"><use href="assets/ui/icons.svg#chevron-down"/></svg>';
  const set = (open) => {
    part.hidden = !open;
    button.setAttribute('aria-expanded', open);
  };
  set(!folded.includes(group.id));
  button.addEventListener('click', () => {
    set(part.hidden);
    remember('folded', $$('.group', side).filter((other) => $('div', other).hidden).map((other) => other.id));
  });
  part.before(button);
}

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
  recent.hidden = $('.recent', side).hidden = !opened.length;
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

/* ---- density, ticket count ---- */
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

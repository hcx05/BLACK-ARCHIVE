// Turns the stacked inbox into list + reading pane. Without script every
// message is simply printed one after another.
const links = [...document.querySelectorAll('.incoming a')];
const messages = [...document.querySelectorAll('.msg')];
const pane = document.querySelector('.message');

function show(n, focus) {
  const swap = () => {
    messages.forEach((m, i) => { m.hidden = i !== n; });
    links.forEach((a, i) => a.toggleAttribute('aria-current', i === n));
    pane.scrollTop = 0;
  };
  if (document.startViewTransition && !matchMedia('(prefers-reduced-motion: reduce)').matches) document.startViewTransition(swap).ready.catch(() => {}); // skipped transitions are fine
  else swap();
  if (focus) links[n].focus({ preventScroll: true });
  links[n].scrollIntoView({ block: 'nearest' });
}

const fromHash = () => Math.max(0, messages.findIndex((m) => `#${m.id}` === location.hash));
let current = fromHash();
document.documentElement.classList.add('reader');
messages.forEach((m, i) => { m.hidden = i !== current; });
links.forEach((a, i) => a.toggleAttribute('aria-current', i === current));

links.forEach((a, i) => a.addEventListener('click', (e) => {
  e.preventDefault();
  history.replaceState(null, '', a.hash);
  show(current = i);
  if (matchMedia('(width < 900px)').matches) pane.scrollIntoView();
}));
addEventListener('keydown', (e) => {
  const step = { j: 1, ArrowDown: 1, k: -1, ArrowUp: -1 }[e.key];
  if (!step || e.ctrlKey || e.metaKey || e.altKey) return;
  // Arrow keys only move the selection while the list has focus.
  if (e.key.startsWith('Arrow') && !e.target.closest('.incoming')) return;
  e.preventDefault();
  current = Math.min(links.length - 1, Math.max(0, current + step));
  history.replaceState(null, '', links[current].hash);
  show(current, true);
});

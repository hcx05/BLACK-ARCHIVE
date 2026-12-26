// ROSTER front end. Every page is complete without this file; it adds the
// parts that move: clock, camera feeds, colony chart, shuttle countdowns.
const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
const fill = (text, ...values) => values.reduce((t, v) => t.replace('%d', v), text);
const pad = (n) => String(n).padStart(2, '0');
const calm = matchMedia('(prefers-reduced-motion: reduce)');
const toast = $('#toast');
let hide;
function say(text) {
  toast.textContent = text;
  toast.showPopover();
  clearTimeout(hide);
  hide = setTimeout(() => toast.hidePopover(), 4000);
}
const css = (name) => getComputedStyle(document.documentElement).getPropertyValue(name).trim();

/* ---- clock: Region 4's date, the reader's time of day ---- */
const clock = $('#clock');
clock.hidden = false;
const stamps = [$('time', clock), ...$$('.feed time')];
function tick() {
  const now = new Date();
  const time = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
  for (const el of stamps) el.textContent = `${clock.dataset.date} ${time}`;
  setTimeout(tick, 1000 - now.getMilliseconds());
}
tick();

/* ---- motion switch: one state for video, chart and static ---- */
let moving = !calm.matches && localStorage.getItem('motion') !== 'off';
const switches = $$('.motion');
const pauseLabel = $('span', switches[0]).textContent;
const onMotion = [];
function setMotion(on) {
  moving = on;
  document.documentElement.classList.toggle('still', !on);
  for (const video of $$('video')) on ? video.play().catch(() => {}) : video.pause();
  for (const button of switches) $('span', button).textContent = on ? pauseLabel : button.dataset.play;
  for (const run of onMotion) run();
}
for (const button of switches) {
  button.hidden = false;
  button.addEventListener('click', () => {
    setMotion(!moving);
    localStorage.setItem('motion', moving ? 'on' : 'off');
  });
}
document.documentElement.classList.toggle('still', !moving);
calm.addEventListener('change', () => setMotion(!calm.matches));

/* ---- the watermark of a card catches the light near the pointer ---- */
$('main').addEventListener('pointermove', (event) => {
  const card = event.pointerType === 'mouse' && moving && event.target.closest('.card, .news li, .leaders li');
  if (!card) return;
  const box = card.getBoundingClientRect();
  card.style.setProperty('--x', `${event.clientX - box.left}px`);
  card.style.setProperty('--y', `${event.clientY - box.top}px`);
}, { passive: true });

/* ---- home: the large pictures ---- */
// The track scrolls and snaps natively; this adds the buttons. A bar fills
// over the current picture (CSS), and its end moves the track on, so whatever
// pauses the bar - the switch, the pointer, the keyboard - stops the show.
const hero = $('.hero');
if (hero) {
  const track = $('.track', hero);
  const slides = [...track.children];
  const dots = $$('.dots button', hero);
  const count = slides.length;
  let shown = 0;      // where the track last came to rest
  let target = null;  // where a button is taking it
  let queued = 0;     // a step asked for on the way
  let asked = false;  // by the reader, so worth announcing
  const away = (slide) => Math.abs(slide.offsetLeft - track.scrollLeft);
  const nearest = () => slides.reduce((best, slide, i) => (away(slide) < away(slides[best]) ? i : best), 0);
  const mark = (i) => {
    if (dots[i].hasAttribute('aria-current')) return;
    for (const dot of dots) dot.removeAttribute('aria-current');
    dots[i].setAttribute('aria-current', 'true');
    slides[i].classList.add('on');
    $('.counter b', hero).textContent = pad(i + 1);
  };
  // So that it can go round, the picture at the far end is moved next to the
  // current one, in the same moment that the scroll position makes up for it.
  const arrange = (i, first, last) => {
    if (+slides[0].style.order === first && +slides[count - 1].style.order === last) return;
    const before = slides[i].offsetLeft;
    track.style.scrollSnapType = 'none';
    slides[0].style.order = first;
    slides[count - 1].style.order = last;
    track.scrollBy({ left: slides[i].offsetLeft - before, behavior: 'instant' });
    track.style.scrollSnapType = '';
  };
  const park = (i) => arrange(i, i >= count - 2 ? 1 : 0, i <= 1 ? -1 : 0);
  const go = (i) => {
    if (i === shown && target === null) return;
    target = i;
    mark(i);
    track.scrollTo({ left: slides[i].offsetLeft });
  };
  const step = (way) => {
    if (target !== null) queued = way;
    else go((shown + way + count) % count);
  };
  const settle = () => {
    const i = nearest();
    if (target !== null && i !== target) return;
    target = null;
    mark(i);
    if (i !== shown && asked) $('[role="status"]', hero).textContent = `${slides[i].getAttribute('aria-label')}: ${$('h2', slides[i]).textContent}`;
    asked = false;
    shown = i;
    slides.forEach((slide, n) => slide.classList.toggle('on', n === i));
    park(i);
    if (queued) {
      const way = queued;
      queued = 0;
      step(way);
    }
  };
  let frame = 0;
  let resting;
  track.addEventListener('scroll', () => {
    if (!('onscrollend' in window)) {
      clearTimeout(resting);
      resting = setTimeout(settle, 120);
    }
    if (target === null) frame ||= requestAnimationFrame(() => { frame = 0; if (target === null) mark(nearest()); });
  });
  track.addEventListener('scrollend', settle);
  // A hand on the track overrules a button.
  for (const type of ['pointerdown', 'wheel', 'touchstart']) track.addEventListener(type, () => { target = null; asked = true; }, { passive: true });
  dots.forEach((dot, i) => dot.addEventListener('click', () => {
    asked = true;
    queued = 0;
    // Direct jumps run through the pictures in their written order.
    if (i !== shown) arrange(target ?? shown, 0, 0);
    go(i);
  }));
  for (const button of $$('[data-step]', hero)) button.addEventListener('click', () => { asked = true; step(+button.dataset.step); });
  $('.dots', hero).addEventListener('animationend', (event) => { if (event.animationName === 'fill') step(1); });
  new ResizeObserver(() => { if (target === null) track.scrollTo({ left: slides[shown].offsetLeft, behavior: 'instant' }); }).observe(track);
  $('.controls', hero).hidden = false;
  track.scrollTo({ left: 0, behavior: 'instant' });
  mark(0);
  park(0);
}

/* ---- home: figures count up when they come into view ---- */
if (moving) {
  const counting = new IntersectionObserver((entries) => {
    for (const { target: el, isIntersecting } of entries) {
      if (!isIntersecting) continue;
      counting.unobserve(el);
      const end = +el.textContent;
      const start = performance.now();
      const run = (now) => {
        const t = Math.min(1, Math.max(0, now - start) / 1100);
        el.textContent = Math.round(end * (1 - (1 - t) ** 3));
        if (t < 1) requestAnimationFrame(run);
      };
      run(start);
    }
  }, { threshold: 1 });
  for (const el of $$('.stats strong')) counting.observe(el);
}

/* ---- news: photographs over the whole window ---- */
const viewer = $('#viewer');
if (viewer) {
  const links = $$('.letter .zoom');
  const image = $('img', viewer);
  let at = 0;
  const show = (i) => {
    at = (i + links.length) % links.length;
    image.src = links[at].href;
    image.alt = $('img', links[at]).alt;
    $('b', viewer).textContent = links.length > 1 ? `${at + 1} / ${links.length}` : '';
    $('p span', viewer).textContent = image.alt;
    if (moving) image.animate([{ opacity: 0, scale: 0.985 }, { opacity: 1, scale: 1 }], { duration: 220, easing: 'ease-out' });
  };
  links.forEach((link, i) => link.addEventListener('click', (event) => {
    if (event.ctrlKey || event.metaKey || event.shiftKey) return;
    event.preventDefault();
    show(i);
    viewer.showModal();
  }));
  for (const button of $$('[data-step]', viewer)) {
    button.hidden = links.length < 2;
    button.addEventListener('click', () => show(at + +button.dataset.step));
  }
  viewer.addEventListener('keydown', (event) => {
    const way = { ArrowLeft: -1, ArrowRight: 1 }[event.key];
    if (way && links.length > 1) show(at + way);
  });
  // The dialog fills the window, so a click beside the picture lands on it.
  viewer.addEventListener('click', (event) => { if (event.target === viewer) viewer.close(); });
}

/* ---- camera feeds ---- */
for (const feed of $$('.feed:not(.down)')) {
  const button = $('.enlarge', feed);
  button.hidden = !document.fullscreenEnabled;
  button.addEventListener('click', () => (document.fullscreenElement ? document.exitFullscreen() : feed.requestFullscreen()));
}
for (const canvas of $$('.feed.down canvas')) {
  const ctx = canvas.getContext('2d');
  const image = ctx.createImageData(canvas.width, canvas.height);
  let last = 0;
  const draw = (now = 0) => {
    if (now - last > 90 || !now) {
      last = now;
      const band = (now / 40) % canvas.height;
      for (let i = 0; i < image.data.length; i += 4) {
        const y = i / 4 / canvas.width | 0;
        const v = 24 + Math.random() * (Math.abs(y - band) < 7 ? 70 : 38);
        image.data[i] = image.data[i + 1] = v;
        image.data[i + 2] = v * 1.08;
        image.data[i + 3] = 255;
      }
      ctx.putImageData(image, 0, 0);
    }
    if (moving) requestAnimationFrame(draw);
  };
  draw();
  onMotion.push(() => moving && requestAnimationFrame(draw));
}

/* ---- service status: response times over the last two minutes ---- */
const services = $('.services');
if (services) {
  const N = 40;
  const STEP = 3000;
  const NS = 'http://www.w3.org/2000/svg';
  // A sample depends only on its time slot, so the history is still there
  // after a reload or on another page.
  const noise = (slot, salt) => {
    let h = Math.imul(slot ^ salt * 0x9e3779b1, 0x85ebca6b);
    h = Math.imul(h ^ h >>> 13, 0xc2b2ae35);
    return ((h ^ h >>> 16) >>> 0) / 2 ** 32;
  };
  for (const row of $$('[data-latency]', services)) {
    const base = +row.dataset.latency;
    const rough = $('.degraded', row) ? 0.55 : 0.16;
    const sample = (slot) => Math.round(base * (1 + (noise(slot, base) - 0.4) * rough) * (noise(slot, base + 1) < 0.06 ? 1.7 : 1));
    const history = () => {
      const last = Math.floor(Date.now() / STEP);
      return Array.from({ length: N }, (_, i) => sample(last - N + 1 + i));
    };
    let points = history();
    const svg = document.createElementNS(NS, 'svg');
    svg.setAttribute('viewBox', '0 0 120 28');
    svg.setAttribute('preserveAspectRatio', 'none');
    svg.setAttribute('role', 'img');
    const line = svg.appendChild(document.createElementNS(NS, 'polyline'));
    const dot = svg.appendChild(document.createElementNS(NS, 'line'));
    const value = document.createElement('span');
    value.className = 'ms';
    row.append(svg, value);
    let hover = null;
    const draw = () => {
      const top = Math.max(...points, base * 1.6);
      const at = (i) => [2 + i * (114 / (N - 1)), 25 - (points[i] / top) * 21];
      const i = hover ?? N - 1;
      line.setAttribute('points', points.map((_, n) => at(n).join()).join(' '));
      for (const n of [1, 2]) { dot.setAttribute(`x${n}`, at(i)[0]); dot.setAttribute(`y${n}`, at(i)[1]); }
      value.textContent = `${points[i]} ms`;
      svg.setAttribute('aria-label', `${services.dataset.label}: ${points[N - 1]} ms`);
    };
    svg.addEventListener('pointermove', (event) => {
      const box = svg.getBoundingClientRect();
      hover = Math.max(0, Math.min(N - 1, Math.round(((event.clientX - box.left) / box.width) * (N - 1))));
      draw();
    });
    svg.addEventListener('pointerleave', () => { hover = null; draw(); });
    draw();
    setInterval(() => {
      if (document.hidden) return;
      points = history();
      draw();
    }, STEP);
  }
}

/* ---- colony chart: the list of links, placed on a chart that turns ---- */
// Schematic positions, spread so that labels keep clear of each other.
const PLACES = {
  'Eridanus II': [0.1, 0.05, 0.1], Tribute: [-0.42, -0.3, 0.3], Coral: [0.5, -0.42, -0.2], Madrigal: [0.72, 0.28, 0.35],
  Skopje: [0.3, 0.55, -0.5], Cascade: [-0.75, 0.2, -0.3], 'Emerald Cove': [-0.3, 0.52, 0.55], Sedra: [-0.1, -0.68, -0.45],
  Concord: [-0.62, -0.62, -0.1], Talitsa: [0.9, -0.1, -0.55], Gao: [-0.95, -0.15, 0.4],
};
const LANES = [['Eridanus II', 'Tribute'], ['Eridanus II', 'Coral'], ['Eridanus II', 'Skopje'], ['Eridanus II', 'Madrigal'], ['Tribute', 'Concord'],
  ['Tribute', 'Gao'], ['Tribute', 'Sedra'], ['Coral', 'Talitsa'], ['Cascade', 'Gao'], ['Cascade', 'Emerald Cove'], ['Emerald Cove', 'Eridanus II'], ['Coral', 'Sedra']];
const chart = $('.colonies .chart');
if (chart && matchMedia('(width >= 48rem)').matches) {
  chart.classList.add('live');
  const canvas = document.createElement('canvas');
  chart.before(canvas);
  const stage = canvas.parentElement;
  const ctx = canvas.getContext('2d');
  const items = $$('li', chart).map((li) => {
    const name = $('a', li).firstChild.textContent.trim();
    return { li, name, count: parseInt($('span', li).textContent, 10), place: PLACES[name] ?? [0, 0, 0] };
  });
  const byName = Object.fromEntries(items.map((item) => [item.name, item]));
  const stars = Array.from({ length: 260 }, () => {
    const a = Math.random() * Math.PI * 2, y = Math.random() * 2 - 1, r = Math.sqrt(1 - y * y);
    return [Math.cos(a) * r * 1.9, y * 1.5, Math.sin(a) * r * 1.9, Math.random()];
  });
  const [mark, lane, dust] = ['--mark', '--rule', '--muted'].map(css);
  let turn = -0.35, tilt = 0.32, sway = 0, over = false, held = null, active = null, before = 0, width, height;

  const project = ([x, y, z]) => {
    const cx = x * Math.cos(turn) + z * Math.sin(turn), cz = z * Math.cos(turn) - x * Math.sin(turn);
    const cy = y * Math.cos(tilt) - cz * Math.sin(tilt), depth = y * Math.sin(tilt) + cz * Math.cos(tilt);
    const scale = 2.6 / (2.6 + depth);
    return [width * 0.53 + cx * scale * width * 0.36, height * 0.54 + cy * scale * height * 0.47, scale];
  };
  const resize = () => {
    ({ width, height } = stage.getBoundingClientRect());
    canvas.width = width * devicePixelRatio;
    canvas.height = height * devicePixelRatio;
    ctx.scale(devicePixelRatio, devicePixelRatio);
    draw();
  };
  const draw = () => {
    ctx.clearRect(0, 0, width, height);
    ctx.fillStyle = dust;
    for (const [x, y, z, size] of stars) {
      const [sx, sy, scale] = project([x, y, z]);
      ctx.globalAlpha = Math.min(0.9, size * scale * 0.8);
      ctx.fillRect(sx, sy, size > 0.9 ? 2 : 1, size > 0.9 ? 2 : 1);
    }
    ctx.globalAlpha = 1;
    for (const item of items) item.at = project(item.place);
    for (const [a, b] of LANES) {
      if (!byName[a] || !byName[b]) continue;
      ctx.strokeStyle = active && (byName[a] === active || byName[b] === active) ? mark : lane;
      ctx.lineWidth = 1.25;
      ctx.beginPath();
      ctx.moveTo(...byName[a].at);
      ctx.lineTo(...byName[b].at);
      ctx.stroke();
    }
    for (const item of items) {
      const [x, y, scale] = item.at;
      const r = (4 + Math.sqrt(item.count) * 2.2) * scale;
      ctx.beginPath();
      ctx.arc(x, y, r + 2, 0, Math.PI * 2);
      ctx.fillStyle = css('--panel');
      ctx.fill();
      ctx.beginPath();
      ctx.arc(x, y, r, 0, Math.PI * 2);
      ctx.fillStyle = mark;
      ctx.globalAlpha = item === active ? 1 : Math.min(1, scale * 0.85);
      ctx.fill();
      ctx.globalAlpha = 1;
      const room = x + r + 4 + item.li.offsetWidth < width;
      item.li.style.translate = `${room ? x + r + 4 : x - r - 4 - item.li.offsetWidth}px ${y - 13}px`;
      item.li.style.zIndex = Math.round(scale * 100);
    }
  };
  const frame = (now) => {
    // Sways rather than spins, so names stay readable, and holds still under
    // the pointer, so they can be clicked.
    if (!over && !held && !active && before) {
      const next = sway + (now - before) * 0.00016;
      turn += (Math.sin(next) - Math.sin(sway)) * 0.45;
      sway = next;
    }
    before = now;
    draw();
    if (moving && visible) requestAnimationFrame(frame);
    else before = 0;
  };
  let visible = false;
  const start = () => moving && visible && !before && requestAnimationFrame(frame);
  new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; start(); }).observe(stage);
  onMotion.push(start);
  new ResizeObserver(resize).observe(stage);
  stage.addEventListener('pointerenter', () => { over = true; });
  stage.addEventListener('pointerleave', () => { over = false; });
  for (const item of items) {
    const set = (value) => () => { active = value; draw(); };
    item.li.addEventListener('pointerenter', set(item));
    item.li.addEventListener('pointerleave', set(null));
    item.li.addEventListener('focusin', set(item));
    item.li.addEventListener('focusout', set(null));
  }
  canvas.addEventListener('pointerdown', (event) => { held = [event.clientX, event.clientY]; canvas.setPointerCapture(event.pointerId); });
  canvas.addEventListener('pointermove', (event) => {
    if (!held) return;
    turn += (event.clientX - held[0]) * 0.005;
    tilt = Math.max(-0.9, Math.min(0.9, tilt - (event.clientY - held[1]) * 0.004));
    held = [event.clientX, event.clientY];
    draw();
  });
  for (const type of ['pointerup', 'pointercancel']) canvas.addEventListener(type, () => { held = null; });
}

/* ---- greeting ---- */
const greeting = $('.greet h1');
if (greeting) {
  const hour = new Date().getHours();
  greeting.textContent = greeting.dataset[hour < 5 || hour >= 18 ? 'evening' : hour < 12 ? 'morning' : 'afternoon'];
}

/* ---- shuttles ---- */
// Minutes until the next departure, and the time it leaves.
function departure({ every, offset, late }) {
  const now = new Date();
  const minute = now.getHours() * 60 + now.getMinutes();
  const wait = ((+offset + +late - minute) % every + +every) % every;
  const leaves = (minute + wait) % 1440;
  return [wait, `${pad(leaves / 60 | 0)}:${pad(leaves % 60)}`];
}
const departures = $('.departures');
if (departures) {
  const update = () => {
    const rows = $$('li', departures).map((row) => [row, ...departure(row.dataset)]).sort((a, b) => a[1] - b[1]);
    for (const [row, wait, at] of rows) $('b', row).textContent = `${at} (${fill(departures.dataset.in, wait)})`;
    departures.replaceChildren(...rows.map(([row]) => row));
  };
  update();
  setInterval(update, 5000);
}
const shuttles = $('.shuttles');
if (shuttles) {
  for (const cell of $$('.live', shuttles)) cell.hidden = false;
  const words = shuttles.dataset;
  const show = (cell, text) => {
    if (cell.textContent === text) return;
    cell.textContent = text;
    if (moving) cell.animate([{ opacity: 0, translate: '0 -.4em' }, { opacity: 1, translate: '0 0' }], { duration: 260, easing: 'ease-out' });
  };
  const update = () => {
    for (const row of $$('tbody tr', shuttles)) {
      const late = +row.dataset.late;
      const [wait, at] = departure(row.dataset);
      show($('.next', row), `${at} (${fill(words.in, wait)})`);
      const state = row.cells[row.cells.length - 1];
      show(state, wait <= 1 ? words.boarding : late ? fill(words.late, late) : words.ontime);
      state.className = `live state ${wait <= 1 ? 'ok' : late ? 'degraded' : 'active'}`;
    }
  };
  update();
  setInterval(update, 5000);
}

/* ---- directory filter ---- */
const directory = $('#dir');
if (directory) {
  directory.closest('search').hidden = false;
  directory.addEventListener('input', () => {
    const query = directory.value.trim().toLowerCase();
    let shown = 0;
    for (const row of $$('.directory tbody tr')) {
      const [name, extension] = row.cells;
      row.hidden = !`${name.textContent} ${extension.textContent}`.toLowerCase().includes(query);
      if (!row.hidden) shown++;
    }
    $('#dir-none').hidden = shown > 0;
  });
}

/* ---- sortable results ---- */
for (const table of $$('.sortable')) {
  const body = table.tBodies[0];
  if (body.rows.length < 2) continue;
  $$('thead th', table).forEach((head, column) => {
    const button = document.createElement('button');
    button.type = 'button';
    button.textContent = head.textContent;
    button.title = `${table.dataset.sort} ${head.textContent}`;
    head.replaceChildren(button);
    button.addEventListener('click', () => {
      const down = head.getAttribute('aria-sort') === 'ascending';
      for (const other of $$('thead th', table)) other.removeAttribute('aria-sort');
      head.setAttribute('aria-sort', down ? 'descending' : 'ascending');
      const text = (row) => row.cells[column].textContent;
      body.append(...[...body.rows].sort((a, b) => text(a).localeCompare(text(b)) * (down ? -1 : 1)));
    });
  });
}

/* ---- tickets: opened from a link, or written here ---- */
const queue = $('#tickets');
if (queue) {
  const form = $('#ticket-form');
  const mine = JSON.parse(localStorage.getItem('tickets') ?? '[]');
  const names = Object.fromEntries($$('option', form).map((option) => [option.value, option]));
  // Same shape as the rows the server sends; text only ever goes in as text.
  const add = (ticket) => {
    const model = $('details[data-state="open"]', queue) ?? $('details', queue);
    const row = model.cloneNode(true);
    const [tile, words] = $$('summary > span', row);
    row.id = ticket.id;
    row.open = false;
    row.dataset.state = 'open';
    $('.high', row)?.remove();
    tile.className = `tile ${ticket.team}`;
    $('use', tile).setAttribute('href', `assets/ui/icons.svg#${names[ticket.team].dataset.icon}`);
    $('strong', words).textContent = ticket.title;
    $('small', words).textContent = `${ticket.id}, ${names[ticket.team].textContent}, ${clock.dataset.date}`;
    const entry = $('.log li', row);
    const log = [[form.dataset.you, ticket.text], [names[ticket.team].textContent, form.dataset.auto]].map(([who, text]) => {
      const item = entry.cloneNode(true);
      $('strong', item).textContent = who;
      $('time', item).textContent = ticket.when;
      $('p', item).textContent = text;
      return item;
    });
    $('.log', row).replaceChildren(...log);
    queue.prepend(row);
    return row;
  };
  for (const ticket of mine) add(ticket);
  $('#ticket-new').hidden = false;
  form.addEventListener('close', () => {
    if (form.returnValue !== 'send') return;
    const [title, team, text] = ['#t-title', '#t-team', '#t-text'].map((id) => $(id).value);
    const now = new Date();
    const ticket = { id: `SUP-${3319 + mine.length}`, title, team, text, when: `${clock.dataset.date.slice(5)} ${pad(now.getHours())}:${pad(now.getMinutes())}` };
    mine.push(ticket);
    localStorage.setItem('tickets', JSON.stringify(mine));
    add(ticket).open = true;
    $('form', form).reset();
    form.returnValue = '';
    document.dispatchEvent(new CustomEvent('tickets'));
    say(form.dataset.done.replace('%s', ticket.id));
  });
  const reveal = () => {
    const target = location.hash.startsWith('#SUP-') && document.getElementById(location.hash.slice(1));
    if (target) { target.open = true; target.scrollIntoView({ block: 'center' }); }
  };
  addEventListener('hashchange', reveal);
  reveal();
}

/* ---- copy a case reference ---- */
const copy = $('#copy');
if (copy) {
  copy.addEventListener('click', async () => {
    const { text, done } = copy.dataset;
    // The clipboard API needs https, which these terminals do not have.
    try {
      await navigator.clipboard.writeText(text);
    } catch {
      const field = Object.assign(document.createElement('textarea'), { value: text });
      copy.after(field);
      field.select();
      document.execCommand('copy');
      field.remove();
      copy.focus();
    }
    say(done);
  });
}

/* ---- file card: another try at reading the damaged photo ---- */
const reread = $('#reread');
if (reread) {
  const image = $('.scan img');
  const state = $('#reread-state');
  const BLOCKS = 96;
  // The damage is on the media, so a card always fails with the same count.
  const damaged = 41 + ([...reread.dataset.ref].reduce((n, c) => n * 31 + c.charCodeAt(0) >>> 0, 7) % 38);
  reread.hidden = false;
  reread.addEventListener('click', () => {
    reread.disabled = true;
    const canvas = document.createElement('canvas');
    canvas.width = 508;
    canvas.height = 323;
    $('.scan').append(canvas);
    const ctx = canvas.getContext('2d');
    const started = performance.now();
    const time = 4200;
    const step = (now) => {
      const done = Math.min(1, (now - started) / time);
      const line = canvas.height * done;
      ctx.drawImage(image, 27, 70, 508, 323, 0, 0, 508, 323);
      ctx.fillStyle = css('--bg');
      ctx.fillRect(0, line, 508, 323);
      for (let y = Math.max(0, line - 46) & ~3; y < line; y += 4) {
        ctx.drawImage(image, 27, 70 + y, 508, 4, (Math.random() - 0.5) * 70, y, 508, 4);
      }
      ctx.fillStyle = css('--link');
      ctx.fillRect(0, line, 508, 1.5);
      state.textContent = fill(reread.dataset.reading, Math.min(BLOCKS, 1 + Math.floor(done * BLOCKS)));
      if (done < 1) return requestAnimationFrame(step);
      canvas.remove();
      state.textContent = fill(reread.dataset.failed, damaged);
      reread.disabled = false;
    };
    if (moving) requestAnimationFrame(step);
    else {
      canvas.remove();
      state.textContent = fill(reread.dataset.failed, damaged);
      reread.disabled = false;
    }
  });
}

/* ---- ping output arrives a line at a time ---- */
const stream = $('.stream');
if (stream && moving) {
  const lines = stream.textContent.trimEnd().split('\n');
  stream.style.minBlockSize = `${stream.offsetHeight}px`;
  stream.textContent = '';
  lines.forEach((line, n) => setTimeout(() => stream.append(`${line}\n`), n * 170));
}

setMotion(moving);

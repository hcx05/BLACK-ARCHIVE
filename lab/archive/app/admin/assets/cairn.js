// CAIRN front end. Every page is complete without this file.
const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
const calm = matchMedia('(prefers-reduced-motion: reduce)');
const settings = { positive: false, zoom: 1, grain: true, ...JSON.parse(localStorage.getItem('reader') ?? '{}') };
const remember = (change) => localStorage.setItem('reader', JSON.stringify(Object.assign(settings, change)));

/* ---- session ---- */
const signOut = $('#sign-out');
if (signOut) {
  signOut.hidden = false;
  signOut.addEventListener('click', () => {
    document.cookie = 'cairn_session=; Path=/; Max-Age=0';
    sessionStorage.removeItem('opened');
    location.assign('/');
  });
}

/* ---- index: find and sort ---- */
const filter = $('#filter');
if (filter) {
  const body = $('.records tbody');
  filter.closest('search').hidden = false;
  filter.addEventListener('input', () => {
    const query = filter.value.trim().toLowerCase();
    let shown = 0;
    for (const row of body.rows) {
      row.hidden = !row.textContent.toLowerCase().includes(query);
      if (!row.hidden) shown++;
    }
    $('#no-match').hidden = shown > 0;
  });
  $$('.records thead th').forEach((head, column) => {
    const button = document.createElement('button');
    button.type = 'button';
    button.textContent = head.textContent;
    head.replaceChildren(button);
    button.addEventListener('click', () => {
      const down = head.getAttribute('aria-sort') === 'ascending';
      for (const other of $$('.records thead th')) other.removeAttribute('aria-sort');
      head.setAttribute('aria-sort', down ? 'descending' : 'ascending');
      const text = (row) => row.cells[column].textContent;
      body.append(...[...body.rows].sort((a, b) => text(a).localeCompare(text(b)) * (down ? -1 : 1)));
    });
  });

  const opened = +(sessionStorage.getItem('opened') ?? Date.now());
  sessionStorage.setItem('opened', opened);
  const uptime = $('#uptime');
  uptime.hidden = false;
  const clock = () => { $('dd', uptime).textContent = new Date(Date.now() - opened).toISOString().slice(11, 19); };
  clock();
  setInterval(clock, 1000);

  $('.climate').hidden = false;
  for (const row of $$('.climate dl div')) {
    const { base, swing, unit } = row.dataset;
    const N = 45;
    let drift = 0;
    const next = () => {
      drift = drift * 0.86 + (Math.random() - 0.5) * swing * 0.7;
      return +base + drift;
    };
    const points = Array.from({ length: N }, next);
    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('viewBox', '0 0 120 28');
    svg.setAttribute('preserveAspectRatio', 'none');
    svg.setAttribute('aria-hidden', 'true');
    const line = svg.appendChild(document.createElementNS(svg.namespaceURI, 'polyline'));
    $('dt', row).after(svg);
    let hover = null;
    const draw = () => {
      line.setAttribute('points', points.map((v, i) => `${(i * 120) / (N - 1)},${14 - ((v - base) / swing) * 11}`).join(' '));
      $('dd', row).textContent = points[hover ?? N - 1].toFixed(1) + unit;
    };
    svg.addEventListener('pointermove', (event) => {
      const box = svg.getBoundingClientRect();
      hover = Math.max(0, Math.min(N - 1, Math.round(((event.clientX - box.left) / box.width) * (N - 1))));
      draw();
    });
    svg.addEventListener('pointerleave', () => { hover = null; draw(); });
    draw();
    setInterval(() => { if (!document.hidden) { points.push(next()); points.shift(); draw(); } }, 4000);
  }
}

/* ---- microfilm reader ---- */
const film = $('.film');
if (film) {
  const gate = $('.gate', film);
  const sheet = $('.sheet', film);
  const canvas = $('canvas', gate);
  const ctx = canvas.getContext('2d');
  $('.controls', film).hidden = false;

  const swap = (button) => {
    const text = button.textContent;
    button.textContent = button.dataset.other;
    button.dataset.other = text;
  };
  const polarity = $('#polarity');
  const setPolarity = (positive) => { film.classList.toggle('positive', positive); swap(polarity); };
  if (settings.positive) setPolarity(true);
  polarity.addEventListener('click', () => { remember({ positive: !settings.positive }); setPolarity(settings.positive); });

  const setZoom = (zoom) => {
    remember({ zoom: Math.min(2, Math.max(0.7, zoom)) });
    sheet.style.setProperty('--zoom', settings.zoom);
  };
  setZoom(settings.zoom);
  $('#larger').addEventListener('click', () => setZoom(settings.zoom + 0.1));
  $('#smaller').addEventListener('click', () => setZoom(settings.zoom - 0.1));

  const focus = $('#focus');
  const setFocus = () => sheet.style.setProperty('--focus', Math.abs(focus.value) * 0.32);
  focus.addEventListener('input', setFocus);
  $('#lamp').addEventListener('input', (event) => sheet.style.setProperty('--lamp', event.target.value / 100));
  // A new frame comes up soft and settles into focus.
  if (!calm.matches) sheet.animate([{ filter: 'blur(5px) brightness(.55)' }, { filter: 'blur(0) brightness(1)' }], { duration: 650, easing: 'ease-out' });

  // Film grain, dust and scratches: a few prepared frames shown in turn.
  const W = 420, H = 380;
  canvas.width = W;
  canvas.height = H;
  const scratches = Array.from({ length: 4 }, () => [Math.random() * W, Math.random() * 0.5 + 0.2]);
  const frames = Array.from({ length: 8 }, () => {
    const frame = new OffscreenCanvas(W, H);
    const pen = frame.getContext('2d');
    const image = pen.createImageData(W, H);
    for (let i = 0; i < image.data.length; i += 4) {
      image.data[i] = image.data[i + 1] = image.data[i + 2] = 190;
      image.data[i + 3] = Math.random() ** 3 * 62;
    }
    pen.putImageData(image, 0, 0);
    pen.strokeStyle = pen.fillStyle = 'rgb(200 205 205 / .4)';
    pen.lineWidth = 0.6;
    for (const [x, length] of scratches) {
      const at = x + (Math.random() - 0.5) * 1.5, top = Math.random() * H * (1 - length);
      pen.beginPath();
      pen.moveTo(at, top);
      pen.lineTo(at + 0.8, top + H * length);
      pen.stroke();
    }
    for (let n = 0; n < 5; n++) {
      pen.beginPath();
      pen.ellipse(Math.random() * W, Math.random() * H, Math.random() * 1.6 + 0.3, Math.random() + 0.3, Math.random() * 3, 0, 7);
      pen.fill();
    }
    return frame;
  });
  let shown = 0, last = 0;
  const draw = () => {
    ctx.clearRect(0, 0, W, H);
    if (settings.grain) ctx.drawImage(frames[shown++ % frames.length], 0, 0);
  };
  const run = (now) => {
    if (!settings.grain) return;
    if (now - last > 110) { last = now; draw(); }
    requestAnimationFrame(run);
  };
  const setGrain = () => { draw(); if (settings.grain && !calm.matches) requestAnimationFrame(run); };
  const grain = $('#grain');
  if (!settings.grain) swap(grain);
  setGrain();
  grain.addEventListener('click', () => { remember({ grain: !settings.grain }); swap(grain); setGrain(); });

  const viewer = $('#viewer');
  $('figure a')?.addEventListener('click', (event) => {
    event.preventDefault();
    $('img', viewer).src = event.currentTarget.href;
    viewer.showModal();
  });
  viewer.addEventListener('click', (event) => { if (event.target === viewer) viewer.close(); });
  addEventListener('keydown', (event) => {
    if (event.target.closest('input, dialog') || event.ctrlKey || event.metaKey || event.altKey) return;
    const link = { ArrowLeft: '[rel="prev"]', ArrowRight: '[rel="next"]' }[event.key];
    if (link) $(link, film)?.click();
  });
}

/* ---- which way the film winds between two records ---- */
const number = (url) => +(/\/records\/(\d+)/.exec(url ?? '')?.[1] ?? NaN);
addEventListener('pagereveal', (event) => {
  const from = number(globalThis.navigation?.activation?.from?.url), to = number(location.href);
  if (event.viewTransition && from && to) event.viewTransition.types.add(to > from ? 'next' : 'prev');
});

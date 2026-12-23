// ROSTER terminal front-end. Everything here is enhancement only: every page
// is complete and usable without script.
const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

// Q / E step through the tab bar, as the key caps either side of it say.
const tabs = [...document.querySelectorAll('.tabs a')];
addEventListener('keydown', (e) => {
  if (e.ctrlKey || e.metaKey || e.altKey || e.target.closest('input, textarea, select')) return;
  const step = { q: -1, e: 1 }[e.key.toLowerCase()];
  if (!step || !tabs.length) return;
  const at = tabs.findIndex((t) => t.hasAttribute('aria-current'));
  tabs[(at + step + tabs.length) % tabs.length].click();
});

// Projection sphere behind the regional chart: a subdivided icosahedron.
function icosphere(depth) {
  const p = (1 + Math.sqrt(5)) / 2;
  const norm = (v) => { const l = Math.hypot(...v); return v.map((n) => n / l); };
  const pts = [[-1, p, 0], [1, p, 0], [-1, -p, 0], [1, -p, 0], [0, -1, p], [0, 1, p],
    [0, -1, -p], [0, 1, -p], [p, 0, -1], [p, 0, 1], [-p, 0, -1], [-p, 0, 1]].map(norm);
  let faces = [[0, 11, 5], [0, 5, 1], [0, 1, 7], [0, 7, 10], [0, 10, 11], [1, 5, 9], [5, 11, 4],
    [11, 10, 2], [10, 7, 6], [7, 1, 8], [3, 9, 4], [3, 4, 2], [3, 2, 6], [3, 6, 8], [3, 8, 9],
    [4, 9, 5], [2, 4, 11], [6, 2, 10], [8, 6, 7], [9, 8, 1]];
  const seen = new Map();
  const mid = (a, b) => {
    const k = a < b ? `${a},${b}` : `${b},${a}`;
    if (!seen.has(k)) seen.set(k, pts.push(norm(pts[a].map((n, i) => n + pts[b][i]))) - 1);
    return seen.get(k);
  };
  while (depth--) {
    faces = faces.flatMap(([a, b, c]) => {
      const x = mid(a, b), y = mid(b, c), z = mid(c, a);
      return [[a, x, z], [b, y, x], [c, z, y], [x, y, z]];
    });
  }
  const edges = new Set();
  for (const f of faces) for (let i = 0; i < 3; i++) edges.add([f[i], f[(i + 1) % 3]].sort((m, n) => m - n).join());
  return { pts, edges: [...edges].map((e) => e.split(',').map(Number)) };
}

for (const canvas of document.querySelectorAll('canvas.holo')) {
  const { pts, edges } = icosphere(2);
  const ctx = canvas.getContext('2d');
  const draw = () => {
    const size = canvas.clientWidth;
    if (!size) return;
    const px = Math.round(size * devicePixelRatio);
    if (canvas.height !== px) canvas.width = canvas.height = px;
    // Driven by wall-clock time so the globe keeps its angle across page loads.
    const a = calm ? 0.6 : (Date.now() / 60000) % 1 * Math.PI * 2;
    const r = px * 0.437, c = px / 2, tilt = 0.32;
    const flat = pts.map(([x, y, z]) => {
      const x1 = x * Math.cos(a) + z * Math.sin(a), z1 = z * Math.cos(a) - x * Math.sin(a);
      return [c + x1 * r, c + (y * Math.cos(tilt) - z1 * Math.sin(tilt)) * r, z1 * Math.cos(tilt) + y * Math.sin(tilt)];
    });
    ctx.clearRect(0, 0, px, px);
    ctx.lineWidth = devicePixelRatio * 0.7;
    for (const front of [false, true]) {
      ctx.strokeStyle = front ? 'rgb(126 190 228 / .26)' : 'rgb(80 140 180 / .10)';
      ctx.beginPath();
      for (const [m, n] of edges) {
        if ((flat[m][2] + flat[n][2] > 0) !== front) continue;
        ctx.moveTo(flat[m][0], flat[m][1]);
        ctx.lineTo(flat[n][0], flat[n][1]);
      }
      ctx.stroke();
    }
    ctx.fillStyle = 'rgb(214 238 250 / .8)';
    const d = devicePixelRatio * (size > 400 ? 1.7 : 1.1);
    for (const [x, y, z] of flat) if (z > 0) ctx.fillRect(x - d / 2, y - d / 2, d, d);
  };
  draw();
  addEventListener('resize', draw);
  if (!calm) setInterval(() => { if (!document.hidden) requestAnimationFrame(draw); }, 50);
}

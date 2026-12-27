// Weather over the station picture on the first page: fine snow, two banks of
// fog in the trees and slow cloud shadow. The picture itself is never changed,
// and nothing here loops visibly. With reduced motion set, it stays a still.
(function(){
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var scene = document.querySelector('.station');

  function rand(a, b){ return a + Math.random() * (b - a); }

  // A strip of soft cloud whose left and right edges meet, faded top and bottom.
  function bank(r, g, b, low, high){
    var W = 512, H = 128, n = new Float32Array(W * H), amp = 1, sum = 0;
    for (var cells = 4; cells <= 64; cells *= 2){
      var rows = Math.max(2, cells / 4 + 1), grid = [];
      for (var i = 0; i < cells * (rows + 1); i++) grid.push(Math.random());
      for (var y = 0; y < H; y++){
        var fy = y / H * (rows - 1), y0 = Math.floor(fy), ty = fy - y0;
        ty = ty * ty * (3 - 2 * ty);
        for (var x = 0; x < W; x++){
          var fx = x / W * cells, x0 = Math.floor(fx), tx = fx - x0, x1 = (x0 + 1) % cells;
          tx = tx * tx * (3 - 2 * tx);
          var a = grid[y0 * cells + x0], c = grid[y0 * cells + x1];
          var d = grid[(y0 + 1) * cells + x0], e = grid[(y0 + 1) * cells + x1];
          n[y * W + x] += amp * ((a + (c - a) * tx) * (1 - ty) + (d + (e - d) * tx) * ty);
        }
      }
      sum += amp;
      amp *= 0.55;
    }
    var tile = document.createElement('canvas');
    tile.width = W; tile.height = H;
    var ctx = tile.getContext('2d'), px = ctx.createImageData(W, H);
    for (var k = 0; k < n.length; k++){
      var v = Math.min(1, Math.max(0, (n[k] / sum - low) / (high - low)));
      var edge = Math.sin(Math.PI * Math.floor(k / W) / (H - 1));
      px.data[k * 4] = r; px.data[k * 4 + 1] = g; px.data[k * 4 + 2] = b;
      px.data[k * 4 + 3] = 255 * v * v * (3 - 2 * v) * edge;
    }
    ctx.putImageData(px, 0, 0);
    return 'url(' + tile.toDataURL() + ')';
  }

  [['cloud', bank(6, 10, 15, 0.35, 0.75)],
   ['fog far', bank(142, 162, 178, 0.38, 0.8)],
   ['fog near', bank(150, 168, 182, 0.42, 0.8)]].forEach(function(l){
    var el = document.createElement('i');
    el.className = 'drift ' + l[0];
    el.style.backgroundImage = l[1];
    scene.appendChild(el);
  });

  var snow = document.createElement('canvas');
  snow.className = 'snow';
  scene.appendChild(snow);
  var ctx = snow.getContext('2d'), W, H, flakes;

  function flake(){
    var near = Math.pow(Math.random(), 2.2);      // mostly distant, a few close
    return {
      x: rand(0, W), y: rand(0, H), r: 0.6 + near * 1.8, a: 0.45 + near * 0.4,
      vx: -(9 + near * 30), vy: 13 + near * 34, sway: rand(2, 9), t: rand(0, 6.28), w: rand(0.4, 1.1)
    };
  }
  function resize(){
    var dpr = Math.min(2, window.devicePixelRatio || 1);
    W = scene.clientWidth; H = scene.clientHeight;
    snow.width = W * dpr; snow.height = H * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    ctx.fillStyle = '#dfe8ee';
    flakes = [];
    for (var i = Math.min(420, Math.round(W * H / 2400)); i > 0; i--) flakes.push(flake());
  }
  var last = 0;
  function draw(now){
    if (!scene.isConnected) return;               // another page has taken its place
    var dt = Math.min(0.05, (now - last) / 1000);
    last = now;
    ctx.clearRect(0, 0, W, H);
    flakes.forEach(function(f){
      f.t += f.w * dt;
      f.x += (f.vx + Math.cos(f.t) * f.sway) * dt;
      f.y += f.vy * dt;
      if (f.y > H + 4){ f.y = -4; f.x = rand(0, W * 1.15); }
      if (f.x < -4) f.x = W + 4;
      ctx.globalAlpha = f.a;
      ctx.beginPath();
      ctx.arc(f.x, f.y, f.r, 0, 6.2832);
      ctx.fill();
    });
    requestAnimationFrame(draw);
  }
  resize();
  window.addEventListener('resize', function(){
    if (!scene.isConnected) return;
    if (scene.clientWidth !== W || scene.clientHeight !== H) resize();
  });
  requestAnimationFrame(draw);
})();

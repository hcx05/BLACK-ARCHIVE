// Bad reception on the transmission page. The picture is steady most of the
// time; now and then it loses sync and tears sideways for about half a second,
// or part of it breaks up into coarse blocks. Both are drawn on throwaway
// copies laid over the page, so the text underneath is never touched. With
// reduced motion set, neither happens.
(function(){
  var layer = document.createElement('div');
  layer.className = 'crt';
  layer.setAttribute('aria-hidden', 'true');
  document.body.appendChild(layer);

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  function rand(a, b){ return a + Math.random() * (b - a); }

  // white dropout streaks, shown only along the tear
  var tile = document.createElement('canvas');
  tile.width = 512; tile.height = 48;
  var ctx = tile.getContext('2d');
  for (var i = 0; i < 420; i++){
    ctx.fillStyle = 'rgba(255,255,255,' + rand(0.15, 0.95).toFixed(2) + ')';
    ctx.fillRect(rand(-40, 512), Math.floor(rand(0, 48)), rand(3, 60), 1);
  }
  layer.style.setProperty('--streaks', 'url(' + tile.toDataURL() + ')');

  // Cut the visible screen into strips, each holding its own copy of the page.
  function slice(){
    var page = document.createElement('div');
    page.className = 'crt-page';
    page.style.top = -window.scrollY + 'px';
    page.appendChild(document.querySelector('.lang-switch').cloneNode(true));
    page.appendChild(document.querySelector('main').cloneNode(true));
    page.querySelectorAll('[id],[data-i18n]').forEach(function(el){
      el.removeAttribute('id');
      el.removeAttribute('data-i18n');
    });
    var strips = [], y = 0, H = window.innerHeight;
    while (y < H){
      var h = Math.min(H - y, Math.round(Math.random() < 0.6 ? rand(5, 18) : rand(24, 70)));
      var strip = document.createElement('div');
      strip.className = 'crt-strip';
      strip.style.cssText = 'top:' + y + 'px;height:' + h + 'px';
      var pic = document.createElement('div');
      pic.className = 'crt-picture';
      pic.style.top = -y + 'px';
      pic.appendChild(page.cloneNode(true));
      strip.appendChild(pic);
      layer.appendChild(strip);
      strips.push({ y: y, pic: pic });
      y += h;
    }
    return strips;
  }

  function tear(){
    var H = window.innerHeight, W = Math.min(window.innerWidth, 1400);
    var strips = slice();
    var bar = document.createElement('i');
    bar.className = 'crt-bar';
    layer.appendChild(bar);

    var frames = Math.round(rand(7, 13));
    var at = rand(0.1, 0.75) * H;                 // where the picture breaks
    var drift = rand(-0.05, 0.05) * H;
    var side = Math.random() < 0.5 ? -1 : 1;
    var slip = Math.random() < 0.45 ? Math.floor(rand(2, frames - 1)) : -1;

    (function frame(n){
      if (n >= frames){ layer.textContent = ''; return later(); }
      var pull = side * W * rand(0.05, 0.2) * (n % 4 === 3 ? 0.15 : 1);
      var fall = H * rand(0.08, 0.3);             // how fast lines lock on again
      var roll = n === slip || n === slip + 1 ? side * H * rand(0.05, 0.12) : 0;
      strips.forEach(function(s){
        var d = s.y - at;
        var x = d >= 0 ? pull * Math.exp(-d / fall) : 0;
        if (Math.random() < 0.12) x += rand(-0.03, 0.03) * W;
        s.pic.style.transform = 'translate(' + x.toFixed(1) + 'px,' + roll.toFixed(1) + 'px)';
      });
      bar.style.top = at - 6 + 'px';
      bar.style.height = rand(8, 30) + 'px';
      bar.style.backgroundPosition = Math.floor(rand(0, 512)) + 'px ' + Math.floor(rand(0, 48)) + 'px';
      at += drift;
      setTimeout(function(){ frame(n + 1); }, rand(35, 75));
    })(0);
  }

  var logo = new Image();
  logo.src = getComputedStyle(document.body, '::before').backgroundImage.slice(5, -2);

  // The visible page, drawn by hand so that it can be averaged into blocks.
  function draw(ctx, W, H){
    ctx.fillStyle = '#000';
    ctx.fillRect(0, 0, W, H);
    if (logo.naturalWidth){
      var h = Math.min(H * 0.76, W * 1.1), w = h * logo.naturalWidth / logo.naturalHeight;
      ctx.globalAlpha = 0.05;
      ctx.drawImage(logo, (W - w) / 2, (H - h) / 2, w, h);
      ctx.globalAlpha = 1;
    }
    ctx.textBaseline = 'middle';
    var walk = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT), range = document.createRange();
    while (walk.nextNode()){
      var n = walk.currentNode, box = n.parentNode.getBoundingClientRect();
      if (!n.data.trim() || !box.height || box.bottom < 0 || box.top > H || layer.contains(n)) continue;
      var css = getComputedStyle(n.parentNode);
      if (css.visibility === 'hidden') continue;
      ctx.font = css.fontWeight + ' ' + css.fontSize + ' ' + css.fontFamily;
      ctx.fillStyle = css.color;
      for (var i = 0; i < n.data.length; i++){
        if (n.data[i] === ' ') continue;
        range.setStart(n, i);
        range.setEnd(n, i + 1);
        var r = range.getBoundingClientRect();
        if (r.bottom > 0 && r.top < H) ctx.fillText(n.data[i], r.left, (r.top + r.bottom) / 2);
      }
    }
    ctx.fillStyle = '#5c5c5c';
    document.querySelectorAll('main .rule').forEach(function(el){
      var r = el.getBoundingClientRect();
      for (var x = r.left; x < r.right; x += 10) ctx.fillRect(x, (r.top + r.bottom) / 2, 6, 1);
    });
  }

  function blocks(){
    var W = window.innerWidth, H = window.innerHeight;
    var out = document.createElement('canvas');
    out.className = 'crt-blocks';
    layer.appendChild(out);
    var frames = Math.round(rand(6, 12)), middle = rand(0.15, 0.85), reach = rand(0.14, 0.4);
    var strong = rand(9, 15);

    (function frame(n){
      if (n >= frames){ out.remove(); return later(); }
      // worst in the middle of the dropout, finer blocks as it comes and goes
      var swell = Math.sin(Math.PI * (n + 0.5) / frames);
      var cell = Math.round(6 + (strong - 6) * swell);
      var cols = Math.ceil(W / cell), rows = Math.ceil(H / cell);
      var from = document.createElement('canvas');
      from.width = cols * 8; from.height = rows * 8;
      var ctx = from.getContext('2d');
      ctx.scale(8 / cell, 8 / cell);
      draw(ctx, W, H);
      for (var s = 4; s >= 1; s /= 2){            // halve three times: every block is a true average
        var half = document.createElement('canvas');
        half.width = cols * s; half.height = rows * s;
        half.getContext('2d').drawImage(from, 0, 0, half.width, half.height);
        from = half;
      }
      out.width = cols; out.height = rows;
      out.style.width = cols * cell + 'px';
      out.style.height = rows * cell + 'px';
      var to = out.getContext('2d');
      to.drawImage(from, 0, 0);
      to.globalCompositeOperation = 'lighter';    // thin letters average out too dark
      to.drawImage(from, 0, 0);
      to.globalCompositeOperation = 'source-over';
      for (var y = 0; y < rows; y += 2){
        var near = 1 - Math.abs(y / rows - middle) / reach;
        for (var x = 0, w; x < cols; x += w){
          w = Math.round(rand(3, 11));
          if (Math.random() > near * 1.7 * (0.35 + swell)) to.clearRect(x, y, w, 2);
          else if (Math.random() < 0.08){         // a block that landed in the wrong place
            to.clearRect(x, y, w, 2);
            to.drawImage(from, Math.max(0, x - 6), Math.max(0, y - 4), w, 2, x, y, w, 2);
          }
        }
      }
      setTimeout(function(){ frame(n + 1); }, rand(70, 150));
    })(0);
  }

  function later(){
    // long quiet stretches; a tear about twice a minute, blocks a little more often
    setTimeout(function(){
      if (document.hidden) return later();
      if (Math.random() < 0.45) tear(); else blocks();
    }, rand(8000, 18000));
  }
  later();
})();

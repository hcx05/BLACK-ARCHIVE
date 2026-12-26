// Old-television look for the transmission page. The picture is steady most of
// the time; now and then it loses sync and tears sideways for about half a
// second. The tear is drawn on throwaway copies laid over the page, so the text
// underneath is never touched. With reduced motion set, nothing tears.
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
    if (document.hidden) return later();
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

  function later(){
    // mostly long quiet stretches, sometimes a second tear right behind the first
    setTimeout(tear, Math.random() < 0.25 ? rand(250, 700) : rand(4000, 11000));
  }
  setTimeout(tear, 900);
})();

// Bad reception on the transmission page. The picture is steady most of the
// time; now and then the signal weakens and the page is shown the way an old
// television would show it. As in a real set, everything follows from the
// signal: noise is added along the scan lines, and once the sync pulses drown
// in it the lines no longer start in the right place. They run off sideways,
// then the oscillator catches again and the error dies away over a few lines.
// The page underneath is never touched. Without WebGL, or with reduced motion
// set, nothing happens.
(function(){
  var layer = document.createElement('div');
  layer.className = 'crt';
  layer.setAttribute('aria-hidden', 'true');
  document.body.appendChild(layer);
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var screen = document.createElement('canvas');
  var gl = screen.getContext('webgl', {antialias: false, alpha: false});
  if (!gl) return;

  var VERT = 'attribute vec2 a;varying vec2 uv;void main(){uv=vec2(a.x*.5+.5,.5-a.y*.5);gl_Position=vec4(a,0.,1.);}';
  var FRAG = `precision highp float;
varying vec2 uv;
uniform sampler2D page, lines;   // lines: start of each scan line, and how much noise is on it
uniform vec2 size;               // screen, in device pixels
uniform float tall, px;          // height of a scan line, device pixels per CSS pixel
uniform float seed, place, weak, roll, band;

float hash(vec3 p){ p = fract(p * .1031); p += dot(p, p.zyx + 31.32); return fract((p.x + p.y) * p.z); }
float soft(vec2 p, float s){
  vec2 i = floor(p), f = fract(p); f = f * f * (3. - 2. * f);
  return mix(mix(hash(vec3(i, s)), hash(vec3(i + vec2(1, 0), s)), f.x),
             mix(hash(vec3(i + vec2(0, 1), s)), hash(vec3(i + vec2(1, 1), s)), f.x), f.y);
}
// Noise as the tube draws it: random along the line, no faster than the set can
// follow, and unrelated to the line above.
float along(float x, float line, float s){
  x += hash(vec3(line, s, 7.)) * 50.;
  float i = floor(x), f = fract(x); f = f * f * (3. - 2. * f);
  return mix(hash(vec3(i, line, s)), hash(vec3(i + 1., line, s)), f);
}
float grain(float x, float line){ return along(x / (2.5 * px), line, seed) * .74 + along(x / (6.5 * px), line, seed + 3.) * .26; }
float picture(vec2 p){ return p.x < 0. || p.x > size.x ? 0. : texture2D(page, p / size).r; }

void main(){
  vec2 p = uv * size;
  float line = floor(p.y / tall);
  vec4 k = texture2D(lines, vec2((line + .5) / 512., .5));
  float shift = ((k.r * 65280. + k.g * 255.) / 65535. - .5) * 2. * size.x;
  float noise = k.b;

  // what the beam is reading now, with the blank gap after every line and field
  vec2 q = vec2(mod(p.x - shift, size.x * 1.14), mod(p.y + roll * size.y * 1.09, size.y * 1.09));
  float live = step(q.x, size.x) * step(q.y, size.y);
  float w = px * (.25 + 2.2 * noise);
  float pic = picture(q) * .4 + (picture(q - vec2(w, 0)) + picture(q + vec2(w, 0))) * .22 + (picture(q - vec2(w * 2., 0)) + picture(q + vec2(w * 2., 0))) * .08;
  float ghost = picture(q - vec2(13. * px, 0)) * .30 - picture(q - vec2(27. * px, 0)) * .12;
  float sig = live * (.055 * weak + pic * (1. - .2 * noise) + ghost * weak);

  // the beam is round and wider than a line, so neighbouring lines run together
  float in_line = fract(p.y / tall) - .5, side = in_line < 0. ? -1. : 1.;
  float g = mix(grain(p.x, line), grain(p.x, line + side), .5 * smoothstep(.12, .62, abs(in_line)));
  g = .10 + .90 * smoothstep(.16, .86, g);
  // the light and dark areas a lost station leaves behind the snow
  vec2 f = p / size;
  float wide = soft(vec2(f.x * 5.5, place), 1.), bars = soft(vec2(f.x * 170., place), 2.);
  float lit = .66 + .50 * wide * wide + .55 * pow(soft(f * vec2(4., 3.5) + place, 3.), 3.);
  lit += .55 * bars * smoothstep(.055, .0, abs(f.x - fract(place * 7.31)));
  lit += .50 * exp(-pow((f.y - band) / .035, 2.));
  lit *= .86 + .28 * soft(vec2(place, f.y * 6. + seed), 4.);
  float snow = g * lit * (.86 + .5 * live * pic);
  // drop-outs: a stretch of one line goes white
  float gap = step(1. - .018 * noise, hash(vec3(line, seed, 11.))) * smoothstep(.5, .85, soft(vec2(f.x * 7., line), seed)) * (.4 + .6 * g);

  float c = mix(sig, snow + live * pic * .30, noise) + gap * .55 * noise + (g - .42) * .10 * weak * (1. - noise);
  c *= 1. - .8 * weak * in_line * in_line;                            // the dark between two lines
  vec2 v = f * 2. - 1.;
  c *= 1. - .45 * weak * smoothstep(.75, 1.9, dot(v * v, v * v));
  gl_FragColor = vec4(vec3(c), 1.);
}`;
  function shader(type, src){
    var s = gl.createShader(type);
    gl.shaderSource(s, src);
    gl.compileShader(s);
    return s;
  }
  var prog = gl.createProgram();
  gl.attachShader(prog, shader(gl.VERTEX_SHADER, VERT));
  gl.attachShader(prog, shader(gl.FRAGMENT_SHADER, FRAG));
  gl.linkProgram(prog);
  if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) return;
  gl.useProgram(prog);
  gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
  gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
  gl.enableVertexAttribArray(gl.getAttribLocation(prog, 'a'));
  gl.vertexAttribPointer(gl.getAttribLocation(prog, 'a'), 2, gl.FLOAT, false, 0, 0);
  var at = {};
  ['page', 'lines', 'size', 'tall', 'px', 'seed', 'place', 'weak', 'roll', 'band'].forEach(function(n){ at[n] = gl.getUniformLocation(prog, n); });
  [gl.LINEAR, gl.NEAREST].forEach(function(filter, unit){
    gl.activeTexture(gl.TEXTURE0 + unit);
    gl.bindTexture(gl.TEXTURE_2D, gl.createTexture());
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, filter);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, filter);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
  });
  gl.uniform1i(at.page, 0);
  gl.uniform1i(at.lines, 1);

  function rand(a, b){ return a + Math.random() * (b - a); }
  function bell(){ return (Math.random() + Math.random() + Math.random() - 1.5) / 0.5; }

  var logo = new Image();
  logo.src = getComputedStyle(document.body, '::before').backgroundImage.slice(5, -2);

  // The visible page, drawn by hand so the graphics card can read it.
  var copy = document.createElement('canvas'), ctx = copy.getContext('2d');
  function photograph(W, H, px){
    ctx.setTransform(px, 0, 0, px, 0, 0);
    ctx.fillStyle = '#000';
    ctx.fillRect(0, 0, W, H);
    if (logo.naturalWidth){
      var h = Math.min(H * 0.76, W * 1.1), w = h * logo.naturalWidth / logo.naturalHeight;
      ctx.globalAlpha = 0.05;
      ctx.drawImage(logo, (W - w) / 2, (H - h) / 2, w, h);
      ctx.globalAlpha = 1;
    }
    var walk = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT), range = document.createRange();
    while (walk.nextNode()){
      var n = walk.currentNode, box = n.parentNode.getBoundingClientRect();
      if (!n.data.trim() || !box.height || box.bottom < 0 || box.top > H) continue;
      var css = getComputedStyle(n.parentNode);
      if (css.visibility === 'hidden') continue;
      ctx.font = css.fontWeight + ' ' + css.fontSize + ' ' + css.fontFamily;
      ctx.fillStyle = css.color;
      var rise = ctx.measureText('x').fontBoundingBoxAscent;
      for (var i = 0; i < n.data.length; i++){
        if (n.data[i] === ' ') continue;
        range.setStart(n, i);
        range.setEnd(n, i + 1);
        var r = range.getBoundingClientRect();
        if (r.bottom > 0 && r.top < H) ctx.fillText(n.data[i], r.left, r.top + rise);
      }
    }
    ctx.fillStyle = '#5c5c5c';
    document.querySelectorAll('main .rule').forEach(function(el){
      var r = el.getBoundingClientRect();
      for (var x = r.left; x < r.right; x += 10) ctx.fillRect(x + 1, (r.top + r.bottom) / 2, 8, 1);
    });
    ctx.fillStyle = '#fff';
    document.querySelectorAll('main .cursor').forEach(function(el){
      var r = el.getBoundingClientRect();
      if (getComputedStyle(el).visibility !== 'hidden') ctx.fillRect(r.left, r.top, r.width, r.height);
    });
    gl.activeTexture(gl.TEXTURE0);
    gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGB, gl.RGB, gl.UNSIGNED_BYTE, copy);
  }

  // Where every scan line starts. A locked line pulls the error back by a tenth,
  // as the set's own correction does; an unlocked one lets it grow.
  var data = new Uint8Array(512 * 4);
  function sync(e, W, count, power, roll){
    var error = 0, slant = e.slant, off = 0, snow = 0;
    for (var i = 0; i < count; i++){
      var y = i / count, free = 0;
      e.breaks.forEach(function(b){
        var d = (y - b.at + 1) % 1;
        if (d < b.span) free = Math.max(free, Math.sin(Math.PI * Math.min(1, d / b.span * 1.6 + 0.12)) * b.force);
      });
      free *= power;
      error += slant * W * 0.011 * free * (1 + 0.5 * bell());
      if (free < 0.25) error *= 0.9;
      error += bell() * W * (0.0006 + 0.006 * free) * power;
      // the top of the picture bends while the set is still recovering
      var x = error + e.bend * W * power * Math.exp(-0.17 * i) * (0.7 + Math.cos(i * 0.6));
      var v = Math.round((Math.max(-1, Math.min(1, x / W)) * 0.5 + 0.5) * 65535);
      var noise = e.snow * power + free * 0.55 * (1 - e.snow * power) + 0.10 * power * Math.random();
      data[i * 4] = v >> 8;
      data[i * 4 + 1] = v & 255;
      noise = Math.max(0, Math.min(1, noise));
      data[i * 4 + 2] = 255 * noise;
      off += Math.min(1, Math.abs(x) / W * 40);          // a line counts as torn once the eye sees it move
      snow += noise;
    }
    if (window.sound) window.sound.signal(power, snow / count, Math.min(1, off / count * 1.3 + 2 * roll * (1 - roll)));   // what is seen is heard
    gl.activeTexture(gl.TEXTURE1);
    gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, 512, 1, 0, gl.RGBA, gl.UNSIGNED_BYTE, data);
  }

  function lose(e){
    var W = window.innerWidth, H = window.innerHeight, px = Math.min(2, window.devicePixelRatio || 1);
    var tall = Math.max(2, H / 400), count = Math.min(512, Math.ceil(H / tall));
    screen.width = copy.width = Math.round(W * px);
    screen.height = copy.height = Math.round(H * px);
    gl.viewport(0, 0, screen.width, screen.height);
    gl.uniform2f(at.size, screen.width, screen.height);
    gl.uniform1f(at.tall, tall * px);
    gl.uniform1f(at.px, px);
    gl.uniform1f(at.place, rand(0, 40));
    photograph(W, H, px);
    var began = performance.now(), last = -99, shot = 0, level = 1, roll = 0, band = rand(0, 1);

    requestAnimationFrame(function frame(now){
      var t = now - began;
      if (t >= e.lasts || gl.isContextLost() || W !== window.innerWidth || H !== window.innerHeight){
        screen.remove();
        if (window.sound) window.sound.clear();
        return later();
      }
      requestAnimationFrame(frame);
      if (t - last < 32) return;                    // thirty pictures a second, like the real thing
      last = t;
      if (t - shot > 130){ shot = t; photograph(W, H, px); }
      level += (rand(0.72, 1.12) - level) * 0.35;   // reception never fails evenly
      var power = Math.min(1, t / e.rise, (e.lasts - t) / e.fall);
      power = Math.max(0, Math.min(1, power * power * (3 - 2 * power) * level));
      e.slant += (e.lean - e.slant) * 0.1 + Math.pow(bell(), 3) * 0.05;
      e.breaks.forEach(function(b){ b.at = (b.at + b.creep + 1) % 1; });
      if (e.slips && t > e.lasts * 0.3){            // the field slips once, then locks again
        roll += (1 - roll) * 0.16;
        if (roll > 0.995) { roll = 0; e.slips = false; }
      }
      band = (band + 0.012) % 1.2;
      sync(e, W, count, power, roll);
      gl.uniform1f(at.seed, Math.floor(rand(0, 900)));
      gl.uniform1f(at.weak, power);
      gl.uniform1f(at.roll, roll);
      gl.uniform1f(at.band, band - 0.1);
      gl.drawArrays(gl.TRIANGLES, 0, 3);
      if (!screen.parentNode) layer.appendChild(screen);
    });
  }

  function crack(force){ return {at: rand(0.05, 0.8), span: rand(0.08, 0.3), creep: rand(-0.02, 0.008), force: force}; }
  function later(){
    // long quiet stretches; the sync slips about twice a minute, snow comes a fifth as often
    setTimeout(function(){
      if (document.hidden) return later();
      var side = Math.random() < 0.5 ? -1 : 1;
      if (Math.random() < 5 / 6) lose({snow: 0.05, lasts: rand(600, 1050), rise: 70, fall: 260, bend: side * 0.05, lean: side, slant: side,
                                     breaks: Math.random() < 0.4 ? [crack(1), crack(0.7)] : [crack(1)], slips: Math.random() < 0.35});
      else lose({snow: rand(0.86, 0.97), lasts: rand(1500, 2600), rise: 260, fall: 520, bend: side * 0.04, lean: side * 0.5, slant: side * 0.5,
                 breaks: [crack(0.6)], slips: Math.random() < 0.5});
    }, rand(14000, 32000));
  }
  later();
})();

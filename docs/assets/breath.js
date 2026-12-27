// The officer on the third page breathes: the chest fills, the shoulders lift,
// the head follows a moment later, and no two breaths are quite alike. The
// picture is bent by a few pixels inside the officer's outline only, so the
// wall and the armour on either side stay still. Without WebGL, or with
// reduced motion set, the plain picture underneath is what shows.
(function(){
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var box = document.querySelector('.council');
  var canvas = document.createElement('canvas');
  var gl = canvas.getContext('webgl', {antialias: false, alpha: false, powerPreference: 'low-power'});
  if (!gl) return;

  var VERT = 'attribute vec2 a;varying vec2 uv;void main(){uv=vec2(a.x*.5+.5,.5-a.y*.5);gl_Position=vec4(a,0.,1.);}';
  var FRAG = `precision highp float;
varying vec2 uv;
uniform sampler2D img, mask;
uniform vec3 b;                       // chest, shoulders, head: 0 empty, 1 full
const vec2 size = vec2(1672., 941.);

float hump(float x, float c, float w){ x = (x - c) / w; return exp(-x * x); }

// Catmull-Rom, so the cloth stays as sharp between pixels as on them
vec3 sharp(vec2 p){
  vec2 c = floor(p - .5) + .5, f = p - c;
  vec2 w0 = f * (-.5 + f * (1. - .5 * f)), w1 = 1. + f * f * (-2.5 + 1.5 * f);
  vec2 w2 = f * (.5 + f * (2. - 1.5 * f)), w3 = f * f * (-.5 + .5 * f), w12 = w1 + w2;
  vec2 p0 = (c - 1.) / size, p1 = (c + w2 / w12) / size, p3 = (c + 2.) / size;
  vec3 s = texture2D(img, vec2(p1.x, p1.y)).rgb * w12.x * w12.y;
  s += texture2D(img, vec2(p1.x, p0.y)).rgb * w12.x * w0.y + texture2D(img, vec2(p1.x, p3.y)).rgb * w12.x * w3.y;
  s += texture2D(img, vec2(p0.x, p1.y)).rgb * w0.x * w12.y + texture2D(img, vec2(p3.x, p1.y)).rgb * w3.x * w12.y;
  float w = w12.x * w12.y + w12.x * (w0.y + w3.y) + w12.y * (w0.x + w3.x);
  return clamp(s / w, 0., 1.);
}

void main(){
  vec2 p = uv * size;
  float m = texture2D(mask, uv).r;
  float x = p.x - 835., y = p.y;
  float body = smoothstep(395., 480., y + .10 * abs(x));      // 0 on the head, 1 from the shoulders down
  float above = 1. - smoothstep(500., 735., y);               // nothing lifts below the belt
  float chest = hump(y, 575., 95.);
  vec2 d;
  d.y = -mix(3.6 * b.z, 6.2 * b.y * above * (.72 + .28 * smoothstep(20., 200., abs(x))), body);
  d.x = body * (x / 250.) * (5.2 * b.x * chest + 1.6 * b.y * hump(y, 660., 80.));
  d.y += body * chest * b.x * (y - 590.) * .010;
  vec3 c = sharp(p - d * m);
  // cloth turning towards the light above as it fills
  float front = hump(x, 0., 170.) * body;
  c *= 1. + m * front * b.x * (.11 * hump(y, 515., 60.) - .07 * hump(y, 665., 55.));
  gl_FragColor = vec4(c, 1.);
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
  var a = gl.getAttribLocation(prog, 'a');
  gl.enableVertexAttribArray(a);
  gl.vertexAttribPointer(a, 2, gl.FLOAT, false, 0, 0);
  var at = gl.getUniformLocation(prog, 'b');

  function rand(lo, hi){ return lo + Math.random() * (hi - lo); }
  function ease(x){ return x * x * (3 - 2 * x); }

  // One breath: in, a slower way out, then a short rest. Now and then a deep one.
  var breath, started = 0;
  function next(now){
    var deep = breath && Math.random() < 0.12;
    var full = deep ? rand(1.3, 1.45) : rand(0.82, 1.1);
    started = now;
    breath = {full: full, rise: rand(1.6, 1.95) * (deep ? 1.25 : 1), fall: rand(2.1, 2.6) * (deep ? 1.25 : 1), rest: rand(0.35, 0.9)};
  }
  function air(now){
    var s = now - started;
    if (!breath || s > breath.rise + breath.fall + breath.rest){ next(now); s = 0; }
    if (s < breath.rise) return breath.full * ease(s / breath.rise);
    s = Math.min(1, (s - breath.rise) / breath.fall);
    return breath.full * Math.pow(1 - ease(s), 1.25);
  }

  function texture(unit, image, name){
    gl.activeTexture(gl.TEXTURE0 + unit);
    gl.bindTexture(gl.TEXTURE_2D, gl.createTexture());
    gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGB, gl.RGB, gl.UNSIGNED_BYTE, image);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
    gl.uniform1i(gl.getUniformLocation(prog, name), unit);
  }
  function layout(){
    if (dead || !box.clientWidth) return;
    var w = Math.min(box.clientWidth * (window.devicePixelRatio || 1), 1672 * 1.25);
    canvas.width = Math.round(w);
    canvas.height = Math.round(w * 941 / 1672);
    gl.viewport(0, 0, canvas.width, canvas.height);
  }
  var dead = false, last = 0, shoulders = 0, head = 0;
  function leave(){                               // another page has taken its place
    dead = true;
    var free = gl.getExtension('WEBGL_lose_context');
    if (free) free.loseContext();
  }
  function draw(ms){
    if (dead) return;
    if (!box.isConnected) return leave();
    requestAnimationFrame(draw);
    var now = ms / 1000, dt = Math.min(0.1, now - last), chest = air(now);
    last = now;
    shoulders += (chest - shoulders) * (1 - Math.exp(-dt / 0.12));
    head += (shoulders - head) * (1 - Math.exp(-dt / 0.28));
    gl.uniform3f(at, chest, shoulders, head);
    gl.drawArrays(gl.TRIANGLES, 0, 3);
  }
  var picture = new Image(), outline = new Image(), waiting = 2;
  picture.onload = outline.onload = function(){
    if (--waiting) return;
    try {
      texture(0, picture, 'img');
      texture(1, outline, 'mask');
    } catch (err) { return; }                     // opened from disk: keep the still
    layout();
    new ResizeObserver(layout).observe(box);
    box.appendChild(canvas);
    requestAnimationFrame(draw);
  };
  canvas.addEventListener('webglcontextlost', function(){ dead = true; canvas.remove(); });
  picture.src = getComputedStyle(box).backgroundImage.slice(5, -2);
  outline.src = box.getAttribute('data-outline');
})();

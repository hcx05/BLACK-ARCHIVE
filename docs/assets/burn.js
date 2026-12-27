// Keeps the fires on the second page burning. The picture is redrawn by the
// graphics card: anything fire-coloured on the planet flares, cools and
// shimmers, sparks catch around it, and the ash drifts. Space, the ships and
// the edge of the planet stay still. Without WebGL2, or with reduced motion
// set, the plain picture underneath is what shows.
(function(){
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var box = document.querySelector('.planet');
  var canvas = document.createElement('canvas');
  var gl = canvas.getContext('webgl2', {antialias: false, premultipliedAlpha: true, powerPreference: 'low-power'});
  if (!gl) return;

  var VERT = '#version 300 es\nin vec2 a;void main(){gl_Position=vec4(a,0.,1.);}';
  var FRAG = `#version 300 es
precision highp float;
uniform sampler2D img;
uniform vec4 place;   // picture left, width, height and canvas height, in canvas pixels
uniform vec3 globe;   // planet centre and radius, in picture heights
uniform float t;
out vec4 o;

float hash(vec3 p){ p = fract(p * vec3(.1031, .1030, .0973)); p += dot(p, p.yxz + 33.33); return fract((p.x + p.y) * p.z); }
float noise(vec3 p){
  vec3 i = floor(p), f = fract(p); f = f * f * (3. - 2. * f);
  return mix(mix(mix(hash(i), hash(i + vec3(1,0,0)), f.x), mix(hash(i + vec3(0,1,0)), hash(i + vec3(1,1,0)), f.x), f.y),
             mix(mix(hash(i + vec3(0,0,1)), hash(i + vec3(1,0,1)), f.x), mix(hash(i + vec3(0,1,1)), hash(i + vec3(1,1,1)), f.x), f.y), f.z);
}
// dull red, orange, yellow, white: the colour of something burning at heat h
vec3 glow(float h){
  return vec3(1.02 * smoothstep(0., .62, h), .80 * smoothstep(.20, 1.0, h) + .16 * smoothstep(.95, 1.5, h),
              .10 * smoothstep(.3, .8, h) + .74 * smoothstep(.88, 1.6, h));
}
float fire(vec3 c){ return smoothstep(.10, .34, c.r - c.b * 1.08) * smoothstep(.12, .4, c.r); }

void main(){
  vec2 px = vec2(gl_FragCoord.x - place.x, place.w - gl_FragCoord.y);
  vec2 uv = px / place.yz;
  if (uv.x < 0. || uv.x > 1. || uv.y > 1.) { o = vec4(0); return; }
  float wide = place.y / place.z;
  vec2 p = vec2(uv.x * wide, uv.y);
  float on = smoothstep(1., .955, distance(p, globe.xy) / globe.z);
  vec3 still = texture(img, uv).rgb;
  if (on <= 0.) { o = vec4(still, 1); return; }

  vec3 around = textureLod(img, uv, 4.5).rgb;
  float near = smoothstep(.03, .26, around.r - around.b * 1.05) * on;

  // ash: slide along a slow swirl, fading between two passes so it never ends
  vec2 q = p * 3.2;
  float e = .15, n0 = noise(vec3(q, 4.));
  vec2 swirl = vec2(noise(vec3(q + vec2(0, e), 4.)) - n0, n0 - noise(vec3(q + vec2(e, 0), 4.))) / e;
  vec2 drift = (swirl * .016 + vec2(-.006, .001)) * on * (1. - near);
  float a = fract(t / 22. + n0), b = fract(a + .5);
  // flames: a quick shiver, only where something burns
  vec2 shiver = (vec2(noise(vec3(p * 70., t * 1.7)), noise(vec3(p * 70. + 40., t * 1.7))) - .5) * .0055 * near;
  vec2 k = vec2(1. / wide, 1.);
  vec3 c = mix(texture(img, uv + (drift * (a - .5) + shiver) * k).rgb,
               texture(img, uv + (drift * (b - .5) + shiver) * k).rgb, abs(2. * a - 1.));

  float region = noise(vec3(p * 9. + vec2(t * .05, 0), t * .28));
  float front = noise(vec3(p * 30. - vec2(0, t * .22), t * .75));
  float lick = noise(vec3(p * 95. + vec2(0, t * .9), t * 2.3));
  float h = .30 + 1.05 * smoothstep(.2, .8, region) + 1.05 * (front - .35) + .85 * (lick - .4);
  float f = fire(c) * on;
  float heat = c.r * .42 + c.g * .62 + c.b * .22;  // how hot the picture has it
  h = clamp(h, .42 + .3 * smoothstep(.55, 1., heat), 1.75);
  c = mix(c, glow(heat * h), f * .88);

  mat2 turn = mat2(.8, .6, -.6, .8);               // off the grid, so sparks are not square
  float s1 = noise(vec3(turn * p * 210., t * 1.2)), s2 = noise(vec3(turn * turn * p * 130. + 9., t * .8));
  float spark = smoothstep(.50, .74, s1 * s2) * smoothstep(.42, .7, region * .6 + front * .5);
  c += vec3(1., .42, .08) * spark * near * .9 * (1. - f);
  c += vec3(.34, .10, .02) * near * (region * .8 + front * .7 - .72) * (1. - f);
  o = vec4(clamp(c, 0., 1.), 1);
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
  ['place', 'globe', 't'].forEach(function(n){ at[n] = gl.getUniformLocation(prog, n); });

  // The style sheet decides which picture is used and where; follow it.
  var phone = window.matchMedia('(max-width:860px)'), img = null, dead = false, last = -1e9;
  function load(){
    if (!box.isConnected) return;
    var url = getComputedStyle(box).backgroundImage.slice(5, -2), next = new Image();
    next.onload = function(){
      try {
        gl.bindTexture(gl.TEXTURE_2D, gl.createTexture());
        gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, next);
        gl.generateMipmap(gl.TEXTURE_2D);
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR_MIPMAP_LINEAR);
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
      } catch (err) { return; }                   // opened from disk: keep the still
      var first = !img;
      img = next;
      layout();
      if (first){ box.appendChild(canvas); requestAnimationFrame(draw); }
    };
    next.src = url;
  }
  function layout(){
    if (!img || dead || !box.clientWidth) return;
    var W = box.clientWidth, H = box.clientHeight, iw = img.naturalWidth, ih = img.naturalHeight;
    var small = phone.matches, s = small ? Math.min(H, 900) / ih : Math.max(W / iw, H / ih);
    // no finer than the screen, the picture itself, or about two million pixels
    var res = Math.min(window.devicePixelRatio || 1, 1.25 / s, Math.sqrt(2e6 / (W * H)));
    canvas.width = Math.round(W * res); canvas.height = Math.round(H * res);
    gl.viewport(0, 0, canvas.width, canvas.height);
    gl.uniform4f(at.place, (W - iw * s) * (small ? 0.4 : 1) * res, iw * s * res, ih * s * res, canvas.height);
    // the phone picture is the same one, cropped from three quarters of a height in
    gl.uniform3f(at.globe, 2190 / 1440 - (small ? 0.75 : 0), 1690 / 1440, 1640 / 1440);
    last = -1e9;
  }
  function leave(){                               // another page has taken its place
    dead = true;
    var free = gl.getExtension('WEBGL_lose_context');
    if (free) free.loseContext();
  }
  function draw(now){
    if (dead) return;
    if (!box.isConnected) return leave();
    requestAnimationFrame(draw);
    if (now - last < 30) return;                  // about 30 frames a second is plenty
    last = now;
    gl.uniform1f(at.t, now / 1000 % 3600);
    gl.drawArrays(gl.TRIANGLES, 0, 3);
  }
  canvas.addEventListener('webglcontextlost', function(){ dead = true; canvas.remove(); });
  phone.addEventListener('change', load);
  new ResizeObserver(layout).observe(box);
  load();
})();

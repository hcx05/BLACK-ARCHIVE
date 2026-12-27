// What the transmission sounds like: the hum of the set, someone typing on a
// mechanical keyboard, and the bad reception. All of it is made here, there are no
// recordings. signal.js says with every picture how weak the signal is, how
// much snow is on it and how far the lines have slipped, and the noise follows
// those numbers, so it starts, swells and stops with what is on the screen.
// Browsers keep a page silent until the first click or key.
(function(){
  var KEY = 'ba-longshore-sound', Audio = window.AudioContext || window.webkitAudioContext;
  var button = document.querySelector('.sound');
  if (!Audio || !button) return;
  var on = true, ac, out, hiss, crackle, tear, down = [], up = [], bar, struck = 0;
  try { on = localStorage.getItem(KEY) !== 'off'; } catch (e) {}

  function gain(value, to){ var g = ac.createGain(); g.gain.value = value; g.connect(to); return g; }
  function filter(type, hz, q, to, db){ var f = ac.createBiquadFilter(); f.type = type; f.frequency.value = hz; f.Q.value = q; f.gain.value = db || 0; f.connect(to); return f; }
  function loop(buffer, to){ var s = ac.createBufferSource(); s.buffer = buffer; s.loop = true; s.connect(to); s.start(); return s; }
  function osc(type, hz, to){ var o = ac.createOscillator(); o.type = type; o.frequency.value = hz; o.connect(to); o.start(); return o; }
  function noise(seconds, make){
    var b = ac.createBuffer(1, Math.round(seconds * ac.sampleRate), ac.sampleRate), d = b.getChannelData(0);
    for (var i = 0; i < d.length; i++) d[i] = make(i);
    return b;
  }

  var white;
  function build(){
    ac = new Audio();
    var limit = ac.createDynamicsCompressor();
    limit.connect(ac.destination);
    out = gain(0, limit);

    // the set itself: a faint mains hum and a little air
    var hum = gain(0.016, out);
    osc('sine', 60, hum);
    osc('sine', 120, gain(0.35, hum));
    white = noise(3, function(){ return Math.random() * 2 - 1; });
    loop(white, filter('lowpass', 420, 0.3, gain(0.10, hum)));

    // snow: the sizzle of an empty channel, nothing low in it
    hiss = gain(0, out);
    loop(white, filter('highpass', 2200, 0.5, filter('peaking', 5200, 0.7, hiss, 7)));
    crackle = gain(0, out);
    loop(noise(4, function(){ return Math.random() < 0.0016 ? Math.random() * 2 - 1 : 0; }), filter('highpass', 2600, 0.7, crackle));

    // tearing: a bad contact. Current jumps the gap on every half wave of the
    // mains, never twice as strong, and lets go for a moment again and again.
    tear = gain(0, out);
    loop(arc(4), filter('highpass', 2000, 0.7, filter('highpass', 1600, 0.7, filter('peaking', 4300, 1, tear, 8))));

    for (var n = 0; n < 10; n++){
      down.push(stroke(0.085, 1, 1));
      up.push(stroke(0.05, 0.38, 1.45));
    }
    bar = stroke(0.13, 1.15, 0.62);
  }

  function arc(seconds){
    var rate = ac.sampleRate, half = rate / 120, on = 0, left = 0, spark = 0, next = 0;
    return noise(seconds, function(i){
      if (left-- <= 0){
        on = on ? 0 : 1;
        left = rate * (on ? 0.035 + Math.random() * 0.09 : 0.012 + Math.random() * 0.04);
      }
      if (i >= next){
        next += half * (0.94 + Math.random() * 0.12);
        spark = Math.random() < 0.12 ? 0 : 0.45 + Math.random() * 0.55;
      }
      spark *= Math.exp(-1 / (rate * 0.0022));
      return on * spark * (Math.random() * 2 - 1);
    });
  }

  // One movement of a key: the click of the switch, then the cap landing on the
  // plate, which rings for a moment at a few pitches of its own.
  function stroke(seconds, force, pitch){
    var rate = ac.sampleRate, land = 0.004 + Math.random() * 0.004, low = 0;
    var rings = [[310, 0.011, 0.50], [720, 0.009, 0.42], [1480, 0.007, 0.34], [2650, 0.005, 0.30], [4300, 0.0035, 0.22]].map(function(r){
      return [6.2832 * r[0] * pitch * (0.93 + Math.random() * 0.14), r[1] * (0.85 + Math.random() * 0.3), r[2] * (0.7 + Math.random() * 0.6)];
    });
    return noise(seconds, function(i){
      var t = i / rate, s = t - land, n = Math.random() * 2 - 1, v = 0;
      v += n * 0.45 * Math.exp(-t / 0.0007);                       // the switch
      low += (n - low) * 0.35;
      if (s > 0){
        v += (n * 0.55 + low * 0.5) * Math.exp(-s / 0.0035);        // plastic on plastic
        rings.forEach(function(r){ v += r[2] * Math.sin(r[0] * s) * Math.exp(-s / r[1]); });
      }
      return v * force * 0.5 * Math.min(1, (seconds - t) / 0.01);
    });
  }
  function hit(sound, when, level){
    var s = ac.createBufferSource();
    s.buffer = sound;
    s.playbackRate.value = 0.95 + Math.random() * 0.1;
    var g = gain(level, out);
    s.connect(g);
    s.start(when);
    s.onended = function(){ g.disconnect(); };
  }

  function to(param, value, slow){ param.setTargetAtTime(value, ac.currentTime, slow); }
  function volume(){ if (ac) to(out.gain, on && !document.hidden ? 0.9 : 0, 0.05); }
  function show(){
    button.setAttribute('aria-pressed', on);
    button.classList.toggle('off', !on);
  }
  function wake(){
    if (!on) return;
    if (!ac) build();
    if (ac.state !== 'running') ac.resume();
    volume();
  }

  button.hidden = false;
  show();
  button.addEventListener('click', function(e){
    if (e.detail) button.blur();                 // Enter is for the text again
    on = !on;
    try { localStorage.setItem(KEY, on ? 'on' : 'off'); } catch (e) {}
    show();
    wake();
    volume();
  });
  ['pointerup', 'click', 'keydown'].forEach(function(type){
    document.addEventListener(type, function(e){ if (!button.contains(e.target)) wake(); }, true);
  });
  document.addEventListener('visibilitychange', volume);
  wake();                                        // some browsers allow it after a click on the page before

  function live(){ return on && ac && ac.state === 'running' && !document.hidden; }

  window.sound = {
    // one picture of bad reception; all three from 0 to 1
    signal: function(weak, snow, slip){
      if (!live()) return;
      to(hiss.gain, 0.12 * Math.pow(snow, 1.5) + 0.012 * weak, 0.012);
      to(crackle.gain, 0.8 * Math.max(snow, slip * 0.6), 0.012);
      to(tear.gain, 0.9 * slip, 0.006);
    },
    // the picture is steady again
    clear: function(){
      if (!ac) return;
      [hiss, crackle, tear].forEach(function(g){ to(g.gain, 0, 0.02); });
    },
    // a character arrives. Text can run faster than fingers do, so some go unheard
    key: function(space){
      if (!live()) return;
      var t = ac.currentTime;
      if (t < struck) return;
      struck = t + 0.06 + Math.random() * 0.06;
      var level = 0.30 + Math.random() * 0.14;
      hit(space ? bar : down[Math.floor(Math.random() * down.length)], t, level);
      hit(up[Math.floor(Math.random() * up.length)], t + 0.07 + Math.random() * 0.04, level);
    }
  };
})();

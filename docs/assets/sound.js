// What the transmission sounds like: the hum of the set, a key for every
// character, and the bad reception. All of it is made here, there are no
// recordings. signal.js says with every picture how weak the signal is, how
// much snow is on it and how far the lines have slipped, and the noise follows
// those numbers, so it starts, swells and stops with what is on the screen.
// Browsers keep a page silent until the first click or key.
(function(){
  var KEY = 'ba-longshore-sound', Audio = window.AudioContext || window.webkitAudioContext;
  var button = document.querySelector('.sound');
  if (!Audio || !button) return;
  var on = true, ac, out, hiss, crackle, tear, tone, hum;
  try { on = localStorage.getItem(KEY) !== 'off'; } catch (e) {}

  function gain(value, to){ var g = ac.createGain(); g.gain.value = value; g.connect(to); return g; }
  function filter(type, hz, q, to){ var f = ac.createBiquadFilter(); f.type = type; f.frequency.value = hz; f.Q.value = q; f.connect(to); return f; }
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

    white = noise(3, function(){ return Math.random() * 2 - 1; });
    var pops = noise(4, function(){ return Math.random() < 0.0011 ? (Math.random() * 2 - 1) : 0; });

    // the set itself: mains hum and a little air
    hum = gain(0.016, out);
    osc('sine', 60, hum);
    osc('sine', 120, gain(0.35, hum));
    loop(white, filter('lowpass', 420, 0.3, gain(0.10, hum)));

    // snow: the full rush of an empty channel
    hiss = gain(0, out);
    loop(white, filter('highpass', 500, 0.4, filter('peaking', 2600, 0.8, hiss)));
    crackle = gain(0, out);
    loop(pops, filter('bandpass', 1900, 0.6, crackle));

    // tearing: the field buzz of a picture out of step, bent by how far it is out
    tear = gain(0, out);
    var teeth = filter('bandpass', 900, 0.9, tear);
    tone = osc('sawtooth', 60, teeth);
    loop(white, filter('bandpass', 3200, 1.4, gain(0.5, tear)));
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
      to(hiss.gain, 0.26 * Math.pow(snow, 1.5) + 0.03 * weak, 0.012);
      to(crackle.gain, 0.9 * Math.max(snow, slip * 0.6), 0.012);
      to(tear.gain, 0.42 * slip, 0.008);
      to(tone.frequency, 60 + 150 * slip, 0.02);
      to(hum.gain, 0.016 + 0.03 * weak, 0.03);      // the hum comes up when the station goes
    },
    // the picture is steady again
    clear: function(){
      if (!ac) return;
      [hiss, crackle, tear].forEach(function(g){ to(g.gain, 0, 0.02); });
      to(hum.gain, 0.016, 0.1);
    },
    // a character arrives: typed by a person, or printed by the machine
    key: function(person){
      if (!live()) return;
      var t = ac.currentTime, g = ac.createGain(), s = ac.createBufferSource();
      var f = filter('bandpass', person ? 1500 + Math.random() * 900 : 3400, person ? 1.1 : 4, g);
      g.connect(out);
      g.gain.setValueAtTime(0, t);
      g.gain.linearRampToValueAtTime(person ? 0.16 + Math.random() * 0.08 : 0.07, t + 0.001);
      g.gain.exponentialRampToValueAtTime(0.0005, t + (person ? 0.045 : 0.014));
      s.buffer = white;
      s.connect(f);
      s.start(t, Math.random() * 2.5, 0.06);
      s.onended = function(){ g.disconnect(); };
    }
  };
})();

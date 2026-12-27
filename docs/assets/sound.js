// What the transmission sounds like: the hum of the set, someone typing on a
// mechanical keyboard, and the bad reception. The keyboard is a recording, cut into
// single presses; the rest is made here. signal.js says with every picture how weak the signal is, how
// much snow is on it and how far the lines have slipped, and the noise follows
// those numbers, so it starts, swells and stops with what is on the screen.
// Browsers keep a page silent until the first click or key.
(function(){
  var KEY = 'ba-longshore-sound', Audio = window.AudioContext || window.webkitAudioContext;
  var button = document.querySelector('.sound');
  if (!Audio || !button) return;
  // where each press starts in the recording and how long it is, in seconds
  var CUTS = {
    keys: [[0.0,0.1457],[0.1557,0.1447],[0.3103,0.1477],[0.468,0.1556],[0.6337,0.1537],[0.7973,0.162],[0.9693,0.1566],[1.1359,0.1487],[1.2946,0.1447],[1.4493,0.1576],[1.6169,0.1507],[1.7776,0.162],[1.9496,0.1666],[2.1262,0.1656],[2.3018,0.1447],[2.4565,0.1586],[2.6251,0.1566],[2.7918,0.162],[2.9638,0.1497],[3.1234,0.1616],[3.2951,0.1517],[3.4567,0.1626],[3.6293,0.1507],[3.79,0.162],[3.962,0.1038],[4.0758,0.1307],[4.2165,0.173],[4.3995,0.173],[4.5824,0.173],[4.7654,0.1297],[4.9051,0.1227],[5.0379,0.173],[5.2209,0.1297],[5.3606,0.1257],[5.4963,0.173],[5.6793,0.173],[5.8623,0.173],[6.0453,0.173],[6.2283,0.1048],[6.343,0.1157],[6.4688,0.173],[6.6517,0.1626],[6.8244,0.173],[7.0074,0.173]],
    space: [[7.1904,0.1556],[7.356,0.1646],[7.5306,0.1616],[7.7023,0.1606],[7.8729,0.1746],[8.0575,0.1537],[8.2212,0.1566],[8.3878,0.1586]],
    enter: [[8.5564,0.1636],[8.7301,0.1656],[8.9057,0.1566],[9.0723,0.1646],[9.247,0.1776]]
  };
  var typed, bytes = fetch(new URL('keys.flac?v=3e3a4e60', document.currentScript.src)).then(function(r){
    if (!r.ok) throw r.status;
    return r.arrayBuffer();
  });
  bytes.catch(function(){});
  var on = true, ac, out, hiss, crackle, tear, struck = 0, last;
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

    bytes.then(function(b){
      ac.decodeAudioData(b, function(sound){ typed = sound; }, function(){});
    }).catch(function(){});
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

  function press(kind, when){
    var some = CUTS[kind], n;
    do n = Math.floor(Math.random() * some.length); while (some[n] === last);      // never the same one twice
    last = some[n];
    var s = ac.createBufferSource(), g = gain(0.42 + Math.random() * 0.2, out);
    s.buffer = typed;
    s.playbackRate.value = 0.97 + Math.random() * 0.06;
    s.connect(g);
    s.start(when, last[0], last[1]);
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
    key: function(space, end){
      if (!live() || !typed) return;
      var t = ac.currentTime;
      if (t >= struck){
        struck = t + 0.075 + Math.random() * 0.06;
        press(space ? 'space' : 'keys', t);
      }
      if (end) press('enter', t + 0.2 + Math.random() * 0.12);      // sent
    }
  };
})();

// The music under the first three pages. It is one loop that carries on from
// page to page: every page leaves behind where it was, and the next one takes it
// up there. Browsers keep a page silent until the first click or key; most let
// the next page begin at once. Without the file there is no music and no switch.
(function(){
  var KEY = 'ba-longshore-sound', PLACE = 'ba-longshore-music', FROM = 0.2, LONG = 28.80000;   // seconds into the file, length of the loop
  var Audio = window.AudioContext || window.webkitAudioContext, button = document.querySelector('.sound');
  if (!Audio || !button) return;
  var file = new URL('music.mp3?v=a9049901', document.currentScript.src).href;
  var on = true, ac, out, track, began, place = 0, leaving = false;
  try {
    on = localStorage.getItem(KEY) !== 'off';
    place = Number(sessionStorage.getItem(PLACE)) || 0;
  } catch (e) {}

  function now(){ return began === undefined ? place : (place + ac.currentTime - began) % LONG; }
  function fade(value, seconds){ if (ac) out.gain.setTargetAtTime(value, ac.currentTime, seconds / 3); }
  function volume(seconds){ fade(on && !document.hidden && !leaving ? 1 : 0, seconds); }
  function show(){
    button.setAttribute('aria-pressed', on);
    button.classList.toggle('off', !on);
  }
  function load(){
    ac = new Audio();
    out = ac.createGain();
    out.gain.value = 0;
    out.connect(ac.destination);
    fetch(file).then(function(r){
      if (!r.ok) throw r.status;
      return r.arrayBuffer();
    }).then(function(b){
      return new Promise(function(done, fail){ ac.decodeAudioData(b, done, fail); });
    }).then(function(sound){
      track = ac.createBufferSource();
      track.buffer = sound;
      track.loop = true;
      track.loopStart = FROM;
      track.loopEnd = FROM + LONG;
      track.connect(out);
      track.start(0, FROM + place % LONG);
      began = ac.currentTime;
      volume(2.5);
    }).catch(function(){ button.hidden = true; });
  }
  function wake(){
    if (!on) return;
    if (!ac) load();
    if (ac.state !== 'running') ac.resume();
  }

  button.hidden = false;
  show();
  button.addEventListener('click', function(){
    on = !on;
    try { localStorage.setItem(KEY, on ? 'on' : 'off'); } catch (e) {}
    show();
    wake();
    volume(0.6);
  });
  ['pointerup', 'click', 'keydown'].forEach(function(type){
    document.addEventListener(type, function(e){ if (!button.contains(e.target)) wake(); }, true);
  });
  document.addEventListener('click', function(e){
    if (!e.target.closest('main .nav a') || e.ctrlKey || e.metaKey || e.shiftKey) return;
    leaving = true;
    volume(0.2);
  });
  document.addEventListener('visibilitychange', function(){ volume(0.6); });
  window.addEventListener('pagehide', function(){
    try { sessionStorage.setItem(PLACE, now().toFixed(2)); } catch (e) {}
  });
  window.addEventListener('pageshow', function(e){      // back to a page the browser had kept
    if (!e.persisted) return;
    leaving = false;
    try { on = localStorage.getItem(KEY) !== 'off'; } catch (e) {}
    show();
    wake();
    volume(1.5);
  });
  wake();
})();

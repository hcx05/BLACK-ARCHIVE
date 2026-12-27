(function(){
  var KEY = 'ba-longshore-lang';
  var TERMINAL = 'ba-longshore-terminal';
  var copy;

  // The address of the terminal is not published here. Whoever runs the lab puts
  // it at the end of the link they share, #100.x.y.z or #100.x.y.z:port, on any
  // page. It is kept for the pages that follow. Private networks only.
  function terminal(){
    var given = location.hash.slice(1), kept = null;
    try {
      if (valid(given)) localStorage.setItem(TERMINAL, given);
      kept = localStorage.getItem(TERMINAL);
    } catch (e) {}
    return valid(given) ? given : valid(kept) ? kept : null;
  }
  function valid(address){
    var m = /^(\d{1,3})\.(\d{1,3})\.(\d{1,3})\.(\d{1,3})(?::(\d{1,5}))?$/.exec(address || '');
    if (!m || m.slice(1, 5).some(function(n){ return n > 255; }) || m[5] > 65535) return false;
    var a = Number(m[1]), b = Number(m[2]);
    return a === 10 || a === 127 || (a === 100 && b >= 64 && b < 128) || (a === 172 && b >= 16 && b < 32) || (a === 192 && b === 168);
  }

  // The last attachment of the transmission: the way in.
  function attach(lang){
    var closed = document.querySelector('.log .sys'), address = terminal();
    if (!closed || !address) return;
    var p = document.createElement('p'), a = document.createElement('a');
    p.className = 'sys';
    p.append(copy[lang].entry, document.createElement('br'), a);
    a.href = 'http://' + address + (address.includes(':') ? '' : lang === 'zh' ? ':18080' : ':8080') + '/';
    a.textContent = a.href.slice(0, -1);
    a.target = '_blank';
    a.rel = 'noreferrer';
    closed.before(p);
    var foot = document.querySelector('.pagefooter');   // says that there is no such link
    if (foot) foot.remove();
  }

  function apply(lang){
    document.body.className = 'lang-' + lang;
    document.documentElement.lang = lang === 'zh' ? 'zh-Hant' : 'en';
    document.title = copy[lang].title;
    document.querySelectorAll('[data-i18n]').forEach(function(el){ el.innerHTML = copy[lang][el.dataset.i18n]; });
    attach(lang);
    document.querySelectorAll('[data-lang]').forEach(function(b){
      var on = b.dataset.lang === lang;
      b.classList.toggle('active', on);
      b.setAttribute('aria-pressed', on);
    });
  }

  document.querySelectorAll('[data-lang]').forEach(function(b){
    b.addEventListener('click', function(){
      try { localStorage.setItem(KEY, b.dataset.lang); } catch (e) {}
      apply(lang = b.dataset.lang);
    });
  });

  var lang = null;
  try { lang = localStorage.getItem(KEY); } catch (e) {}
  if (lang !== 'en' && lang !== 'zh') lang = /^zh/i.test(navigator.language || '') ? 'zh' : 'en';
  window.showPage = function(){                   // also called by pages.js for every page it brings in
    copy = JSON.parse(document.getElementById('copy').textContent);
    apply(lang);
    count();
  };
  window.showPage();
  window.addEventListener('hashchange', function(e){   // a new address typed on this page, not a step back to another
    if (new URL(e.oldURL).pathname === new URL(e.newURL).pathname) location.reload();
  });

  // the war-years figure counts up once on load
  function count(){
    var years = document.getElementById('warYears');
    if (!years || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var total = Number(years.textContent), start = null;
    years.textContent = 0;
    requestAnimationFrame(function step(ts){
      if (start === null) start = ts;
      var p = Math.min(1, (ts - start) / 1400);
      years.textContent = Math.floor(p * total);
      if (p < 1) requestAnimationFrame(step);
    });
  }
})();

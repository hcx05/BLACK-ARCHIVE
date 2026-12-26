(function(){
  var KEY = 'ba-longshore-lang';
  var copy = JSON.parse(document.getElementById('copy').textContent);

  function apply(lang){
    document.body.className = 'lang-' + lang;
    document.documentElement.lang = lang === 'zh' ? 'zh-Hant' : 'en';
    document.title = copy[lang].title;
    document.querySelectorAll('[data-i18n]').forEach(function(el){ el.innerHTML = copy[lang][el.dataset.i18n]; });
    document.querySelectorAll('[data-lang]').forEach(function(b){
      var on = b.dataset.lang === lang;
      b.classList.toggle('active', on);
      b.setAttribute('aria-pressed', on);
    });
  }

  document.querySelectorAll('[data-lang]').forEach(function(b){
    b.addEventListener('click', function(){
      try { localStorage.setItem(KEY, b.dataset.lang); } catch (e) {}
      apply(b.dataset.lang);
    });
  });

  var lang = null;
  try { lang = localStorage.getItem(KEY); } catch (e) {}
  if (lang !== 'en' && lang !== 'zh') lang = /^zh/i.test(navigator.language || '') ? 'zh' : 'en';
  apply(lang);

  // the war-years figure counts up once on load
  var years = document.getElementById('warYears');
  if (years && !window.matchMedia('(prefers-reduced-motion: reduce)').matches){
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

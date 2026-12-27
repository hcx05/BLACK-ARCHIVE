// Turns the first three pages without loading a new document, so that the music
// is never cut. The next page is fetched, its text and picture take the place of
// the old ones, and the address changes as it would have. The transmission is a
// real page load. If anything is in the way, so is every other link.
(function(){
  var main = document.querySelector('main'), here = location.pathname, ready = {}, turning = false;
  var style = document.querySelector('link[rel=stylesheet]').href;

  function slide(link){ return link && link.origin === location.origin && !/\/transmission\//.test(link.pathname); }
  function get(url){
    ready[url] = ready[url] || fetch(url).then(function(r){
      if (!r.ok) throw r.status;
      return r.text();
    });
    ready[url].catch(function(){ delete ready[url]; });
    return ready[url];
  }
  function ahead(){
    var link = main.querySelector('.nav .go');
    if (slide(link)) get(link.href).catch(function(){});
  }

  function turn(url, push){
    turning = true;
    get(url).then(function(html){
      var next = new DOMParser().parseFromString(html, 'text/html');
      var text = next.querySelector('main'), copy = next.getElementById('copy');
      var picture = next.querySelector('script[data-picture]'), sheet = next.querySelector('link[rel=stylesheet]');
      // published anew since this page was opened: start afresh
      if (!text.querySelector('.slide') || new URL(sheet.getAttribute('href'), url).href !== style) throw 'other';
      if (push) history.pushState(null, '', url);  // first, the paths in the page count from there
      here = location.pathname;
      document.getElementById('copy').textContent = copy.textContent;
      main.innerHTML = text.innerHTML;
      window.showPage();
      window.scrollTo(0, 0);
      main.tabIndex = -1;
      main.focus({preventScroll: true});
      document.querySelectorAll('script[data-picture]').forEach(function(s){ s.remove(); });
      var script = document.createElement('script');
      script.src = picture.getAttribute('src');
      script.setAttribute('data-picture', '');
      document.body.appendChild(script);
      turning = false;
      ahead();
    }).catch(function(){ if (push) location.href = url; else location.reload(); });
  }

  document.addEventListener('click', function(e){
    var link = e.target.closest('main .nav a');
    if (!slide(link) || e.button || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
    e.preventDefault();
    if (!turning) turn(link.href, true);
  });
  window.addEventListener('popstate', function(){
    if (location.pathname !== here) turn(location.href.split('#')[0], false);
  });
  ahead();
})();

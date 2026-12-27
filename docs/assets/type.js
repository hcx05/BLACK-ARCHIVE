// The transmission is read a page at a time: Enter goes on, Escape goes back.
// What stands before the log belongs to its first page, what follows it to the
// last. A page arrives one character at a time. The text is already in place:
// each block waits its turn, and inside the current block the part that has not
// arrived keeps its room, so no line ever rewraps. A click, or Enter, Space or
// Escape, brings in the rest at once. A page that was read before, or any page
// with reduced motion set, is simply there. Without this script it is one page.
(function(){
  var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var main = document.querySelector('main'), pager = main.querySelector('.pager');
  var next = pager.querySelector('.next'), back = pager.querySelector('.back'), page = 0, read = -1;
  var BLOCKS = '.meta span, .rule, h1, .subhead, .msg, .file, .sys, .sig span, .pagefooter';
  if ('scrollRestoration' in history) history.scrollRestoration = 'manual';

  function rand(a, b){ return a + Math.random() * (b - a); }

  var caret = document.createElement('i');
  caret.className = 'cursor caret';
  var rest = document.createElement('span');
  rest.className = 'rest';

  var blocks, nodes, node, text, at, due, run = 0, busy = false;

  function join(){                                // the current text, in one piece again
    if (node){ node.data = text; node = null; }
    caret.remove();
    rest.remove();
  }
  function stop(){
    join();
    main.querySelectorAll('.wait').forEach(function(b){ b.classList.remove('wait'); });
    main.querySelectorAll('.rest').forEach(function(s){ s.replaceWith(s.firstChild); });
    main.classList.remove('typing');
    busy = false;
    run++;
  }
  function finish(){
    stop();
    read = Math.max(read, page);
    var end = atEnd();
    next.hidden = page === pages().length - 1;
    back.hidden = page === 0;
    pager.hidden = false;
    if (end) toEnd();
  }
  function atEnd(){ return window.scrollY > 0 && window.scrollY + window.innerHeight > document.documentElement.scrollHeight - 60; }
  function toEnd(){ window.scrollTo(0, document.documentElement.scrollHeight); }

  function pages(){ return main.querySelectorAll('.log .page'); }
  function show(n){
    var all = pages(), log = main.querySelector('.log'), after = false;
    page = n;
    all.forEach(function(p, i){ p.classList.toggle('away', i !== n); });
    Array.from(log.parentNode.children).forEach(function(el){
      if (el === log) after = true;
      else if (el !== pager) el.classList.toggle('away', n !== (after ? all.length - 1 : 0));
    });
    pager.hidden = true;
    pager.querySelector('.count').textContent = (n + 1) + '/' + all.length;
    window.scrollTo(0, 0);
    if (still || n <= read) finish(); else start();
  }
  function turn(by){
    if (!pages()[page + by]) return;
    show(page + by);
    main.focus({preventScroll: true});
  }

  function pace(c){
    var chinese = document.body.className === 'lang-zh';
    if (!node.parentNode.closest('.msg')) return chinese ? 30 : 14;   // printed by the machine
    if (/[.?。？]/.test(c)) return rand(350, 650);                    // typed by a person
    if (/[,，、：-]/.test(c)) return rand(140, 280);
    return chinese ? rand(70, 150) : rand(20, 60);
  }

  // Next piece of text, opening the next block when this one is complete.
  function advance(){
    join();
    if (!nodes.length){
      if (!blocks.length) return false;
      var end = window.scrollY + window.innerHeight > document.documentElement.scrollHeight - 60;
      var b = blocks.shift(), walk = document.createTreeWalker(b, NodeFilter.SHOW_TEXT);
      while (walk.nextNode()) if (walk.currentNode.data.trim()) nodes.push(walk.currentNode);
      due += b.matches('.msg') ? rand(800, 1700) : b.matches('.meta span') ? 80 : 420;
      if (b.matches('.msg')) nodes.shift();       // the name is there first, then the words
      nodes.forEach(function(n){
        var s = document.createElement('span');
        s.className = 'rest';
        n.replaceWith(s);
        s.appendChild(n);
      });
      b.classList.remove('wait');
      if (end) window.scrollTo(0, document.documentElement.scrollHeight);
      if (!nodes.length) return true;
    }
    node = nodes.shift();
    node.parentNode.replaceWith(node);
    text = node.data;
    at = 0;
    node.data = '';
    rest.textContent = text;
    node.after(caret, rest);
    if (node.parentNode.closest('.sig, .pagefooter')){   // the channel is closed by then,
      caret.remove();                                            // its own cursor stays behind
      main.classList.remove('typing');
    }
    return true;
  }

  function start(){
    var mine = ++run;
    blocks = Array.from(main.querySelectorAll(BLOCKS)).filter(function(b){ return !b.closest('.away'); });
    blocks.forEach(function(b){ b.classList.add('wait'); });
    main.classList.add('typing');
    nodes = [];
    node = null;
    busy = true;
    due = performance.now() + 500;
    requestAnimationFrame(function frame(now){
      if (mine !== run) return;
      if (now - due > 400) due = now;             // back from another tab: carry on, no rush
      while (due <= now){
        if (!node || at >= text.length){
          if (!advance()) return finish();
          continue;
        }
        at++;
        if (window.sound) window.sound.key(!text[at - 1].trim(), at === text.length && !nodes.length && !!node.parentNode.closest('.msg'));
        node.data = text.slice(0, at);
        rest.textContent = text.slice(at);
        due += pace(text[at - 1]);
      }
      requestAnimationFrame(frame);
    });
  }

  document.addEventListener('click', function(e){
    var lang = e.target.closest('[data-lang]');
    if (lang){                                   // site.js has just put the other language in
      stop();
      if (e.detail) lang.blur();                 // Enter is for the text again
      show(page);
    }
    else if (e.target.closest('.sound')) return;
    else if (busy) finish();
    else if (next.contains(e.target)) turn(1);
    else if (back.contains(e.target)) turn(-1);
  });
  document.addEventListener('keydown', function(e){
    if (e.ctrlKey || e.metaKey || e.altKey || !/^(Enter|Escape| )$/.test(e.key)) return;
    if (e.key !== 'Escape' && e.target.closest('button, a')) return;
    if (!busy && e.key === ' ') return;
    e.preventDefault();
    if (e.repeat) return;
    if (busy) finish();
    else turn(e.key === 'Enter' ? 1 : -1);
  });
  main.addEventListener('click', function(){});  // Safari on a phone reports taps on plain text only then
  show(0);
})();

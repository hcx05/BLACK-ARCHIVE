// The transmission arrives one character at a time. The text is already in the
// page: each block waits its turn, and inside the current block the part that
// has not arrived keeps its place, so no line ever rewraps. A click, or Enter,
// Space or Escape, brings in the rest at once. With reduced motion set, or
// without this script, the whole text is simply there.
(function(){
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var main = document.querySelector('main');
  var BLOCKS = '.meta span, .rule, h1, .subhead, .msg, .file, .sys, .notes p, .sig span, .pagefooter';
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
  function finish(){
    join();
    blocks.forEach(function(b){ b.classList.remove('wait'); });
    main.querySelectorAll('.rest').forEach(function(s){ s.replaceWith(s.firstChild); });
    main.classList.remove('typing');
    busy = false;
    run++;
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
    if (node.parentNode.closest('.notes, .sig, .pagefooter')){   // the channel is closed by then,
      caret.remove();                                            // its own cursor stays behind
      main.classList.remove('typing');
    }
    return true;
  }

  function start(){
    var mine = ++run;
    blocks = Array.from(main.querySelectorAll(BLOCKS));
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
        node.data = text.slice(0, at);
        rest.textContent = text.slice(at);
        due += pace(text[at - 1]);
      }
      requestAnimationFrame(frame);
    });
  }

  document.addEventListener('click', function(e){
    if (!busy) return;
    if (e.target.closest('[data-lang]')){ join(); start(); }   // site.js has just put the other language in
    else finish();
  });
  document.addEventListener('keydown', function(e){
    if (!busy || e.target.closest('button') || !/^(Enter|Escape| )$/.test(e.key)) return;
    e.preventDefault();
    finish();
  });
  start();
})();

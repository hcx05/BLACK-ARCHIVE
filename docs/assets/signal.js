// Weak-signal look for the transmission page: static over the screen, and now
// and then a short burst that tears the text sideways. The text itself is never
// altered. With reduced motion set, only a still layer of static is shown.
(function(){
  var tile = document.createElement('canvas');
  tile.width = tile.height = 256;
  var ctx = tile.getContext('2d');
  var px = ctx.createImageData(256, 256);
  for (var i = 0; i < px.data.length; i += 4){
    px.data[i] = px.data[i + 1] = px.data[i + 2] = 255;
    px.data[i + 3] = Math.random() < 0.94 ? 0 : Math.random() * 255;  // sparse, so black stays black
  }
  ctx.putImageData(px, 0, 0);

  var layer = document.createElement('div');
  layer.className = 'signal';
  layer.setAttribute('aria-hidden', 'true');
  layer.style.setProperty('--static', 'url(' + tile.toDataURL() + ')');
  layer.innerHTML = '<i class="noise"></i><i class="band"></i>' +
    '<svg width="0" height="0"><filter id="tear" x="-5%" y="0" width="110%" height="100%" color-interpolation-filters="sRGB">' +
    // horizontal strips: most stay put (.5), a few shift left or right
    '<feTurbulence type="fractalNoise" baseFrequency="0 .035" numOctaves="2" result="n"/>' +
    '<feComponentTransfer in="n" result="strips">' +
    '<feFuncR type="discrete" tableValues=".5 .5 .5 .1 .5 .5 .9 .5 .5 .5"/>' +
    '<feFuncG type="discrete" tableValues=".5"/><feFuncA type="discrete" tableValues="1"/></feComponentTransfer>' +
    '<feDisplacementMap in="SourceGraphic" in2="strips" scale="0" xChannelSelector="R" yChannelSelector="G"/>' +
    '</filter></svg>';
  document.body.appendChild(layer);

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var text = document.querySelector('.wrap');
  var noise = layer.querySelector('feTurbulence');
  var shift = layer.querySelector('feDisplacementMap');

  function burst(frames){
    if (!frames){
      text.style.filter = '';
      layer.classList.remove('burst');
      setTimeout(function(){ burst(3 + Math.floor(Math.random() * 5)); }, 2500 + Math.random() * 5000);
      return;
    }
    if (document.hidden){ burst(0); return; }
    noise.setAttribute('seed', Math.floor(Math.random() * 1000));
    shift.setAttribute('scale', (0.3 + Math.random() * 0.7) * Math.min(70, window.innerWidth * 0.09));
    text.style.filter = 'url(#tear) brightness(' + (0.75 + Math.random() * 0.25).toFixed(2) + ')';
    layer.classList.add('burst');
    setTimeout(function(){ burst(frames - 1); }, 70);
  }
  burst(9);  // the channel tunes in
})();

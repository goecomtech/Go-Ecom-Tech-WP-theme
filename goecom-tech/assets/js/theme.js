/* GoEcom Tech — vanilla theme JS */
(function () {
    'use strict';

    // Off-canvas + mobile search toggles
    function setOpen(el, open) {
        if (!el) return;
        if (open) {
            el.hidden = false;
            requestAnimationFrame(function () { el.setAttribute('data-open', 'true'); });
            document.body.style.overflow = 'hidden';
        } else {
            el.removeAttribute('data-open');
            document.body.style.overflow = '';
            setTimeout(function () { el.hidden = true; }, 220);
        }
    }

    document.addEventListener('click', function (e) {
        var t = e.target.closest('[data-ge-toggle]');
        if (!t) return;
        var kind = t.getAttribute('data-ge-toggle');
        if (kind === 'offcanvas') {
            e.preventDefault();
            var oc = document.querySelector('[data-ge-offcanvas]');
            setOpen(oc, oc && oc.hidden);
        } else if (kind === 'search') {
            e.preventDefault();
            var s = document.querySelector('[data-ge-mobile-search]');
            if (s) {
                s.hidden = !s.hidden;
                if (!s.hidden) {
                    var input = s.querySelector('input[type="search"]');
                    if (input) input.focus();
                }
            }
        }
    });

    // Esc to close offcanvas
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            var oc = document.querySelector('[data-ge-offcanvas]');
            if (oc && !oc.hidden) setOpen(oc, false);
        }
    });

    // Countdown timers
    document.querySelectorAll('[data-ge-countdown]').forEach(function (el) {
        var end = parseInt(el.getAttribute('data-ge-countdown'), 10) * 1000;
        var d = el.querySelector('[data-d]');
        var h = el.querySelector('[data-h]');
        var m = el.querySelector('[data-m]');
        var s = el.querySelector('[data-s]');
        function pad(n) { return n < 10 ? '0' + n : '' + n; }
        function tick() {
            var diff = Math.max(0, end - Date.now());
            var sec = Math.floor(diff / 1000);
            if (d) d.textContent = pad(Math.floor(sec / 86400));
            if (h) h.textContent = pad(Math.floor((sec % 86400) / 3600));
            if (m) m.textContent = pad(Math.floor((sec % 3600) / 60));
            if (s) s.textContent = pad(sec % 60);
        }
        tick();
        setInterval(tick, 1000);
    });

    // Wishlist (cookie-backed)
    function readWishlist() {
        try {
            var raw = document.cookie.split('; ').find(function (c) { return c.indexOf('ge_wishlist=') === 0; });
            return raw ? JSON.parse(decodeURIComponent(raw.split('=')[1])) : [];
        } catch (e) { return []; }
    }
    function writeWishlist(arr) {
        document.cookie = 'ge_wishlist=' + encodeURIComponent(JSON.stringify(arr)) + '; path=/; max-age=2592000; SameSite=Lax';
    }
    function geToast(msg) {
        var t = document.createElement('div');
        t.className = 'ge-toast'; t.textContent = msg;
        document.body.appendChild(t);
        requestAnimationFrame(function(){ t.classList.add('is-visible'); });
        setTimeout(function(){ t.classList.remove('is-visible'); setTimeout(function(){ t.remove(); }, 250); }, 2200);
    }
    function refreshWishlistUI() {
        var ids = readWishlist();
        document.querySelectorAll('.ge-wishlist-btn').forEach(function (btn) {
            var id = parseInt(btn.getAttribute('data-product-id'), 10);
            btn.classList.toggle('is-active', ids.indexOf(id) !== -1);
        });
        document.querySelectorAll('[data-ge-wishlist-count]').forEach(function(el){
            el.textContent = ids.length;
            if (ids.length > 0) el.removeAttribute('hidden'); else el.setAttribute('hidden','hidden');
        });
    }
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.ge-wishlist-btn');
        if (!btn) return;
        e.preventDefault();
        var id = parseInt(btn.getAttribute('data-product-id'), 10);
        if (!id) return;
        var ids = readWishlist();
        var i = ids.indexOf(id);
        var added;
        if (i === -1) { ids.push(id); added = true; } else { ids.splice(i, 1); added = false; }
        writeWishlist(ids);
        refreshWishlistUI();
        geToast(added ? 'Added to wishlist' : 'Removed from wishlist');
    });
    refreshWishlistUI();
})();

/* v1.6.7 — Track Order skeleton on lookup submit */
(function(){
    var form = document.querySelector('[data-ge-track-form]');
    if(!form) return;
    var page = form.closest('.ge-track-page');
    form.addEventListener('submit', function(){
        if(page){ page.classList.add('is-loading'); }
        var skel = document.querySelector('[data-ge-track-skeleton]');
        if(skel){ skel.hidden = false; }
    });
})();

/* === v1.8.9: Auto-sliding reviews carousel on mobile (no page jump) === */
(function () {
  var track = document.querySelector('[data-ge-reviews-carousel]');
  if (!track) return;
  var idx = 0, paused = false;
  track.addEventListener('touchstart', function () { paused = true; }, { passive: true });
  track.addEventListener('touchend',   function () { setTimeout(function(){ paused = false; }, 4000); }, { passive: true });
  setInterval(function () {
    if (paused || window.innerWidth >= 768) return;
    var cards = track.children;
    if (!cards.length) return;
    idx = (idx + 1) % cards.length;
    var card = cards[idx];
    // Scroll only the carousel track horizontally — never the whole page.
    var left = card.offsetLeft - track.offsetLeft;
    if (typeof track.scrollTo === 'function') {
      track.scrollTo({ left: left, behavior: 'smooth' });
    } else {
      track.scrollLeft = left;
    }
  }, 4000);
})();

/* Dark mode toggle */
(function () {
  function apply(t, persist) {
    document.documentElement.setAttribute('data-theme', t);
    if (persist) {
      try {
        localStorage.setItem('ge-theme', t);
        localStorage.setItem('ge-theme-userset', '1');
      } catch (e) {}
    }
    document.querySelectorAll('[data-ge-theme-toggle]').forEach(function (b) {
      b.setAttribute('aria-pressed', t === 'dark' ? 'true' : 'false');
    });
    var meta = document.querySelector('meta[name="theme-color"]');
    if (meta) meta.setAttribute('content', t === 'dark' ? '#0b1220' : '#0066FF');
  }
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-ge-theme-toggle]');
    if (!b) return;
    e.preventDefault();
    var cur = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    apply(cur === 'dark' ? 'light' : 'dark', true);
  });
  // sync initial state without persisting
  apply(document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light', false);
})();

/* ===== Hero carousel ===== */
(function(){
  var sliders = document.querySelectorAll('[data-ge-hero-slider]');
  if(!sliders.length) return;
  sliders.forEach(function(root){
    var slides = root.querySelectorAll('.ge-hero__slide');
    var dots   = root.querySelectorAll('.ge-hero__dot');
    var prev   = root.querySelector('.ge-hero__nav--prev');
    var next   = root.querySelector('.ge-hero__nav--next');
    if(slides.length < 2) return;
    var idx = 0, total = slides.length;
    var interval = parseInt(root.getAttribute('data-interval'), 10);
    if(isNaN(interval)) interval = 4500;
    var timer = null;

    function go(n){
      idx = (n + total) % total;
      slides.forEach(function(s,i){
        s.classList.toggle('is-active', i === idx);
        s.setAttribute('aria-hidden', i === idx ? 'false' : 'true');
      });
      dots.forEach(function(d,i){
        d.classList.toggle('is-active', i === idx);
        d.setAttribute('aria-selected', i === idx ? 'true' : 'false');
      });
    }
    function start(){ if(interval > 0){ stop(); timer = setInterval(function(){ go(idx + 1); }, interval); } }
    function stop(){ if(timer){ clearInterval(timer); timer = null; } }

    if(prev) prev.addEventListener('click', function(){ go(idx - 1); start(); });
    if(next) next.addEventListener('click', function(){ go(idx + 1); start(); });
    dots.forEach(function(d){
      d.addEventListener('click', function(){
        var i = parseInt(d.getAttribute('data-index'), 10) || 0;
        go(i); start();
      });
    });

    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);

    // touch swipe
    var sx = 0, dx = 0;
    root.addEventListener('touchstart', function(e){ sx = e.touches[0].clientX; dx = 0; stop(); }, {passive:true});
    root.addEventListener('touchmove',  function(e){ dx = e.touches[0].clientX - sx; }, {passive:true});
    root.addEventListener('touchend',   function(){ if(Math.abs(dx) > 40){ go(idx + (dx < 0 ? 1 : -1)); } start(); });

    start();
  });
})();

/* ===== Variation swatches / buttons / radios ===== */
(function(){
  var COLORS = {'কালো':'#111827','black':'#111827','সাদা':'#ffffff','white':'#ffffff','লাল':'#dc2626','red':'#dc2626','নীল':'#2563eb','blue':'#2563eb','সবুজ':'#16a34a','green':'#16a34a','হলুদ':'#facc15','yellow':'#facc15','কমলা':'#f97316','orange':'#f97316','গোলাপি':'#ec4899','pink':'#ec4899','বেগুনি':'#7c3aed','purple':'#7c3aed','ছাই':'#9ca3af','ধূসর':'#9ca3af','gray':'#9ca3af','grey':'#9ca3af','বাদামি':'#92400e','brown':'#92400e','নেভি':'#1e3a8a','navy':'#1e3a8a','মেরুন':'#7f1d1d','maroon':'#7f1d1d','সোনালি':'#d4a017','gold':'#d4a017','রুপালি':'#c0c0c0','silver':'#c0c0c0','আকাশি':'#38bdf8','sky':'#38bdf8','turquoise':'#40e0d0','teal':'#0f766e','cyan':'#06b6d4','lime':'#84cc16','cream':'#fffdd0','beige':'#f5f5dc','ivory':'#fffff0','charcoal':'#36454f','coral':'#ff7f50','olive':'#808000','indigo':'#4f46e5','lavender':'#e6e6fa'};
  function colorOf(label, value){
    var keys=[label,value].map(function(s){return String(s||'').trim().toLowerCase();});
    for(var i=0;i<keys.length;i++){ if(COLORS[keys[i]]) return COLORS[keys[i]]; var k=keys[i].replace(/[-_]/g,' ').split(' ')[0]; if(COLORS[k]) return COLORS[k]; if(window.CSS&&CSS.supports&&CSS.supports('color',keys[i].replace(/\s/g,''))) return keys[i].replace(/\s/g,''); }
    return '';
  }
  function build(wrap){
    var mode=wrap.getAttribute('data-ge-variation'), sel=wrap.querySelector('select');
    if(!sel||mode==='dropdown'||wrap.querySelector('.ge-var-opts')) return;
    var isColor=wrap.getAttribute('data-ge-color')==='1';
    var box=document.createElement('div');
    box.className='ge-var-opts ge-var-opts--'+mode+(isColor?' is-color':'');
    var row=sel.closest('tr'), label=row&&row.querySelector('th');
    box.setAttribute('role',mode==='radio'?'radiogroup':'group');
    if(label) box.setAttribute('aria-label',label.textContent.trim());
    wrap.appendChild(box); wrap.classList.add('is-enhanced');
    sel.setAttribute('aria-hidden','true'); sel.setAttribute('tabindex','-1');
    function render(){
      var focused=document.activeElement&&box.contains(document.activeElement)?document.activeElement.getAttribute('data-value'):null;
      box.innerHTML='';
      Array.prototype.forEach.call(sel.options,function(o){
        if(!o.value) return;
        var b=document.createElement('button'); b.type='button';
        b.className='ge-var-opt'+(o.value===sel.value?' is-selected':'')+(o.disabled?' is-disabled':'');
        b.setAttribute('data-value',o.value);
        if(mode==='radio'){
          b.setAttribute('role','radio');
          b.setAttribute('aria-checked',o.value===sel.value?'true':'false');
          b.setAttribute('tabindex',o.value===sel.value||(!sel.value&&o.index===1)?'0':'-1');
        }
        if(o.disabled) b.disabled=true;
        var c=isColor?colorOf(o.text,o.value):'';
        if(c){ b.style.setProperty('--ge-swatch',c); b.classList.add('has-swatch'); }
        b.innerHTML=(mode==='radio'?'<span class="ge-var-dot"></span>':'')+(c?'<span class="ge-var-sw"></span>':'')+'<span class="ge-var-txt"></span>';
        b.querySelector('.ge-var-txt').textContent=o.text;
        b.addEventListener('click',function(){
          sel.value=o.value;
          sel.dispatchEvent(new Event('change',{bubbles:true}));
          render();
        });
        if(mode==='radio') b.addEventListener('keydown',function(e){
          if(['ArrowRight','ArrowDown','ArrowLeft','ArrowUp'].indexOf(e.key)===-1) return;
          e.preventDefault();
          var options=Array.prototype.slice.call(box.querySelectorAll('[role="radio"]'));
          var current=options.indexOf(b), direction=(e.key==='ArrowRight'||e.key==='ArrowDown')?1:-1;
          if(options.length){ var next=options[(current+direction+options.length)%options.length]; next.focus(); next.click(); }
        });
        box.appendChild(b);
      });
      if(focused){ Array.prototype.some.call(box.querySelectorAll('.ge-var-opt'),function(b){ if(b.getAttribute('data-value')===focused){b.focus();return true;} return false; }); }
    }
    render();
    sel.addEventListener('change',render);
    new MutationObserver(render).observe(sel,{childList:true,subtree:true,attributes:true});
    var form=sel.closest('form'); if(form){ form.addEventListener('reset',function(){setTimeout(render,0);}); form.addEventListener('click',function(e){ if(e.target.closest('.reset_variations')) setTimeout(render,50); }); }
  }
  function init(){ document.querySelectorAll('[data-ge-variation]').forEach(build); }
  if(document.readyState==='loading') document.addEventListener('DOMContentLoaded',init); else init();
  document.addEventListener('wc_variation_form',init);
  if(window.jQuery) jQuery(document.body).on('wc_variation_form',init);
})();

/* ===== Single product quantity stepper (- / +) ===== */
(function(){
  function enhanceQty(wrap){
    if(!wrap || wrap.dataset.geQtyReady === '1') return;
    var input = wrap.querySelector('input.qty');
    if(!input || input.type === 'hidden') return;
    wrap.dataset.geQtyReady = '1';
    wrap.classList.add('ge-qty-stepper');

    var dec = document.createElement('button');
    dec.type = 'button';
    dec.className = 'ge-qty-btn ge-qty-btn--dec';
    dec.setAttribute('aria-label', 'Decrease quantity');
    dec.textContent = '−';

    var inc = document.createElement('button');
    inc.type = 'button';
    inc.className = 'ge-qty-btn ge-qty-btn--inc';
    inc.setAttribute('aria-label', 'Increase quantity');
    inc.textContent = '+';

    wrap.insertBefore(dec, input);
    wrap.appendChild(inc);

    function stepVal(dir){
      var step = parseFloat(input.getAttribute('step')) || 1;
      var min  = input.getAttribute('min');
      var max  = input.getAttribute('max');
      var minN = (min !== null && min !== '') ? parseFloat(min) : 1;
      var maxN = (max !== null && max !== '') ? parseFloat(max) : Infinity;
      var cur  = parseFloat(input.value);
      if(isNaN(cur)) cur = minN;
      var next = Math.max(minN, Math.min(maxN, cur + dir * step));
      input.value = String(next);
      input.dispatchEvent(new Event('input', { bubbles: true }));
      input.dispatchEvent(new Event('change', { bubbles: true }));
    }

    dec.addEventListener('click', function(){ stepVal(-1); });
    inc.addEventListener('click', function(){ stepVal(1); });
  }
  function initQty(){
    document.querySelectorAll('.woocommerce div.product form.cart .quantity').forEach(enhanceQty);
  }
  if(document.readyState==='loading') document.addEventListener('DOMContentLoaded',initQty); else initQty();
  if(window.jQuery) jQuery(document.body).on('wc_variation_form found_variation',initQty);
})();

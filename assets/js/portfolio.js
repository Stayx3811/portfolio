/* =====================================================================
   Portfolio public : interactions et animations.
   ---------------------------------------------------------------------
   Dependances locales (assets/js/vendor) : GSAP + ScrollTrigger, Lenis.
   Tout le contenu est visible sans JS : les etats de depart des
   animations sont poses ici, jamais dans le CSS. Si une librairie ne
   charge pas, la page reste lisible et les liens marchent.

   Repris de l'ancien site (assets/js/main.js) : l'ecran de chargement
   facon terminal Kali et le fond de noeuds relies.
   ===================================================================== */
(function () {
  'use strict';

  var doc = document, body = doc.body, root = doc.documentElement;
  var $ = function (s, c) { return (c || doc).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || doc).querySelectorAll(s)); };
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
  var hasGsap = typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined';
  var lenis = null;

  /* file d'attente : les entrees du hero attendent la fin du chargement */
  var ready = false, readyQueue = [];
  function whenReady(fn) { if (ready) fn(); else readyQueue.push(fn); }
  function setReady() { if (ready) return; ready = true; readyQueue.splice(0).forEach(function (fn) { fn(); }); }

  /* ------------------------------ ecran de chargement ------------------------------
     Joue une fois par onglet (sessionStorage), sur l'accueil seulement.
     Environ 3 s, interruptible au clic ou a la premiere touche. Avec les
     animations reduites, le texte s'ecrit d'un coup puis l'ecran se retire. */
  function setupBoot() {
    var boot = $('[data-boot]');
    var log = boot ? $('[data-boot-log]', boot) : null;
    var seen = false;
    try { seen = sessionStorage.getItem('booted') === '1'; } catch (e) {}
    if (!boot || !log || seen) { setReady(); return; }
    try { sessionStorage.setItem('booted', '1'); } catch (e) {}

    var lines = [];
    try { lines = JSON.parse(boot.dataset.lines || '[]'); } catch (e) {}
    var fast = reduce.matches;
    var timers = [], finished = false;

    boot.hidden = false;
    body.style.overflow = 'hidden';

    function done() {
      if (finished) return;
      finished = true;
      timers.forEach(clearTimeout);
      boot.classList.add('is-gone');
      body.style.overflow = '';
      doc.removeEventListener('keydown', done);
      setTimeout(function () { boot.hidden = true; }, 600);
      setReady();
    }

    function line(cls) {
      var el = doc.createElement('span');
      el.className = 'bl' + (cls ? ' ' + cls : '');
      log.appendChild(el);
      log.scrollTop = log.scrollHeight;
      return el;
    }
    function span(parent, cls, text) {
      var s = doc.createElement('span');
      if (cls) s.className = cls;
      s.textContent = text;
      parent.appendChild(s);
      return s;
    }

    var ops = [];
    var op = function (delay, fn) { ops.push({ delay: delay, fn: fn }); };
    var out = function (t) { op(70, function () { line('out').textContent = t; }); };
    var gap = function () { op(30, function () { line('').textContent = ' '; }); };
    var hex = function (off, bytes, ascii) {
      op(30, function () {
        var l = line('hex');
        l.textContent = off + '  ' + bytes + '  ';
        span(l, 'hx-a', '|' + ascii + '|');
      });
    };

    var typing = null;
    function cmd(text) {
      op(140, function () {
        var a = line('cmd');
        span(a, 'ps1', '┌──(yanis㉿kali)-[');
        span(a, 'pth', '~');
        span(a, 'ps1', ']');
        typing = line('cmd');
        span(typing, 'ps1', '└─$ ');
        span(typing, 'tp', '');
        span(typing, 'cur', '');
      });
      text.split('').forEach(function (ch) {
        op(14, function () { $('.tp', typing).textContent += ch; });
      });
      op(120, function () { var c = $('.cur', typing); if (c) c.remove(); });
    }

    var barEl = null;
    function bar(label, ms) {
      var cells = 24, steps = 12;
      op(40, function () {
        barEl = line('out');
        barEl.textContent = label + '  [';
        span(barEl, 'pb', '');
        barEl.appendChild(doc.createTextNode('] '));
        span(barEl, 'pc', '0%');
      });
      for (var s = 1; s <= steps; s++) {
        (function (s) {
          op(Math.round(ms / steps), function () {
            var full = Math.round((s / steps) * cells);
            $('.pb', barEl).textContent = new Array(full + 1).join('█') + new Array(cells - full + 1).join('░');
            $('.pc', barEl).textContent = Math.round((s / steps) * 100) + '%';
          });
        })(s);
      }
    }

    cmd('./access.sh yanislameche.fr');
    if (lines[0]) out(lines[0]);
    if (lines[1]) out(lines[1]);
    out('[*] TLS handshake .......... AES-256-GCM');
    gap();
    hex('00000000', '59 61 6e 69 73 20 4c 41  4d 45 43 48 45 20 2d 20', 'Yanis LAMECHE - ');
    hex('00000010', '42 55 54 20 52 54 20 43  59 42 45 52 53 45 43 20', 'BUT RT CYBERSEC ');
    gap();
    bar(lines[2] || '[*] ...', 460);
    op(90, function () { line('good').textContent = lines[3] || ''; });

    var i = 0;
    (function step() {
      if (i >= ops.length) { timers.push(setTimeout(done, fast ? 1100 : 380)); return; }
      var cur = ops[i++];
      timers.push(setTimeout(function () { cur.fn(); step(); }, fast ? 0 : cur.delay));
    })();

    boot.addEventListener('click', done);
    doc.addEventListener('keydown', done);
    timers.push(setTimeout(done, 6000));   /* filet de securite */
  }

  /* ------------------------------ fond anime ------------------------------
     Noeuds relies par des lignes, sur toute la page (canvas fixe).
     - pointer-events:none cote CSS : le contenu reste cliquable ;
     - couleurs lues sur les variables CSS, relues au changement de theme ;
     - densite proportionnelle a l'ecran, plafonnee ;
     - la boucle s'arrete quand l'onglet est masque ;
     - la derive continue meme avec les animations reduites, comme sur
       l'ancien site (choix du proprietaire), mais plus lentement. */
  function setupNet() {
    var cv = $('[data-netfx]');
    var ctx = cv && cv.getContext && cv.getContext('2d');
    if (!ctx) return;
    var LINK = 140, w = 0, h = 0, H = 0, PAD = 120, dpr = 1, nodes = [], raf = null, off = 0;
    var palette = [], lineRGB = '143,163,184', speed = reduce.matches ? .35 : 1;

    function rgb(c) {
      c = (c || '').trim();
      var m = /^#([0-9a-f]{3}|[0-9a-f]{6})$/i.exec(c);
      if (!m) return null;
      var x = m[1];
      if (x.length === 3) x = x[0] + x[0] + x[1] + x[1] + x[2] + x[2];
      return parseInt(x.slice(0, 2), 16) + ',' + parseInt(x.slice(2, 4), 16) + ',' + parseInt(x.slice(4, 6), 16);
    }
    function readColors() {
      var cs = getComputedStyle(body);
      palette = ['--c-moi', '--c-but', '--c-perso', '--c-dip'].map(function (v) { return rgb(cs.getPropertyValue(v)) || '143,163,184'; });
      lineRGB = rgb(cs.getPropertyValue('--text3')) || '120,128,140';
    }
    function resize() {
      w = window.innerWidth; h = window.innerHeight;
      dpr = Math.min(window.devicePixelRatio || 1, 2);
      cv.width = w * dpr; cv.height = h * dpr;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      H = h + PAD * 2;
      var count = Math.max(16, Math.min(64, Math.round((w * H) / 24000)));
      nodes = [];
      for (var i = 0; i < count; i++) {
        nodes.push({ x: Math.random() * w, y: Math.random() * H, vx: (Math.random() - .5) * .45, vy: (Math.random() - .5) * .45,
          r: 1.2 + Math.random() * 1.6, c: i % 4 });
      }
    }
    function draw() {
      ctx.clearRect(0, 0, w, h);
      var pts = nodes.map(function (n) { return { x: n.x, y: ((n.y - off) % H + H) % H - PAD, r: n.r, c: n.c }; });
      var light = body.classList.contains('light');
      var k = light ? .32 : .22;
      for (var i = 0; i < pts.length; i++) {
        var a = pts[i];
        for (var j = i + 1; j < pts.length; j++) {
          var b = pts[j], dx = a.x - b.x, dy = a.y - b.y, d2 = dx * dx + dy * dy;
          if (d2 > LINK * LINK) continue;
          ctx.strokeStyle = 'rgba(' + lineRGB + ',' + ((1 - Math.sqrt(d2) / LINK) * k).toFixed(3) + ')';
          ctx.lineWidth = 1;
          ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(b.x, b.y); ctx.stroke();
        }
      }
      pts.forEach(function (n) {
        ctx.fillStyle = 'rgba(' + palette[n.c] + ',' + (light ? .75 : .7) + ')';
        ctx.beginPath(); ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2); ctx.fill();
      });
    }
    function step() {
      nodes.forEach(function (n) {
        n.x += n.vx * speed; n.y += n.vy * speed;
        if (n.x < 0 || n.x > w) n.vx *= -1;
        if (n.y < 0 || n.y > H) n.vy *= -1;
      });
      draw();
      raf = requestAnimationFrame(step);
    }
    function start() { if (!raf) raf = requestAnimationFrame(step); }
    function stop() { if (raf) { cancelAnimationFrame(raf); raf = null; } }

    readColors(); resize(); draw(); start();
    /* leger decalage au defilement : le champ glisse moins vite que la page */
    window.addEventListener('scroll', function () { off = (window.scrollY || 0) * .12; if (!raf) draw(); }, { passive: true });
    doc.addEventListener('visibilitychange', function () { doc.hidden ? stop() : start(); });
    var rt = null;
    window.addEventListener('resize', function () { clearTimeout(rt); rt = setTimeout(function () { resize(); draw(); }, 160); });
    window.addEventListener('themechange', function () { readColors(); draw(); });
  }

  /* ------------------------------ theme ------------------------------ */
  var themeBtn = $('[data-theme-toggle]');
  function syncThemeLabel() {
    if (!themeBtn) return;
    var light = body.classList.contains('light');
    themeBtn.setAttribute('aria-label', light ? themeBtn.dataset.labelDark : themeBtn.dataset.labelLight);
  }
  if (themeBtn) {
    syncThemeLabel();
    themeBtn.addEventListener('click', function () {
      var light = body.classList.toggle('light');
      try { localStorage.setItem('theme', light ? 'light' : 'dark'); } catch (e) {}
      syncThemeLabel();
      window.dispatchEvent(new Event('themechange'));
    });
  }

  /* ------------------------------ menu des langues ------------------------------ */
  function setupLang() {
    var btn = $('[data-lang-btn]'), menu = $('[data-lang-menu]');
    if (!btn || !menu) return;
    var items = $$('a', menu);
    function open(focusFirst) {
      menu.hidden = false;
      btn.setAttribute('aria-expanded', 'true');
      if (focusFirst) (menu.querySelector('.is-current') || items[0]).focus();
    }
    function close(refocus) {
      if (menu.hidden) return;
      menu.hidden = true;
      btn.setAttribute('aria-expanded', 'false');
      if (refocus) btn.focus();
    }
    btn.addEventListener('click', function () { menu.hidden ? open(false) : close(false); });
    btn.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowDown') { e.preventDefault(); open(true); }
    });
    menu.addEventListener('keydown', function (e) {
      var i = items.indexOf(doc.activeElement);
      if (e.key === 'ArrowDown') { e.preventDefault(); items[(i + 1) % items.length].focus(); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); items[(i - 1 + items.length) % items.length].focus(); }
      else if (e.key === 'Home') { e.preventDefault(); items[0].focus(); }
      else if (e.key === 'End') { e.preventDefault(); items[items.length - 1].focus(); }
      else if (e.key === 'Tab') { close(false); }
    });
    doc.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(true); });
    doc.addEventListener('click', function (e) { if (!e.target.closest('[data-lang]')) close(false); });
  }

  /* ------------------------------ menu mobile ------------------------------ */
  var burger = $('[data-burger]');
  function setMenu(open) {
    if (!burger) return;
    body.classList.toggle('menu-open', open);
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    burger.setAttribute('aria-label', open ? burger.dataset.labelClose : burger.dataset.labelOpen);
    if (lenis) { open ? lenis.stop() : lenis.start(); }
  }
  if (burger) {
    burger.addEventListener('click', function () { setMenu(!body.classList.contains('menu-open')); });
    doc.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && body.classList.contains('menu-open')) { setMenu(false); burger.focus(); }
    });
    window.matchMedia('(min-width: 881px)').addEventListener('change', function (m) { if (m.matches) setMenu(false); });
  }

  /* ------------------------------ nav : fond et section active ------------------------------ */
  var nav = $('[data-nav]');
  var progress = $('.progress span');
  function onScroll() {
    var y = window.scrollY || root.scrollTop;
    if (nav) nav.classList.toggle('is-scrolled', y > 24);
    if (progress) {
      var max = root.scrollHeight - window.innerHeight;
      progress.style.transform = 'scaleX(' + (max > 0 ? Math.min(1, y / max) : 0) + ')';
    }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  var navLinks = $$('[data-navlink]');
  var navInd = $('[data-nav-ind]');
  /* trait sous le lien actif : position et largeur du lien, couleur de sa route */
  function placeInd() {
    if (!navInd) return;
    var a = navLinks.filter(function (l) { return l.classList.contains('is-active'); })[0];
    if (!a || !a.offsetWidth) { navInd.classList.remove('is-on'); return; }
    navInd.style.setProperty('--x', (a.offsetLeft + 11) + 'px');
    navInd.style.setProperty('--w', (a.offsetWidth - 22) + 'px');
    navInd.style.setProperty('--ind', getComputedStyle(a).getPropertyValue('--rc'));
    navInd.classList.add('is-on');
  }
  window.addEventListener('resize', placeInd);
  window.addEventListener('themechange', placeInd);
  if ('IntersectionObserver' in window && navLinks.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        navLinks.forEach(function (a) {
          var on = a.dataset.navlink === en.target.id;
          a.classList.toggle('is-active', on);
          if (on) a.setAttribute('aria-current', 'location'); else a.removeAttribute('aria-current');
        });
        placeInd();
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    navLinks.forEach(function (a) { var s = doc.getElementById(a.dataset.navlink); if (s) io.observe(s); });
  }

  /* ------------------------------ defilement doux ------------------------------ */
  function navOffset() { return -((nav ? nav.offsetHeight : 60) + 8); }

  function scrollToEl(el, done) {
    if (!el) return;
    var finish = function () {
      if (!el.hasAttribute('tabindex')) el.setAttribute('tabindex', '-1');
      el.focus({ preventScroll: true });
      if (done) done();
    };
    if (lenis) {
      /* Lenis applique deja le scroll-padding-top du CSS (hauteur de la nav) */
      lenis.scrollTo(el, { duration: 1.25, onComplete: finish });
    } else {
      var top = el.getBoundingClientRect().top + window.scrollY + navOffset();
      window.scrollTo({ top: top, behavior: reduce.matches ? 'auto' : 'smooth' });
      setTimeout(finish, reduce.matches ? 0 : 700);
    }
  }

  if (typeof window.Lenis !== 'undefined' && !reduce.matches) {
    lenis = new window.Lenis({ duration: 1.1, easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); }, smoothWheel: true });
    window.__lenis = lenis; /* reutilise par les etapes du demontage AURA */
    if (hasGsap) {
      lenis.on('scroll', window.ScrollTrigger.update);
      window.gsap.ticker.add(function (time) { lenis.raf(time * 1000); });
      window.gsap.ticker.lagSmoothing(0);
    } else {
      var raf = function (t) { lenis.raf(t); requestAnimationFrame(raf); };
      requestAnimationFrame(raf);
    }
  }

  /* liens internes (#section), sauf ceux de la topologie, geres plus bas */
  doc.addEventListener('click', function (e) {
    var a = e.target.closest('a[href^="#"]');
    if (!a || a.hasAttribute('data-route')) return;
    var id = a.getAttribute('href').slice(1);
    var el = id === 'top' ? $('#top') : doc.getElementById(id);
    if (!el) return;
    e.preventDefault();
    setMenu(false);
    scrollToEl(el);
    if (history.replaceState) history.replaceState(null, '', '#' + id);
  });

  /* ------------------------------ topologie du hero ------------------------------ */
  var topo = $('[data-topo]');
  var topoWide = window.matchMedia('(min-width: 641px)');

  function setupTopo() {
    if (!topo) return;
    var svg = $('.topo__wires', topo);
    var packet = $('.topo__packet', topo);
    var wires = {};
    $$('[data-wire]', topo).forEach(function (w) { wires[w.dataset.wire] = { el: w, len: w.getTotalLength() }; });
    var order = ['moi', 'but', 'perso', 'diplomes'];
    var st = { idle: null, busy: false };

    function place(name, t) {
      var w = wires[name];
      var p = w.el.getPointAtLength(w.len * t);
      packet.setAttribute('cx', p.x);
      packet.setAttribute('cy', p.y);
    }
    var firstJoint = $('.topo__joint', topo);
    function hot(name) {
      Object.keys(wires).forEach(function (k) { wires[k].el.classList.toggle('is-hot', k === name); });
      if (name && wires[name]) {
        /* le tronc est partage : le fil actif passe au premier plan, le paquet prend sa couleur */
        if (firstJoint) svg.insertBefore(wires[name].el, firstJoint);
        packet.style.fill = getComputedStyle(wires[name].el).stroke;
      }
    }

    /* boucle au repos : le paquet visite chaque noeud a tour de role */
    function idleLoop() {
      if (!hasGsap || reduce.matches || !topoWide.matches) { packet.style.opacity = '0'; return; }
      var gsap = window.gsap;
      st.idle = gsap.timeline({ repeat: -1 });
      order.forEach(function (name) {
        var o = { t: 0 };
        st.idle
          .set(packet, { opacity: 1 })
          .call(function () { hot(name); })
          .to(o, { t: 1, duration: 1.3, ease: 'power2.inOut', onUpdate: function () { place(name, o.t); } })
          .to(packet, { opacity: 0, duration: .25 }, '+=.15')
          .call(function () { hot(null); })
          .to({}, { duration: .45 });
      });
    }

    function route(name, done) {
      var gsap = window.gsap;
      if (!hasGsap || reduce.matches || !topoWide.matches || !wires[name]) { done(); return; }
      if (st.idle) { st.idle.kill(); st.idle = null; }
      st.busy = true;
      hot(name);
      var o = { t: 0 };
      var node = $('.topo__node--' + name, topo);
      gsap.timeline({
        onComplete: function () {
          st.busy = false;
          node.classList.remove('is-hit');
          done();
          setTimeout(function () { if (!st.busy && !st.idle) idleLoop(); }, 1400);
        }
      })
        .set(packet, { opacity: 1 })
        .to(o, { t: 1, duration: .55, ease: 'power3.in', onUpdate: function () { place(name, o.t); } })
        .call(function () { node.classList.add('is-hit'); })
        .to(packet, { attr: { r: 9 }, opacity: 0, duration: .3, ease: 'power2.out' })
        .set(packet, { attr: { r: 5 } });
    }

    $$('[data-route]', topo).forEach(function (a) {
      var name = a.dataset.route;
      a.addEventListener('mouseenter', function () { if (!st.busy) hot(name); });
      a.addEventListener('focus', function () { if (!st.busy) hot(name); });
      a.addEventListener('mouseleave', function () { if (!st.busy && !st.idle) hot(null); });
      a.addEventListener('click', function (e) {
        var el = doc.getElementById(name);
        if (!el) return;
        e.preventDefault();
        route(name, function () { scrollToEl(el); });
        if (history.replaceState) history.replaceState(null, '', '#' + name);
      });
    });

    /* entree : le noeud YL apparait, les fils se dessinent, puis les noeuds */
    if (hasGsap && !reduce.matches && topoWide.matches) {
      var gsap = window.gsap;
      Object.keys(wires).forEach(function (k) { gsap.set(wires[k].el, { strokeDasharray: wires[k].len, strokeDashoffset: wires[k].len }); });
      gsap.set(packet, { opacity: 0 });
      /* on anime le contenu des noeuds, pas les noeuds : leur translate(-50%) en CSS doit rester intact */
      var nodeParts = $$('.topo__node > *', topo);
      gsap.set([$('.topo__core', topo), $('.topo__hint', topo)].concat(nodeParts), { opacity: 0 });
      whenReady(function () {
        gsap.timeline({ delay: .2, onComplete: idleLoop })
          .fromTo('.topo__core', { scale: .86, opacity: 0 }, { scale: 1, opacity: 1, duration: .8, ease: 'power3.out' })
          .to($$('.topo__wire', topo), { strokeDashoffset: 0, duration: 1, ease: 'power2.inOut', stagger: .08 }, '-=.35')
          .fromTo(nodeParts, { opacity: 0, y: 10 }, { opacity: 1, y: 0, duration: .6, ease: 'power3.out', stagger: .07 }, '-=.55')
          .to('.topo__hint', { opacity: 1, duration: .5 }, '-=.2')
          .add(function () { $$('.topo__wire', topo).forEach(function (w) { w.style.strokeDasharray = ''; w.style.strokeDashoffset = ''; }); });
      });
    } else {
      packet.style.opacity = '0';
    }
  }

  /* ------------------------------ animations au defilement ------------------------------ */
  function setupMotion() {
    if (!hasGsap) return;
    var gsap = window.gsap, ST = window.ScrollTrigger;
    gsap.registerPlugin(ST);
    var mm = gsap.matchMedia();

    mm.add('(prefers-reduced-motion: no-preference)', function () {
      /* hero : joue apres l'ecran de chargement */
      var title = $$('.hero__title .line');
      if (title.length) {
        var parts = ['.hero__lead', '.hero__meta', '.hero__cta'];
        gsap.set(title, { yPercent: 40, opacity: 0 });
        gsap.set(parts, { y: 16, opacity: 0 });
        whenReady(function () {
          gsap.to(title, { yPercent: 0, opacity: 1, duration: 1, ease: 'power4.out', stagger: .1, delay: .05 });
          gsap.to(parts, { y: 0, opacity: 1, duration: .8, ease: 'power3.out', stagger: .08, delay: .3 });
        });
      }

      /* apparitions par lot */
      gsap.set('[data-reveal]', { opacity: 0, y: 18 });
      ST.batch('[data-reveal]', {
        start: 'top 90%',
        once: true,
        onEnter: function (els) { gsap.to(els, { opacity: 1, y: 0, duration: .7, ease: 'power3.out', stagger: .06, overwrite: true }); }
      });

      /* titres de section */
      $$('.sec__title, .contact__title').forEach(function (h) {
        gsap.from(h, { y: 28, opacity: 0, duration: .9, ease: 'power3.out', scrollTrigger: { trigger: h, start: 'top 88%', once: true } });
      });

      /* images projet (page detaillee) */
      $$('[data-reveal-img]').forEach(function (f) {
        gsap.from(f, { clipPath: 'inset(12% 6% 12% 6% round 14px)', opacity: .2, duration: 1.2, ease: 'power3.out',
          scrollTrigger: { trigger: f, start: 'top 92%', once: true } });
      });

      /* parcours : les pastilles s'allument en passant sur la ligne */
      $$('.tl-dot').forEach(function (d) {
        gsap.from(d, { scale: .5, opacity: 0, duration: .5, ease: 'back.out(2)', scrollTrigger: { trigger: d, start: 'top 85%', once: true } });
      });
    });

    /* perso : piste epinglee, ecran large uniquement */
    var perso = $('[data-perso]');
    var track = $('[data-perso-track]');
    var bar = $('.perso__progress span');
    if (perso && track) {
      mm.add('(min-width: 900px) and (prefers-reduced-motion: no-preference)', function () {
        perso.classList.add('is-pinned');
        var dist = function () {
          var vw = window.innerWidth;
          var gutter = parseFloat(getComputedStyle($('.perso__viewport')).paddingLeft) || 0;
          return Math.max(0, track.scrollWidth - vw + gutter * 2);
        };
        var tween = gsap.to(track, {
          x: function () { return -dist(); },
          ease: 'none',
          scrollTrigger: {
            trigger: perso, start: 'top top', end: function () { return '+=' + dist(); },
            pin: '.perso__pin', scrub: .6, invalidateOnRefresh: true, anticipatePin: 1,
            onUpdate: function (s) { if (bar) bar.style.transform = 'scaleX(' + s.progress + ')'; }
          }
        });
        return function () { perso.classList.remove('is-pinned'); tween.kill(); gsap.set(track, { clearProps: 'transform' }); };
      });
    }

    /* fiabilite : recalculer quand les images et polices sont pretes */
    window.addEventListener('load', function () { ST.refresh(); });
    if (doc.fonts && doc.fonts.ready) doc.fonts.ready.then(function () { ST.refresh(); });
  }

  /* barre de progression de la piste en mode defilement natif (mobile) */
  var vp = $('.perso__viewport');
  var vpBar = $('.perso__progress span');
  if (vp && vpBar) {
    vp.addEventListener('scroll', function () {
      if ($('[data-perso]').classList.contains('is-pinned')) return;
      var max = vp.scrollWidth - vp.clientWidth;
      vpBar.style.transform = 'scaleX(' + (max > 0 ? vp.scrollLeft / max : 0) + ')';
    }, { passive: true });
  }

  /* ------------------------------ formulaire de contact ------------------------------ */
  function setupForm() {
    var form = $('[data-contact]');
    if (!form) return;

    /* Turnstile : rendu explicite pour suivre le theme du site, pas celui
       du systeme. Le widget est refait quand on change de theme. */
    var ts = $('[data-turnstile]', form);
    var widget = null;
    function renderTs() {
      if (!window.turnstile) return;
      if (widget !== null) { try { window.turnstile.remove(widget); } catch (e) {} }
      widget = window.turnstile.render(ts, {
        sitekey: ts.dataset.sitekey,
        theme: body.classList.contains('light') ? 'light' : 'dark',
        language: ts.dataset.lang,
        appearance: 'always',
        size: 'flexible'
      });
      ts.classList.add('is-ready');
    }
    if (ts) {
      window.onTurnstileLoad = renderTs;
      window.addEventListener('themechange', renderTs);
      var addTs = function () {
        var sc = doc.createElement('script');
        sc.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit&onload=onTurnstileLoad';
        sc.async = true;
        doc.head.appendChild(sc);
      };
      /* la case apparait quand on arrive au formulaire, pas au chargement de la page */
      if ('IntersectionObserver' in window) {
        var tio = new IntersectionObserver(function (es) {
          if (es[0].isIntersecting) { tio.disconnect(); addTs(); }
        }, { rootMargin: '500px 0px' });
        tio.observe(form);
      } else addTs();
    }
    if (!window.fetch) return;
    var status = $('[data-status]', form);
    var btn = $('button[type="submit"]', form);
    var label = $('[data-label]', btn);
    var labelText = label ? label.textContent : '';

    function say(msg, kind) {
      status.textContent = msg;
      status.classList.toggle('is-ok', kind === 'ok');
      status.classList.toggle('is-err', kind === 'err');
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var bad = null;
      $$('input[required], textarea[required]', form).forEach(function (f) {
        var ok = f.checkValidity();
        f.setAttribute('aria-invalid', ok ? 'false' : 'true');
        if (!ok && !bad) bad = f;
      });
      if (bad) { bad.focus(); say(bad.validationMessage, 'err'); return; }
      var tok = $('[name="cf-turnstile-response"]', form);
      if (ts && !(tok && tok.value)) { say(form.dataset.msgCaptcha, 'err'); return; }

      btn.disabled = true;
      if (label) label.textContent = form.dataset.msgSending;
      say('', null);

      fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        .then(function (r) { return r.json().catch(function () { return { ok: false }; }); })
        .then(function (res) {
          if (res && res.ok) {
            form.reset();
            say(form.dataset.msgOk, 'ok');
          } else {
            say((res && res.message) || form.dataset.msgErr, 'err');
          }
        })
        .catch(function () { say(form.dataset.msgErr, 'err'); })
        .then(function () {
          btn.disabled = false;
          if (label) label.textContent = labelText;
          if (window.turnstile && widget !== null) { try { window.turnstile.reset(widget); } catch (err) {} }
        });
    });

    $$('input, textarea', form).forEach(function (f) {
      f.addEventListener('input', function () { if (f.getAttribute('aria-invalid') === 'true' && f.checkValidity()) f.setAttribute('aria-invalid', 'false'); });
    });
  }

  /* ------------------------------ demarrage ------------------------------ */
  setupNet();
  setupLang();
  setupMotion();
  setupTopo();
  setupForm();
  setupBoot();

  /* arrivee depuis une autre page avec une ancre (projet.php -> index.php#perso) */
  if (location.hash && location.hash.length > 1) {
    var target = doc.getElementById(location.hash.slice(1));
    if (target && lenis) {
      window.addEventListener('load', function () { lenis.scrollTo(target, { immediate: true }); });
    }
  }
})();

/* Symbole anime : chaque [data-morph] passe terminal -> bonhomme -> switch
   toutes les ~4,5 s, avec un glitch de 420 ms. Fixe sur le terminal si
   l'utilisateur demande moins d'animations ; en pause quand l'onglet est cache. */
(function () {
  var marks = document.querySelectorAll('[data-morph]');
  if (!marks.length || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var step = 0;
  function tick() {
    if (document.hidden) return;
    step = (step + 1) % 3;
    marks.forEach(function (m) {
      m.classList.add('is-glitch');
      setTimeout(function () {
        m.querySelectorAll('.morph__f').forEach(function (f, i) { f.classList.toggle('is-on', i === step); });
      }, 160);
      setTimeout(function () { m.classList.remove('is-glitch'); }, 420);
    });
  }
  setInterval(tick, 4500);
})();

/* =====================================================================
   v5 : grille de projets filtrable, jauge de defilement, barre mobile,
   scene three.js du hero (chargee a la demande).
   ===================================================================== */
(function () {
  var doc = document, body = doc.body;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- projets : filtre Tout / BUT / Perso, domaine, tri, « afficher plus » ---------- */
  var grid = doc.querySelector('[data-pgrid]');
  if (grid) {
    var cards = [].slice.call(grid.querySelectorAll('.pj'));
    var btns = [].slice.call(doc.querySelectorAll('[data-filter]'));
    var cats = [].slice.call(doc.querySelectorAll('[data-pq] [data-cat]'));
    var sorts = [].slice.call(doc.querySelectorAll('[data-pq] [data-sort]'));
    var echo = doc.querySelector('[data-pq-echo]'), outN = doc.querySelector('[data-pq-out]');
    var keys = [].slice.call(doc.querySelectorAll('[data-pq] .pq__key')).map(function (k) { return k.textContent.trim(); });
    var more = doc.querySelector('[data-pmore]');
    var moreLabel = more && more.querySelector('[data-pmore-label]');
    var shown = parseInt(grid.dataset.shown, 10) || 9;
    var filter = 'all', cat = '', mode = 'featured', open = false;
    function sortCards() {
      var key = function (c) {
        var o = +c.dataset.ord;
        if (mode === 'cat') return +c.dataset.cord * 1000 + o;
        if (mode === 'live') return (1 - +c.dataset.live) * 1000 + o;
        return o;
      };
      cards.slice().sort(function (a, b) { return key(a) - key(b); }).forEach(function (c) { grid.appendChild(c); });
      cards = [].slice.call(grid.querySelectorAll('.pj'));
    }
    function apply() {
      var n = 0;
      cards.forEach(function (c) {
        var match = (filter === 'all' || c.dataset.kind === filter) && (!cat || c.dataset.cat === cat);
        if (match) n++;
        c.hidden = !match || (!open && n > shown);
      });
      btns.forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.filter === filter ? 'true' : 'false'); });
      cats.forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.cat === cat ? 'true' : 'false'); });
      sorts.forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.sort === mode ? 'true' : 'false'); });
      /* la commande affichee ne garde que les options choisies */
      if (echo) echo.textContent = (filter !== 'all' ? ' ' + keys[0] + '=' + filter : '') + (cat ? ' ' + keys[1] + '=' + cat : '') + (mode !== 'featured' ? ' ' + keys[2] + '=' + mode : '');
      if (outN) outN.textContent = (n > 1 ? outN.dataset.many : outN.dataset.one).replace('%d', n);
      if (more) {
        more.parentNode.hidden = n <= shown;
        more.setAttribute('aria-expanded', open ? 'true' : 'false');
        moreLabel.textContent = open ? more.dataset.less : more.dataset.more;
      }
      if (window.ScrollTrigger) window.ScrollTrigger.refresh();
    }
    btns.forEach(function (b) { b.addEventListener('click', function () { filter = b.dataset.filter; open = false; apply(); }); });
    cats.forEach(function (b) { b.addEventListener('click', function () { cat = cat === b.dataset.cat ? '' : b.dataset.cat; open = false; apply(); }); });
    sorts.forEach(function (b) { b.addEventListener('click', function () { mode = b.dataset.sort; sortCards(); apply(); }); });
    if (more) more.addEventListener('click', function () {
      open = !open; apply();
      if (!open) grid.closest('section').scrollIntoView({ behavior: reduce ? 'auto' : 'smooth' });
    });
    /* les anciennes ancres #but et #perso (liens externes) filtrent la grille */
    function fromHash() {
      var h = location.hash.slice(1);
      if (h === 'but' || h === 'perso') { filter = h; open = false; apply(); }
    }
    window.addEventListener('hashchange', fromHash);
    doc.addEventListener('click', function (e) {
      var a = e.target.closest('a[href$="#but"],a[href$="#perso"]');
      if (a) { filter = a.getAttribute('href').split('#')[1]; open = false; apply(); }
    });
    fromHash(); apply();
  }

  /* ---------- contact : le sujet choisi change l'intitule et l'exemple du message ---------- */
  var msgLabel = doc.querySelector('[data-msg-label]');
  var msg = doc.getElementById('f-message');
  if (msgLabel && msg) {
    doc.querySelectorAll('input[name="topic"]').forEach(function (r) {
      r.addEventListener('change', function () {
        if (!r.checked) return;
        msgLabel.textContent = r.dataset.helpLabel;
        msg.placeholder = r.dataset.helpPh;
      });
    });
  }

  /* ---------- jauge de defilement : regle ASCII qui defile sous un repere fixe ---------- */
  var gauge = doc.querySelector('[data-gauge]');
  if (gauge && window.matchMedia('(min-width: 1101px)').matches) {
    var raf = 0, last = -1;
    function pad(v) { v = String(Math.round(v)); return ('000' + v).slice(-3); }
    function render() {
      raf = 0;
      var max = doc.documentElement.scrollHeight - window.innerHeight;
      var pct = max > 0 ? Math.min(100, Math.max(0, (window.scrollY / max) * 100)) : 0;
      var step = Math.round(pct * 2) / 2;
      if (step === last) return;
      last = step;
      var rows = Math.ceil(window.innerHeight / 14), mid = Math.floor(rows * .46), out = [];
      for (var r = 0; r < rows; r++) {
        var v = step + (r - mid) * .5;
        if (r === mid) { out.push('<b>' + pad(step) + '% \u25C0\u2502</b>'); continue; }
        if (v < 0 || v > 100) { out.push(''); continue; }
        if (v % 10 === 0) out.push('  ' + pad(v) + ' \u2500\u2502');
        else if (v % 2 === 0) out.push('       \u00B7\u2502');
        else out.push('        \u2502');
      }
      gauge.innerHTML = out.join('\n');
    }
    function ask() { if (!raf) raf = requestAnimationFrame(render); }
    window.addEventListener('scroll', ask, { passive: true });
    window.addEventListener('resize', function () { last = -1; ask(); });
    render();
  }

  /* ---------- barre mobile : « Plus » deplie les tuiles, voile gris et flou ---------- */
  var plus = doc.querySelector('[data-mbar-plus]');
  var veil = doc.querySelector('[data-mveil]');
  if (plus && veil) {
    var behind = [doc.querySelector('header.nav'), doc.getElementById('main'), doc.querySelector('.foot')].filter(Boolean);
    function setOpen(o) {
      body.classList.toggle('mbar-open', o);
      plus.setAttribute('aria-expanded', o ? 'true' : 'false');
      plus.setAttribute('aria-label', o ? plus.dataset.labelClose : plus.dataset.labelOpen);
      if (o) veil.hidden = false; else setTimeout(function () { if (!body.classList.contains('mbar-open')) veil.hidden = true; }, 300);
      behind.forEach(function (el) { if (o) el.setAttribute('inert', ''); else el.removeAttribute('inert'); });
    }
    plus.addEventListener('click', function () { setOpen(!body.classList.contains('mbar-open')); });
    veil.addEventListener('click', function () { setOpen(false); });
    doc.querySelectorAll('[data-mbar-link]').forEach(function (a) { a.addEventListener('click', function () { setOpen(false); }); });
    doc.addEventListener('keydown', function (e) { if (e.key === 'Escape' && body.classList.contains('mbar-open')) { setOpen(false); plus.focus(); } });
    window.addEventListener('pageshow', function () { setOpen(false); });
    window.matchMedia('(min-width: 881px)').addEventListener('change', function (m) { if (m.matches) setOpen(false); });
  }

  /* ---------- scenes 3D : globe du hero et vitrine des projets ----------
     Chargees a la demande (three.js ~ 700 Ko), sauf en mode economie de
     donnees. Le globe tourne aussi si l'utilisateur a demande moins
     d'animations, mais plus lentement. */
  var saveData = navigator.connection && navigator.connection.saveData;
  var globeCv = doc.querySelector('[data-hero3d]');
  var mod = null;
  function load() { return mod || (mod = import('./hero3d.js')); }
  if (globeCv && !saveData) {
    var goGlobe = function () {
      load().then(function (m) { if (!m.start(globeCv)) globeCv.closest('[data-globe]').classList.add('globe--off'); })
        .catch(function () { globeCv.closest('[data-globe]').classList.add('globe--off'); });
    };
    if ('requestIdleCallback' in window) requestIdleCallback(goGlobe, { timeout: 1500 }); else setTimeout(goGlobe, 600);
  } else if (globeCv) globeCv.closest('[data-globe]').classList.add('globe--off');

  /* ---------- menu des projets facon console : survol, fleches, clavier ---------- */
  var ps = doc.querySelector('[data-ps]');
  if (ps) {
    var tiles = [].slice.call(ps.querySelectorAll('[data-ps-tile]'));
    var bgs = [].slice.call(ps.querySelectorAll('[data-ps-bg]'));
    var row = ps.querySelector('[data-ps-row]');
    var stage = ps.querySelector('.ps__stage');
    var out = { cat: ps.querySelector('[data-ps-cat]'), name: ps.querySelector('[data-ps-name]'), meta: ps.querySelector('[data-ps-meta]'), sum: ps.querySelector('[data-ps-sum]'), open: ps.querySelector('[data-ps-open]') };
    var cur = 0, downCur = -1;
    var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    function show(i, scroll) {
      i = (i + tiles.length) % tiles.length;
      if (i === cur && !scroll) return;
      var tl = tiles[i];
      tiles[cur].classList.remove('is-on'); tiles[cur].removeAttribute('aria-current');
      cur = i;
      tl.classList.add('is-on'); tl.setAttribute('aria-current', 'true');
      /* le calque cache recoit la nouvelle image, puis passe devant quand elle est prete */
      var next = bgs[0].classList.contains('is-on') ? bgs[1] : bgs[0], prev = next === bgs[0] ? bgs[1] : bgs[0];
      var want = tl.dataset.img;
      next.onload = function () { if (tiles[cur].dataset.img !== want) return; next.classList.add('is-on'); prev.classList.remove('is-on'); };
      next.style.objectPosition = tl.dataset.pos || '';
      next.loading = 'eager'; next.src = want;
      if (next.complete && next.naturalWidth) next.onload();
      out.cat.textContent = tl.dataset.k; out.name.textContent = tl.dataset.t;
      out.meta.textContent = tl.dataset.m; out.sum.textContent = tl.dataset.s;
      out.open.href = tl.href;
      stage.style.setProperty('--cc', tl.dataset.c);
      if (scroll) {
        var li = tl.parentNode;
        row.scrollTo({ left: li.offsetLeft - row.clientWidth / 2 + li.clientWidth / 2, behavior: reduce ? 'auto' : 'smooth' });
      }
    }
    tiles.forEach(function (tl, i) {
      if (finePointer) tl.addEventListener('mouseenter', function () { show(i, false); });
      tl.addEventListener('focus', function () { show(i, true); });
      /* au doigt, le premier appui choisit la vignette, le second ouvre la fiche.
         La vignette active est lue au contact : le focus, qui arrive avant le clic, l'a deja changee. */
      tl.addEventListener('pointerdown', function () { downCur = cur; });
      tl.addEventListener('click', function (e) {
        var was = downCur >= 0 ? downCur : cur;
        downCur = -1;
        if (i !== was) { e.preventDefault(); show(i, true); }
      });
    });
    ps.querySelector('[data-ps-prev]').addEventListener('click', function () { show(cur - 1, true); });
    ps.querySelector('[data-ps-next]').addEventListener('click', function () { show(cur + 1, true); });
    row.addEventListener('keydown', function (e) {
      var d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
      if (!d) return;
      e.preventDefault();
      tiles[(cur + d + tiles.length) % tiles.length].focus();
    });
  }

  /* ---------- AURA : vue eclatee du materiel ----------
     Grand ecran : la carte est epinglee (CSS sticky) et le defilement dans .aurapin demonte la sonde.
     Ailleurs : l'image suit la position de la figure dans la fenetre. Partout : glisser, fleches,
     et les etapes qui menent a une image precise. L'image affichee rattrape la cible en douceur. */
  var dm = doc.querySelector('[data-demont]');
  if (dm) {
    var pin = dm.closest('[data-aurapin]'), card = pin && pin.firstElementChild;
    var dImg = dm.querySelector('[data-demont-img]'), dBar = dm.querySelector('[data-demont-bar]');
    var dCap = dm.querySelector('[data-demont-cap]'), dT = dm.querySelector('[data-demont-t]'), dD = dm.querySelector('[data-demont-d]');
    var steps = [].slice.call(doc.querySelectorAll('[data-step]'));
    var N = parseInt(dm.dataset.n, 10) || 101;
    var size = window.matchMedia('(max-width: 700px)').matches ? 'petit/' : 'grand/';
    var pinMq = window.matchMedia('(min-width: 901px) and (min-height: 680px)');
    var url = function (i) { return dm.dataset.base + size + ('00' + i).slice(-3) + '.webp'; };
    var cache = [], loaded = [], frame = -1, drag = 0, cur = null, dRaf = 0, step = 0;
    var clamp = function (v, lo, hi) { return Math.max(lo, Math.min(hi, v)); };
    /* une image sur dix d'abord, puis une sur cinq, puis le reste : un defilement
       rapide trouve toujours une etape proche. Chaque image arrivee recale la vue. */
    function preload() {
      [10, 5, 1].forEach(function (st) {
        for (var i = 0; i < N; i += st) if (!cache[i]) (function (k) {
          var im = new Image(); im.decoding = 'async';
          im.onload = function () { loaded[k] = true; frame = -1; kick(); };
          im.src = url(k); cache[k] = im;
        })(i);
      });
    }
    function pinned() { return !!(pin && pinMq.matches); }
    /* avancement de 0 a 1 */
    function progress() {
      if (pinned()) {
        var r = pin.getBoundingClientRect(), top = parseFloat(getComputedStyle(card).top) || 0;
        var run = r.height - card.offsetHeight;
        return run > 0 ? (top - r.top) / run : 0;
      }
      var b = dm.getBoundingClientRect(), vh = window.innerHeight;
      return (vh * .85 - b.top) / (vh * .85 + b.height * .1);
    }
    function showStep(i) {
      if (i === step) return;
      step = i;
      steps.forEach(function (b, k) {
        b.setAttribute('aria-pressed', k === i ? 'true' : 'false');
        b.classList.toggle('is-past', k < i);
      });
      dT.textContent = steps[i].textContent.trim(); dD.textContent = steps[i].dataset.desc;
      dCap.classList.remove('is-in'); void dCap.offsetWidth; dCap.classList.add('is-in');
    }
    function draw(f) {
      f = clamp(Math.round(f), 0, N - 1);
      /* image pas encore chargee : on garde la plus proche deja la */
      var k = f, up = f;
      while (k > 0 && !loaded[k]) k--;
      while (up < N - 1 && !loaded[up]) up++;
      if (loaded[up] && up - f < f - k) k = up;
      if (k !== frame) { frame = k; dImg.src = url(k); }
      dBar.style.transform = 'scaleX(' + (f / (N - 1)).toFixed(3) + ')';
      var si = 0;
      steps.forEach(function (b, i) { if (f >= +b.dataset.step - 2) si = i; });
      if (steps.length) showStep(si);
    }
    function tick() {
      dRaf = 0;
      var target = clamp(clamp(progress(), 0, 1) * (N - 1) + drag, 0, N - 1);
      if (cur === null) cur = target;
      cur += (target - cur) * .18;
      if (Math.abs(target - cur) < .3) cur = target;
      draw(cur);
      if (cur !== target) kick();
    }
    function kick() { if (!dRaf) dRaf = requestAnimationFrame(tick); }
    var dio = new IntersectionObserver(function (es) {
      if (!es[0].isIntersecting) return;
      dio.disconnect(); loaded[0] = true; preload(); kick();
      window.addEventListener('scroll', kick, { passive: true });
      window.addEventListener('resize', kick);
    }, { rootMargin: '600px 0px' });
    dio.observe(pin || dm);
    /* etapes : epinglee, on defile jusqu'a l'image ; sinon, on decale l'image */
    steps.forEach(function (b) {
      b.addEventListener('click', function () {
        var f = +b.dataset.step;
        if (pinned()) {
          drag = 0;
          var r = pin.getBoundingClientRect(), top = parseFloat(getComputedStyle(card).top) || 0;
          var y = window.scrollY + r.top - top + f / (N - 1) * (r.height - card.offsetHeight) + 2;
          if (window.__lenis) window.__lenis.scrollTo(y, { duration: 1 });
          else window.scrollTo({ top: y, behavior: reduce ? 'auto' : 'smooth' });
        } else {
          drag = f - clamp(progress(), 0, 1) * (N - 1);
          kick();
        }
      });
    });
    var dx0 = null, drag0 = 0;
    dm.style.touchAction = 'pan-y';
    dm.addEventListener('pointerdown', function (e) { dx0 = e.clientX; drag0 = drag; dm.setPointerCapture(e.pointerId); dm.classList.add('is-drag'); });
    dm.addEventListener('pointermove', function (e) {
      if (dx0 === null) return;
      drag = clamp(drag0 + (e.clientX - dx0) / dm.clientWidth * N, -N, N);
      kick();
    });
    var dEnd = function () { dx0 = null; dm.classList.remove('is-drag'); };
    dm.addEventListener('pointerup', dEnd); dm.addEventListener('pointercancel', dEnd);
    /* clavier : fleches pour avancer de quelques images */
    dm.tabIndex = 0;
    dm.addEventListener('keydown', function (e) {
      var d = e.key === 'ArrowRight' ? 4 : e.key === 'ArrowLeft' ? -4 : 0;
      if (d) { e.preventDefault(); drag = clamp(drag + d, -N, N); kick(); }
    });
  }

  /* ---------- fond : un degrade qui prend la couleur de la rubrique et s'eclaircit en descendant ---------- */
  var secs = [].slice.call(doc.querySelectorAll('main > section'));
  if (secs.length && 'IntersectionObserver' in window) {
    var palette = function (s) { return getComputedStyle(s).getPropertyValue('--brand').trim(); };
    var sio = new IntersectionObserver(function (es) {
      es.forEach(function (en) {
        if (!en.isIntersecting) return;
        var i = secs.indexOf(en.target);
        body.style.setProperty('--g1', palette(en.target) || '#22D3EE');
        body.style.setProperty('--g2', palette(secs[Math.min(secs.length - 1, i + 1)]) || '#A78BFA');
      });
    }, { rootMargin: '-45% 0px -45% 0px' });
    secs.forEach(function (s) { sio.observe(s); });
    var lRaf = 0;
    var lift = function () {
      lRaf = 0;
      var max = doc.documentElement.scrollHeight - window.innerHeight;
      body.style.setProperty('--lift', max > 0 ? (window.scrollY / max).toFixed(3) : '0');
    };
    window.addEventListener('scroll', function () { if (!lRaf) lRaf = requestAnimationFrame(lift); }, { passive: true });
    lift();
  }

  /* ---------- apparitions au defilement : cartes, etapes, logiciels ----------
     Glissement si les animations sont permises, simple fondu sinon. */
  var pop = [].slice.call(doc.querySelectorAll('.pj, .wk, .cert, .hobby, .oss__item, .srow, .now__item')).filter(function (el) { return !el.hasAttribute('data-reveal'); });
  if (pop.length && 'IntersectionObserver' in window) {
    body.classList.add(reduce ? 'pop-fade' : 'pop-rise');
    var pio = new IntersectionObserver(function (es) {
      var k = 0;
      es.forEach(function (en) {
        if (!en.isIntersecting) return;
        var el = en.target;
        el.style.transitionDelay = (Math.min(k++, 5) * 60) + 'ms';
        el.classList.add('is-in');
        pio.unobserve(el);
        // une fois apparu, on rend a l'element ses propres transitions :
        // sinon le delai et la duree de l'apparition retardent ses survols
        el.addEventListener('transitionend', function done(ev) {
          if (ev.target !== el || ev.propertyName !== 'opacity') return;
          el.removeEventListener('transitionend', done);
          el.style.transitionDelay = '';
          el.classList.remove('pop', 'is-in');
        });
      });
    }, { rootMargin: '0px 0px -8% 0px' });
    pop.forEach(function (el) { el.classList.add('pop'); pio.observe(el); });
  }
})();

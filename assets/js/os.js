/* =====================================================================
   Version bureau (accueil /, partials/os.php) : demarrage, barre des menus, Dock, fenetres
   (effet genie a la reduction), apps et ecran d'accueil du telephone (deux pages, recherche,
   selecteur d'apps). JS natif, aucune dependance.
   Donnees : bloc JSON #os-data ecrit par partials/os.php.
   Les animations partent toujours de l'etat affiche (Web Animations) et
   se reduisent a un fondu quand le systeme demande moins de mouvement.
   ===================================================================== */
(() => {
  'use strict';
  const doc = document, body = doc.body;
  const SRC = doc.currentScript ? doc.currentScript.src : location.href;
  /* meme ?v= que os.js : sans lui, le navigateur garde l'ancien globe apres une mise en ligne */
  const GLOBE_SRC = new URL('hero3d.js' + new URL(SRC).search, SRC).href;
  const dataEl = doc.getElementById('os-data');
  if (!dataEl) return;
  const D = JSON.parse(dataEl.textContent);
  const O = D.os;
  const $ = (s, r = doc) => r.querySelector(s);
  const $$ = (s, r = doc) => Array.from(r.querySelectorAll(s));
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  /* meme requete que le bloc telephone de os.css */
  const mobileMq = matchMedia('(max-width: 760px), (pointer: coarse) and (max-width: 1024px) and (orientation: portrait), (pointer: coarse) and (max-height: 520px)');
  const isMobile = () => mobileMq.matches;
  const fmt = (s, v) => String(s).replace(/%[ds]/, v);
  const plural = (pair, n) => fmt(pair[n === 1 ? 0 : 1], n);
  const norm = s => String(s).normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
  const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
  const cap = s => s.charAt(0).toUpperCase() + s.slice(1);
  const SPRING = 'cubic-bezier(.32,.72,0,1)';
  let LOCALE = D.locale;
  try { new Intl.DateTimeFormat(LOCALE); } catch (e) { LOCALE = undefined; }

  /* icones Lucide utilisees par le script (meme trace que partials/icons.php) */
  const P = {
    x: '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
    minus: '<path d="M5 12h14"/>',
    zoom: '<path d="M15 3h6v6"/><path d="M9 21H3v-6"/>',
    chev: '<path d="m6 9 6 6 6-6"/>',
    arrow: '<path d="M7 7h10v10"/><path d="M7 17 17 7"/>',
    check: '<path d="M20 6 9 17l-5-5"/>',
    folder: '<path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"/>'
  };
  const svg = k => '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' + P[k] + '</svg>';

  /* ------------------------------------------------------------------
     Demarrage : l'ecran noir charge pour de vrai ce dont les apps ont
     besoin (fond d'ecran, images des apps, une vue d'AURA sur dix, module
     du globe). La barre suit ce chargement. Une fois par session ; aux
     visites suivantes, le meme chargement se fait en tache de fond.
     ------------------------------------------------------------------ */
  const upQueue = [];
  const whenUp = fn => { if (body.classList.contains('is-up')) fn(); else upQueue.push(fn); };
  function markUp() { body.classList.add('is-up'); while (upQueue.length) upQueue.shift()(); }

  const warm = new Map();
  /* image chargee puis decodee : elle s'affiche sans saccade quand l'app s'ouvre */
  function loadImg(src) {
    if (!src) return Promise.resolve();
    if (!warm.has(src)) {
      warm.set(src, new Promise(res => {
        const i = new Image();
        i.decoding = 'async';
        i.onload = () => { (i.decode ? i.decode() : Promise.resolve()).catch(() => {}).then(res); };
        i.onerror = () => res();
        i.src = src;
      }));
    }
    return warm.get(src);
  }
  function runQueue(list, n, each) {
    let i = 0;
    const next = () => { if (i >= list.length) return; loadImg(list[i++]).then(() => { if (each) each(); next(); }); };
    for (let k = 0; k < n; k++) next();
  }
  function preloadList() {
    const P = D.preload || {}, m = isMobile(), list = new Set([].concat(P.common || [], (m ? P.mobile : P.desktop) || []));
    $$('template').forEach(t => $$('img[src]', t.content).forEach(i => list.add(i.getAttribute('src'))));
    const base = 'assets/img/projets/aura/demontage/' + (m ? 'petit/' : 'grand/');
    for (let i = 0; i <= 100; i += 10) list.add(base + String(i).padStart(3, '0') + '.webp');
    return Array.from(list);
  }
  /* le module du globe et three.js passent dans le cache HTTP : l'app Globe s'ouvre sans attendre */
  function prefetchGlobe() {
    if (!window.fetch) return Promise.resolve();
    return Promise.all([GLOBE_SRC, 'vendor/three/three.module.js', 'vendor/three/three.core.js']
      .map(u => fetch(new URL(u, SRC).href, { credentials: 'same-origin' }).then(r => r.blob()).catch(() => null)));
  }
  const wait = ms => new Promise(r => setTimeout(r, ms));

  function boot() {
    const el = $('[data-boot]'), list = preloadList();
    if (!el || body.classList.contains('is-booted')) {
      if (el) el.remove();
      markUp();
      (window.requestIdleCallback || (f => setTimeout(f, 500)))(() => { runQueue(list, 3); prefetchGlobe(); });
      return;
    }
    let finished = false, done = 0, shown = 0;
    const total = list.length + 2, t0 = performance.now(), MIN = reduce ? 300 : 1300, MAX = 7000;
    const tick = () => { done++; };
    const onKey = e => { if (e.key === 'Escape' || e.key === 'Enter' || e.key === ' ') { e.preventDefault(); finish(); } };
    function finish() {
      if (finished) return;
      finished = true;
      try { sessionStorage.setItem('os-booted', '1'); } catch (e) {}
      doc.removeEventListener('keydown', onKey);
      fill.style.transform = 'scaleX(1)';
      setTimeout(() => { el.classList.add('is-done'); markUp(); setTimeout(() => el.remove(), 800); }, reduce ? 0 : 160);
    }
    doc.addEventListener('keydown', onKey);
    const bar = $('[data-boot-bar]', el), fill = bar.firstElementChild;
    (doc.fonts ? doc.fonts.ready : Promise.resolve()).then(tick, tick);
    runQueue(list, 6, tick);
    Promise.race([prefetchGlobe(), wait(3500)]).then(tick);
    (function step(now) {
      if (finished) return;
      const t = now - t0;
      /* la barre suit le chargement reel, sans aller plus vite que la duree minimale */
      const target = Math.min(done / total, t / MIN);
      shown += (target - shown) * (reduce ? 1 : .14);
      fill.style.transform = 'scaleX(' + shown.toFixed(3) + ')';
      bar.setAttribute('aria-valuenow', String(Math.round(shown * 100)));
      if ((done >= total && t >= MIN && shown > .985) || t > MAX) finish();
      else requestAnimationFrame(step);
    })(t0);
  }

  /* ------------------------------------------------------------------
     Horloges (barre des menus, widget, telephone)
     ------------------------------------------------------------------ */
  function clocks() {
    /* heure sur 24 h dans toutes les langues : l'anglais passerait sinon en AM/PM */
    const fMb = new Intl.DateTimeFormat(LOCALE, { weekday: 'short', day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' });
    const fT = new Intl.DateTimeFormat(LOCALE, { hour: '2-digit', minute: '2-digit', hourCycle: 'h23' });
    const fD = new Intl.DateTimeFormat(LOCALE, { weekday: 'long', day: 'numeric', month: 'long' });
    const fW = new Intl.DateTimeFormat(LOCALE, { weekday: 'long' });
    const set = (sel, v) => $$(sel).forEach(n => { n.textContent = v; });
    (function tick() {
      const d = new Date();
      set('[data-clock]', fMb.format(d));
      set('[data-wg-time]', fT.format(d));
      set('[data-wg-date]', cap(fD.format(d)));
      set('[data-ios-time]', fT.format(d));
      set('[data-iw-day]', cap(fW.format(d)));
      set('[data-iw-num]', String(d.getDate()));
      setTimeout(tick, 60000 - d.getSeconds() * 1000 - d.getMilliseconds() + 30);
    })();
  }

  function toggleTheme() {
    const light = body.classList.toggle('light');
    try { localStorage.setItem('theme', light ? 'light' : 'dark'); } catch (e) {}
    window.dispatchEvent(new Event('themechange'));
  }

  /* ------------------------------------------------------------------
     Barre des menus : un menu ouvert a la fois, survol pour passer au
     voisin (comme sur macOS), fleches et Echap au clavier
     ------------------------------------------------------------------ */
  let openMenu = null;
  const menuItems = pop => $$('[role="menuitem"]', pop).filter(n => n.offsetParent !== null);
  function closeMenu(focusBtn) {
    if (!openMenu) return;
    openMenu.pop.hidden = true;
    openMenu.btn.setAttribute('aria-expanded', 'false');
    if (focusBtn) openMenu.btn.focus();
    openMenu = null;
  }
  function showMenu(btn, focusFirst) {
    const pop = btn.parentElement.querySelector('.pop');
    if (!pop || (openMenu && openMenu.btn === btn)) return;
    closeMenu();
    if (btn.dataset.menu === 'window') buildWinList(pop);
    pop.hidden = false;
    btn.setAttribute('aria-expanded', 'true');
    openMenu = { btn, pop };
    if (focusFirst) { const f = menuItems(pop)[0]; if (f) f.focus(); }
  }
  $$('[data-menu]').forEach(btn => {
    btn.addEventListener('click', e => {
      e.stopPropagation();
      if (openMenu && openMenu.btn === btn) closeMenu(); else showMenu(btn, e.detail === 0);
    });
    btn.addEventListener('pointerenter', () => { if (openMenu && openMenu.btn !== btn) showMenu(btn); });
    btn.addEventListener('keydown', e => { if (e.key === 'ArrowDown') { e.preventDefault(); showMenu(btn, true); } });
  });
  doc.addEventListener('pointerdown', e => {
    if (openMenu && !openMenu.pop.contains(e.target) && !openMenu.btn.contains(e.target)) closeMenu();
  });
  doc.addEventListener('keydown', e => {
    if (!openMenu) return;
    const items = menuItems(openMenu.pop), i = items.indexOf(doc.activeElement);
    if (e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); closeMenu(true); }
    else if (e.key === 'ArrowDown') { e.preventDefault(); (items[i + 1] || items[0]).focus(); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); (items[i - 1] || items[items.length - 1]).focus(); }
    else if (e.key === 'Tab') closeMenu();
  }, true);

  /* ------------------------------------------------------------------
     Gestionnaire de fenetres
     ------------------------------------------------------------------ */
  const APPS = {
    projets: { w: 920, h: 600, init: initFinder },
    moi: { w: 640, h: 640 },
    skills: { w: 880, h: 600, init: initSkills },
    cyber: { w: 1000, h: 660, init: initObsidian },
    parcours: { w: 700, h: 660 },
    contact: { w: 640, h: 640, init: initContact },
    globe: { w: 720, h: 660, init: initGlobe },
    aura: { w: 960, h: 640, init: initAura },
    wish: { w: 760, h: 620 },
    terminal: { w: 660, h: 420, init: initTerminal },
    about: { w: 340, h: 380, fixed: true }
  };
  const wins = new Map();
  let front = null, zTop = 10, cascade = 0, dockSpace = 0;
  const winsBox = $('[data-wins]'), desk = $('[data-desk]');
  const mbApp = $('[data-mb-app]'), mbAppDefault = mbApp ? mbApp.textContent : '';
  const dockBtn = id => $('[data-dock-app="' + id + '"]');
  const deskRect = () => desk.getBoundingClientRect();
  /* hauteur reservee au Dock au repos : une fenetre ne descend jamais dessous */
  const dockH = () => {
    if (!dockSpace) { const l = $('.dock__list'); dockSpace = l && l.offsetHeight ? Math.round(innerHeight - l.getBoundingClientRect().top) + 12 : 104; }
    return dockSpace;
  };
  const clampX = (x, ww, r) => Math.min(Math.max(x, 80 - ww), r.width - 80);
  const clampY = (y, r) => Math.min(Math.max(y, 0), r.height - 44);

  function buildWinList(pop) {
    const box = $('[data-winlist]', pop);
    box.textContent = '';
    wins.forEach(w => {
      const b = doc.createElement('button');
      b.type = 'button';
      b.setAttribute('role', 'menuitem');
      b.dataset.focusWin = w.id;
      b.innerHTML = esc(w.title) + (w === front ? svg('check') : '');
      box.appendChild(b);
    });
  }

  function build(id) {
    const tpl = doc.getElementById('tpl-' + id);
    if (!tpl) return null;
    const a = APPS[id], title = O.apps[id] || id;
    const el = doc.createElement('section');
    el.className = 'win win--' + id;
    el.setAttribute('role', 'dialog');
    el.setAttribute('aria-labelledby', 'wt-' + id);
    el.tabIndex = -1;
    el.innerHTML = '<header class="win__bar"><div class="win__lights">'
      + '<button type="button" class="win__l win__l--close" data-w="close" aria-label="' + esc(O.m_close) + '">' + svg('x') + '</button>'
      + '<button type="button" class="win__l win__l--min" data-w="min" aria-label="' + esc(O.m_min) + '">' + svg('minus') + '</button>'
      + '<button type="button" class="win__l win__l--zoom" data-w="zoom" aria-label="' + esc(O.m_zoom) + '"' + (a.fixed ? ' disabled' : '') + '>' + svg('zoom') + '</button>'
      + '</div><h2 class="win__title" id="wt-' + id + '">' + esc(title) + '</h2></header><div class="win__body"></div>'
      + (a.fixed ? '' : '<span class="win__rs win__rs--e" data-rs="e"></span><span class="win__rs win__rs--s" data-rs="s"></span><span class="win__rs win__rs--se" data-rs="se"></span>');
    const bodyEl = $('.win__body', el);
    bodyEl.appendChild(tpl.content.cloneNode(true));
    return { id, el, title, body: bodyEl, min: false, zoomed: null, api: null, x: 0, y: 0, w: 0, h: 0, opener: null };
  }

  function setRect(w, x, y, ww, hh) {
    Object.assign(w, { x, y, w: ww, h: hh });
    const s = w.el.style;
    s.left = x + 'px'; s.top = y + 'px'; s.width = ww + 'px'; s.height = hh + 'px';
  }
  function setPos(w, x, y) { w.x = x; w.y = y; w.el.style.left = x + 'px'; w.el.style.top = y + 'px'; }

  function place(w) {
    const r = deskRect(), a = APPS[w.id];
    const availH = r.height - dockH();
    const ww = Math.min(a.w, r.width - 32), hh = Math.min(a.h, availH - 20);
    const side = (r.width > 1100 && !a.fixed) ? Math.min(316, r.width * .3) + 36 : 0; /* laisse les widgets visibles */
    const off = (cascade++ % 6) * 26;
    let x = Math.max(16, (r.width - side - ww) / 2) + off;
    let y = Math.max(10, (availH - hh) / 2 - 8) + off;
    if (a.fixed) { x = (r.width - ww) / 2; y = Math.max(30, availH * .16); }
    /* la cascade ne pousse jamais une fenetre sous le Dock ni hors de l'ecran */
    x = Math.max(8, Math.min(x, r.width - ww - 8));
    y = Math.max(8, Math.min(y, availH - hh));
    setRect(w, x, y, ww, hh);
  }

  function focusWin(w) {
    if (front && front !== w) front.el.classList.remove('is-front');
    front = w || null;
    if (w) {
      w.el.classList.add('is-front');
      w.el.style.zIndex = String(++zTop);
      if (mbApp) mbApp.textContent = w.title;
    } else if (mbApp) mbApp.textContent = mbAppDefault;
  }
  function nextFront() {
    let best = null;
    wins.forEach(w => { if (!w.min && (!best || +w.el.style.zIndex > +best.el.style.zIndex)) best = w; });
    if (front) front.el.classList.remove('is-front');
    front = null;
    focusWin(best);
  }

  /* ecart entre une fenetre et l'icone d'ou elle part */
  function delta(w, origin) {
    if (!origin || !origin.getBoundingClientRect) return null;
    const o = origin.getBoundingClientRect(), r = w.el.getBoundingClientRect();
    if (!o.width || !r.width) return null;
    return 'translate(' + ((o.left + o.width / 2) - (r.left + r.width / 2)) + 'px,' + ((o.top + o.height / 2) - (r.top + r.height / 2)) + 'px) scale(' + Math.max(.06, o.width / r.width).toFixed(3) + ')';
  }

  /* rebond de l'icone au lancement, comme dans le Dock de macOS : deux sauts qui s'amortissent */
  const canTranslate = window.CSS && CSS.supports && CSS.supports('translate', '0 1px');
  function bounce(btn) {
    const ic = btn && $('.dock__ic', btn);
    if (!ic || reduce || !canTranslate) return;
    const h = ic.offsetHeight, up = 'cubic-bezier(.25,.6,.35,1)', down = 'cubic-bezier(.6,0,.8,.4)';
    ic.animate([
      { translate: '0 0', easing: up },
      { translate: '0 ' + (-h * .58) + 'px', easing: down, offset: .24 },
      { translate: '0 0', easing: up, offset: .48 },
      { translate: '0 ' + (-h * .26) + 'px', easing: down, offset: .68 },
      { translate: '0 0', offset: .86 },
      { translate: '0 0' }
    ], { duration: 1000 });
  }

  function open(id, opts = {}) {
    if (!APPS[id]) return;
    if (isMobile()) { phone.open(id, opts); return; }
    let w = wins.get(id);
    if (w) {
      if (w.min) restore(w);
      focusWin(w);
      if (w.api && w.api.args) w.api.args(opts);
      return;
    }
    w = build(id);
    if (!w) return;
    wins.set(id, w);
    if (opts.rect) setRect(w, ...opts.rect); else place(w);
    winsBox.appendChild(w.el);
    wire(w);
    focusWin(w);
    body.classList.add('has-win');
    const btn = dockBtn(id);
    if (btn) { btn.classList.add('is-run'); bounce(btn); }
    w.opener = (opts.origin && opts.origin.focus) ? opts.origin : btn;
    if (reduce) w.el.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 160, easing: 'ease-out' });
    else {
      const o = opts.origin && opts.origin.closest && opts.origin.closest('.dock') ? opts.origin : btn;
      const from = delta(w, o && ($('.dock__ic', o) || o));
      w.el.animate(from ? [{ transform: from, opacity: 0 }, { opacity: 1, offset: .3 }, { transform: 'none', opacity: 1 }]
        : [{ transform: 'scale(.94)', opacity: 0 }, { transform: 'none', opacity: 1 }], { duration: from ? 460 : 240, easing: SPRING });
    }
    const init = APPS[id].init;
    w.api = init ? (init(w.body, opts, w) || null) : null;
    if (!opts.quiet) setTimeout(() => { const f = w.el.querySelector('[autofocus]') || w.el; f.focus({ preventScroll: true }); }, 0);
  }

  function close(w) {
    if (!w || !wins.has(w.id)) return;
    wins.delete(w.id);
    const btn = dockBtn(w.id);
    if (btn) btn.classList.remove('is-run');
    if (w.api && w.api.destroy) { try { w.api.destroy(); } catch (e) {} }
    const el = w.el, hadFocus = el.contains(doc.activeElement);
    el.style.pointerEvents = 'none';
    el.animate([{ opacity: 1, transform: 'none' }, { opacity: 0, transform: 'scale(.96)' }], { duration: reduce ? 120 : 170, easing: 'ease-in' }).onfinish = () => el.remove();
    if (front === w) nextFront();
    if (!wins.size) body.classList.remove('has-win');
    if (hadFocus && w.opener && doc.contains(w.opener)) w.opener.focus({ preventScroll: true });
  }

  /* effet genie : la fenetre s'etire jusqu'a son icone en se resserrant par le bas,
     puis le haut descend a son tour dans l'icone. Images cles calculees ici :
     le contour (clip-path) suit une courbe en S, la transformation etire puis ecrase. */
  const smooth = x => x <= 0 ? 0 : x >= 1 ? 1 : x * x * (3 - 2 * x);
  function genie(w, btn) {
    const ic = btn && ($('.dock__ic', btn) || btn);
    if (!ic) return null;
    const o = ic.getBoundingClientRect(), r = w.el.getBoundingClientRect();
    if (!o.width || !r.width || !r.height) return null;
    const W = r.width, H = r.height, hw = Math.min(o.width * .5, W / 2);
    const icx = o.left + o.width / 2, bottom = o.top + o.height * .55;
    const c = Math.max(hw, Math.min(W - hw, icx - r.left));   /* colonne d'aspiration, dans la fenetre */
    const dx = icx - (r.left + c), ROWS = 14, N = 18, frames = [];
    for (let k = 0; k <= N; k++) {
      const t = k / N, p1 = Math.min(1, t / .42), p2 = Math.max(0, (t - .42) / .58);
      const s1 = smooth(p1), s2 = Math.pow(p2, 1.35);
      /* haut et bas visibles de la fenetre a cet instant */
      const top = r.top + (bottom - o.height * .45 - r.top) * s2;
      const bot = r.top + H + (bottom - (r.top + H)) * s1;
      const sy = Math.max(.004, (bot - top) / H);
      const L = [], R = [];
      for (let i = 0; i <= ROWS; i++) {
        const v = i / ROWS, q = p2 > 0 ? smooth(Math.min(1, v + s2 * 1.3)) : s1 * smooth(v);
        const y = (v * H).toFixed(1) + 'px';
        L.push((q * (c - hw)).toFixed(1) + 'px ' + y);
        R.push((W - q * (W - c - hw)).toFixed(1) + 'px ' + y);
      }
      frames.push({
        offset: t, clipPath: 'polygon(' + L.concat(R.reverse()).join(',') + ')',
        transform: 'translate(' + (dx * s2).toFixed(1) + 'px,' + (top - r.top).toFixed(1) + 'px) scale(1,' + sy.toFixed(4) + ')',
        opacity: t > .9 ? (1 - t) * 10 : 1
      });
    }
    return frames;
  }
  function runGenie(w, frames, reverse, done) {
    const el = w.el;
    el.classList.add('is-genie');
    el.style.transformOrigin = '0 0';
    el.animate(frames, { duration: reverse ? 500 : 560, direction: reverse ? 'reverse' : 'normal', easing: 'linear' }).onfinish = () => {
      el.classList.remove('is-genie');
      el.style.transformOrigin = '';
      done();
    };
  }

  function minimize(w) {
    if (!w || w.min) return;
    const btn = dockBtn(w.id), el = w.el, frames = reduce ? null : genie(w, btn);
    w.min = true;
    el.style.pointerEvents = 'none';
    const done = () => { if (w.min) el.hidden = true; };
    if (frames) runGenie(w, frames, false, done);
    else el.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 150 }).onfinish = done;
    if (front === w) nextFront();
    if (el.contains(doc.activeElement) && btn) btn.focus({ preventScroll: true });
  }
  function restore(w) {
    if (!w.min) return;
    w.min = false;
    w.el.hidden = false;
    const frames = reduce ? null : genie(w, dockBtn(w.id));
    const done = () => { w.el.style.pointerEvents = ''; };
    if (frames) runGenie(w, frames, true, done);
    else w.el.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 150 }).onfinish = done;
  }

  function zoom(w) {
    if (!w || APPS[w.id].fixed) return;
    const r = deskRect(), el = w.el;
    if (!reduce) { el.classList.add('is-anim'); setTimeout(() => el.classList.remove('is-anim'), 360); }
    if (w.zoomed) { const p = w.zoomed; w.zoomed = null; el.classList.remove('is-zoom'); setRect(w, p.x, p.y, p.w, p.h); }
    else { w.zoomed = { x: w.x, y: w.y, w: w.w, h: w.h }; el.classList.add('is-zoom'); setRect(w, 8, 8, r.width - 16, r.height - dockH()); }
  }

  function wire(w) {
    const el = w.el, bar = $('.win__bar', el);
    el.addEventListener('pointerdown', () => focusWin(w), true);
    el.addEventListener('focusin', () => { if (front !== w) focusWin(w); });
    $$('[data-w]', el).forEach(b => b.addEventListener('click', e => {
      e.stopPropagation();
      const k = b.dataset.w;
      if (k === 'close') close(w); else if (k === 'min') minimize(w); else zoom(w);
    }));
    bar.addEventListener('dblclick', e => { if (!e.target.closest('.win__lights')) zoom(w); });
    /* deplacement par la barre de titre : la fenetre suit le pointeur par une transformation
       (une image par rafraichissement d'ecran), sa position n'est ecrite qu'au lacher */
    bar.addEventListener('pointerdown', e => {
      if (e.button !== 0 || e.target.closest('.win__lights')) return;
      e.preventDefault();
      if (!el.contains(doc.activeElement)) el.focus({ preventScroll: true });
      const r = deskRect();
      if (w.zoomed) { /* tirer une fenetre agrandie lui rend sa taille, sous le pointeur */
        const ratio = (e.clientX - r.left - w.x) / w.w, p = w.zoomed;
        w.zoomed = null;
        el.classList.remove('is-zoom');
        setRect(w, e.clientX - r.left - p.w * ratio, w.y, p.w, p.h);
      }
      const ox = e.clientX - w.x, oy = e.clientY - r.top - w.y;
      let nx = w.x, ny = w.y, raf = 0;
      bar.setPointerCapture(e.pointerId);
      el.classList.add('is-drag');
      const paint = () => { raf = 0; el.style.transform = 'translate3d(' + (nx - w.x) + 'px,' + (ny - w.y) + 'px,0)'; };
      const move = ev => {
        nx = clampX(ev.clientX - ox, w.w, r);
        ny = clampY(ev.clientY - r.top - oy, r);
        if (!raf) raf = requestAnimationFrame(paint);
      };
      const up = () => {
        cancelAnimationFrame(raf);
        el.style.transform = '';
        setPos(w, nx, ny);
        el.classList.remove('is-drag');
        bar.removeEventListener('pointermove', move);
        bar.removeEventListener('pointerup', up);
        bar.removeEventListener('pointercancel', up);
      };
      bar.addEventListener('pointermove', move);
      bar.addEventListener('pointerup', up);
      bar.addEventListener('pointercancel', up);
    });
    /* redimensionnement : bord droit, bord bas, coin */
    $$('[data-rs]', el).forEach(h => h.addEventListener('pointerdown', e => {
      if (e.button !== 0) return;
      e.preventDefault();
      e.stopPropagation();
      const dir = h.dataset.rs, sx = e.clientX, sy = e.clientY, sw = w.w, sh = w.h, r = deskRect();
      let raf = 0, nw = sw, nh = sh;
      h.setPointerCapture(e.pointerId);
      body.classList.add('is-resizing');
      const move = ev => {
        nw = dir.includes('e') ? Math.max(340, Math.min(sw + ev.clientX - sx, r.width - w.x)) : w.w;
        nh = dir.includes('s') ? Math.max(240, Math.min(sh + ev.clientY - sy, r.height - w.y)) : w.h;
        if (!raf) raf = requestAnimationFrame(() => { raf = 0; setRect(w, w.x, w.y, nw, nh); });
      };
      const up = () => {
        cancelAnimationFrame(raf);
        setRect(w, w.x, w.y, nw, nh);
        body.classList.remove('is-resizing');
        h.removeEventListener('pointermove', move);
        h.removeEventListener('pointerup', up);
        h.removeEventListener('pointercancel', up);
      };
      h.addEventListener('pointermove', move);
      h.addEventListener('pointerup', up);
      h.addEventListener('pointercancel', up);
    }));
  }

  addEventListener('resize', () => {
    dockSpace = 0;
    if (isMobile()) return;
    const r = deskRect();
    wins.forEach(w => {
      if (w.zoomed) setRect(w, 8, 8, r.width - 16, r.height - dockH());
      else setRect(w, clampX(w.x, Math.min(w.w, r.width), r), clampY(w.y, r), Math.min(w.w, r.width), Math.min(w.h, r.height));
    });
  });

  /* au demarrage sur ordinateur : Moi et Parcours en haut a gauche, a la hauteur des widgets,
     et assez bas de plafond pour laisser voir le fond d'ecran en dessous : le visiteur
     comprend qu'il est sur un bureau, avec d'autres apps dans le Dock */
  function openDefaults() {
    if (isMobile() || wins.size) return;
    const r = deskRect(), availH = r.height - dockH();
    const side = r.width > 1100 ? Math.min(316, r.width * .3) + 36 : 12;
    const M = 18, GAP = 22, A = r.width - side - M, each = (A - GAP) / 2;
    if (each < 420) { open('moi', { quiet: true }); return; }
    const mw = Math.min(680, each), pw = Math.min(680, each);
    const mh = Math.round(Math.max(300, Math.min(440, availH * .46)));
    const ph = Math.round(Math.max(320, Math.min(500, availH * .52)));
    open('parcours', { rect: [M + mw + GAP, M, pw, ph], quiet: true });
    setTimeout(() => { open('moi', { rect: [M, M, mw, mh], quiet: true }); }, reduce ? 0 : 110);
  }

  /* ------------------------------------------------------------------
     Dock : agrandissement sous la souris. Les positions de repos sont
     mesurees une fois ; une seule ecriture de style par image.
     ------------------------------------------------------------------ */
  function setupDock() {
    const dock = $('[data-dock]');
    /* comme sur macOS, la loupe ne depend pas de la reduction des animations : elle suit
       la souris. Avec la reduction, os.css retire seulement les transitions. */
    if (!dock || matchMedia('(pointer: coarse)').matches) return;
    const list = $('.dock__list', dock), items = $$('.dock__item', dock);
    /* base : centre de chaque case au repos ; w : largeur d'une case ; s : taille d'une icone ;
       la loupe touche environ trois icones de chaque cote, comme sur macOS */
    let base = [], w = 0, s = 0, K = 1, range = 170, raf = 0, px = 0, on = false, settle = 0;
    const measure = () => {
      base = items.map(li => { const r = li.getBoundingClientRect(); return r.left + r.width / 2; });
      w = items[0].getBoundingClientRect().width;
      s = $('.dock__ic', items[0]).offsetWidth;
      K = parseFloat(getComputedStyle(items[0]).getPropertyValue('--k')) || 1;
      range = w * 3.2;
    };
    const apply = () => {
      raf = 0;
      let grow = 0, before = 0;
      items.forEach((li, i) => {
        const d = Math.abs(px - base[i]);
        const m = on && d < range ? Math.cos(d / range * Math.PI / 2) : 0;
        li.style.setProperty('--m', m.toFixed(3));
        /* largeur gagnee par la case, et part de ce gain situee a gauche du pointeur */
        const e = s * K * m;
        grow += e;
        before += e * Math.max(0, Math.min(1, (px - (base[i] - w / 2)) / w));
      });
      /* le Dock est centre : sans correction, il s'elargirait des deux cotes et l'icone
         s'eloignerait du pointeur. On le decale pour qu'il grandisse autour de la souris. */
      list.style.transform = on ? 'translateX(' + (grow / 2 - before).toFixed(1) + 'px)' : '';
    };
    list.addEventListener('pointerenter', e => {
      if (e.pointerType !== 'mouse') return;
      if (!base.length) measure();
      on = true; px = e.clientX;
      /* l'entree s'anime, ensuite l'agrandissement suit la souris sans retard */
      clearTimeout(settle);
      settle = setTimeout(() => dock.classList.add('is-tracking'), 160);
      apply();
    });
    list.addEventListener('pointermove', e => { if (e.pointerType !== 'mouse' || !on) return; px = e.clientX; if (!raf) raf = requestAnimationFrame(apply); });
    list.addEventListener('pointerleave', () => {
      on = false;
      clearTimeout(settle);
      dock.classList.remove('is-tracking');
      cancelAnimationFrame(raf); raf = 0;
      items.forEach(li => li.style.setProperty('--m', '0'));
      list.style.transform = '';
    });
    addEventListener('resize', () => { if (!on) base = []; });
  }

  /* ------------------------------------------------------------------
     Menu contextuel des icones (clic droit, ou appui long sur telephone) :
     ouvrir ou afficher l'app, et la quitter quand elle tourne.
     ------------------------------------------------------------------ */
  function setupCtx() {
    let menu = null, back = null;
    const cl = (v, a, b) => Math.max(a, Math.min(b, v));
    const hide = refocus => {
      if (!menu) return;
      menu.remove(); menu = null;
      removeEventListener('pointerdown', outside, true);
      removeEventListener('blur', hideNow);
      if (refocus && back) back.focus({ preventScroll: true });
      back = null;
    };
    const hideNow = () => hide(false);
    const outside = e => { if (menu && !menu.contains(e.target)) hide(false); };
    const item = (label, act) => '<button type="button" role="menuitem" data-ctx="' + act + '">' + esc(label) + '</button>';
    function show(btn, x, y) {
      hide(false);
      const id = btn.dataset.dockApp || btn.dataset.open, href = btn.getAttribute('href');
      if (!id && !href) return;
      const mob = isMobile(), w = mob ? null : wins.get(id), on = mob ? phone.running(id) : !!w;
      const name = (O.apps && O.apps[id]) || btn.getAttribute('aria-label') || '';
      let html;
      if (href) html = item(O.ctx_open, 'go');
      else if (on && !mob) html = item(O.ctx_show, 'show') + '<hr>' + item(O.ctx_quit, 'quit');
      else if (on) html = item(O.ctx_open, 'open') + '<hr>' + item(O.ctx_close_app, 'quit');
      else html = item(O.ctx_open, 'open');
      back = btn;
      menu = doc.createElement('div');
      menu.className = 'pop pop--ctx';
      menu.setAttribute('role', 'menu');
      menu.setAttribute('aria-label', O.ctx_label.replace('%s', name));
      menu.innerHTML = html;
      body.appendChild(menu);
      /* au-dessus de l'icone (ou du pointeur), sans sortir de l'ecran */
      const r = btn.getBoundingClientRect(), mw = menu.offsetWidth, mh = menu.offsetHeight;
      const px = x != null ? x : r.left + r.width / 2, py = y != null ? Math.min(y, r.top) : r.top;
      const left = cl(px - mw / 2, 8, innerWidth - mw - 8);
      const above = py - mh - 10 >= 8;
      const top = above ? py - mh - 10 : Math.min(r.bottom + 10, innerHeight - mh - 8);
      menu.style.left = left + 'px'; menu.style.top = top + 'px';
      menu.style.transformOrigin = (px - left) + 'px ' + (above ? '100%' : '0');
      menu.addEventListener('click', e => {
        const b = e.target.closest('[data-ctx]');
        if (!b) return;
        const act = b.dataset.ctx;
        hide(act !== 'go' && act !== 'open');
        if (act === 'go') location.href = href;
        else if (act === 'open') open(id);
        else if (act === 'show') { if (w.min) restore(w); focusWin(w); }
        else if (act === 'quit') { if (mob) phone.quit(id); else close(w); }
      });
      menu.addEventListener('keydown', e => {
        const f = $$('[data-ctx]', menu), i = f.indexOf(doc.activeElement);
        if (e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); hide(true); }
        else if (e.key === 'ArrowDown' || e.key === 'ArrowUp') { e.preventDefault(); f[(i + (e.key === 'ArrowDown' ? 1 : f.length - 1)) % f.length].focus(); }
        else if (e.key === 'Tab') hide(false);
      });
      setTimeout(() => {
        addEventListener('pointerdown', outside, true);
        addEventListener('blur', hideNow);
      });
      $('[data-ctx]', menu).focus({ preventScroll: true });
    }
    doc.addEventListener('contextmenu', e => {
      const btn = e.target.closest('.dock__app, .ios__app[data-open]');
      if (!btn) return;
      e.preventDefault();
      const mouse = e.button === 2 && !matchMedia('(pointer: coarse)').matches;
      show(btn, mouse ? e.clientX : null, mouse ? e.clientY : null);
    });
    /* clavier : touche Menu ou Maj+F10 sur une icone */
    doc.addEventListener('keydown', e => {
      if (!(e.key === 'ContextMenu' || (e.shiftKey && e.key === 'F10'))) return;
      const a = doc.activeElement, btn = a && a.closest ? a.closest('.dock__app, .ios__app[data-open]') : null;
      if (!btn) return;
      e.preventDefault();
      show(btn, null, null);
    });
    addEventListener('resize', hideNow);
    addEventListener('scroll', hideNow, true);
  }

  /* ------------------------------------------------------------------
     Image d'un projet en grand. <dialog> fournit le calque, le focus et
     Echap. Sur telephone, un schema garde une taille lisible et defile.
     ------------------------------------------------------------------ */
  let zoomBox;
  function zoomImg([src, w, h, cap]) {
    if (!zoomBox) {
      zoomBox = document.createElement('dialog');
      zoomBox.className = 'zoom';
      zoomBox.addEventListener('click', e => { if (!e.target.closest('img')) zoomBox.close(); });
      zoomBox.addEventListener('keydown', e => e.stopPropagation()); /* Echap ferme l'image, pas la fenetre dessous */
      addEventListener('popstate', () => { if (zoomBox.open) zoomBox.close(); });
      body.appendChild(zoomBox);
    }
    zoomBox.setAttribute('aria-label', cap || D.pj.gallery);
    zoomBox.innerHTML = '<div class="zoom__v' + (w > h * 1.25 ? ' is-pan' : '') + '" tabindex="0"><img src="' + esc(src) + '" alt="" width="' + w + '" height="' + h + '" style="--w:' + w + 'px"></div>'
      + (cap ? '<p>' + esc(cap) + '</p>' : '') + '<button type="button" class="zoom__x" aria-label="' + esc(D.pj.close) + '" autofocus>' + svg('x') + '</button>';
    zoomBox.showModal();
  }

  /* ------------------------------------------------------------------
     App Projets (Finder)
     ------------------------------------------------------------------ */
  const kindLabel = p => p.k === 'but' ? (D.kinds.but + (p.code ? ' · ' + p.code : '')) : D.kinds.perso;
  function initFinder(root, opts) {
    const st = { kind: 'all', cat: '', q: '', open: '' };
    const grid = $('[data-f-grid]', root), detail = $('[data-f-detail]', root), title = $('[data-f-title]', root);
    const back = $('[data-f-back]', root), status = $('[data-f-status]', root), q = $('[data-f-q]', root);
    const fd = $('[data-fd]', root) || root;
    detail.tabIndex = -1;
    const list = () => D.projects.filter(p => (st.kind === 'all' || p.k === st.kind) && (!st.cat || p.c === st.cat)
      && (!st.q || norm(p.t + ' ' + p.d + ' ' + p.st).includes(norm(st.q))));
    const heading = () => st.cat ? D.cats[st.cat] : (st.kind !== 'all' ? D.kinds[st.kind] : O.all);
    const tile = p => '<li><button type="button" class="fd__tile" data-p="' + esc(p.s) + '" style="--cc:' + D.colors[p.c] + '">'
      + '<span class="fd__thumb">' + (p.th ? '<img src="' + esc(p.th) + '" alt="" loading="lazy" decoding="async">' : svg('folder'))
      + '<span class="fd__kind">' + esc(kindLabel(p)) + '</span></span>'
      + '<span class="fd__t">' + esc(p.t) + '</span>'
      + '<span class="fd__m"><i></i>' + esc(D.cats[p.c] || '') + ' · ' + esc(p.p) + '</span></button></li>';
    function render() {
      const items = list();
      grid.innerHTML = items.map(tile).join('');
      $$('[data-f-kind]', root).forEach(b => b.setAttribute('aria-pressed', String(b.dataset.fKind === st.kind)));
      $$('[data-f-cat]', root).forEach(b => b.setAttribute('aria-pressed', String(b.dataset.fCat === st.cat)));
      if (!st.open) title.textContent = heading();
      status.textContent = plural(O.count, items.length);
    }
    function show(slug) {
      const p = D.projects.find(x => x.s === slug);
      if (!p) return;
      st.open = slug;
      fd.classList.add('is-detail');
      grid.hidden = true;
      detail.hidden = false;
      back.disabled = false;
      title.textContent = p.t;
      const L = D.pj, story = p.y.slice(), learned = story.length > 2 ? story.pop() : '';
      const ext = (href, label, rel, logo) => '<a href="' + esc(href) + '" target="_blank" rel="noopener' + (rel || '') + '">' + (logo ? '<img class="shopi" src="' + esc(logo) + '" alt="" width="96" height="96">' : '') + esc(label) + svg('arrow') + '</a>';
      const pic = ([src, w, h], lazy) => '<img src="' + esc(src) + '" alt=""' + (w ? ' width="' + w + '" height="' + h + '"' : '') + (lazy ? ' loading="lazy"' : '') + ' decoding="async">';
      const nb = s => esc(s).replace(/ ([:;?!»])/g, '&nbsp;$1'); /* la ponctuation double ne passe pas seule a la ligne */
      const sec = (label, html) => '<section class="fd__sec"><h3>' + esc(label) + '</h3>' + html + '</section>';
      /* projet voisin dans la liste affichee ; un projet ouvert hors du filtre suit la liste entiere */
      let near = list();
      if (!near.includes(p)) near = D.projects;
      const at = near.indexOf(p), step = (d, label, cls) => {
        const n = near[(at + d + near.length) % near.length];
        return '<button type="button" class="fd__step ' + cls + '" data-p="' + esc(n.s) + '"><span>' + esc(label) + '</span><strong>' + esc(n.t) + '</strong></button>';
      };
      detail.innerHTML = '<div class="fd__in" style="--cc:' + D.colors[p.c] + '">'
        + (p.i ? '<figure class="fd__hero' + (p.i[1] < p.i[2] * 1.2 ? ' is-tall' : '') + '">' + pic(p.i) + '</figure>' : '')
        + '<h2 class="fd__dt">' + nb(p.t) + '</h2>'
        + '<p class="fd__meta"><span><i></i>' + esc(D.cats[p.c] || '') + '</span><span>' + esc(kindLabel(p)) + '</span></p>'
        + '<p class="fd__sum">' + nb(p.d) + '</p>'
        + '<dl class="fd__facts"><div><dt>' + esc(L.period) + '</dt><dd>' + esc(p.p) + '</dd></div><div><dt>' + esc(L.role) + '</dt><dd>' + esc(p.ro) + '</dd></div>'
        + '<div><dt>' + esc(L.status) + '</dt><dd>' + (p.live ? '<i class="fd__live"></i>' : '') + esc(p.live ? L.live : L.done) + '</dd></div></dl>'
        + sec(L.story, '<div class="fd__story">' + story.map(x => '<p>' + nb(x) + '</p>').join('') + '</div>'
          + (learned ? '<div class="fd__learned"><strong>' + esc(L.learned) + '</strong><p>' + nb(learned) + '</p></div>' : ''))
        + (p.g.length ? sec(L.gallery, '<div class="fd__pics">' + p.g.map((g, i) => '<figure' + (g[4] ? ' class="is-wide"' : '') + '><button type="button" class="fd__zoom" data-z="' + i + '" aria-label="' + esc(L.zoom + (g[3] ? ' : ' + g[3] : ' ' + (i + 1))) + '">'
          + pic(g, true) + '</button>' + (g[3] ? '<figcaption>' + nb(g[3]) + '</figcaption>' : '') + '</figure>').join('') + '</div>') : '')
        + (p.st ? sec(L.stack, '<ul class="fd__chips">' + p.st.split(' · ').map(x => '<li>' + esc(x) + '</li>').join('') + '</ul>') : '')
        + (p.ln.length ? sec(L.links, '<p class="fd__links">' + p.ln.map(([label, url]) => ext(url, label)).join('') + '</p>') : '')
        + (p.sh ? sec(L.shop, '<ul class="fd__shop">' + p.sh.map(([name, shops]) => '<li><span>' + esc(name) + '</span>' + shops.map(([shop, url, logo]) => ext(url, shop, ' nofollow', logo)).join('') + '</li>').join('') + '</ul>') : '')
        + (near.length > 1 ? '<nav class="fd__steps">' + step(-1, L.prev, 'is-prev') + step(1, L.next, 'is-next') + '</nav>' : '') + '</div>';
      detail.scrollTop = 0;
      detail.focus({ preventScroll: true });
    }
    function hide() {
      const was = st.open;
      st.open = '';
      fd.classList.remove('is-detail');
      detail.hidden = true;
      detail.textContent = '';
      grid.hidden = false;
      back.disabled = true;
      title.textContent = heading();
      const t = was && grid.querySelector('[data-p="' + was + '"]');
      if (t) t.focus({ preventScroll: false });
    }
    root.addEventListener('click', e => {
      const k = e.target.closest('[data-f-kind]'), c = e.target.closest('[data-f-cat]'), t = e.target.closest('[data-p]'), z = e.target.closest('[data-z]');
      if (z) zoomImg(D.projects.find(x => x.s === st.open).g[+z.dataset.z]);
      else if (k) { st.kind = k.dataset.fKind; if (st.open) hide(); render(); }
      else if (c) { st.cat = st.cat === c.dataset.fCat ? '' : c.dataset.fCat; if (st.open) hide(); render(); }
      else if (t) show(t.dataset.p);
    });
    back.addEventListener('click', hide);
    q.addEventListener('input', () => { st.q = q.value.trim(); if (st.open) hide(); render(); });
    const args = o => {
      if (o.project) show(o.project);
      else if (o.search) { if (st.open) hide(); q.focus(); }
    };
    render();
    args(opts);
    return { args, escape: () => { if (st.open) { hide(); return true; } return false; } };
  }

  /* ------------------------------------------------------------------
     App Competences (panneaux facon Reglages)
     ------------------------------------------------------------------ */
  function initSkills(root) {
    root.addEventListener('click', e => {
      const b = e.target.closest('[data-ss-tab]');
      if (!b) return;
      $$('[data-ss-tab]', root).forEach(x => x.setAttribute('aria-pressed', String(x === b)));
      $$('[data-ss-pane]', root).forEach(p => { p.hidden = p.dataset.ssPane !== b.dataset.ssTab; });
      const panes = $('.ss__panes', root);
      if (panes) panes.scrollTop = 0;
    });
  }

  /* ------------------------------------------------------------------
     App Fiches cyber (facon Obsidian) : arborescence, note, graphe
     ------------------------------------------------------------------ */
  const CAT_COL = { auth: '#A882FF', injection: '#F472B6', web: '#22D3EE', infra: '#34D399', method: '#F5B544' };
  function noteUrl(id, extra) {
    return 'cyber.php?note=' + encodeURIComponent(id) + (D.lang !== 'fr' ? '&lang=' + D.lang : '') + (extra || '');
  }
  function initObsidian(root, opts) {
    const C = D.cyber, tree = $('[data-ob-tree]', root), note = $('[data-ob-note]', root), q = $('[data-ob-q]', root);
    const graphBox = $('[data-ob-graph]', root), cv = $('[data-ob-canvas]', root);
    const cache = new Map();
    let current = '', sim = null, fr = !!C.fr;
    /* titres dans la langue choisie : ceux des fiches traduites changent avec l'interrupteur */
    C.nodes.forEach(n => { if (!n.o) n.o = n.t; });
    const sw = $('[data-cy-tr]', root);
    function titles() {
      C.nodes.forEach(n => { n.t = fr && n.f ? n.f : n.o; });
      if (sw) sw.setAttribute('aria-checked', String(fr));
      buildTree();
      if (sim) sim.wake();
    }
    function translate(on) {
      fr = C.fr = on;
      titles();
      const v = ob.dataset.view;
      if (current) { load(current); if (v === 'list' || v === 'graph') setView(v); }
      else fetch('cyber.php?fr=' + (on ? 1 : 0), { credentials: 'same-origin' }).catch(() => {}); /* choix garde dans la session */
    }
    function buildTree() {
      const f = norm(q.value.trim());
      tree.innerHTML = Object.keys(C.cats).map(cat => {
        const ns = C.nodes.filter(n => n.c === cat && (!f || norm(n.t + ' ' + n.o).includes(f)));
        if (!ns.length) return '';
        return '<div class="ob__cat"><button type="button" aria-expanded="true">' + svg('chev') + esc(C.cats[cat]) + '</button><ul>'
          + ns.map(n => '<li><button type="button" class="ob__n" data-id="' + esc(n.id) + '"' + (n.id === current ? ' aria-current="true"' : '') + '>' + esc(n.t) + '</button></li>').join('')
          + '</ul></div>';
      }).join('');
    }
    const ob = $('[data-ob]', root);
    /* 'list' n'existe qu'en largeur telephone (os.css) : ailleurs la liste est toujours a gauche */
    function setView(v) {
      ob.dataset.view = v;
      $$('[data-ob-view]', root).forEach(b => b.setAttribute('aria-pressed', String(b.dataset.obView === v)));
      graphBox.hidden = v !== 'graph';
      note.hidden = v === 'graph';
      if (v === 'list') { const mark = tree.querySelector('[aria-current="true"]'); if (mark) mark.scrollIntoView({ block: 'center' }); }
      if (v === 'graph') { if (!sim) sim = graph(cv, C, id => { setView('note'); load(id); }); else sim.wake(); }
    }
    async function load(id) {
      current = id;
      $$('.ob__n', tree).forEach(b => { if (b.dataset.id === id) b.setAttribute('aria-current', 'true'); else b.removeAttribute('aria-current'); });
      const mark = tree.querySelector('[aria-current="true"]');
      if (mark) mark.scrollIntoView({ block: 'nearest' });
      setView('note');
      note.innerHTML = '<p class="ob__loading">' + esc(O.loading) + '</p>';
      try {
        const key = id + (fr ? '|fr' : '');
        let res = cache.get(key);
        if (!res) {
          const r = await fetch(noteUrl(id, '&part=1' + (D.lang === 'fr' ? '&fr=' + (fr ? 1 : 0) : '')), { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
          if (!r.ok) throw new Error(String(r.status));
          res = await r.json();
          cache.set(key, res);
        }
        if (current !== id || key !== id + (fr ? '|fr' : '')) return;
        note.innerHTML = res.html; /* HTML produit par cyber.php a partir des fiches du site */
        note.scrollTop = 0;
        const h = $('h1', note);
        if (h) h.focus({ preventScroll: true });
      } catch (e) {
        /* la fiche reste dans l'app : on dit ce qui se passe et on propose de recommencer */
        if (current === id) note.innerHTML = '<div class="ob__fail" role="alert"><span>' + esc(O.cyber_fail) + '</span><button type="button" data-ob-retry>' + esc(O.cyber_retry) + '</button></div>';
      }
    }
    tree.addEventListener('click', e => {
      const n = e.target.closest('.ob__n');
      if (n) { load(n.dataset.id); return; }
      const c = e.target.closest('.ob__cat > button');
      if (c) {
        const on = c.getAttribute('aria-expanded') !== 'true';
        c.setAttribute('aria-expanded', String(on));
        c.nextElementSibling.hidden = !on;
      }
    });
    note.addEventListener('click', e => {
      const a = e.target.closest('a[data-note]');
      if (a) { e.preventDefault(); load(a.dataset.note); return; }
      if (e.target.closest('[data-ob-retry]')) { load(current); return; }
      if (e.target.closest('[data-cy-tr]')) { e.preventDefault(); translate(!fr); return; }
      const cp = e.target.closest('[data-cy-copy]');
      if (cp && current) {
        e.preventDefault();
        fetch(noteUrl(current, '&raw=1' + (fr ? '&fr=1' : '')), { credentials: 'same-origin' })
          .then(r => r.text())
          .then(t => navigator.clipboard.writeText(t))
          .then(() => { cp.classList.add('is-done'); setTimeout(() => cp.classList.remove('is-done'), 1600); })
          .catch(() => {});
      }
    });
    $$('[data-ob-view]', root).forEach(b => b.addEventListener('click', () => setView(b.dataset.obView)));
    q.addEventListener('input', buildTree);
    if (sw) sw.addEventListener('click', () => translate(!fr));
    titles();
    if (ob.clientWidth && ob.clientWidth <= 560) setView('list');
    const args = o => { if (o.note) load(o.note); };
    args(opts);
    return { args, destroy: () => { if (sim) sim.destroy(); } };
  }

  /* graphe des fiches : forces simples, glisser un noeud, molette pour zoomer */
  function graph(cv, C, onPick) {
    const box = cv.parentElement, ctx = cv.getContext('2d');
    if (!ctx) return { wake() {}, destroy() {} };
    cv.setAttribute('role', 'img');
    cv.setAttribute('aria-label', O.graph);
    const idx = new Map(C.nodes.map((n, i) => [n.id, i]));
    const N = C.nodes.map((n, i) => {
      const a = i / C.nodes.length * Math.PI * 2;
      return { n, x: Math.cos(a) * 140 + (i % 7) * 3, y: Math.sin(a) * 140 - (i % 5) * 3, vx: 0, vy: 0, deg: 0 };
    });
    const L = C.links.map(([s, t]) => [idx.get(s), idx.get(t)]).filter(([a, b]) => a !== undefined && b !== undefined && a !== b);
    const nb = N.map(() => new Set());
    L.forEach(([a, b]) => { N[a].deg++; N[b].deg++; nb[a].add(b); nb[b].add(a); });
    const rad = p => 3 + Math.sqrt(p.deg) * 1.7;
    let W = 0, H = 0, dpr = 1, alpha = 1, raf = 0, hover = -1, drag = -1, scale = 1, panX = 0, panY = 0, fitted = false;
    function size() {
      const r = box.getBoundingClientRect();
      W = r.width; H = r.height;
      if (!W || !H) return;
      dpr = Math.min(2, window.devicePixelRatio || 1);
      cv.width = Math.round(W * dpr); cv.height = Math.round(H * dpr);
      if (!fitted) { scale = Math.max(.5, Math.min(1.4, Math.min(W, H) / 460)); fitted = true; }
      draw();
    }
    function tick() {
      for (let i = 0; i < N.length; i++) {
        for (let j = i + 1; j < N.length; j++) {
          const a = N[i], b = N[j];
          let dx = a.x - b.x, dy = a.y - b.y;
          const d2 = dx * dx + dy * dy || .01;
          if (d2 > 90000) continue;
          const d = Math.sqrt(d2), f = 900 / d2 * alpha;
          dx /= d; dy /= d;
          a.vx += dx * f; a.vy += dy * f; b.vx -= dx * f; b.vy -= dy * f;
        }
      }
      L.forEach(([i, j]) => {
        const a = N[i], b = N[j], dx = b.x - a.x, dy = b.y - a.y, d = Math.sqrt(dx * dx + dy * dy) || .01, f = (d - 70) * .02 * alpha;
        a.vx += dx / d * f; a.vy += dy / d * f; b.vx -= dx / d * f; b.vy -= dy / d * f;
      });
      N.forEach((p, i) => {
        if (i === drag) { p.vx = p.vy = 0; return; }
        p.vx = (p.vx - p.x * .004 * alpha) * .82;
        p.vy = (p.vy - p.y * .004 * alpha) * .82;
        p.x += p.vx; p.y += p.vy;
      });
      alpha *= .985;
    }
    function draw() {
      if (!W) return;
      const light = body.classList.contains('light');
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      ctx.clearRect(0, 0, W, H);
      ctx.translate(W / 2 + panX, H / 2 + panY);
      ctx.scale(scale, scale);
      const hn = hover >= 0 ? nb[hover] : null;
      ctx.lineWidth = 1 / scale;
      L.forEach(([i, j]) => {
        const on = hover >= 0 && (i === hover || j === hover);
        ctx.strokeStyle = on ? (CAT_COL[N[hover].n.c] || '#999') : (light ? 'rgba(0,0,0,.13)' : 'rgba(255,255,255,.13)');
        ctx.beginPath(); ctx.moveTo(N[i].x, N[i].y); ctx.lineTo(N[j].x, N[j].y); ctx.stroke();
      });
      N.forEach((p, i) => {
        ctx.globalAlpha = (hover >= 0 && i !== hover && !hn.has(i)) ? .22 : 1;
        ctx.fillStyle = CAT_COL[p.n.c] || '#999';
        ctx.beginPath(); ctx.arc(p.x, p.y, rad(p), 0, Math.PI * 2); ctx.fill();
      });
      ctx.globalAlpha = 1;
      ctx.font = (11.5 / scale) + 'px "Instrument Sans", system-ui, sans-serif';
      ctx.textAlign = 'center';
      ctx.fillStyle = light ? '#2a2a2a' : '#e4e4e4';
      /* un nom qui en recouvrirait un autre n'est pas dessine : categories d'abord,
         puis les fiches les plus liees ; au survol, tous les voisins sont nommes */
      const put = [], hub = p => p.n.id.startsWith('hub-');
      N.map((p, i) => i).sort((a, b) => hub(N[b]) - hub(N[a]) || N[b].deg - N[a].deg).forEach(i => {
        const p = N[i], y = p.y - rad(p) - 4 / scale;
        if (hover >= 0) { if (i === hover || hn.has(i)) ctx.fillText(p.n.t, p.x, y); return; }
        if (!(W < 480 ? hub(p) : p.deg >= 6)) return;
        const w = ctx.measureText(p.n.t).width / 2 + 3 / scale, h = 14 / scale;
        if (put.some(q => Math.abs(q[0] - p.x) < q[2] + w && Math.abs(q[1] - y) < h)) return;
        put.push([p.x, y, w]);
        ctx.fillText(p.n.t, p.x, y);
      });
    }
    function loop() { tick(); draw(); raf = (alpha > .02 || drag >= 0) ? requestAnimationFrame(loop) : 0; }
    function wake(a = .3) { alpha = Math.max(alpha, a); size(); if (!raf) raf = requestAnimationFrame(loop); }
    const world = e => { const r = cv.getBoundingClientRect(); return [(e.clientX - r.left - W / 2 - panX) / scale, (e.clientY - r.top - H / 2 - panY) / scale]; };
    function pick(e) {
      const [x, y] = world(e);
      let best = -1, bd = Infinity;
      N.forEach((p, i) => { const d = (p.x - x) ** 2 + (p.y - y) ** 2, r = rad(p) + 6 / scale; if (d < r * r && d < bd) { bd = d; best = i; } });
      return best;
    }
    let down = null;
    cv.addEventListener('pointerdown', e => {
      cv.setPointerCapture(e.pointerId);
      const i = pick(e);
      down = { x: e.clientX, y: e.clientY, px: panX, py: panY, i };
      if (i >= 0) { drag = i; wake(.25); }
    });
    cv.addEventListener('pointermove', e => {
      if (down) {
        if (drag >= 0) { const [x, y] = world(e); N[drag].x = x; N[drag].y = y; wake(.25); }
        else { panX = down.px + e.clientX - down.x; panY = down.py + e.clientY - down.y; draw(); }
        return;
      }
      const i = pick(e);
      if (i !== hover) { hover = i; cv.style.cursor = i >= 0 ? 'pointer' : 'grab'; draw(); }
    });
    const up = e => {
      if (down && down.i >= 0 && Math.hypot(e.clientX - down.x, e.clientY - down.y) < 6) onPick(N[down.i].n.id);
      down = null; drag = -1;
    };
    cv.addEventListener('pointerup', up);
    cv.addEventListener('pointercancel', () => { down = null; drag = -1; });
    cv.addEventListener('pointerleave', () => { if (!down && hover >= 0) { hover = -1; draw(); } });
    cv.addEventListener('wheel', e => { e.preventDefault(); scale = Math.min(3, Math.max(.35, scale * Math.exp(-e.deltaY * .0015))); draw(); }, { passive: false });
    const ro = new ResizeObserver(size);
    ro.observe(box);
    addEventListener('themechange', draw);
    if (reduce) { for (let k = 0; k < 300; k++) tick(); alpha = 0; }
    wake(reduce ? 0 : 1);
    return { wake, destroy() { ro.disconnect(); cancelAnimationFrame(raf); removeEventListener('themechange', draw); } };
  }

  /* ------------------------------------------------------------------
     App Contact (Mail) : memes regles que le formulaire de l'accueil
     ------------------------------------------------------------------ */
  let tsScript = false;
  function initContact(root) {
    const form = $('[data-os-contact]', root);
    if (!form) return null;
    const ts = $('[data-turnstile]', form);
    let widget = null;
    const renderTs = () => {
      if (!window.turnstile || !ts || !doc.contains(ts)) return;
      if (widget !== null) { try { window.turnstile.remove(widget); } catch (e) {} }
      widget = window.turnstile.render(ts, {
        sitekey: ts.dataset.sitekey, theme: body.classList.contains('light') ? 'light' : 'dark',
        language: ts.dataset.lang, appearance: 'always', size: 'flexible'
      });
    };
    if (ts) {
      window.onTurnstileLoad = renderTs;
      if (window.turnstile) renderTs();
      else if (!tsScript) {
        tsScript = true;
        const sc = doc.createElement('script');
        sc.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit&onload=onTurnstileLoad';
        sc.async = true;
        doc.head.appendChild(sc);
      }
      addEventListener('themechange', renderTs);
    }
    const msg = $('textarea', form), msgLabel = $('[data-msg-label]', form);
    $$('input[name="topic"]', form).forEach(r => r.addEventListener('change', () => {
      if (!r.checked) return;
      msg.placeholder = r.dataset.helpPh;
      if (msgLabel) msgLabel.textContent = r.dataset.helpLabel;
    }));
    const status = $('[data-status]', form), btn = $('button[type="submit"]', form), label = $('[data-label]', btn), labelText = label.textContent;
    const say = (m, kind) => { status.textContent = m; status.classList.toggle('is-ok', kind === 'ok'); status.classList.toggle('is-err', kind === 'err'); };
    form.addEventListener('submit', e => {
      e.preventDefault();
      let bad = null;
      $$('input[required], textarea[required]', form).forEach(f => {
        const ok = f.checkValidity();
        f.setAttribute('aria-invalid', ok ? 'false' : 'true');
        if (!ok && !bad) bad = f;
      });
      if (bad) { bad.focus(); say(bad.validationMessage, 'err'); return; }
      const tok = $('[name="cf-turnstile-response"]', form);
      if (ts && !(tok && tok.value)) { say(form.dataset.msgCaptcha, 'err'); return; }
      btn.disabled = true;
      label.textContent = form.dataset.msgSending;
      say('', null);
      fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        .then(r => r.json().catch(() => ({ ok: false })))
        .then(res => { if (res && res.ok) { form.reset(); say(form.dataset.msgOk, 'ok'); } else say((res && res.message) || form.dataset.msgErr, 'err'); })
        .catch(() => say(form.dataset.msgErr, 'err'))
        .then(() => {
          btn.disabled = false;
          label.textContent = labelText;
          if (window.turnstile && widget !== null) { try { window.turnstile.reset(widget); } catch (err) {} }
        });
    });
    $$('input, textarea', form).forEach(f => f.addEventListener('input', () => {
      if (f.getAttribute('aria-invalid') === 'true' && f.checkValidity()) f.setAttribute('aria-invalid', 'false');
    }));
    const first = $('#osf-name', form);
    if (first) first.setAttribute('autofocus', '');
    return {
      destroy() {
        removeEventListener('themechange', renderTs);
        if (widget !== null && window.turnstile) { try { window.turnstile.remove(widget); } catch (e) {} }
      }
    };
  }

  /* ------------------------------------------------------------------
     App Globe : le meme module three.js que l'accueil
     ------------------------------------------------------------------ */
  let globeMod = null;
  function initGlobe(root) {
    const cv = $('[data-hero3d]', root);
    if (!cv) return null;
    let dead = false;
    root.addEventListener('globe:open', e => { e.preventDefault(); open('projets', { project: e.detail.s }); });
    (globeMod || (globeMod = import(GLOBE_SRC)))
      .then(m => { if (!dead && doc.contains(cv)) m.start(cv); })
      .catch(() => { const h = $('.gl__hint', root); if (h) h.textContent = O.loading; });
    /* a la fermeture : rendre le contexte WebGL, sinon chaque reouverture en ajoute un */
    return {
      destroy() {
        dead = true;
        const gl = cv.getContext('webgl2') || cv.getContext('webgl');
        const ext = gl && gl.getExtension('WEBGL_lose_context');
        if (ext) ext.loseContext();
      }
    };
  }

  /* ------------------------------------------------------------------
     App AURA : 101 vues de la sonde, du kit complet a la vue eclatee
     ------------------------------------------------------------------ */
  function initAura(root) {
    const au = $('[data-au]', root);
    if (!au) return null;
    const img = $('[data-au-img]', au), range = $('[data-au-range]', au), stage = $('[data-au-stage]', au);
    const capT = $('[data-au-t]', au), capD = $('[data-au-d]', au), capEl = capT.parentElement;
    const steps = $$('[data-au-step]', au);
    const n = +au.dataset.n || 101, base = au.dataset.base + (isMobile() ? 'petit/' : 'grand/');
    const src = i => base + String(i).padStart(3, '0') + '.webp';
    const loaded = new Array(n).fill(false);
    let cur = 0, target = 0, shown = -1, raf = 0, stepIdx = 0, alive = true;
    /* prechargement : une vue sur dix, puis sur cinq, puis toutes */
    const order = [];
    [10, 5, 1].forEach(s => { for (let i = 0; i < n; i += s) if (!order.includes(i)) order.push(i); });
    let k = 0;
    const next = () => {
      if (!alive || k >= order.length) return;
      const i = order[k++], im = new Image();
      im.onload = () => { loaded[i] = true; if (Math.abs(i - Math.round(cur)) < 8) { shown = -1; draw(); } next(); };
      im.onerror = next;
      im.src = src(i);
    };
    for (let t = 0; t < 4; t++) next();
    function nearest(f) {
      for (let d = 0; d < n; d++) {
        if (f - d >= 0 && loaded[f - d]) return f - d;
        if (f + d < n && loaded[f + d]) return f + d;
      }
      return -1;
    }
    function draw() {
      const f = nearest(Math.round(cur));
      if (f >= 0 && f !== shown) { img.src = src(f); shown = f; }
      range.value = String(Math.round(cur));
      let si = 0;
      steps.forEach((b, i) => { if (+b.dataset.auStep <= cur + .5) si = i; });
      steps.forEach((b, i) => { b.classList.toggle('is-past', +b.dataset.auStep <= cur + .5); b.setAttribute('aria-pressed', String(i === si)); });
      if (si !== stepIdx) {
        stepIdx = si;
        capT.textContent = steps[si].dataset.title;
        capD.textContent = steps[si].dataset.desc;
        capEl.classList.remove('is-in'); void capEl.offsetWidth; capEl.classList.add('is-in');
      }
    }
    function loop() {
      cur += (target - cur) * (reduce ? 1 : .16);
      if (Math.abs(target - cur) < .05) cur = target;
      draw();
      raf = cur !== target ? requestAnimationFrame(loop) : 0;
    }
    const go = f => { target = Math.max(0, Math.min(n - 1, f)); if (!raf) raf = requestAnimationFrame(loop); };
    range.max = String(n - 1);
    range.addEventListener('input', () => { cancelAnimationFrame(raf); raf = 0; target = cur = +range.value; draw(); });
    steps.forEach(b => b.addEventListener('click', () => go(+b.dataset.auStep)));
    let sx = 0, sf = 0, dragging = false;
    stage.addEventListener('pointerdown', e => { if (e.button !== 0) return; dragging = true; sx = e.clientX; sf = target; stage.setPointerCapture(e.pointerId); });
    stage.addEventListener('pointermove', e => { if (dragging) go(sf + (e.clientX - sx) / (stage.clientWidth || 1) * (n - 1) * 1.2); });
    const end = () => { dragging = false; };
    stage.addEventListener('pointerup', end);
    stage.addEventListener('pointercancel', end);
    loaded[0] = true;
    draw();
    return { destroy() { alive = false; cancelAnimationFrame(raf); } };
  }

  /* ------------------------------------------------------------------
     App Terminal
     ------------------------------------------------------------------ */
  const ALIAS = { projets: 'projets', projects: 'projets', moi: 'moi', me: 'moi', competences: 'skills', skills: 'skills', cyber: 'cyber', obsidian: 'cyber',
    parcours: 'parcours', contact: 'contact', globe: 'globe', aura: 'aura', wish: 'wish', envies: 'wish', terminal: 'terminal', about: 'about' };
  const CMDS = ['help', 'ls', 'open', 'cat', 'whoami', 'theme', 'lang', 'clear', 'date', 'exit'];
  function initTerminal(root) {
    const out = $('[data-tm-out]', root), form = $('[data-tm-form]', root), inp = $('[data-tm-in]', root);
    const hist = [];
    let hi = 0;
    const line = (txt, cls) => { const d = doc.createElement('div'); if (cls) d.className = cls; d.textContent = txt; out.appendChild(d); };
    line('yanislameche.fr · ttys000 · ' + new Date().toLocaleString(LOCALE), 'd');
    line(O.term_welcome);
    function run(raw) {
      const parts = raw.trim().split(/\s+/), cmd = (parts[0] || '').toLowerCase(), a = (parts[1] || '').toLowerCase();
      switch (cmd) {
        case '': break;
        case 'help': O.term_help.forEach(t => line(t)); break;
        case 'ls': D.projects.forEach(p => line(p.s.padEnd(22) + p.t)); break;
        case 'open':
          if (ALIAS[a]) open(ALIAS[a]);
          else if (D.projects.some(p => p.s === a)) open('projets', { project: a });
          else line(fmt(O.term_unknown, a || 'open'), 'e');
          break;
        case 'cat': {
          const p = D.projects.find(x => x.s === a);
          if (!p) { line(fmt(O.term_noproj, a), 'e'); break; }
          line(p.t, 'c');
          line(p.p + ' · ' + (D.cats[p.c] || ''));
          line(p.d);
          line(new URL(p.u, location.href).href, 'd');
          break;
        }
        case 'whoami': line('Yanis Lameche', 'c'); line(D.whoami); break;
        case 'theme': toggleTheme(); break;
        case 'lang':
          if (D.osUrls[a]) location.href = D.osUrls[a];
          else line(Object.keys(D.osUrls).join('  '), 'd');
          break;
        case 'clear': out.textContent = ''; break;
        case 'date': line(new Date().toLocaleString(LOCALE)); break;
        case 'exit': { const w = wins.get('terminal'); if (w) close(w); else phone.home(); break; }
        default: line(fmt(O.term_unknown, cmd), 'e');
      }
    }
    form.addEventListener('submit', e => {
      e.preventDefault();
      const v = inp.value;
      line('yanis@portfolio ~ % ' + v);
      if (v.trim()) { hist.push(v); hi = hist.length; }
      inp.value = '';
      run(v);
      root.scrollTop = root.scrollHeight;
    });
    inp.addEventListener('keydown', e => {
      if (e.key === 'ArrowUp' && hist.length) { e.preventDefault(); hi = Math.max(0, hi - 1); inp.value = hist[hi]; }
      else if (e.key === 'ArrowDown' && hist.length) { e.preventDefault(); hi = Math.min(hist.length, hi + 1); inp.value = hist[hi] || ''; }
      else if (e.key === 'Tab') {
        const parts = inp.value.split(' ');
        const pool = parts.length < 2 ? CMDS : (parts[0] === 'open' ? Object.keys(ALIAS).concat(D.projects.map(p => p.s)) : parts[0] === 'cat' ? D.projects.map(p => p.s) : parts[0] === 'lang' ? Object.keys(D.osUrls) : []);
        const last = parts[parts.length - 1], hit = pool.filter(x => x.startsWith(last));
        if (last && hit.length === 1) { e.preventDefault(); parts[parts.length - 1] = hit[0]; inp.value = parts.join(' ') + (parts.length < 2 ? ' ' : ''); }
        else if (last && hit.length > 1) { e.preventDefault(); line(hit.join('  '), 'd'); root.scrollTop = root.scrollHeight; }
      }
    });
    root.addEventListener('click', () => { if (!getSelection().toString()) inp.focus({ preventScroll: true }); });
    inp.setAttribute('autofocus', '');
    if (isMobile()) setTimeout(() => inp.focus(), 450);
    return null;
  }

  /* ------------------------------------------------------------------
     Telephone : deux pages d'accueil, apps gardees en vie, selecteur
     d'apps, recherche, dossiers et langue.
     - glisser vers le bas sur l'accueil : recherche
     - glisser depuis le bas de l'ecran : apps ouvertes (fond flou)
     - dans une app, la barre du bas : un coup rapide revient a l'accueil,
       on tire et on s'arrete pour les apps ouvertes, de cote pour l'app
       precedente
     - dans le selecteur : on fait defiler les cartes, on en jette une vers
       le haut (ou sa croix) pour fermer l'app
     Tout passe par des transformations : rien ne relance la mise en page.
     ------------------------------------------------------------------ */
  let overlay = null, overlayOrigin = null;
  function showOverlay(el, origin) {
    if (!el) return;
    hideOverlay(false);
    el.hidden = false;
    overlay = el;
    overlayOrigin = origin;
    const f = el.querySelector('a[href],button');
    if (f) f.focus({ preventScroll: true });
  }
  function hideOverlay(refocus = true) {
    if (!overlay) return;
    overlay.hidden = true;
    const o = overlayOrigin;
    overlay = null;
    if (refocus && o && doc.contains(o)) o.focus({ preventScroll: true });
  }
  $$('.folder').forEach(f => f.addEventListener('click', e => { if (e.target === f) hideOverlay(); }));
  function openFolder(kind, origin) {
    const view = $('[data-folder-view]');
    if (!view) return;
    $('[data-folder-title]', view).textContent = O['folder_' + kind];
    $('[data-folder-grid]', view).innerHTML = D.projects.filter(p => p.k === kind).map(p =>
      '<li><button type="button" class="ios__app" data-open-project="' + esc(p.s) + '"><span class="appicon" style="--cc:' + D.colors[p.c] + '">'
      + (p.th ? '<img src="' + esc(p.th) + '" alt="" loading="lazy" decoding="async">' : svg('folder'))
      + '</span><span class="ios__name">' + esc(p.t) + '</span></button></li>').join('');
    showOverlay(view, origin);
  }

  const ios = $('[data-ios]');
  const phone = ios ? makePhone() : { open() {}, running: () => false, quit() {}, home() {}, spot() {}, switcher() {}, escape: () => false };

  function makePhone() {
    const pagesEl = $('[data-ios-pages]', ios), wall = $('.ios__wall', ios), dots = $$('.ios__dots i', ios);
    const sheetsBox = $('[data-sheets]', ios), swEl = $('[data-sw]', ios), swTop = $('[data-sw-top]', ios), swEmpty = $('[data-sw-empty]', ios);
    const spot = $('[data-spot]', ios), spotPanel = $('[data-spot-panel]', ios), spotQ = $('[data-spot-q]', ios), spotRes = $('[data-spot-res]', ios);
    const sheetTpl = doc.getElementById('tpl-sheet');
    const homeParts = $$('.ios__pages, .ios__search, .ios__dock, .ios__edge', ios);
    const run = new Map();          /* apps ouvertes : id -> { id, el, body, api, origin, t } */
    let cur = null, mode = 'home', pushed = false, skipPop = false, noClick = 0;
    const MAX_RUN = 8;
    const W = () => innerWidth, H = () => innerHeight;
    const clamp = (v, a, b) => Math.max(a, Math.min(b, v));
    const ease = 'cubic-bezier(.32,.72,0,1)';

    /* un geste suivi : depart, derniers points pour la vitesse (px/ms) */
    function track(e) {
      const s = { x0: e.clientX, y0: e.clientY, h: [[e.clientX, e.clientY, e.timeStamp]] };
      s.push = ev => { s.h.push([ev.clientX, ev.clientY, ev.timeStamp]); if (s.h.length > 6) s.h.shift(); };
      s.vel = now => {
        const b = s.h[s.h.length - 1];
        if (now - b[2] > 90) return [0, 0];
        const a = s.h.find(p => b[2] - p[2] < 100) || s.h[0], dt = Math.max(8, b[2] - a[2]);
        return [(b[0] - a[0]) / dt, (b[1] - a[1]) / dt];
      };
      return s;
    }
    /* apres un geste, le clic qui suit ne doit rien ouvrir */
    ios.addEventListener('click', e => { if (performance.now() < noClick) { e.preventDefault(); e.stopPropagation(); } }, true);
    const swallow = () => { noClick = performance.now() + 350; };
    const setHomeInert = on => homeParts.forEach(n => { n.inert = on; });

    /* ---------- pages : points et fond qui glisse un peu moins vite ---------- */
    let pageRaf = 0, pagingT = 0;
    pagesEl.addEventListener('scroll', () => {
      if (pageRaf) return;
      pageRaf = requestAnimationFrame(() => {
        pageRaf = 0;
        const f = pagesEl.scrollLeft / (pagesEl.clientWidth || 1);
        if (wall && !reduce) wall.style.transform = 'translate3d(' + (-f * 3).toFixed(2) + '%,0,0)';
        const i = Math.round(f);
        dots.forEach((d, k) => d.classList.toggle('is-on', k === i));
        ios.classList.add('is-paging');
        clearTimeout(pagingT);
        pagingT = setTimeout(() => ios.classList.remove('is-paging'), 900);
      });
    }, { passive: true });

    /* ---------- icones ---------- */
    const iconHtml = id => { const n = $('.dock .appicon--' + id) || $('.ios .appicon--' + id); return n ? n.outerHTML : ''; };
    function visibleRect(n) {
      if (!n || !doc.contains(n)) return null;
      const r = n.getBoundingClientRect();
      return r.width && r.right > 0 && r.left < W() && r.bottom > 0 && r.top < H() ? r : null;
    }
    /* l'icone de l'app sur l'accueil, celle qui est visible (Dock, page affichee ou widget) */
    function homeIcon(id) {
      const c = $$('.ios__dock [data-open="' + id + '"] .appicon, .ios__grid [data-open="' + id + '"] .appicon', ios);
      if (id === 'aura') c.push($('.iw--aura', ios));
      return c.find(n => visibleRect(n)) || c[0] || null;
    }
    function iconRect(a) {
      const o = a.origin;
      const ic = o && (o.matches('.appicon,.ios__folder,.iw') ? o : $('.appicon,.ios__folder', o));
      return visibleRect(ic) || visibleRect(homeIcon(a.id));
    }

    /* ---------- feuilles : position en transformation, origine en haut a gauche ---------- */
    const T = (x, y, s) => 'translate3d(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px,0) scale(' + s.toFixed(4) + ')';
    const FULL = { transform: T(0, 0, 1), clipPath: 'inset(0px 0px 0px 0px round 0px)' };
    /* l'app reduite a son icone : un carre arrondi a la place de l'icone */
    function atIcon(r) {
      const w = W(), h = H(), side = Math.min(w, h), s = r.width / side;
      const ix = (w - side) / 2, iy = (h - side) / 2;
      return {
        transform: T(r.left + r.width / 2 - w * s / 2, r.top + r.height / 2 - h * s / 2, s),
        clipPath: 'inset(' + iy.toFixed(1) + 'px ' + ix.toFixed(1) + 'px ' + iy.toFixed(1) + 'px ' + ix.toFixed(1) + 'px round ' + (r.width * .23 / s).toFixed(1) + 'px)'
      };
    }
    function resetSheet(a) {
      a.el.classList.remove('is-card', 'is-move');
      a.el.style.transform = ''; a.el.style.clipPath = ''; a.el.style.borderRadius = ''; a.el.style.opacity = ''; a.el.style.zIndex = '';
    }
    function makeSheet(id) {
      const el = sheetTpl.content.firstElementChild.cloneNode(true);
      el.dataset.app = id;
      el.setAttribute('aria-label', O.apps[id] || id);
      $('[data-sheet-title]', el).textContent = O.apps[id] || id;
      const bodyEl = $('[data-sheet-body]', el);
      bodyEl.appendChild(doc.getElementById('tpl-' + id).content.cloneNode(true));
      el.hidden = true;
      sheetsBox.appendChild(el);
      const a = { id, el, body: bodyEl, api: null, origin: null, t: 0 };
      $('[data-sheet-close]', el).addEventListener('click', () => home());
      $('[data-sheet-home]', el).addEventListener('click', () => home());
      $('[data-sheet-home]', el).addEventListener('pointerdown', e => dragApp(e, a));
      el.addEventListener('keydown', e => {
        if (e.key !== 'Tab') return;
        const f = $$('a[href],button:not([disabled]),input:not([type="hidden"]),textarea,select,[tabindex]:not([tabindex="-1"])', el).filter(x => x.offsetParent !== null);
        if (!f.length) return;
        if (e.shiftKey && doc.activeElement === f[0]) { e.preventDefault(); f[f.length - 1].focus(); }
        else if (!e.shiftKey && doc.activeElement === f[f.length - 1]) { e.preventDefault(); f[0].focus(); }
      });
      return a;
    }
    function kill(a) {
      run.delete(a.id);
      if (a.api && a.api.destroy) { try { a.api.destroy(); } catch (e) {} }
      a.el.remove();
      if (cur === a) cur = null;
    }
    function push() {
      try {
        if (pushed) history.replaceState({ osApp: 1 }, '');
        else { history.pushState({ osApp: 1 }, ''); pushed = true; }
      } catch (e) {}
    }
    function unpush() { if (pushed) { pushed = false; skipPop = true; try { history.back(); } catch (e) { skipPop = false; } } }

    /* ---------- ouvrir une app ---------- */
    function openApp(id, opts = {}) {
      if (!doc.getElementById('tpl-' + id)) return;
      if (mode === 'spot') closeSpot(true);
      let a = run.get(id);
      const fresh = !a;
      if (!a) {
        if (run.size >= MAX_RUN) kill(Array.from(run.values()).sort((x, y) => x.t - y.t)[0]);
        a = makeSheet(id);
        run.set(id, a);
      }
      if (opts.origin) a.origin = opts.origin;
      if (mode === 'sw') { pick(a); } else show(a);
      hideOverlay(false);    /* apres show : l'app part de l'icone du dossier encore visible */
      if (fresh) { const init = APPS[id].init; a.api = init ? (init(a.body, opts, null) || null) : null; }
      else if (a.api && a.api.args) a.api.args(opts);
    }
    function show(a) {
      const prev = cur && cur !== a ? cur : null;
      cur = a; mode = 'app'; a.t = Date.now();
      resetSheet(a);
      a.el.hidden = false;
      sheetsBox.appendChild(a.el);              /* au premier plan */
      setHomeInert(true);
      ios.classList.add('is-app');
      const r = iconRect(a), fromIcon = r && a.origin && a.origin.closest && a.origin.closest('.ios__app,.iw,.spot__apps');
      if (reduce) a.el.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 160 });
      else if (fromIcon || (!prev && r)) {
        const f = atIcon(r);
        a.el.animate([{ transform: f.transform, clipPath: f.clipPath, opacity: 0 }, { opacity: 1, offset: .18 }, { transform: FULL.transform, clipPath: FULL.clipPath, opacity: 1 }], { duration: 500, easing: ease });
      } else if (prev) {
        /* d'une app a une autre : la nouvelle arrive par la droite, l'ancienne recule */
        a.el.animate([{ transform: T(W(), 0, 1) }, { transform: T(0, 0, 1) }], { duration: 420, easing: ease });
        prev.el.animate([{ transform: T(0, 0, 1), opacity: 1 }, { transform: T(-W() * .28, 0, 1), opacity: .6 }], { duration: 420, easing: ease });
      } else a.el.animate([{ transform: T(W() * .04, H() * .04, .92), opacity: 0 }, { transform: T(0, 0, 1), opacity: 1 }], { duration: 320, easing: ease });
      if (prev) setTimeout(() => { if (cur !== prev && mode !== 'sw') prev.el.hidden = true; }, 430);
      push();
      const b = $('[data-sheet-close]', a.el);
      if (b && !a.el.contains(doc.activeElement)) b.focus({ preventScroll: true });
    }

    /* ---------- revenir a l'accueil (l'app reste ouverte) ---------- */
    function home(fromTransform) {
      if (mode === 'sw') { closeSwitcher(); return; }
      if (mode === 'spot') { closeSpot(); return; }
      const a = cur;
      unpush();
      cur = null; mode = 'home';
      setHomeInert(false);
      ios.classList.remove('is-app');
      if (!a) return;
      const r = iconRect(a), el = a.el;
      const from = fromTransform || { transform: T(0, 0, 1), clipPath: FULL.clipPath };
      let anim;
      if (reduce) anim = el.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 160 });
      else if (r) {
        const f = atIcon(r);
        anim = el.animate([{ transform: from.transform, clipPath: from.clipPath || FULL.clipPath, opacity: 1 }, { opacity: 1, offset: .72 },
          { transform: f.transform, clipPath: f.clipPath, opacity: 0 }], { duration: 440, easing: ease });
      } else anim = el.animate([{ transform: from.transform, opacity: 1 }, { transform: T(W() * .08, H() * .1, .84), opacity: 0 }], { duration: 300, easing: ease });
      el.style.pointerEvents = 'none';
      anim.onfinish = () => { el.style.pointerEvents = ''; if (cur !== a && mode !== 'sw') { el.hidden = true; resetSheet(a); } };
      const o = a.origin && doc.contains(a.origin) ? a.origin.closest('.ios__pages button,.ios__dock button') : null;
      if (o) o.focus({ preventScroll: true });
    }

    /* ---------- barre du bas d'une app ---------- */
    function dragApp(e, a) {
      if (mode !== 'app' || cur !== a) return;
      e.preventDefault();
      const s = track(e), handle = e.currentTarget, w = W(), h = H(), el = a.el;
      handle.setPointerCapture(e.pointerId);
      let axis = '', p = 0, dx = 0, dy = 0, armed = false, stillT = 0, other = null, raf = 0;
      /* le doigt s'arrete en chemin : le selecteur s'arme. Un doigt immobile n'envoie plus
         d'evenement, d'ou la minuterie plutot qu'une mesure dans pointermove. */
      const arm = () => {
        stillT = 0;
        if (armed || axis !== 'y') return;
        armed = true;
        swEl.style.opacity = '1';
        if (navigator.vibrate) { try { navigator.vibrate(8); } catch (err) {} }
      };
      const frame = () => {
        raf = 0;
        if (axis === 'y') {
          const k = 1 - .5 * p;
          el.style.transform = T((w - w * k) / 2 + dx * .7, (h - h * k) * .5 + dy * .55, k);
          el.style.borderRadius = Math.min(40, p * 160) / k + 'px';
          swEl.style.opacity = String(Math.min(1, p * 3));
        } else if (axis === 'x') {
          el.style.transform = T(dx, 0, 1);
          if (other) other.el.style.transform = T(dx - w - 12, 0, 1);
        }
      };
      const move = ev => {
        s.push(ev);
        dx = ev.clientX - s.x0; dy = ev.clientY - s.y0;
        if (!axis) {
          if (Math.abs(dy) > 8 && Math.abs(dy) > Math.abs(dx) && dy < 0) {
            axis = 'y'; swallow();
            el.classList.add('is-move');
            swEl.hidden = false; swEl.style.opacity = '0';
            swEmpty.hidden = true;
          } else if (Math.abs(dx) > 10 && Math.abs(dx) > Math.abs(dy)) {
            axis = 'x'; swallow();
            other = Array.from(run.values()).filter(x => x !== a).sort((x, y) => y.t - x.t)[0] || null;
            if (other) { other.el.hidden = false; resetSheet(other); other.el.style.transform = T(-w - 12, 0, 1); sheetsBox.insertBefore(other.el, el); }
          } else return;
        }
        if (axis === 'y') {
          dy = Math.min(0, dy);
          p = clamp(-dy / (h * .55), 0, 1);
          /* on tire puis on s'arrete : le selecteur d'apps s'arme ; un nouvel elan vers le haut le desarme */
          const v = s.vel(ev.timeStamp), sp = Math.hypot(v[0], v[1]);
          if (sp < .18 && p > .08) { if (!stillT) stillT = setTimeout(arm, 130); }
          else { clearTimeout(stillT); stillT = 0; if (armed && v[1] < -1.1) armed = false; }
        } else {
          if (!other && dx > 0) dx = dx * .25;   /* rien avant : le geste resiste */
          if (dx < 0) dx = dx * .25;
        }
        if (!raf) raf = requestAnimationFrame(frame);
      };
      const up = ev => {
        handle.removeEventListener('pointermove', move);
        handle.removeEventListener('pointerup', up);
        handle.removeEventListener('pointercancel', up);
        clearTimeout(stillT);
        cancelAnimationFrame(raf); frame();
        const [vx, vy] = s.vel(ev.timeStamp), cancel = ev.type === 'pointercancel';
        if (axis === 'y') {
          const curT = { transform: el.style.transform, clipPath: FULL.clipPath };
          el.style.borderRadius = '';
          /* coup rapide vers le haut : accueil ; geste pose ou arret en chemin : apps ouvertes */
          const flick = vy < -.8 && !armed;
          if (armed || (!cancel && !flick && p > .2)) openSwitcher(a);
          else if (!cancel && (p > .06 || vy < -.4)) { swEl.animate([{ opacity: swEl.style.opacity }, { opacity: 0 }], { duration: 200 }).onfinish = () => { if (mode !== 'sw') swEl.hidden = true; }; home(curT); }
          else {
            el.animate([{ transform: el.style.transform }, { transform: T(0, 0, 1) }], { duration: 320, easing: ease }).onfinish = () => resetSheet(a);
            el.style.transform = T(0, 0, 1);
            swEl.hidden = true;
          }
        } else if (axis === 'x') {
          const go = other && (dx > w * .3 || vx > .45);
          const to = go ? w + 12 : 0;
          el.animate([{ transform: el.style.transform }, { transform: T(to, 0, 1) }], { duration: 360, easing: ease });
          el.style.transform = T(to, 0, 1);
          if (other) {
            const o = other, oTo = go ? 0 : -w - 12;
            o.el.animate([{ transform: o.el.style.transform }, { transform: T(oTo, 0, 1) }], { duration: 360, easing: ease }).onfinish = () => {
              if (go) { el.hidden = true; resetSheet(a); resetSheet(o); sheetsBox.appendChild(o.el); }
              else { o.el.hidden = true; resetSheet(o); resetSheet(a); }
            };
            o.el.style.transform = T(oTo, 0, 1);
            if (go) { cur = o; o.t = Date.now(); push(); const b = $('[data-sheet-close]', o.el); if (b) b.focus({ preventScroll: true }); }
          } else setTimeout(() => resetSheet(a), 370);
        }
      };
      handle.addEventListener('pointermove', move);
      handle.addEventListener('pointerup', up);
      handle.addEventListener('pointercancel', up);
    }

    /* ---------- selecteur d'apps ---------- */
    let deck = [], pos = 0, swRaf = 0, cardDy = new Map(), labels = new Map();
    const geo = () => {
      const w = W(), h = H(), land = w > h, s = land ? .5 : .64;
      const cw = w * s, ch = h * s;
      return { w, h, s, cw, ch, gap: cw * .86, y: (h - ch) / 2 + (land ? 18 : 24), x: (w - cw) / 2 };
    };
    function cardT(i, g) { return T(g.x + (i - pos) * g.gap, g.y + (cardDy.get(deck[i]) || 0), g.s); }
    function layout() {
      const g = geo();
      deck.forEach((a, i) => {
        const tr = cardT(i, g), dy = cardDy.get(a) || 0;
        a.el.style.transform = tr;
        a.el.style.zIndex = String(i + 1);
        a.el.style.opacity = dy < 0 ? String(clamp(1 + dy / (g.h * .6), 0, 1)) : '';
        const L = labels.get(a);
        if (L) {
          const x = g.x + (i - pos) * g.gap, vis = Math.abs(i - pos) < 2.2 ? '1' : '0';
          L.lab.style.transform = 'translate3d(' + (x + 2).toFixed(1) + 'px,' + (g.y - 40 + dy).toFixed(1) + 'px,0)';
          L.x.style.transform = 'translate3d(' + (x + g.cw - 32).toFixed(1) + 'px,' + (g.y - 42 + dy).toFixed(1) + 'px,0)';
          L.card.style.transform = 'translate3d(' + x.toFixed(1) + 'px,' + (g.y + dy).toFixed(1) + 'px,0)';
          L.card.style.width = g.cw.toFixed(1) + 'px'; L.card.style.height = g.ch.toFixed(1) + 'px';
          L.lab.style.opacity = vis; L.x.style.opacity = vis;
          L.lab.style.zIndex = L.x.style.zIndex = L.card.style.zIndex = String(i + 1);
        }
      });
    }
    function buildLabels() {
      swTop.querySelectorAll('.sw__lab,.sw__x,.sw__card').forEach(n => n.remove());
      labels = new Map();
      deck.forEach(a => {
        const name = O.apps[a.id] || a.id;
        const card = doc.createElement('button');
        card.type = 'button'; card.className = 'sw__card'; card.setAttribute('aria-label', name);
        card.addEventListener('click', e => { if (!e.detail) pick(a); });   /* clavier ; le toucher passe par pointerup */
        const lab = doc.createElement('div');
        lab.className = 'sw__lab'; lab.setAttribute('aria-hidden', 'true');
        lab.innerHTML = iconHtml(a.id) + '<span>' + esc(O.short[a.id] || name) + '</span>';
        const x = doc.createElement('button');
        x.type = 'button'; x.className = 'sw__x'; x.setAttribute('aria-label', fmt(O.sw_close, name)); x.innerHTML = svg('x');
        x.addEventListener('click', e => { e.stopPropagation(); fling(a); });
        swTop.append(card, lab, x);
        labels.set(a, { lab, x, card });
      });
    }
    /* ressort critique (sans rebond) vers une position, en partant de la vitesse du doigt */
    function springPos(target, v0) {
      cancelAnimationFrame(swRaf);
      let v = v0 || 0, last = performance.now();
      const w = 2 * Math.PI / 380;      /* reponse 0,38 s */
      const stepF = now => {
        let dt = Math.min(32, now - last); last = now;
        while (dt > 0) { const h = Math.min(4, dt); const acc = -w * w * (pos - target) - 2 * w * v; v += acc * h; pos += v * h; dt -= h; }
        if (Math.abs(pos - target) < .0005 && Math.abs(v) < .00005) { pos = target; layout(); swRaf = 0; return; }
        layout();
        swRaf = requestAnimationFrame(stepF);
      };
      swRaf = requestAnimationFrame(stepF);
    }
    function openSwitcher(fromApp) {
      if (mode === 'spot') closeSpot(true);
      hideOverlay(false);
      mode = 'sw';
      setHomeInert(true);
      ios.classList.add('is-app');
      deck = Array.from(run.values()).sort((x, y) => x.t - y.t);
      cardDy = new Map();
      pos = Math.max(0, deck.length - 1);
      swEl.hidden = false; swTop.hidden = false;
      swEmpty.hidden = deck.length > 0;
      const swFrom = parseFloat(swEl.style.opacity || '0');
      swEl.style.opacity = '';
      if (!reduce) swEl.animate([{ opacity: fromApp ? swFrom : 0 }, { opacity: 1 }], { duration: 260, easing: 'ease-out' });
      const g = geo();
      const starts = new Map(deck.map(a => [a, a.el.hidden ? null : a.el.style.transform || T(0, 0, 1)]));
      deck.forEach(a => { a.el.hidden = false; a.el.classList.remove('is-move'); a.el.classList.add('is-card'); a.el.style.borderRadius = (22 / g.s).toFixed(1) + 'px'; a.el.style.clipPath = ''; });
      buildLabels();
      layout();
      if (!reduce) deck.forEach((a, i) => {
        const st = starts.get(a), to = a.el.style.transform;
        if (st) a.el.animate([{ transform: st, borderRadius: a === fromApp ? '40px' : '0px' }, { transform: to, borderRadius: a.el.style.borderRadius }], { duration: 420, easing: ease });
        else a.el.animate([{ transform: T(g.x + (i - pos) * g.gap - g.w * .3, g.y + 20, g.s), opacity: 0 }, { transform: to, opacity: 1 }], { duration: 420, easing: ease });
        const L = labels.get(a);
        if (L) [L.lab, L.x].forEach(n => n.animate([{ opacity: 0 }, { opacity: n.style.opacity }], { duration: 300, delay: 120, fill: 'backwards' }));
      });
      cur = null;
      push();
      const L = deck.length ? labels.get(deck[deck.length - 1]) : null;
      swTop.tabIndex = -1;
      (L ? L.card : swTop).focus({ preventScroll: true });
    }
    function pick(a) {
      if (mode !== 'sw') { show(a); return; }
      cancelAnimationFrame(swRaf); swRaf = 0;
      const g = geo(), others = deck.filter(x => x !== a);
      swTop.hidden = true;
      swEl.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 300 }).onfinish = () => { if (mode !== 'sw') swEl.hidden = true; };
      const from = a.el.style.transform || T(g.x, g.y, g.s), fromR = a.el.style.borderRadius;
      resetSheet(a);
      a.el.hidden = false;
      sheetsBox.appendChild(a.el);
      if (!reduce) a.el.animate([{ transform: from, borderRadius: fromR }, { transform: T(0, 0, 1), borderRadius: '0px' }], { duration: 420, easing: ease });
      others.forEach(o => {
        const f = o.el.style.transform;
        if (!reduce) o.el.animate([{ transform: f, opacity: 1 }, { transform: f, opacity: 0 }], { duration: 260 }).onfinish = () => { if (cur !== o) { o.el.hidden = true; resetSheet(o); } };
        else { o.el.hidden = true; resetSheet(o); }
      });
      deck = [];
      cur = a; mode = 'app'; a.t = Date.now();
      setHomeInert(true);
      push();
      const b = $('[data-sheet-close]', a.el);
      if (b) b.focus({ preventScroll: true });
    }
    function closeSwitcher() {
      if (mode !== 'sw') return;
      cancelAnimationFrame(swRaf); swRaf = 0;
      unpush();
      mode = 'home'; cur = null;
      setHomeInert(false);
      ios.classList.remove('is-app');
      swTop.hidden = true;
      const g = geo();
      swEl.animate([{ opacity: 1 }, { opacity: 0 }], { duration: reduce ? 120 : 280 }).onfinish = () => { if (mode !== 'sw') swEl.hidden = true; };
      deck.forEach((a, i) => {
        const f = a.el.style.transform, r = iconRect(a);
        const to = r && Math.abs(i - pos) < .5 ? atIcon(r).transform : T(g.x + (i - pos) * g.gap, g.y + g.h * .12, g.s * .9);
        const fin = () => { if (mode !== 'sw' && cur !== a) { a.el.hidden = true; resetSheet(a); } };
        if (reduce) fin();
        else a.el.animate([{ transform: f, opacity: 1 }, { transform: to, opacity: 0 }], { duration: 340, easing: ease }).onfinish = fin;
      });
      deck = [];
    }
    /* jeter une carte vers le haut : l'app se ferme */
    function fling(a, vy) {
      const i = deck.indexOf(a);
      if (i < 0) return;
      const g = geo(), f = a.el.style.transform, L = labels.get(a);
      const to = T(g.x + (i - pos) * g.gap, -g.ch - 40, g.s);
      const done = () => {
        kill(a);
        if (L) { L.lab.remove(); L.x.remove(); L.card.remove(); }
        labels.delete(a);
        cardDy.delete(a);
        deck.splice(deck.indexOf(a), 1);
        if (!deck.length) { swEmpty.hidden = false; setTimeout(() => { if (mode === 'sw' && !deck.length) closeSwitcher(); }, 450); return; }
        const parts = c => { const l = labels.get(c); return [c.el].concat(l ? [l.lab, l.x] : []); };
        const before = new Map();
        deck.forEach(c => parts(c).forEach(n => before.set(n, n.style.transform)));
        cancelAnimationFrame(swRaf); swRaf = 0;
        pos = clamp(Math.round(pos > i ? pos - 1 : pos), 0, deck.length - 1);
        layout();
        if (!reduce) before.forEach((f, n) => { if (f && f !== n.style.transform) n.animate([{ transform: f }, { transform: n.style.transform }], { duration: 340, easing: ease }); });
        const n = labels.get(deck[Math.round(pos)]);
        if (n) n.card.focus({ preventScroll: true });
      };
      if (reduce) { done(); return; }
      a.el.animate([{ transform: f, opacity: a.el.style.opacity || 1 }, { transform: to, opacity: 0 }], { duration: clamp(260 / Math.max(.6, -(vy || 0) * 1.4), 160, 300), easing: 'cubic-bezier(.3,.6,.5,1)' }).onfinish = done;
      a.el.style.transform = to;
      if (L) [L.lab, L.x].forEach(n => { n.style.opacity = '0'; });
    }
    /* gestes dans le selecteur : defiler les cartes, en jeter une */
    swTop.addEventListener('pointerdown', e => {
      if (mode !== 'sw' || e.button > 0 || e.target.closest('.sw__x')) return;
      const s = track(e), g = geo(), pos0 = pos;
      let axis = '', target = null, raf = 0;
      cancelAnimationFrame(swRaf); swRaf = 0;
      const hit = () => { for (let i = deck.length - 1; i >= 0; i--) { const x = g.x + (i - pos) * g.gap; if (s.x0 >= x && s.x0 <= x + g.cw && s.y0 >= g.y && s.y0 <= g.y + g.ch) return deck[i]; } return null; };
      const move = ev => {
        s.push(ev);
        const dx = ev.clientX - s.x0, dy = ev.clientY - s.y0;
        if (!axis) {
          if (Math.hypot(dx, dy) < 8) return;
          swallow();
          target = hit();
          axis = (Math.abs(dy) > Math.abs(dx) && dy < 0 && target) ? 'y' : 'x';
          swTop.setPointerCapture(e.pointerId);
        }
        if (axis === 'x') {
          let p = pos0 - dx / g.gap;
          const max = deck.length - 1;
          if (p < 0) p = -(1 - 1 / (1 - p * .55)) / .55 * .5;
          else if (p > max) p = max + (1 - 1 / (1 + (p - max) * .55)) / .55 * .5;
          pos = p;
        } else cardDy.set(target, Math.min(0, dy) + Math.max(0, dy) * .2);
        if (!raf) raf = requestAnimationFrame(() => { raf = 0; layout(); });
      };
      const up = ev => {
        swTop.removeEventListener('pointermove', move);
        swTop.removeEventListener('pointerup', up);
        swTop.removeEventListener('pointercancel', up);
        cancelAnimationFrame(raf);
        if (!axis) {
          /* simple toucher : une carte rouvre son app, le vide ramene a l'accueil */
          if (ev.type !== 'pointerup') return;
          swallow();
          const t = hit();
          if (t) pick(t); else closeSwitcher();
          return;
        }
        const [vx, vy] = s.vel(ev.timeStamp);
        if (axis === 'x') {
          const proj = pos - (vx * 200) / g.gap;    /* ou le geste mene, puis la carte la plus proche */
          springPos(clamp(Math.round(proj), 0, Math.max(0, deck.length - 1)), -vx / g.gap);
        } else {
          const dy = cardDy.get(target) || 0;
          if (dy < -g.ch * .28 || vy < -.5) { cardDy.set(target, 0); fling(target, vy); }
          else { cardDy.set(target, 0); const f = target.el.style.transform; layout(); target.el.animate([{ transform: f }, { transform: target.el.style.transform }], { duration: 300, easing: ease }); }
        }
      };
      swTop.addEventListener('pointermove', move);
      swTop.addEventListener('pointerup', up);
      swTop.addEventListener('pointercancel', up);
    });
    swTop.addEventListener('keydown', e => {
      if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return;
      e.preventDefault();
      springPos(clamp(Math.round(pos) + (e.key === 'ArrowRight' ? 1 : -1), 0, Math.max(0, deck.length - 1)), 0);
      const L = labels.get(deck[clamp(Math.round(pos) + (e.key === 'ArrowRight' ? 1 : -1), 0, deck.length - 1)]);
      if (L) L.card.focus({ preventScroll: true });
    });

    /* ---------- recherche ---------- */
    const SPOT_Y = -46;
    function spotSet(p) {
      spot.style.opacity = String(p);
      spotPanel.style.transform = 'translate3d(0,' + ((1 - p) * SPOT_Y).toFixed(1) + 'px,0)';
    }
    function spotTween(to, done) {
      const from = parseFloat(spot.style.opacity || '0');
      spotSet(to);
      if (reduce) { if (done) done(); return; }
      const d = 140 + 240 * Math.abs(to - from);
      spot.animate([{ opacity: from }, { opacity: to }], { duration: d, easing: ease });
      spotPanel.animate([{ transform: 'translate3d(0,' + ((1 - from) * SPOT_Y) + 'px,0)' }, { transform: spotPanel.style.transform }], { duration: d, easing: ease }).onfinish = () => { if (done) done(); };
    }
    function openSpot() {
      if (mode === 'spot') { spotQ.focus(); return; }
      hideOverlay(false);
      mode = 'spot';
      setHomeInert(true);
      spot.hidden = false;
      if (spotQ.value) { spotQ.value = ''; }
      renderSpot('');
      spotTween(1);
      spotQ.focus({ preventScroll: true });      /* dans le geste : le clavier s'ouvre aussi sur iPhone */
      push();
    }
    function closeSpot(instant) {
      if (mode !== 'spot') return;
      mode = 'home';
      spotQ.blur();
      setHomeInert(false);
      if (!instant) unpush();   /* sinon l'app ouverte depuis la recherche reprend son entree d'historique */
      const fin = () => { if (mode !== 'spot') { spot.hidden = true; spotSet(0); } };
      if (instant) { spot.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 160 }).onfinish = fin; spot.style.opacity = '0'; }
      else spotTween(0, fin);
    }
    const appIds = () => Object.keys(APPS).filter(id => id !== 'about').concat(['dash', 'classic']);
    function appTile(id) {
      const name = O.short[id] || O.apps[id] || id;
      const inner = iconHtml(id) + '<span class="ios__name">' + esc(name) + '</span>';
      if (id === 'dash') return '<li><a class="ios__app" href="' + esc(D.login) + '">' + inner + '</a></li>';
      if (id === 'classic') return '<li><a class="ios__app" href="' + esc(D.classic) + '">' + inner + '</a></li>';
      return '<li><button type="button" class="ios__app" data-spot-app="' + esc(id) + '">' + inner + '</button></li>';
    }
    function projRow(p) {
      return '<li><button type="button" class="spot__row" data-spot-proj="' + esc(p.s) + '"><span class="appicon" style="--cc:' + D.colors[p.c] + '" aria-hidden="true">'
        + (p.th ? '<img src="' + esc(p.th) + '" alt="" loading="lazy" decoding="async">' : svg('folder')) + '</span>'
        + '<span><strong>' + esc(p.t) + '</strong><small>' + esc(kindLabel(p)) + ' · ' + esc(p.p) + '</small></span></button></li>';
    }
    function renderSpot(q) {
      const f = norm(q.trim());
      let html = '';
      if (!f) {
        html = '<h2 class="spot__h">' + esc(O.spot_apps) + '</h2><ul class="spot__apps">' + ['projets', 'moi', 'parcours', 'contact', 'skills', 'cyber', 'aura', 'wish'].map(appTile).join('') + '</ul>'
          + '<h2 class="spot__h">' + esc(O.spot_projects) + '</h2><ul class="spot__list">' + D.projects.slice(0, 6).map(projRow).join('') + '</ul>';
      } else {
        const A = appIds().filter(id => norm((O.apps[id] || '') + ' ' + (O.short[id] || '') + ' ' + id).includes(f));
        const Pj = D.projects.filter(p => norm(p.t + ' ' + p.d + ' ' + p.st + ' ' + p.s).includes(f)).slice(0, 14);
        if (A.length) html += '<h2 class="spot__h">' + esc(O.spot_apps) + '</h2><ul class="spot__apps">' + A.slice(0, 8).map(appTile).join('') + '</ul>';
        if (Pj.length) html += '<h2 class="spot__h">' + esc(O.spot_projects) + '</h2><ul class="spot__list">' + Pj.map(projRow).join('') + '</ul>';
        if (!html) html = '<p class="spot__none">' + esc(O.spot_none) + '</p>';
      }
      spotRes.innerHTML = html;
    }
    spotQ.addEventListener('input', () => renderSpot(spotQ.value));
    spotQ.addEventListener('keydown', e => {
      if (e.key !== 'Enter') return;
      e.preventDefault();
      const first = spotRes.querySelector('[data-spot-app],[data-spot-proj],a.ios__app');
      if (first) first.click();
    });
    spot.addEventListener('click', e => {
      if (e.target.closest('[data-spot-close]')) { home(); return; }
      const ap = e.target.closest('[data-spot-app]'), pr = e.target.closest('[data-spot-proj]');
      if (ap) { e.preventDefault(); closeSpot(true); openApp(ap.dataset.spotApp, { origin: homeIcon(ap.dataset.spotApp) }); }
      else if (pr) { e.preventDefault(); closeSpot(true); openApp('projets', { project: pr.dataset.spotProj, origin: homeIcon('projets') }); }
    });
    /* glisser vers le haut sur la recherche la referme */
    spot.addEventListener('pointerdown', e => {
      if (mode !== 'spot' || e.target.closest('input,.spot__res')) return;
      const s = track(e);
      const up = ev => {
        spot.removeEventListener('pointerup', up);
        spot.removeEventListener('pointercancel', up);
        spot.removeEventListener('pointermove', s.push);
        const dy = ev.clientY - s.y0, [, vy] = s.vel(ev.timeStamp);
        if (ev.type === 'pointerup' && (dy < -40 || vy < -.5)) { swallow(); home(); }
      };
      spot.addEventListener('pointerup', up);
      spot.addEventListener('pointercancel', up);
      spot.addEventListener('pointermove', s.push);
    });

    /* ---------- gestes sur l'accueil ---------- */
    ios.addEventListener('pointerdown', e => {
      if (mode !== 'home' || overlay || e.button > 0) return;
      if (e.target.closest('.sheet,.spot,.folder,.sw-top,.sw')) return;
      const s = track(e), h = H();
      const fromEdge = !!e.target.closest('[data-ios-edge]') || e.clientY > h - 28;
      let axis = '', p = 0, raf = 0;
      const move = ev => {
        s.push(ev);
        const dx = ev.clientX - s.x0, dy = ev.clientY - s.y0;
        if (!axis) {
          if (fromEdge && dy < -10 && Math.abs(dy) > Math.abs(dx)) { axis = 'up'; swallow(); ios.setPointerCapture(e.pointerId); swEl.hidden = false; swEmpty.hidden = true; swEl.style.opacity = '0'; }
          else if (!fromEdge && dy > 10 && Math.abs(dy) > Math.abs(dx) * 1.2) { axis = 'down'; swallow(); ios.setPointerCapture(e.pointerId); spot.hidden = false; renderSpot(''); spotQ.value = ''; spotSet(0); }
          else if (Math.abs(dx) > 10) { cleanup(); return; }
          else return;
        }
        p = axis === 'down' ? clamp(dy / 150, 0, 1) : clamp(-dy / 180, 0, 1);
        if (!raf) raf = requestAnimationFrame(() => { raf = 0; if (axis === 'down') spotSet(p); else swEl.style.opacity = String(p); });
      };
      const cleanup = () => {
        ios.removeEventListener('pointermove', move);
        ios.removeEventListener('pointerup', up);
        ios.removeEventListener('pointercancel', cancel);
        cancelAnimationFrame(raf);
      };
      const up = ev => {
        cleanup();
        if (!axis) return;
        const [, vy] = s.vel(ev.timeStamp);
        if (axis === 'down') {
          if (p > .35 || vy > .45) { mode = 'spot'; setHomeInert(true); spotTween(1); spotQ.focus({ preventScroll: true }); push(); }
          else spotTween(0, () => { if (mode !== 'spot') spot.hidden = true; });
        } else if (p > .25 || vy < -.4) openSwitcher(null);
        else swEl.animate([{ opacity: swEl.style.opacity }, { opacity: 0 }], { duration: 180 }).onfinish = () => { if (mode !== 'sw') { swEl.hidden = true; swEl.style.opacity = ''; } };
      };
      const cancel = () => {
        cleanup();
        if (axis === 'down') { spot.hidden = true; spotSet(0); }
        if (axis === 'up') { swEl.hidden = true; swEl.style.opacity = ''; }
      };
      ios.addEventListener('pointermove', move);
      ios.addEventListener('pointerup', up);
      ios.addEventListener('pointercancel', cancel);
    });

    addEventListener('popstate', () => {
      if (skipPop) { skipPop = false; return; }
      pushed = false;
      if (mode === 'app') home();
      else if (mode === 'sw') closeSwitcher();
      else if (mode === 'spot') closeSpot();
    });
    addEventListener('resize', () => { if (mode === 'sw') layout(); });

    return {
      open: openApp,
      running: id => run.has(id),
      quit(id) { const a = run.get(id); if (a && cur !== a && mode !== 'sw') kill(a); },
      home: () => home(),
      spot: openSpot,
      switcher: () => { if (mode === 'sw') closeSwitcher(); else { if (cur) { const a = cur; cur = null; openSwitcher(a); } else openSwitcher(null); } },
      escape() {
        if (overlay) { hideOverlay(); return true; }
        if (mode === 'spot' || mode === 'sw') { home(); return true; }
        if (mode === 'app') {
          if (cur && cur.api && cur.api.escape && cur.api.escape()) return true;
          home();
          return true;
        }
        return false;
      }
    };
  }

  /* ------------------------------------------------------------------
     Delegation : ouvrir une app, un projet, une action de menu
     ------------------------------------------------------------------ */
  function act(a) {
    if (a === 'theme') toggleTheme();
    else if (a === 'close') close(front);
    else if (a === 'close-all') Array.from(wins.values()).forEach(close);
    else if (a === 'min') minimize(front);
    else if (a === 'zoom') zoom(front);
  }
  doc.addEventListener('click', e => {
    const t = e.target.closest('[data-open],[data-open-project],[data-act],[data-focus-win],[data-folder],[data-menu-lang],[data-ios-search],[data-ios-edge]');
    if (!t) return;
    e.preventDefault();
    if (t.dataset.open) open(t.dataset.open, { origin: t });
    else if (t.dataset.openProject) open('projets', { project: t.dataset.openProject, origin: t });
    else if (t.dataset.act) act(t.dataset.act);
    else if (t.dataset.focusWin) { const w = wins.get(t.dataset.focusWin); if (w) { if (w.min) restore(w); focusWin(w); w.el.focus({ preventScroll: true }); } }
    else if (t.hasAttribute('data-folder')) openFolder(t.dataset.folder, t);
    else if (t.hasAttribute('data-menu-lang')) showOverlay($('[data-lang-view]'), t);
    else if (t.hasAttribute('data-ios-search')) phone.spot();
    else if (t.hasAttribute('data-ios-edge')) phone.switcher();
    closeMenu();
  });
  doc.addEventListener('keydown', e => {
    if (e.key !== 'Escape' || e.defaultPrevented || openMenu) return;
    if (isMobile()) { if (phone.escape()) e.preventDefault(); return; }
    if (overlay) { hideOverlay(); return; }
    if (!front || !front.el.contains(doc.activeElement)) return;
    if (front.api && front.api.escape && front.api.escape()) return;
    if (/^(INPUT|TEXTAREA|SELECT)$/.test(doc.activeElement.tagName) && doc.activeElement.value) return;
    close(front);
  });

  /* ------------------------------------------------------------------
     Demarrage
     ------------------------------------------------------------------ */
  boot();
  clocks();
  setupDock();
  setupCtx();
  /* lien direct : /?app=cyber, /?app=projets&p=aura ; sinon, sur ordinateur, Moi et Parcours */
  const qs = new URLSearchParams(location.search), deep = qs.get('app');
  whenUp(() => {
    if (deep && APPS[deep]) open(deep, qs.get('p') ? { project: qs.get('p') } : {});
    else setTimeout(openDefaults, reduce ? 0 : 280);
  });
})();

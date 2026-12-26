/* =====================================================================
   cyber.php : recherche dans la liste, navigation entre fiches sans
   rechargement, copie du markdown, onglets mobiles et vue graphe.
   Aucune dependance : le graphe est une simulation de forces ecrite ici,
   dessinee sur un canvas 2D. Sans ce script la page reste utilisable
   (liens classiques, graphe et onglets masques par le CSS).
   ===================================================================== */
(function () {
  'use strict';

  var root = document.querySelector('[data-cy]');
  var dataEl = document.getElementById('cy-data');
  if (!root || !dataEl) return;
  var DATA;
  try { DATA = JSON.parse(dataEl.textContent); } catch (e) { return; }

  var lang = root.getAttribute('data-lang') || 'fr';
  var current = root.getAttribute('data-current') || '';
  var noteEl = root.querySelector('[data-cy-note]');
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
  var mobile = window.matchMedia('(max-width: 899px)');
  var byId = {};
  DATA.nodes.forEach(function (n) { byId[n.id] = n; });
  var graph = null;

  function urlFor(id, l) {
    var q = [];
    if (id) q.push('note=' + encodeURIComponent(id));
    if (l !== 'fr') q.push('lang=' + l);
    return 'cyber.php' + (q.length ? '?' + q.join('&') : '');
  }
  function navHeight() {
    var nav = document.querySelector('[data-nav]');
    return nav ? nav.getBoundingClientRect().height : 60;
  }

  /* ---------------- onglets du bas (mobile) ---------------- */
  var tabs = root.querySelectorAll('[data-cy-tab]');
  function setView(view, keepScroll) {
    root.setAttribute('data-view', view);
    tabs.forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-cy-tab') === view ? 'true' : 'false'); });
    if (mobile.matches && !keepScroll) window.scrollTo(0, view === "graph" ? root.offsetTop : 0);
    if (view === 'graph' && graph) graph.resize();
  }
  tabs.forEach(function (b) {
    b.addEventListener('click', function () { setView(b.getAttribute('data-cy-tab')); });
  });
  setView(root.getAttribute('data-view') || 'note', true);

  /* ---------------- liste : fiche courante et recherche ---------------- */
  var listLinks = root.querySelectorAll('.cy-side [data-note]');
  function markCurrent() {
    listLinks.forEach(function (a) {
      if (a.getAttribute('data-note') === current) {
        a.setAttribute('aria-current', 'page');
        var box = root.querySelector('.cy-side__scroll');
        if (box && box.scrollHeight > box.clientHeight) {
          var r = a.getBoundingClientRect(), b = box.getBoundingClientRect();
          if (r.top < b.top + 8 || r.bottom > b.bottom - 8) box.scrollTop += r.top - b.top - b.height / 3;
        }
      } else {
        a.removeAttribute('aria-current');
      }
    });
    /* le menu des langues doit garder la fiche ouverte */
    document.querySelectorAll('.lang__item[hreflang]').forEach(function (a) {
      var code = a.getAttribute('hreflang');
      if (DATA.langs.indexOf(code) !== -1) a.setAttribute('href', urlFor(current, code));
    });
  }

  function norm(s) {
    return s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
  }
  var search = root.querySelector('[data-cy-search]');
  var none = root.querySelector('[data-cy-none]');
  if (search) {
    var filter = function () {
      var q = norm(search.value.trim());
      var total = 0;
      root.querySelectorAll('[data-cy-group]').forEach(function (g) {
        var shown = 0;
        var groupHit = q !== '' && norm(g.querySelector('.cy-group__t a').textContent).indexOf(q) !== -1;
        g.querySelectorAll('[data-cy-item]').forEach(function (a) {
          var ok = q === '' || groupHit || norm(a.textContent + ' ' + (a.getAttribute('data-alt') || '')).indexOf(q) !== -1;
          a.parentNode.hidden = !ok;
          if (ok) shown++;
        });
        g.hidden = shown === 0;
        total += shown;
      });
      if (none) none.hidden = total !== 0;
    };
    search.addEventListener('input', filter);
    search.addEventListener('keydown', function (e) {
      if (e.key !== 'Enter') return;
      var first = root.querySelector('[data-cy-group]:not([hidden]) li:not([hidden]) [data-cy-item]');
      if (first) { e.preventDefault(); openNote(first.getAttribute('data-note'), true, ''); }
    });
  }

  /* ---------------- ouverture d'une fiche sans rechargement ---------------- */
  var loadSeq = 0;
  function openNote(id, push, hash) {
    if (!byId[id] || !noteEl || !window.fetch) { location.href = urlFor(id, lang) + (hash || ''); return; }
    var seq = ++loadSeq;
    noteEl.setAttribute('aria-busy', 'true');
    fetch(urlFor(id, lang) + '&part=1', { credentials: 'same-origin', headers: { Accept: 'application/json' } })
      .then(function (r) { if (!r.ok) throw new Error('http ' + r.status); return r.json(); })
      .then(function (d) {
        if (seq !== loadSeq) return;
        /* le fragment vient de cyber.php : tout le texte des fiches y est deja echappe */
        noteEl.innerHTML = d.html;
        noteEl.setAttribute('aria-busy', 'false');
        document.title = d.title;
        current = id;
        root.setAttribute('data-current', id);
        if (push) history.pushState({ note: id }, '', urlFor(id, lang) + (hash || ''));
        markCurrent();
        setWide(false);
        if (mobile.matches) setView('note', true);
        if (graph) graph.setCurrent(id);
        var target = hash ? document.getElementById(hash.slice(1)) : null;
        if (target) {
          target.scrollIntoView();
        } else {
          var top = mobile.matches ? 0 : noteEl.getBoundingClientRect().top + window.pageYOffset - navHeight() - 16;
          if (mobile.matches || window.pageYOffset > top) window.scrollTo(0, Math.max(0, top));
        }
        var h = document.getElementById('cy-title');
        if (h) { try { h.focus({ preventScroll: true }); } catch (e) { /* vieux navigateur */ } }
      })
      .catch(function () { location.href = urlFor(id, lang) + (hash || ''); });
  }

  root.addEventListener('click', function (e) {
    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    var a = e.target.closest ? e.target.closest('a[data-note]') : null;
    if (!a || !root.contains(a)) return;
    var id = a.getAttribute('data-note');
    if (!byId[id]) return;
    e.preventDefault();
    var i = (a.getAttribute('href') || '').indexOf('#');
    openNote(id, true, i === -1 ? '' : a.getAttribute('href').slice(i));
  });

  window.addEventListener('popstate', function () {
    var m = /[?&]note=([a-z0-9-]+)/.exec(location.search);
    var id = m ? m[1] : '';
    if (id === current) return;
    if (id && byId[id]) openNote(id, false, location.hash);
    else location.reload();
  });

  /* ---------------- traduction : lien classique, on lui donne seulement la fiche ouverte ----------------
     le serveur garde le choix en session et rend toutes les fiches, la liste et le graphe en francais */
  root.addEventListener('click', function (e) {
    var a = e.target.closest ? e.target.closest('.cy-side [data-cy-tr]') : null;
    if (a) a.setAttribute('href', 'cyber.php?' + (current ? 'note=' + encodeURIComponent(current) + '&' : '') + a.getAttribute('href').match(/fr=[01]/)[0]);
  });

  /* ---------------- copier en markdown ---------------- */
  function legacyCopy(ta) {
    var ok = false;
    try {
      ta.focus({ preventScroll: true });
      ta.select();
      ta.setSelectionRange(0, ta.value.length);
      ok = document.execCommand('copy');
    } catch (e) { ok = false; }
    return ok;
  }
  root.addEventListener('click', function (e) {
    var btn = e.target.closest ? e.target.closest('[data-cy-copy]') : null;
    if (!btn) return;
    var ta = document.getElementById('cy-md-src');
    if (!ta) return;
    var status = root.querySelector('[data-cy-copy-status]');
    var label = btn.querySelector('.cy-btn__a span');
    if (!btn._label && label) btn._label = label.textContent;
    var done = function (ok) {
      btn.classList.toggle('is-done', ok);
      btn.classList.toggle('is-fail', !ok);
      if (!ok && label) label.textContent = DATA.copyFail;
      if (status) status.textContent = ok ? DATA.copied : DATA.copyFail;
      clearTimeout(btn._t);
      btn._t = setTimeout(function () {
        btn.classList.remove('is-done', 'is-fail');
        if (label && btn._label) label.textContent = btn._label;
        if (status) status.textContent = '';
      }, 1500);
    };
    if (navigator.clipboard && navigator.clipboard.writeText && window.isSecureContext) {
      navigator.clipboard.writeText(ta.value).then(function () { done(true); }, function () {
        var ok = legacyCopy(ta);
        btn.focus();
        done(ok);
      });
    } else {
      var ok = legacyCopy(ta);
      btn.focus();
      done(ok);
    }
  });

  /* ---------------- graphe agrandi ---------------- */
  var backdrop = root.querySelector('[data-cy-backdrop]');
  var expandBtns = root.querySelectorAll('[data-cy-expand]');
  var lastOpener = null;
  function setWide(on) {
    if (mobile.matches) on = false;
    if (root.classList.contains('is-wide') === on) return;
    root.classList.toggle('is-wide', on);
    if (backdrop) backdrop.hidden = !on;
    var inPanel = null;
    expandBtns.forEach(function (b) {
      if (!b.hasAttribute('aria-pressed')) return;
      inPanel = b;
      b.setAttribute('aria-pressed', on ? 'true' : 'false');
      b.setAttribute('aria-label', b.getAttribute(on ? 'data-label-close' : 'data-label-open'));
    });
    if (graph) graph.refit();
    if (on && inPanel) inPanel.focus();
    else if (!on && lastOpener && document.contains(lastOpener) && lastOpener.offsetParent !== null) lastOpener.focus();
  }
  expandBtns.forEach(function (b) {
    b.hidden = false;
    b.addEventListener('click', function () {
      var on = !root.classList.contains('is-wide');
      if (on) lastOpener = b;
      setWide(on);
    });
  });
  if (backdrop) backdrop.addEventListener('click', function () { setWide(false); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && root.classList.contains('is-wide')) setWide(false);
  });
  var onMobileChange = function () { if (mobile.matches) setWide(false); if (graph) graph.refit(); };
  if (mobile.addEventListener) mobile.addEventListener('change', onMobileChange);
  else if (mobile.addListener) mobile.addListener(onMobileChange);

  /* =====================================================================
     Graphe : simulation de forces (repulsion entre noeuds, ressorts sur
     les liens, rappel vers le centre), dessin canvas 2D.
     ===================================================================== */
  function Graph(stage, canvas) {
    var ctx = canvas.getContext('2d');
    var W = 0, H = 0, dpr = 1;
    var k = 1, tx = 0, ty = 0;             // vue : echelle et decalage (pixels CSS)
    var userMoved = false;                 // tant que faux, le graphe reste cadre tout seul
    var alpha = 1, running = false;
    var hover = null, dragNode = null, panning = false, moved = false;
    var pointers = {}, pinch = null, last = null;
    var colors = {}, family = 'sans-serif';

    var cats = [];
    DATA.nodes.forEach(function (n) { if (cats.indexOf(n.category) === -1) cats.push(n.category); });
    var seen = {};
    var idx = {};
    var nodes = DATA.nodes.map(function (n, i) {
      var c = cats.indexOf(n.category);
      var a = (c / cats.length) * Math.PI * 2 - Math.PI / 2;
      var j = seen[n.category] = (seen[n.category] || 0) + 1;
      var hub = n.source === 'hub';
      var aa = hub ? a : a + (j % 2 ? 1 : -1) * Math.ceil(j / 2) * 0.16;
      var rr = hub ? 110 : 210 + (j % 3) * 46;
      idx[n.id] = i;
      return { id: n.id, title: n.title, source: n.source, x: Math.cos(aa) * rr, y: Math.sin(aa) * rr, vx: 0, vy: 0, deg: 0, nb: {}, r: 4 };
    });
    var LEN = { category: 64, ref: 120, mitigates: 78 };
    var STR = { category: 0.07, ref: 0.012, mitigates: 0.05 };
    var links = [];
    DATA.links.forEach(function (l) {
      var s = nodes[idx[l.source]], t = nodes[idx[l.target]];
      if (!s || !t) return;
      links.push({ s: s, t: t, type: l.type });
      s.deg++; t.deg++;
      s.nb[t.id] = true; t.nb[s.id] = true;
    });
    nodes.forEach(function (n) { n.r = n.source === 'hub' ? 8.5 : 3.2 + Math.sqrt(n.deg) * 1.5; });

    function readColors() {
      var cs = getComputedStyle(root);
      var v = function (name, fb) { var x = cs.getPropertyValue(name).trim(); return x || fb; };
      colors = { ac: v('--cy-ac', '#22D3EE'), tx: v('--cy-tx', '#f2f2f0'), tx2: v('--cy-tx2', '#a3a3a0'), bg: v('--cy-bg', '#080808') };
      family = getComputedStyle(canvas).fontFamily || 'sans-serif';
    }

    function tick() {
      var i, j, a, b, dx, dy, d2, d, f;
      for (i = 0; i < nodes.length; i++) {
        a = nodes[i];
        for (j = i + 1; j < nodes.length; j++) {
          b = nodes[j];
          dx = b.x - a.x; dy = b.y - a.y;
          d2 = dx * dx + dy * dy;
          if (d2 < 1) { dx = (i - j) * 0.5 || 0.5; dy = 0.5; d2 = dx * dx + dy * dy; }
          if (d2 > 160000) continue;
          d = Math.sqrt(d2);
          f = Math.min(1900 / d2, 6) * alpha;
          dx = dx / d * f; dy = dy / d * f;
          a.vx -= dx; a.vy -= dy; b.vx += dx; b.vy += dy;
        }
        a.vx -= a.x * 0.006 * alpha;
        a.vy -= a.y * 0.006 * alpha;
      }
      for (i = 0; i < links.length; i++) {
        a = links[i].s; b = links[i].t;
        dx = b.x - a.x; dy = b.y - a.y;
        d = Math.sqrt(dx * dx + dy * dy) || 1;
        f = (d - LEN[links[i].type]) * STR[links[i].type] * alpha;
        dx = dx / d * f; dy = dy / d * f;
        a.vx += dx; a.vy += dy; b.vx -= dx; b.vy -= dy;
      }
      for (i = 0; i < nodes.length; i++) {
        a = nodes[i];
        if (a === dragNode) { a.vx = a.vy = 0; continue; }
        a.vx *= 0.8; a.vy *= 0.8;
        a.x += a.vx; a.y += a.vy;
      }
      alpha *= 0.988;
    }

    function fit() {
      if (!W || !H) return;
      var x0 = Infinity, y0 = Infinity, x1 = -Infinity, y1 = -Infinity;
      nodes.forEach(function (n) {
        x0 = Math.min(x0, n.x - n.r); x1 = Math.max(x1, n.x + n.r);
        y0 = Math.min(y0, n.y - n.r); y1 = Math.max(y1, n.y + n.r + 14);
      });
      var pad = Math.min(48, W * 0.09);
      k = Math.min((W - pad * 2) / Math.max(1, x1 - x0), (H - pad * 2) / Math.max(1, y1 - y0), 1.8);
      tx = W / 2 - (x0 + x1) / 2 * k;
      ty = H / 2 - (y0 + y1) / 2 * k;
    }

    function draw() {
      if (!W || !H) return;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      ctx.clearRect(0, 0, W, H);
      ctx.translate(tx, ty);
      ctx.scale(k, k);
      var focus = hover || dragNode;
      var i, l, n, on;

      ctx.lineWidth = 1 / k;
      for (i = 0; i < links.length; i++) {
        l = links[i];
        on = focus && (l.s === focus || l.t === focus);
        ctx.globalAlpha = focus ? (on ? 0.9 : 0.07) : (l.type === 'category' ? 0.16 : 0.3);
        ctx.strokeStyle = on || l.type === 'mitigates' ? colors.ac : colors.tx2;
        ctx.setLineDash(l.type === 'mitigates' ? [4 / k, 3 / k] : []);
        ctx.beginPath();
        ctx.moveTo(l.s.x, l.s.y);
        ctx.lineTo(l.t.x, l.t.y);
        ctx.stroke();
      }
      ctx.setLineDash([]);

      for (i = 0; i < nodes.length; i++) {
        n = nodes[i];
        on = !focus || n === focus || focus.nb[n.id];
        ctx.globalAlpha = on ? 1 : 0.16;
        ctx.beginPath();
        ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
        if (n.source === 'hub') {
          ctx.fillStyle = colors.bg;
          ctx.fill();
          ctx.lineWidth = 2 / Math.min(k, 1.5);
          ctx.strokeStyle = colors.ac;
          ctx.stroke();
        } else {
          ctx.fillStyle = n.source === 'owasp' ? colors.ac : colors.tx;
          ctx.fill();
        }
        if (n.id === current) {
          ctx.beginPath();
          ctx.arc(n.x, n.y, n.r + 4 / k, 0, Math.PI * 2);
          ctx.lineWidth = 1.5 / k;
          ctx.strokeStyle = colors.tx;
          ctx.stroke();
        }
      }

      /* etiquettes : toujours les categories et la fiche ouverte ; les voisins au
         survol ; tout le monde quand le zoom laisse la place */
      var size = 11 / k;
      ctx.textAlign = 'center';
      ctx.textBaseline = 'top';
      ctx.lineJoin = 'round';
      for (i = 0; i < nodes.length; i++) {
        n = nodes[i];
        var strong = n.source === 'hub' || n.id === current || n === focus;
        var show = focus ? (n === focus || focus.nb[n.id]) : (strong || k >= 1.15);
        if (!show) continue;
        ctx.globalAlpha = 1;
        ctx.font = (strong ? '600 ' : '400 ') + size + 'px ' + family;
        ctx.lineWidth = 3 / k;
        ctx.strokeStyle = colors.bg;
        ctx.strokeText(n.title, n.x, n.y + n.r + 4 / k);
        ctx.fillStyle = strong ? colors.tx : colors.tx2;
        ctx.fillText(n.title, n.x, n.y + n.r + 4 / k);
      }
      ctx.globalAlpha = 1;
    }

    function frame() {
      tick();
      if (!userMoved) fit();
      draw();
      if (alpha > 0.02 || dragNode) requestAnimationFrame(frame);
      else running = false;
    }
    function start(a) {
      if (reduce.matches) { draw(); return; }      // positions figees : on redessine, sans animation
      alpha = Math.max(alpha, a);
      if (!running && W && H) { running = true; requestAnimationFrame(frame); }
    }

    function resize() {
      var r = stage.getBoundingClientRect();
      if (r.width < 2 || r.height < 2) { W = H = 0; return; }
      dpr = Math.min(window.devicePixelRatio || 1, 2);
      W = r.width; H = r.height;
      canvas.width = Math.round(W * dpr);
      canvas.height = Math.round(H * dpr);
      if (!userMoved) fit();
      draw();
      if (alpha > 0.02) start(alpha);
    }

    /* ---- pointeur : survol, clic, deplacement d'un noeud, pan, pincement ---- */
    function pos(e) {
      var r = canvas.getBoundingClientRect();
      return { x: e.clientX - r.left, y: e.clientY - r.top };
    }
    function hit(p, slack) {
      var wx = (p.x - tx) / k, wy = (p.y - ty) / k, best = null, bd = Infinity;
      nodes.forEach(function (n) {
        var dx = n.x - wx, dy = n.y - wy, d = Math.sqrt(dx * dx + dy * dy);
        if (d <= n.r + slack / k && d < bd) { bd = d; best = n; }
      });
      return best;
    }
    function zoomAt(px, py, f) {
      var nk = Math.max(0.25, Math.min(4, k * f));
      f = nk / k;
      tx = px - (px - tx) * f;
      ty = py - (py - ty) * f;
      k = nk;
      userMoved = true;
      draw();
    }
    function pinchState() {
      var ids = Object.keys(pointers);
      var a = pointers[ids[0]], b = pointers[ids[1]];
      return { d: Math.hypot(a.x - b.x, a.y - b.y) || 1, x: (a.x + b.x) / 2, y: (a.y + b.y) / 2 };
    }

    canvas.addEventListener('pointerdown', function (e) {
      if (e.pointerType === 'mouse' && e.button !== 0) return;
      var p = pos(e);
      pointers[e.pointerId] = p;
      try { canvas.setPointerCapture(e.pointerId); } catch (err) { /* pointeur deja relache */ }
      if (Object.keys(pointers).length === 2) {
        pinch = pinchState(); dragNode = null; panning = false; moved = true;
        return;
      }
      moved = false; last = p;
      dragNode = hit(p, e.pointerType === 'mouse' ? 5 : 14);
      panning = !dragNode;
      canvas.classList.add('is-drag');
    });
    canvas.addEventListener('pointermove', function (e) {
      var p = pos(e);
      if (pointers[e.pointerId]) pointers[e.pointerId] = p;
      if (pinch && Object.keys(pointers).length >= 2) {
        var s = pinchState();
        tx += s.x - pinch.x; ty += s.y - pinch.y;
        zoomAt(s.x, s.y, s.d / pinch.d);
        pinch = s;
        return;
      }
      if (dragNode || panning) {
        if (!moved && Math.hypot(p.x - last.x, p.y - last.y) < 4) return;
        moved = true;
        if (dragNode) {
          dragNode.x = (p.x - tx) / k; dragNode.y = (p.y - ty) / k;
          userMoved = true;
          if (reduce.matches) draw(); else start(0.25);
        } else {
          tx += p.x - last.x; ty += p.y - last.y; userMoved = true; draw();
        }
        last = p;
        return;
      }
      if (e.pointerType !== 'mouse') return;
      var h = hit(p, 5);
      if (h !== hover) { hover = h; canvas.classList.toggle('is-over', !!h); draw(); }
    });
    function release(e, cancelled) {
      var wasNode = dragNode, wasMoved = moved;
      delete pointers[e.pointerId];
      if (Object.keys(pointers).length < 2) pinch = null;
      if (Object.keys(pointers).length === 0) {
        dragNode = null; panning = false;
        canvas.classList.remove('is-drag');
        if (wasNode && !wasMoved && !cancelled) openNote(wasNode.id, true, '');
        else draw();
      }
    }
    canvas.addEventListener('pointerup', function (e) { release(e, false); });
    canvas.addEventListener('pointercancel', function (e) { release(e, true); });
    canvas.addEventListener('pointerleave', function () {
      if (hover) { hover = null; canvas.classList.remove('is-over'); draw(); }
    });
    canvas.addEventListener('wheel', function (e) {
      e.preventDefault();
      var p = pos(e);
      zoomAt(p.x, p.y, Math.exp(-e.deltaY * (e.deltaMode === 1 ? 0.05 : 0.0016)));
    }, { passive: false });

    root.querySelectorAll('[data-cy-zoom]').forEach(function (b) {
      b.addEventListener('click', function () {
        var what = b.getAttribute('data-cy-zoom');
        if (what === 'fit') { userMoved = false; fit(); draw(); }
        else zoomAt(W / 2, H / 2, what === 'in' ? 1.35 : 1 / 1.35);
      });
    });

    readColors();
    /* mise en place calculee avant le premier dessin : complete si l'utilisateur a
       demande moins de mouvement, partielle sinon (la fin se joue a l'ecran) */
    var pre = reduce.matches ? 420 : 110;
    for (var t = 0; t < pre; t++) tick();
    if (reduce.matches) alpha = 0;
    else alpha = Math.max(alpha, 0.3);

    if (window.ResizeObserver) new ResizeObserver(resize).observe(stage);
    else window.addEventListener('resize', resize);
    resize();
    if (window.MutationObserver) {
      new MutationObserver(function () { readColors(); draw(); }).observe(document.body, { attributes: true, attributeFilter: ['class'] });
    }
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { readColors(); draw(); });

    return {
      resize: resize,
      refit: function () { userMoved = false; resize(); },
      setCurrent: function () { draw(); }
    };
  }

  var stage = root.querySelector('[data-cy-stage]');
  var canvas = root.querySelector('[data-cy-canvas]');
  if (stage && canvas && canvas.getContext) graph = Graph(stage, canvas);

  markCurrent();
})();

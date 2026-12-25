/* =====================================================================
   YANIS LAMECHE — main.js v3
   Chaque bloc est independant et sort tot si son element n'existe pas :
   ce fichier est charge par index.php, en.php et potentiellement d'autres
   pages qui ne contiennent pas tout le markup.
   ===================================================================== */

/* ─────────────────────── THEME ───────────────────────
   La pose initiale de la classe .light se fait desormais dans un <script>
   inline juste apres <body> (index.php / en.php), pour qu'elle precede le
   premier rendu. Ce fichier ne garde que la bascule et la synchro du bouton. */

function toggleTheme() {
  const light = document.body.classList.toggle('light');
  const label = document.getElementById('themeLabel');
  const icon = document.getElementById('themeIcon');
  if (label) label.textContent = light ? (document.documentElement.lang === 'en' ? 'Dark' : 'Sombre')
                                       : (document.documentElement.lang === 'en' ? 'Light' : 'Clair');
  if (icon) {
    icon.innerHTML = light
      ? '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>'
      : '<circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>';
  }
  try { localStorage.setItem('theme', light ? 'light' : 'dark'); } catch (e) {}
  /* la constellation relit ses couleurs sur les tokens */
  window.dispatchEvent(new Event('themechange'));
}

/* synchronise le libelle/icone au chargement si le theme clair etait deja actif */
(function () {
  if (!document.body.classList.contains('light')) return;
  const label = document.getElementById('themeLabel');
  const icon = document.getElementById('themeIcon');
  if (label) label.textContent = document.documentElement.lang === 'en' ? 'Dark' : 'Sombre';
  if (icon) icon.innerHTML = '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>';
})();

/* Le curseur personnalise (point + anneau qui suivaient la souris) a ete retire :
   le pointeur natif du systeme est conserve tel quel. */

/* ─────────────────────── BOOT KALI + ENTREE DE PAGE ───────────────────────
   Sequence de demarrage jouee a chaque chargement : GRUB, dmesg noyau,
   services systemd, puis deux commandes tapees en direct. Environ 3,5 s,
   interruptible au clic ou a la premiere touche.
   ------------------------------------------------------------------------ */
(function () {
  const boot = document.getElementById('boot');
  const page = document.getElementById('page');
  if (!page) return;
  /* Le masquage est pose ici, pas dans la feuille de style : si ce script
     ne s'execute pas, la page s'affiche normalement au lieu de rester
     blanche. */
  page.classList.add('booting');

  let finished = false;
  const timers = [];

  function show() {
    if (finished) return;
    finished = true;
    timers.forEach(clearTimeout);
    page.classList.remove('booting');
    page.classList.add('on');
    if (boot) boot.classList.add('gone');
    document.body.style.overflow = '';
    /* animateStats() est declenche par un IntersectionObserver plus bas :
       inutile de l'appeler ici, et cela evite un double comptage. */
  }

  const log = boot ? boot.querySelector('#bootLog') : null;
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* pas de terminal, ou animations reduites : on entre directement */
  /* Pas de terminal dans le markup : on entre directement.
     Animations reduites : on n'abandonne plus la sequence — c'etait la
     raison pour laquelle elle ne s'affichait jamais sur une machine ou
     « reduire les animations » est actif. Le contenu est ecrit d'un coup,
     sans frappe ni barre qui defile, puis l'ecran se retire. Aucun
     mouvement, mais la sequence reste visible. */
  if (!boot || !log) { show(); return; }

  const EN = document.documentElement.lang === 'en';

  function esc(s) {
    return String(s).replace(/[&<>]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;' }[c]));
  }

  function line(cls, html) {
    const el = document.createElement('div');
    el.className = 'bl' + (cls ? ' ' + cls : '');
    el.innerHTML = html;
    log.appendChild(el);
    log.scrollTop = log.scrollHeight;
    return el;
  }

  /* ---- file d'operations, jouee pas a pas ---- */
  const ops = [];
  const op = (delay, fn) => ops.push({ delay: delay, fn: fn });

  const out  = t => op(44, () => line('out', esc(t)));
  const good = t => op(90, () => line('good', esc(t)));
  const gap  = () => op(26, () => line('', '&nbsp;'));

  /* dump hexa : les octets epellent vraiment le texte de la colonne ASCII */
  const hex = (off, b1, b2, as) => op(22, () => line('hex',
    '<span class="hx-o">' + off + '</span>  ' + b1 + '  ' + b2 + '  ' +
    '<span class="hx-a">|' + esc(as) + '|</span>'));

  let typing = null;
  function cmd(text) {
    op(120, () => {
      line('cmd', '<span class="ps1">┌──(yanis㉿kali)-[</span><span class="pth">~</span><span class="ps1">]</span>');
      typing = line('cmd', '<span class="ps1">└─$</span> <span class="tp"></span><span class="cur"></span>');
    });
    text.split('').forEach(ch => {
      op(11, () => {
        typing.querySelector('.tp').textContent += ch;
        log.scrollTop = log.scrollHeight;
      });
    });
    op(110, () => {
      const c = typing.querySelector('.cur');
      if (c) c.remove();
    });
  }

  /* barre de progression qui se remplit sur place */
  let barEl = null;
  function bar(label, ms) {
    const cells = 24, steps = 12;
    op(40, () => {
      barEl = line('out', esc(label) + '  [<span class="pb"></span>] <span class="pc">0%</span>');
    });
    for (let s = 1; s <= steps; s++) {
      op(Math.round(ms / steps), () => {
        const full = Math.round((s / steps) * cells);
        barEl.querySelector('.pb').textContent = '█'.repeat(full) + '░'.repeat(cells - full);
        barEl.querySelector('.pc').textContent = Math.round((s / steps) * 100) + '%';
        log.scrollTop = log.scrollHeight;
      });
    }
  }

  /* ---- contenu de la sequence ---- */
  cmd('./access.sh yanislameche.fr');
  out(EN ? '[*] DNS resolution ......... 217.160.0.0/16'
         : '[*] Résolution DNS ......... 217.160.0.0/16');
  out(EN ? '[*] Port scan .............. 22/80/443 open'
         : '[*] Scan des ports ......... 22/80/443 ouverts');
  out('[*] TLS handshake .......... AES-256-GCM');
  gap();

  hex('00000000', '59 61 6e 69 73 20 4c 41', '4d 45 43 48 45 20 2d 20', 'Yanis LAMECHE - ');
  hex('00000010', '42 55 54 20 52 54 20 43', '59 42 45 52 53 45 43 20', 'BUT RT CYBERSEC ');
  hex('00000020', '41 4d 47 43 4f 4d 20 41', '4c 54 45 52 4e 41 4e 54', 'AMGCOM ALTERNANT');
  gap();

  bar(EN ? '[*] Decrypting profile' : '[*] Déchiffrement du profil', 460);
  good(EN ? '[+] ACCESS GRANTED — Yanis LAMECHE'
          : '[+] ACCÈS AUTORISÉ — Yanis LAMECHE');

  /* ---- lecture ---- */
  document.body.style.overflow = 'hidden';
  let i = 0;
  (function step() {
    if (i >= ops.length) { timers.push(setTimeout(show, reduced ? 1100 : 300)); return; }
    const cur = ops[i++];
    timers.push(setTimeout(() => { cur.fn(); step(); }, reduced ? 0 : cur.delay));
  })();

  /* on peut passer la sequence */
  boot.addEventListener('click', show);
  document.addEventListener('keydown', show, { once: true });

  /* filet de securite : la page s'affiche meme si l'anim est interrompue */
  setTimeout(show, 5000);
})();

/* ─────────────────────── CONSTELLATION DU HERO ───────────────────────
   Canvas de noeuds relies par des lignes, pose en fond du hero.
   Contraintes tenues :
     - pointer-events:none et z-index:0 cote CSS : le contenu reste
       cliquable et lisible meme si ce bloc ne s'execute jamais ;
     - les couleurs sont lues sur les tokens CSS, donc l'animation suit
       le changement de theme (relecture sur l'evenement themechange) ;
     - la densite suit l'aire du hero, plafonnee pour les petits ecrans ;
     - la boucle s'arrete des que le hero sort de l'ecran, elle ne tourne
       donc jamais pour rien ;
     - la derive tourne en continu, y compris sous prefers-reduced-motion.
       C'est un choix explicite du proprietaire du site pour son propre
       portfolio : le mouvement fait partie de l'identite de la page
       d'accueil. Il reste lent et de faible amplitude.
   ------------------------------------------------------------------------ */
(function () {
  const hero = document.getElementById('hero');
  if (!hero) return;

  const cv = document.createElement('canvas');
  cv.id = 'netfx';
  cv.setAttribute('aria-hidden', 'true');
  const ctx = cv.getContext && cv.getContext('2d');
  if (!ctx) return;
  hero.insertBefore(cv, hero.firstChild);

  const LINK_DIST = 132;
  let w = 0, h = 0, dpr = 1, nodes = [], raf = null, visible = true;
  /* Parallaxe au defilement. Le champ de noeuds est seme plus haut que le
     hero (PAD de marge en haut et en bas) : on peut ainsi le translater
     sans jamais decouvrir de zone vide. H est la hauteur de ce champ. */
  const PAD = 170;
  let H = 0, para = 0, paraTarget = 0;
  let dotColor = 'rgba(255,255,255,.5)', lineRGB = '255,255,255';

  /* couleurs prises sur les tokens : un seul point de verite */
  function readColors() {
    const cs = getComputedStyle(document.body);
    dotColor = (cs.getPropertyValue('--text3') || '#656b74').trim();
    const accent = (cs.getPropertyValue('--accent2') || '#8fa3b8').trim();
    lineRGB = hexToRGB(accent) || '143,163,184';
  }

  function hexToRGB(c) {
    const m = /^#([0-9a-f]{3}|[0-9a-f]{6})$/i.exec(c);
    if (!m) return null;
    let x = m[1];
    if (x.length === 3) x = x[0] + x[0] + x[1] + x[1] + x[2] + x[2];
    return parseInt(x.slice(0, 2), 16) + ',' +
           parseInt(x.slice(2, 4), 16) + ',' +
           parseInt(x.slice(4, 6), 16);
  }

  function resize() {
    const r = hero.getBoundingClientRect();
    w = Math.max(1, Math.round(r.width));
    h = Math.max(1, Math.round(r.height));
    dpr = Math.min(window.devicePixelRatio || 1, 2);
    cv.width = w * dpr;
    cv.height = h * dpr;
    cv.style.width = w + 'px';
    cv.style.height = h + 'px';
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    H = h + PAD * 2;
    seed();
  }

  /* densite proportionnelle a l'aire, bornee : ~45 noeuds sur un hero large,
     une poignee sur un telephone. */
  function seed() {
    const count = Math.max(14, Math.min(52, Math.round((w * H) / 26000)));
    nodes = [];
    for (let i = 0; i < count; i++) {
      nodes.push({
        x: Math.random() * w,
        y: Math.random() * H,
        vx: (Math.random() - .5) * .5,
        vy: (Math.random() - .5) * .5,
        r: 1 + Math.random() * 1.4
      });
    }
  }

  function draw() {
    ctx.clearRect(0, 0, w, h);
    /* Le champ est dessine remonte de PAD, puis decale par la parallaxe. */
    ctx.save();
    ctx.translate(0, -PAD + para);

    for (let i = 0; i < nodes.length; i++) {
      const a = nodes[i];
      for (let j = i + 1; j < nodes.length; j++) {
        const b = nodes[j];
        const dx = a.x - b.x, dy = a.y - b.y;
        const d2 = dx * dx + dy * dy;
        if (d2 > LINK_DIST * LINK_DIST) continue;
        const o = (1 - Math.sqrt(d2) / LINK_DIST) * .28;
        ctx.strokeStyle = 'rgba(' + lineRGB + ',' + o.toFixed(3) + ')';
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.moveTo(a.x, a.y);
        ctx.lineTo(b.x, b.y);
        ctx.stroke();
      }
    }

    ctx.fillStyle = dotColor;
    ctx.globalAlpha = .55;
    for (const n of nodes) {
      ctx.beginPath();
      ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
      ctx.fill();
    }
    ctx.globalAlpha = 1;
    ctx.restore();
  }

  function step() {
    for (const n of nodes) {
      n.x += n.vx;
      n.y += n.vy;
      if (n.x < 0 || n.x > w) n.vx *= -1;
      if (n.y < 0 || n.y > H) n.vy *= -1;
    }
    para += (paraTarget - para) * .08;      /* rattrapage souple */
    draw();
    raf = requestAnimationFrame(step);
  }

  function start() {
    if (raf) return;
    raf = requestAnimationFrame(step);
  }
  function stop() {
    if (!raf) return;
    cancelAnimationFrame(raf);
    raf = null;
  }

  readColors();
  resize();
  draw();                       /* une premiere frame sans attendre */
  start();

  /* la boucle ne tourne que tant que le hero est a l'ecran */
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(es => {
      visible = es[0].isIntersecting;
      visible ? start() : stop();
    }, { threshold: 0 }).observe(hero);
  }
  document.addEventListener('visibilitychange', () => {
    document.hidden || !visible ? stop() : start();
  });

  /* ---- Parallaxe ----
     Le champ suit le defilement avec du retard : les noeuds glissent vers
     le bas pendant que la page monte. Le mouvement est pilote par
     l'utilisateur et non autonome, il reste donc actif meme lorsque les
     animations sont reduites — seule la derive automatique s'arrete. */
  function onScrollPara() {
    paraTarget = Math.max(-PAD, Math.min(PAD, window.scrollY * .32));
  }
  window.addEventListener('scroll', onScrollPara, { passive: true });
  onScrollPara();

  let rt = null;
  window.addEventListener('resize', () => {
    clearTimeout(rt);
    rt = setTimeout(() => { resize(); draw(); }, 160);
  });

  /* toggleTheme() emet cet evenement : on relit les tokens, pas a chaque frame */
  window.addEventListener('themechange', () => { readColors(); draw(); });
})();

/* ─────────────────────── NAV : sticky, actif, burger ─────────────────────── */
(function () {
  const nav = document.querySelector('nav');
  const list = document.getElementById('navlist');
  const burger = document.getElementById('burger');
  const links = document.querySelectorAll('#navlist a[href^="#"]');
  const bar = document.getElementById('readbar');
  const top = document.getElementById('totop');

  if (burger && list) {
    /* Le panneau mobile est en position:fixed : l'ouvrir ne decale rien.
       On tient a jour aria-expanded et le libelle du bouton, et on ferme
       au clic sur un lien, a l'echap, ou au clic hors du panneau. */
    const EN_NAV = document.documentElement.lang === 'en';
    const LBL = EN_NAV ? { open: 'Open menu', close: 'Close menu' }
                       : { open: 'Ouvrir le menu', close: 'Fermer le menu' };

    function setMenu(open) {
      list.classList.toggle('open', open);
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      burger.setAttribute('aria-label', open ? LBL.close : LBL.open);
    }

    burger.addEventListener('click', e => {
      e.stopPropagation();
      setMenu(!list.classList.contains('open'));
    });

    list.addEventListener('click', e => {
      if (e.target.closest('a')) setMenu(false);
    });

    document.addEventListener('keydown', e => {
      if (e.key === 'Escape' && list.classList.contains('open')) {
        setMenu(false);
        burger.focus();
      }
    });

    document.addEventListener('click', e => {
      if (!list.classList.contains('open')) return;
      if (!list.contains(e.target) && !burger.contains(e.target)) setMenu(false);
    });

    /* le panneau n'existe qu'en dessous du point de rupture : on le ferme
       si l'ecran repasse en disposition desktop */
    const mq = window.matchMedia('(min-width: 861px)');
    const onMq = e => { if (e.matches) setMenu(false); };
    if (mq.addEventListener) mq.addEventListener('change', onMq);
    else mq.addListener(onMq);
  }

  function onScroll() {
    const y = window.scrollY;
    if (nav) nav.classList.toggle('stuck', y > 30);
    if (top) top.classList.toggle('on', y > 700);

    if (bar) {
      const h = document.documentElement.scrollHeight - window.innerHeight;
      bar.style.width = (h > 0 ? (y / h) * 100 : 0) + '%';
    }

    let cur = '';
    document.querySelectorAll('section[id]').forEach(s => {
      if (y >= s.offsetTop - 140) cur = s.id;
    });
    links.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#' + cur));
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (top) top.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
})();

/* ─────────────────────── REVEAL AU SCROLL ─────────────────────── */
const revealObs = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (!e.isIntersecting) return;
    const sibs = e.target.parentElement ? e.target.parentElement.querySelectorAll(':scope > .reveal') : [];
    const idx = Array.prototype.indexOf.call(sibs, e.target);
    e.target.style.transitionDelay = Math.min(Math.max(idx, 0) * 80, 400) + 'ms';
    e.target.classList.add('on');
    revealObs.unobserve(e.target);
  });
}, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

document.querySelectorAll('.reveal').forEach(el => revealObs.observe(el));

/* ─────────────────────── COMPTEURS DU BANDEAU ───────────────────────
   Chaque chiffre repart de zero a chaque fois qu'il revient a l'ecran,
   avec un leger depassement (easeOutBack) et un rebond CSS (.counting). */
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
function animateCount(el) {
  const target = parseFloat(el.getAttribute('data-count'));
  const suffix = el.getAttribute('data-suffix') || '';
  if (isNaN(target)) return;
  if (reduceMotion) { el.textContent = target + suffix; return; }
  el.classList.remove('counting'); void el.offsetWidth; el.classList.add('counting');
  const dur = 1100, t0 = performance.now(), c = 1.7;
  (function step(now) {
    const k = Math.min((now - t0) / dur, 1);
    const eased = 1 + (c + 1) * Math.pow(k - 1, 3) + c * Math.pow(k - 1, 2);
    el.textContent = Math.max(0, Math.round(target * eased)) + suffix;
    if (k < 1) requestAnimationFrame(step); else el.textContent = target + suffix;
  })(t0);
}
(function () {
  const stats = document.querySelectorAll('[data-count]');
  if (!stats.length) return;
  if (!('IntersectionObserver' in window)) { stats.forEach(animateCount); return; }
  const obs = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) animateCount(e.target); });
  }, { threshold: .6 });
  stats.forEach(el => obs.observe(el));
})();

/* Le halo qui suivait la souris dans les cartes de competences et les boutons
   « magnetiques » attires par le pointeur ont ete retires en meme temps que le
   curseur personnalise : plus aucun script ne lit la position de la souris. */

/* ─────────────────────── LIENS GITHUB DES PROJETS PERSO ───────────────────────
   Chaque .ppcard peut porter un data-repo="https://github.com/...". Quand il est
   rempli, un bouton « Code » est ajoute au pied de la carte ; sinon rien n'est
   affiche. Le clic sur le bouton n'ouvre pas la modale.
   ---------------------------------------------------------------------------- */
(function () {
  const EN = document.documentElement.lang === 'en';

  document.querySelectorAll('.ppcard').forEach(card => {
    const expand = card.querySelector('.pp-expand');
    if (!expand) return;

    /* pied de carte, meme sans depot : garde .pp-expand colle en bas */
    const foot = document.createElement('div');
    foot.className = 'ppfoot';
    expand.parentNode.insertBefore(foot, expand);
    foot.appendChild(expand);

    const repo = (card.getAttribute('data-repo') || '').trim();
    if (!repo) return;

    const a = document.createElement('a');
    a.className = 'pp-gh';
    a.href = repo;
    a.target = '_blank';
    a.rel = 'noopener';
    a.setAttribute('aria-label', (EN ? 'Source code — ' : 'Code source — ') + repo);
    a.innerHTML = '<i data-lucide="github"></i>Code';
    a.addEventListener('click', e => e.stopPropagation());
    foot.appendChild(a);
  });
})();

/* ─────────────────────── MODALE PROJET ─────────────────────── */
function openProjectModal(card) {
  const modal = document.getElementById('projectModal');
  if (!modal || !card) return;
  /* La modale sert aux deux grilles : projets perso (.ppico / .pptags) et
     projets universitaires (.upico / .tlist). On accepte les deux. */
  const icon = card.querySelector('.ppico, .upico');
  const titleEl = card.querySelector('h3');
  const tags = card.querySelector('.pptags, .tlist');
  const mIcon = document.getElementById('modalIcon');

  /* illustration : reprend la banniere de la carte si elle en a une */
  const banner = document.getElementById('modalBanner');
  const cardBanner = card.querySelector('.ppbanner img');
  if (banner) {
    if (cardBanner && cardBanner.getAttribute('src')) {
      banner.querySelector('img').src = cardBanner.getAttribute('src');
      banner.hidden = false;
    } else {
      banner.hidden = true;
    }
  }

  if (mIcon && icon) {
    mIcon.innerHTML = icon.innerHTML;
    /* .upico n'a pas de classe de couleur : il porte le degrade, on le
       reporte sur la modale avec la variante « grad ». */
    const variant = icon.classList.contains('upico')
      ? 'grad'
      : icon.className.replace('ppico', '').trim();
    mIcon.className = ('modal-icon ' + variant).trim();
  }
  document.getElementById('modalTitle').textContent = titleEl ? titleEl.textContent : '';
  document.getElementById('modalDesc').textContent = card.getAttribute('data-detail') || '';
  document.getElementById('modalTags').innerHTML = tags ? tags.innerHTML : '';

  /* Lien externe, uniquement si la carte en declare un. data-repo ne pointe
     pas toujours sur GitHub : un projet client renvoie vers le site livre.
     L'icone et le libelle suivent la destination reelle. */
  const links = document.getElementById('modalLinks');
  if (links) {
    const repo = (card.getAttribute('data-repo') || '').trim();
    links.innerHTML = '';
    if (repo) {
      const EN = document.documentElement.lang === 'en';
      const isGh = /(^|\/\/)([^/]*\.)?github\.com\//i.test(repo);
      const a = document.createElement('a');
      a.href = repo;
      a.target = '_blank';
      a.rel = 'noopener';
      a.innerHTML = isGh
        ? '<i data-lucide="github"></i>' + (EN ? 'View on GitHub' : 'Voir sur GitHub')
        : '<i data-lucide="external-link"></i>' + (EN ? 'Visit the site' : 'Visiter le site');
      links.appendChild(a);
    }
  }

  modal.classList.add('active');
  document.body.style.overflow = 'hidden';
  if (typeof lucide !== 'undefined') lucide.createIcons();
}

function closeProjectModal() {
  const modal = document.getElementById('projectModal');
  if (!modal) return;
  modal.classList.remove('active');
  document.body.style.overflow = '';
}

document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    closeProjectModal();
    const list = document.getElementById('navlist');
    if (list) list.classList.remove('open');
  }
});

/* ─────────────────────── NOM DU HERO : effet chiffrement ─────────────────────── */
(function () {
  const el = document.getElementById('cipherTarget');
  if (!el) return;
  const original = el.textContent.trim();
  const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ#$%&@01';
  let running = false;

  function run() {
    if (running) return;
    running = true;
    let it = 0;
    const max = original.length * 3;
    const timer = setInterval(() => {
      el.textContent = original.split('').map((c, i) =>
        i < it / 3 ? original[i] : chars[Math.floor(Math.random() * chars.length)]
      ).join('');
      if (++it > max) { clearInterval(timer); el.textContent = original; running = false; }
    }, 45);
  }

  el.addEventListener('mouseenter', run);
  setTimeout(run, 1400);
})();

/* ─────────────────────── FORMULAIRE DE CONTACT (AJAX) ─────────────────────── */
(function () {
  const form = document.getElementById('cForm');
  if (!form) return;
  const btn = document.getElementById('sBtn');
  const ok = document.getElementById('fSuc');
  const err = document.getElementById('fErr');

  form.addEventListener('submit', async e => {
    e.preventDefault();
    const original = btn.innerHTML;
    btn.disabled = true;
    btn.textContent = document.documentElement.lang === 'en' ? 'Sending...' : 'Envoi...';
    if (ok) ok.classList.remove('show');
    if (err) err.classList.remove('show');

    try {
      const r = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { 'Accept': 'application/json' }
      });
      const res = await r.json();
      if (r.ok && res.success) {
        form.reset();
        if (ok) ok.classList.add('show');
        btn.style.display = 'none';
      } else {
        throw new Error(res.error || 'Erreur');
      }
    } catch (error) {
      btn.disabled = false;
      btn.innerHTML = original;
      if (err) {
        err.textContent = '❌ ' + (error.message || 'Erreur lors de l\'envoi.');
        err.classList.add('show');
      }
    }
  });
})();

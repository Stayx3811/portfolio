/* =====================================================================
   Globe reseau du hero (three.js auto-heberge, assets/js/vendor/three, MIT).
   - une sphere de points fins (le « reseau ») et une grille tres discrete ;
   - chaque projet est un noeud colore selon son domaine, cliquable ;
   - des arcs relient les projets d'un meme domaine, des paquets y circulent ;
   - on le fait tourner a la souris ou au doigt, avec de l'inertie.
   Les etiquettes sont des liens HTML places par projection : lisibles, et
   focusables au clavier quand elles sont sur la face visible.
   Rotation automatique lente, encore plus lente si l'utilisateur a demande
   moins d'animations. Pas de bouton pause (choix de Yanis, 26/12/2026).
   Le rendu s'arrete quand le globe sort de l'ecran ou que l'onglet est cache.
   ===================================================================== */
import * as THREE from './vendor/three/three.module.js';

export function start(canvas) {
  const fig = canvas.closest('[data-globe]');
  const labelsBox = fig.querySelector('[data-globe-labels]');
  const items = JSON.parse(fig.querySelector('[data-globe-data]').textContent || '[]');
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  let renderer;
  try {
    renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true, powerPreference: 'low-power' });
  } catch (e) { return false; }
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(32, 1, .1, 100);
  const Z = 10.2;   // recul : les arcs les plus hauts tiennent dans le cadre
  camera.position.set(0, 0, Z);
  const globe = new THREE.Group();
  globe.rotation.x = .32;
  scene.add(globe);
  const R = 2.4;

  const light = () => document.body.classList.contains('light');
  const ink = () => new THREE.Color(light() ? '#1b2330' : '#c9d4e3');
  /* liens entre projets : noirs en clair, presque blancs en sombre. Le brouillard, qui ne touche
     qu'eux, les fond dans le decor au dos du globe pour que la face avant reste lisible. */
  const linkInk = () => new THREE.Color(light() ? '#0b0d12' : '#eef3fa');
  const back = () => new THREE.Color(light() ? '#5f7299' : '#56709f');
  scene.fog = new THREE.Fog(back(), 1, 2);

  const fib = (n, r) => {
    const out = [];
    for (let i = 0; i < n; i++) {
      const y = 1 - (i / (n - 1)) * 2, rr = Math.sqrt(1 - y * y), t = i * Math.PI * (3 - Math.sqrt(5));
      out.push(new THREE.Vector3(Math.cos(t) * rr * r, y * r, Math.sin(t) * rr * r));
    }
    return out;
  };

  /* poussiere de points */
  const dustMat = new THREE.PointsMaterial({ size: .022, color: ink(), transparent: true, opacity: .4, depthWrite: false, fog: false });
  globe.add(new THREE.Points(new THREE.BufferGeometry().setFromPoints(fib(1400, R)), dustMat));

  /* meridiens et paralleles */
  const gridMat = new THREE.LineBasicMaterial({ color: ink(), transparent: true, opacity: .2, fog: false });
  const circle = (rr, y) => {
    const pts = [];
    for (let j = 0; j <= 72; j++) { const a = (j / 72) * Math.PI * 2; pts.push(new THREE.Vector3(Math.cos(a) * rr, y, Math.sin(a) * rr)); }
    return new THREE.Line(new THREE.BufferGeometry().setFromPoints(pts), gridMat);
  };
  for (let k = 0; k < 12; k++) { const l = circle(R, 0); l.rotation.x = Math.PI / 2; const g = new THREE.Group(); g.add(l); g.rotation.y = (k / 12) * Math.PI; globe.add(g); }
  for (let k = 1; k < 6; k++) { const lat = -Math.PI / 2 + (k / 6) * Math.PI; globe.add(circle(Math.cos(lat) * R, Math.sin(lat) * R)); }

  /* noeuds projets, ordre melange pour repartir les domaines */
  const nodePos = fib(Math.max(items.length, 2), R * 1.002);
  const order = nodePos.map((_, i) => i).sort((a, b) => ((a * 7919) % 37) - ((b * 7919) % 37));
  const nodeGeo = new THREE.SphereGeometry(.06, 16, 12);
  const haloGeo = new THREE.SphereGeometry(.13, 16, 12);
  const nodes = items.map((it, i) => {
    const p = nodePos[order[i]];
    const col = new THREE.Color(it.c);
    const m = new THREE.Mesh(nodeGeo, new THREE.MeshBasicMaterial({ color: col, fog: false }));
    const h = new THREE.Mesh(haloGeo, new THREE.MeshBasicMaterial({ color: col, transparent: true, opacity: .2, depthWrite: false, fog: false }));
    m.position.copy(p); h.position.copy(p);
    m.userData.i = i;
    globe.add(m, h);
    return { it, p, m, h, el: null, w: 0, left: false };
  });

  /* arcs entre projets d'un meme domaine, avec un paquet qui circule */
  const arcs = [];
  const byColor = {};
  nodes.forEach(n => { (byColor[n.it.c] = byColor[n.it.c] || []).push(n); });
  const pkGeo = new THREE.SphereGeometry(.036, 10, 8);
  const linkMat = new THREE.MeshBasicMaterial({ color: linkInk() });
  Object.keys(byColor).forEach(c => {
    const left = byColor[c].slice(), list = [left.shift()], col = new THREE.Color(c);
    while (left.length) {
      const last = list[list.length - 1].p;
      let best = 0;
      left.forEach((m, j) => { if (m.p.distanceTo(last) < left[best].p.distanceTo(last)) best = j; });
      list.push(left.splice(best, 1)[0]);
    }
    for (let k = 0; k < list.length - 1; k++) {
      const a = list[k].p, b = list[k + 1].p;
      const mid = a.clone().add(b).multiplyScalar(.5).setLength(R * (1 + a.distanceTo(b) / (R * 3.8)));
      const curve = new THREE.QuadraticBezierCurve3(a, mid, b);
      /* un tube fin et non une ligne : WebGL dessine toutes les lignes a 1 px, trop pale ici */
      globe.add(new THREE.Mesh(new THREE.TubeGeometry(curve, 36, .008, 5), linkMat));
      const pk = new THREE.Mesh(pkGeo, new THREE.MeshBasicMaterial({ color: col, fog: false }));
      globe.add(pk);
      arcs.push({ curve, pk, t: (k * .37) % 1, v: .1 + ((k * 13) % 7) / 50 });
    }
  });

  /* ouvrir un projet : la page hote peut prendre la main (le bureau l'ouvre dans l'app Projets),
     sinon le lien est suivi */
  const claimed = it => !canvas.dispatchEvent(new CustomEvent('globe:open', { bubbles: true, cancelable: true, detail: it }));

  /* etiquettes HTML */
  let hover = null, focused = null, target = null;
  labelsBox.textContent = '';
  nodes.forEach(n => {
    const a = document.createElement('a');
    a.className = 'globe__lab' + (n.it.l ? ' is-named' : '');
    a.href = n.it.u;
    a.style.setProperty('--cc', n.it.c);
    const dot = document.createElement('span'); dot.className = 'globe__dot'; dot.setAttribute('aria-hidden', 'true');
    const txt = document.createElement('span'); txt.className = 'globe__txt'; txt.textContent = n.it.t;
    a.append(dot, txt);
    a.addEventListener('click', e => {
      if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      if (claimed(n.it)) e.preventDefault();
    });
    a.addEventListener('focus', () => { focused = n; spinTo(n); wake(); });
    a.addEventListener('blur', () => { if (focused === n) { focused = null; target = null; } });
    a.addEventListener('mouseenter', () => setHover(n));
    a.addEventListener('mouseleave', () => setHover(null));
    labelsBox.appendChild(a);
    n.el = a;
  });

  /* glisser pour tourner */
  let vx = 0, vy = 0, dragging = false, lx = 0, ly = 0, moved = 0;
  const auto = reduce ? .0008 : .002;
  const clampX = x => Math.max(-1.1, Math.min(1.1, x));
  canvas.style.touchAction = 'pan-y';
  canvas.addEventListener('pointerdown', e => {
    dragging = true; moved = 0; lx = e.clientX; ly = e.clientY; target = null;
    canvas.setPointerCapture(e.pointerId); fig.classList.add('is-drag'); wake();
  });
  canvas.addEventListener('pointermove', e => {
    if (!dragging) { pick(e); return; }
    const dx = e.clientX - lx, dy = e.clientY - ly;
    moved += Math.abs(dx) + Math.abs(dy);
    vy = dx * .0055; vx = dy * .0035;
    globe.rotation.y += vy; globe.rotation.x = clampX(globe.rotation.x + vx);
    lx = e.clientX; ly = e.clientY;
  });
  canvas.addEventListener('pointerup', e => {
    if (!dragging) return;
    dragging = false; fig.classList.remove('is-drag');
    if (moved < 6) { pick(e); if (hover && !claimed(hover.it)) location.href = hover.it.u; }
  });
  canvas.addEventListener('pointercancel', () => { dragging = false; fig.classList.remove('is-drag'); });
  canvas.addEventListener('pointerleave', () => { if (!dragging) setHover(null); });

  const ray = new THREE.Raycaster(), mouse = new THREE.Vector2();
  function pick(e) {
    const r = canvas.getBoundingClientRect();
    mouse.set(((e.clientX - r.left) / r.width) * 2 - 1, -((e.clientY - r.top) / r.height) * 2 + 1);
    ray.setFromCamera(mouse, camera);
    const hit = ray.intersectObjects(nodes.map(n => n.h), false)[0];
    setHover(hit ? nodes[nodes.findIndex(n => n.h === hit.object)] : null);
  }
  function setHover(n) {
    if (hover === n) return;
    if (hover) hover.el.classList.remove('is-hover');
    hover = n;
    if (hover) hover.el.classList.add('is-hover');
    canvas.style.cursor = hover ? 'pointer' : '';
  }
  /* au clavier, le globe tourne pour amener le noeud de face */
  function spinTo(n) {
    const v = n.p;
    let y = -Math.atan2(v.x, v.z);
    const cur = globe.rotation.y;
    y += Math.round((cur - y) / (Math.PI * 2)) * Math.PI * 2;
    target = { y, x: clampX(Math.atan2(v.y, Math.hypot(v.x, v.z))) };
  }

  /* largeur des etiquettes : lue ici et non a chaque image, pour ne pas forcer de mise en page */
  function measure() { nodes.forEach(n => { n.w = n.el.offsetWidth; }); }
  if (document.fonts) document.fonts.ready.then(measure);
  function resize() {
    const w = canvas.clientWidth, h = canvas.clientHeight;
    if (!w || !h) return;
    renderer.setSize(w, h, false);
    camera.aspect = w / h;
    camera.position.z = Z / Math.min(1, camera.aspect);
    camera.updateProjectionMatrix();
    measure();
    scene.fog.near = camera.position.z - R * .35;
    scene.fog.far = camera.position.z + R * 1.05;
  }
  new ResizeObserver(() => { resize(); wake(); }).observe(canvas);
  resize();
  new MutationObserver(() => { dustMat.color = ink(); gridMat.color = ink(); linkMat.color = linkInk(); scene.fog.color = back(); wake(); })
    .observe(document.body, { attributes: true, attributeFilter: ['class'] });

  let visible = true, raf = 0, prev = performance.now();
  const tmp = new THREE.Vector3(), camDir = new THREE.Vector3(0, 0, 1);
  function frame(now) {
    raf = 0;
    const dt = Math.min(.05, (now - prev) / 1000); prev = now;
    if (!dragging) {
      if (target) {
        globe.rotation.y += (target.y - globe.rotation.y) * .08;
        globe.rotation.x += (target.x - globe.rotation.x) * .08;
      } else {
        vy *= .94; vx *= .9;
        globe.rotation.y += vy + (hover ? 0 : auto);
        globe.rotation.x = clampX(globe.rotation.x + vx);
        globe.rotation.x += (.32 - globe.rotation.x) * .004;
      }
    }
    arcs.forEach(a => { a.t = (a.t + a.v * dt) % 1; a.pk.position.copy(a.curve.getPoint(a.t)); });
    globe.updateMatrixWorld();
    const w = canvas.clientWidth, h = canvas.clientHeight;
    nodes.forEach(n => {
      tmp.copy(n.p).applyMatrix4(globe.matrixWorld);
      const facing = tmp.clone().normalize().dot(camDir);
      const front = facing > .15;
      n.h.scale.setScalar(n === hover || n === focused ? 2 : 1 + Math.sin(now / 520 + n.p.x * 3) * .18);
      tmp.project(camera);
      const x = (tmp.x * .5 + .5) * w;
      /* un nom qui deborderait a droite passe a gauche de son point (18 px de marge avant le retour) */
      const left = x > w / 2 && x + n.w > w + (n.left ? -18 : 0);
      if (left !== n.left) { n.left = left; n.el.classList.toggle('is-left', left); }
      n.el.style.transform = 'translate3d(' + x.toFixed(1) + 'px,' + ((-tmp.y * .5 + .5) * h).toFixed(1) + 'px,0)' + (left ? ' translateX(calc(-100% + 22px))' : '');
      n.el.style.opacity = front ? Math.min(1, (facing - .15) * 3.4).toFixed(2) : '0';
      n.el.tabIndex = front ? 0 : -1;
      n.el.classList.toggle('is-back', !front);
      n.el.classList.toggle('is-center', facing > .8);
    });
    renderer.render(scene, camera);
    if (visible && !document.hidden) raf = requestAnimationFrame(frame);
  }
  function wake() { if (!raf && visible && !document.hidden) { prev = performance.now(); raf = requestAnimationFrame(frame); } }
  new IntersectionObserver(es => { visible = es[0].isIntersecting; wake(); }).observe(fig);
  document.addEventListener('visibilitychange', wake);
  fig.classList.add('globe--on');
  wake();
  return true;
}

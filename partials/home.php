<?php
/* =====================================================================
   Page d'accueil du portfolio, commune aux six langues.
   classique.php pose $lang = 'fr', en.php 'en', es.php 'es'... puis incluent
   ce fichier. Textes : data/i18n*.php ; projets : data/projects*.php ;
   logos d'outils : data/tools.php ; chaine de travail, logiciels du PC,
   projets par competence et couleurs des sujets : data/apps.php.

   Ordre : hero, en ce moment, moi, projets (AURA en vedette puis une
   grille filtrable BUT / perso), competences, ma facon de travailler
   (Obsidian, Claude, fiches cyber, logiciels libres), parcours, contact.
   Les ancres #but et #perso existent toujours : elles filtrent la grille.
   ===================================================================== */

require __DIR__ . '/bootstrap.php';
require __DIR__ . '/layout.php';

$canonical = 'https://yanislameche.fr/' . LANGS[$lang][1];
$aura  = $PROJECTS['aura'];
$grid  = array_filter($PROJECTS, fn($p, $slug) => $slug !== 'aura' && empty($p['featured']), ARRAY_FILTER_USE_BOTH);
$TOOLS = require __DIR__ . '/../data/tools.php';
$APPS  = require __DIR__ . '/../data/apps.php';
$sent  = $_GET['sent'] ?? '';
$SHOWN = 9; /* cartes visibles avant « afficher plus » */
$CAT_COLORS = ['reseau' => '#22D3EE', 'cyber' => '#F472B6', 'systeme' => '#A78BFA', 'dev' => '#F5B544', 'hardware' => '#34D399'];
$short = static fn(string $t) => trim(preg_split('/\s*[:,(]\s*/u', $t)[0]);
/* globe du hero : tous les projets, les premiers de chaque domaine portent une etiquette */
$GLOBE = []; $seen = [];
foreach ($PROJECTS as $slug => $p) {
    $seen[$p['cat']] = ($seen[$p['cat']] ?? 0) + 1;
    $GLOBE[] = ['t' => $short($p['title'][$L]), 'u' => project_url($slug, $lang), 'c' => $CAT_COLORS[$p['cat']], 'l' => $seen[$p['cat']] <= 3];
}
/* vitrine 3D : les projets qui ont une vraie image */
$P3D = []; /* menu facon console : les projets qui ont une vraie image */
foreach ($PROJECTS as $slug => $p) {
    if (!project_has_img($p)) continue;
    $P3D[] = ['t' => $p['title'][$L], 's' => $p['summary'][$L], 'i' => $p['img'], 'u' => project_url($slug, $lang), 'p' => $p['img_pos'] ?? '', 'c' => $CAT_COLORS[$p['cat']], 'k' => $T['proj_cats'][$p['cat']], 'm' => ($p['kind'] === 'but' ? $p['code'] : $T['proj_filters']['perso']) . ' · ' . $p['period'][$L]];
}
$JSON = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;


render_head($T['title'], $T['meta_desc'], $canonical, 'https://yanislameche.fr/assets/img/projets/aura/pitch.webp', 'home');
render_boot();
render_nav(true);
?>
<main id="main">

<!-- ============================ HERO ============================ -->
<section class="hero" id="top" aria-labelledby="hero-title">
  <div class="wrap hero__in">
    <div class="hero__text">
      <p class="hero__kicker"><span class="dot dot--ok" aria-hidden="true"></span><?= e($T['hero_status']) ?></p>
      <h1 class="hero__title" id="hero-title"><span class="line">Yanis</span> <span class="line">Lameche</span></h1>
      <p class="hero__lead"><?= e($T['hero_lead']) ?></p>
      <div class="hero__cta">
        <a class="btn btn--solid" href="#projets"><?= e($T['hero_cta3']) ?><?= icon('arrow-down') ?></a>
        <a class="btn btn--ghost" href="#contact"><?= e($T['hero_cta']) ?></a>
      </div>
      <p class="hero__place"><?= papicon('map-pin') ?><?= e($T['hero_place']) ?></p>
    </div>

    <?php /* globe 3D des projets (assets/js/hero3d.js) : a faire tourner a la souris ou au doigt */ ?>
    <figure class="globe" data-globe>
      <canvas class="globe__cv" data-hero3d role="img" aria-label="<?= e($T['globe_label']) ?>"></canvas>
      <div class="globe__labels" data-globe-labels></div>
      <figcaption class="globe__hint"><?= e($T['globe_hint']) ?></figcaption>
      <button type="button" class="globe__pause" data-globe-pause hidden data-pause="<?= e($T['globe_pause']) ?>" data-play="<?= e($T['globe_play']) ?>" aria-label="<?= e($T['globe_pause']) ?>" aria-pressed="false"><?= icon('pause') ?><?= icon('play') ?></button>
      <script type="application/json" data-globe-data><?= json_encode($GLOBE, $JSON) ?></script>
    </figure>
  </div>
</section>

<!-- ======================== EN CE MOMENT ======================== -->
<section class="sec now" id="now" aria-labelledby="now-title">
  <div class="wrap">
    <header class="sec__head sec__head--row">
      <h2 class="sec__title" id="now-title"><?= e($T['now_title']) ?></h2>
      <p class="sec__intro"><?= e($T['now_intro']) ?></p>
    </header>
    <ul class="now__grid">
      <?php foreach ($T['now'] as [$name, $desc, $since, $target, $ico]):
        $href = str_starts_with($target, 'p:') ? project_url(substr($target, 2), $lang) : $target; ?>
        <li class="now__card" data-reveal>
          <a class="now__link" href="<?= e($href) ?>">
            <span class="now__ico" aria-hidden="true"><?= papicon($ico) ?></span>
            <span class="now__name"><?= e($name) ?></span>
            <span class="now__desc"><?= e($desc) ?></span>
            <span class="now__since"><?= e($since) ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- ============================= MOI ============================= -->
<section class="sec moi" id="moi" aria-labelledby="moi-title">
  <div class="wrap moi__in">
    <figure class="frame moi__photo"><?= img_tag('assets/img/me/yanis-profil.webp', $T['moi_alt']) ?></figure>
    <div class="moi__text">
      <h2 class="sec__title" id="moi-title"><?= e($T['moi_title']) ?></h2>
      <?php foreach ($T['moi_text'] as $para): ?>
        <p data-reveal><?= e($para) ?></p>
      <?php endforeach; ?>
      <dl class="facts">
        <?php foreach ($T['moi_facts'] as $i => [$k, $v]): ?>
          <div class="facts__row"><dt><?= e($k) ?></dt><dd><?php if ($i === 0): /* langues : drapeau devant chaque langue */ ?><span class="facts__langs"><?php foreach (preg_split('/\s*[,，]\s*/u', $v) as $j => $part): ?><span class="facts__lang"><img src="assets/img/flags/<?= $j === 0 ? 'fr' : 'gb' ?>.svg" alt="" width="22" height="16"><?= e($part) ?></span><?php endforeach; ?></span><?php else: ?><?= e($v) ?><?php endif; ?></dd></div>
        <?php endforeach; ?>
      </dl>
      <h3 class="sub__title"><?= e($T['hobbies_title']) ?></h3>
      <ul class="hobbies__list">
        <?php foreach ($T['hobbies'] as [$ico, $label]): ?>
          <li class="hobby hobby--<?= e($ico) ?>"><span class="hobby__bg" aria-hidden="true"><?= icon($ico) ?></span><span class="hobby__ic" aria-hidden="true"><?= icon($ico) ?></span><span class="hobby__label"><?= e($label) ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<!-- =========================== PROJETS =========================== -->
<section class="sec projets" id="projets" aria-labelledby="proj-title" data-projects>
  <span id="but" class="anchor" aria-hidden="true"></span><span id="perso" class="anchor" aria-hidden="true"></span>
  <div class="wrap">
    <header class="sec__head sec__head--row">
      <h2 class="sec__title" id="proj-title"><?= e($T['proj_title']) ?></h2>
      <p class="sec__intro"><?= e($T['proj_intro']) ?></p>
    </header>

    <?php /* vue eclatee du materiel : 101 images rendues en 3D. Sur grand ecran, la carte reste
             epinglee pendant que le defilement demonte la sonde ; partout, glisser, fleches et etapes (portfolio.js) */ ?>
    <div class="aurapin" data-aurapin>
    <article class="aura">
      <?php $s0 = $T['aura_steps'][0]; ?>
      <figure class="aura__media demont" data-demont data-n="101" data-base="assets/img/projets/aura/demontage/">
        <img class="demont__img" src="assets/img/projets/aura/demontage/grand/000.webp" width="1000" height="1000" alt="<?= e($T['aura_demont_alt']) ?>" decoding="async" data-demont-img>
        <figcaption class="demont__cap is-in" aria-live="polite" data-demont-cap>
          <span class="demont__t" data-demont-t><?= e($s0[1]) ?></span>
          <span class="demont__d" data-demont-d><?= e($s0[2]) ?></span>
        </figcaption>
        <span class="demont__hint"><?= icon('move-horizontal') ?><?= e($T['aura_demont_hint']) ?></span>
        <span class="demont__bar" aria-hidden="true"><span data-demont-bar></span></span>
      </figure>
      <div class="aura__body">
        <p class="aura__code"><?= e($aura['code']) ?> · <?= e($aura['period'][$L]) ?>
          <span class="tag tag--live"><span class="dot dot--ok" aria-hidden="true"></span><?= e($T['status_live']) ?></span></p>
        <h3 class="aura__title"><a href="<?= e(project_url('aura', $lang)) ?>"><?= e($aura['title'][$L]) ?></a></h3>
        <p class="aura__sum"><?= e($aura['summary'][$L]) ?></p>
        <p class="aura__stack"><?= e(implode(' · ', array_map(fn($s) => is_array($s) ? $s[$L] : $s, $aura['stack']))) ?></p>
        <ol class="demont__steps" aria-label="<?= e($T['aura_steps_label']) ?>">
          <?php foreach ($T['aura_steps'] as $si => [$sf, $st, $sd]): ?>
            <li><button type="button" class="demont__step" data-step="<?= (int) $sf ?>" data-desc="<?= e($sd) ?>" aria-pressed="<?= $si === 0 ? 'true' : 'false' ?>"><span class="demont__dot" aria-hidden="true"></span><?= e($st) ?></button></li>
          <?php endforeach; ?>
        </ol>
        <div class="aura__cta">
          <a class="btn btn--solid" href="<?= e(project_url('aura', $lang)) ?>"><?= e($T['aura_read']) ?><?= icon('arrow-right') ?></a>
          <?php foreach ($aura['links'] as [$lf, $le, $url]): ?>
            <a class="btn btn--ghost" href="<?= e($url) ?>" target="_blank" rel="noopener"><?= e($L ? $le : $lf) ?><?= icon('arrow-up-right') ?></a>
          <?php endforeach; ?>
        </div>
      </div>
    </article>
    </div>

    <?php /* menu facon console : un grand fond pour le projet choisi, une rangee de vignettes (portfolio.js) */ ?>
    <section class="ps" aria-labelledby="ps-title" data-ps>
      <div class="ps__head">
        <h3 class="ps__title" id="ps-title"><?= e($T['p3d_title']) ?></h3>
        <p class="ps__hint"><?= e($T['p3d_hint']) ?></p>
      </div>
      <?php $f = $P3D[0]; ?>
      <div class="ps__stage" style="--cc:<?= e($f['c']) ?>">
        <?php /* deux calques de fond qui s'echangent : seule l'image choisie est chargee en grand */ ?>
        <div class="ps__bgs" aria-hidden="true">
          <img class="ps__bg is-on" src="<?= e($f['i']) ?>" alt="" loading="lazy" decoding="async" data-ps-bg<?= $f['p'] !== '' ? ' style="object-position:' . e($f['p']) . '"' : '' ?>>
          <img class="ps__bg" alt="" decoding="async" data-ps-bg>
        </div>
        <div class="ps__info" aria-live="polite">
          <p class="ps__cat" data-ps-cat><?= e($f['k']) ?></p>
          <p class="ps__name" data-ps-name><?= e($f['t']) ?></p>
          <p class="ps__meta" data-ps-meta><?= e($f['m']) ?></p>
          <p class="ps__sum" data-ps-sum><?= e($f['s']) ?></p>
          <a class="btn btn--solid ps__open" href="<?= e($f['u']) ?>" data-ps-open><?= e($T['p3d_open']) ?><?= icon('arrow-right') ?></a>
        </div>
        <div class="ps__rowwrap">
          <button type="button" class="ps__nav ps__nav--prev" data-ps-prev aria-label="<?= e($T['p3d_prev']) ?>"><?= icon('arrow-left') ?></button>
          <ul class="ps__row" data-ps-row>
            <?php foreach ($P3D as $i => $it): ?>
              <li class="ps__item">
                <a class="ps__tile<?= $i === 0 ? ' is-on' : '' ?>" href="<?= e($it['u']) ?>" data-ps-tile data-i="<?= $i ?>" data-t="<?= e($it['t']) ?>" data-s="<?= e($it['s']) ?>" data-k="<?= e($it['k']) ?>" data-m="<?= e($it['m']) ?>" data-c="<?= e($it['c']) ?>" data-img="<?= e($it['i']) ?>" data-pos="<?= e($it['p']) ?>" style="--cc:<?= e($it['c']) ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?>>
                  <?php $th = preg_replace('/\.(webp|jpe?g|png)$/i', '-thumb.webp', $it['i']); ?>
                  <img src="<?= e(is_file(__DIR__ . '/../' . $th) ? $th : $it['i']) ?>" alt="" width="480" height="300" loading="lazy" decoding="async">
                  <span class="ps__tname"><?= e($it['t']) ?></span>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
          <button type="button" class="ps__nav ps__nav--next" data-ps-next aria-label="<?= e($T['p3d_next']) ?>"><?= icon('arrow-right') ?></button>
        </div>
      </div>
    </section>

    <?php /* filtres facon ligne de commande : chaque option est un bouton, la commande se recompose (portfolio.js) */ ?>
    <div class="pq" data-pq>
      <p class="pq__echo" aria-hidden="true"><span class="pq__ps">~/<?= e($T['pq_dir']) ?></span><span class="pq__sig">$</span> ls<span data-pq-echo></span><span class="pq__caret"></span></p>
      <div class="pq__opt" role="group" aria-label="<?= e($T['proj_filter_label']) ?>">
        <span class="pq__key" aria-hidden="true">--<?= e($T['pq_keys']['origin']) ?></span>
        <div class="pq__vals">
          <?php foreach ($T['proj_filters'] as $k => $lab):
            $n = $k === 'all' ? count($grid) : count(array_filter($grid, fn($p) => $p['kind'] === $k)); ?>
            <button type="button" class="pq__v pq__v--<?= e($k) ?>" data-filter="<?= e($k) ?>" aria-pressed="<?= $k === 'all' ? 'true' : 'false' ?>"><?php if ($k !== 'all'): ?><?= icon($k === 'but' ? 'graduation-cap' : 'house') ?><?php endif; ?><?= e($lab) ?><span class="pq__n"><?= $n ?></span></button>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="pq__opt" role="group" aria-label="<?= e($T['proj_cat_label']) ?>">
        <span class="pq__key" aria-hidden="true">--<?= e($T['pq_keys']['field']) ?></span>
        <div class="pq__vals">
          <button type="button" class="pq__v" data-cat="" aria-pressed="true"><?= e($T['pq_any']) ?></button>
          <?php foreach ($T['proj_cats'] as $k => $lab):
            $n = count(array_filter($grid, fn($p) => $p['cat'] === $k)); ?>
            <button type="button" class="pq__v pq__v--cat" data-cat="<?= e($k) ?>" aria-pressed="false" style="--cc:<?= e($CAT_COLORS[$k]) ?>"><span class="pq__dot" aria-hidden="true"></span><?= e($lab) ?><span class="pq__n"><?= $n ?></span></button>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="pq__opt" role="group" aria-label="<?= e($T['proj_sort_label']) ?>">
        <span class="pq__key" aria-hidden="true">--<?= e($T['pq_keys']['sort']) ?></span>
        <div class="pq__vals">
          <?php foreach ($T['proj_sorts'] as $k => $lab): ?>
            <button type="button" class="pq__v" data-sort="<?= e($k) ?>" aria-pressed="<?= $k === 'featured' ? 'true' : 'false' ?>"><?= e($lab) ?></button>
          <?php endforeach; ?>
        </div>
      </div>
      <p class="pq__out" aria-live="polite" data-pq-out data-one="<?= e($T['pq_count'][0]) ?>" data-many="<?= e($T['pq_count'][1]) ?>"><?= e(sprintf($T['pq_count'][1], count($grid))) ?></p>
    </div>

    <ul class="pgrid" data-pgrid data-shown="<?= $SHOWN ?>">
      <?php $ord = 0; $catOrder = array_flip(array_keys(PROJECT_CATS)); foreach ($grid as $slug => $p): ?>
        <li class="pj" data-kind="<?= e($p['kind']) ?>" data-cat="<?= e($p['cat']) ?>" data-ord="<?= $ord++ ?>" data-cord="<?= $catOrder[$p['cat']] ?>" data-live="<?= ($p['status'] ?? '') === 'live' ? 1 : 0 ?>" style="--cc:<?= e($CAT_COLORS[$p['cat']]) ?>">
          <a class="pj__link" href="<?= e(project_url($slug, $lang)) ?>">
            <span class="pj__media"><?= project_media($p) ?><span class="pj__kind pj__kind--<?= e($p['kind']) ?>"><?= icon($p['kind'] === 'but' ? 'graduation-cap' : 'house') ?><?= e($T['proj_filters'][$p['kind']]) ?></span></span>
            <span class="pj__body">
              <span class="pj__meta"><span class="pj__cat"><?= e($T['proj_cats'][$p['cat']]) ?></span><span><?= e($p['kind'] === 'but' ? $p['code'] : $T['proj_filters']['perso']) ?> · <?= e($p['period'][$L]) ?></span></span>
              <span class="pj__title"><?= e($p['title'][$L]) ?></span>
              <span class="pj__sum"><?= e($p['summary'][$L]) ?></span>
            </span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="pmore">
      <button type="button" class="btn btn--solid pmore__btn" data-pmore data-more="<?= e($T['proj_more']) ?>" data-less="<?= e($T['proj_less']) ?>" aria-expanded="false"><span data-pmore-label><?= e($T['proj_more']) ?></span><?= icon('chevron-down') ?></button>
    </div>
  </div>
</section>

<!-- ========================= COMPETENCES ========================= -->
<section class="sec comp" id="competences" aria-labelledby="comp-title">
  <div class="wrap">
    <header class="sec__head sec__head--row">
      <h2 class="sec__title" id="comp-title"><?= e($T['skills_title']) ?></h2>
      <p class="sec__intro"><?= e($T['skills_intro']) ?></p>
    </header>
    <?php /* facade de switch : un port par competence (boutons radio, aucun script). La couleur suit le domaine
             le plus proche ; les projets cites viennent de data/apps.php (proof). */
      $SW_COLORS = ['#A78BFA', '#22D3EE', '#F5B544', '#F472B6', '#34D399']; ?>
    <div class="sw">
      <fieldset class="sw__face">
        <legend class="sr-only"><?= e($T['skills_title']) ?></legend>
        <p class="sw__top"><span class="sw__model">YL-BUT-RT</span><span class="sw__sys" aria-hidden="true"><span><i></i>PWR</span><span><i></i>SYS</span></span></p>
        <p class="sw__help"><?= e($T['skills_unit']) ?></p>
        <div class="sw__ports">
          <?php foreach ($T['skills'] as $si => [$ico, $name, $full, $items]): ?>
            <input class="sw__in" type="radio" name="sw" id="sw-<?= $si ?>" value="<?= $si ?>"<?= $si === 0 ? ' checked' : '' ?>>
            <label class="sw__port" for="sw-<?= $si ?>" style="--cc:<?= $SW_COLORS[$si] ?>">
              <span class="sw__jack" aria-hidden="true"><span class="sw__led sw__led--l"></span><span class="sw__led sw__led--r"></span><span class="sw__plug"></span></span>
              <span class="sw__lab"><?= icon($ico) ?><?= e($name) ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </fieldset>
      <?php foreach ($T['skills'] as $si => [$ico, $name, $full, $items]): ?>
        <div class="sw__panel" data-i="<?= $si ?>" style="--cc:<?= $SW_COLORS[$si] ?>">
          <div class="sw__about">
            <h3 class="sw__name"><?= icon($ico) ?><?= e($name) ?></h3>
            <p class="sw__full"><?= e($full) ?></p>
            <ul class="sw__items"><?php foreach ($items as $it): ?><li><?= e($it) ?></li><?php endforeach; ?></ul>
          </div>
          <div class="sw__proofs">
            <p class="sw__proof-t"><?= e($T['skills_proof']) ?></p>
            <ul class="sw__proof">
              <?php foreach ($APPS['proof'][$si] ?? [] as $ps): if (!isset($PROJECTS[$ps])) continue; $pp = $PROJECTS[$ps];
                $th = $pp['img'] !== '' ? preg_replace('/\.(webp|jpe?g|png)$/i', '-thumb.webp', $pp['img']) : ''; ?>
                <li><a class="sw__pj" href="<?= e(project_url($ps, $lang)) ?>" style="--pc:<?= e($CAT_COLORS[$pp['cat']]) ?>">
                  <?php if ($th !== '' && is_file(__DIR__ . '/../' . $th)): ?><img src="<?= e($th) ?>" alt="" width="96" height="60" loading="lazy" decoding="async"><?php else: ?><span class="sw__pjph" aria-hidden="true"><?= icon('folder') ?></span><?php endif; ?>
                  <span><?= e($pp['title'][$L]) ?></span><?= icon('arrow-right') ?></a></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <h3 class="sub__title"><?= e($T['tools_title']) ?></h3>
    <div class="tools__groups">
      <?php foreach ($TOOLS as $g => $items): ?>
        <div class="tools__group">
          <p class="tools__name"><?= e($T['tool_groups'][$g]) ?></p>
          <ul class="tools__list">
            <?php foreach ($items as [$label, $file]): ?>
              <li class="tool"><?= img_tag('assets/img/tools/' . $file, '', 'tool__logo') ?><span><?= e($label) ?></span></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ==================== MA FACON DE TRAVAILLER ==================== -->
<section class="sec work" id="methode" aria-labelledby="work-title">
  <div class="wrap">
    <header class="sec__head sec__head--row">
      <h2 class="sec__title" id="work-title"><?= e($T['work_title']) ?></h2>
      <p class="sec__intro"><?= e($T['work_intro']) ?></p>
    </header>
    <?php /* le chemin d'une modification, de la note a la mise en ligne ; un point lumineux parcourt la chaine */ ?>
    <ol class="flow" aria-label="<?= e($T['flow_label']) ?>">
      <?php $fi = 0; foreach ($APPS['flow'] as $k => [$logo, $name]): ?>
        <li class="flow__step" style="--i:<?= $fi++ ?>">
          <span class="flow__logo"><?= img_tag('assets/img/tools/' . $logo, '') ?></span>
          <span class="flow__name"><?= e($name) ?></span>
          <span class="flow__txt"><?= e($T['flow'][$k]) ?></span>
        </li>
      <?php endforeach; ?>
    </ol>

    <ul class="work__grid">
      <?php $WK_LOGOS = ['obsidian' => 'si-obsidian.svg', 'claude' => 'si-claude.svg', 'cyber' => 'si-owasp.svg'];
        foreach ($T['work'] as $k => [$ico, $title, $text, $chips, $cta]): ?>
        <li class="wk" data-reveal>
          <span class="wk__logo" aria-hidden="true"><?= isset($WK_LOGOS[$k]) ? img_tag('assets/img/tools/' . $WK_LOGOS[$k], '') : icon($ico) ?></span>
          <h3 class="wk__title"><?= e($title) ?></h3>
          <p class="wk__text"><?= e($text) ?></p>
          <ul class="wk__chips">
            <?php foreach ($chips as $c): ?>
              <li><?php if (isset($APPS['chips'][$c])): ?><?= img_tag('assets/img/tools/' . $APPS['chips'][$c], '') ?><?php endif; ?><?= e($c) ?></li>
            <?php endforeach; ?>
          </ul>
          <?php if ($cta): ?><a class="btn btn--ghost wk__cta" href="<?= e(page_url('cyber.php', $lang)) ?>"><?= e($cta) ?><?= icon('arrow-right') ?></a><?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>

    <h3 class="sub__title"><?= e($T['daily_title']) ?></h3>
    <p class="oss__intro"><?= e($T['daily_intro']) ?></p>
    <ul class="daily">
      <?php foreach ($APPS['daily'] as $k => [$logo, $name]): ?>
        <li class="daily__item">
          <span class="daily__logo" aria-hidden="true"><?= img_tag('assets/img/tools/' . $logo, '') ?></span>
          <span class="daily__name"><?= e($name) ?></span>
          <span class="daily__why"><?= e($T['daily'][$k]) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>

    <h3 class="sub__title"><?= e($T['oss_title']) ?></h3>
    <p class="oss__intro"><?= e($T['oss_intro']) ?></p>
    <ul class="oss">
      <?php
        /* logo de chaque logiciel : fichier local s'il existe (assets/img/oss/<slug>.svg|png), sinon monogramme */
        $ossLogo = static function (string $name): string {
            $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($name)), '-');
            foreach (['assets/img/oss/' . $slug . '.svg', 'assets/img/oss/' . $slug . '.png'] as $f)
                if (is_file(__DIR__ . '/../' . $f)) return '<img src="' . e($f) . '" alt="" width="28" height="28" loading="lazy">';
            $alias = ['proxmox-ve' => 'si-proxmox', 'pfsense-ce' => 'si-pfsense', 'wireshark' => 'si-wireshark'];
            if (isset($alias[$slug])) return '<img src="assets/img/tools/' . $alias[$slug] . '.svg" alt="" width="28" height="28" loading="lazy">';
            return '<span class="oss__mono">' . e(mb_strtoupper(mb_substr($name, 0, 1))) . '</span>';
        };
        $ossHue = ['#22D3EE', '#F472B6', '#A78BFA', '#F5B544', '#34D399'];
      ?>
      <?php foreach ($T['oss'] as $oi => [$name, $url, $desc, $use]): ?>
        <li class="oss__item" style="--cc:<?= $ossHue[$oi % 5] ?>">
          <a class="oss__link" href="<?= e($url) ?>" target="_blank" rel="noopener">
            <span class="oss__logo" aria-hidden="true"><?= $ossLogo($name) ?></span>
            <span class="oss__name"><?= e($name) ?><?= icon('arrow-up-right') ?></span>
            <span class="oss__desc"><?= e($desc) ?></span>
            <span class="oss__use"><?= e($use) ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- ========================== PARCOURS ========================== -->
<section class="sec dip" id="diplomes" aria-labelledby="dip-title">
  <div class="wrap">
    <header class="sec__head sec__head--row">
      <h2 class="sec__title" id="dip-title"><?= e($T['dip_title']) ?></h2>
      <p class="sec__intro"><?= e($T['dip_intro']) ?></p>
    </header>

    <ol class="timeline">
      <?php foreach ($T['timeline'] as [$when, $what, $where, $points, $current, $ico, $logo]): ?>
        <li class="tl-item" data-reveal>
          <span class="tl-dot" aria-hidden="true"><?= papicon($ico) ?></span>
          <div class="tl-card<?= $current ? ' is-current' : '' ?>">
            <p class="tl-date"><?= e($when) ?></p>
            <h3 class="tl-what"><?= e($what) ?></h3>
            <p class="tl-where"><?php if ($logo !== ''): ?><?= img_tag($logo, '', 'tl-logo') ?><?php endif; ?><?= e($where) ?></p>
            <ul class="tl-pts">
              <?php foreach ($points as $pt): ?><li><?= e($pt) ?></li><?php endforeach; ?>
            </ul>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>

    <div class="certs">
      <h3 class="sub__title"><?= e($T['cert_title']) ?></h3>
      <ul class="certs__grid">
        <?php foreach ($T['certs'] as [$name, $issuer, $date, $new, $logo]): $logo = $logo !== '' ? $logo : ($APPS['cert_logos'][$name] ?? ''); ?>
          <li class="cert">
            <span class="cert__link">
              <span class="cert__logo" aria-hidden="true"><?= $logo !== '' ? img_tag($logo, '') : papicon('check-circle') ?></span>
              <span class="cert__body">
                <span class="cert__name"><?= e($name) ?><?php if ($new): ?> <span class="tag tag--new"><?= e($T['cert_new']) ?></span><?php endif; ?></span>
                <span class="cert__issuer"><?= e($issuer) ?> · <span class="cert__date"><?= e($date) ?></span></span>
              </span>
            </span>
          </li>
        <?php endforeach; ?>
        <li class="cert cert--more">
          <a class="cert__link" href="https://www.linkedin.com/in/yanis-lameche/details/certifications/" target="_blank" rel="noopener">
            <span class="cert__logo" aria-hidden="true"><?= icon('linkedin') ?></span>
            <span class="cert__body"><span class="cert__name"><?= e($T['cert_all']) ?></span><span class="cert__issuer"><?= e($T['cert_see']) ?></span></span>
            <?= icon('arrow-up-right') ?>
          </a>
        </li>
      </ul>
    </div>
  </div>
</section>

<!-- =========================== CONTACT =========================== -->
<section class="sec contact" id="contact" aria-labelledby="contact-title">
  <div class="wrap contact__in">
    <div class="contact__side">
      <h2 class="contact__title" id="contact-title"><?= e($T['contact_title']) ?></h2>
      <p class="sec__intro"><?= e($T['contact_intro']) ?></p>
      <ul class="contact__ways">
        <li><a href="mailto:<?= e($T['contact_mail']) ?>"><?= papicon('mail') ?><?= e($T['contact_mail']) ?></a></li>
        <li><a href="https://www.linkedin.com/in/yanis-lameche" target="_blank" rel="noopener"><?= icon('linkedin') ?>LinkedIn</a></li>
        <li><a href="https://github.com/Stayx3811" target="_blank" rel="noopener"><?= icon('github') ?>GitHub</a></li>
        <li><span><?= papicon('map-pin') ?><?= e($T['contact_place']) ?></span></li>
      </ul>
    </div>

    <form class="form" action="process_contact.php" method="post" novalidate data-contact
          data-msg-ok="<?= e($T['f_ok']) ?>" data-msg-err="<?= e($T['f_err']) ?>" data-msg-sending="<?= e($T['f_sending']) ?>">
      <input type="hidden" name="csrf" value="<?= e($_SESSION['contact_csrf']) ?>">
      <input type="hidden" name="lang" value="<?= e($lang) ?>">
      <div class="form__hp" aria-hidden="true">
        <label for="f-website"><?= e($T['f_honeypot']) ?></label>
        <input type="text" id="f-website" name="website" tabindex="-1" autocomplete="off">
      </div>
      <div class="form__row">
        <div class="field">
          <label for="f-name"><?= e($T['f_name']) ?></label>
          <input id="f-name" name="name" type="text" required maxlength="80" autocomplete="name">
        </div>
        <div class="field">
          <label for="f-email"><?= e($T['f_email']) ?></label>
          <input id="f-email" name="email" type="email" required maxlength="160" autocomplete="email" spellcheck="false">
        </div>
      </div>
      <fieldset class="field field--topics">
        <legend><?= e($T['f_topic']) ?></legend>
        <div class="topics">
          <?php $first = true; foreach ($T['f_topics'] as $val => $lab): ?>
            <?php [$hl, $hp] = $T['f_topic_help'][$val]; ?>
            <label class="topic" style="--tc:<?= e($APPS['topics'][$val] ?? '#22D3EE') ?>"><input type="radio" name="topic" value="<?= e($val) ?>" data-help-label="<?= e($hl) ?>" data-help-ph="<?= e($hp) ?>"<?= $first ? ' checked' : '' ?>><span><?= e($lab) ?></span></label>
          <?php $first = false; endforeach; ?>
        </div>
      </fieldset>
      <div class="field">
        <?php $h0 = reset($T['f_topic_help']); ?>
        <label for="f-message" data-msg-label><?= e($h0[0]) ?></label>
        <textarea id="f-message" name="message" rows="6" required minlength="10" maxlength="4000" placeholder="<?= e($h0[1]) ?>" aria-describedby="f-message-hint"></textarea>
        <p class="field__hint" id="f-message-hint"><?= e($T['f_privacy_hint']) ?></p>
      </div>
      <?php if ($TURNSTILE_SITE_KEY !== ''): ?>
        <?php /* case Cloudflare toujours visible, chargee quand le formulaire approche de l'ecran (portfolio.js) */ ?>
        <div class="cf-turnstile" data-turnstile data-sitekey="<?= e($TURNSTILE_SITE_KEY) ?>" data-theme="dark" data-appearance="always" data-lang="<?= e($lang === 'zh' ? 'zh-cn' : $lang) ?>"></div>
      <?php else: ?>
        <p class="form__warn"><?= icon('circle-alert') ?><?= e($T['f_noturnstile']) ?></p>
      <?php endif; ?>
      <div class="form__foot">
        <button class="btn btn--solid" type="submit"<?= $TURNSTILE_SITE_KEY === '' ? ' disabled' : '' ?>><span data-label><?= e($T['f_send']) ?></span><?= icon('send') ?></button>
      </div>
      <div class="cfbadge">
        <img class="cfbadge__logo" src="assets/img/tools/si-cloudflare.svg" alt="" width="40" height="40">
        <p class="cfbadge__txt"><strong><?= e($T['f_cf_title']) ?></strong><span><?= e($T['f_cf_text']) ?></span></p>
      </div>
      <p class="form__status" role="status" aria-live="polite" data-status><?php
        if ($sent === 'ok') echo e($T['f_ok']);
        elseif ($sent === 'err') echo e($T['f_err']);
      ?></p>
    </form>
  </div>
</section>

</main>
<?php
render_footer();
render_scripts();

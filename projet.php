<?php
/* =====================================================================
   Page detaillee d'un projet : projet.php?p=<slug>[&lang=en|es|it|de|zh]
   Donnees : data/projects.php. Un slug inconnu renvoie un vrai 404.
   ===================================================================== */

$lang = (string)($_GET['lang'] ?? 'fr');   // valide par bootstrap.php (LANGS), sinon 'fr'
require __DIR__ . '/partials/bootstrap.php';
require __DIR__ . '/partials/layout.php';

$slug = (string)($_GET['p'] ?? '');
$p = $PROJECTS[$slug] ?? null;

/* le menu des langues renvoie vers la meme page projet */
$LANG_URLS = [];
foreach (LANGS as $code => $info) {
    $LANG_URLS[$code] = project_url($slug, $code);
}

if ($p === null) {
    http_response_code(404);
    render_head($T['p_notfound'] . ' · Yanis Lameche', $T['p_notfound'], 'https://yanislameche.fr/', 'https://yanislameche.fr/assets/img/me/yanis-profil.webp', 'page');
    render_nav(false);
    ?>
<main id="main" class="wrap notfound">
  <h1 class="sec__title"><?= e($T['p_notfound']) ?></h1>
  <p><a class="btn btn--solid" href="<?= e($T['home_url']) ?>#but"><?= icon('arrow-left') ?><?= e($T['p_back']) ?></a></p>
</main>
<?php
    render_footer();
    render_scripts();
    exit;
}

/* precedent / suivant dans le meme groupe (BUT ou perso) */
$same = array_keys(array_filter($PROJECTS, fn($x) => $x['kind'] === $p['kind']));
$pos  = array_search($slug, $same, true);
$prev = $same[($pos - 1 + count($same)) % count($same)];
$next = $same[($pos + 1) % count($same)];

$story   = $p['story'][$L];
$learned = count($story) > 2 ? array_pop($story) : '';
$canon   = 'https://yanislameche.fr/' . project_url($slug, $lang);
$ogImg   = 'https://yanislameche.fr/' . ($p['img'] ?? 'assets/img/projets/aura/pitch.webp');
$back    = $T['home_url'] . ($p['kind'] === 'but' ? '#but' : '#perso');

render_head($p['title'][$L] . ' · Yanis Lameche', $p['summary'][$L], $canon, $ogImg, 'page page--' . $p['kind']);
render_nav(false);
?>
<main id="main" class="proj">
  <header class="proj__head wrap">
    <a class="proj__back" href="<?= e($back) ?>"><?= icon('arrow-left') ?><?= e($T['p_back']) ?></a>
    <p class="proj__code"><?= e($T['p_kind'][$p['kind']]) ?> <span><?= e($p['code']) ?></span></p>
    <h1 class="proj__title"><?= e($p['title'][$L]) ?></h1>
    <p class="proj__sum"><?= e($p['summary'][$L]) ?></p>
    <dl class="proj__facts">
      <div><dt><?= e($T['p_period']) ?></dt><dd><?= e($p['period'][$L]) ?></dd></div>
      <div><dt><?= e($T['p_role']) ?></dt><dd><?= e($p['role'][$L]) ?></dd></div>
      <div><dt><?= e($T['p_status']) ?></dt><dd><?php if ($p['status'] === 'live'): ?><span class="dot dot--ok" aria-hidden="true"></span><?= e($T['p_live']) ?><?php else: ?><?= e($T['p_done']) ?><?php endif; ?></dd></div>
    </dl>
  </header>

  <figure class="proj__hero wrap<?= empty($p['img']) ? ' proj__hero--cover' : '' ?>" data-reveal-img>
    <?= project_media($p, '', false) ?>
    <?php if (!project_has_img($p)): ?><figcaption><?= e($T['p_nophoto']) ?></figcaption><?php endif; ?>
  </figure>

  <div class="proj__body wrap">
    <div class="proj__story">
      <h2 class="sub__title"><?= e($T['p_story']) ?></h2>
      <?php foreach ($story as $para): ?>
        <p data-reveal><?= e($para) ?></p>
      <?php endforeach; ?>
      <?php if ($learned !== ''): ?>
        <blockquote class="proj__learned" data-reveal>
          <p class="proj__learned-k"><?= e($T['p_learned']) ?></p>
          <p><?= e($learned) ?></p>
        </blockquote>
      <?php endif; ?>
    </div>
    <aside class="proj__aside">
      <h2 class="sub__title"><?= e($T['p_stack']) ?></h2>
      <ul class="chips">
        <?php foreach ($p['stack'] as $s): ?><li><?= e(is_array($s) ? $s[$L] : $s) ?></li><?php endforeach; ?>
      </ul>
      <?php if (!empty($p['links'])): ?>
        <h2 class="sub__title"><?= e($T['p_links']) ?></h2>
        <ul class="proj__links">
          <?php foreach ($p['links'] as [$lf, $le, $url]): ?>
            <li><a href="<?= e($url) ?>" target="_blank" rel="noopener"><?= e($L ? $le : $lf) ?><?= icon('arrow-up-right') ?></a></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <?php if (!empty($p['shop'])): ?>
        <h2 class="sub__title"><?= e($T['p_shop']) ?></h2>
        <dl class="proj__shop">
          <?php foreach ($p['shop'] as [$item, $shops]): ?>
            <dt><?= e($item) ?></dt>
            <dd><?php foreach ($shops as [$shop, $url]): ?><a href="<?= e($url) ?>" target="_blank" rel="noopener nofollow"><?= img_tag(shop_logo($shop), '', 'shop-logo') ?><?= e($shop) ?><?= icon('arrow-up-right') ?></a><?php endforeach; ?></dd>
          <?php endforeach; ?>
        </dl>
      <?php endif; ?>
    </aside>
  </div>

  <?php if (!empty($p['gallery'])): ?>
  <section class="proj__gallery wrap" id="galerie" aria-label="<?= e($T['p_gallery']) ?>">
    <?php foreach (project_gallery($p, $L) as $g): ?>
      <figure class="<?= $g['wide'] ? 'is-wide' : '' ?><?= $g['cap'] !== '' ? ' is-cap' : '' ?>" data-reveal-img>
        <a href="<?= e($g['src']) ?>" target="_blank" rel="noopener" aria-label="<?= e($T['p_zoom'] . ($g['cap'] !== '' ? ' : ' . $g['cap'] : '')) ?>"><?= img_tag($g['src'], '') ?></a>
        <?php if ($g['cap'] !== ''): ?><figcaption><?= e($g['cap']) ?></figcaption><?php endif; ?>
      </figure>
    <?php endforeach; ?>
  </section>
  <?php endif; ?>

  <nav class="proj__pager wrap" aria-label="<?= e($T['p_prev']) ?> / <?= e($T['p_next']) ?>">
    <a class="pager pager--prev" href="<?= e(project_url($prev, $lang)) ?>">
      <span class="pager__k"><?= icon('arrow-left') ?><?= e($T['p_prev']) ?></span>
      <span class="pager__t"><?= e($PROJECTS[$prev]['title'][$L]) ?></span>
    </a>
    <a class="pager pager--next" href="<?= e(project_url($next, $lang)) ?>">
      <span class="pager__k"><?= e($T['p_next']) ?><?= icon('arrow-right') ?></span>
      <span class="pager__t"><?= e($PROJECTS[$next]['title'][$L]) ?></span>
    </a>
  </nav>
</main>
<?php
render_footer();
render_scripts();

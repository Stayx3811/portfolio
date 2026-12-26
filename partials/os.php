<?php
/* =====================================================================
   Version bureau du portfolio, page d'accueil du site :
   index.php (= /), /?lang=en|es|it|de|zh, /?app=cyber
   ---------------------------------------------------------------------
   Un ecran de demarrage (initiales YL) qui precharge les apps, une barre
   des menus toujours visible, un Dock avec le nom des apps et des fenetres
   qu'on deplace, reduit (effet genie) et agrandit. Moi et Parcours
   s'ouvrent au demarrage sur ordinateur.
   Sur telephone, un ecran d'accueil sur deux pages (widgets, dossiers
   BUT / Perso), la recherche, le selecteur d'apps ouvertes et des apps
   plein ecran gardees en vie.
   Le contenu de chaque app est rendu ici dans un <template>, puis clone
   par assets/js/os.js. Les donnees (projets, fiches cyber, textes) sont
   dans le bloc JSON #os-data. Memes textes que l'accueil classique :
   data/i18n*.php (cle 'os' pour l'interface), data/projects*.php.
   Le site classique reste en ligne : classique.php (francais), en.php,
   es.php, it.php, de.php, zh.php. L'appelant pose $lang avant l'include.
   ===================================================================== */

require __DIR__ . '/bootstrap.php';

$APPS  = require __DIR__ . '/../data/apps.php';
$TOOLS = require __DIR__ . '/../data/tools.php';
$CYI   = require __DIR__ . '/../data/cyber_i18n.php';
$C     = $CYI[$lang] ?? $CYI['en'];
$O     = $T['os'];
$CAT_COLORS = ['reseau' => '#22D3EE', 'cyber' => '#F472B6', 'systeme' => '#A78BFA', 'dev' => '#F5B544', 'hardware' => '#34D399'];
$SW_COLORS  = ['#A78BFA', '#22D3EE', '#F5B544', '#F472B6', '#34D399'];
/* accueil du site dans chaque langue : / pour le francais, /?lang=xx sinon */
$osUrl      = static fn(string $code): string => './' . ($code !== 'fr' ? '?lang=' . $code : '');
$osAbs      = static fn(string $code): string => 'https://yanislameche.fr/' . ($code !== 'fr' ? '?lang=' . $code : '');
$canonical  = $osAbs($lang);
$JSON = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

/* projets : Finder, dossiers du telephone, terminal, globe. La fiche complete se lit dans l'app :
   aucun lien du bureau ne mene a projet.php, qui a l'habillage du site classique. */
$osProj = static fn(string $slug): string => $osUrl($lang) . ($lang !== 'fr' ? '&' : '?') . 'app=projets&p=' . rawurlencode($slug);
$sized  = static function (string $path): array {   // [chemin, largeur, hauteur], pour reserver la place de l'image
    $d = @getimagesize(__DIR__ . '/../' . $path) ?: [0, 0];
    return [$path, $d[0], $d[1]];
};
$PJ = [];
foreach ($PROJECTS as $slug => $p) {
    $img = project_has_img($p) ? $p['img'] : '';
    $th  = $img !== '' ? preg_replace('/\.(webp|jpe?g|png)$/i', '-thumb.webp', $img) : '';
    if ($th !== '' && !is_file(__DIR__ . '/../' . $th)) $th = $img;
    $PJ[] = [
        's' => $slug, 't' => $p['title'][$L], 'd' => $p['summary'][$L], 'k' => $p['kind'], 'c' => $p['cat'],
        'p' => $p['period'][$L], 'code' => $p['kind'] === 'but' ? ($p['code'] ?? '') : '', 'i' => $img !== '' ? $sized($img) : null, 'th' => $th,
        'u' => $osProj($slug), 'ro' => $p['role'][$L], 'y' => $p['story'][$L],
        'ln' => array_map(fn($l) => [$l[$L ? 1 : 0], $l[2]], $p['links'] ?? []), 'g' => array_map('array_values', project_gallery($p, $L)),
        'sh' => isset($p['shop']) ? array_map(fn($it) => [$it[0], array_map(fn($s) => [$s[0], $s[1], shop_logo($s[0])], $it[1])], $p['shop']) : null, 'live' => ($p['status'] ?? '') === 'live',
        'st' => implode(' · ', array_map(fn($s) => is_array($s) ? $s[$L] : $s, $p['stack'] ?? [])),
    ];
}
/* fiches cyber : titres et liens du graphe (le contenu est demande a cyber.php?part=1) */
$G = json_decode((string)@file_get_contents(__DIR__ . '/../data/cyber/graph.json'), true) ?: ['nodes' => [], 'links' => []];
$CYN = array_map(fn($n) => ['id' => $n['id'], 't' => $n['title'], 'c' => $n['category'] ?? '', 's' => $n['source'] ?? ''] + ($lang === 'fr' && isset($n['title_fr']) ? ['f' => $n['title_fr']] : []), $G['nodes']);
$CYL = array_map(fn($l) => [$l['source'], $l['target']], $G['links']);
/* globe : meme format que l'accueil */
$short = static fn(string $t) => trim(preg_split('/\s*[:,(]\s*/u', $t)[0]);
$GLOBE = []; $seen = [];
foreach ($PROJECTS as $slug => $p) {
    $seen[$p['cat']] = ($seen[$p['cat']] ?? 0) + 1;
    $GLOBE[] = ['t' => $short($p['title'][$L]), 's' => $slug, 'u' => $osProj($slug), 'c' => $CAT_COLORS[$p['cat']], 'l' => $seen[$p['cat']] <= 3];
}
$DATA = [
    'lang' => $lang, 'locale' => $T['html_lang'], 'os' => $O, 'projects' => $PJ,
    'cats' => $T['proj_cats'], 'kinds' => $T['proj_filters'], 'colors' => $CAT_COLORS,
    'cyber' => ['nodes' => $CYN, 'links' => $CYL, 'cats' => $C['cats'], 'fr' => $lang === 'fr' && !empty($_SESSION['cy_fr'])],
    'pj' => array_map(fn($k) => $T['p_' . $k], array_combine($pk = ['role', 'period', 'status', 'live', 'done', 'story', 'learned', 'stack', 'links', 'gallery', 'zoom', 'close', 'shop', 'prev', 'next'], $pk)),
    'whoami' => $T['hero_lead'], 'osUrls' => array_combine(array_keys(LANGS), array_map($osUrl, array_keys(LANGS))),
    'classic' => LANGS[$lang][1], 'login' => 'login.php',
];
/* icone de chaque app, facon macOS : tuile en degrade (--t en haut, --b en bas, dans os.css), glyphe
   blanc et details dans la teinte de l'app (--ink). Parcours et Site classique prennent l'inverse :
   tuile claire, glyphe en couleur. SVG 64 x 64, dessins propres au site. Classes : w aplat blanc,
   w2 blanc attenue, i aplat teinte, i2 teinte attenuee, is trait teinte, is2 trait attenue, ws trait
   blanc, a aplat accent, as trait accent, gr gris des lignes de texte. */
$glyph = static fn(string $body): string => '<svg class="glyph" viewBox="0 0 64 64" aria-hidden="true" focusable="false">' . $body . '</svg>';
$APP_ICON = [
    'projets' => $glyph('<path class="w2" d="M8 19a4 4 0 0 1 4-4h12.5l5 5H52a4 4 0 0 1 4 4v6H8z"/><path class="w" d="M8 28a3.5 3.5 0 0 1 3.5-3.5h41A3.5 3.5 0 0 1 56 28v20a4 4 0 0 1-4 4H12a4 4 0 0 1-4-4z"/><rect class="i" x="16" y="38" width="15" height="4.5" rx="2.25"/>'),
    'moi' => $glyph('<rect class="w" x="7" y="13" width="50" height="38" rx="6"/><circle class="i" cx="21" cy="27" r="5.5"/><path class="i" d="M12.5 43c1.4-4.8 4.8-7.3 8.5-7.3s7.1 2.5 8.5 7.3z"/><rect class="i2" x="35" y="23" width="15" height="3.6" rx="1.8"/><rect class="i2" x="35" y="30.2" width="15" height="3.6" rx="1.8"/><rect class="i2" x="35" y="37.4" width="10" height="3.6" rx="1.8"/>'),
    'skills' => $glyph('<rect class="w" x="8" y="13" width="48" height="16" rx="4"/><rect class="w" x="8" y="35" width="48" height="16" rx="4"/><path class="i" d="M14 18.5h4.5v5H14zM21.5 18.5H26v5h-4.5zM29 18.5h4.5v5H29zM36.5 18.5H41v5h-4.5zM14 40.5h4.5v5H14zM21.5 40.5H26v5h-4.5zM29 40.5h4.5v5H29zM36.5 40.5H41v5h-4.5z"/><circle class="led" cx="46.5" cy="21" r="2.1"/><circle class="i" cx="51" cy="21" r="2.1"/><circle class="led" cx="46.5" cy="43" r="2.1"/><circle class="i2" cx="51" cy="43" r="2.1"/>'),
    'cyber' => $glyph('<path class="w" d="M32 7.5 51.5 14.5v15c0 11.8-8.2 21-19.5 26-11.3-5-19.5-14.2-19.5-26v-15z"/><circle class="i" cx="32" cy="26.5" r="5.2"/><path class="i" d="M29.1 29.5h5.8l1.5 10.8h-8.8z"/>'),
    'parcours' => $glyph('<path class="as" stroke-opacity=".35" d="M19 18v28"/><circle class="a" cx="19" cy="16" r="5.2"/><circle class="a" cx="19" cy="32" r="5.2"/><circle class="a" cx="19" cy="48" r="5.2"/><rect class="gr" x="30" y="13.8" width="22" height="4.4" rx="2.2"/><rect class="gr" x="30" y="29.8" width="16" height="4.4" rx="2.2"/><rect class="gr" x="30" y="45.8" width="12" height="4.4" rx="2.2"/>'),
    'contact' => $glyph('<rect class="w" x="8" y="15" width="48" height="34" rx="5.5"/><path class="is2" d="M11.5 45.5 26 33M52.5 45.5 38 33"/><path class="is" d="M11.5 19.5 32 34.5l20.5-15"/>'),
    'globe' => $glyph('<circle class="w" cx="32" cy="32" r="21"/><ellipse class="is2" cx="32" cy="32" rx="9" ry="21"/><path class="is2" d="M11.5 25h41M11.5 39h41"/><path class="is" d="M22.5 21l14 6.5 7 13.5"/><circle class="i" cx="22.5" cy="21" r="3"/><circle class="i" cx="36.5" cy="27.5" r="3"/><circle class="i" cx="43.5" cy="41" r="3"/>'),
    'aura' => $glyph('<circle class="is" fill="#fff" fill-opacity=".08" cx="32" cy="33" r="20"/><circle class="is2" cx="32" cy="33" r="11"/><path class="i" fill-opacity=".6" d="M32 33V13a20 20 0 0 1 17.3 10z"/><path class="ws" d="M32 33l17.3-10"/><circle class="w" cx="32" cy="33" r="2.7"/><circle class="w" cx="40" cy="21.5" r="2.4"/>'),
    'terminal' => $glyph('<rect class="scr" x="8" y="12" width="48" height="40" rx="5"/><path class="w" fill-opacity=".14" d="M8 17a5 5 0 0 1 5-5h38a5 5 0 0 1 5 5v4H8z"/><path class="is" d="M17 30.5l7 6-7 6"/><path class="ws" d="M28.5 43.5h12"/>'),
    'classic' => $glyph('<rect class="w" x="7" y="12" width="50" height="40" rx="5"/><path class="bar" d="M7 17a5 5 0 0 1 5-5h40a5 5 0 0 1 5 5v4H7z"/><circle fill="#FF5F57" cx="13" cy="16.5" r="1.9"/><circle fill="#FEBC2E" cx="18.5" cy="16.5" r="1.9"/><circle fill="#28C840" cx="24" cy="16.5" r="1.9"/><rect class="gr" x="14" y="28" width="24" height="3.8" rx="1.9"/><rect class="gr" x="14" y="35.2" width="36" height="3.8" rx="1.9"/><rect class="gr" x="14" y="42.4" width="28" height="3.8" rx="1.9"/>'),
    'wish' => $glyph('<path class="w" d="M19.5 9h25a3.5 3.5 0 0 1 3.5 3.5V55l-16-9.5L16 55V12.5A3.5 3.5 0 0 1 19.5 9z"/><path class="i" d="M32 16.5l2.35 6.2 6.6.3-5.17 4.15 1.75 6.4L32 30l-5.53 3.55 1.75-6.4L23.05 23l6.6-.3z"/>'),
    'dash' => $glyph('<rect class="w" x="10" y="10" width="19" height="24" rx="4"/><rect class="w2" x="35" y="10" width="19" height="13" rx="4"/><rect class="w" x="35" y="29" width="19" height="25" rx="4"/><rect class="w2" x="10" y="40" width="19" height="14" rx="4"/><path class="is" d="M39.5 46.5l3.8-4.6 3.8 2.8 3.4-5"/>') . '<span class="appicon__lock">' . icon('lock') . '</span>',
    'lang' => $glyph('<path class="w2" d="M34 26h18a4 4 0 0 1 4 4v12a4 4 0 0 1-4 4h-2v6.5L42.5 46H34a4 4 0 0 1-4-4V30a4 4 0 0 1 4-4z"/><path class="w" d="M12 11h22a4 4 0 0 1 4 4v15a4 4 0 0 1-4 4H22l-7 6.5V34h-3a4 4 0 0 1-4-4V15a4 4 0 0 1 4-4z"/><path class="is" d="M17 29.5l6-13 6 13M19.3 25h7.4"/><path class="is2" d="M41 35h9M41 40.5h5"/>'),
];
/* Dock du bureau : apps, puis apres le separateur le terminal et les deux liens (espace prive, site classique) */
$DOCK = ['projets', 'moi', 'skills', 'cyber', 'parcours', 'contact', 'globe', 'aura', 'wish'];
$appIcon = static fn(string $id, string $extra = '') => '<span class="appicon appicon--' . $id . ($extra !== '' ? ' ' . $extra : '') . '" aria-hidden="true">' . $APP_ICON[$id] . '</span>';
/* une case du Dock : icone, bulle avec le nom de l'app au-dessus, point des apps ouvertes dessous.
   Le nom court sous l'icone ne sert qu'aux ecrans tactiles, qui n'ont pas de survol (os.css). */
$dockApp = static function (string $id, string $href = '') use ($O, $appIcon): string {
    $full = $O['apps'][$id]; $short = $O['short'][$id];
    $label = $id === 'dash' ? $full . ' : ' . $O['dash_note'] : $full;
    $in = '<span class="dock__ic">' . $appIcon($id) . '</span>'
        . '<span class="dock__name" aria-hidden="true">' . e($short) . '</span>'
        . '<span class="dock__dot" aria-hidden="true"></span>'
        . '<span class="dock__tip" aria-hidden="true">' . e($full) . '</span>';
    return $href !== ''
        ? '<a class="dock__app" href="' . e($href) . '" aria-label="' . e($label) . '">' . $in . '</a>'
        : '<button type="button" class="dock__app" data-open="' . e($id) . '" data-dock-app="' . e($id) . '" aria-label="' . e($label) . '">' . $in . '</button>';
};
/* liste d'envies : prix au format de la langue */
$WISH = $APPS['wish'];
$euro = static fn(float $v): string => in_array($lang, ['en', 'zh'], true)
    ? '€' . number_format($v, 2, '.', ',')
    : number_format($v, 2, ',', "\u{202F}") . "\u{00A0}€";
/* images chargees pendant l'ecran de demarrage (le JS choisit selon l'appareil) */
$thumbs = array_values(array_unique(array_filter(array_column($PJ, 'th'))));
$DATA['preload'] = [
    'common' => array_merge(['assets/img/projets/aura/pitch-square.webp', 'assets/img/me/yanis-profil-sm.webp', 'assets/img/tools/si-obsidian.svg'], $thumbs),
    'desktop' => ['assets/img/os/wall-desk.webp', 'assets/img/projets/aura/demontage/grand/000.webp'],
    'mobile' => ['assets/img/os/wall-phone.webp', 'assets/img/projets/aura/demontage/petit/000.webp'],
];
?>
<!DOCTYPE html>
<html lang="<?= e($T['html_lang']) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($T['title']) ?></title>
<meta name="description" content="<?= e($T['meta_desc']) ?>">
<meta name="author" content="Yanis Lameche">
<meta name="theme-color" content="#0b0c1e">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php foreach (array_keys(LANGS) as $code): ?>
<link rel="alternate" hreflang="<?= e($code) ?>" href="<?= e($osAbs($code)) ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= e($osAbs('fr')) ?>">
<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:title" content="<?= e($T['title']) ?>">
<meta property="og:description" content="<?= e($T['meta_desc']) ?>">
<meta property="og:locale" content="<?= e($T['og_locale']) ?>">
<meta property="og:image" content="https://yanislameche.fr/assets/img/os/wall-desk.webp">
<link rel="preload" href="assets/fonts/InstrumentSans-Variable.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/BricolageGrotesque-Variable.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('assets/css/os.css')) ?>">
</head>
<body class="os">
<script nonce="<?= e($CSP_NONCE) ?>">(function(){try{if(localStorage.getItem('theme')==='light')document.body.classList.add('light');if(sessionStorage.getItem('os-booted'))document.body.classList.add('is-booted');}catch(e){}document.documentElement.classList.add('js');})();</script>
<a class="os-skip" href="<?= e(LANGS[$lang][1]) ?>"><?= e($O['skip_link']) ?></a>

<?php /* ---------------- ecran de demarrage ---------------- */ ?>
<div class="boot" data-boot>
  <p class="boot__logo" aria-hidden="true">YL</p>
  <div class="boot__bar" role="progressbar" aria-label="<?= e($O['boot']) ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" data-boot-bar><span></span></div>
</div>

<?php /* ---------------- barre des menus (toujours visible) ---------------- */ ?>
<header class="mb" data-mb>
  <nav class="mb__left" aria-label="<?= e($O['menu']['go']) ?>">
    <div class="mb__menu">
      <button type="button" class="mb__btn mb__logo" aria-haspopup="true" aria-expanded="false" data-menu="sys" aria-label="<?= e($O['m_about']) ?>">YL</button>
      <div class="pop" role="menu" data-pop="sys" hidden>
        <button type="button" role="menuitem" data-open="about"><?= e($O['m_about']) ?></button>
        <hr>
        <button type="button" role="menuitem" data-act="theme"><?= e($O['m_theme']) ?></button>
        <a role="menuitem" href="<?= e(LANGS[$lang][1]) ?>"><?= e($O['m_classic']) ?></a>
      </div>
    </div>
    <strong class="mb__app" data-mb-app>Yanis Lameche</strong>
    <div class="mb__menu mb__hide-s">
      <button type="button" class="mb__btn" aria-haspopup="true" aria-expanded="false" data-menu="file"><?= e($O['menu']['file']) ?></button>
      <div class="pop" role="menu" data-pop="file" hidden>
        <button type="button" role="menuitem" data-act="close"><?= e($O['m_close']) ?></button>
        <button type="button" role="menuitem" data-act="close-all"><?= e($O['m_close_all']) ?></button>
      </div>
    </div>
    <div class="mb__menu mb__hide-s">
      <button type="button" class="mb__btn" aria-haspopup="true" aria-expanded="false" data-menu="window"><?= e($O['menu']['window']) ?></button>
      <div class="pop" role="menu" data-pop="window" hidden>
        <button type="button" role="menuitem" data-act="min"><?= e($O['m_min']) ?></button>
        <button type="button" role="menuitem" data-act="zoom"><?= e($O['m_zoom']) ?></button>
        <hr>
        <div data-winlist></div>
      </div>
    </div>
    <div class="mb__menu mb__hide-s">
      <button type="button" class="mb__btn" aria-haspopup="true" aria-expanded="false" data-menu="go"><?= e($O['menu']['go']) ?></button>
      <div class="pop" role="menu" data-pop="go" hidden>
        <?php foreach (array_merge($DOCK, ['terminal']) as $id): ?>
          <button type="button" role="menuitem" data-open="<?= e($id) ?>"><?= $appIcon($id, 'appicon--xs') ?><?= e($O['apps'][$id]) ?></button>
        <?php endforeach; ?>
        <hr>
        <a role="menuitem" href="login.php"><?= $appIcon('dash', 'appicon--xs') ?><?= e($O['apps']['dash']) ?></a>
      </div>
    </div>
    <div class="mb__menu mb__hide-s">
      <button type="button" class="mb__btn" aria-haspopup="true" aria-expanded="false" data-menu="help"><?= e($O['menu']['help']) ?></button>
      <div class="pop" role="menu" data-pop="help" hidden>
        <button type="button" role="menuitem" data-open="about"><?= e($O['m_about']) ?></button>
        <button type="button" role="menuitem" data-open="terminal"><?= e($O['apps']['terminal']) ?> : help</button>
      </div>
    </div>
  </nav>
  <div class="mb__right">
    <div class="mb__menu">
      <button type="button" class="mb__btn mb__lang" aria-haspopup="true" aria-expanded="false" data-menu="lang" aria-label="<?= e($O['m_lang']) ?> : <?= e(LANGS[$lang][0]) ?>"><?= flag($lang) ?><span><?= e(strtoupper($lang)) ?></span></button>
      <div class="pop pop--right" role="menu" data-pop="lang" hidden>
        <?php foreach (LANGS as $code => [$name]): ?>
          <a role="menuitem" href="<?= e($osUrl($code)) ?>" hreflang="<?= e($code) ?>" lang="<?= e($code) ?>" data-lang-link<?= $code === $lang ? ' aria-current="true"' : '' ?>><?= flag($code) ?><?= e($name) ?><?= $code === $lang ? icon('check') : '' ?></a>
        <?php endforeach; ?>
      </div>
    </div>
    <button type="button" class="mb__btn mb__theme" data-act="theme" aria-label="<?= e($O['m_theme']) ?>"><?= icon('moon') ?><?= icon('sun') ?></button>
    <span class="mb__clock" data-clock></span>
  </div>
</header>

<?php /* ---------------- bureau ---------------- */ ?>
<main class="desk" id="desk" data-desk>
  <h1 class="sr-only"><?= e($O['title']) ?></h1>
  <section class="widgets" aria-label="Widgets">
    <div class="wg wg--clock" aria-hidden="true"><span class="wg__time" data-wg-time></span><span class="wg__date" data-wg-date></span></div>
    <div class="wg wg--now">
      <h2 class="wg__h"><?= e($O['w_now']) ?></h2>
      <ul>
        <?php foreach (array_slice($T['now'], 0, 4) as [$name, $desc, $since, $target, $ico]): ?>
          <li><?php if (str_starts_with($target, 'p:')): ?><button type="button" data-open-project="<?= e(substr($target, 2)) ?>"><?php else: ?><button type="button" data-open="parcours"><?php endif; ?><span class="wg__n"><?= e($name) ?></span><span class="wg__s"><?= e($since) ?></span></button></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <button type="button" class="wg wg--aura" data-open="aura">
      <img src="assets/img/projets/aura/pitch-square.webp" alt="" width="800" height="800" loading="lazy" decoding="async">
      <span class="wg__lab"><?= icon('radar') ?><?= e($O['apps']['aura']) ?></span>
    </button>
  </section>
  <div class="wins" data-wins></div>
</main>

<?php /* ---------------- Dock ---------------- */ ?>
<nav class="dock" aria-label="<?= e($O['dock']) ?>" data-dock>
  <ul class="dock__list">
    <?php foreach ($DOCK as $id): ?>
      <li class="dock__item"><?= $dockApp($id) ?></li>
    <?php endforeach; ?>
    <li class="dock__sep" aria-hidden="true"></li>
    <li class="dock__item"><?= $dockApp('terminal') ?></li>
    <li class="dock__item"><?= $dockApp('dash', 'login.php') ?></li>
    <li class="dock__item"><?= $dockApp('classic', LANGS[$lang][1]) ?></li>
  </ul>
</nav>

<?php /* ---------------- ecran d'accueil du telephone ----------------
   Deux pages : la premiere garde ce qu'un recruteur ou un enseignant cherche
   (dossiers de projets, competences, fiches cyber ; AURA est en widget), la seconde le reste.
   Glisser vers le bas ouvre la recherche, glisser depuis le bas les apps ouvertes. */
$IOS_PAGES = [['skills', 'cyber'], ['aura', 'globe', 'terminal', 'wish', 'dash', 'classic', 'lang']];
$iosApp = static function (string $id) use ($O, $appIcon, $lang): string {
    if ($id === 'lang') return '<button type="button" class="ios__app" data-menu-lang>' . $appIcon('lang') . '<span class="ios__name">' . e($O['m_lang']) . '</span></button>';
    $in = $appIcon($id) . '<span class="ios__name">' . e($O['short'][$id]) . '</span>';
    if ($id === 'dash') return '<a class="ios__app" href="login.php" aria-label="' . e($O['apps']['dash'] . ' : ' . $O['dash_note']) . '">' . $in . '</a>';
    if ($id === 'classic') return '<a class="ios__app" href="' . e(LANGS[$lang][1]) . '" aria-label="' . e($O['apps']['classic']) . '">' . $in . '</a>';
    return '<button type="button" class="ios__app" data-open="' . e($id) . '" aria-label="' . e($O['apps'][$id]) . '">' . $in . '</button>';
};
?>
<div class="ios" data-ios>
  <div class="ios__wall" aria-hidden="true"></div>
  <div class="ios__status" aria-hidden="true"><span class="ios__time" data-ios-time></span><span class="ios__icons"><i class="ios__sig"></i><?= icon('wifi') ?><i class="ios__bat"></i></span></div>
  <div class="ios__pages" data-ios-pages>
    <section class="ios__page" aria-label="<?= e(sprintf($O['page'], 1, 2)) ?>">
      <div class="ios__widgets">
        <div class="iw iw--cal">
          <p class="iw__day" data-iw-day></p><p class="iw__num" data-iw-num></p>
          <h2 class="iw__h"><?= e($O['w_now']) ?></h2>
          <ul><?php foreach (array_slice($T['now'], 0, 2) as [$name]): ?><li><?= e($name) ?></li><?php endforeach; ?></ul>
        </div>
        <button type="button" class="iw iw--aura" data-open="aura">
          <img src="assets/img/projets/aura/pitch-square.webp" alt="" width="800" height="800" decoding="async">
          <span class="iw__lab"><?= e($O['apps']['aura']) ?></span>
        </button>
      </div>
      <ul class="ios__grid">
        <?php foreach (['but', 'perso'] as $fk): $fp = array_values(array_filter($PJ, fn($x) => $x['k'] === $fk)); ?>
          <li><button type="button" class="ios__app" data-folder="<?= e($fk) ?>"><span class="ios__folder" aria-hidden="true">
            <?php foreach (array_slice($fp, 0, 9) as $x): ?><span style="--cc:<?= e($CAT_COLORS[$x['c']]) ?>"><?php if ($x['th'] !== ''): ?><img src="<?= e($x['th']) ?>" alt="" decoding="async"><?php endif; ?></span><?php endforeach; ?>
          </span><span class="ios__name"><?= e($O['folder_' . $fk]) ?></span></button></li>
        <?php endforeach; ?>
        <?php foreach ($IOS_PAGES[0] as $id): ?><li><?= $iosApp($id) ?></li><?php endforeach; ?>
      </ul>
    </section>
    <section class="ios__page" aria-label="<?= e(sprintf($O['page'], 2, 2)) ?>">
      <ul class="ios__grid">
        <?php foreach ($IOS_PAGES[1] as $id): ?><li><?= $iosApp($id) ?></li><?php endforeach; ?>
      </ul>
    </section>
  </div>
  <button type="button" class="ios__search" data-ios-search><span class="ios__search-t"><?= icon('search') ?><?= e($O['search']) ?></span><span class="ios__dots" aria-hidden="true"><i class="is-on"></i><i></i></span></button>
  <nav class="ios__dock" aria-label="Dock">
    <?php foreach (['projets', 'moi', 'parcours', 'contact'] as $id): ?><?= $iosApp($id) ?><?php endforeach; ?>
  </nav>
  <button type="button" class="ios__edge" data-ios-edge aria-label="<?= e($O['switcher']) ?>"><span></span></button>

  <div class="folder" data-folder-view hidden>
    <div class="folder__panel" role="dialog" aria-modal="true" aria-labelledby="folder-title">
      <h2 class="folder__title" id="folder-title" data-folder-title></h2>
      <ul class="folder__grid" data-folder-grid></ul>
    </div>
  </div>
  <div class="folder" data-lang-view hidden>
    <div class="folder__panel" role="dialog" aria-modal="true" aria-labelledby="lang-title">
      <h2 class="folder__title" id="lang-title"><?= e($O['m_lang']) ?></h2>
      <ul class="langlist">
        <?php foreach (LANGS as $code => [$name]): ?>
          <li><a href="<?= e($osUrl($code)) ?>" hreflang="<?= e($code) ?>" lang="<?= e($code) ?>"<?= $code === $lang ? ' aria-current="true"' : '' ?>><?= flag($code) ?><?= e($name) ?><?= $code === $lang ? icon('check') : '' ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>

  <?php /* recherche (glisser vers le bas) */ ?>
  <div class="spot" data-spot role="dialog" aria-modal="true" aria-label="<?= e($O['search']) ?>" hidden>
    <div class="spot__panel" data-spot-panel>
      <div class="spot__bar">
        <label class="spot__field"><?= icon('search') ?><span class="sr-only"><?= e($O['spot_ph']) ?></span><input type="search" placeholder="<?= e($O['spot_ph']) ?>" autocomplete="off" autocapitalize="off" spellcheck="false" enterkeyhint="search" data-spot-q></label>
        <button type="button" class="spot__cancel" data-spot-close><?= e($O['cancel']) ?></button>
      </div>
      <div class="spot__res" data-spot-res aria-live="polite"></div>
    </div>
  </div>

  <?php /* apps ouvertes : les cartes sont les apps elles-memes, mises a l'echelle par os.js */ ?>
  <div class="sw" data-sw hidden><p class="sw__empty" data-sw-empty><?= e($O['sw_empty']) ?></p></div>
  <div class="sheets" data-sheets></div>
  <div class="sw-top" data-sw-top role="dialog" aria-modal="true" aria-label="<?= e($O['switcher']) ?>" hidden></div>
</div>

<template id="tpl-sheet">
  <section class="sheet" role="dialog" aria-modal="true">
    <header class="sheet__bar"><button type="button" class="sheet__back" data-sheet-close><?= icon('chevron-left') ?><?= e($O['home']) ?></button><h2 class="sheet__title" data-sheet-title></h2></header>
    <div class="sheet__body" data-sheet-body></div>
    <button type="button" class="sheet__home" data-sheet-home aria-label="<?= e($O['swipe']) ?>"><span></span></button>
  </section>
</template>

<?php /* ================= contenu des apps ================= */ ?>

<template id="tpl-projets">
  <div class="fd" data-fd>
    <aside class="fd__side">
      <p class="fd__h"><?= e($O['apps']['projets']) ?></p>
      <button type="button" class="fd__item" data-f-kind="all" aria-pressed="true"><?= icon('folder') ?><span><?= e($O['all']) ?></span><span class="fd__n"><?= count($PJ) ?></span></button>
      <button type="button" class="fd__item" data-f-kind="but" aria-pressed="false"><?= icon('graduation-cap') ?><span><?= e($T['proj_filters']['but']) ?></span><span class="fd__n"><?= count(array_filter($PJ, fn($x) => $x['k'] === 'but')) ?></span></button>
      <button type="button" class="fd__item" data-f-kind="perso" aria-pressed="false"><?= icon('house') ?><span><?= e($T['proj_filters']['perso']) ?></span><span class="fd__n"><?= count(array_filter($PJ, fn($x) => $x['k'] === 'perso')) ?></span></button>
      <p class="fd__h"><?= e($O['tags']) ?></p>
      <?php foreach ($T['proj_cats'] as $k => $lab): ?>
        <button type="button" class="fd__item" data-f-cat="<?= e($k) ?>" aria-pressed="false"><i class="fd__tag" style="--cc:<?= e($CAT_COLORS[$k]) ?>"></i><span><?= e($lab) ?></span></button>
      <?php endforeach; ?>
    </aside>
    <div class="fd__main">
      <div class="fd__bar">
        <button type="button" class="fd__back" data-f-back aria-label="<?= e($O['back']) ?>" disabled><?= icon('chevron-left') ?></button>
        <strong class="fd__title" data-f-title><?= e($O['all']) ?></strong>
        <label class="fd__search"><?= icon('search') ?><span class="sr-only"><?= e($O['search']) ?></span><input type="search" placeholder="<?= e($O['search']) ?>" data-f-q></label>
      </div>
      <ul class="fd__grid" data-f-grid></ul>
      <article class="fd__detail" data-f-detail hidden></article>
      <p class="fd__status" data-f-status aria-live="polite"></p>
    </div>
  </div>
</template>

<template id="tpl-moi">
  <div class="me">
    <div class="me__head">
      <img class="me__photo" src="assets/img/me/yanis-profil-sm.webp" alt="<?= e($T['moi_alt']) ?>" width="400" height="500">
      <div>
        <h2 class="me__name">Yanis Lameche</h2>
        <p class="me__lead"><?= e($T['hero_lead']) ?></p>
        <p class="me__place"><?= icon('map-pin') ?><?= place_links($T) ?></p>
        <p class="me__links">
          <button type="button" class="is-mail" data-open="contact"><?= icon('mail') ?><?= e($T['contact_title']) ?></button>
          <a class="is-in" href="https://www.linkedin.com/in/yanis-lameche" target="_blank" rel="noopener"><?= icon('linkedin') ?>LinkedIn</a>
          <a class="is-gh" href="https://github.com/Stayx3811" target="_blank" rel="noopener"><?= icon('github') ?>GitHub</a>
        </p>
      </div>
    </div>
    <div class="me__text"><?php foreach ($T['moi_text'] as $para): ?><p><?= e($para) ?></p><?php endforeach; ?></div>
    <dl class="me__facts"><?php foreach ($T['moi_facts'] as [$k, $v]): ?><div><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div><?php endforeach; ?></dl>
    <h3 class="me__h"><?= e($T['hobbies_title']) ?></h3>
    <ul class="me__hob"><?php foreach ($T['hobbies'] as [$ico, $label]): ?><li><?= icon($ico) ?><?= e($label) ?></li><?php endforeach; ?></ul>
  </div>
</template>

<template id="tpl-skills">
  <div class="ss" data-ss>
    <aside class="ss__side">
      <?php foreach ($T['skills'] as $si => [$ico, $name]): ?>
        <button type="button" class="ss__item" data-ss-tab="<?= $si ?>" aria-pressed="<?= $si === 0 ? 'true' : 'false' ?>"><span class="ss__ic" style="--cc:<?= $SW_COLORS[$si] ?>"><?= icon($ico) ?></span><?= e($name) ?></button>
      <?php endforeach; ?>
      <hr>
      <button type="button" class="ss__item" data-ss-tab="tools" aria-pressed="false"><span class="ss__ic" style="--cc:#8E8E93"><?= icon('cpu') ?></span><?= e($T['tools_title']) ?></button>
      <button type="button" class="ss__item" data-ss-tab="daily" aria-pressed="false"><span class="ss__ic" style="--cc:#0A84FF"><?= icon('monitor') ?></span><?= e($T['daily_title']) ?></button>
    </aside>
    <div class="ss__panes">
      <?php foreach ($T['skills'] as $si => [$ico, $name, $full, $items]): ?>
        <section class="ss__pane" data-ss-pane="<?= $si ?>"<?= $si ? ' hidden' : '' ?> style="--cc:<?= $SW_COLORS[$si] ?>">
          <h2 class="ss__name"><?= e($name) ?></h2>
          <p class="ss__full"><?= e($full) ?></p>
          <ul class="ss__chips"><?php foreach ($items as $it): ?><li><?= e($it) ?></li><?php endforeach; ?></ul>
          <h3 class="ss__h"><?= e($T['skills_proof']) ?></h3>
          <ul class="ss__proof">
            <?php foreach ($APPS['proof'][$si] ?? [] as $ps): if (!isset($PROJECTS[$ps])) continue; ?>
              <li><button type="button" data-open-project="<?= e($ps) ?>"><i style="--cc:<?= e($CAT_COLORS[$PROJECTS[$ps]['cat']]) ?>"></i><?= e($PROJECTS[$ps]['title'][$L]) ?><?= icon('chevron-right') ?></button></li>
            <?php endforeach; ?>
          </ul>
        </section>
      <?php endforeach; ?>
      <section class="ss__pane" data-ss-pane="tools" hidden>
        <h2 class="ss__name"><?= e($T['tools_title']) ?></h2>
        <?php foreach ($TOOLS as $g => $items): ?>
          <h3 class="ss__h"><?= e($T['tool_groups'][$g]) ?></h3>
          <ul class="ss__tools"><?php foreach ($items as [$label, $file]): ?><li><img src="assets/img/tools/<?= e($file) ?>" alt="" width="22" height="22" loading="lazy"><?= e($label) ?></li><?php endforeach; ?></ul>
        <?php endforeach; ?>
      </section>
      <section class="ss__pane" data-ss-pane="daily" hidden>
        <h2 class="ss__name"><?= e($T['daily_title']) ?></h2>
        <p class="ss__full"><?= e($T['daily_intro']) ?></p>
        <ul class="ss__daily">
          <?php foreach ($APPS['daily'] as $k => [$logo, $name]): ?>
            <li><span class="ss__logo"><img src="assets/img/tools/<?= e($logo) ?>" alt="" width="24" height="24" loading="lazy"></span><strong><?= e($name) ?></strong><span><?= e($T['daily'][$k]) ?></span></li>
          <?php endforeach; ?>
        </ul>
      </section>
    </div>
  </div>
</template>

<template id="tpl-cyber">
  <div class="ob" data-ob>
    <aside class="ob__side">
      <label class="ob__search"><?= icon('search') ?><span class="sr-only"><?= e($C['search']) ?></span><input type="search" placeholder="<?= e($C['search']) ?>" data-ob-q></label>
<?php if ($lang === 'fr'): ?>      <button type="button" class="ob__tr" role="switch" aria-checked="false" data-cy-tr><?= icon('languages') ?><span><?= e($C['tr_all']) ?></span><i aria-hidden="true"></i></button>
<?php endif; ?>      <nav class="ob__tree" data-ob-tree aria-label="<?= e($C['list_label']) ?>"></nav>
    </aside>
    <div class="ob__main">
      <div class="ob__tabs">
        <button type="button" data-ob-view="list" aria-pressed="false"><?= icon('list') ?><?= e($C['tab_list']) ?></button>
        <button type="button" data-ob-view="note" aria-pressed="true"><?= icon('book-open') ?><?= e($C['tab_note']) ?></button>
        <button type="button" data-ob-view="graph" aria-pressed="false"><?= icon('share-2') ?><?= e($O['graph']) ?></button>
      </div>
      <article class="ob__note" data-ob-note tabindex="-1">
        <h1><?= e($C['home_title']) ?></h1>
        <p><?= e($C['home_p2']) ?></p>
        <p class="ob__warn"><?= icon('shield') ?><?= e($C['warn']) ?></p>
        <p class="ob__credit"><?= e($C['cc']) ?> <?= e($C['mit']) ?></p>
      </article>
      <div class="ob__graph" data-ob-graph hidden><canvas data-ob-canvas></canvas></div>
    </div>
  </div>
</template>

<template id="tpl-parcours">
  <div class="pc">
    <ol class="pc__tl">
      <?php foreach ($T['timeline'] as [$when, $what, $where, $points, $current, $ico, $logo]): ?>
        <li class="pc__it<?= $current ? ' is-current' : '' ?>">
          <span class="pc__dot" aria-hidden="true"><?= papicon($ico) ?></span>
          <p class="pc__when"><?= e($when) ?></p>
          <h3 class="pc__what"><?= e($what) ?></h3>
          <p class="pc__where"><?php if ($logo !== ''): ?><img src="<?= e($logo) ?>" alt="" width="20" height="20" loading="lazy"><?php endif; ?><?= e($where) ?></p>
          <ul class="pc__pts"><?php foreach ($points as $pt): ?><li><?= e($pt) ?></li><?php endforeach; ?></ul>
        </li>
      <?php endforeach; ?>
    </ol>
    <h3 class="pc__h"><?= e($T['cert_title']) ?></h3>
    <ul class="pc__certs">
      <?php foreach ($T['certs'] as [$name, $issuer, $date, $new, $logo]): $logo = $logo !== '' ? $logo : ($APPS['cert_logos'][$name] ?? ''); ?>
        <li class="pc__cert"><span class="pc__logo"><?php if ($logo !== ''): ?><img src="<?= e($logo) ?>" alt="" width="28" height="28" loading="lazy"><?php endif; ?></span><span class="pc__txt"><strong><?= e($name) ?></strong><small><?= e($issuer) ?> · <?= e($date) ?></small></span></li>
      <?php endforeach; ?>
      <li><a class="pc__cert" href="https://www.linkedin.com/in/yanis-lameche/details/certifications/" target="_blank" rel="noopener"><span class="pc__logo pc__logo--in"><?= icon('linkedin') ?></span><span class="pc__txt"><strong><?= e($T['cert_all']) ?></strong><small><?= e($T['cert_see']) ?></small></span></a></li>
    </ul>
  </div>
</template>

<template id="tpl-contact">
  <form class="ml" action="process_contact.php" method="post" novalidate data-os-contact
        data-msg-ok="<?= e($T['f_ok']) ?>" data-msg-err="<?= e($T['f_err']) ?>" data-msg-sending="<?= e($T['f_sending']) ?>" data-msg-captcha="<?= e($T['f_captcha']) ?>">
    <input type="hidden" name="csrf" value="<?= e($_SESSION['contact_csrf']) ?>">
    <input type="hidden" name="lang" value="<?= e($lang) ?>">
    <div class="form__hp" aria-hidden="true"><label for="osf-website"><?= e($T['f_honeypot']) ?></label><input type="text" id="osf-website" name="website" tabindex="-1" autocomplete="off"></div>
    <div class="ml__bar">
      <button class="ml__send" type="submit"<?= $TURNSTILE_SITE_KEY === '' ? ' disabled' : '' ?>><?= icon('send') ?><span data-label><?= e($T['f_send']) ?></span></button>
      <p class="ml__status" role="status" aria-live="polite" data-status></p>
    </div>
    <div class="ml__row"><span class="ml__k"><?= e($T['contact_title']) ?></span><strong>Yanis Lameche</strong></div>
    <div class="ml__row"><label class="ml__k" for="osf-name"><?= e($T['f_name']) ?></label><input id="osf-name" name="name" type="text" required maxlength="80" autocomplete="name"></div>
    <div class="ml__row"><label class="ml__k" for="osf-email"><?= e($T['f_email']) ?></label><input id="osf-email" name="email" type="email" required maxlength="160" autocomplete="email" spellcheck="false"></div>
    <fieldset class="ml__row ml__topics"><legend class="ml__k"><?= e($T['f_topic']) ?></legend>
      <?php $first = true; foreach ($T['f_topics'] as $val => $lab): [$hl, $hp] = $T['f_topic_help'][$val]; ?>
        <label class="ml__topic" style="--tc:<?= e($APPS['topics'][$val] ?? '#22D3EE') ?>"><input type="radio" name="topic" value="<?= e($val) ?>" data-help-label="<?= e($hl) ?>" data-help-ph="<?= e($hp) ?>"<?= $first ? ' checked' : '' ?>><span><?= e($lab) ?></span></label>
      <?php $first = false; endforeach; ?>
    </fieldset>
    <?php $h0 = reset($T['f_topic_help']); ?>
    <label class="sr-only" for="osf-message" data-msg-label><?= e($h0[0]) ?></label>
    <textarea class="ml__msg" id="osf-message" name="message" rows="8" required minlength="10" maxlength="4000" placeholder="<?= e($h0[1]) ?>"></textarea>
    <?php if ($TURNSTILE_SITE_KEY !== ''): ?>
      <div class="ml__ts" data-turnstile data-sitekey="<?= e($TURNSTILE_SITE_KEY) ?>" data-lang="<?= e($lang === 'zh' ? 'zh-cn' : $lang) ?>"></div>
    <?php else: ?>
      <p class="ml__warn"><?= icon('circle-alert') ?><?= e($T['f_noturnstile']) ?></p>
    <?php endif; ?>
    <p class="ml__privacy"><?= e($T['f_privacy_hint']) ?></p>
  </form>
</template>

<template id="tpl-globe">
  <figure class="gl" data-globe>
    <canvas class="gl__cv" data-hero3d role="img" aria-label="<?= e($T['globe_label']) ?>"></canvas>
    <div class="globe__labels" data-globe-labels></div>
    <figcaption class="gl__hint"><?= e($T['globe_hint']) ?></figcaption>
    <script type="application/json" data-globe-data nonce="<?= e($CSP_NONCE) ?>"><?= json_encode($GLOBE, $JSON) ?></script>
  </figure>
</template>

<template id="tpl-aura">
  <div class="au" data-au data-n="101" data-base="assets/img/projets/aura/demontage/">
    <div class="au__stage" data-au-stage>
      <img class="au__img" src="assets/img/projets/aura/demontage/grand/000.webp" alt="<?= e($T['aura_demont_alt']) ?>" width="1000" height="1000" data-au-img>
      <p class="au__cap" aria-live="polite"><strong data-au-t><?= e($T['aura_steps'][0][1]) ?></strong><span data-au-d><?= e($T['aura_steps'][0][2]) ?></span></p>
    </div>
    <div class="au__side">
      <h2 class="au__title"><?= e($PROJECTS['aura']['title'][$L]) ?></h2>
      <p class="au__sum"><?= e($PROJECTS['aura']['summary'][$L]) ?></p>
      <label class="au__range"><span><?= e($O['aura_scrub']) ?></span><input type="range" min="0" max="100" value="0" step="1" data-au-range></label>
      <ol class="au__steps">
        <?php foreach ($T['aura_steps'] as $si => [$sf, $st, $sd]): ?>
          <li><button type="button" data-au-step="<?= (int) $sf ?>" data-title="<?= e($st) ?>" data-desc="<?= e($sd) ?>" aria-pressed="<?= $si === 0 ? 'true' : 'false' ?>"><i aria-hidden="true"></i><?= e($st) ?></button></li>
        <?php endforeach; ?>
      </ol>
      <button type="button" class="au__link" data-open-project="aura"><?= e($O['aura_open']) ?><?= icon('arrow-right') ?></button>
    </div>
  </div>
</template>

<template id="tpl-wish">
  <div class="wl">
    <p class="wl__intro"><?= e($O['wish_intro']) ?></p>
    <ul class="wl__list">
      <?php foreach ($WISH as [$ico, $col, $name, $spec, $shop, $price, $url, $pic]): ?>
        <li class="wl__it">
          <span class="wl__ic wl__ic--pic" aria-hidden="true"><img src="<?= e($pic) ?>" alt="" width="240" height="240" loading="lazy" decoding="async"></span>
          <span class="wl__txt"><strong><?= e($name) ?></strong><small><?= e($spec[$lang === 'fr' ? 0 : 1]) ?></small></span>
          <span class="wl__price"><?= e($euro($price)) ?><small><?php if ($logo = shop_logo($shop)): ?><img class="shopi" src="<?= e($logo) ?>" alt="" width="96" height="96" loading="lazy" decoding="async"><?php endif; ?><?= e($shop) ?></small></span>
          <a class="wl__go" href="<?= e($url) ?>" target="_blank" rel="noopener nofollow" aria-label="<?= e($O['wish_offer'] . ' : ' . $name . ', ' . $shop) ?>"><?= e($O['wish_offer']) ?><?= icon('arrow-up-right') ?></a>
        </li>
      <?php endforeach; ?>
    </ul>
    <p class="wl__total"><span><?= e($O['wish_total']) ?></span><strong><?= e($euro(array_sum(array_column($WISH, 5)))) ?></strong></p>
    <p class="wl__seen"><?= e($O['wish_seen']) ?></p>
  </div>
</template>

<template id="tpl-terminal">
  <div class="tm" data-tm>
    <div class="tm__out" data-tm-out aria-live="polite"></div>
    <form class="tm__line" data-tm-form><label class="tm__ps" for="tm-in">yanis@portfolio ~ %</label><input id="tm-in" type="text" autocomplete="off" autocapitalize="off" spellcheck="false" data-tm-in></form>
  </div>
</template>

<template id="tpl-about">
  <div class="ab">
    <p class="ab__logo" aria-hidden="true">YL</p>
    <h2 class="ab__name">yanislameche.fr</h2>
    <p class="ab__ver"><?= e($O['about_ver']) ?></p>
    <ul class="ab__lines">
      <?php foreach ($O['about_lines'] as $line): ?><li><?= e(sprintf($line, count($PJ))) ?></li><?php endforeach; ?>
    </ul>
    <a class="ab__btn" href="<?= e(LANGS[$lang][1]) ?>"><?= e($O['m_classic']) ?></a>
  </div>
</template>

<script type="application/json" id="os-data" nonce="<?= e($CSP_NONCE) ?>"><?= json_encode($DATA, $JSON) ?></script>
<script src="<?= e(asset('assets/js/os.js')) ?>" defer></script>
</body>
</html>

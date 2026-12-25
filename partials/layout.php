<?php
/* Gabarit commun : <head>, ecran de chargement, navigation, pied de page
   et scripts. Utilise les globales posees par bootstrap.php ($T, $lang,
   $CSP_NONCE) et la constante LANGS. */

if (!defined('PORTFOLIO')) { http_response_code(404); exit; }

/** URL de la meme page dans une autre langue (accueil ou page projet). */
function lang_url(string $to): string
{
    global $LANG_URLS;
    if (isset($LANG_URLS[$to])) return $LANG_URLS[$to];
    return LANGS[$to][1];
}

/** Version bureau (facon macOS) dans la langue donnee : la racine du site. */
function os_url(string $code): string
{
    return './' . ($code !== 'fr' ? '?lang=' . $code : '');
}

function render_head(string $title, string $desc, string $canonical, string $ogImage, string $bodyClass = ''): void
{
    global $T, $lang, $CSP_NONCE;
    ?>
<!DOCTYPE html>
<html lang="<?= e($T['html_lang']) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="author" content="Yanis Lameche">
<meta name="robots" content="index, follow">
<meta name="theme-color" content="#16181c">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php foreach (LANGS as $code => $info): ?>
<link rel="alternate" hreflang="<?= e($code) ?>" href="https://yanislameche.fr/<?= e(lang_url($code)) ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="https://yanislameche.fr/<?= e(lang_url('fr')) ?>">
<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:locale" content="<?= e($T['og_locale']) ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="preload" href="assets/fonts/InstrumentSans-Variable.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/BricolageGrotesque-Variable.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('assets/css/tokens.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('assets/css/portfolio.css')) ?>">
<script type="application/ld+json" nonce="<?= e($CSP_NONCE) ?>">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Person',
    'name' => 'Yanis Lameche',
    'url' => 'https://yanislameche.fr',
    'jobTitle' => $lang === 'fr' ? 'Étudiant BUT Réseaux et Télécommunications, parcours Cybersécurité' : 'BUT Networks and Telecommunications student, Cybersecurity track',
    'worksFor' => ['@type' => 'Organization', 'name' => 'AMGCOM', 'url' => 'https://amgcom.fr'],
    'alumniOf' => ['@type' => 'EducationalOrganization', 'name' => 'IUT de Valence, Université Grenoble Alpes'],
    'hasCredential' => [['@type' => 'EducationalOccupationalCredential', 'name' => 'Fortinet NSE 3 in Cybersecurity']],
    'sameAs' => ['https://www.linkedin.com/in/yanis-lameche', 'https://github.com/Stayx3811'],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>
</script>
</head>
<body class="<?= e($bodyClass) ?>">
<script nonce="<?= e($CSP_NONCE) ?>">
/* Theme pose avant le premier rendu : pas de flash sombre en mode clair.
   Meme cle localStorage que l'espace prive. */
(function(){try{if(localStorage.getItem('theme')==='light')document.body.classList.add('light');}catch(e){}document.documentElement.classList.add('js');})();
</script>
<a class="skip" href="#main"><?= e($T['skip']) ?></a>
<div class="progress" aria-hidden="true"><span></span></div>
<div class="gauge" aria-hidden="true"><pre class="gauge__pre" data-gauge></pre></div>
<?php
}

/** Ecran de chargement facon terminal, joue une fois par session d'onglet.
    Le texte est ecrit par portfolio.js ; sans JS, l'ecran reste masque. */
function render_boot(): void
{
    global $T;
    ?>
<div class="boot" role="status" aria-label="<?= e($T['boot_label']) ?>" data-boot hidden
     data-lines="<?= e(json_encode($T['boot_lines'], JSON_UNESCAPED_UNICODE)) ?>">
  <div class="boot__crt">
    <div class="boot__head" aria-hidden="true">
      <span class="boot__dot boot__dot--r"></span><span class="boot__dot boot__dot--y"></span><span class="boot__dot boot__dot--g"></span>
      <span class="boot__title">yanis@kali: ~</span>
    </div>
    <pre class="boot__log" data-boot-log></pre>
  </div>
  <p class="boot__skip"><?= e($T['boot_skip']) ?></p>
</div>
<?php
}

/* ---------------------------------------------------------------------
   Symbole de Yanis : une invite de terminal qui se transforme par glitch
   en bonhomme, puis en switch reseau, puis revient (toutes les ~4,5 s,
   pilote par portfolio.js). BRAND_MARK = 'switch' garde le switch fixe ;
   en local, ?mark=terminal|switch permet de comparer.
   $where : 'nav' (barre du haut et pied de page) ou 'core' (centre du hero).
   --------------------------------------------------------------------- */
const BRAND_MARK = 'terminal';

function brand_mark_kind(): string
{
    static $kind = null;
    if ($kind !== null) return $kind;
    $kind = BRAND_MARK;
    $local = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true);
    if ($local && in_array($_GET['mark'] ?? '', ['switch', 'terminal'], true)) $kind = $_GET['mark'];
    return $kind;
}

function mark_terminal(string $where): string
{
    if ($where === 'nav') {
        return '<span class="mark mark--term"><span class="mark__prompt">&gt;</span><span class="mark__cursor"></span></span>';
    }
    $l = static fn($cmd) => '<span class="term__p">yanis@lab:~$</span> ' . $cmd;
    return '<div class="core core--term">'
        . '<div class="term__bar"><i></i><i></i><i></i><span>yanis@lab</span></div>'
        . '<pre class="term__body">' . $l('whoami') . "\n" . 'yanis' . "\n"
        . $l('ls ~/lab') . "\n" . '<span class="term__ls">aura  homelab  t-dongle</span>' . "\n"
        . $l('') . '<span class="mark__cursor"></span></pre></div>';
}

function mark_person(string $where): string
{
    /* silhouette au trait : tete, epaules, badge reseau sur la poitrine */
    if ($where === 'nav') {
        return '<svg class="mark mark--person" viewBox="0 0 36 22" focusable="false">'
             . '<circle cx="18" cy="7" r="4.2"/><path d="M8.5 21c.8-5 4.6-7.6 9.5-7.6s8.7 2.6 9.5 7.6"/></svg>';
    }
    return '<div class="core core--person"><svg viewBox="0 0 164 120" focusable="false">'
         . '<circle class="ps__head" cx="82" cy="38" r="20"/>'
         . '<path class="ps__body" d="M38 116c3-27 20-42 44-42s41 15 44 42"/>'
         . '<rect class="ps__badge" x="70" y="90" width="24" height="15" rx="3"/>'
         . '<path class="ps__badge-l" d="M75 97.5h14M82 94v7"/>'
         . '</svg><p class="ps__name">yanis · R&amp;T</p></div>';
}

function mark_switch(string $where): string
{
    if ($where === 'nav') {
        $ports = '';
        for ($i = 0; $i < 4; $i++) {
            $x = 5 + $i * 6.5;
            $ports .= '<rect class="sw__port" x="' . $x . '" y="11" width="5" height="5" rx=".8"/>'
                    . '<circle class="sw__led" style="--d:' . ($i * .35) . 's" cx="' . ($x + 2.5) . '" cy="7.5" r="1.1"/>';
        }
        return '<svg class="mark mark--sw" viewBox="0 0 36 22" focusable="false">'
             . '<rect class="sw__body" x="1" y="2" width="34" height="18" rx="3.5"/>' . $ports . '</svg>';
    }
    $routes = ['moi', 'but', 'perso', 'dip'];
    $ports = '';
    for ($i = 0; $i < 8; $i++) {
        $x = 14 + $i * 17;
        $ports .= '<rect class="sw__port" x="' . $x . '" y="42" width="13" height="12" rx="1.5"/>'
                . '<rect class="sw__notch" x="' . ($x + 4) . '" y="52" width="5" height="2"/>'
                . '<circle class="sw__led sw__led--' . $routes[$i % 4] . '" style="--d:' . round(($i * 7 % 10) * .21, 2) . 's" cx="' . ($x + 6.5) . '" cy="34" r="2.4"/>';
    }
    return '<div class="core core--sw"><svg viewBox="0 0 164 72" focusable="false">'
         . '<rect class="sw__body" x="2" y="2" width="160" height="68" rx="10"/>'
         . '<text class="sw__name" x="14" y="21">lab-sw01</text>'
         . '<circle class="sw__pwr" cx="150" cy="17" r="2.4"/>'
         . $ports . '</svg></div>';
}

function brand_mark(string $where): string
{
    if (brand_mark_kind() === 'switch') {
        return '<span class="morph morph--' . $where . '" aria-hidden="true">' . mark_switch($where) . '</span>';
    }
    /* trois etats empiles dans la meme cellule de grille ; le JS fait tourner .is-on */
    $f = static fn($html, $on = false) => '<span class="morph__f' . ($on ? ' is-on' : '') . '">' . $html . '</span>';
    return '<span class="morph morph--' . $where . '" data-morph aria-hidden="true">'
         . $f(mark_terminal($where), true) . $f(mark_person($where)) . $f(mark_switch($where)) . '</span>';
}

/* icone Papicons de chaque entree de navigation */
const NAV_ICONS = ['top' => 'home-2', 'moi' => 'user', 'projets' => 'grid', 'competences' => 'gears', 'methode' => 'lightbulb',
                   'cyber' => 'lock', 'diplomes' => 'star', 'contact' => 'mail'];

/** Lien d'une entree de nav : ancre de l'accueil, sauf la page Cyber qui est autonome. */
function nav_href(string $id, string $base): string
{
    global $lang;
    return $id === 'cyber' ? page_url('cyber.php', $lang) : $base . '#' . $id;
}

/* Barre du bas sur mobile (facon AURA) : 4 raccourcis + « Plus », qui deplie
   des tuiles et grise/floute le reste de la page (voile + inert, voir JS). */
function render_mobile_bar(string $base): void
{
    global $T, $lang;
    $main = ['top' => $T['nav_home'], 'projets' => $T['nav']['projets'], 'cyber' => $T['nav']['cyber'], 'contact' => $T['nav']['contact']];
    $more = ['moi' => $T['nav']['moi'], 'competences' => $T['nav']['competences'], 'methode' => $T['work_title'], 'diplomes' => $T['nav']['diplomes']];
    ?>
<div class="mveil" data-mveil hidden></div>
<nav class="mbar" aria-label="<?= e($T['nav_label']) ?>" data-mbar>
  <div class="mbar__more" id="mbar-more" data-mbar-more>
    <div class="mbar__more-in">
      <?php foreach ($more as $id => $label): ?>
        <a class="mbar__tile" href="<?= e(nav_href($id, $base)) ?>" data-mbar-link><span class="mbar__tic" aria-hidden="true"><?= papicon(NAV_ICONS[$id]) ?></span><span><?= e($label) ?></span></a>
      <?php endforeach; ?>
      <a class="mbar__tile mbar__tile--wide" href="<?= e(os_url($lang)) ?>"><span class="mbar__tic" aria-hidden="true"><?= papicon('multiples-screens') ?></span><span><?= e($T['to_os']) ?></span></a>
      <a class="mbar__tile mbar__tile--wide" href="login.php"><span class="mbar__tic" aria-hidden="true"><?= papicon('lock') ?></span><span><?= e($T['private']) ?></span></a>
    </div>
  </div>
  <div class="mbar__row">
    <?php foreach ($main as $id => $label): ?>
      <a class="mbar__item" href="<?= e(nav_href($id, $base)) ?>" data-navlink="<?= e($id) ?>" data-mbar-link><span class="mbar__ic" aria-hidden="true"><?= papicon(NAV_ICONS[$id]) ?></span><span class="mbar__txt"><?= e($label) ?></span></a>
    <?php endforeach; ?>
    <button class="mbar__item mbar__plus" type="button" aria-expanded="false" aria-controls="mbar-more" data-mbar-plus
            data-label-open="<?= e($T['menu_open']) ?>" data-label-close="<?= e($T['menu_close']) ?>">
      <span class="mbar__ic" aria-hidden="true"><?= icon('layout-grid') ?></span><span class="mbar__txt"><?= e($T['nav_more']) ?></span></button>
  </div>
</nav>
<?php
}

function render_nav(bool $onHome): void
{
    global $T, $lang;
    $base = $onHome ? '' : $T['home_url'];
    ?>
<header class="nav" data-nav>
  <a class="nav__brand" href="<?= e($T['home_url']) ?>#top"><?= brand_mark('nav') ?><span>Yanis Lameche</span></a>
  <nav class="nav__links" id="navlinks" aria-label="<?= e($T['nav_label']) ?>">
    <?php $i = 0; ?>
    <?php foreach ($T['nav'] as $id => $label): ?>
      <a href="<?= e(nav_href($id, $base)) ?>" data-navlink="<?= e($id) ?>" class="nav__link nav__link--<?= e($id) ?>" style="--i:<?= $i++ ?>"><span class="nav__ic" aria-hidden="true"><?= papicon(NAV_ICONS[$id] ?? 'dot-list') ?></span><span class="nav__txt"><?= e($label) ?></span></a>
    <?php endforeach; ?>
    <span class="nav__ind" aria-hidden="true" data-nav-ind></span>
    <a class="nav__private nav__private--menu nav__os" href="<?= e(os_url($lang)) ?>"><?= icon('monitor') ?><?= e($T['to_os']) ?></a>
    <a class="nav__private nav__private--menu" href="login.php"><?= icon('log-in') ?><?= e($T['private']) ?></a>
  </nav>
  <div class="nav__tools">
    <div class="lang" data-lang>
      <button class="lang__btn" type="button" aria-haspopup="true" aria-expanded="false" aria-controls="lang-menu"
              aria-label="<?= e($T['lang_label'] . ' : ' . LANGS[$lang][0]) ?>" data-lang-btn>
        <?= flag($lang) ?><span class="lang__code"><?= e(strtoupper($lang)) ?></span><?= icon('chevron-down', 'lang__chev') ?>
      </button>
      <ul class="lang__menu" id="lang-menu" data-lang-menu hidden>
        <?php foreach (LANGS as $code => [$name]): ?>
          <li><a class="lang__item<?= $code === $lang ? ' is-current' : '' ?>" href="<?= e(lang_url($code)) ?>" hreflang="<?= e($code) ?>" lang="<?= e($code) ?>"<?= $code === $lang ? ' aria-current="true"' : '' ?>><?= flag($code) ?><span><?= e($name) ?></span><?php if ($code === $lang): ?><?= icon('check', 'lang__ok') ?><?php endif; ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <button class="theme" type="button" data-theme-toggle
            data-label-light="<?= e($T['theme_to_light']) ?>" data-label-dark="<?= e($T['theme_to_dark']) ?>"
            aria-label="<?= e($T['theme_to_light']) ?>">
      <span class="theme__track" aria-hidden="true"><?= icon('moon', 'theme__off theme__off--moon') ?><?= icon('sun', 'theme__off theme__off--sun') ?></span>
      <span class="theme__knob" aria-hidden="true"><?= icon('moon', 'when-dark') ?><?= icon('sun', 'when-light') ?></span>
    </button>
    <a class="nav__private nav__os" href="<?= e(os_url($lang)) ?>" title="<?= e($T['to_os_title']) ?>"><?= icon('monitor') ?><span><?= e($T['to_os']) ?></span></a>
    <a class="nav__private" href="login.php"><?= icon('log-in') ?><span><?= e($T['private']) ?></span></a>
  </div>
</header>
<?php
    render_mobile_bar($base);
}

function render_footer(): void
{
    global $T, $lang;
    $osHref = './' . (isset($lang) && $lang !== 'fr' ? '?lang=' . $lang : '');   // accueil = version bureau
    ?>
<footer class="foot">
  <div class="foot__in">
    <p class="foot__name"><?= brand_mark('nav') ?>Yanis Lameche</p>
    <p class="foot__line"><?= e($T['footer_line']) ?></p>
    <ul class="foot__links">
      <li><a href="https://www.linkedin.com/in/yanis-lameche" rel="noopener" target="_blank"><?= icon('linkedin') ?>LinkedIn</a></li>
      <li><a href="https://github.com/Stayx3811" rel="noopener" target="_blank"><?= icon('github') ?>GitHub</a></li>
      <?php if (isset($T['os']['link'])): ?><li><a href="<?= e($osHref) ?>"><?= icon('monitor') ?><?= e($T['os']['link']) ?></a></li><?php endif; ?>
      <li><a href="<?= e($T['footer_legal_url']) ?>"><?= e($T['footer_legal']) ?></a></li>
      <li><a href="login.php"><?= e($T['private']) ?></a></li>
    </ul>
    <p class="foot__copy">© <?= date('Y') ?> Yanis Lameche · <a href="https://github.com/PapillonApp/Papicons" rel="noopener" target="_blank">Papicons</a> (MIT)</p>
  </div>
</footer>
<?php
}

function render_scripts(): void
{
    ?>
<script src="<?= e(asset('assets/js/vendor/gsap.min.js')) ?>" defer></script>
<script src="<?= e(asset('assets/js/vendor/ScrollTrigger.min.js')) ?>" defer></script>
<script src="<?= e(asset('assets/js/vendor/lenis.min.js')) ?>" defer></script>
<script src="<?= e(asset('assets/js/portfolio.js')) ?>" defer></script>
<?php /* Turnstile est charge par portfolio.js (rendu explicite, theme du site) */ ?>
</body>
</html>
<?php
}

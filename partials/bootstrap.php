<?php
/* =====================================================================
   Amorce commune des pages publiques (index.php, classique.php, en.php, es.php, it.php,
   de.php, zh.php et projet.php).
   ---------------------------------------------------------------------
   - session (meme cookie que l'espace prive : session_config.php AVANT
     session_start), jeton CSRF et horodatage du formulaire de contact ;
   - nonce CSP par requete et en-tetes de securite ;
   - chaines de la langue courante ($T), projets ($PROJECTS), helpers.

   Les pages privees (dashboard, alternance...) n'incluent PAS ce fichier :
   leur CSP serait a definir a part, elles chargent des scripts inline.
   ===================================================================== */

define('PORTFOLIO', true);

require __DIR__ . '/../session_config.php';
session_start();

require __DIR__ . '/icons.php';

/* ---------- langue ----------
   Six langues. Le francais et l'anglais sont complets ; pour les autres,
   toute cle absente retombe sur l'anglais (i18n et projets), jamais sur
   une chaine vide. Cle => [nom natif, page d'accueil, drapeau]. */
const LANGS = [
    'fr' => ['Français', 'classique.php', 'fr'],
    'en' => ['English',  'en.php',    'gb'],
    'es' => ['Español',  'es.php',    'es'],
    'it' => ['Italiano', 'it.php',    'it'],
    'de' => ['Deutsch',  'de.php',    'de'],
    'zh' => ['中文',     'zh.php',    'cn'],
];
if (!isset($lang) || !isset(LANGS[$lang])) {
    $lang = 'fr';
}
$L = $lang === 'fr' ? 0 : 1;                 // index dans les paires [fr, autre]
$I18N = require __DIR__ . '/../data/i18n.php';
$extra = [];
if (!in_array($lang, ['fr', 'en'], true) && is_file(__DIR__ . '/../data/i18n_' . $lang . '.php')) {
    $extra = require __DIR__ . '/../data/i18n_' . $lang . '.php';
}
$T = $lang === 'fr' ? $I18N['fr'] : array_replace($I18N['en'], $I18N[$lang] ?? [], $extra);
unset($extra);
$T['home_url'] = LANGS[$lang][1];
$PROJECTS = require __DIR__ . '/../data/projects.php';
/* Domaine de chaque projet : couleur des cartes, filtre et tri de la grille. */
const PROJECT_CATS = [
    'reseau'   => ['aura', 'multi-sites', 'wifi-avance', 'wifi-campus', 'infra-entreprise', 'supervision-nagios', 'pbx-yeastar', 'retro-rf'],
    'cyber'    => ['securiser-si', 'pentest', 'audit-ipbx', 'durcissement-linux', 'iptv-recyclage', 't-dongle-s3', 'badusb-arduino'],
    'systeme'  => ['kifaitoo-windows', 'infra-virtualisee', 'infra-acme', 'openstack-scripte', 'homelab', 'jellyfin', 'nvr'],
    'dev'      => ['playlists', 'sites-clients', 'deal-sniper', 'ccna-trainer', 'ce-site', 'app-bien-etre'],
    'hardware' => ['boite-lettres', 'android-tv-debloat', 'modding-consoles', 'modding-switch', 'jailbreak-iphone', 'thinkpad'],
];
foreach ($PROJECTS as $slug => &$proj) {
    $proj['slug'] = $slug; /* le slug voyage avec la fiche (couvertures) */
    $proj['cat'] = 'dev';
    foreach (PROJECT_CATS as $cat => $slugs) if (in_array($slug, $slugs, true)) { $proj['cat'] = $cat; break; }
}
unset($proj);

/* Traductions des projets (es, it, de, zh) : elles remplacent la case
   anglaise des paires [fr, en]. Un champ absent garde l'anglais. */
if (!in_array($lang, ['fr', 'en'], true) && is_file(__DIR__ . '/../data/projects_' . $lang . '.php')) {
    $over = require __DIR__ . '/../data/projects_' . $lang . '.php';
    foreach ($over as $slug => $fields) {
        if (!isset($PROJECTS[$slug])) continue;
        foreach ($fields as $k => $v) {
            if ($k === 'links') {
                foreach ($v as $i => $label) {
                    if (isset($PROJECTS[$slug]['links'][$i])) $PROJECTS[$slug]['links'][$i][1] = $label;
                }
            } elseif ($k === 'stack') {
                /* seuls les mots communs ([fr, en]) se traduisent, pas les noms d'outils */
                foreach ($v as $i => $label) {
                    if (isset($PROJECTS[$slug]['stack'][$i]) && is_array($PROJECTS[$slug]['stack'][$i])) {
                        $PROJECTS[$slug]['stack'][$i][1] = $label;
                    }
                }
            } elseif ($k === 'gallery') {
                /* une legende par image, dans l'ordre de data/projects.php */
                foreach ($v as $i => $cap) {
                    if (isset($PROJECTS[$slug]['gallery'][$i]['cap'])) $PROJECTS[$slug]['gallery'][$i]['cap'][1] = $cap;
                }
            } elseif (isset($PROJECTS[$slug][$k]) && is_array($PROJECTS[$slug][$k])) {
                $PROJECTS[$slug][$k][1] = $v;
            }
        }
    }
    unset($over);
}

/* ---------- helpers ---------- */
function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Lien vers la page d'un projet dans la langue courante. */
function project_url(string $slug, string $lang): string
{
    return 'projet.php?p=' . rawurlencode($slug) . ($lang !== 'fr' ? '&lang=' . $lang : '');
}

/** URL d'une page autonome (cyber.php...) dans la langue courante. */
function page_url(string $file, string $lang): string
{
    return $file . ($lang !== 'fr' ? '?lang=' . $lang : '');
}

/** Version de cache d'un fichier statique (date de modification). */
function asset(string $path): string
{
    $f = __DIR__ . '/../' . $path;
    return $path . (is_file($f) ? '?v=' . filemtime($f) : '');
}

/** Villes affichees, dans l'ordre de hero_place : la requete Google Maps ne depend pas de la langue. */
const PLACES = ['Valence, Drôme', 'Lyon', 'Bourg-en-Bresse'];

/** « Valence · Lyon · Bourg-en-Bresse » : chaque ville mene a Google Maps. */
function place_links(array $t): string
{
    $out = [];
    foreach (explode(' · ', $t['hero_place']) as $i => $city) {
        $q = PLACES[$i] ?? $city;
        $out[] = '<a href="https://www.google.com/maps/search/?api=1&amp;query=' . rawurlencode($q) . '" target="_blank" rel="noopener" title="' . e(sprintf($t['place_map'], $city)) . '">' . e($city) . '</a>';
    }
    return implode('<span aria-hidden="true">·</span>', $out);
}

/** Balise <img> avec dimensions reelles (pas de saut de mise en page). */
function img_tag(?string $path, string $alt, string $class = '', bool $lazy = true, string $sizes = ''): string
{
    if ($path === null || $path === '') return '';
    $f = __DIR__ . '/../' . $path;
    $wh = '';
    if (is_file($f) && ($d = @getimagesize($f))) {
        $wh = ' width="' . $d[0] . '" height="' . $d[1] . '"';
    }
    return '<img src="' . e($path) . '" alt="' . e($alt) . '"' . $wh
        . ($class !== '' ? ' class="' . e($class) . '"' : '')
        . ($sizes !== '' ? ' sizes="' . e($sizes) . '"' : '')
        . ($lazy ? ' loading="lazy" decoding="async"' : ' fetchpriority="high"') . '>';
}

/** Icone Papicons (assets/img/papicons, licence MIT) en SVG inline, a la
    couleur du texte. Les fichiers sont lus une fois par requete. */
function papicon(string $name, string $class = ''): string
{
    static $cache = [];
    if (!preg_match('/^[a-z0-9-]+$/', $name)) return '';
    if (!isset($cache[$name])) {
        $f = __DIR__ . '/../assets/img/papicons/' . $name . '.svg';
        $svg = is_file($f) ? (string)file_get_contents($f) : '';
        $svg = str_replace(['fill="black"', 'fill="#000"', 'stroke="black"'], ['fill="currentColor"', 'fill="currentColor"', 'stroke="currentColor"'], $svg);
        $svg = preg_replace('/\s(width|height)="\d+"/', '', $svg, 2);
        $cache[$name] = trim((string)$svg);
    }
    if ($cache[$name] === '') return '';
    return str_replace('<svg ', '<svg class="pi' . ($class !== '' ? ' ' . e($class) : '') . '" aria-hidden="true" focusable="false" ', $cache[$name]);
}

/** Drapeau SVG local (assets/img/flags, dessines pour le site). */
function flag(string $lang): string
{
    $code = LANGS[$lang][2] ?? 'fr';
    return '<img class="flag" src="assets/img/flags/' . $code . '.svg" alt="" width="20" height="14">';
}

/** Image d'un projet, ou couverture dessinee quand il n'a pas de photo. */
/* icone Lucide de la couverture quand un projet n'a pas encore d'image */
const COVER_ICONS = ['infra-acme' => 'network', 'durcissement-linux' => 'shield', 'supervision-nagios' => 'activity',
    'audit-ipbx' => 'phone', 'openstack-scripte' => 'cloud', 'wifi-avance' => 'wifi', 'pbx-yeastar' => 'phone',
    'deal-sniper' => 'tag', 'android-tv-debloat' => 'tv', 'iptv-recyclage' => 'cpu', 'ccna-trainer' => 'graduation-cap'];

/** L'image du projet existe-t-elle sur le disque ? */
/* Logos des boutiques (assets/img/shops), affiches a cote de leur nom. */
const SHOP_LOGOS = [
    'Amazon' => 'amazon', 'Amazon.fr' => 'amazon', 'AliExpress' => 'aliexpress', 'LilyGO' => 'lilygo', 'Kubii' => 'kubii',
    'Avenir Informatique' => 'avenir', 'Crucial' => 'crucial', 'Ray-Ban' => 'rayban', 'Apple' => 'apple',
];
function shop_logo(string $shop): string
{
    return isset(SHOP_LOGOS[$shop]) ? 'assets/img/shops/' . SHOP_LOGOS[$shop] . '.webp' : '';
}

/** Images d'un projet, pretes a afficher : [src, w, h, cap, wide]. Une entree de 'gallery' est un
    chemin, ou ['src' => chemin (ou [francais, autres langues]), 'cap' => [fr, en]]. Les schemas et les
    images tres larges prennent toute la largeur ; une image restee seule sur sa ligne aussi. */
function project_gallery(array $p, int $L): array
{
    $out = [];
    foreach ($p['gallery'] ?? [] as $g) {
        $src = is_array($g) ? $g['src'] : $g;
        if (is_array($src)) $src = $src[$L ? 1 : 0];
        $d = @getimagesize(__DIR__ . '/../' . $src);
        if (!$d) continue;
        $out[] = ['src' => $src, 'w' => $d[0], 'h' => $d[1], 'cap' => is_array($g) ? ($g['cap'][$L] ?? '') : '',
                  'wide' => str_starts_with(basename($src), 'schema') || $d[0] > $d[1] * 2.2];
    }
    $seul = -1;
    foreach ($out as $i => $g) {
        if ($g['wide']) { if ($seul >= 0) $out[$seul]['wide'] = true; $seul = -1; }
        else $seul = $seul >= 0 ? -1 : $i;
    }
    if ($seul >= 0) $out[$seul]['wide'] = true;
    return $out;
}

function project_has_img(array $p): bool
{
    return !empty($p['img']) && is_file(__DIR__ . '/../' . $p['img']);
}

function project_media(array $p, string $class = '', bool $lazy = true): string
{
    /* l'image doit exister sur le disque : sinon on retombe sur une couverture a icone */
    if (project_has_img($p)) return img_tag($p['img'], '', $class, $lazy);
    $cls = 'cover cover--' . e($p['kind']) . ($class !== '' ? ' ' . e($class) : '');
    if (isset(COVER_ICONS[$p['slug'] ?? ''])) {
        return '<span class="' . $cls . ' cover--line" aria-hidden="true">' . icon(COVER_ICONS[$p['slug']]) . '</span>';
    }
    return '<span class="' . $cls . '" aria-hidden="true">' . papicon($p['icon'] ?? 'placeholder') . '</span>';
}

/** Annee de BUT d'une SAE d'apres son code (SAE 1.x et 2.x : 1re annee...). */
function but_year(string $code): int
{
    if (preg_match('/(\d)\./', $code, $m)) return (int)ceil(((int)$m[1]) / 2);
    return 3;
}

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

/* ---------- Turnstile (cle publique seulement, voir partials/settings.php) ---------- */
require_once __DIR__ . '/settings.php';
$TURNSTILE_SITE_KEY = (string)site_settings()['site_key'];

/* ---------- formulaire : CSRF + horodatage ---------- */
if (empty($_SESSION['contact_csrf'])) {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
}
$_SESSION['contact_form_ts'] = time();         // un robot qui poste en moins de 3 s est rejete

/* ---------- en-tetes de securite ---------- */
$CSP_NONCE = base64_encode(random_bytes(16));

$csp = [
    "default-src 'self'",
    "script-src 'self' 'nonce-{$CSP_NONCE}' https://challenges.cloudflare.com",
    // 'unsafe-inline' pour les styles : GSAP ecrit des style="" a la volee.
    "style-src 'self' 'unsafe-inline'",
    "font-src 'self'",
    "img-src 'self' data:",
    "frame-src https://challenges.cloudflare.com",
    "connect-src 'self' https://challenges.cloudflare.com",
    "form-action 'self'",
    "base-uri 'self'",
    "object-src 'none'",
    "frame-ancestors 'none'",
];
if (is_https()) {
    $csp[] = 'upgrade-insecure-requests';
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}
header('Content-Security-Policy: ' . implode('; ', $csp));
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()');
header('Cross-Origin-Opener-Policy: same-origin');
header_remove('X-Powered-By');

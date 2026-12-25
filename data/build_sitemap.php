<?php
/* =====================================================================
   Regenere sitemap.xml a partir des langues (LANGS de partials/bootstrap.php)
   et des projets (data/projects.php), plus l'accueil en version bureau (/ et
   /?lang=xx). A lancer apres l'ajout d'un projet ou
   d'une langue :
     php data/build_sitemap.php
   Chaque page liste toutes ses versions (hreflang, memes codes que le <head>) ;
   x-default = francais. Pas accessible depuis le web : data/.htaccess refuse tout.
   ===================================================================== */

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('PORTFOLIO', true);
$racine = dirname(__DIR__);
$base = 'https://yanislameche.fr/';

/* code => fichier d'accueil, lus dans la constante LANGS */
$src = (string) file_get_contents($racine . '/partials/bootstrap.php');
if (!preg_match('/const LANGS = \[(.*?)\];/s', $src, $m)
    || !preg_match_all("/'([a-z]{2})'\s*=>\s*\['[^']*',\s*'([^']+)'/u", $m[1], $l, PREG_SET_ORDER)) {
    fwrite(STDERR, "LANGS introuvable dans partials/bootstrap.php\n");
    exit(1);
}
$accueil = [];
foreach ($l as [, $code, $fichier]) $accueil[$code] = $base . $fichier;
/* l'accueil du site est la version bureau : / et /?lang=xx */
$bureau = [];
foreach (array_keys($accueil) as $code) $bureau[$code] = $base . ($code !== 'fr' ? '?lang=' . $code : '');

$projets = require $racine . '/data/projects.php';
$jour = date('Y-m-d');

/* Un groupe = la meme page dans toutes les langues. */
$groupes = [$bureau, $accueil];
foreach (array_keys($projets) as $slug) {
    $g = [];
    foreach (array_keys($accueil) as $code) {
        $g[$code] = $base . 'projet.php?p=' . rawurlencode($slug) . ($code !== 'fr' ? '&lang=' . $code : '');
    }
    $groupes[] = $g;
}

/* page des fiches cyber, dans chaque langue */
$g = [];
foreach (array_keys($accueil) as $code) $g[$code] = $base . 'cyber.php' . ($code !== 'fr' ? '?lang=' . $code : '');
$groupes[] = $g;

$x = fn(string $s) => htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
$out = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
     . "<!-- Genere par data/build_sitemap.php : ne pas modifier a la main. -->\n"
     . "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\"\n"
     . "        xmlns:xhtml=\"http://www.w3.org/1999/xhtml\">\n";
foreach ($groupes as $i => $g) {
    foreach ($g as $code => $url) {
        $prio = $i === 0 ? ($code === 'fr' ? '1.0' : '0.9') : ($i === 1 ? '0.8' : '0.6');
        $out .= "  <url>\n    <loc>{$x($url)}</loc>\n    <lastmod>$jour</lastmod>\n"
              . "    <changefreq>monthly</changefreq>\n    <priority>$prio</priority>\n";
        foreach ($g as $c => $u) {
            $out .= "    <xhtml:link rel=\"alternate\" hreflang=\"$c\" href=\"{$x($u)}\" />\n";
        }
        $out .= "    <xhtml:link rel=\"alternate\" hreflang=\"x-default\" href=\"{$x($g['fr'])}\" />\n  </url>\n";
    }
}
$out .= "</urlset>\n";

file_put_contents($racine . '/sitemap.xml', $out);
$n = substr_count($out, '<url>');
echo "sitemap.xml : $n adresses (" . count($accueil) . " langues, " . count($projets) . " projets)\n";

<?php
/* =====================================================================
   Controle des traductions, a lancer en ligne de commande avant un envoi :
     php data/check_i18n.php              verifie toutes les langues
     php data/check_i18n.php --self-test  prouve que chaque controle sait echouer
   Code de sortie : 0 si tout est bon, 1 sinon.

   Langues de reference : le francais et l'anglais de data/i18n.php. Les
   autres (liste LANGS de partials/bootstrap.php) doivent avoir :
     - data/i18n_<code>.php     exactement les cles du bloc anglais
     - data/projects_<code>.php chaque projet, chaque paragraphe
   Une valeur identique a l'anglais est refusee, sauf si elle figure dans
   $GARDER (noms propres, intitules officiels de certifications).
   Pas accessible depuis le web : data/.htaccess refuse tout, et le script
   s'arrete hors ligne de commande.
   ===================================================================== */

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('PORTFOLIO', true);
$racine = dirname(__DIR__);

/* Valeurs qui restent telles quelles dans toutes les langues. */
$GARDER = [
  'AURA', 'BUT', 'Fortinet', 'T-Dongle S3', 'Homelab', 'Modding', 'Yanis Lameche',
  'NSE 3 in Cybersecurity', 'FortiGate 7.6 Operator', 'Fortinet Training Institute',
  'Junior Cybersecurity Analyst Career Path', 'Connect and Protect: Networks and Network Security',
  'Introduction to Cybersecurity', 'Cisco', 'Google', 'SecNumacadémie', 'PIX',
  'IUT de Valence · Université Grenoble Alpes', 'Université Grenoble Alpes',
  'Renault Dacia · Groupe Bernard, Bourg-en-Bresse', 'Lycée Joseph-Marie Carriat · Bourg-en-Bresse',
  'legal-notice.php', 'S5 – S6', 'S3 – S4', 'S1 – S2', '2024 – 2027', '2021 – 2024',
  'Name', 'Links', 'E-Mail', 'Link', 'Mail',
  /* outils, plugins et skills cites dans « Ma facon de travailler » et « Logiciels libres » */
  'Obsidian Git', 'Smart Connections', 'Omnisearch', 'Mermaid', 'Linter',
  'nouveau-site', 'graphify', 'unslop', 'impeccable', 'GSAP', 'Playwright', 'OWASP', 'PayloadsAllTheThings',
  'Raspberry Pi', 'Proxmox VE', 'pfSense CE', 'Wireshark', 'Nmap', 'Tailscale', 'Ollama', 'Lookyloo', 'nzyme', 'Netdisco', 'SimpleX Chat',
];

/* Mots identiques a l'anglais parce que c'est le vrai mot dans la langue. */
$COGNATS = ['es' => ['Personal', 'Terminal', 'Total'], 'it' => ['Cyber', 'Home', 'Dashboard'], 'de' => ['Cyber', 'Terminal', 'Graph', 'Dashboard', 'Apps']];

/* Cles qui portent un code (icone, locale, URL), pas du texte a traduire. */
const CLES_CODE = '/^(html_lang|og_locale|footer_legal_url|hobbies\.\d+\.0|work\.\w+\.0|skills\.\d+\.0|now\.\d+\.[34]|timeline\.\d+\.[56]|certs\.\d+\.4)$/';

/* Liste des langues lue dans partials/bootstrap.php, pour ne pas la recopier. */
function langues(string $racine): array {
    $src = (string) file_get_contents($racine . '/partials/bootstrap.php');
    if (!preg_match('/const LANGS = \[(.*?)\];/s', $src, $m)) return [];
    preg_match_all("/'([a-z]{2})'\s*=>\s*\[/", $m[1], $c);
    return array_values(array_diff($c[1], ['fr', 'en']));
}

/* Tableau imbrique -> [chemin.de.cle => valeur feuille] */
function aplatir(array $a, string $p = ''): array {
    $out = [];
    foreach ($a as $k => $v) {
        $cle = $p === '' ? (string) $k : $p . '.' . $k;
        if (is_array($v)) $out += aplatir($v, $cle);
        else $out[$cle] = $v;
    }
    return $out;
}

/* Un texte a-t-il quelque chose a traduire ? (pas un chemin, une URL, un nombre) */
function traduisible($v): bool {
    if (!is_string($v)) return false;
    if (preg_match('#^(assets/|https?://|p:|\#)#', $v)) return false;
    return (bool) preg_match('/\p{L}{2,}/u', $v);
}

function controler_interface(array $en, array $tr, string $code, array $garder): array {
    $err = [];
    $fe = aplatir($en);
    $ft = aplatir($tr);
    foreach (array_diff_key($fe, $ft) as $k => $_) $err[] = "FAIL cle-manquante $code $k";
    foreach (array_diff_key($ft, $fe) as $k => $_) $err[] = "FAIL cle-en-trop $code $k";
    foreach ($ft as $k => $v) {
        if (!isset($fe[$k]) || preg_match(CLES_CODE, $k)) continue;
        if (is_string($v) && trim($v) === '' && trim((string) $fe[$k]) !== '') {
            $err[] = "FAIL vide $code $k";
        } elseif (traduisible($v) && $v === $fe[$k] && !in_array($v, $garder, true)) {
            $err[] = "FAIL copie-anglais $code $k : « $v »";
        }
        /* Chinois : un texte traduit doit surtout etre en caracteres Han. */
        if ($code === 'zh' && traduisible($v) && $v !== $fe[$k]) {
            $sans = str_replace($garder, '', $v);
            $han = preg_match_all('/\p{Han}/u', $sans);
            $latin = preg_match_all('/\p{Latin}/u', $sans);
            if ($han === 0 && $latin > 0) $err[] = "FAIL ecriture $code $k : « $v »";
        }
    }
    return $err;
}

function controler_projets(array $base, array $tr, string $code): array {
    $err = [];
    $champs = ['title', 'summary', 'period', 'role', 'story', 'links', 'stack', 'gallery'];
    foreach (array_diff_key($tr, $base) as $slug => $_) $err[] = "FAIL projet-inconnu $code $slug";
    foreach ($base as $slug => $p) {
        if (!isset($tr[$slug])) { $err[] = "FAIL projet-manquant $code $slug"; continue; }
        $o = $tr[$slug];
        foreach (array_diff(array_keys($o), $champs) as $c) $err[] = "FAIL champ-inconnu $code $slug.$c";
        foreach (['title', 'summary', 'role'] as $c) {
            if (!isset($o[$c]) || trim((string) $o[$c]) === '') $err[] = "FAIL vide $code $slug.$c";
        }
        /* La periode n'est exigee que si l'anglais contient un mot (« Since 2025 ») */
        if (preg_match('/\p{L}{3,}/u', $p['period'][1]) && empty($o['period'])) {
            $err[] = "FAIL vide $code $slug.period";
        }
        $nEn = count($p['story'][1]);
        $nTr = isset($o['story']) && is_array($o['story']) ? count($o['story']) : 0;
        if ($nTr !== $nEn) $err[] = "FAIL paragraphes $code $slug : $nTr au lieu de $nEn";
        foreach ($p['stack'] as $i => $outil) {
            if (is_array($outil) && empty($o['stack'][$i])) $err[] = "FAIL outil $code $slug.stack.$i « {$outil[1]} »";
        }
        $caps = count(array_filter($p['gallery'] ?? [], fn($g) => is_array($g) && isset($g['cap'])));
        $capsTr = count(array_filter($o['gallery'] ?? [], fn($c) => trim((string) $c) !== ''));
        if ($capsTr !== $caps) $err[] = "FAIL legendes $code $slug : $capsTr au lieu de $caps";
        foreach ($p['links'] as $i => $lien) {
            $domaine = strpos($lien[1], ' ') === false && strpos($lien[1], '.') !== false;
            if (!$domaine && empty($o['links'][$i])) $err[] = "FAIL lien $code $slug.links.$i";
        }
    }
    return $err;
}

function tout_controler(string $racine, array $codes, array $garder, array $cognats, ?callable $alterer = null): array {
    if (!$codes) return ['FAIL registre vide : aucune langue a controler dans LANGS'];
    $i18n = require $racine . '/data/i18n.php';
    $projets = require $racine . '/data/projects.php';
    $err = [];
    /* chaque image citee par un projet doit exister, version anglaise d'un schema comprise */
    foreach ($projets as $slug => $p) {
        $images = [$p['img'] ?? ''];
        foreach ($p['gallery'] ?? [] as $g) array_push($images, ...(array) (is_array($g) ? $g['src'] : $g));
        foreach (array_filter($images) as $f) if (!is_file($racine . '/' . $f)) $err[] = "FAIL image $slug : $f absente";
    }
    foreach (glob($racine . '/data/i18n_*.php') as $f) {
        $c = substr(basename($f, '.php'), 5);
        if (!preg_match('/^[a-z]{2,3}$/', $c)) continue; /* copies du type « i18n_es (1).php » : pas une langue */
        if (!in_array($c, $codes, true)) $err[] = "FAIL registre data/i18n_$c.php sans entree dans LANGS";
    }
    foreach ($codes as $c) {
        $fi = $racine . "/data/i18n_$c.php";
        $fp = $racine . "/data/projects_$c.php";
        if (!is_file($fi)) { $err[] = "FAIL registre data/i18n_$c.php absent"; continue; }
        if (!is_file($fp)) { $err[] = "FAIL registre data/projects_$c.php absent"; continue; }
        $tr = require $fi;
        $tp = require $fp;
        if ($alterer) [$tr, $tp] = $alterer($c, $tr, $tp);
        $err = array_merge($err, controler_interface($i18n['en'], $tr, $c, array_merge($garder, $cognats[$c] ?? [])),
                                 controler_projets($projets, $tp, $c));
    }
    return $err;
}

$codes = langues($racine);

if (in_array('--self-test', $argv, true)) {
    /* Chaque cas abime une copie en memoire : le controle doit echouer. */
    $cas = [
        'cle supprimee'       => function ($c, $t, $p) { if ($c === 'es') unset($t['f_send']); return [$t, $p]; },
        'valeur vide'         => function ($c, $t, $p) { if ($c === 'it') $t['nav']['moi'] = ' '; return [$t, $p]; },
        'copie de l\'anglais' => function ($c, $t, $p) { if ($c === 'de') $t['f_ok'] = 'Message sent. I\'ll get back to you as soon as I can.'; return [$t, $p]; },
        'chinois en latin'    => function ($c, $t, $p) { if ($c === 'zh') $t['skip'] = 'Tiao dao zhengwen'; return [$t, $p]; },
        'paragraphe en moins' => function ($c, $t, $p) { if ($c === 'es') array_pop($p['aura']['story']); return [$t, $p]; },
        'projet absent'       => function ($c, $t, $p) { if ($c === 'zh') unset($p['nvr']); return [$t, $p]; },
        'legende en moins'    => function ($c, $t, $p) { if ($c === 'de') array_pop($p['retro-rf']['gallery']); return [$t, $p]; },
        'outil non traduit'   => function ($c, $t, $p) { if ($c === 'it') unset($p['modding-switch']['stack'][2]); return [$t, $p]; },
    ];
    /* Temoin : l'etat reel. Un cas ne prouve quelque chose que s'il ajoute des echecs. */
    $base = count(tout_controler($racine, $codes, $GARDER, $COGNATS));
    echo "temoin : $base echec(s) sur l'etat reel\n";
    $ok = true;
    foreach ($cas as $nom => $f) {
        $n = count(tout_controler($racine, $codes, $GARDER, $COGNATS, $f));
        echo ($n > $base ? 'ok    ' : 'RATE  ') . "$nom (" . ($n - $base) . " echec(s) en plus)\n";
        $ok = $ok && $n > $base;
    }
    $n = count(tout_controler($racine, [], $GARDER, $COGNATS));
    echo ($n > 0 ? 'ok    ' : 'RATE  ') . "registre vide\n";
    exit($ok && $n > 0 ? 0 : 1);
}

$err = tout_controler($racine, $codes, $GARDER, $COGNATS);
foreach ($err as $l) echo $l, "\n";
echo count($err) === 0
    ? 'Traductions completes : ' . implode(', ', $codes) . "\n"
    : count($err) . " probleme(s)\n";
exit(count($err) === 0 ? 0 : 1);

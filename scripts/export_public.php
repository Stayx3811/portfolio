<?php
/* =====================================================================
   Export de la partie publique du portfolio vers un dossier a part,
   destine au depot GitHub public.
   ---------------------------------------------------------------------
   Usage (en ligne de commande uniquement) :
     php scripts/export_public.php [dossier_cible]
   Cible par defaut : ../portfolio-public (a cote du projet).

   Le script fonctionne par liste blanche : seuls les fichiers et dossiers
   nommes ci-dessous sont copies. L'espace prive (dashboard, api, proxys,
   veille alternance...), les fichiers de configuration a secrets, les
   caches, les schemas SQL et les photos sources ne sont jamais copies,
   meme si quelqu'un les ajoute plus tard au projet.

   Apres la copie, chaque fichier texte est passe au crible de motifs de
   secrets (mots de passe, cles d'API, jetons, adresses privees, IP). Le
   moindre resultat fait echouer l'export (code de sortie 1) et le dossier
   cible ne doit alors pas etre publie.
   ===================================================================== */

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

$src = dirname(__DIR__);
$dst = $argv[1] ?? dirname($src) . DIRECTORY_SEPARATOR . 'portfolio-public';

/* Fichiers de la racine copies tels quels. */
$ROOT_FILES = [
    'index.php', 'os.php', 'classique.php', 'en.php', 'es.php', 'it.php', 'de.php', 'zh.php',
    'projet.php', 'cyber.php', 'legal-notice.php', 'mentions-legales.php',
    'process_contact.php', 'session_config.php',
    'config.example.php',
    'robots.txt', 'sitemap.xml', '.htaccess', 'DESIGN.md',
    'favicon.ico', 'favicon.svg', 'favicon-96.png', 'favicon-192.png', 'favicon-512.png', 'apple-touch-icon.png',
];
/* Dossiers copies recursivement, moins les exclusions. */
$DIRS = ['partials', 'data', 'assets', 'scripts', 'docs'];
/* Chemins relatifs (prefixes) jamais copies, meme dans un dossier autorise. */
$EXCLUDE = [
    'assets/css/private.css', 'assets/js/private.js',
    'assets/img/sources',          /* logos des sites d'offres, veille privee */
];
/* Noms de fichiers jamais copies, ou qu'ils soient. */
$DENY_NAME = '/^(db|config|config_(?!.*\.example\.php$).*|downloader_proxy|proxy|obsidian_proxy)\.php$|^cache_.*\.json$|^\.fuse_hidden|\.(log|tmp|sql|kdbx)$|^(Thumbs\.db|desktop\.ini|\.DS_Store)$/i';

function rel(string $base, string $path): string {
    return str_replace('\\', '/', substr($path, strlen($base) + 1));
}
function excluded(string $rel, array $exclude, string $deny): bool {
    foreach ($exclude as $e) if ($rel === $e || str_starts_with($rel, $e . '/')) return true;
    return (bool) preg_match($deny, basename($rel));
}

if (is_dir($dst) && (new FilesystemIterator($dst))->valid()) {
    /* on n'ecrase jamais un dossier existant non vide, sauf s'il vient deja de ce script */
    if (!is_file($dst . '/.export-public')) {
        fwrite(STDERR, "Le dossier cible existe et n'est pas vide : $dst\n");
        exit(2);
    }
    /* export precedent : on le vide (sauf .git) pour que les fichiers retires du projet
       disparaissent aussi du depot public au prochain commit */
    $wipe = function (string $path) use (&$wipe): void {
        if (is_dir($path) && !is_link($path)) {
            foreach (new FilesystemIterator($path) as $f) $wipe($f->getPathname());
            rmdir($path);
        } else {
            unlink($path);
        }
    };
    foreach (new FilesystemIterator($dst) as $f) {
        if (in_array($f->getFilename(), ['.git', '.export-public'], true)) continue;
        $wipe($f->getPathname());
    }
}
@mkdir($dst, 0775, true);

$copied = [];
$copy = function (string $from, string $rel) use ($dst, &$copied) {
    $to = $dst . '/' . $rel;
    @mkdir(dirname($to), 0775, true);
    copy($from, $to);
    $copied[] = $rel;
};
foreach ($ROOT_FILES as $f) {
    if (is_file("$src/$f")) $copy("$src/$f", $f);
    else fwrite(STDERR, "absent, ignore : $f\n");
}
foreach ($DIRS as $d) {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$src/$d", FilesystemIterator::SKIP_DOTS));
    foreach ($it as $file) {
        if (!$file->isFile()) continue;
        $r = rel($src, $file->getPathname());
        if (excluded($r, $EXCLUDE, $DENY_NAME)) continue;
        $copy($file->getPathname(), $r);
    }
}
file_put_contents($dst . '/.export-public', date('c') . "\n");

/* README du depot public : ecrit ici pour rester a jour avec la liste blanche. */
$readme = <<<'MD'
# yanislameche.fr

![Page d'accueil du site : un bureau façon macOS avec les fenêtres Moi et Parcours, les widgets et le Dock](docs/bureau.webp)

Le code public de mon portfolio, en ligne sur [yanislameche.fr](https://yanislameche.fr). Je suis en troisième année de BUT Réseaux et Télécommunications, parcours cybersécurité, à l'IUT de Valence, et en alternance chez AMGCOM.

![PHP 8](https://img.shields.io/badge/PHP-8-777BB4?logo=php&logoColor=white)
![JavaScript natif](https://img.shields.io/badge/JavaScript-natif-F7DF1E?logo=javascript&logoColor=black)
![CSS écrit à la main](https://img.shields.io/badge/CSS-%C3%A0_la_main-1572B6?logo=css&logoColor=white)
![three.js](https://img.shields.io/badge/three.js-globe-000000?logo=threedotjs&logoColor=white)
![GSAP](https://img.shields.io/badge/GSAP-animations-88CE02?logo=greensock&logoColor=black)

## Contexte

Le site accompagne mes candidatures, pour l'alternance comme pour la poursuite d'études. Au départ, c'était une page classique qu'on fait défiler. J'ai ensuite construit une version qui imite un bureau macOS, avec sa barre des menus, son Dock et des fenêtres qu'on déplace à la souris. Elle est devenue la page d'accueil. Sur téléphone, le même contenu prend la forme d'un écran d'accueil iOS sur deux pages, avec la recherche et le sélecteur d'apps.

La version classique reste en ligne. Tout le site existe en français, en anglais, en espagnol, en italien, en allemand et en chinois.

Il est hébergé chez IONOS, sans framework ni étape de build : les pages sont des fichiers PHP copiés tels quels sur le serveur.

## Captures

| Sur téléphone | Version classique |
| --- | --- |
| <img src="docs/iphone.webp" width="260" alt="Écran d'accueil iOS avec les widgets, les dossiers de projets et le Dock"> | <img src="docs/classique.webp" alt="Haut de la version classique : nom, présentation et globe des projets"> |

![Le Finder des projets, filtrable par domaine](docs/projets.webp)

![Les fiches de cybersécurité défensive, avec leur arborescence](docs/cyber.webp)

## Langages et bibliothèques

GitHub compte environ 60 % de PHP, 20 % de CSS et 20 % de JavaScript.

- PHP génère toutes les pages et traite le formulaire de contact. Il n'y a ni framework ni Composer.
- Le CSS est écrit à la main, avec des variables pour le thème clair et le thème sombre.
- Le JavaScript est natif. Il fait tourner le bureau, les gestes tactiles du téléphone et les fiches cyber.
- three.js dessine le globe des projets. GSAP, ScrollTrigger et Lenis animent la version classique. Ces bibliothèques sont copiées dans `assets/js/vendor/` : aucune n'est chargée depuis un CDN, et la politique de sécurité du site l'interdirait de toute façon.
- Les fiches cyber sont des fichiers Markdown, assemblés par `php data/build_cyber.php`.

## Mettre le site en ligne

Il faut un hébergement avec PHP 8. Le site est testé en 8.3.

1. Copier tous les fichiers du dépôt à la racine du site.
2. Pour activer le formulaire de contact, copier `config.example.php` en `config.php`, puis y mettre vos clés Cloudflare Turnstile et l'adresse qui reçoit les messages.

Sans `config.php`, le site s'affiche normalement et le formulaire signale qu'il est désactivé. Sur Apache, le `.htaccess` force le HTTPS et bloque l'accès aux fichiers cachés. Sur un autre serveur, le site tourne sans lui.

## Lancer en local

```sh
php -S localhost:8000
```

Il n'y a rien d'autre à installer. Pour essayer le formulaire, copiez `config.example.php` en `config.php` sans le modifier : ses clés de test Cloudflare sont acceptées sur `localhost`.

## Arborescence

- `index.php` et `partials/os.php` : la version bureau. Scripts dans `assets/js/os.js`, styles dans `assets/css/os.css`.
- `classique.php`, `en.php` ... `zh.php` et `partials/home.php` : la version classique.
- `projet.php?p=<slug>` : la page d'un projet.
- `cyber.php` : les fiches de cybersécurité défensive.
- `data/` : textes (`i18n*.php`), projets (`projects*.php`), logos et outils (`apps.php`, `tools.php`).
- `partials/bootstrap.php` : session, jeton CSRF, en-têtes de sécurité, liste des langues. `partials/settings.php` lit `config.php`.
- `docs/` : les captures de ce fichier.

## Vérifications

```sh
php data/check_i18n.php     # échoue si une traduction manque
php data/build_sitemap.php  # régénère sitemap.xml
```

## Ce qui n'est pas ici

Mon espace privé (tableau de bord, agenda, veille alternance) tourne sur le même domaine mais n'est pas publié, pas plus que mes fichiers de configuration. Le lien « Dashboard » du Dock mène donc à une page absente de ce dépôt.

## Contenus

Les textes, les photos et les images de projets sont personnels. Les fiches de `data/cyber/` reprennent en partie les OWASP Cheat Sheets (CC BY-SA 4.0) et des notes inspirées de PayloadsAllTheThings (MIT), avec leurs attributions.

Ce dépôt est généré par `scripts/export_public.php` à partir du projet complet.
MD;
file_put_contents($dst . '/README.md', $readme);
$copied[] = 'README.md';
/* .gitignore propre au depot public : celui du projet decrit les fichiers prives. */
file_put_contents($dst . '/.gitignore', "config.php\nconfig_turnstile.php\nconfig_contact.php\ncache_*.json\n*.log\n.export-public\n.DS_Store\nThumbs.db\n");
$copied[] = '.gitignore';

/* ---------------- Crible anti-secrets ---------------- */
$PATTERNS = [
    'mot de passe en dur'   => '/[\'"](pass(word)?|pwd|mdp)[\'"]\s*=>\s*[\'"][^\'"]{3,}[\'"]/i',
    'variable mot de passe' => '/\$(pass(word)?|pwd|db_?pass)\s*=\s*[\'"][^\'"]{3,}[\'"]/i',
    'cle ou jeton'          => '/(api[_-]?key|secret|token|webhook)[\'"]?\s*(=>|=|:)\s*[\'"][A-Za-z0-9_\-\/+]{16,}[\'"]/i',
    'jeton GitHub'          => '/\b(ghp|gho|ghs|github_pat)_[A-Za-z0-9_]{20,}/',
    'cle Google'            => '/\bAIza[0-9A-Za-z_\-]{30,}/',
    'cle privee'            => '/-----BEGIN [A-Z ]*PRIVATE KEY-----/',
    'cle Turnstile reelle'  => '/\b0x4[A-Za-z0-9_\-]{20,}/',
    'adresse privee'        => '/[A-Za-z0-9._%+-]+@(outlook|hotmail|gmail|live|yahoo|icloud)\.[a-z.]+/i',
    'DSN MySQL'             => '/mysql:host=(?!localhost|127\.0\.0\.1)[^;\'"]+/i',
    'OCID Oracle'           => '/\bocid1\.[a-z0-9.]+/i',
    'adresse IPv4'          => '/\b(?!127\.0\.0\.1\b)(?!0\.0\.0\.0\b)(25[0-5]|2[0-4]\d|1?\d?\d)(\.(25[0-5]|2[0-4]\d|1?\d?\d)){3}\b/',
];
/* Les bibliotheques tierces et les polices sont ignorees : nombres et
   chaines aleatoires y declenchent de faux positifs. Les fiches cyber
   decrivent des exemples (adresses de documentation), on y ignore les IP. */
$SKIP_SCAN = '#^(assets/js/vendor/|assets/fonts/)|\.(png|jpe?g|webp|gif|ico|woff2?|ttf|avif|mp4)$#i';
$NO_IP     = '#^data/cyber/|^scripts/export_public\.php$#';
/* Adresses sans risque : plages privees RFC 1918 et de documentation (exemples
   dans les illustrations), et le bloc public de l'hebergeur affiche par
   l'animation de login.php. Tout le reste doit etre verifie a la main. */
$IP_OK = '/^(10\.|192\.168\.|172\.(1[6-9]|2\d|3[01])\.|192\.0\.2\.|198\.51\.100\.|203\.0\.113\.|217\.160\.0\.0$)/';
$hits = [];
foreach ($copied as $r) {
    if (preg_match($SKIP_SCAN, $r)) continue;
    $text = file_get_contents($dst . '/' . $r);
    if ($r === 'scripts/export_public.php') continue;   /* contient les motifs eux-memes */
    foreach (explode("\n", $text) as $n => $line) {
        foreach ($PATTERNS as $label => $re) {
            if ($label === 'adresse IPv4') {
                if (preg_match($NO_IP, $r)) continue;
                /* dans un SVG, seuls les textes affiches comptent : les chiffres des traces donnent de faux positifs */
                if (str_ends_with($r, '.svg') && !str_contains($line, '<text')) continue;
            }
            if (preg_match($re, $line, $m)) {
                if ($label === 'adresse IPv4' && preg_match($IP_OK, $m[0])) continue;
                /* les numeros de version (1.2.3.4 dans un commentaire de lib) restent signales : a verifier a la main */
                $hits[] = sprintf('%s:%d  %s  [%s]', $r, $n + 1, $label, mb_strimwidth(trim($m[0]), 0, 60, '...'));
            }
        }
    }
}

printf("%d fichiers copies dans %s\n", count($copied), $dst);
if ($hits) {
    fwrite(STDERR, "\nCRIBLE : " . count($hits) . " resultat(s), ne pas publier avant verification :\n  " . implode("\n  ", $hits) . "\n");
    exit(1);
}
echo "Crible anti-secrets : aucun resultat.\n";

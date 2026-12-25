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
    'robots.txt', 'sitemap.xml', '.htaccess', 'DESIGN.md', 'LICENSE', 'NOTICE.md',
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

[English](#english) / [Français](#français)

![The home page: a macOS-style desktop with two windows open, widgets and the Dock](docs/bureau.webp)

![PHP 8](https://img.shields.io/badge/PHP-8-777BB4?logo=php&logoColor=white)
![Vanilla JavaScript](https://img.shields.io/badge/JavaScript-vanilla-F7DF1E?logo=javascript&logoColor=black)
![Hand-written CSS](https://img.shields.io/badge/CSS-hand--written-1572B6?logo=css&logoColor=white)
![three.js](https://img.shields.io/badge/three.js-globe-000000?logo=threedotjs&logoColor=white)
![GSAP](https://img.shields.io/badge/GSAP-animations-88CE02?logo=greensock&logoColor=black)
![License: MIT](https://img.shields.io/badge/license-MIT-3DA639)

| Phone / Téléphone | Classic version / Version classique |
| --- | --- |
| <img src="docs/iphone.webp" width="260" alt="iOS home screen with widgets, project folders and the Dock"> | <img src="docs/classique.webp" alt="Top of the classic version: name, introduction and the project globe"> |

![The project Finder, filtered by field](docs/projets.webp)

![The defensive security notes with their tree](docs/cyber.webp)

## English

The public code of my portfolio, live at [yanislameche.fr](https://yanislameche.fr). I'm in the third year of a BUT (a French bachelor's degree) in Networks and Telecommunications, cybersecurity track, at IUT de Valence, and I work as an apprentice at AMGCOM.

### Background

The site goes with my applications, for apprenticeships as well as further studies. It started as a classic page you scroll through. I then built a version that imitates a macOS desktop, with a menu bar, a Dock and windows you drag around with the mouse, and it became the home page. On a phone, the same content turns into a two-page iOS home screen with search and an app switcher.

The classic version is still online. The whole site exists in French, English, Spanish, Italian, German and Chinese.

It runs on IONOS shared hosting with no framework and no build step: the pages are PHP files copied to the server as they are.

### How it works

Every page starts with `partials/bootstrap.php`. It opens the session, creates the CSRF token and a CSP nonce for the request, sends the security headers and picks the language. The page then reads its text from `data/` and renders a template. Nothing is built ahead of time except `sitemap.xml` and the index of the cyber notes.

```mermaid
flowchart LR
    visitor(["Visitor"]) --> entry["Entry point<br>index.php<br>classique.php, en.php … zh.php<br>projet.php?p=slug<br>cyber.php?note=id"]
    entry --> boot["partials/bootstrap.php<br>session, CSRF token, CSP nonce,<br>security headers, language"]
    boot --> tpl["Templates<br>os.php: desktop and phone<br>home.php: classic page<br>layout.php: head, nav and footer<br>of the other pages"]
    data[("data/<br>i18n*.php, projects*.php,<br>apps.php, cyber/graph.json")] --> tpl
    tpl --> html["HTML page"]
    html -->|loads| assets["assets/<br>os.js, portfolio.js, cyber.js,<br>three.js, GSAP, Lenis"]
```

The contact form posts to `process_contact.php`, which runs its checks in this order:

```mermaid
flowchart LR
    form(["Contact form"]) -->|POST| handler["process_contact.php"]
    handler --> checks{"CSRF token, honeypot field,<br>3 s minimum, rate limits"}
    checks -->|rejected| error["Error message"]
    checks -->|passed| turnstile{"Cloudflare Turnstile,<br>checked on the server"}
    turnstile -->|rejected| error
    turnstile -->|passed| mail["mail() to the inbox<br>set in config.php"]
```

### Languages and libraries

GitHub counts about 60% PHP, 20% CSS and 20% JavaScript.

- PHP renders every page and handles the contact form. There is no framework and no Composer.
- The CSS is written by hand, with custom properties for the light and dark themes.
- The JavaScript is vanilla. It runs the desktop, the phone gestures and the cyber notes.
- three.js draws the project globe. GSAP, ScrollTrigger and Lenis animate the classic version. These libraries are copied into `assets/js/vendor/`. None of them loads from a CDN, which the site's Content Security Policy would block anyway.
- The cyber notes are Markdown files, indexed by `php data/build_cyber.php`.

### Deploying

You need hosting with PHP 8. The site runs on PHP 8.4 in production and is developed on 8.3.

1. Copy every file of the repository to the web root.
2. To turn on the contact form, copy `config.example.php` to `config.php` and fill in your Cloudflare Turnstile keys and the address that receives the messages.

Without `config.php`, the site renders normally and the form says it is turned off. On Apache, `.htaccess` forces HTTPS and blocks hidden files. Other servers run the site without it.

### Running locally

```sh
php -S localhost:8000
```

There is nothing else to install. To try the form, copy `config.example.php` to `config.php` without editing it: Cloudflare accepts its test keys on `localhost`.

### Project layout

- `index.php` and `partials/os.php`: the desktop version. Script in `assets/js/os.js`, styles in `assets/css/os.css`.
- `classique.php`, `en.php` … `zh.php` and `partials/home.php`: the classic version.
- `projet.php?p=<slug>`: the page of one project.
- `cyber.php`: the defensive security notes.
- `data/`: texts (`i18n*.php`), projects (`projects*.php`), logos and tools (`apps.php`, `tools.php`).
- `partials/bootstrap.php`: session, CSRF token, security headers, language list. `partials/settings.php` reads `config.php`.
- `scripts/export_public.php`: builds this repository from the full project.
- `docs/`: the screenshots in this file.

### Checks

```sh
php data/check_i18n.php     # fails if a translation is missing
php data/build_sitemap.php  # rebuilds sitemap.xml
```

### What isn't here

My private area (dashboard, calendar, apprenticeship job watch) runs on the same domain but isn't published, and neither are my configuration files. The Dashboard link in the Dock points to a page that isn't in this repository.

### License

The code is under the [MIT License](LICENSE). My texts, photos and project images stay all rights reserved, so please ask before reusing them. Third-party libraries, fonts, icons and the sources of the cyber notes keep their own licenses, listed in [NOTICE.md](NOTICE.md).

## Français

Le code public de mon portfolio, en ligne sur [yanislameche.fr](https://yanislameche.fr). Je suis en troisième année de BUT Réseaux et Télécommunications, parcours cybersécurité, à l'IUT de Valence, et en alternance chez AMGCOM.

### Contexte

Le site accompagne mes candidatures, pour l'alternance comme pour la poursuite d'études. Au départ, c'était une page classique qu'on fait défiler. J'ai ensuite construit une version qui imite un bureau macOS, avec sa barre des menus, son Dock et des fenêtres qu'on déplace à la souris. Elle est devenue la page d'accueil. Sur téléphone, le même contenu prend la forme d'un écran d'accueil iOS sur deux pages, avec la recherche et le sélecteur d'apps.

La version classique reste en ligne. Tout le site existe en français, en anglais, en espagnol, en italien, en allemand et en chinois.

Il est hébergé chez IONOS, sans framework ni étape de build : les pages sont des fichiers PHP copiés tels quels sur le serveur.

### Comment ça marche

Chaque page commence par `partials/bootstrap.php`. Il ouvre la session, crée le jeton CSRF et un nonce CSP pour la requête, envoie les en-têtes de sécurité et choisit la langue. La page lit ensuite ses textes dans `data/` et affiche un gabarit. Rien n'est construit à l'avance, sauf `sitemap.xml` et l'index des fiches cyber.

```mermaid
flowchart LR
    visiteur(["Visiteur"]) --> entree["Point d'entrée<br>index.php<br>classique.php, en.php … zh.php<br>projet.php?p=slug<br>cyber.php?note=id"]
    entree --> boot["partials/bootstrap.php<br>session, jeton CSRF, nonce CSP,<br>en-têtes de sécurité, langue"]
    boot --> tpl["Gabarits<br>os.php : bureau et téléphone<br>home.php : page classique<br>layout.php : en-tête, menu et pied<br>des autres pages"]
    data[("data/<br>i18n*.php, projects*.php,<br>apps.php, cyber/graph.json")] --> tpl
    tpl --> html["Page HTML"]
    html -->|charge| assets["assets/<br>os.js, portfolio.js, cyber.js,<br>three.js, GSAP, Lenis"]
```

Le formulaire de contact envoie vers `process_contact.php`, qui fait ses contrôles dans cet ordre :

```mermaid
flowchart LR
    form(["Formulaire de contact"]) -->|POST| handler["process_contact.php"]
    handler --> checks{"Jeton CSRF, champ piège,<br>3 s minimum, limites d'envoi"}
    checks -->|refusé| error["Message d'erreur"]
    checks -->|accepté| turnstile{"Cloudflare Turnstile,<br>vérifié sur le serveur"}
    turnstile -->|refusé| error
    turnstile -->|accepté| mail["mail() vers l'adresse<br>indiquée dans config.php"]
```

### Langages et bibliothèques

GitHub compte environ 60 % de PHP, 20 % de CSS et 20 % de JavaScript.

- PHP génère toutes les pages et traite le formulaire de contact. Il n'y a ni framework ni Composer.
- Le CSS est écrit à la main, avec des variables pour le thème clair et le thème sombre.
- Le JavaScript est natif. Il fait tourner le bureau, les gestes tactiles du téléphone et les fiches cyber.
- three.js dessine le globe des projets. GSAP, ScrollTrigger et Lenis animent la version classique. Ces bibliothèques sont copiées dans `assets/js/vendor/` : aucune n'est chargée depuis un CDN, et la politique de sécurité du site l'interdirait de toute façon.
- Les fiches cyber sont des fichiers Markdown, assemblés par `php data/build_cyber.php`.

### Mettre le site en ligne

Il faut un hébergement avec PHP 8. Le site tourne en PHP 8.4 en production et se développe en 8.3.

1. Copier tous les fichiers du dépôt à la racine du site.
2. Pour activer le formulaire de contact, copier `config.example.php` en `config.php`, puis y mettre vos clés Cloudflare Turnstile et l'adresse qui reçoit les messages.

Sans `config.php`, le site s'affiche normalement et le formulaire signale qu'il est désactivé. Sur Apache, le `.htaccess` force le HTTPS et bloque l'accès aux fichiers cachés. Sur un autre serveur, le site tourne sans lui.

### Lancer en local

```sh
php -S localhost:8000
```

Il n'y a rien d'autre à installer. Pour essayer le formulaire, copiez `config.example.php` en `config.php` sans le modifier : ses clés de test Cloudflare sont acceptées sur `localhost`.

### Arborescence

- `index.php` et `partials/os.php` : la version bureau. Scripts dans `assets/js/os.js`, styles dans `assets/css/os.css`.
- `classique.php`, `en.php` … `zh.php` et `partials/home.php` : la version classique.
- `projet.php?p=<slug>` : la page d'un projet.
- `cyber.php` : les fiches de cybersécurité défensive.
- `data/` : textes (`i18n*.php`), projets (`projects*.php`), logos et outils (`apps.php`, `tools.php`).
- `partials/bootstrap.php` : session, jeton CSRF, en-têtes de sécurité, liste des langues. `partials/settings.php` lit `config.php`.
- `scripts/export_public.php` : génère ce dépôt à partir du projet complet.
- `docs/` : les captures de ce fichier.

### Vérifications

```sh
php data/check_i18n.php     # échoue si une traduction manque
php data/build_sitemap.php  # régénère sitemap.xml
```

### Ce qui n'est pas ici

Mon espace privé (tableau de bord, agenda, veille alternance) tourne sur le même domaine mais n'est pas publié, pas plus que mes fichiers de configuration. Le lien « Dashboard » du Dock mène donc à une page absente de ce dépôt.

### Licence

Le code est sous [licence MIT](LICENSE). Mes textes, mes photos et les images de projets restent tous droits réservés : demandez-moi avant de les reprendre. Les bibliothèques, les polices, les icônes et les sources des fiches cyber gardent leur propre licence, détaillée dans [NOTICE.md](NOTICE.md).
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

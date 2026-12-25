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
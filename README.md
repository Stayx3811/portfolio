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
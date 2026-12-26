# DESIGN.md · portfolio public

À lire avant toute modification de `index.php`, des pages de langue (`en.php`, `es.php`, `it.php`, `de.php`, `zh.php`), de `projet.php`, `partials/`, `assets/css/portfolio.css` ou `assets/js/portfolio.js`. L'espace privé (dashboard, alternance, deals, login) garde ses propres feuilles et n'est pas concerné.

## Idée (refonte du 2026-12-24)

Un fond noir à trame de points, un seul accent cyan « terminal », du texte qui porte la page. Référence d'ambiance : foxhack.fr (noir, cartes vitrées, images en niveaux de gris qui reprennent leur couleur au survol, jauge de défilement ASCII), sans copier sa structure. Barre mobile reprise d'AURA (aura-projet.github.io).

Le symbole de la marque se transforme : invite de terminal, puis bonhomme au trait, puis switch, avec un glitch toutes les 4,5 s (`brand_mark()` dans `partials/layout.php`, IIFE `[data-morph]` à la fin de `portfolio.js`). Il apparaît dans la navigation et au centre de la sphère 3D du hero. `BRAND_MARK = 'switch'` fige le switch.

Ce qu'on refuse : le hero centré avec trois cartes, les sections de plusieurs écrans de haut (la page faisait 13 500 px sur bureau, elle en fait 9 400 avec deux sections de plus), une couleur par section, le nom géant détouré, la photo de Yanis au centre du hero.

## Palette

| Rôle | Variable | Sombre | Clair |
|---|---|---|---|
| Fond | `--bg` | #080808 + trame `radial-gradient` 22 px | #f4f4f6 |
| Surface | `--surface` | #111214 | #ffffff |
| Texte | `--text` | #f2f2f0 | #16161a |
| Texte secondaire | `--text2` / `--text3` | #a3a3a0 / #7a7a77 | |
| Accent unique | `--brand` | #22D3EE | #0E7490 |
| Filets | `--border` / `--border2` | blanc 8 % / 14 % | |

Les anciennes couleurs de route (`--c-but`, `--c-perso`, `--c-dip`) ne servent plus que de petits repères (badge « Nouveau », topologie). Pas de dégradé décoratif. Vignettes de projets en niveaux de gris, couleur au survol (bureau) ; en couleur sur mobile.

Thème clair et sombre : interrupteur lune/soleil, classe `light` sur `body`, `localStorage` `theme`.

## Typographie

- Bricolage Grotesque pour les titres (`--dp`) et Instrument Sans pour le texte (`--ui`), auto-hébergées dans `assets/fonts/` (OFL). Le 2026-12-25, Yanis a écarté Geist, qu'il trouvait trop « police d'IA générique ».
- Dates, chiffres, codes SAÉ, méta des cartes : Instrument Sans en chiffres tabulaires (`--mono` pointe sur Instrument Sans). Aucune police à chasse fixe pour l'heure, les dates ou les chiffres.
- `--code` (police système à chasse fixe) sert seulement au vrai code : écran de démarrage, jauge ASCII, blocs de code des fiches cyber.
- Chinois : `html:lang(zh) body` ajoute PingFang SC, Microsoft YaHei, Noto Sans SC derrière Instrument Sans.
- Échelle : display `clamp(2.75rem, 7vw, 5.75rem)` graisse 650, h2 `clamp(1.875rem, 3.6vw, 2.875rem)`, texte 1.0625rem, mesure 65ch.

## Formes

- Rayons : 999 px (boutons, pilules), 14-20 px (cartes), 24 px (carte AURA).
- Filets 1 px. Les listes (compétences, parcours, certifications, logiciels libres) sont des lignes séparées par des filets, pas des cartes.
- Ombres seulement sur ce qui flotte (barre mobile, menu des langues).

## Mouvement

- Libs auto-hébergées sans build : GSAP 3 + ScrollTrigger, Lenis, three.js 0.188 (`assets/js/vendor/three/`, MIT).
- Écran de démarrage : terminal façon Kali, une fois par onglet (`sessionStorage` `booted`).
- Hero : sphère réseau three.js (`assets/js/hero3d.js`), 180 nœuds, paquets qui circulent, parallaxe à la souris. Chargée par `import()` seulement au-delà de 980 px, sans `prefers-reduced-motion` ni Save-Data, en pause hors écran ou onglet caché. Environ 430 Ko compressés, jamais téléchargés sur mobile.
- Jauge de défilement ASCII à droite (bureau au-delà de 1100 px) : règle 0-100 % par pas de 0,5, repère fixe à 46 % de la hauteur. Fine barre cyan en haut sur les autres écrans.
- Easing `cubic-bezier(.22,1,.36,1)`. Contenu visible par défaut : le JS pose les états de départ. Réduction des animations : pas de glitch, pas de 3D, pas de Lenis.

## Composants

- Navigation bureau : Moi, Projets, Compétences, Cyber (page `cyber.php`), Parcours, Contact.
- Mobile (880 px et moins) : barre flottante en bas, Accueil, Projets, Cyber, Contact et « Plus ». « Plus » déplie des tuiles (Moi, Compétences, Ma façon de travailler, Parcours, Espace privé) et pose un voile `backdrop-filter: grayscale(1) blur(8px)` ; le reste de la page passe `inert`. Fermeture : voile, Échap, `pageshow`, passage en bureau.
- En ce moment : cartes compactes, bande horizontale à défilement sur mobile.
- Projets : AURA en tête, puis une grille unique filtrable Tout / BUT / Perso (9 cartes visibles, bouton « Afficher tous les projets »). Les ancres `#but` et `#perso` filtrent la grille. Sur mobile, cartes horizontales avec vignette à gauche.
- Sans image : couverture au trait (icône Lucide de `COVER_ICONS` dans `partials/bootstrap.php`) sur trame cyan. `project_media()` vérifie que le fichier existe.
- Compétences : façade de switch réseau. Chaque compétence est un port avec sa diode de couleur ; un clic affiche les matières et les projets où elle a servi (`proof` dans `data/apps.php`). Les outils suivent, par groupe.
- Ma façon de travailler : un flux d'étapes avec le logo de chaque outil (`flow`). Un point lumineux passe d'un outil au suivant (un relais toutes les 0,8 s, cycle de 4 s), le logo s'allume quand il part, les tirets glissent vers une flèche ; à la verticale sur mobile. En mouvement réduit, le relais ralentit (6 s) sans s'arrêter, et le halo est dans le dégradé, pas en `filter`. Puis les logiciels du quotidien avec une phrase sur leur usage (`daily`, 12 outils), puis les logiciels libres et des favoris GitHub (jamais d'outils offensifs).
- Parcours : expériences en lignes datées à gauche, certifications en liste collante à droite.
- Images générées par IA : `'ai' => true` les repère dans `data/projects.php`, sans rien afficher (légende retirée à la demande de Yanis le 26/12/2026). Retirer ce drapeau quand une vraie photo la remplace.
- Matériel d'un projet : la clé `shop` (AURA, T-Dongle S3) liste les pièces et leurs liens marchands, sous le titre `p_shop`. Aucun prix, aucun lien affilié. Vérifier que chaque page vend bien le modèle cité avant de l'ajouter.
- Page projet `projet.php?p=<slug>` : bandeau image (ou couverture), fiche, récit, outils, liens, galerie, précédent et suivant.

## Langues

Six langues, déclarées une seule fois dans la constante `LANGS` de `partials/bootstrap.php` : fr, en, es, it, de, zh. Le français et l'anglais vivent dans `data/i18n.php` et `data/projects.php` ; les quatre autres sont des surcouches `data/i18n_<code>.php` et `data/projects_<code>.php` posées sur l'anglais.

- Ajouter ou modifier un texte : le faire en français et en anglais, puis dans les quatre surcouches.
- Avant un envoi : `php data/check_i18n.php` doit afficher « Traductions completes ». `--self-test` prouve que chaque contrôle sait échouer.
- Après l'ajout d'un projet ou d'une langue : `php data/build_sitemap.php` régénère `sitemap.xml`.
- Dans `stack`, un nom d'outil reste une chaîne ; un mot courant s'écrit `[fr, en]` et se traduit dans les surcouches.

## Règles à toujours appliquer

- Zéro emoji. Icônes en SVG inline : Lucide via `icon()` (`partials/icons.php`), Papicons via `papicon()` (`assets/img/papicons/`).
- Pas d'eyebrow au-dessus d'un titre, pas de numérotation 01/02/03 décorative.
- Contraste AA minimum dans les deux thèmes.
- Focus visible partout. Sélection de texte et barre de défilement thémées.
- Tout est servi depuis le site : la CSP n'autorise ni CDN ni image externe.
- Textes relus avec le skill `unslop` avant livraison.
- Ne jamais publier : notes, noms des clients d'AMGCOM, IP ou identifiants du VPS, contenu offensif des fiches cyber.


## Couleurs par domaine et par rubrique (2026-12-25)

Le cyan ne porte plus tout le site. Chaque projet a un domaine (`PROJECT_CATS` dans `partials/bootstrap.php`), et chaque domaine a une couleur : réseau et télécoms #22D3EE, cybersécurité #F472B6, systèmes et cloud #A78BFA, dev et web #F5B544, matériel et modding #34D399 (variables `--c-*`, versions foncées en thème clair). Les cartes, les filtres de domaine, le menu des projets et les noeuds du globe utilisent cette couleur. Chaque rubrique de l'accueil redéfinit `--brand` (En ce moment ambre, Moi vert, Projets cyan, Compétences violet, Méthode rose, Parcours ambre, Contact cyan). Le bouton Espace privé est violet.

## Scènes 3D

- Hero : un globe réseau (`start()` dans `assets/js/hero3d.js`). Chaque projet y est un noeud cliquable, et il tourne quand on le fait glisser. Les étiquettes sont des liens HTML, focusables quand elles sont sur la face visible. La rotation automatique reste active même avec `prefers-reduced-motion`, mais plus lente. Le bouton pause a été retiré le 2026-12-26 à la demande de Yanis. Les liens entre projets sont des tubes fins noirs en thème clair, presque blancs en sombre, estompés au dos du globe ; le nom d'un projet a un fond pour rester lisible par-dessus, et passe à gauche de son point s'il déborde du cadre.
- Projets : un menu façon console de salon, sans WebGL. Le projet choisi occupe tout le fond, une rangée de vignettes défile dessous et la vignette choisie grandit. Au survol, aux flèches ou au clavier, on change de projet. Au doigt, le premier appui choisit la vignette, le second ouvre la fiche. Deux calques de fond s'échangent, et les vignettes viennent des fichiers `*-thumb.webp` (480×300) générés à côté de chaque image de projet.
- AURA : une vue éclatée du matériel, 101 images rendues en 3D (`assets/img/projets/aura/demontage/{grand,petit}`, copiées du site AURA). L'image suit le défilement et le glisser, avec les flèches au clavier. La version `petit` sert sous 700 px de large. Les captures du tableau de bord ne sont plus publiées tant que le projet est en cours.
- Sans WebGL ou en mode économie de données : le globe laisse une liste de liens.

## Défilement et fond (2026-12-25)

- Un dégradé fixe (`body::before`) prend la couleur `--brand` de la rubrique visible et de la suivante (`--g1`, `--g2`, propriétés `@property` qui s'animent). `--lift` va de 0 à 1 avec le défilement : le fond s'éclaircit en descendant.
- Cartes, étapes, certifications, logiciels et centres d'intérêt apparaissent au défilement. Ils glissent quand les animations sont permises et passent en simple fondu avec `prefers-reduced-motion`.
- La case Cloudflare Turnstile est toujours visible (`appearance: always`). Le script se charge quand le formulaire arrive à 500 px de l'écran.
- Filtres des projets : une ligne de commande façon console (`.pq`) avec Tout, BUT, Perso et les domaines ; le compteur suit. Chaque carte porte un badge BUT ou Perso sur fond plein, lisible quelle que soit l'image.
- Logiciels libres : logo local quand il existe (`assets/img/oss/<slug>.svg|png`, ou `si-*` de `assets/img/tools`), sinon une initiale colorée.
- Parcours : frise centrale en zigzag avec une pastille d'icône sur la ligne, comme l'ancien site. Les certifications passent dessous, en grille.

## Thème clair, contraste et mouvement (2026-12-25)
- Aucun fond sombre codé en dur sans sa version `body.light` : les cartes « En ce moment », les groupes d'outils, la frise et les certifications passent en blanc franc en thème clair.
- En thème clair, le texte courant est un peu plus appuyé (graisse 450, gris `#3f3f46`) et les libellés de formulaire, filtres et outils montent à 550.
- Pastilles d'icône des compétences et des étiquettes : teinte de la couleur de section, jamais noir sur noir. En thème sombre, les logos d'outils ont un fond clair de 3 px pour que les logos foncés restent visibles.
- « Espace privé » tient sur une ligne. Sous 1240 px il ne garde que son icône, et les liens de navigation resserrent leurs marges.
- Mouvement (skill better-motion) : un bouton pressé passe à `scale(.96)` en 150 ms. Les apparitions au défilement glissent de 16 px en 450 ms, avec un décalage plafonné à 5 × 60 ms. L'élément rend ensuite ses propres transitions, sinon ses survols restent décalés.
- Couvertures de projet : photo réaliste au format 16:10, enregistrée dans `assets/img/projets/<slug>/illustration.webp` (1600 × 1000) avec sa vignette `illustration-thumb.webp` (480 × 300). Les images générées portent `'ai' => true`, un repère interne.
- Galerie d'un projet (`gallery` dans `data/projects.php`) : chaque image a une légende d'une phrase, traduite dans `data/projects_<code>.php`. Schémas nommés `schema*.webp`, fond `#11141B`, boîtes `#1B202B` cernées de couleur, Instrument Sans, 1600 px de large, avec une version `-en` pour les langues autres que le français. Ils prennent toute la largeur ; les captures vont par deux. `project_gallery()` (`partials/bootstrap.php`) calcule cette mise en page pour les deux versions du site. Un clic agrandit l'image : `<dialog class="zoom">` sur le bureau (sur téléphone, un schéma garde une taille lisible et défile de côté), l'image seule sur le site classique.
- Avant de publier une capture : aucune adresse IP réelle, aucun nom, mail, numéro, SSID, adresse MAC, mot de passe ni jeton. Rogner d'abord, flouter ensuite, sans métadonnées.
- Dans une galerie, les vraies captures et photos passent avant les schémas. Une photo qui ne vient pas du projet le dit dans sa légende, avec l'auteur et la licence, et figure dans `NOTICE.md`.
- Textes des projets : le mot courant d'abord, le terme technique entre parenthèses quand un recruteur peut le chercher (« réseaux séparés (VLAN) », « prix médian », « un deuxième système, séparé du premier (un emuMMC) »). Pas de jargon sans explication dans le résumé.
- Boutiques : logo de 18 px devant le nom (`assets/img/shops/`, liste `SHOP_LOGOS` dans `partials/bootstrap.php`), sur les fiches projet et dans la liste d'envies. Une boutique absente de la liste s'affiche sans logo.

## Version bureau, page d'accueil (2026-12-25)

L'accueil `/` présente le portfolio comme un Mac. Le site classique reste en ligne : `classique.php` en français, `en.php` à `zh.php` pour les autres langues ; l'app « Site classique » y mène, et le pied de page du site classique ramène à l'accueil (« Version bureau »). L'accueil est sa propre page canonique (`/`, `/?lang=xx`) et ouvre le sitemap ; `os.php` redirige vers `/`.

- Fichiers : `index.php` qui inclut `partials/os.php` (gabarits `<template id="tpl-...">`, un par app), `assets/css/os.css`, `assets/js/os.js` (JS natif, aucune dépendance), fond du bureau `assets/img/os/wall-desk.webp` (photo de Mohammad Alizade sur Unsplash, 2880 px, la même en thème clair et sombre), fond du téléphone `assets/img/os/wall-phone.webp` (photo de BoliviaInteligente sur Unsplash, 1200 × 1920, la même dans les deux thèmes). Un voile réglé par `--wall-dim` (`.34` en sombre, `.12` en clair) garde les noms d'apps lisibles. Textes dans la clé `os` de `data/i18n*.php`.
- Démarrage : initiales YL sur fond noir et barre de progression, une fois par session (`sessionStorage['os-booted']`). La barre suit un vrai préchargement : photos, vignettes, fond d'écran, première vue AURA (liste `preload` dans `$DATA`), images des gabarits, une vue AURA sur dix et les modules three.js du globe. Minimum 1,3 s, maximum 7 s. Pas de bouton pour passer : Échap ou Entrée l'écourtent au clavier. Les sessions suivantes préchargent en tâche de fond (`requestIdleCallback`).
- Bureau (plus de 760 px) : barre des menus translucide toujours visible (menus Fichier, Fenêtre, Aller, Aide, langue, thème, horloge), widgets horloge, « En ce moment » et AURA. Au démarrage, Moi et Parcours s'ouvrent en haut à gauche, alignés sur les widgets (18 px du bord, 22 px entre elles), à 46 % et 52 % de la hauteur utile : le fond d'écran reste visible dessous, pour que le visiteur voie un bureau et non deux fenêtres qui seraient tout le site (Moi seul si l'écran est trop étroit). Pas de texte d'aide sur le bureau.
- Dock : icônes seules, le nom de l'app (`os.apps`) s'affiche dans une bulle au-dessus au survol ou au clavier, comme sur macOS. Le nom court sous l'icône (`os.short`) ne sert qu'aux écrans sans survol et au téléphone. Agrandissement sous la souris : l'icône survolée prend 28 % (`--k: .28`, Yanis trouvait le doublement excessif), ses voisines grossissent sur environ trois icônes de chaque côté (variable `--m` par icône, cosinus, une écriture par image), et le Dock se décale pour garder l'icône sous le pointeur. La loupe reste active avec `prefers-reduced-motion`, comme sur macOS, seules les transitions sont retirées. Bulle du nom avec une pointe au-dessus de l'icône, rebond de l'icône au lancement (deux sauts, propriété `translate`) et point sous les apps ouvertes. Après le séparateur : Terminal, Dashboard (cadenas, mène à `login.php`) et Site classique. Clic droit (ou touche Menu, Maj+F10) sur une icône : petit menu Ouvrir, ou Afficher et Quitter quand l'app tourne ; sur téléphone, l'appui long propose Fermer l'app.
- Icônes des apps, façon macOS : tuile en dégradé vertical par app (`--t` en haut, `--b` en bas dans `os.css`), reflet en haut, glyphe blanc légèrement ombré, détails dans la teinte de l'app (`--ink`). Parcours et Site classique prennent l'inverse, tuile claire et glyphe en couleur, comme certaines apps d'Apple. Dessins propres au site en SVG 64 × 64 (`$APP_ICON` dans `partials/os.php`, classes `w`, `w2`, `i`, `i2`, `is`, `is2`, `ws`, `a`, `as`, `gr`). Aucune icône d'application tierce (celles de macosicons.com sont protégées), pas d'emoji.
- Fenêtres : opaques (pas de `backdrop-filter`, pour la fluidité), feux tricolores (fermer, réduire dans le Dock, plein écran), déplacement par la barre de titre en `translate3d` (position écrite au lâcher), redimensionnement par le bord droit, le bas et le coin. L'ouverture part de l'icône du Dock. La réduction joue l'effet génie : images clés calculées (contour `clip-path` en S puis écrasement vers l'icône), le retour joue les mêmes à l'envers. Avec `prefers-reduced-motion`, simple fondu.
- Apps : Projets (Finder filtrable ; la fiche entière se lit dans l'app : photo jamais rognée, texte, images, outils, liens, projet précédent et suivant. Aucun lien du bureau ne mène à `projet.php`, qui a l'habillage du site classique ; les points du globe ouvrent aussi l'app), Moi, Compétences (panneaux façon Réglages), Fiches cyber (arborescence et graphe façon Obsidian, notes chargées depuis `cyber.php?part=1` et lues dans l'app, sans lien vers la page ; sur téléphone, une vue à la fois : Fiches, Note, Graphe), Parcours, Contact (mêmes règles que le formulaire de l'accueil, Turnstile compris ; l'adresse e-mail n'est écrite nulle part sur le site, le bouton « Écrivez-moi » de Moi ouvre cette app), Globe (`hero3d.js`), Démontage AURA (101 vues, curseur et étapes), Liste d'envies (`wish` dans `data/apps.php` : modèle, revendeur, prix relevé à une date affichée, photo officielle du produit en 240 × 240 sur fond blanc dans `assets/img/wish/`, lien `rel="noopener nofollow"`), Terminal (`help`, `ls`, `open`, `cat`, `lang`...).
- Téléphone (760 px et moins, tablette tenue en portrait, ou téléphone en paysage) : écran d'accueil iOS sur deux pages qui défilent avec aimantation et points de page. Page 1 : widgets, dossiers Projets BUT et Projets perso, Compétences, Fiches cyber. Page 2, ce qui compte moins pour un recruteur : AURA, Globe, Terminal, Envies, Dashboard, Site classique, Langue. Le Dock garde Projets, Moi, Parcours, Contact, avec leur nom.
- Gestes : glisser vers le bas sur l'accueil ouvre la recherche (apps et projets, fond flou, le panneau suit le doigt) ; glisser depuis le bas de l'écran ouvre les apps ouvertes. Dans une app, la barre du bas (zone de 34 px) : coup rapide vers le haut, retour à l'accueil (l'app rétrécit vers son icône et reste ouverte) ; glisser posément au-delà d'un cinquième de l'écran, ou tirer puis s'arrêter, sélecteur d'apps (une minuterie arme l'arrêt, un doigt immobile n'envoie plus d'événement) ; glisser de côté, app précédente. Le bouton retour du navigateur revient à l'accueil.
- Sélecteur d'apps : cartes empilées sur fond flou, défilement horizontal avec ressort sans rebond et élan projeté, une carte jetée vers le haut (ou sa croix) ferme l'app, toucher une carte la rouvre, toucher le vide ramène à l'accueil. Huit apps gardées en vie au plus. Tout passe par `transform` et `opacity`.
- Seules photos de Yanis : la photo de profil (`assets/img/me/yanis-profil.webp` et `-sm`, recadrée en 4:5 depuis `_photos/portfolio-yanis-noir-blanc-v2.PNG`, la même sur les deux versions) et celle de la présentation AURA.
- Retour depuis le site classique : bouton « Vue bureau » à côté d'« Espace privé » (`os_url()` dans `partials/layout.php`), et tuile dans le menu « Plus » sur mobile.
- Lien direct : `/?app=cyber`, `/?app=projets&p=aura`, `/?lang=en`.


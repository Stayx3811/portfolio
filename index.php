<?php
/* Accueil du site (/) : la version bureau, rendue par partials/os.php.
   /?lang=en|es|it|de|zh change la langue ; /?app=cyber ouvre une app,
   /?app=projets&p=aura ouvre la fiche d'un projet.
   Le site classique reste en ligne : classique.php en francais, en.php,
   es.php, it.php, de.php et zh.php pour les autres langues. */
$lang = (string)($_GET['lang'] ?? 'fr');   // valide par bootstrap.php (LANGS), sinon 'fr'
require __DIR__ . '/partials/os.php';

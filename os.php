<?php
/* Ancienne adresse de la version bureau : elle est devenue l'accueil (/).
   Redirection permanente, en gardant ?lang, ?app et ?p. */
$q = array_intersect_key($_GET, array_flip(['lang', 'app', 'p']));
header('Location: ./' . ($q ? '?' . http_build_query($q) : ''), true, 301);
exit;

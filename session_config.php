<?php
/* Configuration de session partagee : duree longue pour eviter les
   reconnexions repetees en PWA sur iPhone (Safari / ecran d'accueil).
   A inclure AVANT tout appel a session_start(). */

$lifetime = 60 * 60 * 24 * 30; // 30 jours

ini_set('session.gc_maxlifetime', (string) $lifetime);

session_set_cookie_params([
    'lifetime' => $lifetime,
    'path'     => '/',
    'secure'   => true,     // le site est en HTTPS (force par .htaccess)
    'httponly' => true,     // inaccessible en JavaScript
    'samesite' => 'Lax',
]);

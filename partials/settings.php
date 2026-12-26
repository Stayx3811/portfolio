<?php
/* =====================================================================
   Reglages du site, lus dans un seul fichier facultatif : config.php a la
   racine (modele : config.example.php, ignore par git une fois copie).

   Sans config.php, le site s'affiche normalement : seul le formulaire de
   contact reste desactive, faute de cles Turnstile et de destinataire.

   Les anciens fichiers config_turnstile.php et config_contact.php sont
   encore lus s'ils existent, pour qu'un serveur deja configure continue
   de marcher sans changement. config.php l'emporte sur eux.
   Utilise par partials/bootstrap.php et process_contact.php.
   ===================================================================== */

function site_settings(): array
{
    static $settings = null;
    if ($settings !== null) return $settings;

    $root = dirname(__DIR__);
    $settings = [];
    foreach (['config_turnstile.php', 'config_contact.php', 'config.php'] as $file) {
        if (!is_file("$root/$file")) continue;
        $values = require "$root/$file";
        if (is_array($values)) $settings = array_replace($settings, $values);
    }
    return $settings += [
        'site_key'   => '',                          // cle publique Turnstile, ecrite dans la page
        'secret_key' => '',                          // cle secrete Turnstile, reste sur le serveur
        'recipient'  => '',                          // boite qui recoit les messages
        'domain'     => 'yanislameche.fr',           // domaine attendu par Turnstile
        'mail_from'  => '',                          // expediteur, sur le domaine de l'hebergeur ; vide : le destinataire
    ];
}

<?php
/* =====================================================================
   Modele de reglages. Copier ce fichier en config.php (ignore par git)
   et le remplir. Sans config.php, le site s'affiche quand meme : seul le
   formulaire de contact reste desactive.

   Les cles ci-dessous sont les cles de TEST de Cloudflare : le widget
   passe toujours. Elles ne marchent que sur localhost ; en ligne,
   process_contact.php les refuse. Pour de vraies cles : tableau de bord
   Cloudflare, Turnstile, Add widget, mode Managed, avec votre domaine.
   ===================================================================== */

return [
    'site_key'   => '1x00000000000000000000AA',
    'secret_key' => '1x0000000000000000000000000000000AA',

    // Boite qui recoit les messages du formulaire
    'recipient'  => 'boite@example.com',

    // Domaine du site, et adresse d'expedition qui doit lui appartenir.
    // Laisser mail_from vide si la boite ci-dessus est deja sur ce domaine.
    'domain'     => 'yanislameche.fr',
    'mail_from'  => '',
];

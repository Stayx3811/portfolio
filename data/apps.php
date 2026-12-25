<?php
/* =====================================================================
   Donnees partagees par l'accueil (partials/home.php) et la version
   bureau (os.php) : noms et logos qui ne se traduisent pas. Les textes
   (role de chaque etape, raison de chaque logiciel) vivent dans
   data/i18n*.php sous les memes cles.
   Logos : assets/img/tools (Simple Icons CC0, devicon MIT, icones
   extraites des logiciels installes pour T3 Code et MobaXterm).
   ===================================================================== */

if (!defined('PORTFOLIO')) { http_response_code(404); exit; }

return [
  /* chaine de travail : cle => [logo, nom] ; texte dans $T['flow'][cle] */
  'flow' => [
    'obsidian'   => ['si-obsidian.svg', 'Obsidian'],
    'github'     => ['si-github.svg', 'GitHub'],
    'claude'     => ['si-claude.svg', 'Claude Code'],
    'playwright' => ['playwright.svg', 'Playwright'],
    'web'        => ['si-ionos.svg', 'yanislameche.fr'],
  ],

  /* logiciels du quotidien : cle => [logo, nom] ; raison dans $T['daily'][cle] */
  'daily' => [
    'brave'        => ['si-brave.svg', 'Brave'],
    'mullvad'      => ['si-mullvad.svg', 'Mullvad VPN'],
    't3code'       => ['t3code.png', 'T3 Code'],
    'vscode'       => ['vscode.svg', 'VS Code'],
    'bitwarden'    => ['si-bitwarden.svg', 'Bitwarden'],
    'mobaxterm'    => ['mobaxterm.png', 'MobaXterm'],
    'packettracer' => ['si-cisco.svg', 'Packet Tracer'],
    'rpi'          => ['raspberrypi.svg', 'Raspberry Pi Imager'],
    'localsend'    => ['si-localsend.svg', 'LocalSend'],
    'filezilla'    => ['si-filezilla.svg', 'FileZilla'],
    'drive'        => ['si-googledrive.svg', 'Google Drive'],
    'discord'      => ['si-discord.svg', 'Discord'],
  ],

  /* logos des puces de « Ma facon de travailler » */
  'chips' => [
    'Obsidian Git' => 'si-obsidian.svg', 'Mermaid' => 'si-mermaid.svg', 'GSAP' => 'si-greensock.svg',
    'Playwright' => 'playwright.svg', 'OWASP' => 'si-owasp.svg', 'PayloadsAllTheThings' => 'si-github.svg',
  ],

  /* competences du BUT (meme ordre que $T['skills']) : projets ou elles ont servi */
  'proof' => [
    ['kifaitoo-windows', 'infra-acme', 'infra-virtualisee', 'openstack-scripte'],
    ['wifi-avance', 'pbx-yeastar', 'multi-sites', 'wifi-campus'],
    ['ce-site', 'deal-sniper', 'ccna-trainer', 'boite-lettres'],
    ['securiser-si', 'durcissement-linux', 'audit-ipbx', 'pentest'],
    ['aura', 'supervision-nagios', 'iptv-recyclage'],
  ],

  /* logo des certifications qui n'en ont pas dans data/i18n*.php (cle : nom, identique dans les six langues) */
  'cert_logos' => [
    'Connect and Protect: Networks and Network Security' => 'assets/img/tools/si-google.svg',
    'SecNumacadémie' => 'assets/img/brands/anssi.svg',
    'PIX' => 'assets/img/brands/pix.svg',
  ],

  /* couleur de chaque sujet du formulaire de contact */
  'topics' => ['emploi' => '#22D3EE', 'etudes' => '#A78BFA', 'site' => '#F5B544', 'autre' => '#F472B6'],

  /* app Liste d'envies de la version bureau : [icone Lucide, couleur, nom, detail [fr, en], boutique, prix en euros, url].
     Prix releves le 25 decembre 2026 (date ecrite dans $T['os']['wish_seen']) : les remettre a jour avec cette date.
     Le detail est en francais ou en anglais ; es, it, de et zh affichent la version anglaise (unites GB, MT/s). */
  'wish' => [
    ['cpu', '#C51A4A', 'Raspberry Pi 5', ['8 Go de RAM', '8 GB RAM'], 'Amazon.fr', 210.41, 'https://www.amazon.fr/dp/B0CK2FCG1K', 'assets/img/wish/pi5.webp'],
    ['memory-stick', '#0A84FF', 'Crucial Pro DDR5', ['Kit 2 × 16 Go, 5600 MT/s', '2 × 16 GB kit, 5600 MT/s'], 'Crucial', 435.59, 'https://www.crucial.fr/memory/ddr5/cp2k16g56c46u5', 'assets/img/wish/ddr5.webp'],
    ['mouse', '#5E5CE6', 'Logitech MX Master 3S', ['Souris sans fil', 'Wireless mouse'], 'Amazon.fr', 69.95, 'https://www.amazon.fr/dp/B07W5JKHFZ', 'assets/img/wish/mx3s.webp'],
    ['headphones', '#1C1C1E', 'Nothing Headphone (1)', ['Casque Bluetooth à réduction de bruit', 'Noise-cancelling Bluetooth headphones'], 'Amazon.fr', 165.99, 'https://www.amazon.fr/dp/B0F66XD5LF', 'assets/img/wish/nothing.webp'],
    ['glasses', '#FF9F0A', 'Ray-Ban Meta (Gen 3)', ['Lunettes connectées, monture Wayfarer', 'Smart glasses, Wayfarer frame'], 'Ray-Ban', 529.00, 'https://www.ray-ban.com/france/electronics/RW4011ray-ban%20meta%20gen%203%20wayfarer-noir/8056266261480', 'assets/img/wish/rayban.webp'],
    ['mouse', '#8E8E93', 'Apple Magic Mouse', ['USB-C, surface Multi-Touch blanche', 'USB-C, white Multi-Touch surface'], 'Apple', 85.00, 'https://www.apple.com/fr/shop/product/mxk53z/a/magic-mouse-usb%E2%80%91c-surface-multi%E2%80%91touch-blanc', 'assets/img/wish/magic.webp'],
    ['split', '#30D158', 'Amazon Basics HDMI Splitter', ['1 entrée, 2 sorties, 4K à 60 Hz', '1 input, 2 outputs, 4K at 60 Hz'], 'Amazon.fr', 19.68, 'https://www.amazon.fr/dp/B0BSMR8CY2', 'assets/img/wish/splitter.webp'],
  ],
];

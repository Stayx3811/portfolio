<?php
/* =====================================================================
   Projets du portfolio, en francais et en anglais.
   ---------------------------------------------------------------------
   Source unique pour la page d'accueil (partials/home.php) et pour les
   pages detaillees (projet.php?p=<slug>). Ajouter un projet = ajouter une
   entree ici, dans les deux langues. L'ordre du tableau est l'ordre
   d'affichage et celui des liens « precedent / suivant ».

   Champs :
     kind     'but' (universitaire) ou 'perso'
     code     code SAE ou etiquette courte (affiche en mono)
     period   periode affichee [fr, en]
     status   'live' = en cours, 'done' = termine
     img      image principale (WebP ou JPG dans assets/img), ou null quand
              il n'y a pas encore de vraie photo : une couverture est dessinee
              avec l'icone Papicons 'icon' (assets/img/papicons/<icon>.svg)
     story    [fr => paragraphes, en => paragraphes] ; le dernier est mis
              en avant comme « ce que j'en retiens »
     stack    outils ; un mot commun (pas un nom propre) s'ecrit [fr, en]
     links    [libelle FR, libelle EN, url]
   Les textes sont du contenu, pas du HTML : ils sont echappes a l'affichage.
   ===================================================================== */

if (!defined('PORTFOLIO')) { http_response_code(404); exit; }

return [

/* ------------------------------ BUT ------------------------------ */

'aura' => [
  'kind' => 'but', 'code' => 'PTUT', 'status' => 'live', 'featured' => true,
  'period' => ['S5–S6 · 2026–2027', 'S5–S6 · 2026–2027'],
  'img' => 'assets/img/projets/aura/pitch.webp',
  'img_pos' => '100% 50%', /* la photo est a droite de la composition */
  'gallery' => [
    'assets/img/projets/aura/demontage/grand/000.webp', 'assets/img/projets/aura/demontage/grand/024.webp',
    'assets/img/projets/aura/demontage/grand/060.webp', 'assets/img/projets/aura/demontage/grand/084.webp',
    'assets/img/projets/aura/pitch-2.webp',
  ],
  'role' => ['Chef de projet, équipe de quatre', 'Project lead, team of four'],
  'title' => ['AURA, sonde de détection réseau et Wi-Fi', 'AURA, a wired and Wi-Fi detection probe'],
  'summary' => [
    'Une sonde qui repère les appareils inconnus en croisant le réseau filaire et le Wi-Fi 2,4 GHz, sans rien installer sur les postes.',
    'A probe that spots unknown devices by cross-checking the wired network and 2.4 GHz Wi-Fi, with nothing to install on the computers.',
  ],
  'story' => [
    [
      'Pour protéger un réseau, il faut savoir ce qui est branché dessus à l\'instant T. Les outils d\'inventaire classiques ne voient que les machines déclarées, parce qu\'ils passent par un petit logiciel installé sur chacune. Un appareil pirate n\'en a pas.',
      'AURA part de NetAlertX, qui voit les machines qui se connectent au réseau filaire, et y ajoute ce qu\'il ne fait pas : écouter le Wi-Fi avec une sonde Kismet sur Raspberry Pi, croiser les deux sources, cartographier le site et alerter.',
      'Quatre scénarios de démonstration guident le projet : un appareil inconnu qui se branche, une borne Wi-Fi sauvage retrouvée jusqu\'à la prise du switch où elle est raccordée, un partage de connexion qui contourne le pare-feu, et un switch non déclaré, trahi par plusieurs appareils derrière la même prise.',
      'Je pilote l\'équipe et je développe le tableau de supervision : API FastAPI, base SQLite, topologie, chronologie, comptes et journal des connexions. Depuis la version 3.1, cinq échecs de connexion d\'affilée créent un incident pour les administrateurs.',
      'Mener quatre personnes sur un an m\'apprend autant que le code : découper en lots, tenir un journal des versions, tester avant de fusionner (plus de 200 tests automatisés à ce jour) et présenter le travail à un jury.',
    ],
    [
      'To protect a network, you need to know what is plugged into it right now. Standard inventory tools only see the declared machines, because they rely on a small program installed on each one. A rogue device has none.',
      'AURA builds on NetAlertX, which sees the machines joining the wired network, and adds what it lacks: listening to Wi-Fi with a Kismet probe on a Raspberry Pi, cross-checking both sources, mapping the site and raising alerts.',
      'Four demo scenarios guide the project: an unknown device plugging in, a rogue Wi-Fi access point traced back to the switch socket it is wired to, a phone hotspot that bypasses the firewall, and an undeclared switch given away by several devices behind the same socket.',
      'I lead the team and build the supervision dashboard: a FastAPI API, a SQLite database, topology, timeline, accounts and a sign-in log. Since version 3.1, five failed sign-ins in a row raise an incident for administrators.',
      'Leading four people over a year teaches me as much as the code: splitting work into batches, keeping a changelog, testing before merging (over 200 automated tests so far) and presenting the work to a jury.',
    ],
  ],
  'stack' => ['NetAlertX', 'Kismet', 'Raspberry Pi', 'Python', 'FastAPI', 'SQLite', 'SNMP'],
  'links' => [
    ['Site vitrine', 'Project site', 'https://aura-projet.github.io/'],
  ],
  /* materiel : [nom, [[enseigne, adresse], ...]], liens verifies le 26/12/2026 */
  'shop' => [
    ['Raspberry Pi 3 B+', [
      ['Kubii', 'https://www.kubii.com/fr/cartes-nano-ordinateurs/2119-raspberry-pi-3-modele-b-1-gb-kubii-5056561800318.html'],
      ['Amazon', 'https://www.amazon.fr/dp/B07BDR5PDW'],
    ]],
    ['Alfa AWUS036NH', [
      ['Avenir Informatique', 'https://www.avenir-informatique.eu/boutique/adaptateurs-usb/14-alfa-network-awus036nh-carte-usb-wifi-b-g-n-2000mw-antenne-5dbi.html'],
      ['AliExpress', 'https://www.aliexpress.com/w/wholesale-alfa-awus036nh.html'],
    ]],
  ],
],

'kifaitoo-windows' => [
  'kind' => 'but', 'code' => 'SAÉ 5.01', 'status' => 'done',
  'period' => ['Semestre 5', 'Semester 5'],
  'img' => 'assets/img/projets/kifaitoo/illustration.webp', 'ai' => true,
  'role' => ['Projet de SAÉ', 'SAÉ project'],
  'title' => ['Réseau Windows sur deux sites', 'Two-site Windows network'],
  'summary' => ['Un domaine Active Directory sur deux immeubles, avec des services réseau (DNS, DHCP) doublés en cas de panne.', 'An Active Directory domain across two buildings, with network services (DNS, DHCP) doubled up in case one fails.'],
  'story' => [
    [
      'L\'entreprise fictive Kifaitoo occupe deux immeubles, Barnave et Alpes. J\'ai donné à chaque service son propre sous-réseau, à la bonne taille (VLSM), et relié les deux sites par deux routeurs Windows avec des routes statiques.',
      'Deux contrôleurs de domaine Windows Server 2025 assurent l\'annuaire et le DNS. Le DHCP est réparti à 50/50 entre les deux serveurs : si l\'un tombe, l\'autre reprend tout le service. Les sites Active Directory orientent chaque poste vers le contrôleur de son immeuble.',
      'Les droits sur les dossiers passent par des groupes (méthode AGDLP), et chaque utilisateur ne voit que les dossiers auxquels il a accès. Deux règles envoyées par le domaine (GPO) limitent le panneau de configuration et la corbeille.',
      'Le sujet ne demandait pas de renforcer la sécurité : le pare-feu Windows est désactivé sur les serveurs et les routeurs. En production, il faudrait n\'ouvrir que les ports utiles (DNS, DHCP, Kerberos, LDAP, SMB).',
    ],
    [
      'The fictional company Kifaitoo has two buildings, Barnave and Alpes. I gave each department its own subnet, cut to the right size (VLSM), and linked the two sites with two Windows routers using static routes.',
      'Two Windows Server 2025 domain controllers run the directory and DNS. DHCP is load-balanced 50/50 between the two servers: if one goes down, the other takes over the whole service. Active Directory sites send each computer to the controller in its own building.',
      'Folder permissions go through groups (the AGDLP method), and users only see the folders they can access. Two rules pushed by the domain (GPOs) restrict the Control Panel and the Recycle Bin.',
      'The brief did not ask for tighter security: Windows Firewall is off on the servers and routers. In production, only the required ports should be open (DNS, DHCP, Kerberos, LDAP, SMB).',
    ],
  ],
  'stack' => ['Windows Server 2025', 'Active Directory', 'DNS', 'DHCP', 'GPO', 'Proxmox'],
  'links' => [],
  'gallery' => [
    ['src' => ['assets/img/projets/kifaitoo/schema.webp', 'assets/img/projets/kifaitoo/schema-en.webp'], 'cap' => [
      'Les deux immeubles, leurs services et les serveurs qui se répliquent.',
      'The two buildings, their departments and the servers that replicate.',
    ]],
  ],
],

'infra-virtualisee' => [
  'kind' => 'but', 'code' => 'SAÉ 5.01', 'status' => 'live',
  'period' => ['Semestre 5', 'Semester 5'],
  'img' => 'assets/img/projets/infra-virtualisee/illustration.webp', 'ai' => true,
  'role' => ['Projet individuel', 'Solo project'],
  'title' => ['Infrastructure web virtualisée', 'Virtualised web infrastructure'],
  'summary' => [
    'Quatre machines virtuelles Debian sur XCP-ng : une passerelle, un WordPress, un Nextcloud et un serveur de sauvegarde.',
    'Four Debian virtual machines on XCP-ng: a gateway, a WordPress, a Nextcloud and a backup server.',
  ],
  'story' => [
    [
      'J\'ai installé quatre machines virtuelles Debian sur le cloud XCP-ng de l\'IUT. La première sert de passerelle : elle filtre le trafic et envoie chaque visiteur vers le bon site. Les trois autres portent un WordPress, un Nextcloud et les sauvegardes.',
      'La passerelle fait le lien entre l\'extérieur et le réseau interne, avec nftables. J\'ai volontairement coupé l\'accès direct à Internet des autres machines. Pour les administrer, je passe d\'abord par la passerelle, en SSH avec une clé.',
      'Le réseau tombait à chaque redémarrage : deux outils, ifupdown et NetworkManager, se disputaient la configuration. Depuis, je n\'en garde qu\'un par machine.',
    ],
    [
      'I installed four Debian virtual machines on the IUT\'s XCP-ng cloud. The first is the gateway: it filters traffic and sends each visitor to the right site. The other three hold a WordPress, a Nextcloud and the backups.',
      'The gateway links the outside and the internal network, using nftables. I deliberately cut the other machines off from direct Internet access. To administer them, I go through the gateway first, over SSH with a key.',
      'The network went down on every reboot: two tools, ifupdown and NetworkManager, were fighting over the configuration. Since then, I keep only one per machine.',
    ],
  ],
  'stack' => ['XCP-ng', 'Xen Orchestra', 'Debian', 'nftables', 'Nextcloud', 'WordPress'],
  'links' => [],
  'gallery' => [
    ['src' => 'assets/img/projets/infra-virtualisee/xen-orchestra.webp', 'cap' => [
      'Les ressources utilisées, vues dans Xen Orchestra.',
      'The resources in use, seen in Xen Orchestra.',
    ]],
    ['src' => ['assets/img/projets/infra-virtualisee/schema.webp', 'assets/img/projets/infra-virtualisee/schema-en.webp'], 'cap' => [
      'Une seule machine est exposée, les autres restent sur le réseau interne.',
      'Only one machine is exposed, the others stay on the internal network.',
    ]],
  ],
],

'infra-acme' => [
  'kind' => 'but', 'code' => 'R5.02', 'status' => 'done',
  'period' => ['Semestre 5', 'Semester 5'],
  'img' => 'assets/img/projets/infra-acme/illustration.webp', 'ai' => true,
  'role' => ['Travail en binôme', 'Pair work'],
  'title' => ['ACME.inc : deux sites Windows sous Proxmox', 'ACME.inc: two Windows sites on Proxmox'],
  'summary' => [
    'Dix machines virtuelles sur un seul Proxmox : un siège et une filiale reliés par un tunnel chiffré, un annuaire Active Directory, des dossiers partagés et un poste réservé à l\'administration.',
    'Ten virtual machines on one Proxmox host: a head office and a branch linked by an encrypted tunnel, an Active Directory, shared folders and a machine reserved for administration.',
  ],
  'story' => [
    [
      'Le sujet demandait de construire le système d\'information d\'une entreprise fictive, ACME.inc, avec un siège et une filiale. Tout tient sur un seul hôte Proxmox 9.2, soit dix VM. Je l\'ai fait en binôme.',
      'Chaque site a son pare-feu pfSense et ses réseaux séparés (VLAN). Un tunnel chiffré IPsec relie les deux, et chaque interface a ses propres règles de filtrage. Les deux contrôleurs de domaine tournent sous Windows Server Core, donc sans bureau : on les administre en PowerShell depuis un bastion, une machine réservée à cet usage.',
      'Les dossiers partagés sont recopiés entre les deux sites (DFS), et les droits passent par des groupes (méthode AGDLP). Nous les avons vérifiés avec quatre comptes de test, depuis un poste du siège et un poste de la filiale : chacun a exactement les accès prévus. S\'y ajoutent des stratégies de groupe, un mot de passe administrateur propre à chaque machine (LAPS), la signature obligatoire des échanges de fichiers (SMB), la collecte des journaux de sécurité, une sauvegarde Veeam du serveur de fichiers et une synthèse de sécurité tirée des guides de l\'ANSSI.',
      'Plusieurs points ont coincé. Windows s\'était installé sur le mauvais disque, qu\'il a fallu agrandir puis redécouper avec diskpart. La frappe automatisée dans la console perdait les majuscules sur un clavier AZERTY, donc nous avons tapé les commandes à la main. Le bastion refusait de démarrer tant que nous n\'avions pas corrigé le réglage du processeur de la VM.',
      'État au 11 décembre, jour de la démonstration : les deux contrôleurs se synchronisent et les dossiers partagés sont accessibles des deux côtés du tunnel. Trois points restent ouverts : la seconde racine DFS (un flux est bloqué entre les sites), les outils d\'administration du bastion, qui demandent un accès Internet, et les instantanés des VM. J\'ai écrit un plan de test machine par machine, avec le résultat attendu de chaque commande. Il nous a servi de fil pour la démonstration.',
    ],
    [
      'The brief was to build the information system of a fictional company, ACME.inc, with a head office and a branch. Everything runs on a single Proxmox 9.2 host, ten VMs in all. I did it as a pair.',
      'Each site has its own pfSense firewall and separate networks (VLANs). An encrypted IPsec tunnel links the two, and each interface has its own filtering rules. Both domain controllers run Windows Server Core, so they have no desktop: we administer them in PowerShell from a bastion, a machine set aside for that job.',
      'Shared folders are copied between the two sites (DFS), and permissions go through groups (the AGDLP method). We checked them with four test accounts, from one workstation at the head office and one at the branch: each account has exactly the access it should. On top of that come group policies, a separate administrator password for each machine (LAPS), mandatory signing of file exchanges (SMB), security log collection, a Veeam backup of the file server and a security summary based on the ANSSI guides.',
      'Several things got in the way. Windows had installed itself on the wrong disk, which we had to enlarge and split again with diskpart. Automated typing in the console dropped capitals on an AZERTY keyboard, so we typed the commands by hand. The bastion refused to boot until we fixed the VM\'s processor setting.',
      'Status on 11 December, the day of the demo: the two controllers stay in sync and the shared folders can be reached from both sides of the tunnel. Three items are still open: the second DFS root (a flow is blocked between the sites), the administration tools on the bastion, which need Internet access, and VM snapshots. I wrote a test plan machine by machine, with the expected result of each command. We followed it during the demo.',
    ],
  ],
  'stack' => ['Proxmox VE 9.2', 'pfSense', 'IPsec IKEv2', 'Windows Server Core', 'Active Directory', 'DFS', 'GPO', 'LAPS', 'WinRM', 'Veeam'],
  'links' => [],
  'gallery' => [
    ['src' => 'assets/img/projets/infra-acme/partage-test.webp', 'cap' => [
      'Test d\'accès au dossier partagé, avec un compte fictif.',
      'Testing access to the shared folder with a made-up account.',
    ]],
    ['src' => ['assets/img/projets/infra-acme/schema.webp', 'assets/img/projets/infra-acme/schema-en.webp'], 'cap' => [
      'Le siège et la filiale, reliés par un tunnel IPsec.',
      'Head office and branch, linked by an IPsec tunnel.',
    ]],
  ],
],

'durcissement-linux' => [
  'kind' => 'but', 'code' => 'R5.02', 'status' => 'done',
  'period' => ['Semestre 5', 'Semester 5'],
  'img' => 'assets/img/projets/durcissement-linux/illustration.webp', 'ai' => true,
  'role' => ['Travaux pratiques', 'Lab work'],
  'title' => ['Durcissement de serveurs Debian', 'Hardening Debian servers'],
  'summary' => [
    'Quatre TP pour sécuriser des serveurs Debian : démarrage protégé, disque chiffré, SSH, pare-feu, certificats et droits d\'Apache réduits.',
    'Four labs on securing Debian servers: protected boot, encrypted disk, SSH, firewall, certificates and tighter limits on Apache.',
  ],
  'story' => [
    [
      'Quatre séances sur le même principe : partir de serveurs Debian installés par défaut et fermer les portes une par une. Tout tourne dans VirtualBox, avec un reverse proxy, un serveur web, un serveur de sauvegarde et un bastion.',
      'D\'abord le démarrage et le disque : un mot de passe sur GRUB, des volumes LVM, puis /var déplacé sur un volume chiffré avec LUKS. Ensuite les comptes : des mots de passe plus exigeants, des droits administrateur limités (sudo), des transferts de fichiers enfermés dans un seul dossier (SFTP), des limites de ressources et un code à usage unique (TOTP) pour se connecter en SSH.',
      'Côté réseau, le pare-feu nftables ignore sans répondre ce qui vient de l\'extérieur. Les ports SSH restent fermés et ne s\'ouvrent qu\'après une suite de connexions dans le bon ordre : c\'est le port knocking. J\'ai ensuite retrouvé cette suite dans une capture du trafic, car elle circule en clair. Le port knocking cache le service mais ne vérifie pas qui se connecte, donc la clé SSH reste obligatoire derrière.',
      'La dernière séance regroupe les journaux sur un serveur avec rsyslog, crée une autorité de certification à deux niveaux avec OpenSSL, capable d\'annuler un certificat, et limite ce qu\'Apache a le droit de faire avec AppArmor. Le profil Apache prévu par le sujet n\'existait pas sur ma Debian. Je l\'ai écrit à la main.',
      'L\'authentification SSH par hôte m\'a bloqué sur trois détails : des permissions de fichier, un fichier absent sur une des cibles, et l\'adresse IP à déclarer en plus du nom quand la résolution DNS est coupée. J\'ai noté chaque piège dans une fiche, avec la commande qui le règle.',
    ],
    [
      'Four sessions on the same principle: start from Debian servers installed with defaults and close the doors one by one. Everything runs in VirtualBox, with a reverse proxy, a web server, a backup server and a bastion.',
      'First the boot process and the disk: a password on GRUB, LVM volumes, then /var moved onto a volume encrypted with LUKS. Then the accounts: stricter passwords, limited administrator rights (sudo), file transfers locked inside a single folder (SFTP), resource limits and a one-time code (TOTP) to log in over SSH.',
      'On the network side, the nftables firewall ignores whatever comes from outside, without answering. The SSH ports stay closed and only open after a series of connections in the right order: this is port knocking. I then found that series again in a traffic capture, because it travels in clear text. Port knocking hides the service but does not check who is connecting, so the SSH key stays mandatory behind it.',
      'The last session gathers the logs on one server with rsyslog, builds a two-level certificate authority with OpenSSL that can cancel a certificate, and limits what Apache is allowed to do with AppArmor. The Apache profile the brief expected did not exist on my Debian. I wrote it by hand.',
      'Host-based SSH authentication stopped me on three details: file permissions, a file missing on one of the targets, and the IP address that must be declared next to the name when DNS resolution is off. I logged each pitfall in a note, with the command that fixes it.',
    ],
  ],
  'stack' => ['Debian', 'GRUB', 'LVM', 'LUKS', 'OpenSSH', 'nftables', 'knockd', 'tcpdump', 'rsyslog', 'OpenSSL', 'AppArmor'],
  'links' => [],
  'gallery' => [
    ['src' => ['assets/img/projets/durcissement-linux/schema.webp', 'assets/img/projets/durcissement-linux/schema-en.webp'], 'cap' => [
      'Le proxy et le bastion filtrent tout ce qui vient de l\'extérieur.',
      'The proxy and the bastion filter everything coming from outside.',
    ]],
    ['src' => 'assets/img/projets/durcissement-linux/port-knocking.webp', 'cap' => [
      'Le journal de knockd : la bonne séquence de ports ouvre SSH, une autre le referme.',
      'The knockd log: the right port sequence opens SSH, another one closes it.',
    ]],
    ['src' => 'assets/img/projets/durcissement-linux/acces-refuse.webp', 'cap' => [
      'Avec la clé, la connexion passe. Sans clé, elle est refusée.',
      'With the key, the connection goes through. Without it, it is refused.',
    ]],
    ['src' => 'assets/img/projets/durcissement-linux/apparmor.webp', 'cap' => [
      'AppArmor actif : depuis Apache, un script ne peut plus écrire ni lancer de commande.',
      'AppArmor on: from Apache, a script can no longer write or run a command.',
    ]],
    ['src' => 'assets/img/projets/durcissement-linux/tls.webp', 'cap' => [
      'Le serveur web répond en TLS 1.3, avec un certificat signé par l\'autorité du TP.',
      'The web server answers over TLS 1.3, with a certificate signed by the lab\'s own authority.',
    ]],
  ],
],

'supervision-nagios' => [
  'kind' => 'but', 'code' => 'R5.02', 'status' => 'done',
  'period' => ['Semestre 5', 'Semester 5'],
  'img' => 'assets/img/projets/supervision-nagios/illustration.webp', 'ai' => true,
  'role' => ['Travaux pratiques', 'Lab work'],
  'title' => ['Supervision avec Nagios et Centreon', 'Monitoring with Nagios and Centreon'],
  'summary' => [
    'Des machines Linux et Windows suivies par Nagios, puis un switch Cisco suivi par Centreon, avec une alerte en cas de mauvais mot de passe.',
    'Linux and Windows machines monitored by Nagios, then a Cisco switch monitored by Centreon, with an alert on a wrong password.',
  ],
  'story' => [
    [
      'Premier TP : un Nagios Core sur Debian 13 doit surveiller un client Linux, un client Windows, la passerelle, le DNS et le DHCP de la salle. Le modèle d\'hôte fourni était incomplet. Les hôtes restaient gris tant que je n\'avais pas ajouté la commande de test.',
      'Le DNS et le DHCP sont testés par leur service, pas par un ping. La commande check_dns n\'existait pas, je l\'ai déclarée. Le client Windows bloquait le ping : son état passe par l\'agent NCPA, qui remonte aussi le CPU, la mémoire et le disque. Au final, Nagios suit 8 hôtes et 15 services, avec une carte du réseau.',
      'Second TP : Centreon et un switch Cisco 2960, interrogé en SNMP v2c, avec un contrôle par port. J\'ai aussi ajouté l\'inverse : quand quelqu\'un interroge le switch avec un mauvais mot de passe SNMP (la « communauté »), le switch prévient de lui-même, le service passe en critique et le journal donne l\'adresse de l\'émetteur.',
      'Deux pannes m\'ont pris du temps. La VM Centreon n\'obtenait plus d\'adresse une fois branchée derrière le switch : je l\'ai passée en IP fixe. Les contrôles ne s\'exécutaient plus après un décalage d\'horloge d\'une heure : il a fallu relancer les services.',
      'Dans Wireshark, ce mot de passe SNMP v2c se lit en clair. En production, il faut SNMPv3, qui vérifie l\'identité et chiffre, avec une liste des adresses autorisées. Le tableau de bord et les notifications par mail étaient optionnels, je ne les ai pas faits.',
    ],
    [
      'First lab: a Nagios Core on Debian 13 has to watch a Linux client, a Windows client, the gateway, and the room\'s DNS and DHCP. The host template we were given was incomplete. Hosts stayed grey until I added the check command.',
      'DNS and DHCP are tested through their service, not with a ping. The check_dns command did not exist, so I declared it. The Windows client blocked ping: its state goes through the NCPA agent, which also reports CPU, memory and disk. In the end, Nagios monitors 8 hosts and 15 services, with a network map.',
      'Second lab: Centreon and a Cisco 2960 switch, queried over SNMP v2c, with one check per port. I also added the reverse: when someone queries the switch with a wrong SNMP password (the "community"), the switch raises the alarm itself, the service goes critical and the log gives the sender\'s address.',
      'Two faults cost me time. The Centreon VM no longer got an address once plugged in behind the switch: I gave it a static IP. Checks stopped running after the clock drifted by an hour: the services had to be restarted.',
      'In Wireshark, that SNMP v2c password can be read in clear text. In production you need SNMPv3, which checks identity and encrypts, plus a list of allowed addresses. The dashboard and mail notifications were optional, and I did not do them.',
    ],
  ],
  'stack' => ['Nagios Core', 'NCPA', 'Centreon', 'SNMP', 'Cisco IOS', 'Wireshark', 'Xen Orchestra', 'VirtualBox'],
  'links' => [],
  'gallery' => [
    ['src' => 'assets/img/projets/supervision-nagios/hotes.webp', 'cap' => [
      'Nagios : l\'état des machines. Le client Windows ne répond pas.',
      'Nagios: host status. The Windows client is not answering.',
    ]],
    ['src' => 'assets/img/projets/supervision-nagios/carte.webp', 'cap' => [
      'La carte des machines surveillées.',
      'The map of monitored machines.',
    ]],
    ['src' => 'assets/img/projets/supervision-nagios/centreon-alerte.webp', 'cap' => [
      'Centreon : une tentative de connexion SNMP suspecte passe en alerte critique.',
      'Centreon: a suspicious SNMP connection attempt raises a critical alert.',
    ]],
    ['src' => 'assets/img/projets/supervision-nagios/ncpa.webp', 'cap' => [
      'L\'agent NCPA sur Windows : disque, mémoire et processeur.',
      'The NCPA agent on Windows: disk, memory and processor.',
    ]],
  ],
],

'audit-ipbx' => [
  'kind' => 'but', 'code' => 'R5.03', 'status' => 'done',
  'period' => ['Semestre 5', 'Semester 5'],
  'img' => 'assets/img/projets/audit-ipbx/illustration.webp', 'ai' => true,
  'role' => ['Binôme', 'Pair work'],
  'title' => ['Audit de sécurité d\'un IPBX avec SIPVicious', 'Security audit of an IP PBX with SIPVicious'],
  'summary' => [
    'Recherche du serveur, des postes et des mots de passe sur un standard téléphonique FreePBX de TP, puis correction et nouveau test. Le tout sur un réseau isolé.',
    'Finding the server, the extensions and the passwords on a lab FreePBX phone system, then fixing it and testing again. All on an isolated network.',
  ],
  'story' => [
    [
      'Le TP nous place en auditeurs : une entreprise fictive fait tester son FreePBX 17. Tout se passe en environnement de TP isolé, sans sortie vers Internet, avec une VM attaquante et une VM cible. Nous avions monté ce FreePBX au TP précédent : postes, messagerie, standard automatique et chiffrement SRTP.',
      'Le repérage trouve le serveur en quelques secondes, version comprise, parce qu\'il l\'annonce lui-même dans ses réponses (en-tête User-Agent). La recherche des postes ne donne rien : Asterisk 22 n\'utilise plus que PJSIP, qui répond la même chose pour un poste existant ou inconnu. Le sujet visait l\'ancien module, chan_sip, donc nous avons expliqué par écrit pourquoi l\'attaque échoue.',
      'Les mots de passe par défaut étaient solides et fail2ban tournait déjà. Pour la démonstration, nous avons affaibli volontairement un compte de test. Son secret à quatre chiffres tombe tout de suite, et un mot du dictionnaire tombe à la première tentative. Avec ce compte, un softphone s\'enregistre et appelle un autre poste. Le secret aléatoire de 32 caractères, lui, a résisté à nos trois techniques.',
      'Côté défense : des mots de passe forts partout, les appels anonymes désactivés, fail2ban réactivé. Une surprise au passage : arrêter une règle fail2ban la supprime, et il a fallu redémarrer tout le service pour la retrouver. Au nouveau test, notre adresse est bannie dès la première tentative.',
      'Changer le port SIP ne protège presque pas : un scan sur plusieurs ports prend quelques secondes de plus. Nous n\'avons pas lancé svcrash, qui vise le scanner d\'un tiers. Sans mandat, cela relève de l\'article 323-1 du Code pénal.',
    ],
    [
      'The lab puts us in the auditor\'s seat: a fictional company has its FreePBX 17 tested. Everything happens in an isolated lab environment with no route to the Internet, one attacking VM and one target VM. We had built that FreePBX in the previous lab: extensions, voicemail, an IVR and SRTP encryption.',
      'The scan finds the server in seconds, version included, because the server announces it in its own replies (User-Agent header). The search for extensions returns nothing: Asterisk 22 only uses PJSIP, which answers the same way for an existing extension and an unknown one. The brief targeted the old module, chan_sip, so we wrote up why the attack fails.',
      'The default passwords were strong and fail2ban was already running. For the demonstration, we deliberately weakened one test account. Its four-digit secret falls at once, and a dictionary word falls on the first attempt. With that account, a softphone registers and calls another extension. The random 32-character secret held against all three of our techniques.',
      'On the defence side: strong passwords everywhere, anonymous calls disabled, fail2ban back on. One surprise along the way: stopping a fail2ban rule deletes it, and we had to restart the whole service to get it back. On the new test, our address is banned on the first attempt.',
      'Changing the SIP port protects almost nothing: a multi-port scan takes a few seconds longer. We did not run svcrash, which targets a third party\'s scanner. Without a mandate, that falls under article 323-1 of the French Criminal Code.',
    ],
  ],
  'stack' => ['FreePBX 17', 'Asterisk 22', 'PJSIP', 'SIPVicious', 'Wireshark', 'fail2ban', 'Linphone', 'MicroSIP'],
  'links' => [],
  'gallery' => [
    ['src' => 'assets/img/projets/audit-ipbx/svmap.webp', 'cap' => [
      'svmap reconnaît le serveur FreePBX, svwar n\'y trouve aucun poste.',
      'svmap identifies the FreePBX server, svwar finds no extension on it.',
    ]],
    ['src' => 'assets/img/projets/audit-ipbx/fail2ban.webp', 'cap' => [
      'fail2ban : 1 592 échecs comptés, une adresse bannie.',
      'fail2ban: 1,592 failures counted, one address banned.',
    ]],
    ['src' => 'assets/img/projets/audit-ipbx/postes.webp', 'cap' => [
      'Les trois postes de test créés dans FreePBX.',
      'The three test extensions created in FreePBX.',
    ]],
    ['src' => 'assets/img/projets/audit-ipbx/telephone.webp', 'cap' => [
      'Un téléphone SIP en communication pendant les essais.',
      'A SIP phone on a call during the tests.',
    ]],
  ],
],

'openstack-scripte' => [
  'kind' => 'but', 'code' => 'R5.04', 'status' => 'done',
  'period' => ['Semestre 5', 'Semester 5'],
  'img' => 'assets/img/projets/openstack-scripte/illustration.webp', 'ai' => true,
  'role' => ['Travail en binôme', 'Pair work'],
  'title' => ['Infrastructure OpenStack déployée par scripts', 'OpenStack infrastructure deployed by scripts'],
  'summary' => [
    'Des scripts Bash qui créent et suppriment, pour un client, deux environnements de trois machines virtuelles, configurées toutes seules au démarrage.',
    'Bash scripts that create and delete, for one client, two environments of three virtual machines that set themselves up on first boot.',
  ],
  'story' => [
    [
      'La consigne : déployer sur l\'OpenStack de l\'IUT l\'infrastructure d\'un client en une commande, et pouvoir la supprimer aussi proprement. Il y a deux environnements indépendants, test et prod. Chacun a un proxy, un serveur web et une base de données sous Debian 13.',
      'Chaque environnement a son réseau privé et son routeur. Les accès sont réduits au minimum : seul le proxy est joignable de l\'extérieur, le serveur web n\'accepte que le proxy, et la base de données n\'accepte que le serveur web. Au premier démarrage, cloud-init installe les logiciels et crée trois utilisateurs, dont les droits d\'administration changent selon la machine et l\'environnement.',
      'Ma part : le contrôle des informations saisies et de la configuration, les noms des ressources, le réseau, les règles d\'accès, les modèles cloud-init et l\'enchaînement des deux scripts. J\'ai aussi géré le dépôt et les fusions.',
      'Le script refuse de démarrer si les clés SSH ne sont pas renseignées ou si l\'environnement existe déjà. La suppression peut être relancée sans erreur. Nous avons tout refait depuis une copie neuve du dépôt. Nous avons utilisé Claude pour écrire et relire une partie du code, et le README le dit.',
      'Les services sont installés, pas configurés : PostgreSQL n\'écoute que sur localhost et nginx affiche sa page par défaut. C\'est écrit dans les limites du README. Dans le même module, j\'ai déployé une VM Azure de trois façons : par le portail, en ligne de commande et avec un modèle Bicep.',
    ],
    [
      'The brief: deploy a client\'s infrastructure on the IUT\'s OpenStack with one command, and be able to delete it just as cleanly. There are two independent environments, test and prod. Each has a proxy, a web server and a database on Debian 13.',
      'Each environment has its own private network and router. Access is kept to a minimum: only the proxy can be reached from outside, the web server only accepts the proxy, and the database only accepts the web server. On first boot, cloud-init installs the software and creates three users, whose administrator rights change with the machine and the environment.',
      'My share: checking what the user types and the configuration, resource names, the network, the access rules, the cloud-init templates and the sequence of both scripts. I also managed the repository and the merges.',
      'The script refuses to start if the SSH keys are not filled in or if the environment already exists. Deletion can be run again without error. We redid everything from a fresh copy of the repository. We used Claude to write and review part of the code, and the README says so.',
      'The services are installed, not configured: PostgreSQL only listens on localhost and nginx shows its default page. That is written in the README\'s limits. In the same module, I deployed an Azure VM three ways: through the portal, from the command line and with a Bicep template.',
    ],
  ],
  'stack' => ['OpenStack', 'Bash', 'cloud-init', 'Debian 13', 'nginx', 'PostgreSQL', 'Git', 'Azure CLI', 'Bicep'],
  'links' => [],
  'gallery' => [
    ['src' => 'assets/img/projets/openstack-scripte/controles.webp', 'cap' => [
      'Le script refuse les mauvaises saisies et explique pourquoi.',
      'The script rejects bad input and says why.',
    ]],
    ['src' => ['assets/img/projets/openstack-scripte/schema.webp', 'assets/img/projets/openstack-scripte/schema-en.webp'], 'cap' => [
      'Deux environnements identiques, déployés par le même script.',
      'Two identical environments, deployed by the same script.',
    ]],
  ],
],

'wifi-avance' => [
  'kind' => 'but', 'code' => 'R5.01', 'status' => 'done',
  'period' => ['Semestre 5', 'Semester 5'],
  'img' => 'assets/img/projets/wifi-avance/illustration.webp', 'ai' => true,
  'role' => ['Binôme', 'Pair work'],
  'title' => ['Mesures de débit Wi-Fi sur deux bornes', 'Wi-Fi throughput measured on two access points'],
  'summary' => [
    'Distance, cloison, largeur de canal et clients simultanés mesurés sur une Cisco Aironet 1142, puis sur une UniFi AC Pro.',
    'Distance, a partition wall, channel width and simultaneous clients measured on a Cisco Aironet 1142, then on a UniFi AC Pro.',
  ],
  'story' => [
    [
      'Trois séances pour mesurer ce qui fait varier le débit d\'un réseau Wi-Fi. D\'abord une Cisco Aironet 1142 autonome, configurée en ligne de commande par le port console. Ensuite une Ubiquiti UniFi AC Pro, pilotée par un contrôleur installé sur mon ThinkPad.',
      'La méthode ne change pas : un transfert de 30 secondes avec iperf, et à chaque point la force du signal, le bruit autour et le réglage radio choisi par les appareils. À 1 m en 5 GHz, la Cisco donne environ 70 Mb/s pour 144 Mb/s annoncés. Le débit réel tourne autour de la moitié du débit affiché.',
      'Une cloison en placo fait perdre 9 à 12 dB de signal. Deux appareils qui émettent en même temps se partagent le débit, ils ne l\'additionnent pas. Doubler la largeur du canal, de 20 à 40 MHz, double le débit annoncé, mais nous n\'avons gagné que 28 % en pratique.',
      'Sur l\'UniFi, aucune commande à taper : le contrôleur reconnaît la borne et lui envoie sa configuration. Notre appareil de test annonçait jusqu\'à 866 Mb/s avec un canal de 80 MHz, et nous n\'avons jamais mesuré plus de 35 Mb/s. La limite était ailleurs que dans la liaison radio. Nous ne l\'avons pas identifiée.',
      'Dans le compte rendu, nous listons les défauts de nos mesures : un serveur différent d\'une séance à l\'autre, une seule mesure par point, et un relevé des réseaux voisins fait trop tard alors que 31 réseaux occupaient la salle. Si je refaisais le TP, je commencerais par ce relevé pour choisir un canal libre.',
    ],
    [
      'Three sessions to measure what makes Wi-Fi throughput vary. First an autonomous Cisco Aironet 1142, configured from the command line over the console port. Then a Ubiquiti UniFi AC Pro, driven by a controller installed on my ThinkPad.',
      'The method stays the same: one 30-second transfer with iperf, and at each point the signal strength, the noise around it and the radio setting the devices settled on. At 1 m on 5 GHz, the Cisco gives about 70 Mb/s for an advertised 144 Mb/s. Real throughput sits around half the displayed rate.',
      'A plasterboard wall costs 9 to 12 dB of signal. Two devices transmitting at once share the throughput, they do not add it up. Doubling the channel width, from 20 to 40 MHz, doubles the advertised rate, but we only gained 28% in practice.',
      'On the UniFi there is no command to type: the controller recognises the access point and sends it its configuration. Our test device advertised up to 866 Mb/s on an 80 MHz channel, and we never measured more than 35 Mb/s. The limit was somewhere other than the radio link. We did not identify it.',
      'In the report, we list the flaws in our measurements: a different server from one session to the next, a single measurement per point, and a survey of neighbouring networks done too late while 31 networks filled the room. If I redid the lab, I would start with that survey to pick a free channel.',
    ],
  ],
  'stack' => ['Cisco Aironet 1142', 'UniFi AC Pro', '802.11n', '802.11ac', 'iperf', 'JPerf', 'NetSpot', 'PuTTY'],
  'links' => [],
  'gallery' => [
    ['src' => 'assets/img/projets/wifi-avance/borne.webp', 'cap' => [
      'La borne UniFi, l\'une des deux mesurées.',
      'The UniFi access point, one of the two measured.',
    ]],
    ['src' => 'assets/img/projets/wifi-avance/distance.webp', 'cap' => [
      'Débit et signal selon la distance à la borne.',
      'Throughput and signal by distance from the access point.',
    ]],
    ['src' => 'assets/img/projets/wifi-avance/partage.webp', 'cap' => [
      'Le débit du PC chute quand l\'iPhone émet en même temps.',
      'The PC\'s throughput drops when the iPhone transmits at the same time.',
    ]],
    ['src' => 'assets/img/projets/wifi-avance/generations.webp', 'cap' => [
      'Débit négocié et débit mesuré, du 802.11b au 802.11n.',
      'Negotiated and measured throughput, from 802.11b to 802.11n.',
    ]],
  ],
],

'pbx-yeastar' => [
  'kind' => 'but', 'code' => 'Alternance', 'status' => 'live',
  'period' => ['Novembre 2026', 'November 2026'],
  'img' => 'assets/img/projets/pbx-yeastar/illustration.webp', 'ai' => true,
  'role' => ['Alternance chez AMGCOM', 'Work-study at AMGCOM'],
  'title' => ['PBX Yeastar raccordé à un trunk SIP', 'A Yeastar PBX on a carrier SIP trunk'],
  'summary' => [
    'Un standard téléphonique Yeastar monté en laboratoire et relié à un opérateur (trunk SIP), avec des appels validés dans les deux sens.',
    'A Yeastar phone system set up in a lab and connected to a carrier (SIP trunk), with calls validated in both directions.',
  ],
  'story' => [
    [
      'AMGCOM, où je suis en alternance, installe de la téléphonie et des accès Internet. L\'entreprise propose déjà un standard téléphonique (PBX) et veut savoir si Yeastar peut compléter son offre. Je dois monter un standard de test et aller jusqu\'aux appels réels.',
      'J\'ai installé Yeastar P-Series Software Edition dans une machine virtuelle VMware. Le standard arrive avec une adresse fixe qui ne correspondait pas au réseau du bureau. J\'ai adapté le réseau virtuel de VMware à cette adresse au lieu de toucher au réseau de l\'entreprise.',
      'Une fois la licence d\'essai activée, j\'ai créé les numéros internes et connecté un téléphone logiciel (softphone), pour tester sans toucher aux postes en service. La ligne de l\'opérateur ne se connectait pas : à la première sauvegarde, le champ du serveur avait gardé une ancienne valeur. Il faut aussi déclarer l\'adresse publique du site chez l\'opérateur. Sinon la ligne se connecte, mais les appels sortants ne passent pas.',
      'Les appels entrants et sortants fonctionnent. Il reste à vérifier le son sur un appel long, à tester l\'accueil automatique, la file d\'attente et la messagerie, puis à rédiger la comparaison avec la solution en place. Ce travail sert de base à mon mémoire d\'alternance.',
    ],
    [
      'AMGCOM, where I do my work-study, installs telephony and Internet access. The company already offers one phone system (PBX) and wants to know whether Yeastar can round out its range. My job is to set up a test system and go as far as real calls.',
      'I installed Yeastar P-Series Software Edition in a VMware virtual machine. The system ships with a static address that did not match the office network. I adapted VMware\'s virtual network to that address instead of touching the company network.',
      'Once the trial licence was activated, I created the internal numbers and connected a software phone (softphone), so I could test without touching phones in service. The carrier\'s line would not connect: on the first save, the server field had kept an old value. The site\'s public address also has to be declared with the carrier. Otherwise the line connects, but outbound calls do not go through.',
      'Inbound and outbound calls work. What remains is checking the sound on a long call, testing the automated greeting, the queue and voicemail, then writing the comparison with the solution in place. This work is the basis of my work-study dissertation.',
    ],
  ],
  'stack' => ['Yeastar P-Series', 'VMware Workstation', 'SIP', 'NAT', 'MicroSIP', 'VoIP'],
  'links' => [],
  'gallery' => [
    ['src' => 'assets/img/projets/pbx-yeastar/assistant.webp', 'cap' => [
      'L\'assistant d\'installation, juste après l\'activation de la licence.',
      'The setup wizard, right after the licence was activated.',
    ]],
    ['src' => 'assets/img/projets/pbx-yeastar/appel-entrant.webp', 'cap' => [
      'Un appel entrant sur le téléphone logiciel. Les numéros sont floutés.',
      'An incoming call on the software phone. The numbers are blurred.',
    ]],
    ['src' => ['assets/img/projets/pbx-yeastar/schema.webp', 'assets/img/projets/pbx-yeastar/schema-en.webp'], 'cap' => [
      'Le trajet d\'un appel, du softphone au réseau téléphonique.',
      'The path of a call, from the softphone to the phone network.',
    ]],
    ['src' => 'assets/img/projets/pbx-yeastar/extensions.webp', 'cap' => [
      'Les cinq extensions créées dans le Yeastar.',
      'The five extensions created in the Yeastar.',
    ]],
    ['src' => 'assets/img/projets/pbx-yeastar/softphone.webp', 'cap' => [
      'MicroSIP, enregistré sur l\'extension 1000.',
      'MicroSIP, registered on extension 1000.',
    ]],
  ],
],

'securiser-si' => [
  'kind' => 'but', 'code' => 'SAÉ 4.Cyber.01', 'status' => 'done',
  'period' => ['Semestre 4', 'Semester 4'],
  'img' => 'assets/img/projets/securiser-si/illustration.webp', 'ai' => true,
  'role' => ['Équipe de trois', 'Team of three'],
  'title' => ['Sécuriser un système d\'information', 'Securing an information system'],
  'summary' => [
    'Deux pare-feu qui se relaient, cinq zones séparées, un filtre web, des certificats et une surveillance centrale pour protéger un site marchand.',
    'Two firewalls that back each other up, five separate zones, a web filter, certificates and central monitoring to protect an online shop.',
  ],
  'story' => [
    [
      'À trois, nous avons monté huit VM pour sécuriser l\'infrastructure web d\'un vendeur de pneus.',
      'Deux pare-feu OPNsense se relaient : si le premier tombe, le second prend sa place. Le réseau est découpé en cinq zones séparées (DMZ). Devant les serveurs web, un filtre ModSecurity bloque les attaques courantes avec les règles de l\'OWASP. Des certificats identifient les clients, et l\'annuaire Active Directory ne répond qu\'en connexion chiffrée (LDAPS). Toute l\'administration passe par un bastion à double authentification.',
      'J\'ai réuni la surveillance dans Wazuh. Il recoupe les journaux des pare-feu, du filtre web et du serveur de fichiers (SFTP), et il signale toute modification des fichiers surveillés.',
      'J\'y ai appris à prévoir plusieurs couches de défense avant de choisir les outils.',
    ],
    [
      'In a team of three, we built eight VMs to harden a tyre seller\'s web infrastructure.',
      'Two OPNsense firewalls back each other up: if the first goes down, the second takes over. The network is split into five separate zones (DMZs). In front of the web servers, a ModSecurity filter blocks common attacks using the OWASP rules. Certificates identify the clients, and the Active Directory only answers over an encrypted connection (LDAPS). All administration goes through a bastion with two-factor authentication.',
      'I brought the monitoring together in Wazuh. It cross-checks the logs from the firewalls, the web filter and the file server (SFTP), and flags any change to the watched files.',
      'It taught me to plan several layers of defence before choosing the tools.',
    ],
  ],
  'stack' => ['OPNsense', 'CARP', 'ModSecurity', 'Wazuh', 'PKI', 'Active Directory'],
  'links' => [],
  'gallery' => [
    ['src' => 'assets/img/projets/securiser-si/regles-pare-feu.webp', 'cap' => [
      'Les règles du pare-feu pour la zone d\'authentification.',
      'The firewall rules for the authentication zone.',
    ]],
    ['src' => 'assets/img/projets/securiser-si/wazuh-agents.webp', 'cap' => [
      'Cinq machines suivies par Wazuh.',
      'Five machines monitored by Wazuh.',
    ]],
    ['src' => ['assets/img/projets/securiser-si/schema.webp', 'assets/img/projets/securiser-si/schema-en.webp'], 'cap' => [
      'Cinq DMZ séparées, derrière deux pare-feux redondants.',
      'Five separate DMZs, behind two redundant firewalls.',
    ]],
    ['src' => ['assets/img/projets/securiser-si/schema-flux.webp', 'assets/img/projets/securiser-si/schema-flux-en.webp'], 'cap' => [
      'Les flux autorisés, et la remontée des journaux vers Wazuh.',
      'The allowed flows, and the logs sent up to Wazuh.',
    ]],
  ],
],

'multi-sites' => [
  'kind' => 'but', 'code' => 'SAÉ 3.Cyber.03', 'status' => 'done',
  'period' => ['Semestre 3', 'Semester 3'],
  'img' => 'assets/img/projets/multi-sites/illustration.webp', 'ai' => true,
  'role' => ['Projet d\'équipe', 'Team project'],
  'title' => ['Réseau sécurisé multi-sites', 'Secure multi-site network'],
  'summary' => [
    'Un siège et des boutiques reliés par un VPN chiffré, un accès à distance à double authentification et une navigation filtrée.',
    'A head office and shops linked by an encrypted VPN, remote access with two-factor authentication and filtered browsing.',
  ],
  'story' => [
    [
      'En équipe, nous avons relié un siège à ses boutiques par VPN, pour une enseigne qui compte en ouvrir 90.',
      'Le siège a un pare-feu OPNsense, les boutiques un pfSense, et des tunnels IPsec chiffrés en AES-256 les relient. Les employés en déplacement se connectent par OpenVPN avec une double authentification. La navigation passe par un filtre, le proxy Squid.',
      'Les tunnels refusaient de s\'établir entre OPNsense et pfSense. En lisant les journaux, nous avons vu que les deux pare-feu ne se présentaient pas de la même façon. Nous avons réglé le problème en leur imposant leur adresse IP comme identifiant.',
      'Depuis, quand un VPN ne marche pas, je commence par lire ses journaux.',
    ],
    [
      'As a team, we connected a head office to its shops over VPN, for a chain planning to open 90 of them.',
      'The head office has an OPNsense firewall, the shops a pfSense, and AES-256 encrypted IPsec tunnels link them. Staff on the move connect over OpenVPN with two-factor authentication. Browsing goes through a filter, the Squid proxy.',
      'The tunnels refused to come up between OPNsense and pfSense. Reading the logs, we saw that the two firewalls were not introducing themselves in the same way. We fixed it by making each use its IP address as its identifier.',
      'Since then, when a VPN fails, I start by reading its logs.',
    ],
  ],
  'stack' => ['OPNsense', 'pfSense', 'IPsec IKEv2', 'OpenVPN', 'Squid', 'syslog-ng'],
  'links' => [],
  'gallery' => [
    ['src' => 'assets/img/projets/multi-sites/vpn-pfsense.webp', 'cap' => [
      'Le réglage du chiffrement du tunnel dans pfSense.',
      'The tunnel\'s encryption settings in pfSense.',
    ]],
    ['src' => 'assets/img/projets/multi-sites/identifiant-vpn.webp', 'cap' => [
      'Le correctif dans OPNsense : l\'adresse IP sert d\'identifiant.',
      'The fix in OPNsense: the IP address is used as the identifier.',
    ]],
    ['src' => 'assets/img/projets/multi-sites/page-bloquee.webp', 'cap' => [
      'Un fichier de test antivirus, bloqué par le filtre Squid.',
      'An antivirus test file, blocked by the Squid filter.',
    ]],
    ['src' => ['assets/img/projets/multi-sites/schema.webp', 'assets/img/projets/multi-sites/schema-en.webp'], 'cap' => [
      'Le siège, les deux boutiques et l\'accès distant.',
      'Head office, the two shops and remote access.',
    ]],
  ],
],

'retro-rf' => [
  'kind' => 'but', 'code' => 'SAÉ 3.01', 'status' => 'done',
  'period' => ['Semestre 3', 'Semester 3'],
  'img' => 'assets/img/uni/retro-rf.jpg',
  'role' => ['Binôme', 'Pair project'],
  'title' => ['Rétro-ingénierie d\'une télécommande RF', 'RF remote reverse engineering'],
  'summary' => [
    'Capturer, comprendre et rejouer le signal d\'une télécommande 433 MHz avec une radio pilotée par ordinateur.',
    'Capturing, understanding and replaying the signal of a 433 MHz remote with a computer-controlled radio.',
  ],
  'story' => [
    [
      'En binôme, avec deux radios pilotées par ordinateur (ADALM-Pluto), j\'ai capturé le signal d\'une télécommande 433 MHz pour le comprendre, puis le réémettre.',
      'Nous avons traduit le signal en bits avec Universal Radio Hacker pour retrouver sa structure : un signal de départ, l\'adresse de la télécommande, puis la commande. Nous l\'avons ensuite réémis depuis GNU Radio.',
      'L\'émission n\'a fonctionné qu\'une fois respecté le format du composant, le protocole EV1527 : la LED du récepteur s\'est allumée. Le code de cette télécommande ne change jamais. Une fois capté, il peut donc être rejoué à volonté.',
    ],
    [
      'In a pair, with two computer-controlled radios (ADALM-Pluto), I captured the signal of a 433 MHz remote to understand it, then send it again.',
      'We turned the signal into bits with Universal Radio Hacker to recover its structure: a start signal, the remote\'s address, then the command. We then sent it again from GNU Radio.',
      'Sending only worked once we followed the component\'s format, the EV1527 protocol: the receiver\'s LED lit up. This remote\'s code never changes, so once captured it can be replayed at will.',
    ],
  ],
  'stack' => ['ADALM-Pluto', 'GNU Radio', 'URH', 'SDR', 'ASK', 'EV1527'],
  'links' => [],
  'gallery' => [
    ['src' => 'assets/img/projets/retro-rf/spectre.webp', 'cap' => [
      'Le signal de la télécommande, à 433,92 MHz.',
      'The remote\'s signal, at 433.92 MHz.',
    ]],
    ['src' => 'assets/img/projets/retro-rf/trame.webp', 'cap' => [
      'La trame du bouton D, démodulée dans URH.',
      'The frame from button D, demodulated in URH.',
    ]],
    ['src' => 'assets/img/projets/retro-rf/decodage.webp', 'cap' => [
      'La chaîne de décodage, dans GNU Radio.',
      'The decoding chain, in GNU Radio.',
    ]],
    ['src' => 'assets/img/projets/retro-rf/recepteur.webp', 'cap' => [
      'La carte réceptrice et ses quatre relais.',
      'The receiver board and its four relays.',
    ]],
  ],
],

'boite-lettres' => [
  'kind' => 'but', 'code' => 'SAÉ 3.02', 'status' => 'done',
  'period' => ['Semestre 3', 'Semester 3'],
  'img' => 'assets/img/projets/boite-lettres/courrier.webp',
  'role' => ['Projet d\'équipe', 'Team project'],
  'title' => ['Boîte aux lettres connectée', 'Connected letterbox'],
  'summary' => [
    'Une boîte aux lettres équipée de capteurs Arduino, un serveur Java et une application, qui échangent des messages dans un format fait maison.',
    'A letterbox with Arduino sensors, a Java server and an app, exchanging messages in a home-made format.',
  ],
  'story' => [
    [
      'J\'ai conçu une boîte aux lettres qui prévient dès que le courrier arrive.',
      'Une carte Arduino Mega lit les capteurs d\'ouverture et de présence de courrier, et commande un verrou motorisé. Elle envoie ses messages par câble à un serveur Java, qui les enregistre et tient l\'état à jour. Une application Java affiche tout en direct et commande le verrou à distance.',
      'L\'essentiel du travail portait sur le langage commun aux trois programmes : le format des messages, la gestion des erreurs et les schémas UML. J\'y ai appris à fixer les règles d\'un échange avant d\'écrire le code.',
    ],
    [
      'I designed a letterbox that warns you the moment the mail arrives.',
      'An Arduino Mega board reads the opening and mail-present sensors and drives a motorised lock. It sends its messages over a cable to a Java server, which records them and keeps the state up to date. A Java app shows everything live and controls the lock remotely.',
      'Most of the work went into the common language of the three programs: message format, error handling and UML diagrams. I learned to settle the rules of an exchange before writing the code.',
    ],
  ],
  'stack' => ['Arduino Mega', 'Java', 'Swing', 'UML', ['Liaison série', 'Serial link']],
  'links' => [],
  'gallery' => [
    ['src' => 'assets/img/projets/boite-lettres/boite-vide.webp', 'cap' => [
      'L\'écran de la boîte quand elle est vide.',
      'The letterbox screen when it is empty.',
    ]],
    ['src' => 'assets/img/projets/boite-lettres/console.webp', 'cap' => [
      'La console du serveur pendant la démonstration : l\'ordre d\'ouverture arrive du téléphone.',
      'The server console during the demo: the unlock order arrives from the phone.',
    ]],
    ['src' => 'assets/img/projets/boite-lettres/architecture.webp', 'cap' => [
      'L\'architecture : la boîte, le serveur et l\'application.',
      'The architecture: the box, the server and the app.',
    ]],
    ['src' => 'assets/img/projets/boite-lettres/deverrouillage.webp', 'cap' => [
      'Le déverrouillage à distance, message par message.',
      'Remote unlocking, message by message.',
    ]],
    ['src' => 'assets/img/projets/boite-lettres/application.webp', 'cap' => [
      'La maquette de l\'application Android.',
      'The mock-up of the Android app.',
    ]],
    ['src' => 'assets/img/projets/boite-lettres/trame.webp', 'cap' => [
      'Le format des messages échangés.',
      'The format of the messages exchanged.',
    ]],
  ],
],

'pentest' => [
  'kind' => 'but', 'code' => 'SAÉ 3.Cyber.04', 'status' => 'done',
  'period' => ['Semestre 3', 'Semester 3'],
  'img' => 'assets/img/uni/pentest.jpg',
  'role' => ['Projet individuel', 'Solo project'],
  'title' => ['Méthodologie du pentesting', 'Penetration testing methodology'],
  'summary' => [
    'Repérage, inventaire des services et essais de mots de passe, sur un réseau isolé.',
    'Scanning, listing the services and trying passwords, on an isolated network.',
  ],
  'story' => [
    [
      'J\'ai découvert le test d\'intrusion (pentest) avec Kali Linux, dans un environnement de test isolé.',
      'Tout était centré sur la méthode : définir la cible, la repérer, lister les services visibles, puis tenter d\'entrer en essayant des mots de passe à la chaîne.',
      'Je l\'ai mené en parallèle des projets de défense, et j\'ai retrouvé les traces de mes propres attaques dans les alertes de l\'outil de surveillance (SIEM). Avoir mené l\'attaque moi-même m\'aide quand je passe côté défense.',
    ],
    [
      'I discovered penetration testing with Kali Linux, in an isolated test environment.',
      'Everything centred on method: define the target, scan it, list the visible services, then try to get in by testing passwords one after another.',
      'I did it alongside the defence projects, and found traces of my own attacks in the alerts of the monitoring tool (SIEM). Having run the attack myself helps when I move to the defence side.',
    ],
  ],
  'stack' => ['Kali Linux', ['Reconnaissance', 'Reconnaissance'], 'Brute-force', 'Wireshark'],
  'links' => [],
  'gallery' => [
    ['src' => ['assets/img/projets/pentest/schema.webp', 'assets/img/projets/pentest/schema-en.webp'], 'cap' => [
      'Les étapes suivies, du cadrage à la relecture des alertes.',
      'The steps followed, from scoping to reviewing the alerts.',
    ]],
  ],
],

'playlists' => [
  'kind' => 'but', 'code' => 'SAÉ 2.03', 'status' => 'done',
  'period' => ['Semestre 2', 'Semester 2'],
  'img' => 'assets/img/projets/playlists/application.webp',
  'role' => ['Projet individuel', 'Solo project'],
  'title' => ['Gestionnaire de playlists', 'Playlist manager'],
  'summary' => [
    'Une petite application web en Python et MySQL qui range des morceaux par genre et génère des playlists.',
    'A small web app in Python and MySQL that sorts tracks by genre and generates playlists.',
  ],
  'story' => [
    [
      'J\'ai développé une application web en Python pour gérer un catalogue de morceaux et générer des playlists par genre. Les données sont dans une base MySQL.',
      'J\'ai d\'abord dessiné les tables de la base et leurs liens, puis écrit un script qui crée la base et importe le catalogue depuis un fichier CSV. Sur une machine neuve, une seule commande suffit.',
      'J\'en garde deux réflexes : séparer l\'accès aux données de l\'interface, et écrire une doc d\'installation assez claire pour que quelqu\'un refasse le montage sans moi.',
    ],
    [
      'I built a web app in Python to manage a track catalogue and generate playlists by genre. The data sits in a MySQL database.',
      'I first drew the database tables and their links, then wrote a script that creates the database and imports the catalogue from a CSV file. On a blank machine, one command is enough.',
      'I keep two reflexes from it: separate data access from the interface, and write install docs clear enough for someone to rebuild it without me.',
    ],
  ],
  'stack' => ['Python', 'MySQL', 'PyMySQL', 'CSV'],
  'links' => [],
  'gallery' => [
    ['src' => 'assets/img/projets/playlists/statistiques.webp', 'cap' => [
      'La page de statistiques : 100 morceaux, répartis par genre.',
      'The statistics page: 100 tracks, broken down by genre.',
    ]],
    ['src' => ['assets/img/projets/playlists/schema.webp', 'assets/img/projets/playlists/schema-en.webp'], 'cap' => [
      'Les quatre tables de la base et leurs liens.',
      'The four tables of the database and their links.',
    ]],
  ],
],

'wifi-campus' => [
  'kind' => 'but', 'code' => 'SAÉ 1.03', 'status' => 'done',
  'period' => ['Semestre 1', 'Semester 1'],
  'img' => 'assets/img/uni/wifi-campus.jpg',
  'role' => ['Projet d\'équipe', 'Team project'],
  'title' => ['Cartographie Wi-Fi du campus', 'Campus Wi-Fi survey'],
  'summary' => [
    'Mesures de signal, calculs et carte de la couverture Wi-Fi de l\'IUT.',
    'Signal readings, calculations and a map of Wi-Fi coverage across the IUT.',
  ],
  'story' => [
    [
      'J\'ai mesuré des liaisons sur le terrain, en radio et en filaire.',
      'Côté radio, j\'ai retrouvé trois points d\'accès cachés et mesuré la force du signal (en dBm) derrière différents obstacles. J\'ai ensuite simulé la couverture dans UniFi Design Center, à partir des plans des bâtiments.',
      'Mes mesures correspondaient au calcul théorique à 5 GHz, sauf dans une salle où les interférences faussaient le modèle. J\'en retiens qu\'une simulation se vérifie sur le terrain. Côté filaire, j\'ai lu une liaison RS232 bit à bit à l\'oscilloscope.',
    ],
    [
      'I measured real links, both radio and wired.',
      'On the radio side, I found three hidden access points and measured signal strength (in dBm) behind various obstacles. I then simulated the coverage in UniFi Design Center, from the building plans.',
      'My measurements matched the theoretical calculation at 5 GHz, except in one room where interference skewed the model. My takeaway is that a simulation has to be checked on site. On the wired side, I read an RS232 link bit by bit on the oscilloscope.',
    ],
  ],
  'stack' => ['WiFiMan', 'UniFi Design Center', ['Bilan de liaison', 'Link budget'], 'RS232'],
  'links' => [],
  'gallery' => [
    ['src' => 'assets/img/projets/wifi-campus/salle-c008.webp', 'cap' => [
      'La couverture d\'une borne placée en salle C008.',
      'The coverage of an access point placed in room C008.',
    ]],
    ['src' => 'assets/img/projets/wifi-campus/salle-a003.webp', 'cap' => [
      'La même étude en salle A003.',
      'The same study in room A003.',
    ]],
  ],
],

'infra-entreprise' => [
  'kind' => 'but', 'code' => 'SAÉ 1.02', 'status' => 'done',
  'period' => ['Semestre 1', 'Semester 1'],
  'img' => 'assets/img/projets/infra-entreprise/illustration.webp', 'ai' => true,
  'role' => ['Projet individuel', 'Solo project'],
  'title' => ['Infrastructure réseau d\'entreprise', 'Corporate network infrastructure'],
  'summary' => [
    'Un réseau d\'entreprise découpé par service, avec la procédure pour le remonter après une panne.',
    'A company network split by department, with the procedure to rebuild it after a failure.',
  ],
  'story' => [
    [
      'J\'ai construit le réseau complet d\'une PME fictive de dix postes sous Cisco Packet Tracer.',
      'Il compte quatre réseaux séparés (VLAN), un par service, chacun avec une plage d\'adresses à sa taille. Un routage en 802.1Q fait passer le trafic d\'un service à l\'autre, et les prises des postes s\'activent sans délai (PortFast).',
      'J\'ai aussi rendu un document de reprise après panne : une procédure pas à pas, commandes comprises. Ce type de document m\'a été redemandé sur presque tous les projets suivants.',
    ],
    [
      'I built the full network of a fictional ten-workstation SME in Cisco Packet Tracer.',
      'It has four separate networks (VLANs), one per department, each with an address range of the right size. 802.1Q routing carries traffic from one department to another, and the sockets used by computers come up without delay (PortFast).',
      'I also handed in a recovery document: a step-by-step procedure, commands included. Almost every project since has asked for the same kind of document.',
    ],
  ],
  'stack' => ['Packet Tracer', 'VLAN', '802.1Q', 'STP', ['Adressage IP', 'IP addressing']],
  'links' => [],
  'gallery' => [
    ['src' => ['assets/img/projets/infra-entreprise/schema.webp', 'assets/img/projets/infra-entreprise/schema-en.webp'], 'cap' => [
      'Quatre VLAN, un par service.',
      'Four VLANs, one per department.',
    ]],
    ['src' => 'assets/img/projets/infra-entreprise/rez-de-chaussee.webp', 'cap' => [
      'Le plan de câblage : administration, marketing et service client.',
      'The cabling plan: administration, marketing and customer care.',
    ]],
    ['src' => 'assets/img/projets/infra-entreprise/etage.webp', 'cap' => [
      'Les salles du développement.',
      'The development rooms.',
    ]],
  ],
],

/* ------------------------------ PERSO ------------------------------ */

'sites-clients' => [
  'kind' => 'perso', 'code' => 'Clients', 'status' => 'live', 'size' => 'l',
  'period' => ['Depuis 2025', 'Since 2025'],
  'img' => 'assets/img/lab/rs-events.png',
  'role' => ['Conception, intégration, suivi', 'Design, build, upkeep'],
  'title' => ['Sites vitrines pour des clients', 'Showcase sites for clients'],
  'summary' => [
    'Des sites vitrines conçus et suivis pour des clients, dont RS Event\'s, artificier et prestataire événementiel.',
    'Showcase sites designed and maintained for clients, including RS Event\'s, a pyrotechnician and events company.',
  ],
  'story' => [
    [
      'Je conçois et j\'intègre des sites vitrines pour de vrais clients. Le premier en ligne est celui de RS Event\'s, artificier et prestataire événementiel.',
      'Le site présente les prestations, la galerie et les moyens de contact, et s\'adapte au téléphone comme à l\'ordinateur.',
      'J\'assure ensuite l\'administration courante : contenus, visuels, référencement. D\'autres sites sont en cours de réalisation.',
      'Ici, c\'est le client qui valide le résultat, avec ses délais et ses demandes de modification.',
    ],
    [
      'I design and build showcase sites for real clients. The first one live is RS Event\'s, a pyrotechnician and events company.',
      'The site covers the services, the gallery and the contact details, and adapts to phones as well as desktops.',
      'I then handle day-to-day upkeep: content, visuals, SEO. More sites are in progress.',
      'Here the client signs off on the result, with their own deadlines and change requests.',
    ],
  ],
  'stack' => ['HTML', 'CSS', 'JavaScript', 'SEO', 'Responsive'],
  'links' => [
    ['rsevent-s.com', 'rsevent-s.com', 'https://rsevent-s.com/'],
  ],
  'gallery' => [
    ['src' => 'assets/img/projets/sites-clients/prestations.webp', 'cap' => [
      'La page Prestations du site.',
      'The site\'s Services page.',
    ]],
    ['src' => 'assets/img/projets/sites-clients/telephone.webp', 'cap' => [
      'La page d\'accueil sur téléphone.',
      'The home page on a phone.',
    ]],
  ],
],

'homelab' => [
  'kind' => 'perso', 'code' => 'Homelab', 'status' => 'live', 'size' => 'm',
  'period' => ['Depuis décembre 2026', 'Since December 2026'],
  'img' => 'assets/img/projets/homelab/illustration.webp', 'ai' => true,
  'role' => ['Projet personnel', 'Personal project'],
  'title' => ['Homelab : IA locale sur un Dell Optiplex', 'Homelab: local AI on a Dell Optiplex'],
  'summary' => [
    'Un Dell Optiplex sous Debian 13 qui fait tourner des modèles de langage, Wikipédia hors ligne et mes outils de labo. Il n\'est joignable que par Tailscale.',
    'A Dell Optiplex on Debian 13 running language models, offline Wikipedia and my lab tools. It is only reachable over Tailscale.',
  ],
  'story' => [
    [
      'Le point de départ est un Dell Optiplex 7040 : un Core i5-6500, 8 Go de RAM sur une seule barrette, un SSD de 256 Go et pas de carte graphique. Je voulais savoir ce qu\'on peut faire tourner en IA locale sur une machine pareille.',
      'Le serveur est sous Debian 13. Le pare-feu refuse toutes les connexions entrantes, sauf celles de Tailscale, mon réseau privé, et un accès SSH de secours depuis la maison. Aucun service n\'est exposé sur Internet.',
      'Ollama ne charge qu\'un modèle à la fois et le retire de la mémoire après cinq minutes, sinon elle est vite pleine. J\'ai chronométré quatre modèles compressés (format Q4). Un modèle de 3 milliards de paramètres écrit 7,5 à 7,9 tokens, des morceaux de mots, par seconde. Un modèle de 7 milliards tombe à 3,5. Je leur parle depuis Open WebUI. Kiwix, lui, donne Wikipédia en français hors ligne, un fichier de 55 Go.',
      'Plusieurs choses ont coincé. Les modèles ne se téléchargeaient pas, à cause d\'un type d\'adresse réseau (NAT64) qu\'Ollama refuse : je les ai récupérés directement, en vérifiant que chaque fichier était intact. Sans carte graphique, une image générée prenait 24 secondes pour un résultat insuffisant, j\'ai donc désinstallé l\'outil. Un outil de recherche d\'informations publiques (OSINT) a cessé de répondre quand son fournisseur d\'IA distant a fermé. Je l\'ai rebranché sur l\'Ollama local, avec une règle de pare-feu limitée à son réseau.',
      'Un tableau de bord fait maison affiche l\'état de chaque service et un historique de la mémoire, du processeur et du disque. Les outils de test d\'intrusion ne démarrent jamais seuls : je les lance à la main, sur mes propres machines. Avec 8 Go de mémoire, chaque service ajouté prend de la place à un autre. Je note donc chaque changement avec la commande qui l\'annule.',
    ],
    [
      'The starting point is a Dell Optiplex 7040: a Core i5-6500, 8 GB of RAM on a single stick, a 256 GB SSD and no graphics card. I wanted to know what local AI can run on a machine like that.',
      'The server runs Debian 13. The firewall refuses every incoming connection except those from Tailscale, my private network, and a fallback SSH access from home. No service is exposed to the Internet.',
      'Ollama loads one model at a time and clears it from memory after five minutes, otherwise it soon fills up. I timed four compressed models (Q4 format). A 3-billion-parameter model writes 7.5 to 7.9 tokens, or pieces of words, per second. A 7-billion one drops to 3.5. I talk to them through Open WebUI. Kiwix gives me French Wikipedia offline, a 55 GB file.',
      'Several things got in the way. Models would not download because of a type of network address (NAT64) that Ollama rejects: I fetched them directly, checking that each file was intact. With no graphics card, one generated image took 24 seconds for a result that was not good enough, so I uninstalled the tool. A tool that searches public information (OSINT) stopped answering when its remote AI provider shut down. I rewired it to the local Ollama, with a firewall rule limited to its own network.',
      'A home-made dashboard shows the state of each service and a history of memory, processor and disk. The penetration-testing tools never start on their own: I launch them by hand, against my own machines. With 8 GB of memory, every added service takes room from another. So I log each change with the command that undoes it.',
    ],
  ],
  'stack' => ['Dell Optiplex 7040', 'Debian 13', 'Tailscale', 'UFW', 'Ollama', 'Open WebUI', 'Kiwix', 'Docker', 'Flask'],
  'links' => [],
  'gallery' => [
    ['src' => 'assets/img/projets/homelab/centre-de-controle.webp', 'cap' => [
      'Mon tableau de bord : mémoire, processeur, disque et place prise par chaque outil.',
      'My dashboard: memory, processor, disk and the space each tool takes.',
    ]],
    ['src' => ['assets/img/projets/homelab/schema.webp', 'assets/img/projets/homelab/schema-en.webp'], 'cap' => [
      'Les services de la machine et les vitesses mesurées.',
      'The services on the machine and the speeds measured.',
    ]],
  ],
],

'deal-sniper' => [
  'kind' => 'perso', 'code' => 'Python', 'status' => 'live', 'size' => 'm',
  'period' => ['Depuis octobre 2026', 'Since October 2026'],
  'img' => 'assets/img/projets/deal-sniper/illustration.webp', 'ai' => true,
  'role' => ['Projet personnel', 'Personal project'],
  'title' => ['deal-sniper, bot de veille sur les annonces d\'occasion', 'deal-sniper, a bot that watches second-hand listings'],
  'summary' => [
    'Un bot qui surveille Vinted, eBay et Leboncoin, note chaque annonce sur 100 et alerte sur Discord, iPhone et mail.',
    'A bot that watches Vinted, eBay and Leboncoin, scores each listing out of 100 and alerts on Discord, iPhone and mail.',
  ],
  'story' => [
    [
      'Je cherchais du matériel d\'occasion sans passer mes soirées sur les sites d\'annonces. Avant d\'écrire une ligne, j\'ai testé chaque site en direct. L\'ancienne porte d\'entrée de Vinted pour les programmes (son API) ne répond plus, ce qui casse la plupart des projets existants. Leboncoin affiche un captcha dès la première demande.',
      'J\'ai donc écrit mon bot au lieu d\'en reprendre un. Il passe par l\'API interne de Vinted et par l\'API officielle d\'eBay. Pour Leboncoin, je ne contourne rien : le bot lit dans ma boîte mail les alertes officielles du site.',
      'Les projets existants réagissent à des mots-clés. Je voulais un avis sur le prix. Le bot compare l\'annonce au prix médian du même modèle, calculé sur les annonces déjà vues. Si elle est plus de 60 % moins chère, la note baisse : une annonce trop belle est plus souvent une arnaque qu\'une affaire. La note du vendeur, la description, les photos et l\'âge de l\'annonce comptent aussi.',
      'Le bot tourne en continu sur mon VPS, un serveur loué. Il me prévient par trois canaux selon la note : Discord à partir de 55, une notification sur l\'iPhone à partir de 70, un mail à partir de 85. Il alerte, il n\'achète rien.',
      'Les limites sont écrites dans le README. L\'API de Vinted peut changer sans prévenir, donc le bot note l\'erreur au lieu de faire comme s\'il n\'y avait aucune annonce. Une simple faute de frappe suffit à tromper les listes de mots-clés : pendant les tests, une annonce de matériel verrouillé est passée au travers pour une lettre en trop.',
    ],
    [
      'I was looking for second-hand hardware without spending my evenings on listing sites. Before writing a line, I tested each site live. Vinted\'s old entry point for programs (its API) no longer answers, which breaks most existing projects. Leboncoin shows a captcha on the very first request.',
      'So I wrote my own bot instead of reusing one. It goes through Vinted\'s internal API and eBay\'s official one. For Leboncoin, I bypass nothing: the bot reads the site\'s official alerts in my mailbox.',
      'Existing projects react to keywords. I wanted an opinion on the price. The bot compares the listing with the median price of the same model, worked out from the listings it has already seen. If it is more than 60% cheaper, the score drops: a listing that looks too good is more often a scam than a bargain. The seller\'s rating, the description, the photos and the age of the listing count too.',
      'The bot runs around the clock on my VPS, a rented server. It alerts me through three channels depending on the score: Discord from 55, an iPhone notification from 70, a mail from 85. It alerts, it buys nothing.',
      'The limits are written in the README. Vinted\'s API can change without notice, so the bot records the error instead of acting as if there were no listings. A simple typo is enough to fool the keyword lists: during testing, a listing for locked hardware slipped through because of one extra letter.',
    ],
  ],
  'stack' => ['Python', 'eBay Browse API', 'IMAP', 'Discord', 'ntfy', 'systemd', 'YAML'],
  'links' => [],
  'gallery' => [
    ['src' => 'assets/img/projets/deal-sniper/note.webp', 'cap' => [
      'La note donnée par le bot à trois annonces d\'exemple, avec les raisons.',
      'The score the bot gives three sample listings, with the reasons.',
    ]],
    ['src' => ['assets/img/projets/deal-sniper/schema.webp', 'assets/img/projets/deal-sniper/schema-en.webp'], 'cap' => [
      'Le trajet d\'une annonce, de la source à l\'alerte.',
      'The path of a listing, from the source to the alert.',
    ]],
  ],
],

'android-tv-debloat' => [
  'kind' => 'perso', 'code' => 'Android TV', 'status' => 'done', 'size' => 'm',
  'period' => ['Décembre 2026', 'December 2026'],
  'img' => 'assets/img/projets/android-tv-debloat/accueil.webp',
  'role' => ['Projet personnel', 'Personal project'],
  'title' => ['Android TV : publicité retirée et écran d\'accueil modifié', 'Android TV: ads removed and a modified home screen'],
  'summary' => [
    'Une TV Android 11 débarrassée de sa publicité, sans la déverrouiller, avec un écran d\'accueil open source que j\'ai complété en Java.',
    'An Android 11 TV cleared of its ads without unlocking it, with an open-source home screen I extended in Java.',
  ],
  'story' => [
    [
      'La TV familiale, une Continental Edison 4K sous Android 11, affichait de la publicité et des recommandations dès l\'accueil. Mes contraintes : ne pas la déverrouiller (pas de root), ne pas remplacer son système, pouvoir tout annuler, et ne rien casser de ce que la famille utilise.',
      'Je suis parti de CleanYourTV, un projet open source (licence MIT) qui pilote la TV par le Wi-Fi avec ADB, l\'outil de dépannage d\'Android. Le code de base n\'est pas de moi. Les applications gênantes sont désactivées, jamais désinstallées : huit au total, avec une sauvegarde avant la première modification et un script pour revenir en arrière.',
      'Un incident m\'a arrêté. La TV retombait sur un écran d\'accueil de secours et le script annulait tout. La cause : le Wi-Fi avait été enregistré par l\'application que je voulais désactiver. La couper aurait coupé le Wi-Fi, et donc mon accès à la TV. J\'ai fait oublier le réseau à la TV puis je l\'ai ressaisi, pour qu\'il ne dépende plus de cette application. Après vérification, j\'ai repris.',
      'Mes ajouts à l\'écran d\'accueil, en Java : une galerie de fonds d\'écran avec aperçu, une couleur de texte qui s\'adapte à la luminosité du fond, et un lecteur de vidéo en boucle. L\'application ne demande aucun accès au réseau et pèse moins de 640 Ko. Pour le partage d\'écran depuis Windows, j\'ai lu le code publié et les permissions de chaque candidat, puis écarté ceux qui n\'avaient pas fait leurs preuves.',
      'À la fin, l\'accès de dépannage est coupé et un script vérifie que sa porte d\'entrée (le port 5555) est bien fermée. Laissé ouvert sur le réseau, il aurait annulé tout le reste.',
    ],
    [
      'The family TV, a Continental Edison 4K on Android 11, showed ads and recommendations right on the home screen. My constraints: no unlocking (no root), no replacing its system, everything reversible, and nothing broken that the family uses.',
      'I started from CleanYourTV, an open-source project (MIT licence) that drives the TV over Wi-Fi with ADB, Android\'s troubleshooting tool. The base code is not mine. Unwanted apps are disabled, never uninstalled: eight in total, with a backup before the first change and a script to go back.',
      'One incident stopped me. The TV kept falling back to an emergency home screen and the script rolled everything back. The cause: the Wi-Fi network had been saved by the very app I wanted to disable. Turning it off would have cut Wi-Fi, and so my access to the TV. I had the TV forget the network and entered it again, so it no longer depended on that app. After checking, I carried on.',
      'My additions to the home screen, in Java: a wallpaper gallery with preview, a text colour that adapts to the brightness of the background, and a looping video player. The app asks for no network access and weighs under 640 KB. For screen sharing from Windows, I read the published code and permissions of each candidate, then ruled out the ones that were not proven.',
      'At the end, troubleshooting access is switched off and a script checks that its entry point (port 5555) is closed. Left open on the network, it would have undone everything else.',
    ],
  ],
  'stack' => ['Android TV 11', 'ADB', 'CleanYourTV', 'Java', 'ffmpeg', 'Python', 'Sunshine', 'Moonlight'],
  'links' => [],
  'gallery' => [
    ['src' => 'assets/img/projets/android-tv-debloat/avant-accueil.webp', 'cap' => [
      'Avant : l\'accueil Google TV et ses contenus mis en avant.',
      'Before: the Google TV home screen and its promoted content.',
    ]],
    ['src' => 'assets/img/projets/android-tv-debloat/avant-pub.webp', 'cap' => [
      'Avant : des rangées de recommandations sous l\'accueil.',
      'Before: rows of recommendations below the home screen.',
    ]],
    ['src' => 'assets/img/projets/android-tv-debloat/apres.webp', 'cap' => [
      'Après : seulement l\'heure, les réglages et les applications.',
      'After: only the time, the settings and the apps.',
    ]],
    ['src' => 'assets/img/projets/android-tv-debloat/galerie.webp', 'cap' => [
      'La galerie de fonds d\'écran que j\'ai ajoutée, avec aperçu.',
      'The wallpaper gallery I added, with preview.',
    ]],
    ['src' => 'assets/img/projets/android-tv-debloat/cheminee.webp', 'cap' => [
      'La vidéo en boucle, en plein écran.',
      'The looping video, full screen.',
    ]],
  ],
],

'iptv-recyclage' => [
  'kind' => 'perso', 'code' => 'IoT', 'status' => 'live', 'size' => 's',
  'period' => ['Depuis octobre 2026', 'Since October 2026'],
  'img' => 'assets/img/projets/iptv-recyclage/illustration.webp', 'ai' => true,
  'role' => ['Projet personnel, matériel personnel', 'Personal project, my own hardware'],
  'title' => ['Audit d\'un boîtier IPTV hors service', 'Auditing a dead IPTV box'],
  'summary' => [
    'Un boîtier Android qui m\'appartient, testé sur mon réseau puis démonté : un partage de fichiers ouvert à tous, et Linux en attente d\'un adaptateur.',
    'An Android box I own, tested on my network then taken apart: a file share open to everyone, and Linux waiting on an adapter.',
  ],
  'story' => [
    [
      'Un boîtier IPTV dont l\'abonnement a expiré traînait à la maison. Il démarre et rejoint le Wi-Fi, mais son application ne joint plus son portail. C\'est du matériel personnel, testé sur mon propre réseau. J\'en ai fait un support d\'exercice.',
      'Une analyse complète du réseau (nmap) ne montre que deux ports ouverts, ceux du partage de fichiers. Derrière, un logiciel Samba de 2011 (3.5.11), limité à une vieille version du protocole (SMBv1), sans signature et avec un accès invité. J\'ai créé un dossier sur le stockage sans donner de mot de passe. N\'importe quel appareil du réseau local peut donc y lire et y écrire.',
      'J\'ai tenté d\'installer une application en la déposant par ce partage. Le fichier arrive, mais le système du boîtier n\'offre aucun moyen de l\'installer : ni accès de dépannage, ni options développeur. J\'ai donc ouvert le boîtier. Le processeur est un HiSilicon Hi3798M V100, avec 4 Go de mémoire interne.',
      'Installer Linux dessus est possible sur le papier. Il n\'existe pas de version prête à l\'emploi, et une protection au démarrage peut tout bloquer. Pour le savoir, il faut lire les messages que le boîtier envoie en démarrant sur son port série : j\'attends l\'adaptateur USB qui le permet. En attendant, j\'ai rédigé la liste de ce que le constructeur aurait dû corriger sur le partage.',
    ],
    [
      'An IPTV box whose subscription had expired was lying around at home. It boots and joins the Wi-Fi, but its app can no longer reach its portal. It is my own hardware, tested on my own network. I turned it into an exercise.',
      'A full network scan (nmap) shows only two open ports, those of the file share. Behind them, a 2011 version of Samba (3.5.11), limited to an old version of the protocol (SMBv1), with no signing and guest access. I created a folder on the storage without giving a password. So any device on the local network can read and write there.',
      'I tried to install an app by dropping it through that share. The file arrives, but the box\'s system offers no way to install it: no troubleshooting access, no developer options. So I opened the box. The processor is a HiSilicon Hi3798M V100, with 4 GB of internal storage.',
      'Installing Linux on it is possible on paper. There is no ready-made version, and a boot protection may block everything. To find out, I need to read the messages the box sends over its serial port as it starts: I am waiting for the USB adapter that makes this possible. In the meantime, I wrote the list of what the manufacturer should have fixed on the share.',
    ],
  ],
  'stack' => ['nmap', 'smbclient', 'Samba', 'SMBv1', 'HiSilicon Hi3798M', 'Android 4.4', 'UART'],
  'links' => [],
  'gallery' => [
    ['src' => ['assets/img/projets/iptv-recyclage/schema.webp', 'assets/img/projets/iptv-recyclage/schema-en.webp'], 'cap' => [
      'Ce que l\'audit a trouvé, et la suite prévue.',
      'What the audit found, and the next steps.',
    ]],
  ],
],

'ccna-trainer' => [
  'kind' => 'perso', 'code' => 'CCNA', 'status' => 'done', 'size' => 's',
  'period' => ['Septembre 2026', 'September 2026'],
  'img' => 'assets/img/projets/ccna-trainer/illustration.webp', 'ai' => true,
  'role' => ['Projet personnel', 'Personal project'],
  'title' => ['CCNA1 Trainer, mon outil de révision du CCNA 1', 'CCNA1 Trainer, my CCNA 1 revision tool'],
  'summary' => [
    'Un jeu de révision généré depuis mes notes : 539 QCM, un terminal Cisco simulé et des exercices de sous-réseaux, sans installation.',
    'A revision game generated from my notes: 539 multiple-choice questions, a simulated Cisco terminal and subnetting drills, with nothing to install.',
  ],
  'story' => [
    [
      'J\'avais le CCNA 1 à réviser pour septembre et des notes de cours rangées dans mon coffre Obsidian. Relire ne me suffisait pas, il me fallait des questions.',
      'J\'ai construit un jeu d\'entraînement à partir de ces notes : 539 QCM, les six points de contrôle, un examen blanc, des fiches, des exercices pratiques, un terminal Cisco simulé, des calculs de sous-réseaux et d\'IPv6, et trois mini-jeux en 3D. Des cartes mémoire (méthode Leitner) font revenir les notions à intervalles.',
      'Tout tient dans un seul fichier HTML qui s\'ouvre dans le navigateur, sans rien installer. Il est synchronisé avec le coffre, donc présent sur mes deux machines. La progression, elle, vit dans le navigateur et ne suit pas le fichier. J\'ai ajouté un export et un import en JSON pour la transporter.',
      'Une limite reste : régénérer le jeu après une modification des notes demande Python et un dossier d\'atelier à part. Le fichier final, lui, se suffit à lui-même.',
    ],
    [
      'I had CCNA 1 to revise for September and course notes filed in my Obsidian vault. Rereading was not enough for me, I needed questions.',
      'I built a training game from those notes: 539 multiple-choice questions, the six checkpoints, a mock exam, summary sheets, practical exercises, a simulated Cisco terminal, subnet and IPv6 calculations, and three 3D mini-games. Flash cards (the Leitner method) bring the notions back at intervals.',
      'Everything fits in a single HTML file that opens in the browser, with nothing to install. It syncs with the vault, so it is on both my machines. Progress, though, lives in the browser and does not follow the file. I added a JSON export and import to carry it over.',
      'One limit remains: regenerating the game after editing the notes needs Python and a separate workshop folder. The final file works on its own.',
    ],
  ],
  'stack' => ['HTML', 'JavaScript', 'JSON', 'Obsidian', 'Python'],
  'links' => [],
  'gallery' => [
    ['src' => 'assets/img/projets/ccna-trainer/terminal.webp', 'cap' => [
      'Le terminal Cisco simulé et ses objectifs.',
      'The simulated Cisco terminal and its goals.',
    ]],
    ['src' => 'assets/img/projets/ccna-trainer/jeu.webp', 'cap' => [
      'Un mini-jeu 3D : découper un bloc d\'adresses.',
      'A 3D mini-game: splitting a block of addresses.',
    ]],
  ],
],

't-dongle-s3' => [
  'kind' => 'perso', 'code' => 'ESP32-S3', 'status' => 'live', 'size' => 'm',
  'period' => ['Depuis novembre 2026', 'Since November 2026'],
  'img' => 'assets/img/projets/t-dongle-s3/illustration.webp', 'ai' => true,
  'role' => ['Projet personnel, cadre pédagogique', 'Personal project, teaching use'],
  'title' => ['LilyGO T-Dongle S3 : démos BadUSB', 'LilyGO T-Dongle S3: BadUSB demos'],
  'summary' => [
    'Une clé USB programmable pour montrer le danger des fausses clés (BadUSB), pilotée depuis une page web.',
    'A programmable USB stick to show the danger of fake sticks (BadUSB), driven from a web page.',
  ],
  'story' => [
    [
      'Le T-Dongle S3 de LilyGO est une clé USB construite autour d\'une puce ESP32-S3, avec un petit écran, une LED et un lecteur microSD. Il peut se faire passer pour un clavier auprès de l\'ordinateur : c\'est le principe d\'un BadUSB.',
      'Je m\'en sers pour des démonstrations de sensibilisation avec FleaByte, un logiciel libre. On le pilote depuis une page web, sans Internet, avec des scripts de frappe (DuckyScript) et un clavier réglé en AZERTY. Le script de démo ouvre le bloc-notes et y écrit un message, rien de destructif.',
      'Tous les tests se font sur ma propre machine ou avec une autorisation écrite (articles 323-1 et suivants du Code pénal).',
      'Quelques secondes sur un poste déverrouillé suffisent. C\'est ce que montre la démonstration, et c\'est pour ça qu\'on verrouille sa session dès qu\'on s\'éloigne.',
    ],
    [
      'LilyGO\'s T-Dongle S3 is a USB stick built around an ESP32-S3 chip, with a small screen, an LED and a microSD reader. It can pass itself off as a keyboard to the computer: that is how a BadUSB works.',
      'I use it for awareness demos with FleaByte, a piece of free software. It is driven from a web page, without Internet, using typing scripts (DuckyScript) and a keyboard set to French AZERTY. The demo script opens Notepad and types a message, nothing destructive.',
      'Every test runs on my own machine or with written permission (French Penal Code, articles 323-1 and following).',
      'A few seconds on an unlocked machine are enough. That is what the demo shows, and it is why you lock your session whenever you step away.',
    ],
  ],
  'stack' => ['ESP32-S3', 'USB HID', 'FleaByte', 'DuckyScript'],
  'links' => [],
  'shop' => [
    ['LilyGO T-Dongle S3', [
      ['LilyGO', 'https://lilygo.cc/products/t-dongle-s3'],
      ['AliExpress', 'https://www.aliexpress.com/item/1005004860003638.html'],
      ['Amazon', 'https://www.amazon.fr/dp/B0BK9162QY'],
    ]],
  ],
  'gallery' => [
    ['src' => ['assets/img/projets/t-dongle-s3/schema.webp', 'assets/img/projets/t-dongle-s3/schema-en.webp'], 'cap' => [
      'La démonstration : verrouiller sa session suffit à l\'arrêter.',
      'The demo: locking your session is enough to stop it.',
    ]],
  ],
],

'modding-consoles' => [
  'kind' => 'perso', 'code' => 'Modding', 'status' => 'live', 'size' => 's',
  'period' => ['En cours', 'Ongoing'],
  'img' => 'assets/img/projets/modding-consoles/illustration.webp', 'ai' => true,
  'role' => ['Projet personnel', 'Personal project'],
  'title' => ['Modding PS Vita et PS4', 'PS Vita and PS4 modding'],
  'summary' => [
    'Après la Switch Lite, deux nouvelles consoles sur l\'établi.',
    'After the Switch Lite, two more consoles on the bench.',
  ],
  'story' => [
    [
      'Après le modchip de la Switch Lite, je travaille sur une PS Vita et une PS4.',
      'Sur la PS4, je m\'appuie sur GoldHEN, un outil open source qui permet de lancer des applications faites maison. Son dépôt est en lien plus bas. Le travail est en cours : je détaillerai ici le matériel et la méthode une fois terminé.',
    ],
    [
      'After the Switch Lite modchip, I\'m working on a PS Vita and a PS4.',
      'On the PS4 I rely on GoldHEN, an open source tool that lets it run home-made apps. Its repository is linked below. Work is ongoing: I will cover the hardware and the method here once it is done.',
    ],
  ],
  'stack' => ['PS Vita', 'PS4', 'GoldHEN', 'Homebrew'],
  'links' => [
    ['github.com/GoldHEN/GoldHEN', 'github.com/GoldHEN/GoldHEN', 'https://github.com/GoldHEN/GoldHEN'],
  ],
  'gallery' => [
    ['src' => ['assets/img/projets/modding-consoles/schema.webp', 'assets/img/projets/modding-consoles/schema-en.webp'], 'cap' => [
      'Où en est chaque console.',
      'Where each console stands.',
    ]],
  ],
],

'modding-switch' => [
  'kind' => 'perso', 'code' => 'RP2040', 'status' => 'done', 'size' => 'l',
  'period' => ['2025', '2025'],
  'img' => 'assets/img/lab/modding-switch.jpg',
  'role' => ['Projet personnel', 'Personal project'],
  'title' => ['Modchip sur Switch Lite', 'Switch Lite modchip'],
  'summary' => [
    'Une puce RP2040 soudée à la main dans une Switch Lite, une copie de la mémoire et un deuxième système, séparé, pour les essais.',
    'An RP2040 chip soldered by hand into a Switch Lite, a copy of the memory and a second, separate system for testing.',
  ],
  'story' => [
    [
      'J\'ai installé une puce de modification (un modchip) dans une Switch Lite, entièrement à la main.',
      'La carte PicoFly est construite autour d\'une puce RP2040. Elle se relie au processeur par des fils de 0,1 mm, fins comme un cheveu. Les points à souder font moins d\'un millimètre, et une seule soudure ratée suffit pour que la console ne démarre plus.',
      'J\'ai acheté la carte PicoFly RP2040 sur AliExpress.',
      'Une fois la puce en marche, j\'ai fait une copie complète de la mémoire de la console et sauvegardé ses clés. J\'ai ensuite installé sur une carte SD un deuxième système, séparé du premier (un emuMMC, avec Atmosphère). Le système d\'origine reste intact, et tous mes essais se font sur l\'autre.',
      'J\'y ai appris à souder au microscope des pièces minuscules. J\'en garde aussi une règle : ce que je fais sur le système modifié ne doit jamais toucher au système d\'origine.',
    ],
    [
      'I fitted a modification chip (a modchip) into a Switch Lite, entirely by hand.',
      'The PicoFly board is built around an RP2040 chip. It connects to the processor with 0.1 mm wire, as thin as a hair. The spots to solder are less than a millimetre across, and a single bad joint is enough to stop the console starting.',
      'I bought the PicoFly RP2040 board on AliExpress.',
      'Once the chip was running, I made a full copy of the console\'s memory and backed up its keys. I then set up a second system on an SD card, separate from the first (an emuMMC, with Atmosphère). The stock system stays intact, and all my tests happen on the other one.',
      'I learned to solder tiny parts under a microscope. I also keep one rule from it: whatever I do on the modified system must never touch the stock one.',
    ],
  ],
  'stack' => ['PicoFly', 'RP2040', ['Micro-soudure', 'Micro-soldering'], 'emuMMC', 'Atmosphère'],
  'links' => [],
  'gallery' => [
    ['src' => ['assets/img/projets/modding-switch/switch-ouverte.webp', 'assets/img/projets/modding-switch/switch-ouverte-en.webp'], 'cap' => [
      'Une Switch ouverte, pour situer les pièces (ce n\'est pas ma console). Photos : PantheraLeo1359531 et Phiarc, Wikimedia Commons, CC BY-SA 4.0.',
      'An open Switch, to show where the parts are (not my own console). Photos: PantheraLeo1359531 and Phiarc, Wikimedia Commons, CC BY-SA 4.0.',
    ]],
    ['src' => 'assets/img/projets/modding-switch/rp2040.webp', 'cap' => [
      'La puce RP2040 en gros plan. Photo : Phiarc, Wikimedia Commons, CC BY-SA 4.0.',
      'The RP2040 chip up close. Photo: Phiarc, Wikimedia Commons, CC BY-SA 4.0.',
    ]],
    ['src' => ['assets/img/projets/modding-switch/schema.webp', 'assets/img/projets/modding-switch/schema-en.webp'], 'cap' => [
      'Les essais se font sur une copie, le système d\'origine reste intact.',
      'Tests run on a copy, the stock system stays intact.',
    ]],
  ],
],

'jailbreak-iphone' => [
  'kind' => 'perso', 'code' => 'Dopamine', 'status' => 'done', 'size' => 's',
  'period' => ['2026', '2026'],
  'img' => 'assets/img/projets/jailbreak-iphone/illustration.webp', 'ai' => true,
  'role' => ['Projet personnel', 'Personal project'],
  'title' => ['Jailbreak d\'un iPhone 7', 'iPhone 7 jailbreak'],
  'summary' => [
    'Le jailbreak d\'un iPhone 7 avec Dopamine, sans toucher à son système, et ce qui a remplacé Cydia.',
    'Jailbreaking an iPhone 7 with Dopamine, without touching its system, and what replaced Cydia.',
  ],
  'story' => [
    [
      'J\'ai jailbreaké un vieil iPhone 7, c\'est-à-dire levé les limites posées par Apple, avec Dopamine, un outil open source publié par opa334.',
      'Dopamine ne modifie pas le système de l\'iPhone : il installe ses fichiers à part (on parle de jailbreak rootless). Après chaque redémarrage, il faut le relancer depuis son application. Il prend en charge l\'iPhone 7 (puce A10) sous iOS 15, la dernière version majeure que ce téléphone a reçue.',
      'Pendant des années, Cydia, l\'application de Jay Freeman (saurik), a servi de magasin pour les modifications de l\'iPhone, les tweaks. Les jailbreaks rootless passent par Sileo ou Zebra, qui les installent depuis des catalogues en ligne.',
      'J\'y ai vu comment iOS se protège : chaque application est enfermée dans son espace, le code doit être signé et la partie système est scellée. C\'est pour cela qu\'un jailbreak récent évite d\'y écrire.',
    ],
    [
      'I jailbroke an old iPhone 7, meaning I lifted the limits set by Apple, with Dopamine, an open source tool published by opa334.',
      'Dopamine does not modify the iPhone\'s system: it installs its files elsewhere (this is called a rootless jailbreak). After every reboot, it has to be started again from its app. It supports the iPhone 7 (A10 chip) on iOS 15, the last major version this phone received.',
      'For years, Cydia, Jay Freeman\'s (saurik) app, was the store for iPhone modifications, known as tweaks. Rootless jailbreaks use Sileo or Zebra, which install them from online catalogues.',
      'It showed me how iOS protects itself: each app is locked in its own space, code must be signed and the system part is sealed. That is why a recent jailbreak avoids writing to it.',
    ],
  ],
  'stack' => ['Dopamine', 'iOS 15', 'iPhone 7', ['Jailbreak rootless', 'Rootless jailbreak'], 'Sileo'],
  'links' => [
    ['github.com/opa334/Dopamine', 'github.com/opa334/Dopamine', 'https://github.com/opa334/Dopamine'],
    ['Site officiel de Dopamine', 'Dopamine official site', 'https://ellekit.space/dopamine/'],
    ['Cydia, par saurik', 'Cydia, by saurik', 'https://cydia.saurik.com/'],
    ['getsileo.app', 'getsileo.app', 'https://getsileo.app/'],
    ['getzbra.com', 'getzbra.com', 'https://getzbra.com/'],
  ],
  'gallery' => [
    ['src' => ['assets/img/projets/jailbreak-iphone/schema.webp', 'assets/img/projets/jailbreak-iphone/schema-en.webp'], 'cap' => [
      'Un jailbreak rootless laisse le système intact.',
      'A rootless jailbreak leaves the system intact.',
    ]],
  ],
],

'jellyfin' => [
  'kind' => 'perso', 'code' => 'Self-hosted', 'status' => 'done', 'size' => 'm',
  'period' => ['2025', '2025'],
  'img' => 'assets/img/lab/jellyfin.jpg',
  'role' => ['Projet personnel', 'Personal project'],
  'title' => ['Serveur Jellyfin', 'Jellyfin server'],
  'summary' => [
    'Un vieux PC transformé en serveur de films et de séries pour la famille, accessible à distance par une connexion chiffrée.',
    'An old PC turned into a film and series server for the family, reachable remotely over an encrypted connection.',
  ],
  'story' => [
    [
      'J\'ai recyclé un vieux PC en serveur multimédia, surtout pour arrêter les abonnements.',
      'Jellyfin tourne sous Linux. Devant lui, Nginx reçoit les connexions de l\'extérieur et les chiffre en HTTPS. Le PC convertit les vidéos à la volée, avec l\'accélération matérielle, pour les adapter à la connexion. Chacun dans la famille a son compte.',
      'J\'y ai appris à rendre un service hébergé chez moi accessible de l\'extérieur, en plaçant devant lui un serveur intermédiaire (un reverse proxy).',
    ],
    [
      'I recycled an old PC into a home media server, mostly to stop paying for subscriptions.',
      'Jellyfin runs on Linux. In front of it, Nginx receives outside connections and encrypts them over HTTPS. The PC converts videos on the fly, with hardware acceleration, to suit the connection. Everyone in the family has their own account.',
      'I learned to make a service hosted at home reachable from outside, by placing an intermediate server in front of it (a reverse proxy).',
    ],
  ],
  'stack' => ['Linux', 'Jellyfin', 'Nginx', 'HTTPS'],
  'links' => [],
  'gallery' => [
    ['src' => ['assets/img/projets/jellyfin/schema.webp', 'assets/img/projets/jellyfin/schema-en.webp'], 'cap' => [
      'Le serveur, à la maison et depuis l\'extérieur.',
      'The server, at home and from outside.',
    ]],
  ],
],

'nvr' => [
  'kind' => 'perso', 'code' => 'RTSP', 'status' => 'done', 'size' => 's',
  'period' => ['2025', '2025'],
  'img' => 'assets/img/lab/nvr.jpg',
  'role' => ['Projet personnel', 'Personal project'],
  'title' => ['Enregistreur vidéo maison', 'Home video recorder'],
  'summary' => [
    'Un enregistreur installé chez moi pour mes caméras TAPO, consultable à distance par VPN.',
    'A recorder set up at home for my TAPO cameras, viewed remotely through a VPN.',
  ],
  'story' => [
    [
      'J\'ai transformé un autre vieux PC en enregistreur vidéo pour mes caméras.',
      'Les caméras TP-Link TAPO envoient leur image à un PC sous Linux Mint (flux RTSP). Des scripts Bash enregistrent en continu et remplacent les fichiers les plus anciens pour ne pas remplir le disque. Tout reste chez moi, jamais dans un cloud.',
      'Je consulte les caméras par VPN, sans ouvrir de port sur ma box, et je garde la main sur l\'ensemble.',
    ],
    [
      'I turned another old PC into a video recorder for my cameras.',
      'The TP-Link TAPO cameras send their picture to a PC on Linux Mint (RTSP streams). Bash scripts record continuously and replace the oldest files so the disk never fills. Everything stays at home, never in a cloud.',
      'I view the cameras over VPN, without opening a port on my router, and I stay in control of the whole setup.',
    ],
  ],
  'stack' => ['Linux Mint', 'TAPO', 'RTSP', 'Bash', 'VPN'],
  'links' => [],
  'gallery' => [
    ['src' => ['assets/img/projets/nvr/schema.webp', 'assets/img/projets/nvr/schema-en.webp'], 'cap' => [
      'L\'enregistrement, et la consultation par VPN.',
      'The recording, and viewing it over VPN.',
    ]],
  ],
],

'thinkpad' => [
  'kind' => 'perso', 'code' => 'Hardware', 'status' => 'done', 'size' => 's',
  'period' => ['2024', '2024'],
  'img' => 'assets/img/lab/thinkpad.jpg',
  'role' => ['Projet personnel', 'Personal project'],
  'title' => ['ThinkPad T480s remis à neuf', 'ThinkPad T480s rebuild'],
  'summary' => [
    'Un portable d\'occasion remis à neuf, avec Linux ou Windows au choix à l\'allumage.',
    'A second-hand laptop rebuilt, with a choice of Linux or Windows at start-up.',
  ],
  'story' => [
    [
      'J\'ai racheté un ThinkPad T480s d\'occasion et je l\'ai remis à neuf moi-même.',
      'J\'ai tout démonté, passé la mémoire à 16 Go, monté un SSD de 512 Go et remplacé la batterie interne. J\'ai ensuite installé Linux Mint et Windows 11 côte à côte : je choisis au démarrage.',
      'C\'est ma machine de tous les jours. Depuis, je choisis et je remplace moi-même mes composants.',
    ],
    [
      'I bought a second-hand ThinkPad T480s and rebuilt it myself.',
      'I took it apart completely, raised the memory to 16 GB, fitted a 512 GB SSD and replaced the internal battery. Then I installed Linux Mint and Windows 11 side by side: I choose at start-up.',
      'It is my everyday machine. Since then, I choose and replace components myself.',
    ],
  ],
  'stack' => ['Hardware', 'Linux Mint', 'Dual-boot', 'UEFI'],
  'links' => [],
  'gallery' => [
    ['src' => ['assets/img/projets/thinkpad/schema.webp', 'assets/img/projets/thinkpad/schema-en.webp'], 'cap' => [
      'Les pièces changées et les deux systèmes installés.',
      'The parts replaced and the two systems installed.',
    ]],
  ],
],

'ce-site' => [
  'kind' => 'perso', 'code' => 'PHP', 'status' => 'live', 'size' => 'm',
  'period' => ['Depuis 2025', 'Since 2025'],
  'img' => 'assets/img/lab/portfolio.jpg',
  'role' => ['Projet personnel', 'Personal project'],
  'title' => ['La création de ce site', 'Building this site'],
  'summary' => [
    'Un portfolio en PHP en six langues, avec un bureau façon macOS, un écran d\'accueil façon iOS et mon espace privé.',
    'A PHP portfolio in six languages, with a macOS-style desktop, an iOS-style home screen and my private area.',
  ],
  'story' => [
    [
      'J\'ai écrit ce site en PHP, sans framework, donc sans base toute prête : les fichiers partent tels quels chez IONOS, mon hébergeur. Il existe en six langues, et un script refuse la mise en ligne tant qu\'une traduction manque.',
      'L\'accueil reprend un bureau macOS : barre des menus, Dock avec agrandissement, fenêtres qu\'on déplace et qu\'on réduit avec l\'effet génie. Sur téléphone, il devient un écran d\'accueil iOS sur deux pages, avec la recherche par glissement vers le bas et le sélecteur d\'apps par glissement vers le haut. Tout tient en JavaScript natif ; seul le globe des projets utilise three.js, et le site classique garde GSAP pour ses animations.',
      'Derrière « Espace privé » se trouve un tableau de bord protégé par mot de passe : rappels, agenda synchronisé avec l\'emploi du temps de l\'IUT, notes, veille alternance et un lecteur de mon coffre Obsidian relié à GitHub.',
      'Côté sécurité, le navigateur n\'exécute que les scripts que j\'ai autorisés (CSP), la connexion est toujours chiffrée (HSTS), un contrôle anti-robot protège le formulaire (Cloudflare Turnstile) et aucun secret n\'arrive dans le navigateur. Le code de la partie publique est sur GitHub, sans les fichiers de configuration ni l\'espace privé.',
      'Je m\'en sers tous les jours et je continue à le faire évoluer.',
    ],
    [
      'I wrote this site in PHP, without relying on a ready-made framework: the files go to IONOS, my host, as they are. It exists in six languages, and a script blocks a release while any translation is missing.',
      'The home page is a macOS-style desktop: a menu bar, a Dock that magnifies, windows you drag and minimize with the genie effect. On a phone it turns into a two-page iOS home screen, with search on a swipe down and the app switcher on a swipe up. It is all vanilla JavaScript; only the project globe uses three.js, and the classic site keeps GSAP for its animations.',
      'Behind "Private area" sits a password-protected dashboard: reminders, a calendar synced with the IUT timetable, notes, job-search tracking and a reader for my Obsidian vault linked to GitHub.',
      'On the security side, the browser only runs the scripts I have allowed (CSP), the connection is always encrypted (HSTS), an anti-bot check protects the form (Cloudflare Turnstile) and no secret reaches the browser. The code of the public part is on GitHub, without the configuration files or the private area.',
      'I use it every day and keep developing it.',
    ],
  ],
  'stack' => ['PHP', 'JavaScript', 'three.js', 'GSAP', 'MySQL', 'CSP', 'Cloudflare Turnstile'],
  'links' => [
    ['github.com/Stayx3811/portfolio', 'github.com/Stayx3811/portfolio', 'https://github.com/Stayx3811/portfolio'],
  ],
  'gallery' => [
    ['src' => 'assets/img/projets/ce-site/bureau.webp', 'cap' => [
      'La version bureau, sur ordinateur.',
      'The desktop version, on a computer.',
    ]],
    ['src' => 'assets/img/projets/ce-site/iphone.webp', 'cap' => [
      'La même version, sur téléphone.',
      'The same version, on a phone.',
    ]],
    ['src' => 'assets/img/projets/ce-site/cyber.webp', 'cap' => [
      'L\'app Fiches cyber.',
      'The Cyber notes app.',
    ]],
    ['src' => 'assets/img/projets/ce-site/classique.webp', 'cap' => [
      'Le site classique.',
      'The classic site.',
    ]],
  ],
],

'badusb-arduino' => [
  'kind' => 'perso', 'code' => 'HID', 'status' => 'done', 'size' => 's',
  'period' => ['2025', '2025'],
  'img' => 'assets/img/lab/badusb.jpg',
  'role' => ['Atelier de sensibilisation', 'Awareness workshop'],
  'title' => ['BadUSB sur Arduino', 'Arduino BadUSB'],
  'summary' => [
    'Un Arduino déguisé en clavier pour montrer le danger d\'une clé USB inconnue.',
    'An Arduino disguised as a keyboard, to show the danger of an unknown USB stick.',
  ],
  'story' => [
    [
      'C\'est mon premier essai sur le sujet, avant le T-Dongle S3. Je l\'ai monté dans un environnement de test isolé, pour un TP de sensibilisation.',
      'La carte se fait passer pour un clavier et tape toute seule un texte préparé dès qu\'on la branche. Elle n\'a jamais servi ailleurs que sur ma propre machine.',
      'Je voulais montrer pourquoi il ne faut jamais brancher une clé USB trouvée. Le travail portait autant sur l\'attaque que sur la façon d\'expliquer le risque.',
    ],
    [
      'This was my first try at the subject, before the T-Dongle S3. I built it in an isolated test environment, for an awareness lab.',
      'The board passes itself off as a keyboard and types a prepared text by itself the moment it is plugged in. It never ran anywhere but on my own machine.',
      'I wanted to show why you should never plug in a USB stick you found. The work covered the attack as much as how to explain the risk.',
    ],
  ],
  'stack' => ['Arduino Nano', 'HID', ['Sensibilisation', 'Awareness']],
  'links' => [],
  'gallery' => [
    ['src' => ['assets/img/projets/badusb-arduino/schema.webp', 'assets/img/projets/badusb-arduino/schema-en.webp'], 'cap' => [
      'L\'ordinateur fait confiance à ce qui se présente comme un clavier.',
      'The computer trusts whatever introduces itself as a keyboard.',
    ]],
  ],
],

'app-bien-etre' => [
  'kind' => 'perso', 'code' => 'Android', 'status' => 'done', 'size' => 's',
  'period' => ['2024', '2024'],
  'img' => 'assets/img/projets/app-bien-etre/illustration.webp',
  'ai' => true,
  'role' => ['Projet personnel', 'Personal project'],
  'title' => ['Application bien-être', 'Wellbeing app'],
  'summary' => [
    'Une appli Android no-code qui réunit méditation, journal et suivi d\'habitudes.',
    'A no-code Android app bringing together meditation, journaling and habit tracking.',
  ],
  'story' => [
    [
      'J\'ai conçu une application Android en no-code autour de trois usages : méditation guidée, journal et suivi d\'habitudes avec statistiques.',
      'J\'ai surtout soigné l\'interface, en Material Design, et les notifications quotidiennes, pour que l\'appli donne envie d\'y revenir.',
      'J\'ai fait passer l\'usage quotidien avant le nombre de fonctionnalités.',
    ],
    [
      'I designed a no-code Android app around three uses: guided meditation, a journal and habit tracking with statistics.',
      'I mostly polished the interface, in Material Design, and the daily notifications, so the app makes you want to come back.',
      'I put daily use ahead of the number of features.',
    ],
  ],
  'stack' => ['No-code', 'Android', 'UX', 'Material Design'],
  'links' => [],
  'gallery' => [
    ['src' => ['assets/img/projets/app-bien-etre/schema.webp', 'assets/img/projets/app-bien-etre/schema-en.webp'], 'cap' => [
      'Les trois usages de l\'application.',
      'The three uses of the app.',
    ]],
  ],
],

];

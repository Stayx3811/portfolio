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
    'Une sonde qui repère les appareils inconnus en croisant le réseau filaire et le Wi-Fi 2,4 GHz, sans agent sur les postes.',
    'A probe that spots unknown devices by cross-checking the wired network and 2.4 GHz Wi-Fi, with no agent on the machines.',
  ],
  'story' => [
    [
      'Pour protéger un réseau, il faut savoir ce qui est branché dessus à l\'instant T. Les outils d\'inventaire classiques ne voient que le parc déclaré, parce qu\'ils passent par un agent. Un appareil pirate n\'en a pas.',
      'AURA part de NetAlertX, qui voit les machines qui se connectent au réseau filaire, et y ajoute ce qu\'il ne fait pas : écouter le Wi-Fi avec une sonde Kismet sur Raspberry Pi, croiser les deux sources, cartographier le site et alerter.',
      'Quatre scénarios de démonstration guident le projet : un appareil inconnu qui se branche, une borne Wi-Fi sauvage retrouvée jusqu\'à son port de switch par SNMP, un partage de connexion qui sort sans pare-feu, et un switch non déclaré qui fait apparaître plusieurs adresses MAC derrière le même port.',
      'Je pilote l\'équipe et je développe le tableau de supervision : API FastAPI, base SQLite, topologie, chronologie, comptes et journal des connexions. Depuis la version 3.1, cinq échecs de connexion d\'affilée créent un incident pour les administrateurs.',
      'Mener quatre personnes sur un an m\'apprend autant que le code : découper en lots, tenir un journal des versions, tester avant de fusionner (plus de 200 tests automatisés à ce jour) et présenter le travail à un jury.',
    ],
    [
      'To protect a network, you need to know what is plugged into it right now. Classic inventory tools only see the declared fleet, because they rely on an agent. A rogue device has none.',
      'AURA builds on NetAlertX, which sees the machines joining the wired network, and adds what it lacks: listening to Wi-Fi with a Kismet probe on a Raspberry Pi, cross-checking both sources, mapping the site and raising alerts.',
      'Four demo scenarios drive the project: an unknown device plugging in, a rogue Wi-Fi access point traced back to its switch port over SNMP, a phone hotspot leaking traffic past the firewall, and an undeclared switch revealing several MAC addresses behind one port.',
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
  'summary' => ['Un domaine Active Directory réparti sur deux immeubles, avec DNS et DHCP redondants.', 'An Active Directory domain spread over two buildings, with redundant DNS and DHCP.'],
  'story' => [
    [
      'L\'entreprise fictive Kifaitoo occupe deux immeubles, Barnave et Alpes. J\'ai découpé l\'adressage en VLSM, un sous-réseau par service, et relié les deux sites par deux routeurs Windows avec des routes statiques.',
      'Deux contrôleurs de domaine Windows Server 2025 assurent l\'annuaire et le DNS. Le DHCP est réparti à 50/50 entre les deux serveurs : si l\'un tombe, l\'autre reprend tout le service. Les sites Active Directory orientent chaque poste vers le contrôleur de son immeuble.',
      'Les droits sur les dossiers suivent la méthode AGDLP, et chaque utilisateur ne voit que les dossiers auxquels il a accès. Deux stratégies de groupe limitent le panneau de configuration et la corbeille.',
      'Le durcissement ne faisait pas partie du sujet : le pare-feu Windows est désactivé sur les serveurs et les routeurs. En production, il faudrait n\'ouvrir que les ports utiles (DNS, DHCP, Kerberos, LDAP, SMB).',
    ],
    [
      'The fictional company Kifaitoo has two buildings, Barnave and Alpes. I split the address space with VLSM, one subnet per department, and linked the two sites with two Windows routers using static routes.',
      'Two Windows Server 2025 domain controllers run the directory and DNS. DHCP is load-balanced 50/50 between the two servers: if one goes down, the other takes over the whole service. Active Directory sites send each computer to the controller in its own building.',
      'Folder permissions follow the AGDLP method, and users only see the folders they can access. Two group policies restrict the Control Panel and the Recycle Bin.',
      'Hardening was outside the brief: Windows Firewall is off on the servers and routers. In production, only the required ports should be open (DNS, DHCP, Kerberos, LDAP, SMB).',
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
    'Quatre VM Debian sur XCP-ng : passerelle, WordPress, Nextcloud et serveur de sauvegarde.',
    'Four Debian VMs on XCP-ng: gateway, WordPress, Nextcloud and a backup server.',
  ],
  'story' => [
    [
      'J\'ai déployé quatre VM Debian sur le cloud XCP-ng de l\'IUT : une passerelle qui fait pare-feu et reverse proxy, un WordPress, un Nextcloud et un serveur de sauvegarde.',
      'La passerelle route entre le WAN et le réseau interne avec du NAT en nftables. J\'ai volontairement coupé l\'accès direct à Internet des VM internes et je les administre par rebond SSH avec clé.',
      'La configuration réseau sautait à chaque redémarrage à cause d\'un conflit entre ifupdown et NetworkManager. Depuis, je ne garde qu\'un seul gestionnaire réseau par machine.',
    ],
    [
      'I deployed four Debian VMs on the IUT\'s XCP-ng cloud: a gateway acting as firewall and reverse proxy, a WordPress, a Nextcloud and a backup server.',
      'The gateway routes between the WAN and the internal network with NAT via nftables. I deliberately cut the internal VMs off from direct Internet access and administer them through an SSH jump with a key.',
      'The network config broke on every reboot because of a conflict between ifupdown and NetworkManager. Since then, I keep a single network manager per machine.',
    ],
  ],
  'stack' => ['XCP-ng', 'Xen Orchestra', 'Debian', 'nftables', 'Nextcloud', 'WordPress'],
  'links' => [],
  'gallery' => [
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
    'Dix VM sur un seul Proxmox : un siège et une filiale reliés par un tunnel IPsec, Active Directory en Server Core, partages DFS et bastion d\'administration.',
    'Ten VMs on one Proxmox host: a head office and a branch linked by an IPsec tunnel, Active Directory on Server Core, DFS shares and an admin bastion.',
  ],
  'story' => [
    [
      'Le sujet demandait de construire le système d\'information d\'une entreprise fictive, ACME.inc, avec un siège et une filiale. Tout tient sur un seul hôte Proxmox 9.2, soit dix VM. Je l\'ai fait en binôme.',
      'Chaque site a son pfSense et ses VLAN. Les deux pare-feu sont reliés par un tunnel IPsec IKEv2 avec une interface VTI, et le filtrage se fait par interface. Les deux contrôleurs de domaine sont des Windows Server Core : pas de bureau, on les administre en PowerShell depuis un bastion, par WinRM.',
      'Les partages sont publiés dans un espace de noms DFS et répliqués entre les deux sites. Les droits suivent la méthode AGDLP. Nous les avons vérifiés avec quatre comptes de test, depuis un poste du siège et un poste de la filiale : chacun a exactement les accès prévus. S\'y ajoutent des GPO, LAPS pour le compte administrateur local, la signature SMB exigée, la collecte des journaux de sécurité, un job Veeam qui sauvegarde le serveur de fichiers et une synthèse de durcissement tirée des guides de l\'ANSSI.',
      'Plusieurs points ont coincé. Windows s\'était installé sur le mauvais disque, qu\'il a fallu agrandir puis repartitionner avec diskpart. La frappe automatisée dans la console noVNC perdait les majuscules en AZERTY, donc nous avons tapé les commandes à la main. Le bastion ne démarrait plus avant un correctif sur le CPU de la VM.',
      'État au 11 décembre, jour de la démonstration : les deux contrôleurs se répliquent et les partages sont joignables des deux côtés du tunnel. Trois points restent ouverts : la seconde racine DFS (le RPC dynamique est bloqué entre les sites), les outils RSAT sur le bastion faute d\'accès Internet, et les snapshots des VM. J\'ai écrit un plan de test machine par machine, avec le résultat attendu de chaque commande. Il nous a servi de fil pour la démonstration.',
    ],
    [
      'The brief was to build the information system of a fictional company, ACME.inc, with a head office and a branch. Everything runs on a single Proxmox 9.2 host, ten VMs in all. I did it as a pair.',
      'Each site has its own pfSense and VLANs. The two firewalls are linked by an IKEv2 IPsec tunnel with a VTI interface, and filtering is done per interface. Both domain controllers run Windows Server Core: no desktop, so we administer them in PowerShell from a bastion, over WinRM.',
      'The shares are published in a DFS namespace and replicated between the two sites. Permissions follow the AGDLP method. We checked them with four test accounts, from one workstation at the head office and one at the branch: each account has exactly the access it should. On top of that come GPOs, LAPS for the local administrator account, mandatory SMB signing, security log collection, a Veeam job backing up the file server and a hardening summary based on the ANSSI guides.',
      'Several things got in the way. Windows had installed itself on the wrong disk, which we had to grow and repartition with diskpart. Automated typing in the noVNC console dropped capitals on an AZERTY layout, so we typed the commands by hand. The bastion would not boot until we fixed the CPU setting of the VM.',
      'Status on 11 December, the day of the demo: the two controllers replicate and the shares are reachable from both sides of the tunnel. Three items are still open: the second DFS root (dynamic RPC is blocked between the sites), the RSAT tools on the bastion for lack of Internet access, and VM snapshots. I wrote a test plan machine by machine, with the expected result of each command. We followed it during the demo.',
    ],
  ],
  'stack' => ['Proxmox VE 9.2', 'pfSense', 'IPsec IKEv2', 'Windows Server Core', 'Active Directory', 'DFS', 'GPO', 'LAPS', 'WinRM', 'Veeam'],
  'links' => [],
  'gallery' => [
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
    'Quatre TP sur des VM Debian : GRUB, volume chiffré LUKS, SSH, pare-feu nftables, port knocking, PKI et AppArmor.',
    'Four labs on Debian VMs: GRUB, a LUKS-encrypted volume, SSH, an nftables firewall, port knocking, a PKI and AppArmor.',
  ],
  'story' => [
    [
      'Quatre séances sur le même principe : partir de serveurs Debian installés par défaut et fermer les portes une par une. Tout tourne dans VirtualBox, avec un reverse proxy, un serveur web, un serveur de sauvegarde et un bastion.',
      'D\'abord le démarrage et le disque : un mot de passe sur GRUB, des volumes LVM, puis /var déplacé sur un volume chiffré avec LUKS. Ensuite les comptes : politique de mots de passe, sudo délégué, SFTP enfermé dans un chroot, limites de ressources et second facteur TOTP sur SSH.',
      'Côté réseau, le pare-feu nftables jette sans répondre ce qui vient de l\'extérieur. Les ports SSH restent fermés et ne s\'ouvrent qu\'après une séquence de port knocking. J\'ai ensuite retrouvé cette séquence dans une capture tcpdump : elle circule en clair. Le port knocking cache le service, il ne l\'authentifie pas, donc la clé SSH reste obligatoire derrière.',
      'La dernière séance centralise les journaux avec rsyslog, monte une PKI OpenSSL à deux niveaux avec révocation, et confine Apache avec AppArmor. Le profil Apache prévu par le sujet n\'existait pas sur ma Debian. Je l\'ai écrit à la main.',
      'L\'authentification SSH par hôte m\'a bloqué sur trois détails : des permissions de fichier, un fichier absent sur une des cibles, et l\'adresse IP à déclarer en plus du nom quand la résolution DNS est coupée. J\'ai noté chaque piège dans une fiche, avec la commande qui le règle.',
    ],
    [
      'Four sessions on the same principle: start from Debian servers installed with defaults and close the doors one by one. Everything runs in VirtualBox, with a reverse proxy, a web server, a backup server and a bastion.',
      'First the boot process and the disk: a password on GRUB, LVM volumes, then /var moved onto a volume encrypted with LUKS. Then the accounts: a password policy, delegated sudo, SFTP locked in a chroot, resource limits and a TOTP second factor on SSH.',
      'On the network side, the nftables firewall silently drops whatever comes from outside. The SSH ports stay closed and only open after a port-knocking sequence. I then found that sequence again in a tcpdump capture: it travels in clear text. Port knocking hides the service, it does not authenticate it, so the SSH key stays mandatory behind it.',
      'The last session centralises logs with rsyslog, builds a two-level OpenSSL PKI with revocation, and confines Apache with AppArmor. The Apache profile the brief expected did not exist on my Debian. I wrote it by hand.',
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
    'Des hôtes Linux et Windows suivis par Nagios et l\'agent NCPA, puis un switch Cisco suivi en SNMP avec une alerte sur trap.',
    'Linux and Windows hosts monitored by Nagios and the NCPA agent, then a Cisco switch monitored over SNMP with a trap-based alert.',
  ],
  'story' => [
    [
      'Premier TP : un Nagios Core sur Debian 13 doit surveiller un client Linux, un client Windows, la passerelle, le DNS et le DHCP de la salle. Le modèle d\'hôte fourni était incomplet. Les hôtes restaient gris tant que je n\'avais pas ajouté la commande de test.',
      'Le DNS et le DHCP sont testés par leur service, pas par un ping. La commande check_dns n\'existait pas, je l\'ai déclarée. Le client Windows bloquait le ping : son état passe par l\'agent NCPA, qui remonte aussi le CPU, la mémoire et le disque. Au final, Nagios suit 8 hôtes et 15 services, avec une carte du réseau.',
      'Second TP : Centreon et un switch Cisco 2960 interrogé en SNMP v2c, avec un service par interface. J\'ai ajouté une supervision passive. Quand quelqu\'un interroge le switch avec une mauvaise communauté, il envoie un trap, le service passe en critique et le journal donne l\'adresse de l\'émetteur.',
      'Deux pannes m\'ont pris du temps. La VM Centreon n\'obtenait plus d\'adresse une fois branchée derrière le switch : je l\'ai passée en IP fixe. Les contrôles ne s\'exécutaient plus après un décalage d\'horloge d\'une heure : il a fallu relancer les services.',
      'Dans Wireshark, la communauté SNMP v2c se lit en clair. En production, il faut SNMPv3 avec authentification et chiffrement, et une liste des adresses autorisées. Le tableau de bord et les notifications par mail étaient optionnels, je ne les ai pas faits.',
    ],
    [
      'First lab: a Nagios Core on Debian 13 has to watch a Linux client, a Windows client, the gateway, and the room\'s DNS and DHCP. The host template we were given was incomplete. Hosts stayed grey until I added the check command.',
      'DNS and DHCP are tested through their service, not with a ping. The check_dns command did not exist, so I declared it. The Windows client blocked ping: its state goes through the NCPA agent, which also reports CPU, memory and disk. In the end, Nagios monitors 8 hosts and 15 services, with a network map.',
      'Second lab: Centreon and a Cisco 2960 switch polled over SNMP v2c, one service per interface. I added passive monitoring. When someone queries the switch with a wrong community, it sends a trap, the service goes critical and the log gives the sender\'s address.',
      'Two faults cost me time. The Centreon VM no longer got an address once plugged in behind the switch: I gave it a static IP. Checks stopped running after the clock drifted by an hour: the services had to be restarted.',
      'In Wireshark, the SNMP v2c community is readable in clear text. In production you need SNMPv3 with authentication and encryption, plus a list of allowed addresses. The dashboard and mail notifications were optional, and I did not do them.',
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
    'Reconnaissance, énumération et cassage de mot de passe SIP sur un FreePBX de TP, puis durcissement et re-test. Le tout sur un réseau isolé.',
    'Reconnaissance, enumeration and SIP password cracking against a lab FreePBX, then hardening and a re-test. All on an isolated network.',
  ],
  'story' => [
    [
      'Le TP nous place en auditeurs : une entreprise fictive fait tester son FreePBX 17. Tout se passe en environnement de TP isolé, sans sortie vers Internet, avec une VM attaquante et une VM cible. Nous avions monté ce FreePBX au TP précédent : postes, messagerie, standard automatique et chiffrement SRTP.',
      'La reconnaissance trouve le serveur en quelques secondes, version comprise, à cause de l\'en-tête User-Agent. L\'énumération des postes ne donne rien. Asterisk 22 n\'utilise plus que PJSIP, qui répond la même chose pour un poste existant ou inconnu. Le sujet visait l\'ancien chan_sip, donc nous avons documenté pourquoi l\'attaque échoue.',
      'Les mots de passe par défaut étaient solides et fail2ban tournait déjà. Pour la démonstration, nous avons affaibli volontairement un compte de test. Son secret à quatre chiffres tombe tout de suite, et un mot du dictionnaire tombe à la première tentative. Avec ce compte, un softphone s\'enregistre et appelle un autre poste. Le secret aléatoire de 32 caractères, lui, a résisté à nos trois techniques.',
      'Côté défense : secrets forts partout, appels anonymes désactivés, fail2ban réactivé. Nous ne nous attendions pas à ce qu\'arrêter la prison fail2ban la supprime : il a fallu redémarrer tout le service pour la retrouver. Au re-test, notre adresse est bannie dès la première tentative.',
      'Changer le port SIP ne protège presque pas : un scan sur plusieurs ports prend quelques secondes de plus. Nous n\'avons pas lancé svcrash, qui vise le scanner d\'un tiers. Sans mandat, cela relève de l\'article 323-1 du Code pénal.',
    ],
    [
      'The lab puts us in the auditor\'s seat: a fictional company has its FreePBX 17 tested. Everything happens in an isolated lab environment with no route to the Internet, one attacking VM and one target VM. We had built that FreePBX in the previous lab: extensions, voicemail, an IVR and SRTP encryption.',
      'Reconnaissance finds the server in seconds, version included, because of the User-Agent header. Extension enumeration returns nothing. Asterisk 22 only uses PJSIP, which answers the same way for an existing extension and an unknown one. The brief targeted the old chan_sip, so we documented why the attack fails.',
      'The default passwords were strong and fail2ban was already running. For the demonstration, we deliberately weakened one test account. Its four-digit secret falls at once, and a dictionary word falls on the first attempt. With that account, a softphone registers and calls another extension. The random 32-character secret held against all three of our techniques.',
      'On the defence side: strong secrets everywhere, anonymous calls disabled, fail2ban back on. We did not expect stopping the fail2ban jail to delete it: we had to restart the whole service to get it back. On the re-test, our address is banned on the first attempt.',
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
    'Des scripts Bash qui créent et suppriment, pour un client, deux environnements de trois VM configurées par cloud-init.',
    'Bash scripts that create and delete, for one client, two environments of three VMs configured by cloud-init.',
  ],
  'story' => [
    [
      'La consigne : déployer sur l\'OpenStack de l\'IUT l\'infrastructure d\'un client en une commande, et pouvoir la supprimer aussi proprement. Il y a deux environnements indépendants, test et prod. Chacun a un proxy, un serveur web et une base de données sous Debian 13.',
      'Chaque environnement a son réseau privé et son routeur. Les groupes de sécurité appliquent le moindre privilège : seul le proxy est joignable de l\'extérieur, le web n\'accepte que le proxy, et la base n\'accepte PostgreSQL que depuis le web. cloud-init installe les paquets et crée trois utilisateurs, dont les droits sudo changent selon la machine et l\'environnement.',
      'Ma part : la validation des arguments et de la configuration, le nommage des ressources, le réseau, les groupes de sécurité, les modèles cloud-init et l\'orchestration des deux scripts. J\'ai aussi géré le dépôt et les fusions.',
      'Le script refuse de démarrer si les clés SSH ne sont pas renseignées ou si l\'environnement existe déjà. La suppression peut être relancée sans erreur. Nous avons tout rejoué depuis un clone propre du dépôt. Nous avons utilisé Claude pour écrire et relire une partie du code, et le README le dit.',
      'Les services sont installés, pas configurés : PostgreSQL n\'écoute que sur localhost et nginx affiche sa page par défaut. C\'est écrit dans les limites du README. Dans le même module, j\'ai déployé une VM Azure de trois façons : par le portail, en ligne de commande et avec un modèle Bicep.',
    ],
    [
      'The brief: deploy a client\'s infrastructure on the IUT\'s OpenStack with one command, and be able to delete it just as cleanly. There are two independent environments, test and prod. Each has a proxy, a web server and a database on Debian 13.',
      'Each environment has its own private network and router. Security groups apply least privilege: only the proxy is reachable from outside, the web server only accepts the proxy, and the database only accepts PostgreSQL from the web server. cloud-init installs the packages and creates three users whose sudo rights change with the machine and the environment.',
      'My share: argument and configuration validation, resource naming, the network, the security groups, the cloud-init templates and the orchestration of both scripts. I also managed the repository and the merges.',
      'The script refuses to start if the SSH keys are not filled in or if the environment already exists. Deletion can be run again without error. We replayed everything from a clean clone of the repository. We used Claude to write and review part of the code, and the README says so.',
      'The services are installed, not configured: PostgreSQL only listens on localhost and nginx shows its default page. That is written in the README\'s limits. In the same module, I deployed an Azure VM three ways: through the portal, from the command line and with a Bicep template.',
    ],
  ],
  'stack' => ['OpenStack', 'Bash', 'cloud-init', 'Debian 13', 'nginx', 'PostgreSQL', 'Git', 'Azure CLI', 'Bicep'],
  'links' => [],
  'gallery' => [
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
      'Le protocole ne change pas : un flux TCP de 30 secondes avec iperf, et à chaque point le signal, le rapport signal sur bruit et la modulation négociée. À 1 m en 5 GHz, la Cisco donne environ 70 Mb/s pour 144 Mb/s négociés. Le débit utile tourne autour de la moitié du débit affiché.',
      'Une cloison en placo coûte 9 à 12 dB. Deux clients qui émettent en même temps se partagent le débit, ils ne l\'additionnent pas. Passer de 20 à 40 MHz double le débit négocié, mais nous n\'avons gagné que 28 % en pratique.',
      'Sur l\'UniFi, aucune commande à taper : le contrôleur adopte la borne et lui envoie sa configuration. Notre client négociait jusqu\'à 866 Mb/s en 80 MHz, et nous n\'avons jamais mesuré plus de 35 Mb/s. La limite était ailleurs que dans le lien radio. Nous ne l\'avons pas identifiée.',
      'Dans le compte rendu, nous listons les défauts de nos mesures : un serveur différent d\'une séance à l\'autre, une seule mesure par point, et un relevé des réseaux voisins fait trop tard alors que 31 réseaux occupaient la salle. Si je refaisais le TP, je commencerais par ce relevé pour choisir un canal libre.',
    ],
    [
      'Three sessions to measure what makes Wi-Fi throughput vary. First an autonomous Cisco Aironet 1142, configured from the command line over the console port. Then a Ubiquiti UniFi AC Pro, driven by a controller installed on my ThinkPad.',
      'The protocol stays the same: one 30-second TCP stream with iperf, and at each point the signal, the signal-to-noise ratio and the negotiated modulation. At 1 m on 5 GHz, the Cisco gives about 70 Mb/s for a negotiated 144 Mb/s. Useful throughput sits around half the displayed rate.',
      'A plasterboard partition costs 9 to 12 dB. Two clients transmitting at once share the throughput, they do not add it up. Going from 20 to 40 MHz doubles the negotiated rate, but we only gained 28% in practice.',
      'On the UniFi there is no command to type: the controller adopts the access point and pushes its configuration. Our client negotiated up to 866 Mb/s at 80 MHz, and we never measured more than 35 Mb/s. The limit was somewhere other than the radio link. We did not identify it.',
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
    'Un PBX Yeastar monté en laboratoire et raccordé à un trunk SIP opérateur, avec des appels validés dans les deux sens.',
    'A Yeastar PBX set up in a lab and connected to a carrier SIP trunk, with calls validated in both directions.',
  ],
  'story' => [
    [
      'AMGCOM, où je suis en alternance, installe de la téléphonie et des accès Internet. L\'entreprise déploie déjà une solution de PBX et veut savoir si Yeastar peut compléter son offre. Je dois monter un PBX de test et aller jusqu\'aux appels réels.',
      'J\'ai installé Yeastar P-Series Software Edition dans une VM VMware. Le PBX arrive avec une adresse fixe qui ne correspondait pas au réseau du bureau. J\'ai aligné le réseau NAT de VMware sur son plan d\'adressage au lieu de toucher au réseau de l\'entreprise.',
      'Une fois la licence d\'essai activée, j\'ai créé les extensions et enregistré un softphone, pour tester sans toucher aux postes en service. Le trunk SIP de l\'opérateur ne s\'enregistrait pas : à la première sauvegarde, le champ du serveur avait gardé une ancienne valeur. Il faut aussi déclarer l\'adresse publique du site chez l\'opérateur. Sinon le trunk s\'enregistre, mais les appels sortants ne passent pas.',
      'Les appels entrants et sortants fonctionnent, malgré le NAT. Il reste à vérifier l\'audio sur un appel long, à tester le standard automatique, la file d\'attente et la messagerie, puis à rédiger la comparaison avec la solution en place. Ce travail sert de base à mon mémoire d\'alternance.',
    ],
    [
      'AMGCOM, where I do my work-study, installs telephony and Internet access. The company already deploys one PBX solution and wants to know whether Yeastar can round out its offer. My job is to set up a test PBX and go as far as real calls.',
      'I installed Yeastar P-Series Software Edition in a VMware VM. The PBX ships with a static address that did not match the office network. I aligned VMware\'s NAT network with its addressing plan instead of touching the company network.',
      'Once the trial licence was activated, I created the extensions and registered a softphone, so I could test without touching phones in service. The carrier\'s SIP trunk would not register: on the first save, the server field had kept an old value. The site\'s public address also has to be declared with the carrier. Otherwise the trunk registers, but outbound calls do not go through.',
      'Inbound and outbound calls work, despite the NAT. What remains is checking audio on a long call, testing the IVR, the queue and voicemail, then writing the comparison with the solution in place. This work is the basis of my work-study dissertation.',
    ],
  ],
  'stack' => ['Yeastar P-Series', 'VMware Workstation', 'SIP', 'NAT', 'MicroSIP', 'VoIP'],
  'links' => [],
  'gallery' => [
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
    'Cluster de pare-feu redondant, cinq DMZ, WAF, PKI et SIEM sur une infrastructure e-commerce.',
    'Redundant firewall cluster, five DMZs, WAF, PKI and SIEM on an e-commerce infrastructure.',
  ],
  'story' => [
    [
      'À trois, nous avons monté huit VM pour sécuriser l\'infrastructure web d\'un vendeur de pneus.',
      'L\'ensemble comprend deux pare-feu OPNsense en cluster avec bascule automatique, cinq DMZ séparées, un WAF ModSecurity avec les règles OWASP devant les serveurs web, une PKI pour les certificats clients et un Active Directory en LDAPS. Toute l\'administration passe par un bastion à double authentification.',
      'J\'ai centralisé la supervision sous Wazuh pour corréler les logs des pare-feu, du WAF et du SFTP et surveiller l\'intégrité des fichiers.',
      'J\'y ai appris à concevoir une défense en couches avant de choisir les outils.',
    ],
    [
      'In a team of three, we built eight VMs to harden a tyre seller\'s web infrastructure.',
      'The setup has two OPNsense firewalls in a cluster with automatic failover, five separated DMZs, a ModSecurity WAF running the OWASP rules in front of the web servers, a PKI for client certificates and an Active Directory over LDAPS. All administration goes through a bastion with two-factor authentication.',
      'I centralised monitoring under Wazuh to correlate the firewall, WAF and SFTP logs and watch file integrity.',
      'It taught me to design a layered defence before choosing the tools.',
    ],
  ],
  'stack' => ['OPNsense', 'CARP', 'ModSecurity', 'Wazuh', 'PKI', 'Active Directory'],
  'links' => [],
  'gallery' => [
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
  'role' => ['Projet individuel', 'Solo project'],
  'title' => ['Réseau sécurisé multi-sites', 'Secure multi-site network'],
  'summary' => [
    'Siège et boutiques en VPN IPsec, accès nomade à double authentification, navigation filtrée.',
    'Head office and shops over IPsec VPN, two-factor remote access, filtered browsing.',
  ],
  'story' => [
    [
      'J\'ai relié un siège à ses boutiques par VPN, pour une enseigne qui compte en ouvrir 90.',
      'Le siège tourne sous OPNsense et les boutiques sous pfSense, reliés par des tunnels IPsec chiffrés en AES-256, avec un accès nomade en OpenVPN à double authentification et une navigation filtrée par un proxy Squid.',
      'Les tunnels refusaient de monter entre OPNsense et pfSense. En lisant les logs, j\'ai vu que les deux n\'utilisaient pas le même format d\'identifiant. J\'ai réglé le problème en forçant l\'ID par adresse IP.',
      'Depuis, je commence le diagnostic d\'un VPN par ses journaux.',
    ],
    [
      'I connected a head office to its shops over VPN, for a chain planning to open 90 of them.',
      'The head office runs on OPNsense and the shops on pfSense, linked by AES-256 IPsec tunnels, with OpenVPN roaming access behind two-factor authentication and browsing filtered through a Squid proxy.',
      'The tunnels refused to come up between OPNsense and pfSense. Reading the logs, I saw the two were not using the same identifier format. I fixed it by forcing the peer ID by IP address.',
      'Since then, I start diagnosing a VPN from its logs.',
    ],
  ],
  'stack' => ['OPNsense', 'pfSense', 'IPsec IKEv2', 'OpenVPN', 'Squid', 'syslog-ng'],
  'links' => [],
  'gallery' => [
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
    'Capture, décodage et réémission d\'une trame 433 MHz en radio logicielle.',
    'Capturing, decoding and replaying a 433 MHz frame with software-defined radio.',
  ],
  'story' => [
    [
      'En binôme, sur deux modules SDR ADALM-Pluto, j\'ai capturé le signal d\'une télécommande 433 MHz pour le décoder puis le réémettre.',
      'Après la capture, nous avons démodulé la trame sous Universal Radio Hacker pour retrouver sa structure (préambule, adresse et commande) avant de la réémettre depuis GNU Radio.',
      'L\'émission n\'a fonctionné qu\'une fois le protocole EV1527 du composant respecté : la LED du récepteur s\'est allumée. Un code fixe peut donc être rejoué à volonté.',
    ],
    [
      'In a pair, on two ADALM-Pluto SDR modules, I captured a 433 MHz remote\'s signal to decode it and then replay it.',
      'After the capture, we demodulated the frame in Universal Radio Hacker to recover its structure (preamble, address and command) before replaying it from GNU Radio.',
      'Transmission only worked once we followed the component\'s EV1527 protocol: the receiver\'s LED lit up. A fixed code can therefore be replayed at will.',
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
  'img' => 'assets/img/uni/boite-lettres.jpg',
  'role' => ['Projet d\'équipe', 'Team project'],
  'title' => ['Boîte aux lettres connectée', 'Connected letterbox'],
  'summary' => [
    'Objet Arduino, serveur Java et client graphique reliés par un protocole applicatif maison.',
    'An Arduino device, a Java server and a desktop client tied by a hand-written protocol.',
  ],
  'story' => [
    [
      'J\'ai conçu une boîte aux lettres qui prévient dès que le courrier arrive.',
      'Un Arduino Mega porte les capteurs d\'ouverture et de présence de courrier ainsi qu\'un verrou sur servomoteur, et envoie un message par la liaison série. Un serveur Java le reçoit, l\'enregistre et met à jour l\'état ; un client Java Swing affiche tout en direct et commande le verrou à distance.',
      'L\'essentiel du travail portait sur le protocole applicatif, du format des trames à la gestion des erreurs, et sur sa modélisation UML. J\'y ai appris à concevoir un protocole avant de le coder.',
    ],
    [
      'I designed a letterbox that warns you the moment the mail arrives.',
      'An Arduino Mega carries the opening and mail-present sensors along with a servo lock, and sends a message over the serial link. A Java server receives it, records it and updates the state; a Java Swing client shows everything live and locks the box remotely.',
      'Most of the work went into the application protocol, from frame format to error handling, and its UML modelling. I learned to design a protocol before coding it.',
    ],
  ],
  'stack' => ['Arduino Mega', 'Java', 'Swing', 'UML', ['Liaison série', 'Serial link']],
  'links' => [],
  'gallery' => [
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
    'Reconnaissance, cartographie des services et force brute en environnement isolé.',
    'Reconnaissance, service mapping and brute force in an isolated lab.',
  ],
  'story' => [
    [
      'J\'ai découvert le pentesting sous Kali Linux, dans un environnement de test isolé.',
      'Tout était centré sur la méthode : cadrer la cible, mener la reconnaissance, cartographier les services exposés, puis tester un accès par force brute.',
      'Je l\'ai mené en parallèle des SAÉ défensives et j\'ai retrouvé les traces de mes propres attaques dans les alertes du SIEM. Avoir mené l\'attaque moi-même m\'aide quand je passe côté défense.',
    ],
    [
      'I discovered pentesting on Kali Linux, in an isolated test environment.',
      'Everything centred on method: scoping the target, running reconnaissance, mapping the exposed services, then testing a brute-force access.',
      'I did it alongside the defensive SAÉ projects and found traces of my own attacks in the SIEM alerts. Having run the attack myself helps when I move to the defence side.',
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
  'img' => 'assets/img/uni/playlists.jpg',
  'role' => ['Projet individuel', 'Solo project'],
  'title' => ['Gestionnaire de playlists', 'Playlist manager'],
  'summary' => [
    'Application Python en ligne de commande sur base MySQL, alimentée par import CSV.',
    'A Python command-line application on MySQL, populated from a CSV import.',
  ],
  'story' => [
    [
      'J\'ai développé une application Python en ligne de commande pour gérer un catalogue de morceaux et composer des playlists sur une base MySQL.',
      'J\'ai d\'abord modélisé le schéma relationnel, puis écrit un script qui crée la base, les tables et importe le catalogue depuis un CSV, le tout rejouable en une commande sur une machine vierge.',
      'J\'en garde deux réflexes : séparer l\'accès aux données de l\'interface, et écrire une doc d\'installation assez claire pour que quelqu\'un refasse le montage sans moi.',
    ],
    [
      'I built a Python command-line application to manage a track catalogue and build playlists on a MySQL database.',
      'I first modelled the relational schema, then wrote a script that creates the database and tables and imports the catalogue from a CSV, all replayable in one command on a blank machine.',
      'I keep two reflexes from it: separate data access from the interface, and write install docs clear enough for someone to rebuild it without me.',
    ],
  ],
  'stack' => ['Python', 'MySQL', 'PyMySQL', 'CSV'],
  'links' => [],
  'gallery' => [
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
    'Relevés de puissance, bilan de liaison et modélisation de la couverture radio de l\'IUT.',
    'Power readings, link budget and modelling of the radio coverage across the IUT.',
  ],
  'story' => [
    [
      'J\'ai mesuré des liaisons sur le terrain, en radio et en filaire.',
      'Côté radio, j\'ai retrouvé trois points d\'accès cachés, relevé la puissance du signal en dBm à travers différents obstacles, puis modélisé la couverture sous UniFi Design Center à partir des plans des bâtiments.',
      'Mes mesures correspondaient au calcul théorique à 5 GHz, sauf dans une salle où les interférences faussaient le modèle. J\'en retiens qu\'une simulation se vérifie sur le terrain. Côté filaire, j\'ai lu une liaison RS232 bit à bit à l\'oscilloscope.',
    ],
    [
      'I measured real links, both radio and wired.',
      'On the radio side, I found three hidden access points, measured signal strength in dBm through various obstacles, then modelled the coverage in UniFi Design Center from the building plans.',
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
    'Segmentation VLAN, routage 802.1Q et documentation de reprise après incident.',
    'VLAN segmentation, 802.1Q routing and a disaster-recovery runbook.',
  ],
  'story' => [
    [
      'J\'ai construit le réseau complet d\'une PME fictive de dix postes sous Cisco Packet Tracer.',
      'Il compte quatre VLAN, un par service, avec un plan d\'adressage dimensionné service par service, du routage inter-VLAN en 802.1Q et du PortFast sur les ports d\'accès.',
      'Le livrable comprend un document de reprise après crash : une procédure pas à pas, commandes comprises. Ce type de document m\'a été redemandé sur presque tous les projets suivants.',
    ],
    [
      'I built the full network of a fictional ten-workstation SME in Cisco Packet Tracer.',
      'It has four VLANs, one per department, with an addressing plan sized department by department, inter-VLAN routing over 802.1Q and PortFast on the access ports.',
      'The deliverable includes a crash recovery document: a step-by-step procedure, commands included. Almost every project since has asked for the same kind of document.',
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
      'Le serveur est sous Debian 13. UFW refuse tout le trafic entrant sauf l\'interface Tailscale, plus un accès SSH de secours depuis le réseau local. Aucun service n\'est exposé sur Internet.',
      'Ollama ne charge qu\'un modèle à la fois et le décharge après cinq minutes, sinon la mémoire sature. J\'ai mesuré quatre modèles quantifiés en Q4. Un modèle de 3 milliards de paramètres génère 7,5 à 7,9 tokens par seconde, un 7 milliards tombe à 3,5. Open WebUI sert d\'interface, et Kiwix sert Wikipédia en français hors ligne, un fichier de 55 Go.',
      'Plusieurs choses ont coincé. Le téléchargement des modèles échouait à cause d\'adresses NAT64 qu\'Ollama refuse : je suis passé par un téléchargement direct, avec vérification du sha256. La génération d\'images sur CPU prenait 24 secondes par image pour un résultat insuffisant, je l\'ai désinstallée. Un outil d\'OSINT en conteneur a cessé de répondre quand son fournisseur d\'IA distant a fermé. Je l\'ai rebranché sur l\'Ollama local, avec une règle de pare-feu limitée au sous-réseau Docker.',
      'Un tableau de bord Flask affiche l\'état de chaque service et un historique de la mémoire, du CPU et du disque. Les outils de test d\'intrusion du labo ne démarrent jamais seuls : je les lance à la main, sur mes propres machines. Avec 8 Go, chaque service ajouté est un arbitrage. Je note donc chaque changement avec la commande qui l\'annule.',
    ],
    [
      'The starting point is a Dell Optiplex 7040: a Core i5-6500, 8 GB of RAM on a single stick, a 256 GB SSD and no graphics card. I wanted to know what local AI can run on a machine like that.',
      'The server runs Debian 13. UFW denies all inbound traffic except the Tailscale interface, plus a fallback SSH access from the local network. No service is exposed to the Internet.',
      'Ollama loads one model at a time and unloads it after five minutes, otherwise memory fills up. I benchmarked four Q4-quantised models. A 3-billion-parameter model generates 7.5 to 7.9 tokens per second, a 7-billion one drops to 3.5. Open WebUI is the interface, and Kiwix serves French Wikipedia offline, a 55 GB file.',
      'Several things got in the way. Model downloads failed because of NAT64 addresses that Ollama rejects: I switched to a direct download with a sha256 check. Image generation on CPU took 24 seconds per image for a result that was not good enough, so I uninstalled it. A containerised OSINT tool stopped answering when its remote AI provider shut down. I rewired it to the local Ollama, with a firewall rule limited to the Docker subnet.',
      'A Flask dashboard shows the state of each service and a history of memory, CPU and disk. The lab\'s penetration-testing tools never start on their own: I launch them by hand, against my own machines. With 8 GB, every added service is a trade-off. So I log each change with the command that undoes it.',
    ],
  ],
  'stack' => ['Dell Optiplex 7040', 'Debian 13', 'Tailscale', 'UFW', 'Ollama', 'Open WebUI', 'Kiwix', 'Docker', 'Flask'],
  'links' => [],
  'gallery' => [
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
      'Je cherchais du matériel d\'occasion sans passer mes soirées sur les sites d\'annonces. Avant d\'écrire une ligne, j\'ai testé chaque plateforme en direct. L\'ancienne API de Vinted renvoyait une erreur 404, ce qui casse la plupart des projets existants. Leboncoin répond par un captcha dès la première requête.',
      'J\'ai donc écrit le bot au lieu d\'en reprendre un. Vinted passe par son API interne, eBay par son API officielle. Pour Leboncoin, je ne contourne rien : le bot lit par IMAP les alertes mail officielles de la plateforme.',
      'Les projets existants alertent sur des mots-clés. Je voulais un jugement sur le prix. Le score compare l\'annonce à la médiane des annonces du même modèle déjà vues, après normalisation des titres. Au-delà de 60 % de décote, le score baisse : une annonce trop belle est plus souvent une arnaque qu\'une affaire. La note du vendeur, la description, les photos et la fraîcheur comptent aussi.',
      'Le bot tourne en service systemd sur mon VPS. Il a trois canaux et trois seuils : Discord à partir de 55, une notification iPhone par ntfy à partir de 70, un mail à partir de 85. Il alerte, il n\'achète rien.',
      'Les limites sont écrites dans le README. L\'API de Vinted peut changer sans prévenir, donc le bot journalise l\'erreur au lieu de renvoyer une liste vide. Les listes de mots-clés ratent une simple faute de frappe : pendant les tests, une annonce de matériel verrouillé est passée au travers pour une lettre en trop.',
    ],
    [
      'I was looking for second-hand hardware without spending my evenings on listing sites. Before writing a line, I tested each platform live. Vinted\'s old API returned a 404, which breaks most existing projects. Leboncoin answers with a captcha on the very first request.',
      'So I wrote the bot instead of reusing one. Vinted goes through its internal API, eBay through its official API. For Leboncoin, I bypass nothing: the bot reads the platform\'s official mail alerts over IMAP.',
      'Existing projects alert on keywords. I wanted a judgement on the price. The score compares the listing with the median of listings of the same model already seen, after normalising the titles. Past a 60% discount, the score goes down: a listing that looks too good is more often a scam than a bargain. The seller\'s rating, the description, the photos and freshness count too.',
      'The bot runs as a systemd service on my VPS. It has three channels and three thresholds: Discord from 55, an iPhone notification through ntfy from 70, a mail from 85. It alerts, it buys nothing.',
      'The limits are written in the README. Vinted\'s API can change without notice, so the bot logs the error instead of returning an empty list. Keyword lists miss a simple typo: during testing, a listing for locked hardware slipped through because of one extra letter.',
    ],
  ],
  'stack' => ['Python', 'eBay Browse API', 'IMAP', 'Discord', 'ntfy', 'systemd', 'YAML'],
  'links' => [],
  'gallery' => [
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
  'title' => ['Android TV : debloat réversible et launcher modifié', 'Android TV: reversible debloat and a modified launcher'],
  'summary' => [
    'Une TV Android 11 débarrassée de sa publicité par ADB, sans root, avec un launcher open source que j\'ai étendu en Java.',
    'An Android 11 TV cleared of its ads over ADB, without root, with an open-source launcher I extended in Java.',
  ],
  'story' => [
    [
      'La TV familiale, une Continental Edison 4K sous Android 11, affichait de la publicité et des recommandations dès l\'accueil. Mes contraintes : pas de root, rien de flashé, tout annulable, et ne rien casser de ce que la famille utilise.',
      'Je suis parti de CleanYourTV, un projet open source sous licence MIT qui pilote la TV en ADB par le Wi-Fi. Le code de base n\'est pas de moi. Les paquets sont désactivés, jamais désinstallés : huit au total, avec une sauvegarde avant la première modification et un script de restauration.',
      'Un incident m\'a arrêté. L\'écran d\'accueil retombait sur une activité de récupération et le script annulait tout. La cause : le réseau Wi-Fi enregistré appartenait au paquet que je voulais désactiver. Le couper aurait coupé le Wi-Fi, donc ADB. J\'ai fait oublier puis ressaisir le réseau pour qu\'il change de propriétaire, vérifié avec dumpsys, puis repris.',
      'Mes ajouts au launcher, en Java : une galerie de fonds d\'écran avec aperçu, une couleur de texte qui suit la luminosité du fond, et un lecteur de vidéo en boucle. Le launcher ne demande aucune permission réseau et l\'APK reste sous 640 Ko. Pour le partage d\'écran depuis Windows, j\'ai lu les dépôts et les permissions de chaque candidat, puis écarté ceux qui n\'étaient pas éprouvés.',
      'À la fin, le débogage est coupé et un script confirme que le port 5555 est fermé. Un ADB laissé ouvert sur le réseau aurait annulé tout le reste.',
    ],
    [
      'The family TV, a Continental Edison 4K on Android 11, showed ads and recommendations right on the home screen. My constraints: no root, nothing flashed, everything reversible, and nothing broken that the family uses.',
      'I started from CleanYourTV, an open-source project under the MIT licence that drives the TV over ADB on Wi-Fi. The base code is not mine. Packages are disabled, never uninstalled: eight in total, with a backup before the first change and a restore script.',
      'One incident stopped me. The home screen kept falling back to a recovery activity and the script rolled everything back. The cause: the saved Wi-Fi network belonged to the package I wanted to disable. Cutting it would have cut Wi-Fi, and so ADB. I had the TV forget the network and entered it again so it changed owner, checked with dumpsys, then carried on.',
      'My additions to the launcher, in Java: a wallpaper gallery with preview, a text colour that follows the brightness of the background, and a looping video player. The launcher asks for no network permission and the APK stays under 640 KB. For screen sharing from Windows, I read the repositories and permissions of each candidate, then ruled out the ones that were not proven.',
      'At the end, debugging is switched off and a script confirms that port 5555 is closed. An ADB left open on the network would have undone everything else.',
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
    'Audit réseau et démontage d\'un boîtier Android qui m\'appartient : un partage Samba ouvert en écriture, et un reflash Linux en attente d\'un accès UART.',
    'Network audit and teardown of an Android box I own: a Samba share open for writing, and a Linux reflash waiting on UART access.',
  ],
  'story' => [
    [
      'Un boîtier IPTV dont l\'abonnement a expiré traînait à la maison. Il démarre et rejoint le Wi-Fi, mais son application ne joint plus son portail. C\'est du matériel personnel, testé sur mon propre réseau. J\'en ai fait un support d\'exercice.',
      'Un scan nmap complet ne montre que deux ports ouverts, ceux du partage de fichiers. Derrière, un Samba 3.5.11 de 2011 qui ne parle que SMBv1, sans signature, avec un accès invité. J\'ai créé un dossier sur le stockage sans m\'authentifier. N\'importe quel appareil du réseau local peut donc y lire et y écrire.',
      'J\'ai tenté d\'installer une application en déposant un APK par ce partage. Le fichier arrive, mais le firmware n\'offre aucun moyen de l\'installer : pas d\'ADB, pas d\'options développeur. J\'ai donc ouvert le boîtier. Le processeur est un HiSilicon Hi3798M V100, avec une eMMC de 4 Go.',
      'Installer Linux dessus est possible sur le papier. Il n\'existe pas d\'image prête, et un démarrage sécurisé peut tout bloquer : seul le port série le dira. J\'attends un adaptateur USB-TTL 3,3 V pour lire le journal de démarrage. En attendant, j\'ai rédigé la liste de ce que le constructeur aurait dû corriger sur le partage.',
    ],
    [
      'An IPTV box whose subscription had expired was lying around at home. It boots and joins the Wi-Fi, but its app can no longer reach its portal. It is my own hardware, tested on my own network. I turned it into an exercise.',
      'A full nmap scan shows only two open ports, those of the file share. Behind them, a Samba 3.5.11 from 2011 that only speaks SMBv1, with no signing and guest access. I created a folder on the storage without authenticating. So any device on the local network can read and write there.',
      'I tried to install an app by dropping an APK through that share. The file arrives, but the firmware offers no way to install it: no ADB, no developer options. So I opened the box. The processor is a HiSilicon Hi3798M V100, with a 4 GB eMMC.',
      'Installing Linux on it is possible on paper. There is no ready-made image, and secure boot may block everything: only the serial port will tell. I am waiting for a 3.3 V USB-TTL adapter to read the boot log. In the meantime, I wrote the list of what the manufacturer should have fixed on the share.',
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
      'J\'ai construit un jeu d\'entraînement à partir de ces notes : 539 QCM, les six points de contrôle, un examen blanc, des fiches, des labs, un terminal Cisco simulé, des exercices de sous-réseaux et d\'IPv6, et trois mini-jeux en 3D. Des cartes Leitner font revenir les notions à intervalles.',
      'Tout tient dans un seul fichier HTML qui s\'ouvre dans le navigateur, sans rien installer. Il est synchronisé avec le coffre, donc présent sur mes deux machines. La progression, elle, vit dans le navigateur et ne suit pas le fichier. J\'ai ajouté un export et un import en JSON pour la transporter.',
      'Une limite reste : régénérer le jeu après une modification des notes demande Python et un dossier d\'atelier à part. Le fichier final, lui, se suffit à lui-même.',
    ],
    [
      'I had CCNA 1 to revise for September and course notes filed in my Obsidian vault. Rereading was not enough for me, I needed questions.',
      'I built a training game from those notes: 539 multiple-choice questions, the six checkpoints, a mock exam, summary sheets, labs, a simulated Cisco terminal, subnetting and IPv6 drills, and three 3D mini-games. Leitner cards bring the notions back at intervals.',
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
    'Une clé USB à ESP32-S3 pour des démonstrations de sensibilisation au BadUSB, pilotées depuis une interface web.',
    'An ESP32-S3 USB stick for BadUSB awareness demos, driven from a web interface.',
  ],
  'story' => [
    [
      'Le T-Dongle S3 de LilyGO est une clé USB construite autour d\'un ESP32-S3, avec un petit écran, une LED et un lecteur microSD. Son contrôleur USB OTG lui permet de se présenter comme un clavier : c\'est la base d\'un BadUSB.',
      'Je m\'en sers pour des démonstrations de sensibilisation avec le firmware libre FleaByte : interface web hors ligne, payloads en DuckyScript, disposition clavier réglée en AZERTY. Le payload de démo ouvre le bloc-notes et y écrit un message, rien de destructif.',
      'Tous les tests se font sur ma propre machine ou avec une autorisation écrite (articles 323-1 et suivants du Code pénal).',
      'Quelques secondes sur un poste déverrouillé suffisent. C\'est ce que montre la démonstration, et c\'est pour ça qu\'on verrouille sa session dès qu\'on s\'éloigne.',
    ],
    [
      'LilyGO\'s T-Dongle S3 is a USB stick built around an ESP32-S3, with a small screen, an LED and a microSD reader. Its USB OTG controller lets it pose as a keyboard: the basis of a BadUSB.',
      'I use it for awareness demos with the open-source FleaByte firmware: offline web interface, DuckyScript payloads, keyboard layout set to French AZERTY. The demo payload opens Notepad and types a message, nothing destructive.',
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
      'Sur la PS4, je m\'appuie sur GoldHEN, un homebrew enabler open source dont le dépôt est en lien plus bas. Le travail est en cours : je détaillerai ici le matériel et la méthode une fois terminé.',
    ],
    [
      'After the Switch Lite modchip, I\'m working on a PS Vita and a PS4.',
      'On the PS4 I rely on GoldHEN, an open source homebrew enabler whose repository is linked below. Work is ongoing: I will cover the hardware and the method here once it is done.',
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
    'Pose d\'un modchip RP2040 à la micro-soudure, dump NAND et emuMMC isolé sous Atmosphère.',
    'RP2040 modchip fitted by micro-soldering, NAND dump and an isolated emuMMC running Atmosphère.',
  ],
  'story' => [
    [
      'J\'ai installé un modchip sur une Switch Lite, entièrement à la main.',
      'La carte PicoFly repose sur un RP2040 et se relie au point de test du processeur par des fils de 0,1 mm. Les pastilles font une fraction de millimètre et une soudure froide suffit à faire échouer le démarrage.',
      'J\'ai acheté la carte PicoFly RP2040 sur AliExpress.',
      'Une fois le glitch fonctionnel, j\'ai extrait la NAND, sauvegardé les clés de la console, puis partitionné une carte SD pour héberger un emuMMC : le système d\'origine reste intact d\'un côté, l\'environnement modifié de l\'autre.',
      'J\'en retiens la micro-soudure sous binoculaire, et une règle de cloisonnement : une manipulation sur la partition modifiée ne doit jamais toucher la partition d\'origine.',
    ],
    [
      'I fitted a modchip to a Switch Lite entirely by hand.',
      'The PicoFly board is built around an RP2040 and wires to the processor test point with 0.1 mm wire. The pads are a fraction of a millimetre across and a single cold joint stops the console booting.',
      'I bought the PicoFly RP2040 board on AliExpress.',
      'Once the glitch worked, I dumped the NAND, backed up the console keys, then partitioned an SD card to host an emuMMC: the stock system stays intact on one side, the modified environment on the other.',
      'I came away with micro-soldering under a stereo microscope and one isolation rule: nothing done on the modified partition may ever reach the stock one.',
    ],
  ],
  'stack' => ['PicoFly', 'RP2040', ['Micro-soudure', 'Micro-soldering'], 'emuMMC', 'Atmosphère'],
  'links' => [],
  'gallery' => [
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
    'Jailbreak rootless d\'un iPhone 7 avec Dopamine, et ce qui a remplacé Cydia.',
    'Rootless jailbreak of an iPhone 7 with Dopamine, and what replaced Cydia.',
  ],
  'story' => [
    [
      'J\'ai jailbreaké un vieil iPhone 7 avec Dopamine, un jailbreak open source publié par opa334.',
      'Dopamine est rootless et semi-untethered : il ne touche pas au volume système, installe ses fichiers à part et se relance depuis son application après chaque redémarrage. Il prend en charge l\'iPhone 7 (puce A10) sous iOS 15, la dernière version majeure que ce téléphone a reçue.',
      'Pendant des années, Cydia, l\'application de Jay Freeman (saurik), a été le gestionnaire de paquets des tweaks. Les jailbreaks rootless passent par Sileo ou Zebra, qui installent des paquets Debian depuis des dépôts APT.',
      'J\'en retiens comment iOS cloisonne le système, entre bac à sable, signature du code et volume système scellé, et pourquoi un jailbreak récent évite d\'y écrire.',
    ],
    [
      'I jailbroke an old iPhone 7 with Dopamine, an open source jailbreak published by opa334.',
      'Dopamine is rootless and semi-untethered: it leaves the system volume alone, installs its files elsewhere and is re-run from its app after every reboot. It supports the iPhone 7 (A10 chip) on iOS 15, the last major version this phone received.',
      'For years, Cydia, Jay Freeman\'s (saurik) app, was the package manager for tweaks. Rootless jailbreaks use Sileo or Zebra, which install Debian packages from APT repositories.',
      'I came away with a picture of how iOS walls off the system, through the sandbox, code signing and the sealed system volume, and why a recent jailbreak avoids writing to it.',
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
    'Un vieux PC transformé en serveur multimédia, accessible à distance en HTTPS.',
    'An old PC turned into a media server, reachable remotely over HTTPS.',
  ],
  'story' => [
    [
      'J\'ai recyclé un vieux PC en serveur multimédia, surtout pour arrêter les abonnements.',
      'Jellyfin tourne sous Linux derrière un reverse proxy Nginx qui expose l\'accès distant en HTTPS. J\'ai activé le transcodage matériel pour adapter le flux à la connexion et créé des comptes séparés pour la famille.',
      'J\'y ai appris à rendre un service auto-hébergé accessible de l\'extérieur en passant par un reverse proxy.',
    ],
    [
      'I recycled an old PC into a home media server, mostly to stop paying for subscriptions.',
      'Jellyfin runs on Linux behind an Nginx reverse proxy that exposes remote access over HTTPS. I turned on hardware transcoding to adapt the stream to the connection and created separate accounts for the family.',
      'I learned to make a self-hosted service reachable from outside through a reverse proxy.',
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
    'Un NVR local pour mes caméras TAPO, en RTSP, consultable par VPN.',
    'A local NVR for my TAPO cameras over RTSP, viewed through a VPN.',
  ],
  'story' => [
    [
      'J\'ai transformé un autre vieux PC en enregistreur vidéo pour mes caméras.',
      'Les caméras TP-Link TAPO sont reliées en RTSP à une machine Linux Mint ; des scripts Bash capturent les flux en continu et font tourner les enregistrements pour ne pas saturer le disque. Tout reste en local, jamais dans un cloud.',
      'Je consulte les caméras par VPN, sans ouvrir de port sur ma box, et je garde la main sur toute la chaîne.',
    ],
    [
      'I turned another old PC into a video recorder for my cameras.',
      'The TP-Link TAPO cameras feed RTSP streams to a Linux Mint machine; Bash scripts capture them continuously and rotate the recordings so the disk never fills. Everything stays local, never in a cloud.',
      'I view the cameras over VPN, without opening a port on my router, and I control the whole chain.',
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
    'Un portable d\'occasion remis à neuf, en dual-boot Linux et Windows.',
    'A second-hand laptop rebuilt, dual-booting Linux and Windows.',
  ],
  'story' => [
    [
      'J\'ai racheté un ThinkPad T480s d\'occasion et je l\'ai remis à neuf moi-même.',
      'J\'ai tout démonté, passé la RAM à 16 Go, monté un SSD NVMe de 512 Go et remplacé la batterie interne. J\'ai ensuite installé un dual-boot Linux Mint et Windows 11 en GPT avec les réglages UEFI qui vont avec.',
      'C\'est ma machine de tous les jours. Depuis, je choisis et je remplace moi-même mes composants.',
    ],
    [
      'I bought a second-hand ThinkPad T480s and rebuilt it myself.',
      'I took it apart completely, fitted 16 GB of RAM and a 512 GB NVMe SSD, and replaced the internal battery. Then I set up a Linux Mint and Windows 11 dual-boot on GPT with the matching UEFI settings.',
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
    'Un portfolio en PHP sans build, en six langues, avec un bureau façon macOS, un écran d\'accueil façon iOS et mon espace privé sur MySQL.',
    'A build-free PHP portfolio in six languages, with a macOS-style desktop, an iOS-style home screen and my private area on MySQL.',
  ],
  'story' => [
    [
      'J\'ai écrit ce site en PHP sans framework ni étape de build : les fichiers partent tels quels chez IONOS. Il existe en six langues, et un script refuse la mise en ligne tant qu\'une traduction manque.',
      'L\'accueil reprend un bureau macOS : barre des menus, Dock avec agrandissement, fenêtres qu\'on déplace et qu\'on réduit avec l\'effet génie. Sur téléphone, il devient un écran d\'accueil iOS sur deux pages, avec la recherche par glissement vers le bas et le sélecteur d\'apps par glissement vers le haut. Tout tient en JavaScript natif ; seul le globe des projets utilise three.js, et le site classique garde GSAP pour ses animations.',
      'Derrière « Espace privé » se trouve un dashboard authentifié en session PHP sur MySQL : rappels, agenda synchronisé avec l\'emploi du temps de l\'IUT, notes, veille alternance et un lecteur de mon vault Obsidian relié à GitHub.',
      'Côté sécurité, chaque script inline porte un nonce CSP, les en-têtes sont stricts (CSP, HSTS), le formulaire passe par Cloudflare Turnstile et aucun secret n\'arrive dans le navigateur. Le code de la partie publique est sur GitHub, sans les fichiers de configuration ni l\'espace privé.',
      'Je m\'en sers tous les jours et je continue à le faire évoluer.',
    ],
    [
      'I wrote this site in PHP with no framework and no build step: the files go to IONOS as they are. It exists in six languages, and a script blocks a release while any translation is missing.',
      'The home page is a macOS-style desktop: a menu bar, a Dock that magnifies, windows you drag and minimize with the genie effect. On a phone it turns into a two-page iOS home screen, with search on a swipe down and the app switcher on a swipe up. It is all vanilla JavaScript; only the project globe uses three.js, and the classic site keeps GSAP for its animations.',
      'Behind "Private area" sits a dashboard authenticated with a PHP session on MySQL: reminders, a calendar synced with the IUT timetable, notes, job-search tracking and a reader for my Obsidian vault linked to GitHub.',
      'On the security side, every inline script carries a CSP nonce, the headers are strict (CSP, HSTS), the form goes through Cloudflare Turnstile and no secret reaches the browser. The code of the public part is on GitHub, without the configuration files or the private area.',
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
      'C\'est ma première preuve de concept HID, avant le T-Dongle S3. Je l\'ai montée dans un environnement de test isolé pour un TP de sensibilisation.',
      'Un microcontrôleur programmé en HID se fait passer pour un clavier et tape tout seul un script dès qu\'on le branche. Rien n\'a servi ailleurs que sur ma propre machine.',
      'Je voulais montrer pourquoi il ne faut jamais brancher une clé USB trouvée. Le travail portait autant sur l\'attaque que sur la façon d\'expliquer le risque.',
    ],
    [
      'This was my first HID proof of concept, before the T-Dongle S3. I built it in an isolated test environment for an awareness lab.',
      'A microcontroller programmed as an HID poses as a keyboard and types a script the moment it is plugged in. It never ran anywhere but on my own machine.',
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

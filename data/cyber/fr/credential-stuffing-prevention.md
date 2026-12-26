# Prévention du bourrage d'identifiants

## Introduction

Cette fiche décrit les défenses contre deux attaques courantes sur l'authentification : le bourrage d'identifiants (credential stuffing) et la pulvérisation de mots de passe (password spraying). Ce sont deux attaques distinctes, mais les défenses sont souvent les mêmes, et elles protègent aussi de la force brute. En résumé :

| Type d'attaque | Description |
|-------------|-------------|
| Force brute | Essayer de nombreux mots de passe, issus d'un dictionnaire ou d'une autre source, contre un seul compte. |
| Bourrage d'identifiants (credential stuffing) | Essayer des couples nom d'utilisateur et mot de passe obtenus lors de la fuite d'un autre site. |
| Pulvérisation de mots de passe (password spraying) | Essayer un seul mot de passe faible contre un grand nombre de comptes. |

## Authentification multifacteur

L'[authentification multifacteur (MFA)](multifactor-authentication.md) est de loin la meilleure défense contre la majorité des attaques sur les mots de passe, dont le bourrage d'identifiants et la pulvérisation. Selon une analyse de Microsoft, elle aurait empêché [99,9 % des compromissions de comptes](https://techcommunity.microsoft.com/t5/Azure-Active-Directory-Identity/Your-Pa-word-doesn-t-matter/ba-p/731984). Mettez-la en place partout où c'est possible. Selon le public de l'application, l'imposer n'a pas toujours été réaliste, mais les navigateurs et mobiles modernes gèrent désormais les passkeys FIDO2 et d'autres formes de MFA, ce qui la rend accessible dans la plupart des cas.

Pour équilibrer sécurité et confort, on peut combiner la MFA à d'autres techniques et ne demander le second facteur que lorsqu'on a des raisons de douter de la connexion, par exemple depuis :

- Un nouveau navigateur, appareil ou une nouvelle adresse IP.
- Un pays ou un lieu inhabituel.
- Des pays jugés peu fiables ou qui ne comptent en général aucun utilisateur du service.
- Une adresse IP présente sur des listes de blocage connues ou associée à un service d'anonymisation (proxy, VPN).
- Une adresse IP qui a tenté de se connecter à plusieurs comptes.
- Une tentative qui semble venir d'un script ou d'un robot (par exemple un gros volume de connexions depuis une seule IP ou un seul sous-réseau).

Une organisation peut aussi exiger une MFA renforcée (« step-up ») dans ces situations, en cours de session, lors d'une action à haut risque comme :

- Une transaction d'un montant élevé
- Un changement de configuration privilégié ou administratif

Pour une application d'entreprise, on peut en plus ajouter des plages IP de confiance à une liste d'autorisation, pour ne pas demander la MFA depuis ces plages.

## Autres défenses

Quand la MFA est impossible, beaucoup d'autres défenses protègent du bourrage d'identifiants et de la pulvérisation. Aucune n'est aussi efficace seule, mais en superposer plusieurs donne une protection raisonnable. Souvent, elles protègent aussi de la force brute.

Quand une application a plusieurs rôles, on peut adapter les défenses à chacun. Par exemple, si la MFA n'est pas imposable à tous, elle doit pouvoir l'être aux administrateurs.

## Défense en profondeur et métriques

Ce n'est pas une technique précise, mais les défenses doivent tenir compte du fait que l'une d'elles peut être contournée ou tomber en panne. Par exemple, les défenses côté client, comme l'empreinte de l'appareil ou les défis JavaScript, peuvent être falsifiées ou contournées : il faut d'autres couches derrière.

Chaque défense doit aussi produire des mesures de volume utilisables pour la détection. Dans l'idéal, elles couvrent les attaques détectées et bloquées, et se filtrent par champ comme l'adresse IP. Les suivre permet de repérer une défense en panne, une attaque non identifiée, ou l'effet d'une défense nouvelle ou améliorée.

Enfin, quand plusieurs équipes gèrent ces défenses, assurez-vous qu'elles communiquent et se coordonnent lors des maintenances, déploiements ou modifications.

### Mots de passe secondaires, codes PIN et questions de sécurité

En plus du mot de passe, on peut demander à l'utilisateur d'autres informations :

- Un code PIN
- Certains caractères d'un second mot de passe ou d'un mot mémorable
- Les réponses à des [questions de sécurité](https://cheatsheetseries.owasp.org/cheatsheets/Choosing_and_Using_Security_Questions_Cheat_Sheet.html)

Attention : cela **ne constitue pas** une authentification multifacteur, car les deux facteurs sont de même nature (quelque chose que l'on sait). C'est toutefois une couche utile contre le bourrage d'identifiants et la pulvérisation quand une vraie MFA est impossible.

### CAPTCHA

Demander de résoudre un CAPTCHA (test public de Turing entièrement automatisé pour distinguer ordinateurs et humains) ou un défi similaire à chaque connexion aide à repérer les robots, à empêcher les connexions automatisées et à ralentir ces attaques. Mais les CAPTCHA ne sont pas parfaits : des outils et des services les résolvent souvent avec un bon taux de réussite. Surveiller ce taux aide à mesurer la gêne pour les vrais utilisateurs, et à repérer une résolution automatisée quand il est anormalement élevé.

Pour plus de confort, on peut ne demander le CAPTCHA que si la connexion paraît suspecte ou à haut risque, selon les mêmes critères que pour la MFA.

### Limitation et renseignement sur les IP

Bloquer des adresses IP peut suffire contre des attaques peu élaborées, mais ne doit pas être la seule défense ni la principale, car c'est facile à contourner. Il est plus efficace d'avoir une réponse graduée, qui combine plusieurs mesures selon les caractéristiques de l'attaque.

Toute décision de limiter le trafic d'une adresse IP (blocage ou CAPTCHA) doit envisager de nombreux scénarios d'abus et ne pas dépendre d'un seul seuil prévisible. Prenez en compte les périodes courtes (rafales) et longues, les gros volumes, mais aussi le cas d'une IP qui, sans doute de concert avec _beaucoup_ d'autres, produit un trafic faible et régulier. Tenez compte aussi du type d'adresse (résidentielle ou hébergeur, par exemple) et de la géolocalisation. Ces éléments permettent de relever ou d'abaisser les seuils, pour moins gêner les utilisateurs légitimes ou réagir plus fort face à des sources anormales. Une mesure, surtout un blocage, doit être temporaire, et une procédure doit permettre de la lever quand l'abus diminue ou cesse.

Beaucoup d'outils de bourrage d'identifiants, comme [Sentry MBA](https://federalnewsnetwork.com/wp-content/uploads/2020/06/Shape-Threat-Research-Automating-Cybercrime-with-SentryMBA.pdf), savent passer par des réseaux de proxys pour répartir les requêtes sur un grand nombre d'adresses IP. Listes de blocage et limitation de débit peuvent alors échouer, car le volume par IP reste faible même pendant une grosse attaque. Croiser le trafic d'authentification avec des données sur les proxys et sur les plages IP des hébergeurs aide à repérer ces attaques très distribuées et peut déclencher une mesure. Par exemple, toute requête venant d'un hébergeur pourrait devoir résoudre un CAPTCHA.

Des sources publiques et commerciales de renseignement et de classification d'adresses IP peuvent servir de données. Certains hébergeurs publient aussi leurs propres plages, comme [AWS](https://docs.aws.amazon.com/vpc/latest/userguide/aws-ip-ranges.html).

Indépendamment du blocage réseau, pensez à conserver l'historique des IP d'authentification de chaque compte. Si une IP récente est ajoutée à une liste de blocage, il peut être judicieux de verrouiller le compte et de prévenir l'utilisateur.

### Empreinte de l'appareil

Outre l'adresse IP, plusieurs éléments permettent d'établir l'empreinte d'un appareil. Le serveur en obtient certains passivement par les en-têtes HTTP (surtout « User-Agent »), dont :

- Le système d'exploitation et sa version
- Le navigateur et sa version
- La langue

JavaScript donne accès à bien plus d'informations :

- La résolution d'écran
- Les polices installées
- Les extensions du navigateur

À partir de ces attributs, on crée une empreinte de l'appareil. On la compare à celle de tout navigateur qui tente de se connecter au compte ; si elle ne correspond pas, on demande une authentification supplémentaire. Beaucoup d'utilisateurs ont plusieurs appareils ou navigateurs, donc bloquer simplement les empreintes inconnues n'est pas réaliste ; il est en revanche courant de laisser l'utilisateur voir l'historique de ses appareils et gérer ceux qui sont mémorisés. Ces attributs aident aussi à détecter une anomalie, comme un appareil qui semble utiliser une version plus ancienne du système ou du navigateur.

La bibliothèque JavaScript [fingerprintjs2](https://github.com/Valve/fingerprintjs2) permet d'établir cette empreinte côté client.

Toutes ces informations viennent du client, donc un attaquant peut les falsifier. C'est parfois trivial (l'en-tête « User-Agent »), parfois plus difficile.

### Empreinte de la connexion

Comme pour l'appareil, il existe de nombreuses techniques d'empreinte des connexions réseau : [JA3](https://github.com/salesforce/ja3), empreinte HTTP/2, ordre des en-têtes HTTP. Elles portent sur la façon dont la connexion est établie, et peuvent donc être plus fiables que des défenses fondées sur un indicateur comme l'adresse IP ou sur des données de requête comme le user agent.

Cette empreinte se combine aussi à d'autres défenses pour juger de la sincérité d'une demande. Par exemple, si le user agent et l'empreinte de l'appareil annoncent un mobile mais que la connexion trahit un script Python, la requête est sans doute suspecte.

### Exiger des noms d'utilisateur imprévisibles

Le bourrage d'identifiants repose sur la réutilisation des mots de passe, mais aussi des noms d'utilisateur. Beaucoup de sites utilisent l'adresse e-mail comme nom, et la plupart des gens n'en ont qu'une pour tous leurs comptes : le couple e-mail et mot de passe est donc très efficace pour ces attaques.

Demander à l'utilisateur de créer son propre nom à l'inscription complique la tâche de l'attaquant, car beaucoup de listes disponibles ne contiennent que des adresses e-mail. Lui attribuer un nom généré protège encore mieux (il choisirait sans doute le même partout), mais c'est peu pratique. Veillez aussi à ce que le nom généré ne soit pas prévisible (fondé sur le nom complet ou sur un numéro séquentiel, par exemple), car cela faciliterait l'énumération des noms valides pour une pulvérisation de mots de passe.

### Connexion en plusieurs étapes

La plupart des outils du commerce visent une connexion en une étape : les identifiants sont envoyés en POST et la réponse dit si la connexion a réussi. Ajouter des étapes, comme demander le nom puis le mot de passe, ou obtenir d'abord un [jeton CSRF](cross-site-request-forgery-prevention.md) aléatoire, complique un peu l'attaque et double le nombre de requêtes nécessaires.

Une connexion en plusieurs étapes ne doit cependant pas faciliter l'[énumération d'utilisateurs](authentication.md). Énumérer les utilisateurs avant l'attaque la rend moins volumineuse et plus difficile à repérer.

### Exiger JavaScript et bloquer les navigateurs sans interface

La plupart des outils envoient directement des requêtes POST et lisent les réponses, sans télécharger ni exécuter le JavaScript qu'elles contiennent. En obligeant à évaluer du JavaScript (par exemple pour générer un jeton valide à joindre à la requête), on force l'attaquant à utiliser un vrai navigateur avec un outil d'automatisation comme Selenium ou Headless Chrome, ou à interpréter le JavaScript avec un outil comme PhantomJS. Plusieurs techniques permettent en outre de repérer [Headless Chrome](https://antoinevastel.com/bot%20detection/2018/01/17/detect-chrome-headless-v2.html) ou [PhantomJS](https://blog.shapesecurity.com/2015/01/22/detecting-phantomjs-based-visitors/).

Bloquer les visiteurs qui ont désactivé JavaScript réduit l'accessibilité du site, surtout pour les personnes qui utilisent un lecteur d'écran. Dans certains pays, cela peut enfreindre les lois sur l'égalité.

### Ralentissement

Une défense plus agressive consiste à allonger la durée de l'attaque : augmenter peu à peu la complexité du JavaScript à évaluer, imposer un défi cryptographique ou une preuve de travail, attendre longtemps avant de répondre, renvoyer des ressources HTML très volumineuses ou des messages d'erreur aléatoires.

Ces techniques apportent un certain niveau de sécurité sans suivre ni profiler les utilisateurs. Elles ne demandent en général aucune intervention humaine : elles limitent la latence minimale ou le débit maximal d'un client, ainsi que le budget et les moyens de l'attaquant. Il faut évaluer dans votre contexte leur efficacité, leur résistance aux contre-mesures et leur effet sur l'expérience utilisateur.

### Repérer les mots de passe fuités

Appliquez la règle 2.1.7 des [exigences de sécurité des mots de passe de l'ASVS v4.0](https://github.com/OWASP/ASVS/blob/master/4.0/en/0x11-V2-Authentication.md#v21-password-security-requirements), qui demande de vérifier si un nouveau mot de passe figure dans des fuites connues.

Des services payants et gratuits permettent de vérifier si un mot de passe est apparu dans une fuite. [Pwned Passwords](https://haveibeenpwned.com/Passwords) est un service gratuit connu. Vous pouvez en héberger une copie ou utiliser l'[API](https://haveibeenpwned.com/API/v2#PwnedPasswords).

### Prévenir les utilisateurs des événements inhabituels

Quand une activité suspecte ou inhabituelle est détectée, il peut être utile de prévenir l'utilisateur. Évitez toutefois de le submerger de notifications sans importance, sinon il finira par les ignorer ou les supprimer. Comme les mots de passe sont souvent réutilisés, envisagez aussi que sa messagerie soit compromise.

Par exemple, inutile en général de prévenir un utilisateur d'une tentative avec un mauvais mot de passe. En revanche, si la connexion s'est faite avec le bon mot de passe puis a échoué à la MFA, prévenez-le pour qu'il change son mot de passe. Et s'il demande ensuite plusieurs réinitialisations depuis des appareils ou des IP différents, il peut être judicieux de bloquer l'accès au compte en attendant d'autres vérifications.

Rendez aussi visibles les connexions en cours et récentes. À la connexion, affichez par exemple la date, l'heure et le lieu de la précédente. Si l'application permet plusieurs sessions simultanées, l'utilisateur doit pouvoir voir la liste des sessions actives et fermer celles qui ne sont pas légitimes.

## Références

- [OWASP Credential Stuffing Article](https://owasp.org/www-community/attacks/Credential_stuffing)
- [OWASP Automated Threats to Web Applications](https://owasp.org/www-project-automated-threats-to-web-applications/)
- Projet : [OAT-008 Credential Stuffing](https://owasp.org/www-community/attacks/Credential_stuffing), l'une des 20 menaces définies dans le [OWASP Automated Threat Handbook](https://owasp.org/www-pdf-archive/Automated-threat-handbook.pdf) produit par ce projet.

---

- Source : [OWASP Cheat Sheet Series, Credential Stuffing Prevention](https://cheatsheetseries.owasp.org/cheatsheets/Credential_Stuffing_Prevention_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

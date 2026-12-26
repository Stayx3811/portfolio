# Déni de service

## Introduction

Cette fiche décrit une méthode pour faire face aux attaques par déni de service (DoS) sur différentes couches. Elle sert aussi de base de discussion et d'analyse, car il existe beaucoup de façons de mener ces attaques.

### Principes de base

Aucune méthode anti-DoS ne règle tout d'un coup : vos développeurs et architectes doivent concevoir ces solutions avec soin. Ils doivent garder en tête que la « disponibilité » fait partie de la [triade CIA](https://whatis.techtarget.com/definition/Confidentiality-integrity-and-availability-CIA).

  Si un seul élément de la chaîne ne fonctionne pas bien, toute l'infrastructure en souffre. Une attaque DoS réussie gêne la disponibilité d'instances ou d'objets, et peut finir par rendre tout le système inaccessible.

**Pour que vos systèmes résistent à une attaque DoS, nous conseillons vivement d'analyser en détail les composants de votre inventaire : fonctions, architecture et performances (application, infrastructure et réseau).**

Cet inventaire doit chercher les endroits où une attaque DoS peut poser problème, et repérer les points de défaillance uniques, de l'erreur de programmation à l'épuisement des ressources. Il doit montrer clairement les problèmes en jeu (goulets d'étranglement, etc.). **Pour les résoudre, il est essentiel de bien connaître votre environnement et d'élaborer des défenses adaptées**. Elles peuvent s'appuyer sur :

1. Les options de montée en charge (**up** = composants matériels internes, **out** = nombre de composants complets).
2. Les techniques conceptuelles et logiques existantes (redondance, cloisonnement, etc.), qui étendent vos capacités internes.
3. Une analyse des coûts adaptée à votre situation.

Ce document suit une structure du CERT-EU, à adapter à votre situation. L'approche n'est pas complète, mais elle donne des briques de base pour construire une défense anti-DoS qui vous convient.

### Analyser les surfaces d'attaque DoS

Cette fiche utilise la classification DDOS du CERT-EU. Elle s'appuie sur les sept couches du modèle OSI et se concentre sur trois grandes surfaces d'attaque : application, session et réseau.

#### 1) Vue d'ensemble des faiblesses possibles

Une solution résistante aux DoS doit tenir compte de ces trois catégories d'attaque :

 **Les attaques applicatives** cherchent à rendre une application indisponible en épuisant ses ressources ou en la rendant inutilisable.

 **Les attaques de session (ou de protocole)** cherchent à consommer les ressources du serveur ou d'équipements intermédiaires, comme les pare-feu et les répartiteurs de charge.

 **Les attaques réseau (ou volumétriques)** cherchent à saturer la bande passante.

Les couches OSI 1 et 2 ne sont pas dans cette classification. Voici comment les DoS s'y appliquent.

La **couche physique** regroupe les technologies matérielles de transmission du réseau. Elle est la base des structures logiques des couches supérieures. Les scénarios typiques de DoS y sont la destruction, l'obstruction et la panne. Par exemple, une dame âgée en Géorgie a sectionné un câble souterrain et privé d'Internet toute l'Arménie.

La **couche liaison de données** transfère les données entre nœuds voisins d'un réseau étendu (WAN) ou d'un même segment de réseau local (LAN). Les scénarios typiques sont l'inondation MAC (qui vise les tables MAC des commutateurs) et l'empoisonnement ARP.

Dans une **inondation MAC**, un commutateur reçoit une masse de paquets aux adresses MAC sources toutes différentes. Le but est d'épuiser la mémoire limitée où il stocke la correspondance entre adresses MAC et ports physiques (table MAC). Les adresses valides en sont chassées et le commutateur passe dans un mode dégradé où il se comporte comme un concentrateur : toutes les données partent vers tous les ports, d'où une fuite de données.

[À ajouter à cette fiche : l'impact en matière de DoS et des corrections résumées]

Dans un **empoisonnement ARP**, un attaquant envoie de faux messages ARP (Address Resolution Protocol) sur le réseau. Si son adresse MAC se retrouve associée à l'adresse IP d'un appareil légitime, il peut intercepter, modifier ou bloquer les données destinées à la victime. Le protocole ARP est propre au réseau local et peut y provoquer un DoS.

Un filtrage de paquets peut examiner le trafic pour repérer et bloquer les paquets ARP fautifs. On peut aussi utiliser des tables ARP statiques, mais elles sont difficiles à maintenir.

## Attaques applicatives

**Les attaques de la couche application rendent en général une application indisponible en épuisant les ressources du système ou en la rendant inutilisable.** Elles n'ont pas besoin de saturer la bande passante : elles pèsent sur le serveur d'application jusqu'à le rendre indisponible, inutilisable ou défaillant. Toutes les attaques qui exploitent des faiblesses de la couche OSI 7 entrent en général dans cette catégorie. Ce sont les plus difficiles à repérer et à atténuer.

[À ajouter à cette fiche : la liste des attaques par catégorie. Comme on ne peut pas associer une correction à chaque vecteur d'attaque, il faudra d'abord les lister avant de discuter des actions.]

**Les attaques HTTP lentes envoient des requêtes HTTP très lentement et par fragments, une à la fois. Tant que la requête n'est pas entièrement arrivée, le serveur garde des ressources bloquées en attendant la suite.** Il finit par atteindre son nombre maximal de connexions simultanées, d'où un DoS. Pour l'attaquant, elles coûtent peu, car elles demandent très peu de ressources.

### Principes de conception logicielle

- **Commencer par les validations peu coûteuses** : il faut réduire au plus tôt l'impact sur les ressources. Les validations plus coûteuses (CPU, mémoire et bande passante) viennent ensuite.
- **Prévoir un mode dégradé** : c'est un principe central à la conception, pour limiter l'impact d'un DoS. Une partie des fonctions doit continuer quand un élément tombe en panne. L'un des grands problèmes du DoS est l'arrêt brutal des applications dans tout le système. Une conception tolérante aux pannes permet de continuer, peut-être à un niveau réduit, au lieu de tout arrêter.
- **Éviter les points de défaillance uniques** : les repérer et les supprimer est essentiel pour résister aux DoS. La plupart de ces attaques supposent qu'un système a de tels points (SPOF), qui céderont sous la charge. Utilisez des composants sans état et des systèmes redondants, cloisonnez pour empêcher une panne de se propager, et vérifiez que le système survit à la panne d'un service externe. [Prévention](https://www.baeldung.com/cs/distributed-systems-prevent-single-point-failure)
- **Éviter les opérations très gourmandes en CPU** : pendant un DoS, elles peuvent peser lourdement sur les performances et devenir un point de défaillance. Examinez les problèmes de performance de votre code, y compris ceux propres aux langages utilisés. Voir [Java](https://www.theserverside.com/answer/How-to-fix-high-Java-CPU-usage-problems), [JVM-IBM](https://www.ibm.com/docs/en/baw/23.x?topic=issues-best-practices-high-jvm-cpu-utilization) et [Microsoft-IIS](https://learn.microsoft.com/en-us/troubleshoot/developer/webapps/iis/health-diagnostic-performance/troubleshoot-high-cpu-in-iis-app-pool)
- **Gérer les exceptions** : pendant un DoS, les applications lèveront sans doute des exceptions, et vos systèmes doivent les gérer proprement. L'attaque suppose justement qu'un système débordé ne saura pas continuer à fonctionner. Relisez votre code et vérifiez que les exceptions sont bien traitées. Voir [Large-Scale-Systems](https://raygun.com/blog/errors-and-exceptions/), [Java](https://www.theserverside.com/blog/Coffee-Talk-Java-News-Stories-and-Opinions/Java-Exception-handling-best-practices) et [Java](https://www.digitalocean.com/community/tutorials/exception-handling-in-java)
- **Se protéger des dépassements par excès et par défaut** : les dépassements de tampon mènent souvent à des vulnérabilités, il est donc essentiel de savoir les éviter. [OWASP](https://owasp.org/www-community/vulnerabilities/Buffer_Overflow) [Overflow-Underflow-C](https://developer.apple.com/library/archive/documentation/Security/Conceptual/SecureCodingGuide/Articles/BufferOverflows.html) [Overflow](https://www.freecodecamp.org/news/buffer-overflow-attacks/)
- **Fils d'exécution** : évitez les opérations qui doivent attendre la fin d'une longue tâche pour continuer. Les opérations asynchrones sont utiles dans ce cas.
- Repérez les pages gourmandes en ressources et anticipez.

### Session

- **Limiter la durée de session côté serveur, par inactivité et par un délai final** : (épuisement des ressources) on parle surtout de l'expiration pour protéger les sessions du détournement, mais elle évite aussi l'épuisement des ressources.
- **Limiter les informations stockées en session** : moins une session contient de données, moins elle pèse sur le serveur web.

### Validation des entrées

- **Limiter la taille et les extensions des fichiers envoyés** : cela évite un DoS sur l'espace de stockage ou sur les fonctions qui utilisent ces fichiers (redimensionnement d'images, création de PDF, etc.) (épuisement des ressources). [Liste de contrôle](https://owasp.org/www-community/vulnerabilities/Unrestricted_File_Upload).
- **Limiter la taille totale des requêtes** : pour rendre plus difficiles les DoS par consommation de ressources. (épuisement des ressources)
- **Empêcher l'allocation de ressources selon l'entrée** : là encore, pour rendre plus difficiles les DoS par consommation de ressources. (épuisement des ressources)
- **Empêcher l'entrée d'agir sur les fonctions et les fils d'exécution** : une entrée peut influencer le nombre d'exécutions d'une fonction ou la consommation de CPU. Allouer des ressources selon une entrée non filtrée peut permettre un DoS. (épuisement des ressources)
- **Les énigmes à résoudre**, comme les captchas ou de simples calculs, servent souvent à « protéger » un formulaire web. L'exemple classique est un formulaire qui envoie un e-mail : un captcha évite que la boîte soit inondée par un attaquant ou un robot. **Ces énigmes sont utiles contre l'abus d'une fonction, mais ne protègent pas des attaques DoS.**

### Contrôle d'accès

- **L'authentification pour donner accès aux fonctions** : le moindre privilège aide beaucoup contre les DoS, en refusant aux attaquants l'accès aux fonctions qui pourraient causer des dégâts.
- **Le verrouillage de compte** peut se retourner contre vous : un attaquant provoque un DoS en multipliant les échecs de connexion.

## Attaques réseau

Pour en savoir plus sur les attaques réseau, voir :

[Juniper](https://www.juniper.net/documentation/us/en/software/junos/denial-of-service/topics/topic-map/security-network-dos-attack.html) [eSecurityPlanet](https://www.esecurityplanet.com/networks/types-of-ddos-attacks/)

[À ajouter à cette fiche : les attaques qui saturent la bande passante. Elles sont volumétriques, et l'amplification les rend efficaces. Liste : amplification NTP, amplification DNS, inondation UDP, inondation TCP]

### Principes de conception réseau

- **Éviter les points de défaillance uniques** : voir plus haut.
- **Mise en cache** : les données sont stockées pour répondre plus vite aux requêtes suivantes. Plus il y a de données servies par le cache, mieux l'application résiste à l'épuisement de la bande passante.
- **Héberger les ressources statiques sur un autre domaine** réduit le nombre de requêtes HTTP sur l'application. Les images et le JavaScript en sont des exemples typiques.

### Limitation de débit

La limitation de débit contrôle le trafic vers et depuis un serveur ou un composant. Elle s'applique à l'infrastructure ou à l'application, selon les IP (fautives), des listes de blocage, la géolocalisation, etc.

- **Fixez un débit entrant minimal** et coupez les connexions en dessous. Un mauvais réglage peut gêner des clients : examinez les journaux pour connaître le débit réel du trafic légitime. (Protection contre les attaques HTTP lentes)
- **Fixez un délai maximal absolu par connexion**
- **Fixez un débit entrant maximal**, puis coupez les connexions au-dessus.
- **Fixez une limite totale de bande passante** pour éviter son épuisement
- **Fixez une limite de charge**, c'est-à-dire le nombre d'utilisateurs autorisés à accéder en même temps à une ressource.

### Protections côté FAI

- **Filtrez les adresses d'expéditeur invalides sur les routeurs de bordure**, selon la RFC 2267, pour écarter les attaques par usurpation d'IP qui cherchent à contourner les listes de blocage.
- **Vérifiez à l'avance ce que propose votre FAI contre les DDOS** (plusieurs points d'accès à Internet, bande passante suffisante (xx-xxx Gbit/s), matériel dédié à l'analyse du trafic et à la défense applicative)

### Protections globales : services commerciaux de filtrage cloud

- Envisagez un service de filtrage pour résister à de plus grosses attaques (jusqu'à 500 Gbit/s)
- **Les services de filtrage** ont plusieurs mécanismes pour écarter le trafic malveillant ou non conforme
- **Respectez les lois sur la protection des données** : beaucoup de fournisseurs font passer le trafic par les États-Unis ou le Royaume-Uni

## Articles liés

- [CERT-EU Publication](http://cert.europa.eu/static/WhitePapers/CERT-EU-SWP_14_09_DDoS_final.pdf)

---

- Source : [OWASP Cheat Sheet Series, Denial of Service](https://cheatsheetseries.owasp.org/cheatsheets/Denial_of_Service_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

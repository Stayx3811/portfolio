# Analyse de la surface d'attaque

## Qu'est-ce que l'analyse de la surface d'attaque et pourquoi est-elle importante ?

Cet article décrit une façon simple et concrète d'analyser et de gérer la surface d'attaque d'une application. Il s'adresse aux développeurs, pour comprendre et gérer les risques quand ils conçoivent et modifient une application, et aux spécialistes de la sécurité applicative qui évaluent les risques. Il porte sur les attaques externes : il ne traite pas des attaques contre les utilisateurs ou exploitants du système (malware, ingénierie sociale), et insiste moins sur les menaces internes, même si les principes restent les mêmes. La surface interne diffère sans doute de la surface externe, et certains utilisateurs peuvent avoir beaucoup d'accès.

Il s'agit de recenser les parties du système à relire et à tester à la recherche de vulnérabilités. Le but est de comprendre les zones à risque, de montrer aux développeurs et aux spécialistes ce qui est exposé, de trouver comment le réduire, et de remarquer quand et comment la surface change, et ce que cela implique pour le risque.

Cette analyse est en général faite par des architectes sécurité et des pentesters, mais les développeurs doivent aussi comprendre et suivre la surface d'attaque quand ils conçoivent, construisent et modifient un système.

Elle vous aide à :

1. repérer les fonctions et parties du système à relire et à tester
2. repérer les zones de code à haut risque qui demandent une défense en profondeur, donc ce qu'il faut défendre
3. savoir quand vous avez changé la surface d'attaque et devez évaluer les menaces

## Définir la surface d'attaque d'une application

La surface d'attaque regroupe tous les points par où un attaquant pourrait entrer dans un système et en sortir des données.

La surface d'attaque d'une application est :

1. la somme de tous les chemins par lesquels des données ou des commandes entrent et sortent, et
2. le code qui protège ces chemins (connexion aux ressources, authentification, autorisation, journalisation, validation et encodage des données)
3. toutes les données de valeur de l'application, dont les secrets et clés, la propriété intellectuelle, les données critiques de l'activité et les données personnelles, et
4. le code qui protège ces données (chiffrement et sommes de contrôle, audit des accès, intégrité des données et contrôles de sécurité opérationnels).

Superposez à ce modèle les différents types d'utilisateurs, rôles et niveaux de privilège, qui peuvent accéder au système (autorisés ou non). Plus il y en a, plus c'est complexe. Concentrez-vous sur les deux extrêmes : les utilisateurs anonymes non authentifiés et les administrateurs très privilégiés (bases de données, systèmes).

Regroupez les points d'attaque selon le risque (exposés vers l'extérieur ou l'intérieur), l'objectif, la mise en œuvre, la conception et la technologie. Comptez ensuite les points de chaque type, choisissez quelques cas par type, et concentrez votre examen sur ces cas.

Ainsi, vous n'avez pas besoin de comprendre chaque point d'accès pour comprendre la surface d'attaque et le profil de risque. Compter les types de points d'accès et leur nombre permet d'estimer le budget d'une évaluation à grande échelle, et de voir quand le profil de risque a nettement changé.

### Microservices et applications cloud natives

Ces applications se composent de nombreux petits composants, faiblement couplés par des API et qui montent en charge séparément. Pour évaluer leur surface d'attaque, commencez par les composants accessibles depuis une source d'attaque (le trafic venant d'Internet, par exemple). Ils peuvent se trouver derrière plusieurs couches de proxys, répartiteurs de charge et contrôleurs d'entrée, et se multiplier automatiquement sans prévenir.

Des outils open source comme [Cilium Hubble](https://github.com/cilium/hubble) et [kubeshark](https://github.com/kubeshark/kubeshark) aident à visualiser la surface d'attaque des déploiements Kubernetes et des maillages de services.

## Repérer et cartographier la surface d'attaque

Commencez par une description de référence, avec un schéma et des notes. Passez quelques heures à relire les documents de conception et d'architecture du point de vue d'un attaquant. Lisez le code source et repérez les points d'entrée et de sortie :

- Formulaires et champs de l'interface
- En-têtes HTTP et cookies
- API
- Fichiers
- Bases de données
- Autres stockages locaux
- E-mails et autres messages
- Arguments d'exécution
- ...Vos points d'entrée et de sortie

Le nombre de points d'attaque peut vite atteindre des milliers. Pour que cela reste gérable, divisez le modèle en types selon la fonction, la conception et la technologie :

- Points d'entrée de connexion et d'authentification
- Interfaces d'administration
- Fonctions de consultation et de recherche
- Formulaires de saisie (CRUD)
- Processus métier
- Interfaces et API transactionnelles
- Interfaces et API de commande et de surveillance
- Interfaces avec d'autres applications ou systèmes
- ...Vos types

Repérez aussi les données de valeur (confidentielles, sensibles, réglementées), en interrogeant développeurs et utilisateurs, puis en relisant le code source.

Vous pouvez aussi vous faire une idée de la surface d'attaque en scannant l'application. Pour une application web, des outils comme [ZAP](https://www.zaproxy.org/), [Arachni](http://arachni-scanner.com/), [Skipfish](http://code.google.com/p/skipfish/) ou [w3af](https://docs.w3af.org), ou l'un des nombreux outils et services commerciaux de test dynamique, parcourent l'application et recensent ce qui est accessible par le web. Certains pare-feu applicatifs (WAF) peuvent aussi exporter un modèle des points d'entrée.

Vérifiez et complétez votre compréhension en suivant quelques cas d'usage principaux : créer un compte, se connecter, chercher un article, passer une commande, la modifier, etc. Suivez le contrôle et les données dans le système : comment l'information est validée, où elle est stockée, quelles ressources sont touchées et quels autres systèmes interviennent. L'analyse de la surface d'attaque et la [modélisation des menaces](https://owasp.org/www-community/Application_Threat_Modeling) se nourrissent l'une l'autre : un changement de surface doit déclencher une modélisation, et celle-ci aide à comprendre la surface.

Au départ, le modèle peut être approximatif et incomplet, surtout si vous n'avez jamais travaillé sur la sécurité de l'application. Complétez-le à mesure que vous approfondissez l'analyse ou que vous connaissez mieux l'application.

## Mesurer et évaluer la surface d'attaque

Une fois la carte établie, repérez les zones à haut risque. Concentrez-vous sur les points d'entrée à distance, comme les interfaces avec des systèmes externes et Internet, surtout là où le système permet un accès public et anonyme.

- Code exposé au réseau, surtout à Internet
- Formulaires web
- Fichiers venant de l'extérieur du réseau
- Interfaces rétrocompatibles avec d'autres systèmes : anciens protocoles, parfois ancien code et anciennes bibliothèques, difficiles à maintenir et à tester en plusieurs versions
- API sur mesure (protocoles, etc.), où les erreurs de conception et de mise en œuvre sont probables
- Code de sécurité : cryptographie, authentification, autorisation (contrôle d'accès) et gestion de session

C'est souvent là que vous êtes le plus exposé. Voyez ensuite quels contrôles compensatoires vous avez, comme les pare-feu réseau et applicatifs et les systèmes de détection ou de prévention d'intrusion.

Michael Howard, de Microsoft, et d'autres chercheurs ont mis au point une méthode pour mesurer la surface d'attaque d'une application et suivre son évolution : le [Relative Attack Surface Quotient (RSQ)](https://www.cs.cmu.edu/~wing/publications/Howard-Wing03.pdf). On calcule un score global, puis on le mesure à chaque changement du système ou de son déploiement. Des chercheurs de Carnegie Mellon en ont tiré une façon formelle de calculer une [métrique de surface d'attaque](https://www.cs.cmu.edu/~wing/publications/Howard-Wing03.pdf) pour de grands systèmes comme SAP. La surface y est la somme de tous les points d'entrée et de sortie, des canaux (les différentes façons dont des clients ou systèmes externes se connectent : ports TCP/UDP, points d'accès RPC, tubes nommés...) et des données non fiables. Ils appliquent ensuite un rapport entre dégâts possibles et effort pour repérer les zones à haut risque.

Déployer plusieurs versions d'une application, garder des fonctions inutilisées « au cas où », ou laisser d'anciennes sauvegardes et du code mort augmente la surface d'attaque. Utilisez une gestion de versions et une gestion rigoureuse des changements et de la configuration, pour que la surface réelle soit la plus proche possible de la surface théorique.

Les sauvegardes de code et de données, en ligne ou hors ligne, sont une partie importante mais souvent oubliée de la surface d'attaque. Écrire du code sûr et durcir l'infrastructure ne sert à rien si vous donnez tout aux attaquants faute de protéger vos sauvegardes.

## Gérer la surface d'attaque

Une fois la situation de départ connue, servez-vous-en pour repérer et gérer les risques à chaque changement. Demandez-vous :

- Qu'est-ce qui a changé ?
- Que faites-vous différemment ? (technologie, nouvelle approche…)
- Quelles failles avez-vous pu ouvrir ?

La première page web que vous créez agrandit nettement la surface d'attaque et introduit toutes sortes de nouveaux risques. Si vous y ajoutez un champ, ou une autre page semblable, vous agrandissez techniquement la surface, mais sans vraiment changer le profil de risque. Chacun de ces petits changements ressemble au précédent, sauf si vous suivez une nouvelle conception ou un nouveau framework.

Si vous ajoutez une page de même conception et de même technologie que les autres, il est facile de savoir combien de tests et de relecture elle demande. Une nouvelle API web ou un fichier envoyé depuis Internet ont un autre profil de risque : voyez si le changement entre dans une catégorie existante, et si les contrôles actuels s'appliquent. Sinon, il faut une évaluation plus approfondie, pour savoir quelles failles vous pourriez ouvrir et quelles protections ajouter.

Les changements de gestion de session, d'authentification et de mots de passe touchent directement la surface d'attaque et doivent être examinés. De même pour l'autorisation et le contrôle d'accès, surtout l'ajout ou la modification de rôles, d'administrateurs ou de fonctions très privilégiées, et pour le code qui gère le chiffrement et les secrets. C'est aussi le cas des changements profonds dans la validation des données, des grands changements d'architecture (couches, relations de confiance) et des changements techniques majeurs, comme un autre serveur web, une autre base de données ou un autre système d'exploitation.

Quand vous ajoutez des types d'utilisateurs, des rôles ou des niveaux de privilège, faites la même analyse. Croisez les types d'accès avec les données et fonctions, et cherchez les problèmes et incohérences. Il est important de savoir si le modèle d'accès est positif (refus par défaut) ou négatif (autorisation par défaut). Dans un modèle positif, une erreur dans ce qui est permis à un nouveau rôle se voit facilement. Dans un modèle négatif, il faut être bien plus attentif pour qu'un utilisateur n'accède pas à ce qui lui est interdit.

Cette évaluation peut être faite régulièrement, pendant la conception dans un projet séquentiel, par phases, en spirale ou en cascade, ou de façon continue et progressive en développement agile ou itératif.

La surface d'attaque grandit en général avec le temps, à mesure que vous ajoutez des interfaces, des types d'utilisateurs et des intégrations. Cherchez aussi à la réduire : simplifiez le modèle (moins de niveaux d'utilisateurs, pas de données confidentielles inutiles), désactivez les fonctions et interfaces inutilisées, et ajoutez des contrôles comme un pare-feu applicatif web (WAF) et une détection d'attaques en temps réel propre à l'application.

---

- Source : [OWASP Cheat Sheet Series, Attack Surface Analysis](https://cheatsheetseries.owasp.org/cheatsheets/Attack_Surface_Analysis_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

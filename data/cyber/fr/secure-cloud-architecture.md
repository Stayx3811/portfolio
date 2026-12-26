# Architecture cloud sécurisée

## Introduction

Cette fiche présente les modèles de sécurité courants et nécessaires pour concevoir et relire une architecture cloud. Chaque partie traite d'une consigne ou d'une décision de conception. Elle vise les systèmes de moyennes et grandes entreprises : certains éléments peuvent être superflus pour une petite organisation.

## Analyse de risques, modélisation des menaces et surface d'attaque

Pour toute architecture, comprendre les risques et les menaces est essentiel. Personne ne peut consacrer tout son budget ou tout son temps à la sécurité : il faut bien répartir ses moyens. L'entreprise doit donc évaluer les risques, modéliser les menaces et analyser la surface d'attaque, pour déterminer :

- Les menaces auxquelles l'application est exposée
- La probabilité qu'elles deviennent des attaques
- La surface que ces attaques pourraient viser
- L'impact, pour l'activité, d'une perte de données ou de fonctions

Tout cela est nécessaire pour bien cadrer la sécurité d'une architecture. Ces sujets méritent toutefois plus de détails : les liens ci-dessous permettent d'approfondir.

- [Threat Modeling Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Threat_Modeling_Cheat_Sheet.html)
- [Attack Surface Analysis Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Attack_Surface_Analysis_Cheat_Sheet.html)
- [CISA Cyber Risk Assessment](https://www.cisa.gov/sites/default/files/2023-02/22_1201_safecom_guide_to_cybersecurity_risk_assessment_508-r1.pdf)

## Composants publics et privés

### Stockage objet sécurisé

Un stockage objet offre en général ces options d'accès :

- Par les politiques intégrées de gestion des identités et des accès (IAM)
- Par des URL signées cryptographiquement et des requêtes HTTP
- Directement, avec un stockage public

#### Accès par IAM

L'accès est indirect, par un service géré ou autogéré qui tourne sur une infrastructure éphémère ou persistante. Celle-ci contient un identifiant IAM permanent du plan de contrôle, qui interagit avec le stockage au nom de l'utilisateur. Cette méthode convient quand l'application a d'autres interfaces ou systèmes de données, quand il faut masquer le plus possible le stockage, ou quand l'utilisateur final ne doit pas voir l'information (métadonnées). Combinée à une authentification web et à des journaux, elle permet de mieux suivre et contrôler les accès. Son principal risque est de dépendre de code ou de politiques écrits sur mesure, qui peuvent avoir des faiblesses.

| Pour | Contre |
|:------------------------------------:|:--------------------------------------------------:|
| Pas d'accès direct aux données | Risque d'une politique IAM trop large |
| Stockage objet invisible pour l'utilisateur | La perte de l'identifiant donne accès aux API du plan de contrôle |
| Accès identifiables et journalisables | Identifiants parfois écrits en dur |

Cette approche convient à des données utilisateur sensibles, mais demande de suivre rigoureusement les bonnes pratiques de développement et du cloud.

#### URL signées

Signer des URL consiste à générer, de façon statique ou dynamique, des URL qui garantissent cryptographiquement l'accès d'une entité à une ressource. C'est utile quand un accès direct à certains fichiers est nécessaire ou préférable, car le transfert ne coûte rien de plus. Réservez cette méthode à des données peu sensibles. Elle peut être sûre, mais a de vrais défauts : une injection reste possible si la génération de l'URL est faite sur mesure, dynamique et injectable, et toute personne qui a l'URL accède anonymement à la ressource. Il faut aussi décider si et quand l'URL expire, ce qui ajoute de la complexité.

| Pour | Contre |
|:-----------------------------------------:|:-----------------------------------------:|
| Accès à une seule ressource | Accès anonyme |
| Stockage objet peu visible pour l'utilisateur | Toute personne qui a l'URL peut accéder |
| Transfert de fichiers efficace | Injection possible avec du code sur mesure |

#### Stockage objet public

**Cette méthode est déconseillée pour stocker et distribuer des ressources**, et ne doit servir que pour des ressources publiques, génériques et non sensibles. Elle aide les attaquants à explorer votre environnement cloud, et toute donnée stockée ainsi, même brièvement, doit être considérée comme rendue publique.

| Pour | Contre |
|:-----------------------------------:|:------------------------------------:|
| Accès efficace à beaucoup de ressources | Accessible à tous, aucune confidentialité |
| Partage public simple | Accès aux objets sans authentification |
|  | Tout le système de fichiers est visible |
|  | Fuite accidentelle d'informations stockées |

### VPC et sous-réseaux

Les Virtual Private Clouds (VPC) et les sous-réseaux publics et privés divisent une application et son réseau en parties distinctes, ce qui ajoute des couches de sécurité. Contrairement à d'autres choix entre public et privé, une architecture mûre utilise en général la plupart de ces composants. Chacun est expliqué ci-dessous.

#### VPC

Un VPC crée une frontière réseau dans laquelle les composants peuvent communiquer, comme dans le réseau physique d'un centre de données. Il se compose de sous-réseaux publics et privés, et permet de :

- Séparer des applications entières dans un même compte cloud.
- Séparer les grands composants d'une application dans des VPC distincts, aux réseaux isolés.
- Séparer des copies d'une application utilisées pour différents clients ou jeux de données.

#### Sous-réseaux publics

Les sous-réseaux publics contiennent les composants exposés à Internet. Leur routage permet à ces composants de s'y connecter directement. Quelques usages :

- Ressources exposées au public, comme les applications web frontales.
- Premiers points de contact, comme les répartiteurs de charge et les routeurs.
- Points d'accès des développeurs, comme les [bastions](https://aws-quickstart.github.io/quickstart-linux-bastion/) (attention, ils peuvent être très peu sûrs s'ils sont mal conçus ou mal déployés).

#### Sous-réseaux privés

Les sous-réseaux privés contiennent les composants qui ne doivent pas avoir d'accès direct à Internet. Leur routage les relie en général aux sous-réseaux publics, pour recevoir le trafic de façon structurée et protégée. Ils conviennent très bien pour :

- Les bases et magasins de données.
- Les serveurs applicatifs et leurs systèmes de fichiers.
- Tout ce qui est trop sensible pour un accès direct à Internet.

#### Exemple d'architecture simple

Prenons l'architecture simple ci-dessous. Un VPC contient tous les composants de l'application, répartis dans des sous-réseaux selon leur rôle. Le parcours normal peut être :

1. Accéder à l'application par une passerelle Internet, une passerelle d'API ou un autre composant exposé.
2. Cette passerelle est reliée à un répartiteur de charge ou à un serveur web dans un sous-réseau public. Les deux ont des fonctions exposées au public et sont sécurisés en conséquence.
3. Ces composants communiquent avec leurs équivalents internes, base de données ou serveur applicatif, dans un VPC privé. Ces connexions sont plus limitées, pour empêcher un accès superflu à des systèmes internes parfois « mous ».

*Note : ce schéma laisse volontairement de côté le routage et l'IAM entre sous-réseaux, pour rester simple et indépendant du fournisseur.*

Cette architecture évite d'exposer directement à Internet des composants moins durcis ou des services plus risqués, comme les bases de données. Elle donne aussi un accès public aux fonctions courantes sans routage superflu. Elle est plus facile à sécuriser, en se concentrant sur les points d'entrée et en séparant les fonctions : les informations sensibles ou non publiques restent dans un sous-réseau privé, plus difficile à atteindre de l'extérieur.

## Frontières de confiance

Une frontière de confiance est une connexion entre composants où une décision de confiance doit être prise. Autrement dit, c'est le point où se rencontrent deux composants dont le niveau de confiance peut différer. L'échelle varie : de la confiance accordée aux utilisateurs d'une application jusqu'à la vérification de revendications entre des fonctions ou des composants cloud. En général, il suffit de faire confiance à chaque composant pour remplir son rôle correctement et de façon sûre. Les frontières se trouvent donc surtout entre composants cloud, et entre l'application et les tiers, comme les utilisateurs finaux et les fournisseurs.

Prenons l'architecture ci-dessous. Une passerelle d'API est reliée à une instance de calcul (éphémère ou persistante), qui accède à un stockage persistant. À côté, un serveur peut vérifier l'authentification, l'autorisation ou l'identité de l'appelant : c'est une représentation générique d'un système OAuth, IAM ou d'annuaire. Un serveur IAM éphémère contrôle en plus l'accès aux ressources stockées (avec une approche comme celle de la partie [Accès par IAM](#iam-access)). Comme le montrent les pointillés, il y a une frontière de confiance entre chaque composant de calcul, la passerelle d'API et le serveur d'identité, même si tous ces éléments peuvent se trouver dans la même application.

### Différents niveaux de confiance

L'architecte doit choisir une configuration de confiance selon des facteurs mesurables, comme le score de risque, la tolérance au risque ou le rythme du projet, et selon des objectifs de sécurité plus subjectifs. Les exemples suivants montrent ce qu'implique la confiance accordée à une ressource. Le niveau de menace de chaque ressource est indiqué par une couleur, du vert (sûr) au rouge (dangereux), pour montrer celles auxquelles il ne faut pas faire confiance.

#### 1. Aucune confiance

Dans ce modèle, aucun composant ne fait confiance à un autre, quels que soient sa criticité ou son niveau de menace. Il convient aux applications à très haut risque, qui contiennent des données très personnelles ou importantes, ou qui sont extrêmement critiques pour l'activité.

La passerelle d'API et les composants de calcul interrogent tous deux le serveur d'identité : aucune donnée échangée entre eux n'est considérée comme fiable, même quand ils sont côte à côte « à l'intérieur » de l'application. L'instance de calcul doit ensuite prendre une identité éphémère pour accéder au stockage, car elle n'a pas la confiance d'une ressource donnée, même si l'utilisateur a celle de l'instance.

Il n'y a pas non plus de confiance entre le serveur d'identité, le serveur IAM éphémère et chaque composant. Le schéma ne le montre pas, mais cela a d'autres conséquences, comme des contrôles plus stricts avant l'authentification et peut-être plus d'opérations cryptographiques.

Cette approche peut être nécessaire dans la finance, l'armée ou les infrastructures critiques. Il faut toutefois la recommander avec prudence, car elle pèse nettement sur les performances et la maintenance.

| Pour | Contre |
|:--------------------------------:|:---------------------:|
| Forte assurance de l'intégrité des données | Lent et peu efficace |
| Défense en profondeur | Compliqué |
|  | Sans doute plus cher |

#### 2. Confiance élevée

À l'opposé, tout est ici considéré comme fiable. L'entrée « dangereuse » de l'utilisateur est transmise presque directement à un composant très critique, et le serveur d'identité ne sert pas du tout. Une attaque a plus de chances de réussir, puisqu'aucun contrôle ne l'empêche. C'est aussi du gaspillage, car les serveurs d'identité et d'IAM éphémère ne remplissent pas vraiment leur rôle. *(Il peut s'agir de ressources partagées de l'entreprise, sous-utilisées.)*

Cette architecture n'a de sens que pour les applications les plus simples et les moins risquées. **N'utilisez pas cette configuration**, sauf s'il n'y a rien de sensible à protéger ou si l'efficacité est le seul critère. Faire confiance aux entrées de l'utilisateur n'est jamais conseillé, même dans une application peu risquée.

| Pour | Contre |
|:---------:|:-----------------------:|
| Efficace | Peu sûr |
| Simple | Gaspillage possible |
|  | Risque élevé de compromission |

#### 3. Confiance partielle

La plupart des applications utilisent une configuration de ce type. Grâce à l'analyse des risques et de la surface d'attaque, on fait raisonnablement confiance aux composants ou processus peu risqués, et on ne vérifie que si nécessaire. On évite ainsi de gaspiller des moyens de sécurité, tout en limitant la complexité et la perte d'efficacité.

Dans cet exemple, la passerelle d'API vérifie l'identité de l'utilisateur, puis transmet aussitôt la requête à l'instance de calcul, qui n'a pas à la vérifier de nouveau. Mais comme l'instance traite des entrées non fiables (en jaune, confiance partielle), elle doit quand même prendre une identité éphémère pour accéder au stockage.

Cette approche limite par nature les avantages et les inconvénients des deux précédentes. Elle convient à la plupart des applications, sauf si les besoins de l'activité imposent l'une des deux autres.

| Pour | Contre |
|:----------------------------------------:|:----------------------:|
| Sécurisé selon le risque | Lacunes de sécurité connues |
| Coût et efficacité liés à la criticité |  |

*Note : cette méthode s'écarte du Zero Trust. Pour approfondir, voir le [Zero Trust Maturity Model de la CISA](https://www.cisa.gov/sites/default/files/2023-04/zero_trust_maturity_model_v2_508.pdf)*.

## Outils de sécurité

### Pare-feu applicatif web

Un pare-feu applicatif web (WAF) surveille ou bloque les charges d'attaque courantes (comme les [XSS](https://owasp.org/www-community/attacks/xss/) et les [injections SQL](https://owasp.org/www-community/attacks/SQL_Injection)), ou n'autorise que certains types de requêtes. Utilisez-le comme première ligne de défense, aux points d'entrée comme les répartiteurs de charge ou les passerelles d'API, pour traiter un contenu malveillant avant qu'il n'atteigne le code. Les fournisseurs cloud tiennent à jour des règles de base qui bloquent ou surveillent les charges courantes :

- [AWS Managed Rules](https://docs.aws.amazon.com/waf/latest/developerguide/aws-managed-rule-groups-list.html)
- [GCP WAF Rules](https://cloud.google.com/armor/docs/waf-rules)
- [Azure Core Rule Sets](https://learn.microsoft.com/en-us/azure/web-application-firewall/ag/application-gateway-crs-rulegroups-rules?tabs=owasp32)

Ces règles sont volontairement génériques et ne couvrent pas toutes les attaques. Envisagez des règles adaptées à votre application :

- Limiter les routes aux points d'accès acceptables (contre l'aspiration de site)
- Ajouter des protections propres aux technologies choisies et aux points d'accès importants
- Limiter le débit des API sensibles

### Journalisation et surveillance

Une application vraiment sûre demande une journalisation et une surveillance. Les développeurs doivent savoir exactement ce qui se passe dans leur environnement, avec des alertes quand un système ne fonctionne pas comme prévu. En cas d'incident, les journaux doivent être assez détaillés pour suivre un attaquant dans toute l'application, et comprendre quelles actions ont touché quelles ressources. Tout cela peut coûter cher : discutez de l'équilibre entre risque et coût dès la mise en place.

#### Journalisation

Pour bien journaliser :

- Journalisez tous les appels HTTP de [couche 7](https://en.wikipedia.org/wiki/OSI_model), avec les en-têtes, les métadonnées de l'appelant et les réponses
    - Selon l'endroit (avant la terminaison TLS) et la sensibilité des données, le contenu peut ne pas être journalisé
- Journalisez les actions internes, avec leur auteur et ses permissions
- Transmettez un identifiant de trace pendant toute la vie de la requête, pour suivre les erreurs et les actions malveillantes
- Masquez ou retirez les données sensibles
    - Numéros de sécurité sociale, données de santé et autres données personnelles ne doivent pas être stockés dans les journaux

*Les responsables juridiques et de la conformité doivent donner leur avis sur la durée de conservation des journaux.*

#### Surveillance

Pour bien surveiller, ajoutez :

- Des alertes d'anomalie :
    - Erreurs HTTP 4xx et 5xx au-dessus d'un pourcentage de la normale
    - Mémoire, stockage ou CPU au-dessus ou en dessous d'un pourcentage de la normale
    - Lectures et écritures en base au-dessus ou en dessous d'un pourcentage de la normale
    - Appels de fonctions serverless au-dessus d'un pourcentage de la normale
- Des alertes sur les contrôles de santé en échec
- Des alertes sur les erreurs de déploiement ou les conteneurs qui redémarrent en boucle
- Des alertes ou des coupures sur les limites de coût

Le nombre et le type d'anomalies varient beaucoup d'une application à l'autre. Pour savoir ce qui est anormal, il faut une référence propre à l'environnement. Choisissez les pourcentages ci-dessus d'après elle, en tenant compte du risque et de la capacité de réaction de l'équipe.

Un WAF peut aussi compter les charges malveillantes, et parfois détecter une activité anormale.

### Protection contre les DDoS

Les fournisseurs cloud proposent des protections contre les DDoS, des plus simples aux plus avancées. Une protection simple s'obtient souvent avec un WAF, une limite de débit et des règles de blocage de routes. Une protection plus avancée peut demander un outil géré du fournisseur, par exemple :

- [AWS Shield](https://aws.amazon.com/shield/)
- [GCP Cloud Armor Managed Protection](https://cloud.google.com/armor/docs/managed-protection-overview)
- [Azure DDoS Protection](https://learn.microsoft.com/en-us/azure/ddos-protection/ddos-protection-overview)

La décision d'activer une protection avancée dépend du risque et de la criticité de l'application, des facteurs d'atténuation et du coût (qui peut être très faible au regard du budget d'une grande entreprise).

## Modèle de responsabilité partagée

Le modèle de responsabilité partagée aide les fournisseurs de services cloud (CSP) et les vendeurs de services à répartir clairement les responsabilités entre le développeur et le fournisseur. Il comporte plusieurs niveaux de contrôle, qui correspondent aux couches techniques. En général, les machines physiques et le centre de données relèvent du CSP. Selon le niveau de [gestion](#self-managed-tooling), le développeur est responsable de toute la pile à partir du système d'exploitation, ou seulement de quelques fonctions, de code ou d'administration.

On distingue souvent trois niveaux de service :

- Infrastructure as a Service ([IaaS](#iaas))
- Platform as a Service ([PaaS](#paas))
- Software as a Service ([SaaS](#saas))

*Il existe beaucoup d'autres catégories, laissées de côté pour rester simple et bref.*

Comme leur nom l'indique, la responsabilité du CSP correspond au niveau de « service » fourni. Chaque niveau a ses avantages et ses inconvénients.

### IaaS

En IaaS, le CSP maintient l'infrastructure et le développeur maintient tout le reste :

- Authentification et autorisation
- Stockage, accès et gestion des données
- Certaines tâches réseau (ports, NACL, etc.)
- Logiciels applicatifs

Ce modèle offre beaucoup de souplesse, mais il est plus complexe et en général plus cher que les autres. C'est aussi le plus proche des installations sur site, en recul dans les grandes entreprises. Il peut donc être plus facile d'y migrer une application que de la reconcevoir pour le cloud.

| Pour | Contre |
|:----------------------------:|:-------------------------:|
| Contrôle de la plupart des composants | Coût le plus élevé |
| Grande souplesse | Plus de maintenance |
| Transition facile depuis une installation sur site | Grande complexité |

**La responsabilité revient presque entièrement au développeur, et la sécurité aussi**. Contrôle d'accès réseau, vulnérabilités du système et de l'application, accès aux données, authentification et autorisation : une stratégie de sécurité IaaS doit tout couvrir. Cela donne un grand contrôle sur presque toute la pile, mais c'est très difficile à maintenir sans moyens suffisants pour les montées de version et les migrations de fin de vie. *(Les [mises à jour de sécurité autogérées](#update-strategy-for-self-managed-services) sont détaillées plus bas.)*

### PaaS

Le PaaS se situe entre l'IaaS et le SaaS. Le développeur contrôle :

- L'authentification et l'autorisation de l'application
- Logiciels applicatifs
- Le stockage externe des données

Il propose un hébergement de code prêt à l'emploi et des options de conteneurs. Une petite équipe ou un développeur peu expérimenté peut démarrer sans gérer des tâches plus complexes ou superflues. Il coûte en général moins que l'IaaS, tout en laissant un contrôle que le SaaS n'offre pas. Mais il a des limites propres à chaque offre, et des problèmes de compatibilité sont possibles, car le code doit fonctionner avec la bonne version du conteneur, du framework ou du langage.

La capacité de montée en charge dépend beaucoup du fournisseur et de la configuration, mais elle est souvent meilleure en PaaS, grâce aux conteneurs et à des systèmes de base communs et reproductibles. En IaaS, le développeur doit la construire lui-même ; en SaaS, elle dépend fortement de la plateforme.

| Pour | Contre |
|:------------------------------:|:------------------------------:|
| Plus facile à prendre en main et à maintenir | Problèmes de compatibilité possibles |
| Meilleure montée en charge | Limites propres à l'offre |

La sécurité à gérer soi-même est moins étendue qu'en IaaS. Le développeur gère toujours l'authentification et l'autorisation de l'application, et l'accès aux systèmes de données externes. Le CSP sécurise les conteneurs, les systèmes d'exploitation, les fichiers éphémères et certains contrôles réseau.

### SaaS

Le SaaS est un produit presque complet, que l'utilisateur final n'a qu'à configurer ou à personnaliser un peu. Il contrôle en général :

- La configuration, l'administration ou le code dans les limites du produit
- Certains accès, comme le choix des administrateurs
- Les connexions avec d'autres produits, par des permissions ou des intégrations

Toute la pile est contrôlée par le fournisseur (cloud ou éditeur), et le développeur ne fait que de petits réglages. Cela limite le coût et la maintenance, et les problèmes se règlent souvent avec le support du fournisseur, sans devoir diagnostiquer toute la pile.

| Pour | Contre |
|:--------------------------------:|:----------------------------------:|
| Peu de maintenance | Limité par les contraintes du fournisseur |
| Peu coûteux | Contrôle minimal |
| Support client et dépannage | Peu de visibilité et de supervision |

La sécurité du SaaS est à la fois la plus simple et la plus difficile, faute de contrôle. Le développeur ne gère que quelques fonctions : certains contrôles d'accès, la confiance et le partage de données avec les intégrations, et les conséquences de ses personnalisations. Le fournisseur contrôle toutes les autres couches. Les correctifs lui appartiennent donc : ils peuvent arriver tard ou ne pas atteindre le niveau attendu par l'utilisateur final. En revanche, ils ne lui demandent ni intervention ni moyens, ce qui réduit le coût et la maintenance.

*Note : avant de choisir une solution SaaS, demandez les attestations de l'entreprise et la preuve de sa conformité à des normes comme [ISO 27001](https://www.iso.org/standard/27001). Voici les pages d'attestation des principaux CSP.*

- [GCP](https://cloud.google.com/security/compliance/offerings)
- [AWS](https://aws.amazon.com/compliance/programs/)
- [Azure](https://servicetrust.microsoft.com/ViewPage/HomePageVNext)

### Outils autogérés

On peut aussi décrire ce modèle plus simplement, en plaçant les outils cloud sur une échelle de « gestion ». Un service entièrement géré laisse très peu à faire au développeur, à part un peu de code ou d'administration (SaaS) ; un système autogéré demande bien plus de maintenance (IaaS).

AWS illustre très bien cette différence, en situant ses produits sur cette échelle.

*Note : il est difficile de dire exactement à quel type appartient chaque offre (IaaS ou PaaS, par exemple). Cherchez à comprendre le modèle qui s'applique à l'outil que vous utilisez.*

#### Stratégie de mise à jour des services autogérés

Les outils autogérés demandent plus de travail aux développeurs et au support. Selon l'outil, il faut faire des mises à jour de version, mettre à jour des images comme les [AMI](https://docs.aws.amazon.com/AWSEC2/latest/UserGuide/AMIs.html) ou les [Compute Images](https://cloud.google.com/compute/docs/images), ou maintenir le système d'exploitation. Automatisez la mise à jour régulière des versions mineures ou des [images](https://docs.aws.amazon.com/systems-manager/latest/userguide/automation-tutorial-update-patch-golden-ami.html), et prévoyez du temps dans le développement pour renouveler les ressources vieillissantes.

#### Éviter les lacunes des services gérés

Un service géré apporte un certain niveau de sécurité, comme la mise à jour et la protection du matériel. Mais l'équipe de développement reste responsable de beaucoup d'aspects. Vérifiez que les développeurs savent ce qui leur revient selon l'outil choisi. En général, ils sont responsables, en partie ou entièrement, de :

- Authentification et autorisation
- La journalisation et la surveillance
- La sécurité du code ([OWASP Top 10](https://owasp.org/www-project-top-ten/))
- Les correctifs des bibliothèques tierces

La documentation du fournisseur précise qui est responsable de quoi, selon le service. Par exemple, pour les fonctions serverless :

- [AWS Lambda](https://docs.aws.amazon.com/lambda/latest/dg/lambda-security.html)
- [GCP Cloud Functions](https://cloud.google.com/functions/docs/securing)
- [Azure Functions](https://learn.microsoft.com/en-us/azure/architecture/serverless-quest/functions-app-security)

## Références

- [Secure Product Design](https://cheatsheetseries.owasp.org/cheatsheets/Secure_Product_Design_Cheat_Sheet.html)
- [CISA Security Technical Reference Architecture](https://www.cisa.gov/sites/default/files/publications/Cloud%20Security%20Technical%20Reference%20Architecture.pdf)

---

- Source : [OWASP Cheat Sheet Series, Cloud Architecture Security](https://cheatsheetseries.owasp.org/cheatsheets/Secure_Cloud_Architecture_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

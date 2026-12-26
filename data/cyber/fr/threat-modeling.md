# Modélisation des menaces

## Introduction

La modélisation des menaces est une notion importante pour les développeurs d'aujourd'hui. Cette fiche en donne une référence brève mais concrète, pour ceux qui débutent comme pour ceux qui veulent se rafraîchir la mémoire. Le [projet Threat Modeling](https://owasp.org/www-project-threat-modeling/) de l'OWASP en détaille d'autres aspects.

## Vue d'ensemble

En sécurité applicative, la modélisation des menaces est un processus structuré et reproductible, qui donne des informations utiles sur la sécurité d'un système. On modélise le système du point de vue de la sécurité, on en tire les menaces applicables, puis on décide comment y répondre. On se place du côté de l'adversaire, en cherchant comment un attaquant pourrait exploiter le système.

L'idéal est de la faire tôt dans le cycle de développement (SDLC), par exemple à la conception. On ne la fait pas une fois pour toutes : le modèle doit être maintenu, mis à jour et affiné en même temps que le système. Elle devrait s'intégrer naturellement au travail habituel de l'équipe, comme une étape normale et nécessaire, pas comme un ajout.

Selon le [Threat Modeling Manifesto](https://www.threatmodelingmanifesto.org/), elle doit répondre à ces quatre questions :

1. Sur quoi travaillons-nous ?
2. Qu'est-ce qui peut mal se passer ?
3. Qu'allons-nous y faire ?
4. Avons-nous fait un assez bon travail ?

Ces quatre questions servent de base aux quatre grandes phases décrites plus bas.

## Avantages

Avant de décrire le processus, une question : pourquoi modéliser les menaces ? Pourquoi ajouter du travail au développement ? Quels sont les bénéfices ? Voici quelques réponses.

### Repérer les risques tôt

On cherche les problèmes de sécurité possibles dès la conception. La sécurité est alors intégrée au système, au lieu d'être rajoutée après coup. C'est bien plus efficace que de trouver et corriger des failles une fois en production.

### Mieux sensibiliser à la sécurité

Une bonne modélisation demande de réfléchir de façon créative et critique à la sécurité et aux menaces d'une application précise. Elle pousse à « penser comme un attaquant » et à appliquer des connaissances générales à un contexte donné. C'est en général un travail d'équipe, où chacun partage ses idées et réagit à celles des autres. Les participants y apprennent beaucoup.

### Mieux voir le système évalué

Il faut bien connaître le système : flux de données, frontières de confiance et autres caractéristiques. Mieux voir un système et ses interactions est donc l'un des avantages de la modélisation.

## Répondre à chaque question

Il n'existe ni norme universelle ni « bonne » réponse pour tous les cas. La plupart des approches comportent toutefois, sous une forme ou une autre, la modélisation du système, l'identification des menaces et la réponse aux risques. En s'appuyant sur ces points communs et sur les quatre questions, cette fiche distingue quatre étapes : décomposer l'application, identifier et classer les menaces, les atténuer, puis relire et valider. D'autres méthodes suivent moins ce découpage, comme PASTA et OCTAVE, qui ont chacune leurs partisans passionnés.

### Modéliser le système

Cette étape répond à la question « que construisons-nous ? ». Sans comprendre un système, on ne peut pas savoir quelles menaces le concernent le plus : elle est donc la base de la suite. Plusieurs techniques existent, mais les diagrammes de flux de données (DFD) sont sans doute la plus courante.

Un DFD représente un système et ses interactions avec les données et d'autres entités, avec [quelques symboles simples](https://github.com/adamshostack/DFD3). On le crée avec un outil dédié comme [Threat Dragon de l'OWASP](https://github.com/OWASP/threat-dragon) ou le [Threat Modeling Tool de Microsoft](https://learn.microsoft.com/en-us/azure/security/develop/threat-modeling-tool), ou avec un outil de schémas généraliste comme [draw.io](https://draw.io). Pour une approche « as code », voir [pytm de l'OWASP](https://owasp.org/www-project-pytm/). Selon la taille et la complexité du système, il faut parfois plusieurs DFD, par exemple une vue d'ensemble et des diagrammes plus précis pour les sous-systèmes. Les outils ne sont pas indispensables : un tableau blanc suffit parfois, mais il vaut mieux garder les DFD sous une forme facile à stocker, à consulter et à mettre à jour.

Quelle que soit la méthode, le modèle doit montrer clairement les frontières de confiance, les flux, les stockages, les processus et les entités externes. Ce sont souvent des points d'attaque possibles, essentiels pour la suite.

On peut aussi utiliser le remue-méninges (brainstorming), efficace pour trouver des idées et découvrir le domaine du projet. Il implique davantage l'équipe, unifie les connaissances et le vocabulaire, donne une compréhension commune du domaine et fait vite ressortir les processus et dépendances clés. Son grand avantage est sa souplesse : il s'adapte à presque tous les cas, y compris la logique métier. Il est très utile quand des personnes moins techniques participent, car elles n'ont pas à connaître les éléments d'un DFD ni leurs règles.

Le remue-méninges implique tout le monde et améliore la communication et la compréhension des problèmes. Chacun peut contribuer, ce qui renforce le sentiment de responsabilité. Les participants définissent ensemble les termes clés et adoptent un langage commun, ce qui compte surtout dans les projets complexes où chaque équipe a son vocabulaire. L'équipe repère ainsi vite les processus métier essentiels et leurs liens.

Combiner ces résultats avec des techniques formelles aide à mieux comprendre le domaine et à mieux concevoir le système.

### Modéliser les menaces dans le cloud

La plupart des systèmes modernes sont hybrides ou conçus pour le cloud. Les techniques classiques (comme STRIDE ou les DFD) doivent souvent y être adaptées, car ces architectures introduisent :

- Des modèles de responsabilité partagée
- Des services gérés et des API
- Des questions de multilocation et de fédération d'identité
- Une infrastructure dynamique (IaC, serverless, conteneurs)

Ces systèmes sont distribués, orientés services et à responsabilité partagée, ce qui pose des questions particulières. La modélisation doit tenir compte de :

- **L'architecture cloud :** réseaux virtuels, rôles IAM, services gérés et espaces de stockage.
- **La responsabilité partagée :** savoir quels contrôles relèvent du fournisseur et lesquels relèvent du client.
- **Les environnements dynamiques :** orchestration de conteneurs, fonctions serverless et infrastructure éphémère.
- **La conformité et la localisation des données :** respecter les exigences de chaque juridiction et la vie privée.

Des cadres comme le [Well-Architected Framework, pilier sécurité](https://docs.aws.amazon.com/wellarchitected/latest/security-pillar/welcome.html) d'AWS peuvent servir de référence.

### Identifier les menaces

Une fois le système modélisé, on répond à la question « qu'est-ce qui peut mal se passer ? », à partir des éléments de la première étape : il s'agit d'identifier et de classer les menaces de ce système précis. Il existe beaucoup de sources et de techniques. Cette fiche prend STRIDE comme exemple mais, en pratique, on peut utiliser d'autres approches avec STRIDE ou à sa place.

STRIDE est une technique mûre et répandue, et un moyen mnémotechnique, créée par des employés de Microsoft. Elle regroupe les menaces en six catégories, et invite les ingénieurs à se demander systématiquement comment chacune pourrait se concrétiser dans le système évalué. Chaque menace viole une propriété de sécurité souhaitable :

| Catégorie de menace | Propriété violée | Exemples |
| --------------------------- | ----------------- | ----------------------------------------------------------------------------------------------------------- |
| **S**poofing (usurpation) | Authentification | Un attaquant vole le jeton d'authentification d'un utilisateur légitime et se fait passer pour lui. |
| **T**ampering (altération) | Intégrité | Un attaquant abuse de l'application pour modifier une base de données de façon non prévue. |
| **R**epudiation (répudiation) | Traçabilité | Un attaquant manipule les journaux pour cacher ses actions. |
| **I**nformation Disclosure (divulgation d'informations) | Confidentialité | Un attaquant extrait des données d'une base qui contient les comptes des utilisateurs. |
| **D**enial of Service (déni de service) | Disponibilité | Un attaquant bloque le compte d'un utilisateur légitime en multipliant les échecs d'authentification. |
| **E**levation of Privileges (élévation de privilèges) | Autorisation | Un attaquant modifie un JWT pour changer de rôle. |

STRIDE structure utilement la réponse à « qu'est-ce qui peut mal se passer ? ». L'approche est très souple et démarrer n'est pas compliqué : remue-méninges, tableau blanc ou même des [jeux](https://github.com/adamshostack/eop/) suffisent au début. Elle est intégrée à des outils répandus comme [Threat Dragon de l'OWASP](https://github.com/OWASP/threat-dragon) et le [Threat Modeling Tool de Microsoft](https://learn.microsoft.com/en-us/azure/security/develop/threat-modeling-tool). Comme elle reste assez générale, elle se combine bien avec des approches plus tactiques comme les kill chains ou [ATT&CK de MITRE](https://attack.mitre.org/) (voir [cet article](https://web.isc2ncrchapter.org/under-attck-how-mitres-methodology-to-find-threats-and-embed-counter-measures-might-work-in-your-organization/) sur l'usage conjoint de STRIDE et d'ATT&CK).

Les menaces identifiées, on les classe souvent. En théorie, ce classement est le produit de la probabilité d'une menace et de son impact. Une menace probable et très dommageable passe bien avant une menace improbable à l'impact modéré. Mais les deux valeurs sont parfois difficiles à calculer, et elles ignorent le travail nécessaire pour corriger. Certains préconisent d'en tenir compte dans une priorité unique.

### Répondre et atténuer

Avec une bonne compréhension du système et des menaces, on répond à « qu'allons-nous y faire ? ». Chaque menace doit avoir une réponse. Ces réponses ressemblent aux réponses aux risques, sans être identiques. [Adam Shostack](https://shostack.org/resources/threat-modeling) propose les suivantes :

- **Atténuer :** agir pour réduire la probabilité que la menace se concrétise.
- **Éliminer :** retirer simplement la fonction ou le composant qui cause la menace.
- **Transférer :** faire porter la responsabilité à une autre entité, comme le client.
- **Accepter :** ne rien faire de tout cela, car aucune de ces options n'est acceptable vu les besoins ou contraintes de l'activité.

Si vous choisissez d'atténuer, formulez des stratégies et documentez-les comme des exigences. Selon la complexité du système, la nature des menaces et la méthode utilisée (STRIDE ou autre), l'atténuation peut porter sur une catégorie entière ou sur une menace précise. Dans le premier cas, elle s'applique à toutes les menaces de la catégorie. Les stratégies doivent être concrètes, pas hypothétiques : on doit pouvoir vraiment les intégrer au système. Elles doivent être adaptées à l'application, mais des ressources comme l'[ASVS de l'OWASP](https://owasp.org/www-project-application-security-verification-standard/) et la [liste CWE de MITRE](https://cwe.mitre.org/index.html) aident à les formuler.

### Relire et valider

Enfin, on répond à « avons-nous fait un assez bon travail ? ». Le modèle doit être relu par toutes les parties prenantes, pas seulement les équipes de développement ou de sécurité. Points à vérifier :

- Le DFD (ou équivalent) reflète-t-il fidèlement le système ?
- Toutes les menaces ont-elles été identifiées ?
- Une réponse a-t-elle été décidée pour chaque menace identifiée ?
- Pour les menaces à atténuer, les stratégies ramènent-elles le risque à un niveau acceptable ?
- Le modèle est-il documenté formellement ? Les documents produits sont-ils accessibles à ceux qui ont « besoin d'en connaître » ?
- Les atténuations décidées peuvent-elles être testées ? Peut-on mesurer la réussite ou l'échec des exigences et recommandations ?

## La modélisation des menaces et l'équipe de développement

### Difficultés

Modéliser les menaces peut être difficile pour une équipe de développement. D'abord, beaucoup de développeurs manquent de connaissances et d'expérience en sécurité, ce qui les gêne pour utiliser les méthodes et pour identifier et modéliser les menaces. Sans formation ni bases solides, ils peuvent passer à côté de menaces ou mal évaluer leur risque.

Le processus peut aussi être complexe et long. Il demande une démarche systématique et une analyse approfondie, difficiles à concilier avec des délais serrés et la pression de livrer. Les équipes peuvent manquer d'outils et de moyens, d'où de la frustration et du découragement.

La communication et la collaboration entre services sont une autre difficulté. Sans bons échanges entre développeurs, sécurité et autres parties prenantes, la modélisation peut être incomplète ou mal orientée.

### Surmonter ces difficultés

Souvent, il suffit d'inviter des membres de l'équipe sécurité aux séances de modélisation, ce qui les améliore nettement. Ils apportent des connaissances indispensables pour identifier les menaces, analyser les risques et les atténuer. Leur expérience et leur connaissance des dernières techniques des cybercriminels aident l'équipe de développement à progresser. Ces séances communes créent aussi une culture de collaboration et d'entraide, et une approche plus complète de la sécurité.

Pour faire évoluer la situation, investissez dans des formations régulières à la sécurité, données par des experts et adaptées à l'équipe. Mettez aussi en place des processus et des outils qui simplifient et automatisent la modélisation : ils aident à identifier et à évaluer les menaces, et rendent le travail plus accessible et moins long.

Développez aussi une culture de la sécurité dans toute l'organisation, où la modélisation fait partie du cycle de développement (SDLC) au lieu d'être une charge de plus. Des revues régulières et des ateliers entre équipes améliorent la collaboration. La modélisation devient ainsi moins pesante, plus efficace, et vraiment utile à la sécurité des systèmes.

## Références

### Méthodes et techniques

Liste alphabétique des techniques :

- [LINDDUN](https://linddun.org/)
- [PASTA](https://cdn2.hubspot.net/hubfs/4598121/Content%20PDFs/VerSprite-PASTA-Threat-Modeling-Process-for-Attack-Simulation-Threat-Analysis.pdf)
- [STRIDE](<https://learn.microsoft.com/en-us/previous-versions/commerce-server/ee823878(v=cs.20)?redirectedfrom=MSDN>)
- [OCTAVE](https://insights.sei.cmu.edu/library/introduction-to-the-octave-approach/)
- [VAST](https://go.threatmodeler.com/vast-methodology-data-sheet)

### Outils

- [Cairis](https://github.com/cairis-platform/cairis)
- [draw.io](https://draw.io), voir aussi les [bibliothèques de modélisation des menaces](https://github.com/michenriksen/drawio-threatmodeling) pour cet outil
- [IriusRisk](https://www.iriusrisk.com/), avec une Community Edition gratuite
- [Microsoft Threat Modeling Tool](https://learn.microsoft.com/en-us/azure/security/develop/threat-modeling-tool)
- [OWASP's Threat Dragon](https://github.com/OWASP/threat-dragon)
- [OWASP's pytm](https://owasp.org/www-project-pytm/)
- [TaaC-AI](https://github.com/yevh/TaaC-AI), modélisation des menaces « as code » (TaaC) assistée par IA
- Threat Composer : [démo](https://awslabs.github.io/threat-composer), [dépôt](https://github.com/awslabs/threat-composer/)

### Références générales

- [Awesome Threat Modeling](https://github.com/hysnsec/awesome-threat-modelling), liste de ressources
- [Tactical Threat Modeling](https://safecode.org/wp-content/uploads/2017/05/SAFECode_TM_Whitepaper.pdf)
- [Threat Modeling: A Summary of Available Methods](https://insights.sei.cmu.edu/library/threat-modeling-a-summary-of-available-methods/)
- Threat modeling for builders, formation en ligne gratuite sur [AWS SkillBuilder](https://explore.skillbuilder.aws/learn/course/external/view/elearning/13274/threat-modeling-for-builders-workshop) et [AWS Workshop Studio](https://catalog.workshops.aws/threatmodel/en-US)
- [Threat Modeling Handbook](https://security.cms.gov/policy-guidance/threat-modeling-handbook)
- [Threat Modeling Process](https://owasp.org/www-community/Threat_Modeling_Process)
- [The Ultimate Beginner's Guide to Threat Modeling](https://shostack.org/resources/threat-modeling)

---

- Source : [OWASP Cheat Sheet Series, Threat Modeling](https://cheatsheetseries.owasp.org/cheatsheets/Threat_Modeling_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

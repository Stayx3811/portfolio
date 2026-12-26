# Autorisation

## Introduction

L'autorisation peut se définir comme « le fait de vérifier qu'une action ou un service demandé est approuvé pour une entité donnée » ([NIST](https://csrc.nist.gov/glossary/term/authorization)). Elle se distingue de l'authentification, qui vérifie l'identité d'une entité. Gardez ces distinctions en tête quand vous concevez et développez une solution logicielle. Un utilisateur authentifié (par exemple avec un nom d'utilisateur et un mot de passe) n'est souvent pas autorisé à accéder à toutes les ressources ni à faire toutes les actions techniquement possibles. Une application web peut par exemple avoir des utilisateurs ordinaires et des administrateurs, ces derniers pouvant faire des actions interdites aux premiers, pourtant authentifiés eux aussi. De plus, l'authentification n'est pas toujours nécessaire : un utilisateur non authentifié peut être autorisé à accéder à certaines ressources publiques, comme une image, une page de connexion ou même une application entière.

Cette fiche a pour but d'aider les développeurs à mettre en place une logique d'autorisation robuste, adaptée au contexte métier de l'application, maintenable et capable de passer à l'échelle. Ses conseils valent pour toutes les phases du cycle de développement et restent assez souples pour des environnements variés.

Les défauts de logique d'autorisation sont un vrai problème pour les applications web. Le contrôle d'accès défaillant (Broken Access Control) a été classé vulnérabilité web la plus préoccupante du [Top 10 2021 de l'OWASP](https://owasp.org/Top10/A01_2021-Broken_Access_Control/), avec une probabilité d'exploitation « élevée » selon le [programme CWE du MITRE](https://cwe.mitre.org/data/definitions/285.html). De plus, d'après [Veracode's State of Software Vol. 10](https://www.veracode.com/sites/default/files/pdf/resources/sossreports/state-of-software-security-volume-10-veracode-report.pdf), il compte parmi les risques du Top 10 les plus souvent impliqués dans des exploitations et des incidents, alors qu'il est l'un des moins répandus de ceux étudiés.

L'impact d'un défaut d'autorisation exploité varie beaucoup, dans sa forme comme dans sa gravité. Un attaquant peut lire, créer, modifier ou supprimer des ressources censées être protégées, et donc nuire à leur confidentialité, leur intégrité ou leur disponibilité. L'impact réel dépend toutefois de la criticité et de la sensibilité de ces ressources. Le coût pour l'entreprise peut aller de très faible à extrêmement élevé.

Des personnes extérieures non authentifiées comme des utilisateurs authentifiés (mais pas forcément autorisés) peuvent profiter des faiblesses d'autorisation. Une erreur de bonne foi ou une négligence peut permettre un contournement, mais il faut en général une intention malveillante pour que la menace se concrétise pleinement. L'élévation horizontale de privilèges (accéder aux ressources d'un autre utilisateur) est une faiblesse particulièrement courante dont un utilisateur authentifié peut profiter. Ces défauts peuvent permettre à des personnes malveillantes, internes ou externes, de voir, modifier ou supprimer des ressources sensibles de toute nature (enregistrements de base de données, fichiers statiques, données personnelles, etc.) ou de faire des actions, comme créer un compte ou passer une commande coûteuse, qui leur sont interdites. Et si la journalisation du contrôle d'accès est mal configurée, ces violations peuvent passer inaperçues, ou du moins ne pas pouvoir être attribuées à une personne ou à un groupe.

## Recommandations

### Appliquer le moindre privilège

Le moindre privilège est le principe qui consiste à n'accorder aux utilisateurs que les privilèges strictement nécessaires à leur travail. On l'applique surtout en administration système, mais il concerne aussi le développeur. Il doit s'appliquer horizontalement et verticalement. Par exemple, un comptable et un commercial peuvent être au même niveau hiérarchique et avoir pourtant besoin de ressources différentes. Le comptable n'a sans doute pas à accéder à la base clients, et le commercial n'a pas à voir les données de paie. De même, le responsable des ventes a probablement besoin de plus de droits que ses subordonnés.

Ne pas appliquer le moindre privilège peut compromettre la confidentialité de ressources sensibles. Les mesures se prennent surtout pendant la phase d'architecture et de conception (voir [CWE-272](https://cwe.mitre.org/data/definitions/272.html)), mais le principe doit être suivi tout au long du SDLC.

Points à considérer et bonnes pratiques :

- Pendant la conception, définissez les frontières de confiance. Listez les types d'utilisateurs du système, les ressources exposées et les opérations possibles sur ces ressources (lecture, écriture, mise à jour, etc.). Pour chaque combinaison de type d'utilisateur et de ressource, déterminez quelles opérations l'utilisateur doit pouvoir faire, selon son rôle ou d'autres attributs. Pour un système ABAC, prenez en compte toutes les catégories d'attributs. Par exemple, un commercial peut avoir besoin de la base clients depuis le réseau interne pendant les heures de travail, mais pas de chez lui à minuit.
- Écrivez des tests qui vérifient que les permissions définies à la conception sont bien appliquées.
- Une fois l'application déployée, revoyez régulièrement les permissions pour repérer l'accumulation de privilèges (« privilege creep ») : les droits réels ne doivent pas dépasser ceux définis à la conception, aux changements formellement approuvés près.
- Il est plus facile d'accorder des droits supplémentaires que d'en retirer à quelqu'un qui en profitait. Bien planifier le moindre privilège tôt dans le SDLC réduit le risque de devoir révoquer plus tard des permissions jugées trop larges.

### Refuser par défaut

Même quand aucune règle de contrôle d'accès ne correspond explicitement, l'application ne peut pas rester neutre face à une demande d'accès. Elle doit toujours décider, implicitement ou explicitement, de refuser ou d'autoriser. Des erreurs de logique ou autres peuvent survenir, surtout quand les besoins d'accès sont complexes ; il ne faut donc pas compter uniquement sur des règles explicites pour couvrir toutes les demandes possibles. Par sécurité, une application doit être configurée pour refuser l'accès par défaut.

Points à considérer et bonnes pratiques :

- Adoptez ce réflexe du refus par défaut pendant le développement initial et chaque fois que l'application expose une nouvelle fonction ou ressource. Il faut pouvoir justifier explicitement pourquoi une permission a été accordée à un utilisateur ou à un groupe, au lieu de supposer que l'accès va de soi.
- Certains frameworks ou bibliothèques refusent eux-mêmes par défaut, mais préférez une configuration explicite aux réglages par défaut. La logique et les valeurs par défaut d'un code tiers peuvent évoluer sans que le développeur en ait pleinement conscience ni en comprenne les effets sur son projet.
  
### Vérifier les permissions à chaque requête

Les permissions doivent être correctement vérifiées à chaque requête, qu'elle vienne d'un script AJAX, du serveur ou d'une autre source. La technologie utilisée doit permettre une configuration globale, à l'échelle de l'application, plutôt qu'une vérification à ajouter à la main sur chaque méthode ou classe. Un attaquant n'a besoin que d'une seule porte d'entrée. Un seul contrôle « oublié » suffit à compromettre la confidentialité ou l'intégrité d'une ressource. Vérifier les permissions sur la majorité des requêtes ne suffit pas. Voici des technologies qui aident à faire ces contrôles de façon constante :

- [Filtres Java/Jakarta EE](https://jakarta.ee/specifications/platform/8/apidocs/javax/servlet/Filter.html), dont les implémentations de [Spring Security](https://docs.spring.io/spring-security/site/docs/5.4.0/reference/html5/#servlet-security-filters)
- [Middleware in the Django Framework](https://docs.djangoproject.com/en/4.0/ref/middleware/)
- [.NET Core Filters](https://docs.microsoft.com/en-us/aspnet/core/mvc/controllers/filters?view=aspnetcore-3.1#authorization-filters)
- [Middleware in the Laravel PHP Framework](https://laravel.com/docs/8.x/middleware)

### Examiner à fond la logique d'autorisation des outils choisis, et ajouter la sienne si besoin

Les développeurs disposent aujourd'hui d'une masse de bibliothèques, de plateformes et de frameworks qui apportent une logique complexe et robuste avec peu d'efforts. Ce ne sont pas pour autant des remèdes à tous les problèmes : il faut les utiliser de façon responsable et réfléchie. Pour le contrôle d'accès, deux risques généraux comptent dans le choix d'un framework ou d'une bibliothèque : une mauvaise configuration (ou son absence) côté développeur, et les vulnérabilités dans les composants eux-mêmes (voir [A6](https://owasp.org/www-project-top-ten/OWASP_Top_Ten_2017/Top_10-2017_A6-Security_Misconfiguration) et [A9](https://owasp.org/www-project-top-ten/2017/A9_2017-Using_Components_with_Known_Vulnerabilities.html) pour des conseils généraux).

Même dans une application développée avec soin, une vulnérabilité dans un composant tiers peut permettre de contourner les contrôles d'autorisation. Cela ne concerne pas que les projets peu éprouvés ou mal maintenus : les bibliothèques et frameworks les plus robustes et populaires sont touchés aussi. Écrire un logiciel complexe et sûr est difficile. Même les développeurs les plus compétents, sur des projets de qualité, font des erreurs. Partez du principe que tout composant tiers *peut* présenter une vulnérabilité d'autorisation, maintenant ou plus tard. Points importants :

- Créez, maintenez et suivez des processus pour détecter les composants vulnérables et y réagir.
- Intégrez des outils comme [Dependency Check](https://owasp.org/www-project-dependency-check/) au SDLC, et pensez à vous abonner aux flux des éditeurs, à [la NVD](https://nvd.nist.gov/vuln/data-feeds) ou à d'autres sources utiles.
- Appliquez la défense en profondeur. Ne comptez pas sur un seul framework, une seule bibliothèque, technologie ou mesure pour garantir le contrôle d'accès.

Une mauvaise configuration, ou son absence totale, est l'autre grande cause d'autorisation défaillante liée aux composants. Ce sont en général des outils polyvalents destinés à un large public. Hormis les cas les plus simples, il faut les adapter ou les compléter par une logique propre à l'application ou à l'environnement. C'est encore plus vrai pour les exigences de sécurité, dont l'autorisation. Points de configuration à surveiller :

- Prenez le temps de bien comprendre toute technologie sur laquelle repose votre logique d'autorisation. Analysez ses capacités en gardant en tête que *la logique d'autorisation fournie par le composant peut être insuffisante pour les exigences de sécurité propres à votre application*. S'appuyer sur une logique toute faite est pratique, mais cela ne veut pas dire qu'elle suffit. Une logique d'autorisation sur mesure peut très bien être nécessaire.
- Ne laissez pas les capacités d'une bibliothèque, d'une plateforme ou d'un framework dicter vos besoins d'autorisation. Décidez d'abord de vos besoins, puis évaluez les composants tiers à leur lumière.
- Ne vous reposez pas sur les configurations par défaut.
- Testez la configuration. Ne supposez pas qu'un réglage fait sur un composant tiers marchera exactement comme prévu dans votre environnement. Une documentation peut être mal comprise, vague, dépassée ou simplement fausse.

### Préférer le contrôle d'accès par attributs et relations au RBAC

En génie logiciel, deux formes de contrôle d'accès sont très répandues : le contrôle d'accès basé sur les rôles (RBAC) et celui basé sur les attributs (ABAC). Un troisième modèle, plus récent, gagne en popularité : le contrôle d'accès basé sur les relations (ReBAC). Le choix entre ces modèles a de lourdes conséquences sur tout le SDLC et doit se faire le plus tôt possible.

- Le RBAC accorde ou refuse l'accès selon les rôles attribués à l'utilisateur. Les permissions ne sont pas données directement à une entité : elles sont associées à un rôle, et l'entité hérite des permissions de ses rôles. En général, la relation entre rôles et utilisateurs peut être de plusieurs à plusieurs, et les rôles peuvent être hiérarchisés.

- L'ABAC peut se définir comme un modèle où « les demandes d'un sujet pour réaliser des opérations sur des objets sont accordées ou refusées selon les attributs du sujet, ceux de l'objet, les conditions de l'environnement, et un ensemble de politiques exprimées à partir de ces attributs et conditions » ([NIST SP 800-162](https://nvlpubs.nist.gov/nistpubs/SpecialPublications/NIST.SP.800-162.pdf), p. 7). Selon ce document, un attribut est simplement une caractéristique représentée par un couple nom et valeur, affectée à un sujet, à un objet ou à l'environnement. Le poste, l'heure, le nom d'un projet, l'adresse MAC ou la date de création ne sont que quelques exemples, qui montrent la souplesse des implémentations ABAC.

- Le ReBAC accorde l'accès selon les relations entre les ressources. Par exemple, seul l'auteur d'une publication peut la modifier. C'est particulièrement utile dans les réseaux sociaux comme Twitter ou Facebook, où les utilisateurs veulent limiter l'accès à leurs données (tweets ou publications) aux personnes de leur choix (amis, famille, abonnés).

Le RBAC a une longue histoire et reste populaire auprès des développeurs, mais l'ABAC et le ReBAC sont en général préférables pour développer une application. Leurs avantages sur le RBAC :

- **Une logique booléenne fine et complexe**. En RBAC, la décision dépend de la présence ou non de rôles : la principale caractéristique prise en compte est le ou les rôles de l'entité. Une logique aussi simple gère mal les décisions au niveau de l'objet ou horizontales, et celles qui dépendent de plusieurs facteurs.

    - L'ABAC élargit beaucoup le nombre et le type de caractéristiques utilisables. Un « rôle » ou une fonction peut être l'un des attributs d'un sujet, mais il n'a pas à être considéré seul, ni même à l'être s'il n'est pas pertinent pour l'accès demandé. L'ABAC peut aussi intégrer des attributs d'environnement et d'autres attributs dynamiques, comme l'heure, le type d'appareil ou la position géographique. Refuser l'accès à une ressource sensible en dehors des heures de travail, ou à un utilisateur qui n'a pas suivi récemment une formation obligatoire : l'ABAC répond à ces besoins, le RBAC y peine. L'ABAC applique donc mieux le principe du moindre privilège que le RBAC.
    - Le ReBAC, qui permet d'attribuer des relations directement entre objets et utilisateurs (et pas seulement un rôle), autorise des permissions fines. Certains systèmes gèrent aussi des opérateurs comme AND et NOT, pour exprimer des règles du type « si cet utilisateur a la relation X mais pas la relation Y avec l'objet, accorder l'accès ».

- **Robustesse**. Dans un grand projet ou avec beaucoup de rôles, on oublie ou on rate facilement un contrôle de rôle ([OWASP C7: Enforce Access Controls](https://owasp.org/www-project-proactive-controls/v3/en/c7-enforce-access-controls)). On accorde alors trop d'accès, ou trop peu. C'est particulièrement vrai quand l'implémentation RBAC n'a pas de hiérarchie de rôles et qu'il faut enchaîner plusieurs contrôles pour obtenir l'effet voulu (par exemple `if(user.hasAnyRole("SUPERUSER", "ADMIN", "ACCT_MANAGER"))` ).
- **Rapidité**. En RBAC, une « explosion des rôles » survient quand un système en définit trop. Si les identifiants et les rôles voyagent dans des en-têtes HTTP, dont la taille est limitée, la place peut manquer pour tous les rôles. On peut contourner le problème en n'envoyant que l'identifiant de l'utilisateur, l'application récupérant ensuite ses rôles, mais cela augmente la latence de chaque requête.
- **Locataires multiples et demandes entre organisations**. Le RBAC convient mal quand des organisations ou des clients distincts doivent accéder au même ensemble de ressources protégées. Il faudrait des méthodes très lourdes, comme configurer des règles pour chaque client d'un environnement multilocataire, ou provisionner à l'avance les identités pour les demandes entre organisations ([OWASP C7](https://owasp.org/www-project-proactive-controls/v3/en/c7-enforce-access-controls) ; [NIST SP 800-162](https://nvlpubs.nist.gov/nistpubs/SpecialPublications/NIST.SP.800-162.pdf)). À l'inverse, tant que les attributs sont définis de façon cohérente, l'ABAC permet que les décisions soient « exécutées et administrées dans la même infrastructure ou dans des infrastructures séparées, tout en gardant un niveau de sécurité adapté » ([NIST SP 800-162](https://nvlpubs.nist.gov/nistpubs/SpecialPublications/NIST.SP.800-162.pdf), p. 6).
- **Facilité de gestion**. Mettre en place le RBAC est souvent plus simple au départ, mais cet avantage disparaît vite quand le système grandit. Au début, quelques rôles simples, comme User et Admin, peuvent suffire, mais cela ne dure guère dans une application en production. Plus les rôles se multiplient, plus les tests et les audits, indispensables pour avoir confiance dans le code et sa logique, deviennent difficiles ([OWASP C7](https://owasp.org/www-project-proactive-controls/v3/en/c7-enforce-access-controls)). À l'inverse, l'ABAC et le ReBAC sont bien plus expressifs, intègrent des attributs et une logique booléenne plus proches des besoins réels, sont plus faciles à faire évoluer, et poussent à séparer la gestion des politiques de leur application et du provisionnement des identités ([NIST SP 800-162](https://nvlpubs.nist.gov/nistpubs/SpecialPublications/NIST.SP.800-162.pdf) ; voir aussi [XACML-V3.0](https://docs.oasis-open.org/xacml/3.0/xacml-3.0-core-spec-os-en.html), un standard qui met ces avantages en avant)

### Rendre les identifiants d'objets inaccessibles même devinés, et infalsifiables

Une application expose souvent les identifiants internes de ses objets (numéro de compte, clé primaire en base de données) qui servent à les retrouver. Cet identifiant peut apparaître dans un paramètre d'URL, une variable de chemin, un champ de formulaire « caché » ou ailleurs. Par exemple :

```https://mybank.com/accountTransactions?acct_id=901```

D'après cette URL, on peut raisonnablement supposer que l'application renvoie une liste d'opérations, limitée au compte indiqué dans le paramètre `acct_id`. Mais que se passe-t-il si l'utilisateur remplace la valeur de `acct_id` par une autre, comme `523` ? Pourra-t-il voir les opérations d'un compte qui n'est pas le sien ? Si ce n'est pas le cas, l'échec vient-il simplement de ce que le compte « 523 » n'existe pas, ou d'un contrôle d'accès refusé ? L'exemple est simplifié, mais il illustre une faille très courante : [CWE 639: Authorization Bypass Through User-Controlled Key](https://cwe.mitre.org/data/definitions/639.html). Son exploitation peut permettre de contourner l'autorisation, d'élever ses privilèges horizontalement et, moins souvent, verticalement (voir [CWE-639](https://cwe.mitre.org/data/definitions/639.html)). C'est aussi une forme d'Insecure Direct Object Reference (IDOR). Les paragraphes suivants décrivent cette faiblesse et les protections possibles.

 Dans cet exemple, l'identifiant était visible et facile à modifier, mais aussi assez prévisible, peut-être séquentiel. On peut masquer ces identifiants ou les rendre aléatoires pour qu'ils soient difficiles à deviner, mais cela ne suffit en général pas. Un utilisateur ne doit pas accéder à une ressource sans permission simplement parce qu'il a deviné et modifié son identifiant dans un paramètre ou ailleurs. Plutôt que de compter sur la sécurité par l'obscurité, contrôlez l'accès aux objets, aux identifiants, ou aux deux. Protections conseillées :

- Évitez d'exposer les identifiants quand c'est possible. Certains objets, comme les détails du compte, doivent pouvoir être retrouvés à partir de l'identité et des attributs de l'utilisateur authentifié (par exemple avec un JSON Web Token (JWT) bien sécurisé ou une session côté serveur).
- Utilisez des références indirectes, propres à l'utilisateur ou à la session, avec un outil comme [OWASP ESAPI](https://owasp.org/www-project-enterprise-security-api/) (voir [OWASP 2013 Top 10 - A4 Insecure Direct Object References](https://wiki.owasp.org/index.php/Top_10_2013-A4-Insecure_Direct_Object_References))
- Contrôlez l'accès à *chaque* requête, pour l'objet ou la fonction *précise* demandée. Avoir accès à un objet d'un certain type ne donne pas accès à tous les objets de ce type.

### Contrôler aussi l'accès aux ressources statiques

La protection des ressources statiques est souvent oubliée, ou éclipsée par d'autres préoccupations. Les bases de données reçoivent à juste titre beaucoup d'attention, mais les ressources statiques doivent aussi être protégées. Le problème touche tous les sites et applications web, mais ces dernières années, ce sont surtout les stockages cloud mal sécurisés (comme les buckets Amazon S3) qui ont fait parler d'eux. Points à prendre en compte :

- Intégrez les ressources statiques à vos politiques de contrôle d'accès. La protection dépend beaucoup du contexte : certaines peuvent être publiques, d'autres ne doivent être accessibles qu'avec un ensemble très restreint d'attributs d'utilisateur et d'environnement. Il est donc essentiel de savoir quel type de données elles exposent. Voyez s'il faut une classification formelle des données, intégrée au contrôle d'accès (présentation [ici](https://resources.infosecinstitute.com/information-and-asset-classification/)).
- Sécurisez les services cloud qui stockent ces ressources avec les options et outils du fournisseur. Consultez sa documentation (voir les conseils d'[AWS](https://aws.amazon.com/premiumsupport/knowledge-center/secure-s3-resources/), de [Google Cloud](https://cloud.google.com/storage/docs/best-practices#security) et d'[Azure](https://docs.microsoft.com/en-us/azure/storage/blobs/security-recommendations)).
- Si possible, protégez les ressources statiques avec la même logique et les mêmes mécanismes de contrôle d'accès que le reste de l'application.

### Vérifier que l'autorisation est contrôlée au bon endroit

Ne comptez jamais sur un contrôle d'accès côté client. Il peut améliorer l'expérience utilisateur, mais ne doit jamais décider de l'accès à une ressource, car la logique côté client est souvent facile à contourner. Le contrôle doit se faire côté serveur, à la passerelle ou dans une fonction serverless (voir [OWASP ASVS 4.0.3, V1.4.1 et V4.1.1](https://raw.githubusercontent.com/OWASP/ASVS/v4.0.3/4.0/OWASP%20Application%20Security%20Verification%20Standard%204.0.3-en.pdf))

### Échouer proprement quand l'autorisation est refusée

Un contrôle d'accès refusé est normal dans une application sécurisée : prévoyez ces échecs et traitez-les de façon sûre. Mal traités, ils peuvent laisser l'application dans un état imprévisible ([CWE-280: Improper Handling of Insufficient Permissions or Privileges](https://cwe.mitre.org/data/definitions/280.html)). Recommandations :

- Traitez toutes les exceptions et tous les refus d'accès, même s'ils paraissent improbables ([OWASP Top Ten Proactive Controls C10: Handle all errors and exceptions](https://owasp.org/www-project-proactive-controls/v3/en/c10-errors-exceptions)). L'application n'a pas toujours à « corriger » un refus : un simple message ou un code HTTP suffit souvent.
- Centralisez le traitement des refus d'accès.
- Vérifiez le traitement des exceptions et des échecs d'autorisation. Même improbables, ils ne doivent pas mettre le logiciel dans un état instable qui permettrait de contourner l'autorisation.
- N'exposez pas d'informations sensibles, comme des journaux système ou des données de débogage, dans les messages d'erreur. Mal configurés, ils peuvent agrandir la surface d'attaque. ([CWE-209: Generation of Error Message Containing Sensitive Information](https://cwe.mitre.org/data/definitions/209.html))

### Journaliser correctement

La journalisation est l'un des contrôles de détection les plus importants ; son insuffisance figure parmi les risques les plus critiques du [Top Ten 2021 de l'OWASP](https://owasp.org/Top10/A09_2021-Security_Logging_and_Monitoring_Failures/). De bons journaux détectent une activité malveillante, mais sont aussi précieux pour enquêter après un incident, régler des problèmes de contrôle d'accès et faire des audits. On l'oublie facilement à la conception, mais elle doit être présente à toutes les phases du SDLC. Recommandations :

- Utilisez des formats cohérents et bien définis, faciles à analyser. Selon [OWASP Top Ten Proactive Controls C9](https://owasp.org/www-project-proactive-controls/v3/en/c9-security-logging), [Apache Logging Services](https://logging.apache.org/) est un exemple de projet compatible avec de nombreux langages et plateformes
- Choisissez bien la quantité d'informations à journaliser, selon l'environnement et les besoins de l'application. Trop comme trop peu peut être une faiblesse (voir [CWE-778](https://cwe.mitre.org/data/definitions/778.html) et [CWE-779](https://cwe.mitre.org/data/definitions/779.html)). Avec trop peu, une activité malveillante peut passer inaperçue et l'analyse après incident perd beaucoup de son efficacité. Avec trop, on consomme des ressources, on multiplie les faux positifs et on risque de journaliser inutilement des données sensibles.
- Synchronisez les horloges et fuseaux horaires de tous les systèmes. La précision est essentielle pour reconstituer une attaque, pendant et après l'incident.
- Envisagez d'envoyer les journaux vers un serveur centralisé ou un SIEM.

### Écrire des tests unitaires et d'intégration pour l'autorisation

Les tests unitaires et d'intégration sont essentiels pour vérifier que l'application se comporte comme prévu, de façon constante malgré les changements. Une faille de contrôle d'accès peut être subtile, surtout quand les exigences sont complexes, et une petite erreur de logique ou de configuration peut avoir des conséquences graves. Ces tests ne remplacent pas un test de sécurité ou d'intrusion dédié (voir l'excellent guide [OWASP WSTG 4.5](https://owasp.org/www-project-web-security-testing-guide/v42/4-Web_Application_Security_Testing/05-Authorization_Testing/README)), mais ils réduisent le nombre de failles qui arrivent en production. Ils attrapent bien les problèmes les plus évidents, moins les attaques élaborées ([OWASP SAMM: Security Testing](https://owaspsamm.org/model/verification/security-testing/)).

Ils doivent reprendre beaucoup des notions de cette fiche. L'accès est-il refusé par défaut ? L'application s'arrête-t-elle proprement quand un contrôle d'accès échoue, même dans des conditions anormales ? Les politiques ABAC sont-elles bien appliquées ? Ils ne remplaceront jamais les tests manuels d'un expert, mais ils permettent de détecter et de corriger vite des problèmes, avec bien moins de moyens.

## Références

### ABAC

- [ABAC with Spring Security](https://dzone.com/articles/simple-attribute-based-access-control-with-spring)

- [What is ABAC? Implementation patterns and examples](https://www.osohq.com/learn/what-is-attribute-based-access-control-abac)

- [NIST Special Publication 800-162 Guide to Attribute Based Access Control (ABAC) Definition and Considerations](https://nvlpubs.nist.gov/nistpubs/SpecialPublications/NIST.SP.800-162.pdf)
  
- [NIST SP 800-178 A Comparison of Attribute Based Access Control (ABAC) Standards for Data Service Applications](https://nvlpubs.nist.gov/nistpubs/SpecialPublications/NIST.SP.800-178.pdf)
  
- [NIST SP 800-205 Attribute Considerations for Access Control Systems](https://nvlpubs.nist.gov/nistpubs/SpecialPublications/NIST.SP.800-205.pdf)

- [XACML-V3.0](https://docs.oasis-open.org/xacml/3.0/xacml-3.0-core-spec-os-en.html), un standard qui met ces avantages en avant

### Général

- [OWASP Application Security Verification Standard 4.0 (especially see V4: Access Control Verification Requirements)](https://raw.githubusercontent.com/OWASP/ASVS/v4.0.3/4.0/OWASP%20Application%20Security%20Verification%20Standard%204.0.3-en.pdf)

- [OWASP Web Security Testing Guide - 4.5 Authorization Testing](https://owasp.org/www-project-web-security-testing-guide/v42)

### Moindre privilège

- [Least Privilege](https://us-cert.cisa.gov/bsi/articles/knowledge/principles/least-privilege)

### RBAC

- [Role-Based Access Controls](https://csrc.nist.gov/CSRC/media/Publications/conference-paper/1992/10/13/role-based-access-controls/documents/ferraiolo-kuhn-92.pdf)

### ReBAC

- [Relationship-Based Access Control (ReBAC)](https://www.osohq.com/academy/relationship-based-access-control-rebac)
- [Google Zanzibar](https://zanzibar.academy/)

---

- Source : [OWASP Cheat Sheet Series, Authorization](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

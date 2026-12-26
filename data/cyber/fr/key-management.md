# Gestion des clés

## Introduction

Cette fiche aide les développeurs à gérer les clés cryptographiques de façon sûre dans une application. Il est important de documenter et d'harmoniser les règles et pratiques sur :

1. Le cycle de vie des clés (génération, distribution, destruction)
2. La compromission, la récupération et l'effacement des clés
3. Le stockage des clés
4. L'accord de clés

## Principes généraux

Définissez une stratégie cryptographique pour toute l'organisation, qui guide les développeurs des différentes applications et garantit que chacune respecte les exigences minimales et les bonnes pratiques.

Identifiez les besoins de votre application en cryptographie et en gestion de clés, et recensez tous les composants qui traitent ou stockent des clés.

## Choix des clés

Pour choisir les algorithmes de chiffrement et de gestion de clés, commencez par comprendre les objectifs de l'application.

Par exemple, si elle doit stocker des données de façon sûre, choisissez des algorithmes adaptés à la protection des données au repos. Si elle doit envoyer et recevoir des données, choisissez-les pour la protection des données en transit.

Nous donnons des conseils de choix selon les objectifs de l'application et de sécurité. Les développeurs commencent souvent par regarder ce que propose une bibliothèque.

Il faut pourtant analyser les besoins réels de l'application pour trouver la meilleure approche. Partez de ses objectifs de sécurité, qui orienteront le choix des protocoles. Par exemple, elle peut demander :

1. La confidentialité des données au repos et en transit.
2. L'authenticité de l'appareil final.
3. L'authenticité de l'origine des données.
4. L'intégrité des données en transit.
5. Des clés pour créer les clés de chiffrement des données.

Une fois ces besoins compris, les développeurs peuvent déterminer les protocoles et algorithmes nécessaires, puis définir les types de clés correspondants.

Il existe plusieurs types de clés et de certificats, par exemple :

1. **Chiffrement :** clés de chiffrement [symétriques](https://en.wikipedia.org/wiki/Symmetric-key_algorithm) et [asymétriques](https://en.wikipedia.org/wiki/Public-key_cryptography) (publique et privée).
2. **Authentification des appareils :** clés symétriques partagées à l'avance, certificats de confiance, ancres de confiance.
3. **Authentification de l'origine des données :** [HMAC](https://en.wikipedia.org/wiki/HMAC).
4. **Protection de l'intégrité :** [codes d'authentification de message](https://en.wikipedia.org/wiki/Message_authentication_code) (MAC).
5. **Clés de chiffrement de clés**.

### Algorithmes et protocoles

Selon `NIST SP 800-57 Part 1`, beaucoup d'algorithmes qui fournissent un service de sécurité utilisent une [fonction de hachage](https://en.wikipedia.org/wiki/Hash_function).

On en trouve dans les signatures numériques (`FIPS186`), les codes HMAC (`FIPS198`), les fonctions de dérivation de clés (`NIST Special Publications (SP) 800-56A, 800-56B, 800-56C and 800-108`) et les générateurs de nombres aléatoires (`NIST SP 800-90A`). Les fonctions de hachage approuvées sont définies dans `FIPS180`.

`NIST SP 800-57 Part 1` distingue trois grandes classes d'algorithmes approuvés : fonctions de hachage, algorithmes à clé symétrique et algorithmes à clé asymétrique. Elles se définissent par le nombre de clés utilisées.

La NSA a publié un rapport, [Commercial National Security Algorithm Suite 2.0](https://media.defense.gov/2025/May/30/2003728741/-1/-1/0/CSA_CNSA_2.0_ALGORITHMS.PDF), qui liste les algorithmes censés rester solides malgré les progrès de l'informatique quantique.

#### Fonctions de hachage cryptographiques

Elles n'ont pas besoin de clé. À partir d'une entrée parfois longue, elles produisent une empreinte assez courte, fondamentalement difficile à inverser (il est difficile de trouver une entrée qui donne une sortie donnée). Elles servent de briques à la gestion de clés, par exemple :

1. Pour l'authentification et l'intégrité des données (section 4.2.3) : la fonction de hachage est utilisée avec une clé pour générer un code d'authentification de message.
2. Pour réduire un message avant de générer ou de vérifier une signature numérique (section 4.2.4).
3. Pour dériver des clés dans les algorithmes d'établissement de clés (section 4.2.5).
4. Pour générer des nombres aléatoires déterministes (section 4.2.7).

#### Algorithmes à clé symétrique

Les algorithmes à clé symétrique (parfois dits à clé secrète) transforment les données d'une façon fondamentalement difficile à défaire sans connaître une clé secrète. La clé est « symétrique » car la même sert à une opération et à son inverse (chiffrement et déchiffrement, par exemple).

Une clé symétrique est souvent connue de plusieurs entités, mais elle ne doit pas être révélée à celles qui n'ont pas le droit d'accéder aux données protégées. Ces algorithmes servent, par exemple :

1. À la confidentialité des données (section 4.2.2) : la même clé chiffre et déchiffre.
2. À l'authentification et à l'intégrité (section 4.2.3), sous forme de codes d'authentification de message (MAC) : la même clé génère le MAC et le valide. Un MAC s'appuie en général sur un chiffrement symétrique ou une fonction de hachage cryptographique.
3. À l'établissement de clés (section 4.2.5).
4. Pour générer des nombres aléatoires déterministes (section 4.2.7).

#### Algorithmes à clé asymétrique

Les algorithmes à clé asymétrique, ou à clé publique, utilisent deux clés liées (une paire) : une clé publique et une clé privée. Tout le monde peut connaître la clé publique ; la clé privée doit rester sous le seul contrôle de l'entité qui « possède » la paire. Elles sont liées, mais connaître la clé publique ne révèle pas la clé privée. Ces algorithmes servent, par exemple :

1. À calculer des signatures numériques (section 4.2.4).
2. À établir du matériel cryptographique (section 4.2.5).
3. À générer des nombres aléatoires (section 4.2.7).

#### Codes d'authentification de message (MAC)

Un MAC assure l'authentification et l'intégrité des données. C'est une somme de contrôle cryptographique, qui garantit que les données n'ont pas changé et que le MAC a été calculé par l'entité attendue.

L'intégrité d'un message repose souvent sur des codes détecteurs d'erreurs, non cryptographiques, qu'un adversaire peut modifier à son avantage. Un mécanisme cryptographique approuvé, comme un MAC, réduit ce problème.

Le MAC peut aussi assurer au destinataire que l'émetteur détient la clé (qu'il est donc autorisé à l'avoir). On utilise souvent un MAC pour authentifier l'émetteur quand seules ces deux parties partagent la clé.

#### Signatures numériques

Les [signatures numériques](https://en.wikipedia.org/wiki/Digital_signature) assurent l'authentification, l'intégrité et la [non-répudiation](https://en.wikipedia.org/wiki/Non-repudiation). Elles s'utilisent avec une fonction de hachage, sur des données de toute longueur (jusqu'à une limite fixée par cette fonction).

`FIPS186` indique les algorithmes approuvés pour calculer des signatures numériques.

#### Clés de chiffrement de clés

Une clé symétrique d'enveloppement sert à chiffrer d'autres clés avec un algorithme symétrique. On l'appelle aussi clé de chiffrement de clés.

### Robustesse des clés

Voir `NIST SP 800-57` (Recommendation for Key Management) pour les recommandations sur la robustesse des clés selon l'algorithme. Suivez aussi ces bonnes pratiques :

1. Déterminez la résistance minimale aux attaques, en puissance de calcul, dont l'application a besoin. Tenez compte du niveau de vos adversaires, de la durée de protection des données, de leur lieu de stockage et de leur exposition. Vous en déduirez la longueur minimale de clé pour protéger les données toute leur vie. Voir `NIST SP 800-131a` pour choisir la longueur selon l'algorithme.
2. Pour stocker ou distribuer une clé, chiffrez-la toujours avec une clé de robustesse égale ou supérieure.
3. En passant à des [algorithmes à courbes elliptiques](https://en.wikipedia.org/wiki/Elliptic-curve_cryptography), choisissez une longueur de clé au moins équivalente à celle des autres algorithmes de votre système. Voir `NIST SP 800-57 Table 2`.
4. Définissez une stratégie cryptographique pour toute l'organisation, qui guide les développeurs des différentes applications et garantit que chacune respecte les exigences minimales et les bonnes pratiques.

### Gestion de la mémoire

Une clé gardée longtemps en mémoire peut s'y « graver ». On l'évite en la divisant en composants souvent renouvelés (`NIST SP 800-57`).

Prévoyez la perte ou la corruption du support mémoire qui contient les clés ou certificats, et leur récupération, selon `NIST SP 800-57`.

Prévoyez aussi la récupération après une corruption de la mémoire nécessaire aux systèmes de génération, d'enregistrement ou de distribution des clés et certificats, comme le conseille `NIST SP 800-57`.

### Confidentialité persistante

Les [clés éphémères](https://en.wikipedia.org/wiki/Ephemeral_key) peuvent assurer une confidentialité persistante (perfect forward secrecy) : la compromission de la clé de signature à long terme du serveur ne compromet pas les sessions passées. Voir la [fiche TLS](https://cheatsheetseries.owasp.org/cheatsheets/Transport_Layer_Security_Cheat_Sheet.html).

### Usage des clés

Selon le NIST, une clé ne doit en général servir qu'à un seul usage (chiffrement, authentification, enveloppement de clés, génération de nombres aléatoires ou signatures numériques, par exemple).

Il y a plusieurs raisons à cela :

1. Utiliser la même clé pour deux processus cryptographiques peut affaiblir la sécurité de l'un ou des deux.
2. Limiter l'usage d'une clé limite les dégâts si elle est compromise.
3. Certains usages se gênent entre eux. Par exemple, la durée de vie nécessaire peut différer selon l'usage, et la durée de conservation selon le type de données.

### Modules cryptographiques

Selon `NIST SP 800-133`, un module cryptographique est l'ensemble des matériels, logiciels ou micrologiciels qui mettent en œuvre des fonctions de sécurité (dont les algorithmes et la génération de clés), à l'intérieur d'un périmètre qui protège les clés.

## Bonnes pratiques du cycle de vie des clés

### Génération

Les clés doivent être générées dans un module cryptographique au moins conforme à `FIPS 140-2 or 140-3`. Appelons ce module le module générateur de clés.

Toute valeur aléatoire dont il a besoin doit être générée en son sein : le générateur de bits aléatoires doit se trouver dans le module, au moins conforme à `FIPS 140-2 or 140-3`, qui génère la clé.

Pour la protection, préférez les modules matériels aux modules logiciels.

### Distribution

Les clés générées doivent être transportées (si nécessaire) par des canaux sûrs, et utilisées par leur algorithme dans des modules au moins conformes à `FIPS 140-2 or 140-3`. Pour les détails, voir `NIST Special Paper 800-133`.

### Stockage

1. Les développeurs doivent savoir où les clés sont stockées dans l'application, et sur quels supports mémoire.
2. Les clés doivent être protégées en mémoire volatile comme persistante, et dans l'idéal traitées dans des modules cryptographiques sûrs.
3. Ne stockez jamais une clé en clair.
4. Stockez toutes les clés dans un coffre cryptographique, comme un [module matériel de sécurité](https://en.wikipedia.org/wiki/Hardware_security_module) (HSM) ou un service cryptographique isolé.
5. Si vous stockez des clés dans des appareils ou bases hors ligne, chiffrez-les avec des clés de chiffrement de clés (KEK) avant l'export. La KEK doit être au moins aussi robuste, en longueur et en algorithme, que les clés protégées.
6. Protégez l'intégrité des clés stockées (envisagez des algorithmes à double usage, qui assurent chiffrement et code d'authentification (MAC)).
7. Le code applicatif ordinaire ne doit jamais lire ni utiliser directement de clé : passez par des bibliothèques de gestion de clés.
8. Les clés et les opérations cryptographiques doivent rester dans le coffre scellé.
9. Tout le travail doit s'y faire (accès aux clés, chiffrement, déchiffrement, signature, etc.).

Pour un guide plus complet sur le stockage d'informations sensibles comme les clés, voir la fiche [Secrets Management Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Secrets_Management_Cheat_Sheet.html).

### Séquestre et sauvegarde

Des données chiffrées avec une clé perdue ne seront jamais récupérées. L'application doit donc pouvoir sauvegarder les clés de façon sûre, surtout si elle chiffre des données au repos pour longtemps.

La base qui stocke les clés sauvegardées doit être chiffrée avec un module au moins validé `FIPS 140-2 or 140-3`. Mettre des clés sous séquestre est parfois utile pour une enquête, ou pour les redonner à un utilisateur en cas de perte ou de corruption.

Ne mettez jamais sous séquestre une clé de signature numérique, mais envisagez-le pour les clés de chiffrement. L'[autorité de certification](https://en.wikipedia.org/wiki/Certificate_authority) (CA) ou le système qui fournit certificats et clés peut souvent s'en charger ; il faut parfois des API séparées pour que le système le fasse pour l'application.

### Traçabilité et audit

La traçabilité consiste à identifier qui a accès aux clés, ou les contrôle, pendant tout leur cycle de vie. Elle aide à prévenir les compromissions et à en réduire l'impact.

Dans l'idéal, aucun humain ne peut voir les clés. Au minimum, le système doit recenser toutes les personnes qui peuvent les voir en clair.

Un système plus élaboré peut aussi recenser toutes les personnes autorisées à accéder à une clé ou à la contrôler, en clair ou chiffrée.

La traçabilité a trois grands avantages :

1. Elle aide à déterminer quand une compromission a pu avoir lieu et qui a pu être impliqué.
2. Elle protège des compromissions, car les personnes qui ont accès à la clé savent que cet accès est connu.
3. Après une compromission, elle est très utile pour savoir où la clé a servi et quelles données ou autres clés elle protégeait.

Certains principes aident à appliquer cette traçabilité. Ils ne valent pas forcément pour tous les systèmes ni tous les types de clés.

Pour les clés à long terme contrôlées par des humains :

1. Identifier chaque clé de façon unique.
2. Identifier l'utilisateur de la clé.
3. Noter les dates et heures d'utilisation, et les données protégées.
4. Identifier les autres clés protégées par une clé symétrique ou privée.

Deux types d'audit doivent être faits sur les systèmes de gestion de clés :

1. Le plan de sécurité et ses procédures doivent être audités régulièrement, pour vérifier qu'ils servent toujours la politique de gestion des clés (`NIST SP 800-57 Part 2`).
2. Les mécanismes de protection doivent être réévalués régulièrement : niveau de sécurité actuel et futur, et respect correct et efficace des politiques.

Tenez compte des nouvelles technologies et attaques. Vérifiez aussi, plus souvent, que les personnes qui utilisent, exploitent et maintiennent le système suivent toujours les procédures.

Un système cryptographique solide peut être compromis par des négligences humaines. Notez et examinez tout événement très inhabituel, qui peut indiquer une tentative d'attaque.

### Compromission et récupération des clés

La compromission d'une clé a ces conséquences :

1. En général, divulguer une clé de confidentialité (chiffrement) expose toutes les informations qu'elle a chiffrées à des entités non autorisées. Divulguer la clé de signature privée d'une autorité de certification permet à un adversaire de créer de faux certificats et de fausses listes de révocation (CRL).
2. Une atteinte à l'intégrité d'une clé signifie qu'elle est incorrecte : modifiée (volontairement ou non), remplacée par une autre, ou supprimée. Remplacer ou modifier une clé d'intégrité met en doute toutes les informations qu'elle protège : elles ont pu être fournies ou changées par une entité non autorisée qui connaît la clé. Remplacer une clé publique ou secrète qui servira plus tard à chiffrer peut permettre à une entité non autorisée, qui connaît la clé de déchiffrement, de lire les données chiffrées.
3. Une atteinte à l'association entre une clé et son usage ou son application signifie qu'elle pourrait servir au mauvais usage (établir des clés au lieu de signer, par exemple) ou à la mauvaise application, et compromettre les informations protégées.
4. Une atteinte à l'association entre une clé et son propriétaire, ou une autre entité, signifie qu'on ne peut plus garantir l'identité de celle-ci (on ne sait pas vraiment qui elle est) ni traiter correctement l'information (la déchiffrer avec la bonne clé, par exemple).
5. Une atteinte à l'association entre une clé et d'autres informations signifie que cette association n'existe plus, ou qu'elle porte sur la mauvaise « information ». Les services cryptographiques peuvent échouer, des informations être perdues ou leur sécurité compromise. Des mesures réduisent la probabilité ou les conséquences d'une compromission. L'effet ressemble à celui d'un ransomware, sauf qu'on ne peut pas payer la rançon pour récupérer la clé.

On applique en général ces procédures :

1. Limiter le temps pendant lequel une clé symétrique ou privée est en clair.
2. Empêcher les humains de voir en clair les clés symétriques et privées.
3. Limiter les clés symétriques et privées en clair à des conteneurs protégés physiquement : générateurs, dispositifs de transport et de chargement, modules cryptographiques et dispositifs de stockage de clés.
4. Contrôler que l'intégrité d'une clé, ou son association avec d'autres données, n'a pas été compromise. Par exemple, envelopper (chiffrer) les clés de façon à détecter toute modification non autorisée de l'enveloppe ou des associations.
5. Utiliser la confirmation de clé (voir NIST SP 800-57 Part 1, section 4.2.5.5) pour s'assurer que la bonne clé a bien été établie.
6. Mettre en place un suivi de chaque accès aux clés symétriques et privées en clair.
7. Contrôler cryptographiquement l'intégrité de la clé (avec un MAC ou une signature numérique, par exemple).
8. Utiliser des horodatages de confiance pour les données signées. i. Détruire les clés dès qu'elles ne sont plus nécessaires.
9. Créer un plan de reprise après compromission, surtout pour une autorité de certification.

Un plan de reprise est essentiel pour rétablir les services de sécurité après la compromission d'une clé. Il doit être documenté et facile d'accès.

Il doit contenir :

1. Le nom et les coordonnées des personnes à prévenir.
2. Le nom et les coordonnées des personnes chargées de la reprise.
3. La méthode de renouvellement des clés.
4. Un inventaire de toutes les clés et de leur usage (par exemple l'emplacement de tous les certificats du système).
5. La formation des personnes concernées aux procédures de reprise.
6. Le nom et les coordonnées de toutes les personnes nécessaires à la reprise.
7. Des règles imposant la vérification des révocations (pour réduire l'effet d'une compromission).
8. Le suivi du renouvellement (pour s'assurer que tout est fait pour toutes les clés touchées).
9. Toute autre procédure de reprise, par exemple :
    1. Inspecter physiquement l'équipement.
    2. Identifier toutes les informations peut-être compromises par l'incident.
    3. Identifier toutes les signatures peut-être invalides après la compromission d'une clé de signature.
    4. Distribuer de nouvelles clés, si nécessaire.

## Magasins de confiance

1. Protégez le magasin de confiance contre l'injection de certificats racine tiers. Les contrôles d'accès sont gérés et appliqués par entité et par application.
2. Contrôlez l'intégrité des objets stockés dans le magasin de confiance.
3. N'autorisez pas l'export des clés du magasin sans authentification ni autorisation.
4. Fixez des règles et procédures strictes pour l'export de clés des applications vers les applications réseau et d'autres composants.
5. Prévoyez une procédure sûre de mise à jour du magasin de confiance.

## Bibliothèques de gestion de clés

N'utilisez que des bibliothèques cryptographiques réputées, bien maintenues et à jour, testées et validées par des organismes tiers (`NIST`/`FIPS`, par exemple).

## Documentation

- [Practical cryptography for developers](https://cryptobook.nakov.com/).

---

- Source : [OWASP Cheat Sheet Series, Key Management](https://cheatsheetseries.owasp.org/cheatsheets/Key_Management_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

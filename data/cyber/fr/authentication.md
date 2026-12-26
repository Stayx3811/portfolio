# Authentification

## Introduction

L'**authentification** (**AuthN**) consiste à vérifier qu'une personne, une entité ou un site web est bien qui ou ce qu'il prétend être, en contrôlant la validité d'un ou plusieurs authentifiants (mots de passe, empreintes digitales, jetons de sécurité) présentés à l'appui.

L'**identité numérique** est la représentation unique d'un sujet engagé dans une transaction en ligne. Elle est toujours unique dans le contexte d'un service numérique, mais n'a pas forcément besoin de pouvoir être reliée à une personne réelle précise.

La **vérification d'identité** (*identity proofing*) établit qu'un sujet est réellement la personne qu'il dit être. Cette notion est liée aux démarches KYC et vise à rattacher une identité numérique à une personne réelle.

La **gestion de session** est le procédé par lequel un serveur garde en mémoire l'état d'une entité qui interagit avec lui. Le serveur en a besoin pour savoir comment réagir aux requêtes suivantes d'une même transaction. La session est suivie côté serveur par un identifiant que le client et le serveur s'échangent à chaque requête et réponse. Les sessions doivent être uniques par utilisateur et très difficiles à prédire par le calcul. La fiche [Session Management Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html) détaille les bonnes pratiques dans ce domaine.

## Règles générales d'authentification

### Identifiants utilisateur (User ID)

Le rôle premier d'un identifiant est de désigner un utilisateur de façon unique dans un système. Dans l'idéal, les identifiants sont générés aléatoirement pour éviter des valeurs prévisibles ou séquentielles, qui peuvent poser un risque de sécurité, surtout dans les systèmes où ils peuvent être exposés ou déduits de sources externes.

### Noms d'utilisateur

Les noms d'utilisateur sont des identifiants faciles à retenir, choisis par l'utilisateur et servant à s'identifier lors de la connexion à un système ou à un service. On emploie parfois indifféremment « identifiant » et « nom d'utilisateur » quand le nom choisi sert aussi d'identifiant unique dans le système.

Les utilisateurs doivent pouvoir se servir de leur adresse e-mail comme nom d'utilisateur, à condition qu'elle soit vérifiée à l'inscription. Ils doivent aussi pouvoir choisir un nom d'utilisateur différent de leur adresse. Pour la validation des adresses e-mail, voir la [partie e-mail de la fiche sur la validation des entrées](input-validation.md#email-address-validation).

### Solution d'authentification et comptes sensibles

- N'autorisez **PAS** la connexion avec des comptes sensibles (c'est-à-dire utilisables en interne dans la solution, par exemple vers un back-end, un middleware ou une base de données) depuis une interface utilisateur exposée
- N'utilisez **PAS** la même solution d'authentification (par exemple IDP ou AD) en interne et pour des accès non sécurisés (par exemple accès public ou DMZ)

### Mettre en place de bons contrôles de robustesse des mots de passe

Quand on s'authentifie par mot de passe, la robustesse de celui-ci est un enjeu central. Une politique de mots de passe « forte » rend difficile, voire improbable, de deviner le mot de passe, à la main ou par des moyens automatisés. Un mot de passe fort se définit par les caractéristiques suivantes :

- Longueur du mot de passe
    - L'application doit imposer une longueur **minimale**.
        - Si la MFA est activée, un mot de passe de **moins de 8 caractères** est considéré comme faible ([NIST SP800-63B](https://pages.nist.gov/800-63-4/sp800-63b.html#passwordver)).
        - Si la MFA n'est pas activée, un mot de passe de **moins de 15 caractères** est considéré comme faible ([NIST SP800-63B](https://pages.nist.gov/800-63-4/sp800-63b.html#passwordver)).
    - La longueur **maximale** doit être d'**au moins 64 caractères** pour permettre les phrases de passe ([NIST SP800-63B](https://pages.nist.gov/800-63-4/sp800-63b.html#passwordlength)). Certaines implémentations d'algorithmes de hachage peuvent provoquer un [déni de service par mot de passe trop long](https://www.acunetix.com/vulnerabilities/web/long-password-denial-of-service/).
    - Les phrases de passe longues sont efficaces parce qu'elles augmentent le nombre d'essais qu'un dictionnaire ou une liste de mots doit couvrir, pas en raison d'une valeur d'entropie précise : le NIST note que « estimer l'entropie des mots de passe choisis par les utilisateurs est difficile » et recommande la longueur et la vérification contre une liste de blocage (voir plus bas) plutôt que les règles de composition ou les calculs d'entropie ([NIST SP800-63B, Strength of Passwords](https://pages.nist.gov/800-63-4/sp800-63b/passwords/#appA)). Évitez d'annoncer aux utilisateurs un nombre de bits d'entropie comme garantie de robustesse.
- Ne tronquez pas les mots de passe sans le dire. La fiche [Password Storage Cheat Sheet](password-storage.md#maximum-password-lengths) explique comment traiter les mots de passe plus longs que la limite.
- Acceptez **tous** les caractères, y compris Unicode et les espaces. Aucune règle de composition ne doit limiter les types de caractères permis. N'exigez ni majuscules, ni minuscules, ni chiffres, ni caractères spéciaux.
- Faites renouveler les identifiants quand un mot de passe a fuité, dès qu'une compromission est identifiée ou quand la technologie d'authentification change. Évitez d'imposer un changement périodique ; encouragez plutôt des mots de passe forts et l'activation de la [MFA (Multifactor Authentication Cheat Sheet)](multifactor-authentication.md). Selon le NIST, les vérificateurs ne doivent pas imposer de changements arbitraires (par exemple périodiques).
- Affichez un indicateur de robustesse pour aider l'utilisateur à choisir un mot de passe plus complexe
    - La [bibliothèque zxcvbn-ts](https://github.com/zxcvbn-ts/zxcvbn) peut servir à cela.
    - D'autres implémentations de zxcvbn, dans d'autres langages, [sont listées ici](https://github.com/dropbox/zxcvbn?tab=readme-ov-file) ; vérifiez toutefois l'âge et la maturité de chacune avant de l'utiliser.
- Bloquez les mots de passe courants et ceux déjà apparus dans une fuite
    - [Pwned Passwords](https://haveibeenpwned.com/Passwords) est un service qui permet de comparer un mot de passe à ceux de fuites connues. Les détails de l'API [sont ici](https://haveibeenpwned.com/API/v3#PwnedPasswords).
    - Vous pouvez aussi télécharger la base [Pwned Passwords](https://haveibeenpwned.com/Passwords) [avec cet outil](https://github.com/HaveIBeenPwned/PwnedPasswordsDownloader?tab=readme-ov-file#what-is-haveibeenpwned-downloader) et l'héberger vous-même.
    - D'autres listes de mots de passe fréquents existent, sans garantie sur leur mise à jour :
        - [Diverses listes de mots de passe](https://github.com/danielmiessler/SecLists/tree/master/Passwords), hébergées par SecLists, de Daniel Miessler.
        - Copie statique des 100 000 mots de passe les plus courants de « Have I Been Pwned », hébergée par le NCSC aux formats [texte](https://www.ncsc.gov.uk/static-assets/documents/PwnedPasswordsTop100k.txt) et [JSON](https://www.ncsc.gov.uk/static-assets/documents/PwnedPasswordsTop100k.json).

#### Pour plus de détails, consulter

- [ASVS v5.0 Password Security Requirements](https://github.com/OWASP/ASVS/blob/master/5.0/en/0x15-V6-Authentication.md#v62-password-security)
- [Passwords Evolved: Authentication Guidance for the Modern Era](https://www.troyhunt.com/passwords-evolved-authentication-guidance-for-the-modern-era/)

### Mettre en place une récupération de mot de passe sûre

Une application propose souvent un moyen de retrouver l'accès à son compte en cas d'oubli du mot de passe. Voir la fiche [Forgot Password Cheat Sheet](forgot-password.md) pour les détails de cette fonction.

### Stocker les mots de passe de façon sûre

Une application doit stocker les mots de passe avec la bonne technique cryptographique. C'est un point critique. Voir la fiche [Password Storage Cheat Sheet](password-storage.md) pour les détails.

### Comparer les empreintes de mots de passe avec des fonctions sûres

Dans la mesure du possible, comparez le mot de passe fourni à l'empreinte stockée avec une fonction sûre fournie par le langage ou le framework, comme [password_verify()](https://www.php.net/manual/en/function.password-verify.php) en PHP. Quand c'est impossible, vérifiez que la fonction de comparaison :

- impose une longueur maximale en entrée, contre les dénis de service par entrées très longues ;
- fixe explicitement le type des deux variables, contre les attaques par confusion de types comme les Magic Hashes en PHP ;
- répond en temps constant, contre les attaques temporelles.

### Fonction de changement de mot de passe

Quand vous développez une fonction de changement de mot de passe, vérifiez que :

- l'utilisateur est authentifié avec une session active ;
- le mot de passe actuel est vérifié, pour s'assurer que c'est bien l'utilisateur légitime qui le change. Imaginez ce cas d'abus : un utilisateur se connecte sur un ordinateur public et oublie de se déconnecter. Une autre personne peut alors utiliser cette session active. Sans vérification du mot de passe actuel, elle pourrait changer le mot de passe.

### Ne transmettre les mots de passe que par TLS ou un autre transport fort

Voir : [Transport Layer Security Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Transport_Layer_Security_Cheat_Sheet.html)

La page de connexion et toutes les pages authentifiées qui suivent doivent être accessibles uniquement en TLS ou via un autre transport fort. Sans cela, sur la page de connexion, un attaquant peut modifier l'action du formulaire et faire envoyer les identifiants vers une adresse arbitraire. Sur les pages authentifiées, il peut lire l'identifiant de session en clair et compromettre la session de l'utilisateur.

### Exiger une nouvelle authentification pour les fonctions sensibles

Pour limiter les attaques CSRF et le vol de session, demandez les identifiants actuels du compte avant toute modification d'informations sensibles, comme le mot de passe ou l'adresse e-mail, ou avant une transaction sensible, comme l'envoi d'un achat à une nouvelle adresse. Sans cette contre-mesure, un attaquant peut exécuter des transactions sensibles par une attaque CSRF ou XSS sans connaître les identifiants. Il peut aussi obtenir un accès physique temporaire au navigateur de l'utilisateur, ou voler son identifiant de session pour prendre le contrôle de la session.

### Nouvelle authentification après un événement à risque

**Vue d'ensemble :** une nouvelle authentification est indispensable quand un compte a connu une activité à haut risque : récupération de compte, réinitialisation de mot de passe, comportement suspect. Cette partie explique quand et comment la déclencher pour protéger les utilisateurs et empêcher les accès non autorisés. Pour plus de détails, voir la partie [Exiger une nouvelle authentification pour les fonctions sensibles](#require-re-authentication-for-sensitive-features).

#### Quand déclencher une nouvelle authentification

- **Activité suspecte sur le compte** : connexions inhabituelles, changement d'adresse IP, enregistrement d'un nouvel appareil
- **Récupération de compte** : après une réinitialisation de mot de passe ou un changement d'informations sensibles
- **Actions critiques** : opérations à haut risque comme la modification des moyens de paiement ou l'ajout d'un appareil de confiance

#### Mécanismes de nouvelle authentification

- **Authentification adaptative** : des modèles fondés sur le risque, qui s'adaptent au comportement et au contexte de l'utilisateur
- **Authentification multifacteur (MFA)** : une couche de vérification supplémentaire pour les actions ou événements sensibles
- **Vérification par défi** : demander à l'utilisateur de confirmer son identité par une question ou un moyen secondaire

#### Recommandations de mise en œuvre

- **Limiter la gêne** : la nouvelle authentification ne doit pas perturber inutilement l'utilisateur
- **Décider selon le contexte** : géolocalisation, type d'appareil, habitudes passées
- **Gérer les sessions de façon sûre** : invalider les sessions après la nouvelle authentification et renouveler les jetons, voir [OWASP Session Management Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html)

#### Références

- [OWASP Session Management Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html)
- OWASP ASVS, 2.2.2 : exigences de nouvelle authentification
- NIST 800-63B : Digital Identity Guidelines, niveaux d'assurance d'authentification

### Envisager une authentification forte des transactions

Certaines applications devraient demander un second facteur pour vérifier qu'un utilisateur peut réaliser des opérations sensibles. Pour en savoir plus, voir la fiche [Transaction Authorization Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Transaction_Authorization_Cheat_Sheet.html).

#### Authentification TLS du client

L'authentification TLS du client, aussi appelée TLS mutuel, consiste à ce que le navigateur et le serveur s'envoient chacun leur certificat pendant la négociation TLS. De même que vous pouvez vérifier l'authenticité d'un serveur en demandant à une autorité de certification (CA) reconnue si son certificat est valide, le serveur peut authentifier l'utilisateur en recevant un certificat du client et en le validant auprès d'une CA tierce ou de sa propre CA. Pour cela, le serveur doit fournir à l'utilisateur un certificat généré spécialement pour lui, avec des valeurs dans le sujet qui permettent de savoir quel utilisateur il valide. L'utilisateur installe le certificat dans son navigateur et s'en sert ensuite pour le site.

Cette approche convient quand :

- il est acceptable (voire préférable) que l'utilisateur n'accède au site que depuis un seul ordinateur ou navigateur ;
- l'utilisateur n'est pas vite effrayé par l'installation d'un certificat TLS dans son navigateur, ou quelqu'un, sans doute au support informatique, le fera pour lui ;
- le site demande une étape de sécurité supplémentaire ;
- le site est destiné à l'intranet d'une entreprise ou d'une organisation.

En général, ce n'est pas une bonne idée pour un site public très fréquenté par des utilisateurs ordinaires. Par exemple, cela ne conviendrait pas à un site comme Facebook. Même si cette technique évite de taper un mot de passe (et protège donc d'un enregistreur de frappe ordinaire), il reste conseillé de combiner mot de passe et authentification TLS du client.

De plus, si le client se trouve derrière un proxy d'entreprise qui déchiffre le trafic SSL/TLS, l'authentification par certificat ne marchera pas, sauf si le site est autorisé sur le proxy.

Pour en savoir plus, voir : [Client-authenticated TLS handshake](https://en.wikipedia.org/wiki/Transport_Layer_Security#Client-authenticated_TLS_handshake)

### Authentification et messages d'erreur

Des messages d'erreur mal conçus dans les fonctions d'authentification peuvent servir à énumérer les identifiants et les mots de passe. Une application doit répondre de façon générique, en HTTP comme en HTML.

#### Réponses d'authentification

Quel que soit le mécanisme utilisé (connexion, réinitialisation ou récupération de mot de passe), l'application doit renvoyer un message d'erreur générique, que :

- l'identifiant ou le mot de passe soit incorrect ;
- le compte n'existe pas ;
- le compte soit verrouillé ou désactivé.

La création de compte est concernée aussi : la même approche, un message d'erreur générique, s'applique au cas où l'utilisateur existe déjà.

Le but est de ne pas créer de [facteur de divergence](https://cwe.mitre.org/data/definitions/204.html) qui permettrait à un attaquant d'énumérer les utilisateurs de l'application.

La logique métier elle-même peut introduire un facteur de divergence lié au temps de traitement. Selon l'implémentation, ce temps peut varier nettement selon le cas (succès ou échec), ce qui permet une [attaque temporelle](https://en.wikipedia.org/wiki/Timing_attack) (un écart de quelques secondes, par exemple).

Exemple en pseudo-code pour une fonction de connexion :

- Première implémentation, avec une « sortie rapide »

```text
IF USER_EXISTS(username) THEN
    password_hash=HASH(password)
    IS_VALID=LOOKUP_CREDENTIALS_IN_STORE(username, password_hash)
    IF NOT IS_VALID THEN
        RETURN Error("Invalid Username or Password!")
    ENDIF
ELSE
   RETURN Error("Invalid Username or Password!")
ENDIF
```

On voit bien que si l'utilisateur n'existe pas, l'application renvoie tout de suite une erreur. Quand l'utilisateur existe mais que le mot de passe est faux, il y a plus de traitement avant l'erreur. Le temps de réponse diffère donc pour la même erreur, et l'attaquant peut distinguer un mauvais nom d'utilisateur d'un mauvais mot de passe.

- Seconde implémentation, sans « sortie rapide » :

```text
password_hash=HASH(password)
IS_VALID=LOOKUP_CREDENTIALS_IN_STORE(username, password_hash)
IF NOT IS_VALID THEN
   RETURN Error("Invalid Username or Password!")
ENDIF
```

Ce code suit le même chemin quels que soient l'utilisateur et le mot de passe, donc l'application répond à peu près dans le même temps.

Renvoyer un message d'erreur générique pose un problème d'expérience utilisateur (UX). Un utilisateur légitime peut être dérouté, avoir du mal à se servir de l'application et finir par l'abandonner après plusieurs essais. La décision de renvoyer un *message d'erreur générique* peut dépendre de la criticité de l'application et de ses données. Pour une application critique, par exemple, l'équipe peut décider qu'en cas d'échec l'utilisateur est toujours redirigé vers la page d'assistance avec un *message d'erreur générique*.

Contre l'énumération des utilisateurs, la protection contre les [attaques par force brute](#protect-against-automated-attacks) est efficace aussi, parce qu'elle empêche de mener l'énumération à grande échelle. Un [CAPTCHA](https://en.wikipedia.org/wiki/CAPTCHA) peut protéger une fonction pour laquelle on ne peut pas renvoyer de *message d'erreur générique*, parce que l'*expérience utilisateur* doit être préservée.

##### Exemples de réponses incorrectes et correctes

###### Connexion

Exemples de réponses incorrectes :

- « Connexion de l'utilisateur foo : mot de passe invalide. »
- « Échec de la connexion, identifiant invalide. »
- « Échec de la connexion ; compte désactivé. »
- « Échec de la connexion ; cet utilisateur n'est pas actif. »

Exemple de réponse correcte :

- « Échec de la connexion ; identifiant ou mot de passe invalide. »

###### Récupération de mot de passe

Exemples de réponses incorrectes :

- « Nous venons de vous envoyer un lien de réinitialisation. »
- « Cette adresse e-mail n'existe pas dans notre base. »

Exemple de réponse correcte :

- « Si cette adresse e-mail figure dans notre base, nous vous enverrons un message pour réinitialiser votre mot de passe. »

###### Création de compte

Exemples de réponses incorrectes :

- « Cet identifiant est déjà utilisé. »
- « Bienvenue ! Votre inscription est terminée. »

Exemple de réponse correcte :

- « Un lien pour activer votre compte a été envoyé à l'adresse indiquée. »

##### Codes d'erreur et URL

L'application peut renvoyer un [code HTTP](https://developer.mozilla.org/en-US/docs/Web/HTTP/Status) différent selon le résultat de l'authentification, par exemple 200 en cas de succès et 403 en cas d'échec. Même si l'utilisateur voit une page d'erreur générique, ce code peut révéler si le compte est valide ou non.

La divulgation d'erreurs peut aussi servir de facteur de divergence : voir la fiche [error handling cheat sheet](https://cheatsheetseries.owasp.org/cheatsheets/Error_Handling_Cheat_Sheet.html) pour la gestion globale des erreurs d'une application.

### Se protéger des attaques automatisées

Les attaquants disposent de plusieurs types d'attaques automatisées pour tenter de compromettre des comptes. Les plus courantes :

| Type d'attaque | Description |
|---------------------|--------------------------------------------------------------------------------------------------|
| Force brute | Essayer de nombreux mots de passe, issus d'un dictionnaire ou d'une autre source, contre un seul compte. |
| Bourrage d'identifiants (credential stuffing) | Essayer des couples nom d'utilisateur et mot de passe obtenus lors de la fuite d'un autre site. |
| Pulvérisation de mots de passe (password spraying) | Essayer un seul mot de passe faible contre un grand nombre de comptes. |

Plusieurs mécanismes protègent contre ces attaques. Souvent, aucun ne suffit seul, mais en combiner plusieurs dans une défense en profondeur donne un niveau de protection raisonnable.

Les parties suivantes portent surtout sur la prévention de la force brute, même si ces contrôles peuvent aussi être efficaces contre d'autres attaques. Pour se défendre contre le bourrage d'identifiants et la pulvérisation de mots de passe, voir la fiche [Credential Stuffing Cheat Sheet](credential-stuffing-prevention.md).

#### Authentification multifacteur

L'authentification multifacteur (MFA) est de loin la meilleure défense contre la majorité des attaques sur les mots de passe, force brute comprise : selon une analyse de Microsoft, elle aurait empêché [99,9 % des compromissions de comptes](https://techcommunity.microsoft.com/t5/Azure-Active-Directory-Identity/Your-Pa-word-doesn-t-matter/ba-p/731984). Mettez-la en place partout où c'est possible ; selon le public de l'application, l'imposer peut toutefois être peu pratique ou infaisable.

La fiche [Multifactor Authentication Cheat Sheet](multifactor-authentication.md) détaille la mise en œuvre de la MFA.

#### Limitation des tentatives de connexion

La limitation des tentatives empêche un attaquant d'essayer trop de mots de passe par les voies interactives normales. Elle comprend les contrôles suivants :

- un nombre maximal de tentatives.

##### Verrouillage de compte

La protection la plus courante contre ces attaques est le verrouillage de compte, qui bloque toute nouvelle tentative pendant un certain temps après un certain nombre d'échecs.

Le compteur d'échecs doit être associé au compte lui-même, pas à l'adresse IP source, pour empêcher un attaquant d'essayer depuis un grand nombre d'adresses. Plusieurs facteurs entrent en compte dans une politique de verrouillage pour trouver un équilibre entre sécurité et facilité d'usage :

- Le nombre d'échecs avant verrouillage (seuil de verrouillage).
- La période pendant laquelle ces échecs doivent survenir (fenêtre d'observation).
- La durée du verrouillage.

Plutôt qu'une durée fixe (dix minutes, par exemple), certaines applications utilisent un verrouillage exponentiel : il commence très court (une seconde, par exemple) puis double après chaque échec.

- Le délai à appliquer après chaque verrouillage (2 ou 3 au maximum, puis verrouillage permanent).

Un système de verrouillage ne doit pas pouvoir servir à provoquer un déni de service en bloquant les comptes d'autres utilisateurs. Une solution est de permettre la connexion par la fonction de mot de passe oublié, même quand le compte est verrouillé.

#### CAPTCHA

Un CAPTCHA efficace aide à empêcher les tentatives de connexion automatisées. Cependant, beaucoup de CAPTCHA ont des faiblesses qui permettent de les résoudre automatiquement, ou peuvent être sous-traités à des services qui les résolvent. Le CAPTCHA doit donc être vu comme une couche de défense en profondeur, qui rend la force brute plus longue et plus coûteuse, pas comme une mesure de prévention.

Il peut être plus agréable de ne demander un CAPTCHA qu'après quelques échecs, plutôt que dès la première connexion.

#### Questions de sécurité et mots mémorables

Une question de sécurité ou un mot mémorable peuvent aussi aider contre les attaques automatisées, surtout quand on demande à l'utilisateur de saisir quelques caractères du mot choisis au hasard. Attention : cela **ne constitue pas** une authentification multifacteur, car les deux facteurs sont de même nature (quelque chose que l'on sait). De plus, les questions de sécurité sont souvent faibles et leurs réponses prévisibles, il faut donc les choisir avec soin. La fiche [Choosing and Using Security Questions cheat sheet](https://cheatsheetseries.owasp.org/cheatsheets/Choosing_and_Using_Security_Questions_Cheat_Sheet.html) donne plus de conseils.

## Journalisation et surveillance

Activez la journalisation et la surveillance des fonctions d'authentification pour détecter les attaques et les pannes en temps réel

- Vérifiez que tous les échecs sont journalisés et examinés
- Vérifiez que tous les échecs de mot de passe sont journalisés et examinés
- Vérifiez que tous les verrouillages de compte sont journalisés et examinés

## Protocoles d'authentification sans mot de passe

L'authentification par nom d'utilisateur, mot de passe et second facteur est en général considérée comme sûre, mais dans certains cas ce n'est pas la meilleure option, ni même une option sûre. Par exemple, quand une application tierce veut se connecter à l'application web, depuis un mobile, un autre site ou un poste de travail. Il n'est alors PAS sûr de laisser cette application tierce stocker le couple utilisateur et mot de passe : la surface d'attaque s'étend chez elle, hors de votre contrôle. Pour ces cas et d'autres, plusieurs protocoles d'authentification évitent d'exposer les données de vos utilisateurs.

### OAuth 2.0 et 2.1

OAuth est un cadre d'**autorisation** pour l'accès délégué à des API. Voir aussi : [OAuth 2.0 Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/OAuth2_Cheat_Sheet.html).

> **Note :** OAuth 2.1 est un brouillon d'un groupe de travail de l'IETF qui réunit OAuth 2.0 et les bonnes pratiques largement adoptées ; il doit remplacer les RFC 6749 et 6750. Les conseils de cette fiche valent pour OAuth 2.0 et 2.1. Références : [draft-ietf-oauth-v2-1-13](https://datatracker.ietf.org/doc/html/draft-ietf-oauth-v2-1-13), [oauth.net/2.1](https://oauth.net/2.1/)

### OpenID Connect (OIDC)

**OpenID Connect 1.0 (OIDC)** est une couche d'identité **au-dessus d'OAuth**. Il définit comment un client (**relying party**) vérifie l'identité de l'**utilisateur final** avec un **ID Token** (un JWT signé) et comment obtenir des informations sur lui de façon interopérable. Utilisez **OIDC pour l'authentification et le SSO** ; utilisez **OAuth pour l'autorisation** vers des API.

#### Conseils de mise en œuvre d'OIDC

- **Validez les ID Tokens** côté relying party : émetteur (`iss`), audience (`aud`), signature (selon les JWK du fournisseur), expiration (`exp`).
- Préférez des **bibliothèques et SDK bien maintenus**, ainsi que les points d'accès de découverte et JWKS du fournisseur.
- Utilisez le point d'accès **UserInfo** quand vous avez besoin d'informations absentes de l'ID Token.

> **À ne pas confondre :** **OpenID 2.0 (« OpenID »)** était un protocole d'authentification distinct et ancien, **remplacé par OpenID Connect** et considéré comme obsolète. Un nouveau système ne doit pas implémenter OpenID 2.0. Références : [OpenID Foundation, bibliothèques OpenID 2.0 obsolètes](https://openid.net/developers/libraries-for-obsolete-specifications/), [migration d'OpenID 2.0 vers OIDC](https://openid.net/specs/openid-connect-migration-1_0.html)

### SAML

Le Security Assertion Markup Language (SAML) est souvent vu comme un concurrent d'OpenId. La version conseillée est la 2.0, très complète et offrant une sécurité forte. Comme OpenId, SAML s'appuie sur des fournisseurs d'identité, mais il est fondé sur XML et plus souple. Il fonctionne par redirections du navigateur qui transportent des données XML. Une connexion SAML peut être lancée par le fournisseur de service, mais aussi par le fournisseur d'identité : l'utilisateur passe d'un portail à l'autre en restant authentifié sans rien faire, et tout cela lui est transparent.

OpenId a conquis la plus grande part du marché grand public, tandis que SAML est souvent choisi pour les applications d'entreprise, parce que peu de fournisseurs d'identité OpenId sont considérés comme de classe entreprise (leur façon de valider l'identité n'atteint pas le niveau exigé). SAML se rencontre plus souvent dans des sites intranet, parfois avec un serveur de l'intranet comme fournisseur d'identité.

Ces dernières années, des applications comme SAP ERP et SharePoint (via Active Directory Federation Services 2.0) ont adopté l'authentification SAML 2.0, souvent comme méthode préférée d'authentification unique quand une fédération d'entreprise est nécessaire pour des services et applications web.

**Voir aussi : [SAML Security Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/SAML_Security_Cheat_Sheet.html)**

### FIDO

L'alliance Fast Identity Online (FIDO) a créé deux protocoles pour faciliter l'authentification en ligne : Universal Authentication Framework (UAF) et Universal Second Factor (U2F). UAF vise l'authentification sans mot de passe ; U2F ajoute un second facteur à une authentification par mot de passe existante. Les deux reposent sur un modèle de défi et réponse à clé publique.

UAF exploite les technologies de sécurité déjà présentes sur les appareils : lecteurs d'empreintes, caméras (biométrie du visage), microphones (biométrie de la voix), environnements d'exécution de confiance (TEE), éléments sécurisés (SE), etc. Le protocole relie ces capacités à un cadre d'authentification commun. UAF fonctionne avec les applications natives et les applications web.

U2F complète le mot de passe par un jeton matériel (en général USB) qui stocke des clés cryptographiques et signe avec. L'utilisateur peut employer le même jeton comme second facteur pour plusieurs applications. U2F fonctionne avec les applications web. Il **protège contre l'hameçonnage** en se servant de l'URL du site pour retrouver la clé stockée.

**FIDO2** : FIDO2 et WebAuthn, qui englobent les standards précédents (UAF et U2F), sont la base des **passkeys** modernes. Les passkeys permettent de se connecter de façon sûre avec une vérification locale (biométrie ou code PIN de l'appareil), souvent avec une synchronisation entre appareils.

#### Stockage des clés adossé au matériel

Pour beaucoup d'authentifiants, dont les passkeys des plateformes courantes, la clé privée est générée et conservée par le gestionnaire de clés sécurisé du système d'exploitation. Selon la plateforme, les clés peuvent être protégées par des composants matériels, comme le Trusted Platform Module (TPM) sous Windows, la Secure Enclave sur les appareils Apple ou l'Android Keystore et StrongBox sous Android, ou par d'autres mécanismes logiciels.

En général, la clé privée est prévue pour ne pas être exportable et reste liée à l'authentifiant : le module de sécurité signe avec elle un défi envoyé par le serveur. Certains authentifiants gèrent cependant la synchronisation ou la sauvegarde, ce qui peut impliquer un export ou un stockage côté serveur, et toutes les implémentations ne s'appuient pas sur le matériel. Une relying party ne doit pas supposer que les clés sont matérielles et non exportables sans l'avoir vérifié (par exemple par les propriétés de l'authentifiant ou une attestation).

## Gestionnaires de mots de passe

Les gestionnaires de mots de passe sont des programmes, des extensions de navigateur ou des services web qui automatisent la gestion d'un grand nombre d'identifiants. La plupart permettent de s'en servir facilement sur un site, soit (a) en collant le mot de passe dans le formulaire, soit (b) en simulant la frappe de l'utilisateur.

Une application web ne doit pas compliquer inutilement leur travail. Pour cela :

- Utilisez des formulaires HTML standard pour le nom d'utilisateur et le mot de passe, avec les bons attributs `type`.
- Évitez les pages de connexion fondées sur un plugin (comme Flash ou Silverlight).
- Prévoyez une longueur maximale raisonnable, au moins 64 caractères, comme expliqué dans la partie sur [la robustesse des mots de passe](#implement-proper-password-strength-controls).
- Acceptez tous les caractères imprimables dans les mots de passe.
- Laissez l'utilisateur coller dans les champs nom d'utilisateur, mot de passe et MFA.
- Laissez l'utilisateur passer du nom d'utilisateur au mot de passe avec une seule pression sur la touche `Tab`.

## Changer l'adresse e-mail d'un utilisateur

Les adresses e-mail changent souvent. Voici le processus conseillé pour gérer cette situation :

*Note : le processus est moins strict avec la [MFA](https://cheatsheetseries.owasp.org/cheatsheets/Multifactor_Authentication_Cheat_Sheet.html), car la preuve d'identité est plus forte qu'avec un simple mot de passe.*

### Processus conseillé si la [MFA](https://cheatsheetseries.owasp.org/cheatsheets/Multifactor_Authentication_Cheat_Sheet.html) est ACTIVÉE

1. Vérifiez la validité du cookie ou du jeton d'authentification. S'il n'est pas valide, affichez l'écran de connexion.
2. Expliquez à l'utilisateur comment se passe le changement d'adresse.
3. Demandez la nouvelle adresse et vérifiez qu'elle respecte les règles du système.
4. Demandez la [MFA](https://cheatsheetseries.owasp.org/cheatsheets/Multifactor_Authentication_Cheat_Sheet.html) pour vérifier l'identité.
5. Enregistrez la nouvelle adresse comme changement en attente.
6. Créez et stockez **deux** nonces à durée limitée, pour (a) prévenir les administrateurs et (b) la confirmation de l'utilisateur.
7. Envoyez deux e-mails contenant des liens avec ces nonces :

    - Un **e-mail d'information seule** à l'adresse actuelle, qui signale le changement à venir et donne un lien pour signaler une activité inattendue.

    - Un **e-mail demandant une confirmation** à la nouvelle adresse, qui invite à confirmer le changement et donne un lien en cas de situation inattendue.

8. Traitez les réponses obtenues par ces liens.

### Processus conseillé si la MFA N'EST PAS activée

1. Vérifiez la validité du cookie ou du jeton d'authentification. S'il n'est pas valide, affichez l'écran de connexion.
2. Expliquez à l'utilisateur comment se passe le changement d'adresse.
3. Demandez la nouvelle adresse et vérifiez qu'elle respecte les règles du système.
4. Demandez le mot de passe actuel pour vérifier l'identité.
5. Enregistrez la nouvelle adresse comme changement en attente.
6. Créez et stockez trois nonces à durée limitée : pour prévenir les administrateurs, pour la confirmation de l'utilisateur, et pour une étape supplémentaire puisqu'on ne s'appuie que sur le mot de passe.
7. Envoyez deux e-mails contenant des liens vers ces nonces :

    - Un **e-mail demandant une confirmation** à l'adresse actuelle, qui invite à confirmer le changement et donne un lien en cas de situation inattendue.

    - Un **autre e-mail demandant une confirmation** à la nouvelle adresse, qui invite à confirmer le changement et donne un lien en cas de situation inattendue.

8. Traitez les réponses obtenues par ces liens.

### Remarques sur ces processus

- Google procède autrement pour les comptes protégés par un simple mot de passe : [l'adresse actuelle reçoit un e-mail d'information seule](https://support.google.com/accounts/answer/55393?hl=en). Cette méthode comporte des risques et demande de la vigilance de la part de l'utilisateur.

- Une formation régulière à l'ingénierie sociale est essentielle. Les administrateurs et le support doivent savoir suivre le processus prévu, reconnaître ces attaques et y répondre. Voir [« Avoiding Social Engineering and Phishing Attacks » de la CISA](https://www.cisa.gov/news-events/news/avoiding-social-engineering-and-phishing-attacks).

## Authentification adaptative ou fondée sur le risque

Les applications plus avancées savent exiger des étapes d'authentification différentes selon l'environnement et le contexte (entre autres la sensibilité des données demandées, l'heure, la localisation, l'adresse IP ou l'empreinte de l'appareil).

Par exemple, une application peut exiger la MFA à la première connexion depuis un appareil, puis plus pour les suivantes. Ou bien une solution d'authentification unique peut laisser l'utilisateur connecté une journée, mais redemander une authentification s'il veut ouvrir son profil.

L'approche inverse existe aussi : l'application permet un accès à faible risque avec un simple élément qui identifie l'appareil (empreinte d'un mobile précis, cookie persistant et empreinte du navigateur depuis la même adresse IP, etc.), puis demande une authentification de plus en plus forte pour les opérations sensibles. Par exemple, laisser voir le solde d'un compte, mais pas son numéro ni rien d'autre. Pour voir les opérations, l'application demande une authentification de base, et pour déplacer de l'argent, la MFA.

Questions à se poser avant de mettre en place un tel mécanisme :

- Les politiques prévues respectent-elles les règles de l'entreprise, et surtout la réglementation ?
- Quels attributs de l'utilisateur ou de l'appareil (IP, géolocalisation, empreinte de l'appareil, heure, biométrie comportementale, etc.) surveiller au début de la session ?
- Lesquels faut-il rafraîchir pendant la session, et à quel rythme ?
- Comment garantir l'exactitude de chaque signal et traiter les données absentes ou peu fiables ?
- Quel modèle de score (poids, seuils, ML, règles, hybride) transforme les signaux bruts en niveau de risque ?
- Où tourne le modèle (edge, passerelle API, service central), et quel budget de latence avons-nous ?
- Quelle action correspond à chaque niveau de risque (autoriser, CAPTCHA, MFA renforcée, bloquer, révoquer la session) ?
- Quels messages et codes d'erreur accompagnent chaque action côté utilisateur ?
- À quelles couches précises du code ou de la plateforme appelle-t-on le moteur de risque (contrôleur de connexion, middleware, passerelle API, service mesh) ?
- Comment propager les décisions de façon cohérente entre le web, le mobile et les clients d'API ?
- Comment modifier, prolonger ou révoquer les jetons et cookies quand un contrôle en cours de session relève le niveau de risque ?
- Comment synchroniser l'état entre plusieurs appareils ou onglets utilisés en même temps ?
- Quelle surveillance et quelles alertes prévoir pour les activités suspectes, et comment prévenir l'utilisateur ?

---

- Source : [OWASP Cheat Sheet Series, Authentication](https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

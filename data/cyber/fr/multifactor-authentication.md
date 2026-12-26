# Authentification multifacteur

## Introduction

L'authentification multifacteur (MFA), ou à deux facteurs (2FA), demande à l'utilisateur de présenter plusieurs types de preuves pour s'authentifier. Il existe cinq types de preuves (ou facteurs), combinables librement, mais en pratique seuls les trois premiers sont courants dans les applications web. Les voici :

| Facteur | Exemples |
|--------|----------|
| [Something You Know](#something-you-know) | [Passwords and PINs](#passwords-and-pins), [Security Questions](#security-questions) |
| [Something You Have](#something-you-have) | [OTP Tokens](#one-time-password-tokens), [U2F Tokens](#universal-second-factor), [Certificates](#certificates),[Smart Cards](#smart-cards), [Email](#email), [SMS and Phone Calls](#sms-messages-and-phone-calls) |
| [Something You Are](#something-you-are) | [Fingerprints, Facial Recognition, Iris Scans](#biometrics) |
| [Somewhere You Are](#somewhere-you-are) | [Source IP Address](#source-ip-address), [Geolocation](#geolocation), [Geofencing](#geofencing) |
| [Something You Do](#something-you-do) | [Behavioral Profiling](#behavioral-profiling), [Keystroke & Mouse Dynamics](#keystroke--mouse-dynamics), [Gait Analysis](#gait-analysis) |

Demander plusieurs fois le même facteur (par exemple un mot de passe et un code PIN) **n'est pas de la MFA** et apporte très peu de sécurité. Les facteurs doivent être indépendants et ne pas pouvoir être compromis par la même attaque. Les parties suivantes décrivent les faiblesses de chaque type de MFA, mais elles ne comptent souvent que face à une attaque ciblée. **N'importe quelle MFA vaut mieux qu'aucune**.

## Avantages

La cause la plus fréquente de compromission d'un compte est un mot de passe faible, réutilisé ou volé. Malgré les contrôles techniques en place, les utilisateurs choisissent des mots de passe faibles ou les réutilisent d'une application à l'autre. Développeurs et administrateurs doivent partir du principe que des mots de passe seront compromis un jour, et concevoir le système pour y résister.

La MFA est de loin la meilleure défense contre la majorité des attaques sur les mots de passe, dont la force brute, le [bourrage d'identifiants](credential-stuffing-prevention.md) et la pulvérisation de mots de passe. Selon une analyse de Microsoft, elle aurait empêché [99,9 % des compromissions de comptes](https://techcommunity.microsoft.com/t5/Azure-Active-Directory-Identity/Your-Pa-word-doesn-t-matter/ba-p/731984).

## Inconvénients

Le plus gros inconvénient de la MFA est qu'elle complique la gestion, pour les administrateurs comme pour les utilisateurs. Les personnes peu à l'aise avec la technique peuvent avoir du mal à la configurer et à s'en servir. D'autres problèmes sont fréquents :

- Les types de MFA qui demandent un matériel précis peuvent coûter cher et alourdir l'administration.
- Un utilisateur peut se retrouver bloqué s'il perd ses autres facteurs ou ne peut pas s'en servir.
- La MFA rend l'application plus complexe.
- Beaucoup de solutions de MFA ajoutent des dépendances externes, qui peuvent introduire des vulnérabilités ou des points de défaillance uniques.
- Les procédures qui permettent de contourner ou de réinitialiser la MFA peuvent être exploitées par un attaquant.
- Exiger la MFA peut empêcher certains utilisateurs d'accéder à l'application.

## Recommandations rapides

Le moment et la façon de mettre en place la MFA dépendent de plusieurs facteurs : modèle de menace de l'application, niveau technique des utilisateurs, degré de contrôle sur eux. C'est à étudier application par application.

Les recommandations suivantes conviennent toutefois à la plupart des applications et donnent un point de départ.

- Exigez une forme de MFA pour tous les utilisateurs.
- Permettez aux utilisateurs d'activer la MFA avec [TOTP](#software-otp-tokens).
- Exigez la MFA pour les administrateurs et les autres comptes à privilèges élevés.
- Prévoyez une procédure sûre de réinitialisation de la MFA.
- Envisagez un [service de MFA](#consider-using-a-third-party-service) externe.

## Mettre en place la MFA

La MFA est un contrôle de sécurité critique, recommandé pour toutes les applications. Les parties suivantes expliquent comment la mettre en place et à quoi faire attention.

### Exigences réglementaires

Beaucoup de secteurs et de pays imposent la MFA par la réglementation. C'est surtout vrai dans la finance et la santé, et c'est souvent nécessaire pour respecter le règlement général sur la protection des données (RGPD) dans l'Union européenne. Tenez-en compte dans votre mise en œuvre.

### Quand exiger la MFA

Le moment le plus important est la connexion. Selon les fonctions disponibles, il peut aussi être utile de l'exiger pour les actions sensibles :

- Changer un mot de passe ou des questions de sécurité.
- Changer l'adresse e-mail associée au compte.
- Désactiver la MFA.
- Passer d'une session utilisateur à une session administrateur.

Si l'application offre plusieurs façons de s'authentifier, toutes doivent exiger la MFA ou avoir d'autres protections. On oublie souvent l'API séparée qui permet de se connecter, ou l'application mobile associée.

### Gérer et stocker les mots de passe à usage unique (OTP)

Les OTP sont des secrets d'authentification : traitez-les avec la même hygiène que des mots de passe. Leurs propriétés diffèrent de celles d'un mot de passe durable, mais une mauvaise gestion peut quand même mener à la compromission d'un compte.

Une implémentation d'OTP DOIT au minimum :

- Imposer une durée de vie courte (TTL)
- Garantir l'usage unique
- Limiter strictement le nombre d'essais
- Invalider l'OTP dès qu'il a été vérifié

Une implémentation d'OTP NE DOIT PAS :

- Écrire les OTP dans les journaux
- Conserver longtemps les OTP en clair

Pour réduire encore le risque et l'exposition, il est RECOMMANDÉ de :

- Générer les OTP avec un générateur aléatoire cryptographiquement sûr
- Envisager des codes d'au moins 8 chiffres quand l'usage le permet
- À chaque renvoi, générer un nouvel OTP et écraser l'ancien

#### Hacher les OTP

Hacher les OTP reste conseillé, mais pas pour les mêmes raisons que les mots de passe. Leur espace de valeurs est en général très petit (environ 1 million de possibilités pour 6 chiffres) : un attaquant qui a la base peut vite retrouver n'importe quel OTP par force brute.

Le hachage des OTP n'apporte donc pas la forte résistance hors ligne qu'il donne aux mots de passe.

Il reste utile pour :

- Éviter une divulgation accidentelle par les journaux, les métriques ou les outils de débogage
- Limiter les dégâts si la base est brièvement exposée pendant la validité de l'OTP
- Garder une bonne discipline avec les secrets et éviter par défaut le stockage en clair

Le but est de protéger d'une exposition à court terme, pas d'assurer un secret cryptographique durable.

### Améliorer l'expérience utilisateur

#### Authentification fondée sur le risque

Devoir souvent se connecter avec la MFA est une contrainte, et peut pousser les utilisateurs à la désactiver. L'authentification fondée sur le risque réduit la fréquence des demandes en n'exigeant la MFA que pour une action jugée à haut risque. Par exemple :

- Exiger la MFA depuis un nouvel appareil ou un nouveau lieu.
- Exiger la MFA depuis un lieu jugé à haut risque.
- Autoriser les plages IP de l'entreprise (ou utiliser la [géolocalisation](#geolocation) comme facteur supplémentaire).

#### Passkeys

Les [passkeys](https://passkeys.dev/), fondées sur le standard FIDO2, sont une nouvelle forme de MFA qui combine la [possession](#something-you-have) avec la [connaissance](#something-you-know) ou l'[inhérence](#something-you-are). L'utilisateur doit avoir un appareil physique (un téléphone, par exemple) et saisir un [code PIN](#passwords-and-pins) ou utiliser la [biométrie](#biometrics). Son appareil génère alors une clé cryptographique qui sert à s'authentifier auprès du serveur. C'est une forme de MFA très sûre, qui résiste à l'hameçonnage tout en restant fluide pour l'utilisateur.

### Échecs de connexion

Quand un utilisateur saisit son mot de passe mais échoue au second facteur, deux explications sont possibles :

- Il a perdu son second facteur ou ne l'a pas sous la main (par exemple pas de téléphone, ou pas de réseau).
- Son mot de passe est compromis.

Dans ce cas, plusieurs mesures s'imposent :

- Proposer un autre type de MFA.
- Permettre de [réinitialiser la MFA](#resetting-mfa).
- Prévenir l'utilisateur de l'échec et l'inviter à changer son mot de passe s'il ne reconnaît pas cette tentative.
    - La notification doit indiquer l'heure, le navigateur et la position géographique de la tentative.
    - Affichez-la à la prochaine connexion et, si possible, envoyez-la aussi par e-mail.

### Réinitialiser la MFA

L'une des grandes difficultés de la MFA est de gérer les utilisateurs qui oublient ou perdent leurs facteurs. Cela arrive de bien des façons :

- Réinstaller un poste sans sauvegarder ses certificats numériques.
- Effacer ou perdre un téléphone sans sauvegarder ses codes OTP.
- Changer de numéro de mobile.

Pour ne pas bloquer les utilisateurs, il faut un moyen de retrouver l'accès au compte quand la MFA n'est plus utilisable. Ce moyen ne doit surtout pas permettre à un attaquant de contourner la MFA et de prendre le compte.

Il n'existe pas de « meilleure façon » définitive : tout dépend de la sécurité attendue et du contrôle que vous avez sur les utilisateurs. Ce qui marche dans une entreprise où tout le monde se connaît sera sans doute impossible pour une application publique comptant des milliers d'utilisateurs dans le monde. Chaque méthode de récupération a ses avantages et ses inconvénients, à évaluer dans le contexte de l'application.

Quelques méthodes possibles :

- Fournir des codes de récupération à usage unique lors de l'activation de la MFA.
- Demander plusieurs types de MFA (certificat, OTP, numéro de téléphone pour les SMS), pour qu'il soit peu probable de tout perdre en même temps.
- Envoyer par courrier un code de récupération à usage unique (ou un nouveau jeton matériel) à l'adresse enregistrée.
- Demander à l'utilisateur de contacter le support, avec une procédure rigoureuse pour vérifier son identité.
- Demander à un autre utilisateur de confiance de se porter garant.

### Changer de facteur MFA

Un utilisateur peut avoir à changer ses facteurs : nouveau numéro, nouvelle application d'authentification, jeton matériel perdu. Comme un attaquant peut profiter de cette procédure pour prendre un compte, elle doit être strictement sécurisée.

Bonnes pratiques :

- Exigez une nouvelle authentification avec un facteur déjà enregistré avant tout changement.
- Ne vous fiez pas à la seule session active, elle peut avoir été volée.
- Traitez le remplacement d'un facteur comme une action à haut risque et appliquez des contrôles fondés sur le risque (nouvel appareil, lieu inhabituel).
- Prévenez l'utilisateur par un autre canal (e-mail ou notification push) à chaque changement de facteur.
- Envisagez un délai ou une vérification renforcée pour les comptes de grande valeur.

Ainsi, même si une session est compromise, l'attaquant ne peut pas remplacer discrètement les facteurs et bloquer l'utilisateur légitime.

### Envisager un service tiers

Plusieurs services tiers proposent la MFA. Ils conviennent aux applications qui n'ont pas les moyens de la développer elles-mêmes, ou qui exigent un haut niveau d'assurance. Étudiez toutefois la sécurité du service et les conséquences de son usage : s'il est compromis, un attaquant pourrait contourner la MFA de toutes les applications qui l'utilisent.

## Ce que vous savez

L'authentification par la connaissance, la plus courante, repose sur quelque chose que l'utilisateur sait, en général un mot de passe. Son plus grand avantage est d'exiger très peu des développeurs et des utilisateurs : ni matériel spécial, ni intégration avec d'autres services.

### Mots de passe et codes PIN

Mots de passe et codes PIN sont la forme d'authentification la plus répandue, parce qu'ils sont simples à mettre en place. La fiche [Authentication Cheat Sheet](authentication.md#implement-proper-password-strength-controls) explique comment définir une politique de mots de passe forte, et la fiche [Password Storage Cheat Sheet](password-storage.md) comment les stocker. La plupart des systèmes multifacteurs utilisent un mot de passe et au moins un autre facteur.

#### Pour

- Simple et bien compris.
- Pris en charge nativement par tous les frameworks d'authentification.
- Facile à mettre en place.

#### Contre

- Les utilisateurs choisissent souvent des mots de passe faibles.
- Les mots de passe sont souvent réutilisés d'un système à l'autre.
- Sensible à l'hameçonnage.

### Questions de sécurité

**Les questions de sécurité ne sont plus reconnues comme un facteur d'authentification acceptable** selon [NIST SP 800-63](https://pages.nist.gov/800-63-3/sp800-63b.html). La récupération d'un compte n'est qu'une autre façon de s'authentifier : elle ne doit pas être plus faible que l'authentification normale.

#### Pour

- Aucun que les mots de passe n'aient déjà.

#### Contre

- N'est plus reconnu comme un facteur d'authentification acceptable.
- Les réponses sont souvent faciles à deviner.
- Les réponses se trouvent souvent sur les réseaux sociaux ou ailleurs.
- Il faut choisir les questions avec soin, pour que l'utilisateur se souvienne des réponses des années plus tard.
- Sensible à l'hameçonnage.

## Ce que vous possédez

L'authentification par la possession demande un objet physique ou numérique. C'est la forme de MFA la plus courante, souvent associée à un mot de passe. Les types les plus répandus sont les jetons matériels et logiciels, et les certificats numériques. Bien mise en place, elle est bien plus difficile à compromettre pour un attaquant distant, mais elle contraint l'utilisateur à garder ce facteur sur lui chaque fois qu'il veut s'en servir.

### Jetons à mot de passe unique

Avec un jeton OTP, l'utilisateur doit fournir un code numérique qui change en permanence. Le plus courant est le TOTP, fondé sur l'heure, qui existe en matériel et en logiciel.

#### Jetons OTP matériels

Un jeton OTP matériel génère des codes numériques qui changent sans cesse, à saisir lors de l'authentification. Le plus connu est le [RSA SecureID](https://en.wikipedia.org/wiki/RSA_SecurID), qui génère un nombre à six chiffres renouvelé toutes les 60 secondes.

##### Pour

- Comme ce sont des appareils séparés, il est presque impossible pour un attaquant de les compromettre à distance.
- L'utilisateur n'a besoin ni de téléphone ni d'un autre appareil.

##### Contre

- Distribuer des jetons physiques est coûteux et compliqué.
- En cas de perte, acheter et expédier un nouveau jeton peut prendre longtemps.
- Certaines implémentations demandent un serveur, qui peut introduire de nouvelles vulnérabilités et un point de défaillance unique.
- Un jeton volé peut s'utiliser sans code PIN ni déverrouillage.
- Sensible à l'hameçonnage (même si le code dure peu).

#### Jetons OTP logiciels

Une solution moins chère et plus simple que le jeton matériel consiste à générer des codes TOTP par logiciel. L'utilisateur installe en général une application TOTP sur son téléphone, puis scanne un QR code fourni par l'application web, qui contient la graine initiale. L'application génère ensuite un nombre à six chiffres toutes les 60 secondes, comme un jeton matériel.

La plupart des sites utilisent des jetons TOTP standardisés, donc n'importe quelle application compatible convient. Quelques applications ont leur propre variante (comme Symantec), ce qui oblige à installer une application précise. Évitez-le et préférez une approche standard.

##### Pour

- L'absence de jetons physiques réduit beaucoup les coûts et la charge d'administration.
- Quand un utilisateur perd l'accès à son application TOTP, on peut en configurer une nouvelle sans lui expédier de jeton.
- TOTP est très répandu, et beaucoup d'utilisateurs ont déjà une application installée.
- Tant que l'écran du téléphone est verrouillé, un attaquant qui le vole ne peut pas utiliser le code.

##### Contre

- Les applications TOTP sont en général installées sur des mobiles, qui peuvent être compromis.
- L'application TOTP peut se trouver sur l'appareil même qui sert à s'authentifier.
- Les utilisateurs peuvent mal protéger leurs graines de sauvegarde.
- Tous les utilisateurs n'ont pas de mobile pour TOTP.
- Si le mobile est perdu, volé ou déchargé, l'utilisateur ne peut plus s'authentifier.
- Sensible à l'hameçonnage (même si le code dure peu).

### Universal Second Factor

Jetons matériels U2F

Universal Second Factor (U2F) est un standard pour jetons matériels USB ou NFC qui authentifient par défi et réponse, sans que l'utilisateur ait à saisir un code. En général, il appuie sur un bouton du jeton ou l'approche d'un lecteur NFC. Le jeton U2F le plus courant est la [YubiKey](https://www.yubico.com/products/yubikey-hardware/).

#### Pour

- Les jetons U2F résistent à l'hameçonnage, car la clé privée ne quitte jamais le jeton.
- Il suffit d'appuyer sur un bouton au lieu de taper un code.
- Comme ce sont des appareils séparés, il est presque impossible pour un attaquant de les compromettre à distance.
- U2F est pris en charge nativement par plusieurs grands navigateurs.
- Un jeton U2F ne demande ni téléphone ni autre appareil.

#### Contre

- Comme pour les jetons OTP matériels, l'usage de jetons physiques entraîne des coûts et une charge d'administration importants.
- Un jeton volé peut s'utiliser sans code PIN ni déverrouillage.
- Comme les jetons sont en général branchés en USB au poste, on les y oublie plus facilement.

### Certificats

Les certificats numériques sont des fichiers stockés sur l'appareil de l'utilisateur et présentés automatiquement avec son mot de passe. Le type le plus courant est le certificat X.509, plus connu sous le nom de [certificat client](https://cheatsheetseries.owasp.org/cheatsheets/Transport_Layer_Security_Cheat_Sheet.html#client-certificates-and-mutual-tls). Tous les grands navigateurs les prennent en charge, et une fois installés ils ne demandent plus aucune action. Chaque certificat doit être lié à un compte précis, pour empêcher un utilisateur de s'authentifier sur le compte d'un autre.

#### Pour

- Pas de jetons matériels à acheter ni à gérer.
- Une fois installés, les certificats sont très simples pour l'utilisateur.
- Les certificats se gèrent et se révoquent de façon centralisée.
- Résiste à l'hameçonnage.

#### Contre

- Les certificats numériques demandent une infrastructure de gestion de clés (PKI).
- Installer un certificat peut être difficile, surtout dans un environnement très restreint.
- Les proxys d'entreprise qui déchiffrent le SSL empêchent l'usage des certificats.
- Les certificats sont stockés sur le poste de l'utilisateur, et peuvent donc être volés si celui-ci est compromis.

### Cartes à puce

Une carte à puce a le format d'une carte bancaire et contient un certificat numérique, déverrouillé par un code PIN. Elle sert souvent à s'authentifier sur un système d'exploitation, rarement dans une application web.

#### Pour

- Une carte volée est inutilisable sans le code PIN.
- Une carte peut servir à plusieurs applications et systèmes.
- Résiste à l'hameçonnage.

#### Contre

- Gérer et distribuer des cartes coûte autant que des jetons matériels.
- Les navigateurs modernes ne prennent pas les cartes en charge nativement : il faut un logiciel tiers.
- La plupart des portables professionnels ont un lecteur intégré, mais souvent pas les ordinateurs personnels.
- Les cartes à puce demandent une PKI.

### SMS et appels téléphoniques

> [!WARNING]
> NIST SP 800-63B-4 classe les codes envoyés par SMS ou par le réseau téléphonique comme authentifiant *restreint*, à cause de l'interception SS7, du SIM swapping et du détournement de numéro. N'utilisez pas le SMS pour une application de grande valeur ou qui traite des données personnelles. Si c'est le seul facteur disponible, documentez l'acceptation du risque, limitez le débit par compte, surveillez les signes de SIM swapping et prévoyez de passer à TOTP, aux notifications push ou à WebAuthn/FIDO2.

Un SMS ou un appel peut fournir un code à usage unique, à saisir comme facteur supplémentaire. Vu les risques, n'utilisez pas ces méthodes pour une application qui contient des données personnelles ou présente un risque financier, comme la santé ou la banque. [NIST SP 800-63B](https://pages.nist.gov/800-63-3/sp800-63b.html) les classe comme authentifiants restreints et les déconseille pour les applications contenant des données personnelles.

#### Pour

- Assez simple à mettre en place.
- Oblige l'utilisateur à lier son compte à un numéro de mobile.

#### Contre

- Demande un mobile ou une ligne fixe.
- Demande du réseau ou un accès à Internet pour recevoir l'appel ou le message.
- Les appels et SMS peuvent être payants : il faut se protéger d'un attaquant qui demanderait un grand nombre de messages pour épuiser le budget.
- Sensible au SIM swapping.
- Le SMS peut arriver sur l'appareil même qui sert à s'authentifier.
- Sensible à l'hameçonnage.
- L'aperçu d'un SMS peut s'afficher sur l'écran verrouillé.
- Un SMS peut être lu par une application malveillante ou mal sécurisée.

### E-mail

La vérification par e-mail demande de saisir un code ou de cliquer sur un lien reçu par e-mail. On débat de savoir si c'est vraiment de la MFA : si la messagerie n'est pas elle-même protégée par la MFA, il suffit de connaître son mot de passe, souvent identique à celui de l'application. Elle est citée ici pour être complet.

#### Pour

- Très facile à mettre en place.
- Ne demande ni matériel ni mobile.

#### Contre

- Repose entièrement sur la sécurité de la messagerie, souvent sans MFA.
- Le mot de passe de la messagerie est souvent le même que celui de l'application.
- N'apporte aucune protection si la messagerie est compromise en premier.
- L'e-mail peut arriver sur l'appareil même qui sert à s'authentifier.
- Sensible à l'hameçonnage.

## Ce que vous êtes

L'authentification par l'inhérence repose sur les caractéristiques physiques de l'utilisateur. Elle est moins courante dans les applications web, car elle demande un matériel précis, et elle est souvent jugée la plus intrusive pour la vie privée. Elle est en revanche courante pour les systèmes d'exploitation et présente dans certaines applications mobiles.

### Biométrie

Plusieurs types de biométrie sont courants :

- Empreintes digitales
- Reconnaissance faciale
- Scan de l'iris
- Reconnaissance vocale

#### Pour

- Une biométrie bien faite est difficile à tromper et demande une attaque ciblée.
- Rapide et pratique pour l'utilisateur.

#### Contre

- L'utilisateur doit s'enregistrer manuellement.
- Il faut souvent un matériel spécifique, parfois cher.
- Vie privée : des informations physiques sensibles sont stockées.
- Des données biométriques compromises sont difficiles à changer.
- Le matériel peut avoir ses propres vecteurs d'attaque.

## L'endroit où vous êtes

L'authentification par la localisation repose sur la position physique de l'utilisateur. On dit parfois que la position sert seulement à décider d'exiger ou non la MFA (voir [plus haut](#when-to-require-mfa)), mais cela revient à en faire un facteur à part entière. Deux exemples connus : les [politiques d'accès conditionnel](https://docs.microsoft.com/en-us/azure/active-directory/conditional-access/overview) de Microsoft Azure et le [déverrouillage réseau](https://docs.microsoft.com/en-us/windows/security/information-protection/bitlocker/bitlocker-how-to-enable-network-unlock) de BitLocker.

### Adresse IP source

L'adresse IP source de l'utilisateur peut servir de facteur, en général avec une liste d'autorisation. Cette liste peut être statique (plages de l'entreprise) ou dynamique (adresses depuis lesquelles l'utilisateur s'est déjà authentifié).

#### Pour

- Très simple pour l'utilisateur.
- Demande très peu de configuration et de gestion.

#### Contre

- N'apporte aucune protection si le système de l'utilisateur est compromis.
- N'apporte aucune protection contre une personne malveillante en interne.
- Les adresses de confiance doivent être soigneusement limitées (par exemple si le Wi-Fi invité ouvert utilise la même plage IP que l'entreprise).

### Géolocalisation

Plutôt que l'adresse IP exacte, on peut utiliser la zone géographique à laquelle elle est rattachée. C'est moins précis, mais plus réaliste quand les adresses ne sont pas fixes. On s'en sert souvent pour demander un facteur de plus quand la tentative vient d'un autre pays que d'habitude.

#### Pour

- Très simple pour l'utilisateur.

#### Contre

- N'apporte aucune protection si le système de l'utilisateur est compromis.
- N'apporte aucune protection contre une personne malveillante en interne.
- Facile à contourner en obtenant une adresse IP dans le pays ou le lieu de confiance.
- Les fonctions de confidentialité comme le [relais privé iCloud](https://support.apple.com/en-us/102602) d'Apple et les VPN la rendent moins fiable.

### Géorepérage (geofencing)

Le géorepérage est une version plus précise de la géolocalisation : l'utilisateur définit une zone où il a le droit de s'authentifier. On l'utilise souvent dans les applications mobiles, où la position se détermine avec une grande précision grâce au GPS.

#### Pour

- Très simple pour l'utilisateur.
- Bon niveau de protection contre les attaquants distants.

#### Contre

- N'apporte aucune protection si le système de l'utilisateur est compromis.
- N'apporte aucune protection contre une personne malveillante en interne.
- N'apporte aucune protection contre un attaquant physiquement proche du lieu de confiance.

## Ce que vous faites

L'authentification comportementale repose sur le comportement de l'utilisateur : sa façon de taper, de bouger la souris ou de se servir de son mobile. C'est la forme de MFA la moins courante ; on la combine avec d'autres facteurs pour augmenter la certitude sur l'identité. C'est aussi la plus difficile à mettre en place : elle peut demander un matériel précis, beaucoup de données et de puissance de calcul.

### Profilage comportemental

Le profilage repose sur la façon dont l'utilisateur interagit avec l'application : heures de connexion, appareils, navigation. Il devient vite plus courant dans les applications web, combiné à l'[authentification fondée sur le risque](#risk-based-authentication) et aux systèmes d'[analyse du comportement (UEBA)](https://learn.microsoft.com/en-us/azure/sentinel/identify-threats-with-entity-behavior-analytics).

#### Pour

- Ne demande aucune action à l'utilisateur.
- Permet d'authentifier l'utilisateur en continu.
- Se combine bien avec d'autres facteurs pour augmenter la certitude sur l'identité.

#### Contre

- Les premières implémentations étaient souvent imprécises et produisaient beaucoup de faux positifs.
- Demande beaucoup de données et de puissance de calcul.
- Peut être difficile à mettre en place quand le comportement des utilisateurs change souvent.

### Dynamique de frappe et de souris

Cette méthode analyse la façon de taper et de bouger la souris : temps entre deux touches, temps entre l'appui et le relâchement, vitesse et accélération de la souris. Elle reste surtout théorique et peu utilisée.

#### Pour

- Ne demande aucun matériel supplémentaire.
- Ne demande aucune action supplémentaire à l'utilisateur.
- Permet d'authentifier l'utilisateur en continu.
- Permet de détecter que ce n'est pas l'utilisateur qui se sert du système.
- Permet de détecter que l'utilisateur agit sous la contrainte.
- Permet de détecter que l'utilisateur n'est pas en état d'utiliser le système.

#### Contre

- Sans doute pas assez précise pour servir de seul facteur.
- Peut être imitée par une IA ou d'autres attaques avancées.

### Analyse de la démarche

L'analyse de la démarche étudie la façon de marcher avec des caméras et des capteurs. On la trouve dans la sécurité physique, rarement dans les applications web. Une application mobile pourrait détecter la démarche avec l'accéléromètre et s'en servir comme facteur, mais cela reste surtout théorique.

#### Pour

- Très difficile à imiter.
- Peut fonctionner sans action de l'utilisateur.

#### Contre

- Demande un matériel spécifique.
- Peu testée en dehors de la sécurité physique.

## Authentification adaptative ou fondée sur le risque

L'authentification adaptative (ou fondée sur le risque) ajuste ses exigences selon le contexte de la tentative. Elle améliore l'expérience utilisateur tout en renforçant la sécurité, car elle n'ajoute des vérifications que lorsque le risque est élevé.

Signaux courants pour évaluer le risque :

- Géolocalisation et réputation de l'IP
- Empreinte de l'appareil
- Heure d'accès (connexion à 3 h du matin, par exemple)
- Biométrie comportementale (vitesse de frappe, mouvements de souris)
- Identifiants connus comme compromis

Si un risque est détecté, le système peut :

- Demander un facteur supplémentaire (un OTP, par exemple)
- Imposer une nouvelle authentification
- Refuser l'accès et déclencher une alerte ou une protection du compte

Pour savoir quand redemander une authentification après un événement à haut risque (récupération de compte, activité suspecte), voir la partie [Nouvelle authentification après un événement à risque](authentication.md#reauthentication-after-risk-events) de la fiche Authentification

Cette méthode est très utilisée dans les systèmes modernes pour équilibrer confort et sécurité. Les développeurs doivent toutefois s'assurer que les signaux de risque ne peuvent pas être falsifiés et que les mécanismes de secours ne sont pas plus faibles que la MFA principale.

**Exemple** : un utilisateur se connecte depuis un appareil de confiance, dans un lieu habituel : rien de plus n'est demandé. S'il se connecte depuis un nouveau pays par un nœud de sortie Tor, le système exige une vérification par SMS ou verrouille le compte jusqu'à une vérification supplémentaire.

## Références et lectures complémentaires

- [NIST SP 800-63](https://pages.nist.gov/800-63-3/sp800-63b.html)
- [Your Pa$$word doesn't matter](https://techcommunity.microsoft.com/t5/Azure-Active-Directory-Identity/Your-Pa-word-doesn-t-matter/ba-p/731984)
- [FIDO2](https://fidoalliance.org/fido2/)
- [ENISA Handbook on Security of Personal Data Processing](https://www.enisa.europa.eu/publications/handbook-on-security-of-personal-data-processing/@@download/fullReport)
- [Google Cloud Adding MFA](https://cloud.google.com/identity-platform/docs/web/mfa)

---

- Source : [OWASP Cheat Sheet Series, Multifactor Authentication](https://cheatsheetseries.owasp.org/cheatsheets/Multifactor_Authentication_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

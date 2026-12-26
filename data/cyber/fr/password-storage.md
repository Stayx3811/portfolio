# Stockage des mots de passe

## Introduction

Cette fiche présente les bonnes méthodes pour stocker les mots de passe d'authentification. Une fois stockés, ils doivent rester protégés d'un attaquant même si l'application ou la base de données est compromise. Heureusement, la plupart des langages et frameworks modernes fournissent de quoi les stocker de façon sûre.

Un mot de passe ne doit jamais être stocké en clair. Il doit être protégé par un algorithme de hachage fort et lent, comme Argon2id, bcrypt ou PBKDF2. Un sel unique doit être ajouté à chaque mot de passe pour empêcher l'usage de tables précalculées comme les tables arc-en-ciel. Les algorithmes rapides comme SHA-256 ne conviennent pas, car ils permettent d'essayer très vite un grand nombre de mots de passe. Des algorithmes lents et gourmands en mémoire rendent la force brute nettement plus difficile, coûteuse et longue.

En résumé, nos recommandations :

- **Utilisez [Argon2id](#argon2id) avec au minimum 19 Mio de mémoire, 2 itérations et un degré de parallélisme de 1.**
- **Si [Argon2id](#argon2id) n'est pas disponible, utilisez [scrypt](#scrypt) avec un paramètre de coût CPU/mémoire d'au moins (2^17), une taille de bloc d'au moins 8 (1024 octets) et un paramètre de parallélisme de 1.**
- **Pour les systèmes anciens sous [bcrypt](#bcrypt), utilisez un facteur de travail d'au moins 10 et limitez les mots de passe à 72 octets.**
- **Si la conformité FIPS-140 est exigée, utilisez [PBKDF2](#pbkdf2) avec un facteur de travail d'au moins 600 000 et HMAC-SHA-256 comme fonction de hachage interne.**
- **Pensez à ajouter un [poivre](#peppering) pour renforcer la défense en profondeur (seul, il n'apporte aucune sécurité supplémentaire).**

## Contexte

### Hachage ou chiffrement

Le hachage et le chiffrement protègent tous deux des données sensibles, mais dans presque tous les cas **les mots de passe doivent être hachés avec un algorithme moderne et adaptatif (Argon2id, bcrypt ou PBKDF2), et non chiffrés ou stockés en clair.**

Comme **le hachage est une fonction à sens unique** (on ne peut pas « déchiffrer » une empreinte pour retrouver la valeur d'origine), c'est l'approche la plus adaptée pour vérifier un mot de passe. Même si un attaquant obtient l'empreinte, il ne peut pas s'en servir pour se connecter à la place de la victime.

Comme **le chiffrement est une fonction réversible**, on peut retrouver le texte d'origine à partir des données chiffrées. Il convient à des données comme l'adresse d'un utilisateur, affichée en clair sur son profil. Hacher cette adresse donnerait un résultat inutilisable.

Le chiffrement d'un mot de passe ne se justifie que dans de rares cas où il faut retrouver le mot de passe en clair. Par exemple si l'application doit s'en servir pour s'authentifier auprès d'un autre système qui ne propose pas de moyen moderne d'accorder un accès par programme, comme OpenID Connect (OIDC). Dès que possible, choisissez une autre architecture pour ne pas avoir à stocker de mots de passe chiffrés.

Pour plus de conseils sur le chiffrement, voir la fiche [Cryptographic Storage Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Cryptographic_Storage_Cheat_Sheet.html).

### Quand les empreintes peuvent être cassées

**Un mot de passe fort, stocké avec un algorithme moderne et de bonnes pratiques de hachage, doit être pratiquement impossible à casser.** C'est à vous, propriétaire de l'application, de choisir un algorithme moderne.

Dans certaines situations, un attaquant peut toutefois « casser » une empreinte de cette façon :

- Choisir un mot de passe que la victime a pu utiliser (par exemple `password1!`)
- Calculer son empreinte
- Comparer cette empreinte à celle de la victime. Si elles correspondent, l'empreinte est « cassée » et le mot de passe en clair est connu.

En général, l'attaquant répète l'opération avec une longue liste de candidats :

- Des listes de mots de passe issues d'autres sites compromis
- La force brute (tous les candidats possibles)
- Des dictionnaires ou des listes de mots de passe courants

Le nombre de combinaisons peut être énorme, mais avec du matériel rapide (comme des GPU) et des services cloud louant beaucoup de serveurs, casser des mots de passe coûte assez peu à un attaquant, surtout quand les bonnes pratiques de hachage ne sont pas suivies.

## Renforcer le stockage des mots de passe

### Le sel

Un sel est une chaîne unique et aléatoire ajoutée à chaque mot de passe au moment du hachage. Comme il diffère pour chaque utilisateur, l'attaquant doit casser les empreintes une par une avec leur sel, au lieu de calculer une empreinte une fois et de la comparer à toutes les autres. Casser un grand nombre d'empreintes devient beaucoup plus difficile, car le temps nécessaire croît proportionnellement à leur nombre.

Le sel protège aussi contre le calcul préalable d'empreintes (tables arc-en-ciel, recherches en base de données). Enfin, il empêche de savoir si deux utilisateurs ont le même mot de passe sans casser les empreintes : avec des sels différents, les empreintes diffèrent même pour un mot de passe identique.

Dans leur spécification, les fonctions modernes comme [Argon2id](#argon2id), [bcrypt](#bcrypt) et [PBKDF2](#pbkdf2) demandent à l'appelant de fournir un sel. Mais la plupart des bibliothèques répandues génèrent et gèrent les sels elles-mêmes : utilisées correctement, elles évitent en général au développeur de s'en occuper.

### Le poivre

Le [poivre](https://datatracker.ietf.org/doc/html/draft-ietf-kitten-password-storage-07#section-4.2) regroupe des stratégies qui s'ajoutent au sel pour apporter une couche de protection. Il empêche un attaquant de casser les empreintes s'il n'a accès qu'à la base de données, par exemple après une injection SQL ou en récupérant une sauvegarde.

#### Exigences communes aux stratégies de poivre

- Un poivre est **partagé entre les mots de passe stockés**, il n'est pas *unique* à chaque mot de passe comme le sel.
- Contrairement au sel, le poivre ne doit pas être public et **ne doit pas être stocké avec l'empreinte générée**. Il se conserve à part de la base des mots de passe.
- Le poivre est un secret : il se range dans un coffre à secrets ou un HSM (module matériel de sécurité). La fiche [Secrets Management Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Secrets_Management_Cheat_Sheet.html) explique comment stocker des secrets.
- Si le poivre est compromis, il faut le changer. Or on ne peut pas le changer sans connaître le mot de passe de l'utilisateur. Changer de poivre oblige donc tous les utilisateurs protégés par l'ancien à réinitialiser leur mot de passe.

#### Poivre avant hachage

Ici, le poivre est ajouté au mot de passe avant le hachage, et l'empreinte calculée est stockée en base. Le poivre doit être une valeur aléatoire générée de façon sûre. Voir la fiche [Cryptographic_Storage_Cheat_Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Cryptographic_Storage_Cheat_Sheet.html#secure-random-number-generation) sur la génération de valeurs aléatoires.

#### Poivre après hachage

Ici, le mot de passe est haché normalement, puis l'empreinte obtenue est hachée une seconde fois avec un HMAC (HMAC-SHA256 ou HMAC-SHA512 selon la longueur de sortie voulue) avant d'être stockée. Le poivre sert alors de clé HMAC et doit être généré selon les exigences de cet algorithme.

### Utiliser un facteur de travail

 Le facteur de travail est le nombre d'itérations de l'algorithme pour chaque mot de passe (en général, `2^work` itérations). Il est le plus souvent enregistré dans l'empreinte. Il rend le calcul plus coûteux, donc ralentit l'attaquant ou augmente le coût de son attaque.

Choisissez un équilibre entre sécurité et performance. Un facteur élevé complique le travail de l'attaquant, mais ralentit aussi la vérification d'une connexion. Trop élevé, il dégrade les performances de l'application, et un attaquant peut en profiter pour provoquer un déni de service en saturant le processeur du serveur avec un grand nombre de tentatives de connexion.

Il n'existe pas de valeur idéale : elle dépend des performances du serveur et du nombre d'utilisateurs. Il faut faire des essais sur les serveurs réellement utilisés. En règle générale, le calcul d'une empreinte doit prendre moins d'une seconde.

#### Augmenter le facteur de travail

L'un des grands avantages du facteur de travail est qu'on peut l'augmenter au fil du temps, à mesure que le matériel devient plus puissant et moins cher.

La méthode la plus courante consiste à attendre la prochaine connexion de l'utilisateur, puis à hacher de nouveau son mot de passe avec le nouveau facteur. Les empreintes auront donc des facteurs différents, et certaines ne seront jamais mises à jour si l'utilisateur ne revient pas. Selon l'application, il peut être judicieux de supprimer les anciennes empreintes et d'exiger une réinitialisation à la prochaine connexion, pour ne pas conserver d'empreintes anciennes et moins sûres.

## Algorithmes de hachage de mots de passe

Certains algorithmes modernes ont été conçus exprès pour stocker des mots de passe. Ils doivent donc être lents (contrairement à MD5 et SHA-1, conçus pour être rapides), et leur lenteur se règle par le facteur de travail.

Inutile de cacher l'algorithme utilisé par une application. Avec un algorithme moderne et de bons paramètres, vous pouvez sans risque l'annoncer publiquement et figurer [dans cette liste](https://pulse.michalspacek.cz/passwords/storages).

Préférez les algorithmes modernes, conçus pour résister aux attaques par GPU et aux attaques sur la mémoire. Pour une nouvelle application, prenez un algorithme récent s'il est disponible ; un algorithme plus ancien peut rester acceptable sur un système existant, avec une configuration adaptée.

Trois algorithmes sont à considérer.

### Argon2id

[Argon2](https://en.wikipedia.org/wiki/Argon2) a gagné la [Password Hashing Competition](https://en.wikipedia.org/wiki/Password_Hashing_Competition) de 2015. Des trois versions d'Argon2, utilisez Argon2id : elle résiste de façon équilibrée aux attaques par canal auxiliaire et aux attaques par GPU.

Au lieu d'un simple facteur de travail, Argon2id a trois paramètres : la taille minimale de mémoire (m), le nombre minimal d'itérations (t) et le degré de parallélisme (p). Nous recommandons ces réglages :

Ces paramètres déterminent le coût du calcul d'une empreinte. Augmenter la mémoire, les itérations ou le parallélisme ralentit nettement le cassage et le rend plus coûteux, tout en restant praticable pour les connexions légitimes si le réglage est bon.

- m=47104 (46 Mio), t=1, p=1 (ne pas utiliser avec Argon2i)
- m=19456 (19 Mio), t=2, p=1 (ne pas utiliser avec Argon2i)
- m=12288 (12 Mio), t=3, p=1
- m=9216 (9 Mio), t=4, p=1
- m=7168 (7 Mio), t=5, p=1

Ces réglages offrent un niveau de défense équivalent ; seul change le compromis entre processeur et mémoire.

### scrypt

[scrypt](http://www.tarsnap.com/scrypt/scrypt.pdf) est une fonction de dérivation de clé à partir d'un mot de passe, créée par [Colin Percival](https://twitter.com/cperciva). [Argon2id](#argon2id) reste le meilleur choix, mais [scrypt](#scrypt) convient quand il n'est pas disponible.

Comme [Argon2id](#argon2id), scrypt a trois paramètres : le coût minimal en mémoire (N), la taille de bloc (r) et le degré de parallélisme (p). Utilisez l'un de ces réglages :

- N=2^17 (128 Mio), r=8 (1024 octets), p=1
- N=2^16 (64 Mio), r=8 (1024 octets), p=2
- N=2^15 (32 Mio), r=8 (1024 octets), p=3
- N=2^14 (16 Mio), r=8 (1024 octets), p=5
- N=2^13 (8 Mio), r=8 (1024 octets), p=10

Ces réglages offrent un niveau minimal de défense similaire ; le compromis porte surtout sur le parallélisme et la mémoire.

### bcrypt

La fonction [bcrypt](https://en.wikipedia.org/wiki/bcrypt) **ne doit servir** qu'aux systèmes anciens où Argon2 et scrypt ne sont pas disponibles.

Le facteur de travail doit être aussi grand que le permettent les performances du serveur de vérification, avec un minimum de 10.

#### Limites d'entrée de bcrypt

bcrypt accepte au maximum 72 octets en entrée [dans la plupart des implémentations](https://security.stackexchange.com/questions/39849/does-bcrypt-have-a-maximum-password-length) ; imposez donc une longueur maximale de 72 octets (ou moins si votre implémentation a une limite plus basse).

#### Pré-hacher les mots de passe avec bcrypt

Une autre approche consiste à hacher d'abord le mot de passe avec un algorithme rapide comme SHA-2, HMAC ou BLAKE3, puis à passer le résultat à bcrypt (`bcrypt(H($password)), $salt, $cost)`). Cela peut être **dangereux** à cause des octets nuls dans l'empreinte et du [password shucking](https://www.youtube.com/watch?v=OQD3qDYMyYQ).

Le bcrypt d'origine attend une chaîne terminée par un octet nul : l'empreinte n'est donc utilisée que jusqu'à son premier octet nul. (`bcrypt(H($password)), $salt, $cost) == bcrypt("", $salt, $cost)` si `H($password)[0] == 0`) Le risque de collision augmente quand on [combine bcrypt avec d'autres fonctions de hachage](https://blog.ircmaxell.com/2015/03/security-issue-combining-bcrypt-with.html) ; on l'évite en encodant l'empreinte en caractères imprimables, par exemple en base64. Le base64 peut faire dépasser 72 caractères aux grandes empreintes comme SHA-512, qui sont alors un peu tronquées ; c'est [négligeable](https://soatok.blog/2024/11/27/beyond-bcrypt/).

Le password shucking exploite le fait qu'il est facile de vérifier si `bcrypt(base64(H($password))), $salt, $cost) == bcrypt(base64($leaked_hash), $salt, $cost)`. Si la fonction interne `H` a été utilisée ailleurs avec le même mot de passe et que l'attaquant connaît cette empreinte, casser le mot de passe revient à casser la fonction `H`. Utiliser SHA-512 seul (soit `bcrypt(base64(sha512($password))), $salt, $cost)`) est une **pratique dangereuse**, aussi peu sûre que SHA-512 seul. Le password shucking ne marche que si l'attaquant connaît une empreinte fuitée, par une base de fuites ou des tables arc-en-ciel. Un [poivre](#peppering) permet de s'en protéger.

En résumé, si bcrypt est obligatoire et que le mot de passe doit être pré-haché, faites `bcrypt(base64(hmac-sha384(data:$password, key:$pepper)), $salt, $cost)` et stockez le poivre hors de la base de données.

### PBKDF2

[PBKDF2](https://en.wikipedia.org/wiki/PBKDF2) est recommandé par le [NIST](https://pages.nist.gov/800-63-3/sp800-63b.html#memsecretver) et possède des implémentations validées FIPS-140 : c'est l'algorithme à préférer quand elles sont exigées.

PBKDF2 demande de choisir un algorithme de hachage interne, HMAC ou autre. HMAC-SHA-256 est largement pris en charge et recommandé par le NIST.

Le facteur de travail de PBKDF2 est un nombre d'itérations, à régler selon l'algorithme interne choisi.

- PBKDF2-HMAC-SHA256 : 600 000 itérations (recommandé)
- PBKDF2-HMAC-SHA512 : 220 000 itérations
- PBKDF2-HMAC-SHA1 : 1 400 000 itérations, **pour l'existant seulement** : ne le choisissez pas pour un nouveau système. NIST SP 800-131A Rev. 2 interdit SHA-1 pour tout nouvel usage après 2030.

### PBKDF2 parallèle

- PPBKDF2-SHA512 : coût 2
- PPBKDF2-SHA256 : coût 5
- PPBKDF2-SHA1 : coût 10

Ces réglages offrent une défense équivalente. ([Chiffres de décembre 2022, d'après des tests sur GPU RTX 4000](https://tobtu.com/minimum-password-settings/))

#### Pré-hachage avec PBKDF2

Quand PBKDF2 est utilisé avec un HMAC et que le mot de passe dépasse la taille de bloc de la fonction (64 octets pour SHA-256), il est automatiquement pré-haché. Par exemple, le mot de passe « This is a password longer than 512 bits which is the block size of SHA-256 » devient l'empreinte (en hexadécimal) : `fa91498c139805af73f7ba275cca071e78d78675027000c99a9925e2ec92eedd`.

Une bonne implémentation de PBKDF2 pré-hache avant la phase d'itérations coûteuse. Certaines refont cependant la conversion à chaque itération, ce qui rend le hachage d'un mot de passe long bien plus coûteux que celui d'un court. Des mots de passe très longs peuvent alors provoquer un déni de service, comme la vulnérabilité publiée dans [Django](https://www.djangoproject.com/weblog/2013/sep/15/security/) en 2013. Pré-hacher soi-même réduit ce risque, mais demande d'ajouter un [sel](#salting) à cette étape.

## Mettre à niveau d'anciennes empreintes

Une application ancienne qui utilise un algorithme moins sûr, comme MD5 ou SHA-1, peut passer à l'un des algorithmes modernes décrits plus haut. Quand l'utilisateur saisit son mot de passe (en général à la connexion), hachez cette saisie avec le nouvel algorithme. Faites expirer le mot de passe actuel et exigez-en un nouveau, pour que les anciennes empreintes, moins sûres, ne servent plus à un attaquant.

Cela signifie toutefois que les anciennes empreintes restent en base jusqu'à la prochaine connexion. Deux approches permettent d'éviter ce problème.

Première méthode : faire expirer et supprimer les empreintes des utilisateurs inactifs depuis longtemps, et exiger une réinitialisation pour se reconnecter. C'est sûr, mais pas très agréable. Faire expirer beaucoup de mots de passe peut surcharger le support, ou être pris par les utilisateurs pour le signe d'une fuite.

Seconde méthode : utiliser les empreintes existantes comme entrée d'un algorithme plus sûr. Par exemple, si l'application stockait `md5($password)`, on passe facilement à `bcrypt(md5($password))`. Empiler les empreintes évite de connaître le mot de passe d'origine, mais peut les rendre plus faciles à casser. Remplacez-les par une empreinte directe du mot de passe à la prochaine connexion.

Quelle que soit la méthode choisie, il faudra la faire évoluer un jour : rendez ce changement aussi simple que possible. Pendant la transition, acceptez un mélange d'anciens et de nouveaux algorithmes. C'est plus simple si l'algorithme et le facteur de travail sont enregistrés avec l'empreinte dans un format standard, par exemple le [format modulaire PHC](https://github.com/P-H-C/phc-string-format/blob/master/phc-sf-spec.md).

### Caractères internationaux

Votre bibliothèque de hachage doit accepter un large éventail de caractères et être compatible avec tous les points de code Unicode, pour que les utilisateurs disposent de tous les caractères de leurs appareils, notamment des claviers mobiles. Ils doivent pouvoir choisir un mot de passe dans n'importe quelle langue et y mettre des pictogrammes. L'entropie de la saisie ne doit pas être réduite avant le hachage, et la bibliothèque doit savoir traiter une entrée contenant un octet NULL.

---

- Source : [OWASP Cheat Sheet Series, Password Storage](https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

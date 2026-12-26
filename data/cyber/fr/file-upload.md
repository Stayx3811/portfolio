# Envoi de fichiers

## Introduction

L'envoi de fichiers devient une fonction de plus en plus essentielle : photo, CV, vidéo de présentation d'un projet. L'application doit savoir écarter les fichiers faux ou malveillants, pour sa sécurité et celle de ses utilisateurs.

En bref, voici les principes d'un envoi de fichiers sûr :

- **Listez les extensions permises. N'acceptez que des extensions sûres et nécessaires au métier**
    - **Appliquez la [validation des entrées](input-validation.md#file-upload-validation) avant de valider les extensions.**
- **Validez le type du fichier, sans vous fier à l'[en-tête Content-Type](https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Content-Type), qui peut être falsifié**
- **Remplacez le nom du fichier par un nom généré par l'application**
- **Limitez la longueur du nom. Restreignez les caractères si possible**
- **Limitez la taille du fichier**
- **N'autorisez l'envoi qu'aux utilisateurs habilités**
- **Stockez les fichiers sur un autre serveur, ou à défaut hors de la racine web**
    - **Si les fichiers sont publics, passez par un gestionnaire qui associe un identifiant à un nom de fichier dans l'application (someid -> file.ext)**
- **Passez le fichier à l'antivirus ou dans un bac à sable, si possible, pour vérifier qu'il ne contient rien de malveillant**
- **Passez le fichier par un outil CDR (désarmement et reconstruction du contenu) si son type s'y prête (PDF, DOCX, etc.)**
- **Vérifiez que les bibliothèques utilisées sont bien configurées et à jour**
- **Protégez l'envoi contre les attaques [CSRF](cross-site-request-forgery-prevention.md)**

## Menaces liées à l'envoi de fichiers

Pour savoir quels contrôles mettre en place, il faut d'abord connaître les menaces. Les parties suivantes présentent les risques de cette fonction.

### Fichiers malveillants

L'attaquant envoie un fichier dans un but malveillant, par exemple :

1. Exploiter une vulnérabilité de l'analyseur ou du module de traitement (_par exemple_ [ImageTrick Exploit](https://imagetragick.com/), [XXE](https://owasp.org/www-community/vulnerabilities/XML_External_Entity_%28XXE%29_Processing))
2. Se servir du fichier pour de l'hameçonnage (_par exemple_ un formulaire de candidature)
3. Envoyer une bombe ZIP, une bombe XML (attaque « billion laughs ») ou de très gros fichiers, pour remplir le stockage et nuire à la disponibilité du serveur
4. Écraser un fichier existant du système
5. Du contenu actif côté client (XSS, CSRF, etc.), dangereux pour les autres utilisateurs si les fichiers sont publics.

### Accès public aux fichiers

Si le fichier envoyé est accessible publiquement, d'autres menaces s'ajoutent :

1. La divulgation publique d'autres fichiers
2. Un déni de service en demandant beaucoup de fichiers : les requêtes sont petites, mais les réponses bien plus grosses
3. Un contenu illégal, offensant ou dangereux (_par exemple_ des données personnelles ou protégées par le droit d'auteur), dont vous deviendriez l'hébergeur.

## Protéger l'envoi de fichiers

Il n'existe pas de solution miracle pour valider le contenu des utilisateurs. Une défense en profondeur rend l'envoi plus difficile à détourner et l'adapte aux besoins du service. Combinez plusieurs techniques, car aucune ne suffit seule.

### Valider l'extension

Validez après avoir décodé le nom du fichier, avec un filtre adapté pour éviter les contournements connus, comme :

- Les doubles extensions, _par exemple_ `.jpg.php`, qui contournent sans peine l'expression `\.jpg`
- Les octets nuls, _par exemple_ `.php%00.jpg`, où `.jpg` est tronqué et `.php` devient l'extension
- Les expressions régulières génériques, mal testées ou mal relues. N'écrivez pas votre propre logique sans bien connaître le sujet.

La fiche [Input Validation CS](input-validation.md) explique comment analyser correctement l'extension.

#### Lister les extensions permises

N'acceptez que des extensions _indispensables au métier_, et aucune extension _inutile_. Par exemple, si le système demande :

- l'envoi d'une image, n'autorisez qu'un type convenu, adapté au besoin ;
- l'envoi d'un CV, autorisez les extensions `docx` et `pdf`.

Selon les besoins, choisissez les types de fichiers **les moins nocifs** et **les moins risqués**.

#### Bloquer des extensions

Repérez les types de fichiers potentiellement dangereux et bloquez les extensions que vous jugez nocives pour votre service.

Bloquer certaines extensions est une protection faible à elle seule. L'article [Unrestricted File Upload vulnerability](https://owasp.org/www-community/vulnerabilities/Unrestricted_File_Upload) décrit comment les attaquants tentent de contourner ce contrôle.

### Valider le Content-Type

_Le Content-Type d'un fichier est fourni par l'utilisateur : on ne peut pas s'y fier, car il est trivial à falsifier. Il ne garantit pas la sécurité, mais permet un contrôle rapide contre l'envoi involontaire d'un mauvais type de fichier._

En plus de l'extension, on peut contrôler le type MIME, pour se protéger rapidement des attaques simples.

Utilisez de préférence une liste d'autorisation, ou à défaut une liste de blocage.

### Valider la signature du fichier

En complément de la [validation du Content-Type](#content-type-validation), on peut comparer la signature du fichier à celle du type attendu.

> Ne l'utilisez pas seule : la contourner est courant et facile.

### Sécuriser le nom du fichier

Un nom de fichier peut mettre le système en danger, par des caractères interdits ou des noms spéciaux et réservés. Pour Windows, voir ce [guide MSDN](https://docs.microsoft.com/en-us/windows/win32/fileio/naming-a-file?redirectedfrom=MSDN#naming-conventions). Pour une vue plus large des systèmes de fichiers et de leur traitement des noms, voir la [page Wikipédia sur les noms de fichiers](https://en.wikipedia.org/wiki/Filename).

Pour éviter cette menace, il est essentiel de créer le nom à partir d'une **chaîne aléatoire**, comme un UUID ou GUID. Si le métier exige le nom d'origine, validez-le contre les attaques côté client (_par exemple_ un contenu actif menant à des XSS et CSRF) et côté serveur (_par exemple_ l'écrasement ou la création de fichiers spéciaux). Tenez compte de la longueur maximale du système qui stocke les fichiers, car chacun a la sienne. Si vous devez garder les noms des utilisateurs :

- Fixez une longueur maximale
- N'autorisez qu'un ensemble précis de caractères : alphanumériques, tiret, espace et point
    - Indiquez à l'utilisateur ce qu'est un nom acceptable.
    - Limitez les points en début de nom (fichiers cachés) et les points consécutifs (traversée de répertoires).
    - Limitez le tiret et les espaces en début de nom, pour traiter les fichiers plus sûrement avec des scripts shell.
    - Si ce n'est pas possible, bloquez les caractères dangereux pour le framework et le système qui stockent et utilisent les fichiers.

### Valider le contenu du fichier

Comme indiqué dans la partie [Accès public aux fichiers](#public-file-retrieval), le contenu peut être malveillant, déplacé ou illégal.

Selon le type attendu, une validation particulière est possible :

- Pour les **images**, les réécrire détruit tout contenu malveillant injecté ; on peut le faire par [randomisation](https://security.stackexchange.com/a/8625/118367).
- Pour les **documents Microsoft**, [Apache POI](https://poi.apache.org/) aide à valider les documents envoyés.
- Les **fichiers ZIP** sont déconseillés : ils peuvent contenir tout type de fichier et leurs vecteurs d'attaque sont nombreux.

Le service doit permettre aux utilisateurs de signaler un contenu illégal, et aux titulaires de droits de signaler un abus.

Si les moyens le permettent, faites examiner les fichiers par une personne, dans un bac à sable, avant de les rendre publics.

Automatiser une partie de cet examen peut aider, mais c'est délicat et à bien étudier avant usage. Certains services (_par exemple_ Virus Total) fournissent des API qui comparent les fichiers à des empreintes malveillantes connues. Certains frameworks vérifient le type réel du contenu par rapport à des types prédéfinis, comme [ASP.NET Drawing Library](https://docs.microsoft.com/en-us/dotnet/api/system.drawing.imaging.imageformat). Attention aux fuites de données et à la collecte d'informations par les services publics.

### Emplacement de stockage

Choisissez l'emplacement selon les besoins de sécurité et du métier. Les points suivants sont classés par priorité de sécurité et peuvent se cumuler :

1. Stockez les fichiers sur un **autre hôte**, pour séparer complètement l'application qui sert l'utilisateur de la machine qui reçoit et stocke les fichiers.
2. Stockez les fichiers **hors de la racine web**, avec un accès réservé à l'administration.
3. Stockez les fichiers **dans la racine web**, avec des droits d'écriture seulement.
   - Si un accès en lecture est nécessaire, il faut des contrôles adaptés (_par exemple_ IP interne, utilisateur habilité, etc.)

Stocker les fichiers en base de données, de façon réfléchie, est une autre technique. Elle sert parfois aux sauvegardes automatiques, aux attaques qui ne visent pas le système de fichiers et aux problèmes de droits. En contrepartie, elle peut poser des problèmes de performance et de volume pour la base et ses sauvegardes, et ouvre la porte aux injections SQL. À réserver aux équipes qui ont un DBA, quand elle apporte un vrai gain par rapport au système de fichiers.

> Certains fichiers sont envoyés par e-mail ou traités dès leur réception, sans être stockés. Il faut appliquer les mesures de cette fiche avant toute action sur eux.

### Permissions des utilisateurs

Avant tout accès au service d'envoi, vérifiez l'utilisateur à deux niveaux :

- Authentification
    - L'utilisateur doit être inscrit, ou au moins identifiable, pour qu'on puisse limiter ses envois
- Autorisation
    - L'utilisateur doit avoir le droit de consulter ou de modifier les fichiers

### Permissions du système de fichiers

> Définissez les droits des fichiers selon le principe du moindre privilège.

Le stockage doit garantir que :

- Seuls les utilisateurs système autorisés peuvent lire les fichiers
- Seuls les droits nécessaires sont définis sur le fichier
    - Si le fichier doit être exécuté, analysez-le d'abord, pour vérifier qu'il ne contient ni macro ni script caché.

### Limites d'envoi et de téléchargement

L'application doit limiter la taille des envois pour protéger l'espace de stockage. Si le système extrait ou traite les fichiers, la limite doit porter sur la taille une fois décompressés, calculée par une méthode sûre. Voir comment [extraire des fichiers de ZipInputStream de façon sûre](https://wiki.sei.cmu.edu/confluence/display/java/IDS04-J.+Safely+extract+files+from+ZipInputStream), le flux d'entrée Java pour les fichiers ZIP.

L'application doit aussi limiter le nombre de requêtes du service de téléchargement, s'il existe, contre les dénis de service.

## Extraits de code Java

Dépôt [Document Upload Protection](https://github.com/righettod/document-upload-protection), écrit par Dominique, pour certains types de documents en Java.

---

- Source : [OWASP Cheat Sheet Series, File Upload](https://cheatsheetseries.owasp.org/cheatsheets/File_Upload_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

# Validation des entrées

## Introduction

Cet article donne des conseils clairs, simples et applicables pour valider les entrées dans vos applications.

## Buts de la validation des entrées

La validation des entrées garantit que seules des données correctement formées entrent dans le système d'information. Elle évite que des données mal formées restent en base et provoquent des dysfonctionnements dans les composants en aval. Elle doit intervenir le plus tôt possible dans le flux de données, de préférence dès leur réception.

Validez les données de toutes les sources potentiellement non fiables : pas seulement les clients web sur Internet, mais aussi les flux reçus par des extranets de la part de [fournisseurs, partenaires, prestataires ou régulateurs](https://badcyber.com/several-polish-banks-hacked-information-stolen-by-unknown-attackers/), qui peuvent tous être compromis et se mettre à envoyer des données mal formées.

La validation des entrées ne doit pas être le moyen *principal* d'empêcher les [XSS](cross-site-scripting-prevention.md), les [injections SQL](sql-injection-prevention.md) et les autres attaques couvertes par leurs [fiches](https://cheatsheetseries.owasp.org/) respectives, mais bien faite, elle contribue nettement à en réduire l'impact.

## Stratégies de validation

La validation s'applique à deux niveaux, syntaxique et sémantique :

- La validation **syntaxique** impose une syntaxe correcte aux champs structurés (numéro de sécurité sociale, date, symbole monétaire).
- La validation **sémantique** vérifie que les *valeurs* sont correctes dans le contexte métier (la date de début précède la date de fin, le prix est dans la plage attendue).

Il vaut toujours mieux bloquer une attaque le plus tôt possible dans le traitement de la requête. La validation permet de repérer une entrée non autorisée avant que l'application ne la traite.

## Mettre en place la validation

Toute technique de programmation qui impose efficacement la correction syntaxique et sémantique convient, par exemple :

- Les validateurs de types fournis par les frameworks web ([Django Validators](https://docs.djangoproject.com/en/1.11/ref/validators/), [Apache Commons Validators](https://commons.apache.org/proper/commons-validator/apidocs/org/apache/commons/validator/package-summary.html#doc.Usage.validator), etc.).
- La validation par [JSON Schema](http://json-schema.org/) ou [XML Schema (XSD)](https://www.w3schools.com/xml/schema_intro.asp) pour ces formats.
- La conversion de type (`Integer.parseInt()` en Java, `int()` en Python) avec une gestion stricte des exceptions
- Un contrôle des valeurs minimale et maximale pour les nombres et les dates, et de la longueur pour les chaînes.
- Un tableau de valeurs autorisées pour les petits ensembles de chaînes (les jours de la semaine, par exemple).
- Des expressions régulières pour les autres données structurées, couvrant toute la chaîne `(^...$)` et **sans** joker « n'importe quel caractère » (comme `.` ou `\S`)
- Bloquer des motifs dangereux connus peut servir de couche supplémentaire, mais doit compléter la liste d'autorisation, pas la remplacer : cela attrape des attaques courantes sans être la méthode principale.

### Liste d'autorisation ou liste de blocage

C'est une erreur courante d'utiliser une liste de blocage pour repérer des caractères et motifs dangereux comme l'apostrophe `'`, la chaîne `1=1` ou la balise `<script>`. Cette approche est très défaillante : un attaquant contourne ces filtres sans peine.

De plus, ces filtres bloquent souvent des entrées légitimes, comme `O'Brian`, où le caractère `'` est parfaitement normal. Pour en savoir plus sur le contournement des filtres XSS, voir [cette page du wiki](https://owasp.org/www-community/xss-filter-evasion-cheatsheet).

Une liste de blocage peut servir de couche supplémentaire contre des motifs malveillants courants, mais pas de méthode principale. La liste d'autorisation reste l'approche la plus robuste et la plus sûre.

La liste d'autorisation convient à tous les champs fournis par l'utilisateur. Elle définit exactement ce qui EST autorisé ; tout le reste, par définition, ne l'est pas.

Pour des données bien structurées (dates, numéros de sécurité sociale, codes postaux, adresses e-mail, etc.), le développeur doit pouvoir définir un motif de validation très strict, en général avec une expression régulière.

Si le champ vient d'un ensemble fixe d'options, comme une liste déroulante ou des boutons radio, l'entrée doit correspondre exactement à l'une des valeurs proposées. Si une valeur ne correspond pas côté serveur, c'est un événement de sécurité grave à journaliser comme tel : il indique qu'un attaquant modifie le code côté client.

### Valider du texte libre Unicode

Le texte libre, surtout en Unicode, est réputé difficile à valider, car le nombre de caractères à autoriser est assez grand.

C'est aussi lui qui montre l'importance d'un bon encodage en sortie, adapté au contexte, et que la validation des entrées n'est **pas** la protection principale contre le Cross-Site Scripting. Si vos utilisateurs veulent taper une apostrophe `'` ou un signe inférieur `<` dans un commentaire, ils ont peut-être une très bonne raison, et c'est à l'application de bien gérer ces caractères pendant tout le cycle de vie des données.

Pour du texte libre, la validation repose surtout sur :

- **La normalisation :** utiliser un encodage canonique dans tout le texte, sans caractère invalide.
- **L'autorisation par catégorie :** Unicode permet d'autoriser des catégories comme « chiffres décimaux » ou « lettres », ce qui couvre l'alphabet latin mais aussi les autres écritures du monde (arabe, cyrillique, idéogrammes CJC, etc.).
- **L'autorisation par caractère :** si vous acceptez lettres et idéogrammes dans les noms, vous pouvez vouloir ajouter l'apostrophe `'` pour les noms irlandais sans autoriser toute la ponctuation.

Références :

- [Input validation of free-form Unicode text in Python](https://web.archive.org/web/20170717174432/https://ipsec.pl/python/2017/input-validation-free-form-unicode-text-python.html/)
- [UAX 31: Unicode Identifier and Pattern Syntax](https://unicode.org/reports/tr31/)
- [UAX 15: Unicode Normalization Forms](https://www.unicode.org/reports/tr15/)
- [UAX 24: Unicode Script Property](https://unicode.org/reports/tr24/)

### Expressions régulières (regex)

Écrire des expressions régulières peut être compliqué et dépasse largement le cadre de cette fiche.

Beaucoup de ressources en ligne expliquent comment les écrire, dont ce [site](https://www.regular-expressions.info/) et l'[OWASP Validation Regex Repository](https://owasp.org/www-community/OWASP_Validation_Regex_Repository).

En les écrivant, pensez aux [dénis de service par expression régulière (ReDoS)](https://owasp.org/www-community/attacks/Regular_expression_Denial_of_Service_-_ReDoS). Un programme qui utilise une expression mal conçue peut devenir très lent et occuper le processeur très longtemps.

En résumé, la validation des entrées doit :

- S'appliquer au minimum à toutes les données entrantes.
- Définir l'ensemble des caractères acceptés.
- Définir une longueur minimale et maximale (par exemple `{1,25}`).

## Exemples d'expressions régulières d'autorisation

Valider un code postal américain (5 chiffres, plus 4 optionnels après un tiret)

```text
^\d{5}(-\d{4})?$
```

Valider le choix d'un État américain dans une liste déroulante

```text
^(AA|AE|AP|AL|AK|AS|AZ|AR|CA|CO|CT|DE|DC|FM|FL|GA|GU|
HI|ID|IL|IN|IA|KS|KY|LA|ME|MH|MD|MA|MI|MN|MS|MO|MT|NE|
NV|NH|NJ|NM|NY|NC|ND|MP|OH|OK|OR|PW|PA|PR|RI|SC|SD|TN|
TX|UT|VT|VI|VA|WA|WV|WI|WY)$
```

**Exemple d'usage en Java :**

Exemple de validation du paramètre « zip » avec une expression régulière.

```java
private static final Pattern zipPattern = Pattern.compile("^\d{5}(-\d{4})?$");

public void doPost( HttpServletRequest request, HttpServletResponse response) {
  try {
      String zipCode = request.getParameter( "zip" );
      if ( !zipPattern.matcher( zipCode ).matches() ) {
          throw new YourValidationException( "Improper zipcode format." );
      }
      // do what you want here, after its been validated ..
  } catch(YourValidationException e ) {
      response.sendError( response.SC_BAD_REQUEST, e.getMessage() );
  }
}
```

Des validateurs par liste d'autorisation existent déjà dans plusieurs paquets open source. Par exemple :

- [Apache Commons Validator](http://commons.apache.org/proper/commons-validator/)

## Validation côté client ou côté serveur

La validation **doit** se faire côté serveur avant tout traitement par l'application, car une validation en JavaScript côté client se contourne en désactivant JavaScript ou en passant par un proxy web. L'approche conseillée est de faire les deux : côté client pour le confort, côté serveur pour la sécurité.

## Valider du contenu riche

Le contenu riche envoyé par un utilisateur est très difficile à valider. Pour en savoir plus, voir la partie de la fiche XSS sur [le nettoyage du HTML avec une bibliothèque prévue pour cela](cross-site-scripting-prevention.md).

## Prévention des XSS et Content Security Policy

Toute donnée contrôlée par l'utilisateur doit être encodée quand elle est renvoyée dans la page HTML, pour empêcher l'exécution de données malveillantes (XSS). Par exemple, `<script>` serait renvoyé sous la forme `&lt;script&gt;`

Le type d'encodage dépend de l'endroit de la page où la donnée est insérée. L'encodage en entités HTML convient au corps de la page, mais une donnée placée dans un script demande un encodage propre à JavaScript.

Détails sur la prévention des XSS : [OWASP XSS Prevention Cheat Sheet](cross-site-scripting-prevention.md)

## Valider l'envoi de fichiers

Beaucoup de sites permettent d'envoyer des fichiers, comme une photo de profil. Cette partie aide à proposer cette fonction de façon sûre.

Voir la fiche [File Upload Cheat Sheet](file-upload.md).

### Vérifier l'envoi

- Vérifiez que le nom du fichier porte une extension attendue.
- Vérifiez que le fichier ne dépasse pas une taille maximale définie.
- Si le site accepte les fichiers ZIP, vérifiez-les avant de les décompresser : chemin de destination, taux de compression, taille estimée une fois décompressés.

### Stocker le fichier

- Donnez un nouveau nom au fichier stocké. N'utilisez aucun texte contrôlé par l'utilisateur, ni pour ce nom ni pour le nom temporaire.
- Il est conseillé de renommer le fichier au stockage. Par exemple, *test.JPG* devient *JAI1287uaisdjhf.JPG*, un nom aléatoire. Cela évite l'accès direct au fichier et les noms ambigus qui échappent au filtre, comme `test.jpg;.asp or /../../../../../test.jpg`.
- Analysez les fichiers envoyés à la recherche de contenu malveillant (antivirus, analyse statique, etc.).
- Le client ne doit pas pouvoir choisir le chemin du fichier : c'est au serveur de le définir.

### Servir publiquement le contenu envoyé

- Servez les images avec le bon type de contenu (par exemple `image/jpeg`, `image/png`)

### Se méfier de certains types de fichiers

L'envoi doit suivre une liste d'autorisation de types et d'extensions. Soyez attentif aux types suivants, qui peuvent créer des vulnérabilités s'ils sont acceptés :

- **crossdomain.xml** / **clientaccesspolicy.xml :** autorisent le chargement de données entre domaines dans Flash, Java et Silverlight. Sur un site avec authentification, cela peut permettre un vol de données entre domaines et des attaques CSRF. Le sujet se complique vite selon la version du plugin : le mieux est d'interdire les fichiers nommés « crossdomain.xml » ou « clientaccesspolicy.xml ».
- **.htaccess** et **.htpasswd :** définissent des options de configuration du serveur par dossier et ne doivent pas être acceptés. Voir la [documentation HTACCESS](http://en.wikipedia.org/wiki/Htaccess).
- Il est conseillé de refuser les scripts exécutables par le serveur web, comme `aspx, asp, css, swf, xhtml, rhtml, shtml, jsp, js, pl, php, cgi`.

### Vérifier les images

- Utilisez une bibliothèque qui réécrit les images, pour vérifier qu'elles sont valides et retirer le contenu superflu.
- Donnez au fichier stocké une extension d'image valide d'après le type détecté lors du traitement (ne vous fiez pas à l'en-tête de l'envoi).
- Vérifiez que le type détecté fait partie d'une liste définie (jpg, PNG, etc.)

## Validation des adresses e-mail

### Validation syntaxique

Le format des adresses e-mail est défini par la [RFC 5321](https://tools.ietf.org/html/rfc5321#section-4.1.2), et il est bien plus compliqué qu'on ne le croit. Les adresses suivantes, par exemple, sont toutes considérées comme valides :

- `"><script>alert(1);</script>"@example.org`
- `user+subaddress@example.org`
- `user@[IPv6:2001:db8::1]`
- `" "@example.org`

Analyser correctement une adresse e-mail avec une expression régulière est très compliqué, même s'il existe plusieurs [documents publics sur le sujet](https://datatracker.ietf.org/doc/html/draft-seantek-mail-regexen-03#rfc.section.3).

La principale réserve est que la RFC définit un format très souple, alors que la plupart des implémentations réelles, comme les serveurs de messagerie, sont bien plus restrictives et refusent des adresses *techniquement* valides. Même correctes, ces adresses servent peu si votre application ne peut pas leur écrire.

Le mieux est donc de faire une validation initiale simple, puis de passer l'adresse au serveur de messagerie et de traiter l'erreur s'il la refuse. L'application est alors sûre de pouvoir écrire aux adresses qu'elle accepte. La validation initiale peut se limiter à :

- L'adresse contient deux parties séparées par un symbole `@`.
- L'adresse ne contient pas de caractères dangereux (accents graves, guillemets simples ou doubles, octets nuls).
    - Les caractères dangereux dépendent de l'usage qui sera fait de l'adresse (affichée dans une page, insérée en base, etc.).
- Le domaine ne contient que des lettres, des chiffres, des tirets (`-`) et des points (`.`).
- L'adresse a une longueur raisonnable :
    - La partie locale (avant le `@`) ne dépasse pas 63 caractères.
    - La longueur totale ne dépasse pas 254 caractères.

### Validation sémantique

La validation sémantique cherche à savoir si l'adresse est correcte et légitime. Le plus courant est d'envoyer un e-mail et de demander de cliquer sur un lien ou de saisir un code reçu. Cela donne une assurance de base que :

- L'adresse est correcte.
- L'application peut y envoyer des e-mails.
- L'utilisateur a accès à la boîte mail.

Les liens envoyés pour prouver la possession de l'adresse doivent contenir un jeton :

- D'au moins 32 caractères.
- Généré par une [source aléatoire sûre](https://cheatsheetseries.owasp.org/cheatsheets/Cryptographic_Storage_Cheat_Sheet.html#secure-random-number-generation).
- À usage unique.
- Limité dans le temps (par exemple, expirant après huit heures).

Une fois l'adresse validée, l'utilisateur doit s'authentifier par la voie habituelle.

#### Adresses e-mail jetables

Certains utilisateurs ne veulent pas donner leur vraie adresse à l'inscription et fournissent une adresse jetable. Ces adresses publiques ne demandent pas d'authentification et servent surtout à réduire le spam reçu sur l'adresse principale.

Bloquer les adresses jetables est presque impossible : de nombreux sites en proposent et de nouveaux domaines apparaissent chaque jour. Il existe des listes publiques et commerciales de domaines jetables connus, mais elles seront toujours incomplètes.

Si vous vous en servez pour bloquer ces adresses, expliquez à l'utilisateur pourquoi il est bloqué (même s'il cherchera sans doute un autre fournisseur jetable plutôt que de donner sa vraie adresse).

S'il est essentiel de bloquer les adresses jetables, n'autorisez que certains fournisseurs. Mais si la liste comprend des fournisseurs publics comme Google ou Yahoo, il suffit d'y créer une adresse jetable.

#### Sous-adressage

Le sous-adressage permet d'ajouter une *étiquette* dans la partie locale de l'adresse (avant le signe `@`), que le serveur de messagerie ignore. Par exemple, si le domaine `example.org` gère le sous-adressage, ces adresses sont équivalentes :

- `user@example.org`
- `user+site1@example.org`
- `user+site2@example.org`

Beaucoup de fournisseurs (comme Microsoft Exchange) ne gèrent pas le sous-adressage. Le plus connu à le faire est Gmail, parmi d'autres.

Certains utilisateurs emploient une *étiquette* différente pour chaque site : s'ils reçoivent du spam sur l'une d'elles, ils savent quel site a laissé fuir ou vendu leur adresse.

Comme cela permet d'ouvrir plusieurs comptes avec une seule adresse, certains sites veulent bloquer le sous-adressage en retirant tout ce qui se trouve entre les signes `+` et `@`. C'est en général déconseillé : cela laisse penser que le propriétaire du site ignore cette pratique, ou veut empêcher les utilisateurs de l'identifier quand il laisse fuir ou vend des adresses. En plus, on le contourne sans peine avec une [adresse jetable](#disposable-email-addresses) ou plusieurs comptes chez un fournisseur de confiance.

## Références

- [OWASP Top 10 Proactive Controls 2024: C3: Validate all Input & Handle Exceptions](https://top10proactive.owasp.org/the-top-10/c3-validate-input-and-handle-exceptions)
- [CWE-20 Improper Input Validation](https://cwe.mitre.org/data/definitions/20.html)
- [OWASP Top 10 2021: A03:2021-Injection](https://owasp.org/Top10/A03_2021-Injection/)
- [Snyk: Improper Input Validation](https://learn.snyk.io/lesson/improper-input-validation/)

---

- Source : [OWASP Cheat Sheet Series, Input Validation](https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

# Prévention des injections

## Introduction

Cet article donne des conseils clairs, simples et applicables pour éviter toute la catégorie des failles d'injection dans vos applications. Les attaques par injection, surtout l'[injection SQL](https://owasp.org/www-community/attacks/SQL_Injection), sont malheureusement très courantes.

L'accès au code compte beaucoup dans la protection contre ces failles. Dans une entreprise, seule une minorité des applications est développée en interne ; la plupart viennent de l'extérieur. Une application open source laisse au moins la possibilité de corriger, une application fermée demande une autre approche.

Une faille d'injection survient quand une application envoie des données non fiables à un interpréteur. Ces failles sont très répandues, surtout dans le code ancien : requêtes SQL, LDAP, XPath, commandes système, arguments de programme, etc. Elles sont faciles à repérer en lisant le code, plus difficiles par des tests. Des scanners et des fuzzers peuvent aider les attaquants à les trouver.

Les mesures à prendre dépendent de l'accès au code. Le mieux est toujours de corriger le problème dans le code source, voire de repenser certaines parties. Mais si le code n'est pas disponible, ou si corriger un ancien logiciel n'est pas rentable, seul le virtual patching a du sens.

## Types d'applications

On trouve en général trois classes d'applications dans une entreprise. Les distinguer permet de savoir quelles actions mener contre les failles d'injection.

### A1 : nouvelle application

Une nouvelle application web en phase de conception ou au début de son développement.

### A2 : application open source en production

Une application déjà en production et facile à adapter. Une application de type Modèle-Vue-Contrôleur (MVC) est un exemple d'architecture facile d'accès.

### A3 : application fermée en production

Une application en production qu'on ne peut pas modifier, ou difficilement.

## Formes d'injection

Il existe plusieurs formes d'injection, selon la technologie visée : requêtes SQL, LDAP, XPath et commandes système.

### Langages de requête

La forme la plus connue est l'injection SQL, où un attaquant modifie des requêtes existantes. Voir la fiche [SQL Injection Prevention Cheat Sheet](sql-injection-prevention.md).

Les requêtes LDAP, SOAP, XPath et REST peuvent aussi être touchées, ce qui permet de récupérer des données ou de contourner des contrôles.

#### Injection SQL

Une injection SQL consiste à insérer (« injecter ») une requête SQL partielle ou complète dans les données que le client (le navigateur) transmet à l'application web.

Une injection réussie peut lire des données sensibles, modifier la base (insert, update, delete), exécuter des opérations d'administration (comme arrêter le SGBD), lire ou écrire des fichiers sur le système de fichiers du SGBD et, dans certains cas, envoyer des commandes au système d'exploitation. Des commandes SQL sont injectées dans les données pour perturber l'exécution de commandes SQL prédéfinies.

On distingue trois classes d'injection SQL :

- **In-band :** les données sont extraites par le canal qui a servi à injecter le code SQL. C'est l'attaque la plus directe : les données récupérées s'affichent dans la page de l'application.
- **Out-of-band :** les données sont récupérées par un autre canal (par exemple un e-mail contenant les résultats, envoyé au testeur).
- **Inférentielle ou aveugle (blind) :** aucune donnée n'est transférée, mais le testeur reconstitue l'information en envoyant des requêtes précises et en observant le comportement du serveur de base de données.

##### Comment tester

###### Pendant la revue de code

cherchez les requêtes vers la base qui ne passent pas par des requêtes préparées.

Si des requêtes dynamiques sont construites, vérifiez que les données sont assainies avant d'y être intégrées.

Un auditeur doit toujours chercher les usages de sp_execute, execute ou exec dans les procédures stockées SQL Server. Il faut faire de même pour les fonctions équivalentes des autres éditeurs.

###### Exploitation automatisée

La plupart des situations et techniques ci-dessous peuvent être automatisées avec des outils. Le testeur trouvera ici comment mener un audit automatisé avec [SQLMap](https://wiki.owasp.org/index.php/Automated_Audit_using_SQLMap)

De même, les règles de flux de données d'un outil d'analyse statique repèrent une entrée utilisateur non assainie capable de modifier la requête SQL.

###### Injection dans une procédure stockée

Quand une procédure stockée utilise du SQL dynamique, l'application doit assainir l'entrée utilisateur pour éliminer le risque d'injection. Sinon, l'utilisateur pourrait saisir du SQL malveillant qui serait exécuté dans la procédure.

###### Technique du délai

Cette technique est très utile face à une injection SQL aveugle, quand on ne sait rien du résultat d'une opération. On envoie une requête injectée et, si la condition est vraie, on mesure le temps de réponse du serveur. Un délai permet de supposer que la condition est vraie. La technique varie selon le SGBD (voir la partie qui lui est consacrée).

```text
http://www.example.com/product.php?id=10 AND IF(version() like '5%', sleep(10), 'false'))--
```

Dans cet exemple, le testeur vérifie si la version de MySQL est 5.x en faisant attendre le serveur 10 secondes. Il peut allonger le délai et observer les réponses. Il n'a pas non plus besoin d'attendre la réponse : il peut fixer une valeur très élevée (100, par exemple) et annuler la requête après quelques secondes.

###### Technique out-of-band

Cette technique est très utile face à une injection SQL aveugle, quand on ne sait rien du résultat d'une opération. Elle utilise des fonctions du SGBD pour ouvrir une connexion par un autre canal et transmettre les résultats de la requête injectée au serveur du testeur. Comme pour les techniques fondées sur les erreurs, chaque SGBD a ses propres fonctions. Voir la partie consacrée à chaque SGBD.

##### Correction

###### Défense 1 : requêtes préparées (requêtes paramétrées)

Avec une requête préparée, un attaquant ne peut pas changer le sens de la requête, même s'il insère des commandes SQL. Dans l'exemple sûr ci-dessous, si un attaquant saisissait l'identifiant `tom' or '1'='1`, la requête paramétrée ne serait pas vulnérable : elle chercherait un nom d'utilisateur correspondant littéralement à la chaîne `tom' or '1'='1`.

###### Défense 2 : procédures stockées

La différence avec une requête préparée est que le code SQL d'une procédure stockée est défini et conservé dans la base elle-même, puis appelé par l'application.

Les deux techniques sont aussi efficaces contre l'injection SQL ; votre organisation choisira celle qui lui convient. Les procédures stockées ne sont pas toujours à l'abri. Mais certaines constructions standard ont le même effet que des requêtes paramétrées quand elles sont implémentées de façon sûre, ce qui est la norme dans la plupart des langages de procédures stockées.

*Note :* « implémentée de façon sûre » signifie que la procédure ne génère aucun SQL dynamique dangereux.

###### Défense 3 : validation par liste d'autorisation

Certaines parties d'une requête SQL n'acceptent pas de variables liées, comme les noms de tables ou de colonnes et l'ordre de tri (ASC ou DESC). La meilleure défense est alors la validation des entrées ou la refonte de la requête. Dans l'idéal, les noms de tables et de colonnes viennent du code, pas de l'utilisateur.

Si des valeurs fournies par l'utilisateur servent à choisir une table ou une colonne, faites-les correspondre aux noms autorisés, pour qu'aucune entrée non validée ne finisse dans la requête. C'est toutefois le signe d'une mauvaise conception : envisagez une réécriture complète si le temps le permet.

###### Défense 4 : échapper toutes les entrées de l'utilisateur

N'utilisez cette technique qu'en dernier recours, quand aucune des précédentes n'est possible. La validation des entrées est sans doute un meilleur choix : l'échappement est fragile par rapport aux autres défenses et ne garantit pas d'empêcher toute injection SQL dans toutes les situations.

Elle consiste à échapper l'entrée de l'utilisateur avant de la placer dans une requête. On ne la conseille en général que pour du code ancien, quand valider les entrées coûterait trop cher.

##### Exemples de code en Java

###### Requête préparée sûre en Java

L'exemple suivant utilise un `PreparedStatement`, l'implémentation Java d'une requête paramétrée, pour exécuter la même requête.

```java
// This should REALLY be validated too
String custname = request.getParameter("customerName");
// Perform input validation to detect attacks
String query = "SELECT account_balance FROM user_data WHERE user_name = ?";
PreparedStatement pstmt = connection.prepareStatement(query);
pstmt.setString(1, custname);
ResultSet results = pstmt.executeQuery();
```

Les exemples sont en Java, mais presque tous les autres langages, dont Cold Fusion et Classic ASP, proposent des requêtes paramétrées.

###### Procédure stockée sûre en Java

L'exemple suivant utilise un `CallableStatement`, l'implémentation Java des procédures stockées, pour exécuter la même requête. La procédure `sp_getAccountBalance` doit être définie au préalable dans la base et faire la même chose que la requête ci-dessus.

```java
// This should REALLY be validated
String custname = request.getParameter("customerName");
try {
 CallableStatement cs = connection.prepareCall("{call sp_getAccountBalance(?)}");
 cs.setString(1, custname);
 ResultSet results = cs.executeQuery();
 // Result set handling...
} catch (SQLException se) {
 // Logging and error handling...
}
```

#### Injection LDAP

L'injection LDAP vise les applications web qui construisent des requêtes LDAP à partir d'entrées utilisateur. Quand l'application assainit mal ces entrées, on peut modifier les requêtes LDAP par des techniques proches de l'[injection SQL](https://owasp.org/www-community/attacks/SQL_Injection). Ces attaques peuvent accorder des permissions à des requêtes non autorisées et modifier le contenu de l'arbre LDAP. Pour en savoir plus, voir [LDAP injection](https://owasp.org/www-community/attacks/LDAP_Injection).

L'[injection LDAP](https://owasp.org/www-community/attacks/LDAP_Injection) est courante pour deux raisons :

1. Le manque d'interfaces LDAP paramétrées et plus sûres
2. L'usage très répandu de LDAP pour authentifier les utilisateurs.

##### Comment tester

###### Pendant la revue de code

Vérifiez que les requêtes LDAP échappent les caractères spéciaux, voir [ici](ldap-injection-prevention.md#defense-option-1-escape-all-variables-using-the-right-ldap-encoding-function).

###### Exploitation automatisée

Le scanner d'outils comme OWASP [ZAP](https://www.zaproxy.org/) possède un module qui détecte l'injection LDAP.

##### Correction

###### Échapper toutes les variables avec la bonne fonction d'encodage LDAP

LDAP stocke surtout les noms sous forme de DN ([nom distinctif](https://ldapwiki.com/wiki/Distinguished%20Names)). C'est une sorte d'identifiant unique, parfois utilisé pour accéder à une ressource, comme un nom d'utilisateur.

Un DN peut ressembler à ceci

```text
cn=Richard Feynman, ou=Physics Department, dc=Caltech, dc=edu
```

ou

```text
uid=inewton, ou=Mathematics Department, dc=Cambridge, dc=com
```

Certains caractères sont spéciaux dans un DN. La liste complète est : `\ # + < > , ; " =` ainsi que les espaces au début ou à la fin

Chaque DN désigne une seule entrée, un peu comme une ligne dans un SGBDR. Chaque entrée a un ou plusieurs attributs, comparables à des colonnes. Pour chercher des utilisateurs ayant certains attributs, on utilise des filtres de recherche, avec la logique booléenne habituelle. Ces filtres s'écrivent en notation polonaise, c'est-à-dire préfixée.

Exemple :

```text
(&(ou=Physics)(| (manager=cn=Freeman Dyson,ou=Physics,dc=Caltech,dc=edu)
(manager=cn=Albert Einstein,ou=Physics,dc=Princeton,dc=edu) ))
```

Quand vous construisez des requêtes LDAP dans le code, vous DEVEZ échapper toute donnée non fiable qui y entre. Il existe deux formes d'échappement LDAP : pour la recherche (Search) et pour le DN (nom distinctif). La bonne forme dépend de l'usage : filtre de recherche, ou DN servant d'identifiant pour accéder à une ressource.

##### Exemples de code en Java

###### Exemple d'échappement LDAP sûr en Java

```java
public String escapeDN (String name) {
 //From RFC 2253 and the / character for JNDI
 final char[] META_CHARS = {'+', '"', '<', '>', ';', '/'};
 String escapedStr = new String(name);
 //Backslash is both a Java and an LDAP escape character,
 //so escape it first
 escapedStr = escapedStr.replaceAll("\\\\\\\\","\\\\\\\\");
 //Positional characters - see RFC 2253
 escapedStr = escapedStr.replaceAll("\^#","\\\\\\\\#");
 escapedStr = escapedStr.replaceAll("\^ | $","\\\\\\\\ ");
 for (int i=0 ; i < META_CHARS.length ; i++) {
        escapedStr = escapedStr.replaceAll("\\\\" +
                     META_CHARS[i],"\\\\\\\\" + META_CHARS[i]);
 }
 return escapedStr;
}
```

La barre oblique inversée est un caractère d'échappement à la fois dans les chaînes Java et dans les expressions régulières.

```java
public String escapeSearchFilter (String filter) {
 //From RFC 2254
 String escapedStr = new String(filter);
 escapedStr = escapedStr.replaceAll("\\\\\\\\","\\\\\\\\5c");
 escapedStr = escapedStr.replaceAll("\\\\\*","\\\\\\\\2a");
 escapedStr = escapedStr.replaceAll("\\\\(","\\\\\\\\28");
 escapedStr = escapedStr.replaceAll("\\\\)","\\\\\\\\29");
 escapedStr = escapedStr.replaceAll("\\\\" +
               Character.toString('\\u0000'), "\\\\\\\\00");
 return escapedStr;
}
```

#### Injection XPath

À FAIRE

### Langages de script

Tous les langages de script utilisés dans les applications web ont une forme d'appel `eval`, qui reçoit du code à l'exécution et l'exécute. Si ce code est construit avec une entrée utilisateur ni validée ni échappée, une injection de code est possible : l'attaquant peut détourner la logique de l'application, et finir par obtenir un accès local.

Un langage de script est lui-même implémenté dans un langage de plus bas niveau, comme le C. Si son code de traitement des données a une faille, des attaques par « [injection d'octet nul](http://projects.webappsec.org/w/page/13246949/Null%20Byte%20Injection) » peuvent donner accès à d'autres zones de la mémoire et réussir.

### Commandes du système d'exploitation

L'injection de commandes système passe par une interface web pour exécuter des commandes sur le serveur. L'utilisateur fournit ces commandes par l'interface.

Toute interface web mal assainie y est exposée. En pouvant exécuter des commandes, l'utilisateur peut envoyer des programmes malveillants ou obtenir des mots de passe. On l'évite en pensant à la sécurité dès la conception et pendant le développement.

#### Comment tester

##### Pendant la revue de code

Vérifiez si des méthodes d'exécution de commandes sont appelées, et si une entrée utilisateur non validée leur est passée.

Par ailleurs, ajouter un point-virgule à la fin d'un paramètre d'URL, suivi d'une commande système, exécute cette commande. `%3B` est l'encodage URL du point-virgule. En effet, `;` est interprété comme un séparateur de commandes.

Exemple : `http://sensitive/something.php?dir=%3Bcat%20/etc/passwd`

Si l'application répond avec le contenu du fichier `/etc/passwd`, l'attaque a réussi. Beaucoup de scanners d'applications web testent cette attaque en injectant des variantes et en examinant la réponse.

De même, les outils d'analyse statique suivent le flux d'une entrée non fiable et vérifient si elle arrive dans une méthode dangereuse qui l'exécute comme une commande.

#### Correction

Si l'appel à une commande système contenant une entrée utilisateur est inévitable, utilisez ces deux couches de défense

1. **Paramétrage** : si possible, utilisez des mécanismes structurés qui séparent automatiquement données et commande, et qui gèrent les guillemets et l'encodage.
2. **Validation des entrées** : validez à la fois la commande et ses arguments, avec des degrés différents :
    - Les **commandes** utilisées doivent être vérifiées par rapport à une liste de commandes autorisées.
    - Les **arguments** de ces commandes doivent être validés de l'une de ces façons :
        - Validation positive, ou par liste d'autorisation : les arguments permis sont définis explicitement
        - Expression régulière d'autorisation : la liste des caractères permis et la longueur maximale sont définies explicitement. Les métacaractères comme `& | ; $ > < \` \ !` et les espaces ne doivent pas en faire partie. Par exemple, l'expression suivante n'autorise que des minuscules et des chiffres, sans métacaractère, et limite la longueur à 3 à 10 caractères :

`^[a-z0-9]{3,10}$`

#### Exemples de code en Java

##### Usage incorrect

```java
ProcessBuilder b = new ProcessBuilder("C:\DoStuff.exe -arg1 -arg2");
```

Dans cet exemple, la commande et ses arguments sont passés dans une seule chaîne : il est facile de la manipuler et d'y injecter des chaînes malveillantes.

##### Usage correct

Cet exemple lance un processus avec un répertoire de travail modifié. La commande et chaque argument sont passés séparément. Chaque élément est donc facile à valider, et le risque d'insertion malveillante diminue.

```java
ProcessBuilder pb = new ProcessBuilder("TrustedCmd", "TrustedArg1", "TrustedArg2");
Map<String, String> env = pb.environment();
pb.directory(new File("TrustedDir"));
Process p = pb.start();
```

### Protocoles réseau

Les applications web communiquent souvent avec des services réseau (SMTP, IMAP, FTP), et l'entrée utilisateur entre alors dans la communication. On peut y injecter des séquences de commandes pour abuser d'une session établie.

## Règles de prévention des injections

### Règle \#1 (valider correctement les entrées)

Validez correctement les entrées. La validation positive, par liste d'autorisation, avec une mise en forme canonique, est recommandée aussi, mais **n'est pas une défense complète**, car beaucoup d'applications ont besoin de caractères spéciaux.

### Règle \#2 (utiliser une API sûre)

Le mieux est d'utiliser une API sûre, qui évite complètement l'interpréteur ou offre une interface paramétrée. Méfiez-vous des API paramétrées, comme les procédures stockées, qui peuvent quand même introduire une injection en interne.

### Règle \#3 (échapper selon le contexte)

Si aucune API paramétrée n'existe, échappez avec soin les caractères spéciaux, selon la syntaxe propre à l'interpréteur.

## Autres fiches sur les injections

[SQL Injection Prevention Cheat Sheet](sql-injection-prevention.md)

[OS Command Injection Defense Cheat Sheet](os-command-injection-defense.md)

[LDAP Injection Prevention Cheat Sheet](ldap-injection-prevention.md)

[Injection Prevention Cheat Sheet in Java](https://cheatsheetseries.owasp.org/cheatsheets/Injection_Prevention_in_Java_Cheat_Sheet.html)

---

- Source : [OWASP Cheat Sheet Series, Injection Prevention](https://cheatsheetseries.owasp.org/cheatsheets/Injection_Prevention_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

# Prévention des injections SQL

## Introduction

Cette fiche vous aide à éviter les failles d'injection SQL dans vos applications. Elle définit l'injection SQL, explique où ces failles apparaissent et propose quatre moyens de s'en défendre. Les attaques par [injection SQL](https://owasp.org/www-community/attacks/SQL_Injection) sont courantes parce que :

1. Les vulnérabilités d'injection SQL sont très répandues.
2. La base de données d'une application est une cible fréquente, car elle contient souvent des données sensibles ou critiques.

## Qu'est-ce qu'une injection SQL ?

Une injection SQL est possible quand une application construit des requêtes dynamiques en concaténant des chaînes et des entrées utilisateur. Pour l'éviter, les développeurs doivent :

1. Cesser d'écrire des requêtes dynamiques par concaténation de chaînes.
2. Empêcher qu'une entrée SQL malveillante n'entre dans les requêtes exécutées.

Des techniques simples permettent d'éviter ces failles, dans presque tous les langages et avec tout type de base de données. Les bases XML peuvent avoir des problèmes semblables (injection XPath et XQuery), et ces techniques les protègent aussi.

## Anatomie d'une injection SQL typique

Voici une faille d'injection SQL courante en Java. Le paramètre « customerName », non validé, est simplement ajouté à la requête : un attaquant peut y saisir du code SQL, que l'application exécuterait sur la base.

```java
String query = "SELECT account_balance FROM user_data WHERE user_name = "
             + request.getParameter("customerName");
try {
    Statement statement = connection.createStatement( ... );
    ResultSet results = statement.executeQuery( query );
}

...
```

## Défenses principales

- **Option 1 : utiliser des requêtes préparées (paramétrées)**
- **Option 2 : utiliser des procédures stockées bien construites**
- **Option 3 : valider les entrées par liste d'autorisation**
- **Option 4 : FORTEMENT DÉCONSEILLÉ : échapper toutes les entrées utilisateur**

### Défense 1 : requêtes préparées (requêtes paramétrées)

Quand on apprend à écrire des requêtes, il faut apprendre à utiliser des requêtes préparées avec liaison de variables (requêtes paramétrées). Elles sont simples à écrire et plus faciles à comprendre que des requêtes dynamiques. Elles obligent le développeur à définir d'abord tout le code SQL, puis à passer chaque paramètre ensuite.

Avec ce style, la base distingue toujours le code des données, quelle que soit l'entrée de l'utilisateur. Un attaquant ne peut donc pas changer le sens d'une requête, même s'il insère des commandes SQL.

#### Requête préparée sûre en Java

Dans l'exemple Java sûr ci-dessous, si un attaquant saisissait l'identifiant `tom' or '1'='1`, la requête paramétrée chercherait un nom d'utilisateur correspondant littéralement à la chaîne `tom' or '1'='1`. La base serait donc protégée contre l'injection de code SQL malveillant.

L'exemple suivant utilise un `PreparedStatement`, l'implémentation Java d'une requête paramétrée, pour exécuter la même requête.

```java
// This should REALLY be validated too
String custname = request.getParameter("customerName");
// Perform input validation to detect attacks
String query = "SELECT account_balance FROM user_data WHERE user_name = ? ";
PreparedStatement pstmt = connection.prepareStatement( query );
pstmt.setString( 1, custname);
ResultSet results = pstmt.executeQuery( );
```

#### Requête préparée sûre en C\# .NET

En .NET, la création et l'exécution de la requête ne changent pas. Il suffit de lui passer les paramètres avec `Parameters.Add()`, comme ci-dessous.

```csharp
String query = "SELECT account_balance FROM user_data WHERE user_name = ?";
try {
  OleDbCommand command = new OleDbCommand(query, connection);
  command.Parameters.Add(new OleDbParameter("customerName", CustomerName Name.Text));
  OleDbDataReader reader = command.ExecuteReader();
  // …
} catch (OleDbException se) {
  // error handling
}
```

Les exemples sont en Java et en .NET, mais presque tous les autres langages (dont Cold Fusion et Classic ASP) proposent des requêtes paramétrées. Même les couches d'abstraction SQL, comme [Hibernate Query Language](http://hibernate.org/) (HQL), qui connaissent le même problème (l'[injection HQL](http://cwe.mitre.org/data/definitions/564.html)), les prennent en charge :

#### Requête préparée en Hibernate Query Language (HQL), paramètres nommés

```java
// This is an unsafe HQL statement
Query unsafeHQLQuery = session.createQuery("from Inventory where productID='"+userSuppliedParameter+"'");
// Here is a safe version of the same query using named parameters
Query safeHQLQuery = session.createQuery("from Inventory where productID=:productid");
safeHQLQuery.setParameter("productid", userSuppliedParameter);
```

#### Autres exemples de requêtes préparées sûres

Pour des exemples dans d'autres langages, dont Ruby, PHP, Cold Fusion, Perl et Rust, voir la fiche [Query Parameterization Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Query_Parameterization_Cheat_Sheet.html) ou ce [site](http://bobby-tables.com/).

En général, les développeurs apprécient les requêtes préparées, car tout le code SQL reste dans l'application, qui dépend alors assez peu de la base utilisée.

### Défense 2 : procédures stockées

Les procédures stockées ne sont pas toujours à l'abri de l'injection SQL, mais certaines constructions standard ont le même effet que des requêtes paramétrées, à condition d'être implémentées de façon sûre (ce qui est la norme dans la plupart des langages de procédures stockées).

#### Utiliser les procédures stockées de façon sûre

Si vous avez besoin de procédures stockées, le plus sûr est de construire des requêtes SQL dont les paramètres sont automatiquement liés, sauf usage très inhabituel. La différence avec une requête préparée est que le code SQL est défini et conservé dans la base, puis appelé par l'application. Les deux approches sont aussi efficaces contre l'injection SQL : choisissez celle qui convient à votre organisation.

#### Quand les procédures stockées augmentent le risque

Les procédures stockées peuvent parfois augmenter le risque lors d'une attaque. Par exemple, MS SQL Server a trois rôles principaux par défaut : `db_datareader`, `db_datawriter` et `db_owner`. Avant leur usage, les administrateurs donnaient à l'utilisateur du service web les droits `db_datareader` ou `db_datawriter`, selon les besoins.

Or les procédures stockées demandent un droit d'exécution, absent des rôles par défaut. Là où la gestion des utilisateurs est centralisée mais limitée à ces 3 rôles, les applications web doivent tourner en `db_owner` pour que les procédures fonctionnent. Si le serveur est compromis, l'attaquant a alors tous les droits sur la base, là où il n'aurait peut-être eu qu'un accès en lecture.

#### Procédure stockée sûre en Java

L'exemple suivant utilise l'implémentation Java des procédures stockées (`CallableStatement`) pour exécuter la même requête. La procédure `sp_getAccountBalance` doit être définie au préalable dans la base et faire la même chose que la requête ci-dessus.

```java
// This should REALLY be validated
String custname = request.getParameter("customerName");
try {
  CallableStatement cs = connection.prepareCall("{call sp_getAccountBalance(?)}");
  cs.setString(1, custname);
  ResultSet results = cs.executeQuery();
  // … result set handling
} catch (SQLException se) {
  // … logging and error handling
}
```

#### Procédure stockée sûre en VB .NET

L'exemple suivant utilise un `SqlCommand`, l'implémentation .NET des procédures stockées, pour exécuter la même requête. La procédure `sp_getAccountBalance` doit être définie au préalable dans la base et faire la même chose que la requête ci-dessus.

```vbnet
 Try
   Dim command As SqlCommand = new SqlCommand("sp_getAccountBalance", connection)
   command.CommandType = CommandType.StoredProcedure
   command.Parameters.Add(new SqlParameter("@CustomerName", CustomerName.Text))
   Dim reader As SqlDataReader = command.ExecuteReader()
   '...
 Catch se As SqlException
   'error handling
 End Try
```

### Défense 3 : validation par liste d'autorisation

Pour les parties d'une requête qui n'acceptent pas de variables liées (noms de tables ou de colonnes, ordre de tri ASC ou DESC), la meilleure défense est la validation des entrées ou la refonte de la requête. Dans l'idéal, les noms de tables ou de colonnes viennent du code, pas de l'utilisateur.

#### Exemple de validation sûre d'un nom de table

ATTENTION : se servir de valeurs fournies par l'utilisateur pour choisir une table ou une colonne est le signe d'une mauvaise conception ; envisagez une réécriture complète si le temps le permet. Si c'est impossible, faites correspondre ces valeurs aux noms autorisés, pour qu'aucune entrée non validée ne finisse dans la requête.

Dans l'exemple ci-dessous, `tableName` est reconnu comme l'une des valeurs autorisées pour cette requête : on peut donc l'ajouter directement. Attention, une fonction de validation générique peut mener à une perte de données si un nom de table est utilisé dans une requête où il n'est pas attendu.

```text
String tableName;
switch(PARAM):
  case "Value1": tableName = "fooTable";
                 break;
  case "Value2": tableName = "barTable";
                 break;
  ...
  default      : throw new InputValidationException("unexpected value provided"
                                                  + " for table name");
```

#### L'usage le plus sûr du SQL dynamique (DÉCONSEILLÉ)

Une procédure stockée est « implémentée de façon sûre » quand elle ne génère aucun SQL dynamique dangereux. On n'en génère en général pas dans une procédure stockée. C'est possible, mais à éviter.

Si c'est inévitable, la procédure doit valider ou échapper les entrées, comme décrit dans cet article, pour qu'aucune entrée utilisateur ne puisse injecter du SQL dans la requête générée. Un auditeur doit toujours chercher les usages de `sp_execute`, `execute` ou `exec` dans les procédures stockées SQL Server. Il faut faire de même pour les fonctions équivalentes des autres éditeurs.

#### Exemple de requête dynamique plus sûre (DÉCONSEILLÉ)

Pour un cas simple comme un ordre de tri, le mieux est de convertir l'entrée en booléen, puis de s'en servir pour choisir la valeur sûre à ajouter à la requête. C'est un besoin très courant.

Par exemple :

```java
public String someMethod(boolean sortOrder) {
 String SQLquery = "some SQL ... order by Salary " + (sortOrder ? "ASC" : "DESC");
 ...
```

Chaque fois qu'une entrée peut être convertie en un type autre qu'une chaîne (date, nombre, booléen, énumération, etc.) avant d'être ajoutée à une requête, ou servir à choisir la valeur à ajouter, l'opération est sûre.

La validation des entrées est aussi conseillée comme défense secondaire dans TOUS les cas, même avec des variables liées. D'autres techniques de validation sont décrites dans la fiche [Input Validation Cheat Sheet](input-validation.md).

### Défense 4 : FORTEMENT DÉCONSEILLÉ : échapper toutes les entrées utilisateur

Ici, le développeur échappe toute entrée utilisateur avant de la placer dans une requête. L'implémentation dépend beaucoup de la base. Cette méthode est fragile par rapport aux autres, et nous NE POUVONS PAS garantir qu'elle empêche toute injection SQL dans toutes les situations.

Une application créée de zéro, ou qui tolère peu de risque, doit être écrite ou réécrite avec des requêtes paramétrées, des procédures stockées ou un ORM (mapping objet-relationnel) qui construit les requêtes pour vous.

## Défenses supplémentaires

En plus de l'une des quatre défenses principales, nous conseillons d'adopter toutes celles-ci, pour une défense en profondeur :

- **Moindre privilège**
- **Validation par liste d'autorisation**

### Moindre privilège

Pour limiter les dégâts d'une injection SQL réussie, réduisez au minimum les privilèges de chaque compte de base de données. Partez de zéro et déterminez les droits dont vos comptes applicatifs ont besoin, au lieu de chercher lesquels retirer.

Un compte qui n'a besoin que de lire ne doit avoir qu'un accès en lecture aux tables concernées. NE DONNEZ PAS DE DROITS DBA OU ADMINISTRATEUR À VOS COMPTES APPLICATIFS. C'est tentant, parce que tout « marche » ainsi, mais c'est très dangereux.

#### Réduire les privilèges de l'application et du système

L'injection SQL n'est pas la seule menace. Un attaquant peut simplement remplacer un paramètre légitime par une valeur qui lui est interdite, mais à laquelle l'application a accès. Réduire les privilèges de l'application diminue donc ces accès non autorisés, même sans injection SQL.

Réduisez aussi les privilèges du compte système qui fait tourner le SGBD. Ne le lancez pas en root ou system ! La plupart des SGBD s'installent avec un compte très puissant. MySQL, par exemple, tourne par défaut en system sous Windows ! Choisissez un compte plus adapté, aux droits restreints.

#### Le moindre privilège pendant le développement

Si un compte n'a besoin que d'une partie d'une table, créez une vue limitée à ces données et donnez-lui accès à la vue plutôt qu'à la table. N'accordez presque jamais de droits de création ou de suppression.

Si vous utilisez partout des procédures stockées et interdisez aux comptes applicatifs d'exécuter leurs propres requêtes, limitez-les aux procédures dont ils ont besoin. Ne leur donnez aucun droit direct sur les tables.

#### Privilèges minimaux avec plusieurs bases

Évitez d'utiliser le même compte propriétaire ou administrateur dans toutes les applications web pour se connecter à la base. Utilisez un compte différent par application.

En général, chaque application web qui accède à la base doit avoir son propre compte. Le contrôle d'accès devient plus fin et les privilèges se réduisent au strict nécessaire : lecture de ce qui est utile, écriture seulement si besoin.

Par exemple, une page de connexion doit lire les champs nom d'utilisateur et mot de passe, mais n'a besoin d'aucun droit d'écriture (ni insert, ni update, ni delete). La page d'inscription, elle, a besoin du droit insert sur cette table. Cette restriction n'est possible que si les deux applications utilisent des comptes différents.

#### Renforcer le moindre privilège avec des vues SQL

Une vue SQL affine encore l'accès, en limitant la lecture à certains champs d'une table ou à des jointures. Elle peut avoir d'autres avantages.

Par exemple, si le système doit (peut-être pour une raison légale précise) stocker les mots de passe des utilisateurs au lieu d'empreintes salées, des vues peuvent compenser cette contrainte. On retire tout accès à la table (sauf au propriétaire ou à l'administrateur) et on crée une vue qui renvoie l'empreinte du mot de passe, pas le champ lui-même.

Une injection SQL réussie ne volerait alors que l'empreinte des mots de passe (éventuellement une empreinte à clé), puisqu'aucun compte des applications web n'a accès à la table.

### Validation par liste d'autorisation

En plus d'être une défense principale quand rien d'autre n'est possible (par exemple quand une variable liée est interdite), la validation peut servir de défense secondaire, pour repérer une entrée non autorisée avant la requête SQL. Voir la fiche [Input Validation Cheat Sheet](input-validation.md). Restez prudent : une donnée validée n'est pas forcément sûre à insérer dans une requête construite par concaténation.

## Articles liés

**Fiches sur les attaques par injection SQL** :

Ces articles décrivent comment exploiter différentes injections SQL sur plusieurs plateformes (ce que cette fiche vous aide à éviter) :

- [SQL Injection Cheat Sheet](https://www.netsparker.com/blog/web-security/sql-injection-cheat-sheet/)
- Contourner un WAF par injection SQL : [SQL Injection Bypassing WAF](https://owasp.org/www-community/attacks/SQL_Injection_Bypassing_WAF)

**Descriptions des vulnérabilités d'injection SQL** :

- Article de l'OWASP sur les vulnérabilités [SQL Injection](https://owasp.org/www-community/attacks/SQL_Injection)
- Article de l'OWASP sur les vulnérabilités [Blind_SQL_Injection](https://owasp.org/www-community/attacks/Blind_SQL_Injection)

**Comment éviter les injections SQL** :

- Article de l'[OWASP Developers Guide](https://github.com/OWASP/DevGuide) sur la façon d'éviter les injections SQL
- Fiche de l'OWASP avec de [nombreux exemples de requêtes paramétrées par langage, en requêtes préparées et procédures stockées](https://cheatsheetseries.owasp.org/cheatsheets/Query_Parameterization_Cheat_Sheet.html)
- [The Bobby Tables site (inspired by the XKCD webcomic) has numerous examples in different languages of parameterized Prepared Statements and Stored Procedures](http://bobby-tables.com/)

**Comment relire du code à la recherche d'injections SQL** :

- Article de l'[OWASP Code Review Guide](https://wiki.owasp.org/index.php/Category:OWASP_Code_Review_Project) sur la [revue de code pour l'injection SQL](https://wiki.owasp.org/index.php/Reviewing_Code_for_SQL_Injection)

**Comment tester les injections SQL** :

- Article de l'[OWASP Testing Guide](https://owasp.org/www-project-web-security-testing-guide) sur le [test des injections SQL](https://owasp.org/www-project-web-security-testing-guide/stable/4-Web_Application_Security_Testing/07-Input_Validation_Testing/05-Testing_for_SQL_Injection.html)

---

- Source : [OWASP Cheat Sheet Series, SQL Injection Prevention](https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

# Prévention des injections LDAP

## Introduction

Le protocole LDAP (Lightweight Directory Access Protocol) permet à une application de chercher et de modifier à distance les entrées d'un annuaire. L'injection LDAP vient d'une entrée mal assainie ou mal validée, et permet à un utilisateur malveillant d'obtenir des informations restreintes par l'annuaire. Pour des informations générales sur LDAP, voir [lightweight directory access protocol (LDAP)](https://www.redhat.com/en/topics/security/what-is-ldap-authentication).

L'injection LDAP vise les applications web qui construisent des requêtes LDAP à partir d'entrées utilisateur. Quand l'application assainit mal ces entrées, on peut modifier les requêtes par des techniques proches de l'[injection SQL](https://owasp.org/www-community/attacks/SQL_Injection).

Cette fiche donne des conseils clairs, simples et applicables pour éviter ces failles. L'[injection LDAP](https://owasp.org/www-community/attacks/LDAP_Injection) est courante pour deux raisons :

1. Le manque d'interfaces LDAP paramétrées et plus sûres
2. L'usage très répandu de LDAP pour authentifier les utilisateurs.

Ces attaques peuvent accorder des permissions à des requêtes non autorisées et modifier le contenu de l'arbre LDAP.

Défenses principales :

- Échapper toutes les variables avec la bonne fonction d'encodage LDAP
- Utiliser un framework qui échappe automatiquement.

Défenses supplémentaires :

- Moindre privilège
- Validation par liste d'autorisation

## Défenses principales

### Défense 1 : échapper toutes les variables avec la bonne fonction d'encodage LDAP

#### Échapper un nom distinctif (DN)

LDAP stocke surtout les noms sous forme de DN (nom distinctif). C'est une sorte d'identifiant unique, parfois utilisé pour accéder à une ressource, comme un nom d'utilisateur.

Un DN peut ressembler à ceci

`cn=Richard Feynman, ou=Physics Department, dc=Caltech, dc=edu`

ou

`uid=inewton, ou=Mathematics Department, dc=Cambridge, dc=com`

Une liste d'autorisation peut limiter l'entrée aux caractères valides. Les caractères et séquences à en exclure, dont les métacaractères JNDI (Java Naming and Directory Interface) et les caractères spéciaux LDAP, sont énumérés ci-dessous.

La [liste complète](https://ldapwiki.com/wiki/Wiki.jsp?page=DN%20Escape%20Values) est : `\ # + < > , ; " =` ainsi que les espaces au début ou à la fin.

Certains caractères « spéciaux » sont permis dans un nom distinctif et n'ont pas besoin d'être échappés :

```text
* ( ) . & - _ [ ] ` ~ | @ $ % ^ ? : { } ! '
```

#### Échapper un filtre de recherche

Chaque DN désigne une seule entrée, un peu comme une ligne dans un SGBDR. Chaque entrée a un ou plusieurs attributs, comparables à des colonnes. Pour chercher des utilisateurs ayant certains attributs, on utilise des filtres de recherche.

Un filtre de recherche utilise la logique booléenne habituelle pour obtenir les utilisateurs qui répondent à une contrainte. Il s'écrit en notation polonaise, c'est-à-dire préfixée.

Exemple :

```text
(&(ou=Physics)(|
(manager=cn=Freeman Dyson,ou=Physics,dc=Caltech,dc=edu)
(manager=cn=Albert Einstein,ou=Physics,dc=Princeton,dc=edu)
))
```

Quand vous construisez des requêtes LDAP dans le code, vous DEVEZ échapper toute donnée non fiable qui y entre. Il existe deux formes d'échappement LDAP : pour la recherche (Search) et pour le DN (nom distinctif). La bonne forme dépend de l'usage : filtre de recherche, ou DN servant d'identifiant pour accéder à une ressource.

Certains caractères « spéciaux » sont permis dans un filtre de recherche, mais doivent être échappés :

```text
* ( ) \ NUL
```

Pour en savoir plus sur l'échappement des filtres, voir la [RFC4515](https://datatracker.ietf.org/doc/html/rfc4515#section-3).

#### Exemple d'échappement sûr en Java

La solution suivante utilise une liste d'autorisation pour assainir l'entrée, afin que le filtre ne contienne que des caractères valides. Dans ce code, userSN ne peut contenir que des lettres et des espaces.

```java
// String userSN = "Sherlock Holmes"; // Valid
// ... beginning of LDAPInjection.searchRecord()...
sc.setSearchScope(SearchControls.SUBTREE_SCOPE);
String base = "dc=example,dc=com";

if (!userSN.matches("[\\w\\s]*")) {
 throw new IllegalArgumentException("Invalid input");
}

String filter = "(sn = " + userSN + ")";
// ... remainder of LDAPInjection.searchRecord()... 
```

Quand un champ de la base doit contenir des caractères spéciaux, les données authentiques doivent être stockées sous forme assainie, et toute entrée utilisateur doit être normalisée avant la validation ou la comparaison. Évitez les caractères qui ont un sens spécial en JNDI et en LDAP sans une routine complète de normalisation et de liste d'autorisation. Les caractères spéciaux doivent être transformés en valeurs sûres avant d'entrer dans l'expression d'autorisation qui valide l'entrée. De même, la normalisation doit précéder la validation (source : [Prevent LDAP injection](https://wiki.sei.cmu.edu/confluence/spaces/flyingpdf/pdfpageexport.action?pageId=88487534)).

Pour en savoir plus, voir le [projet OWASP ESAPI Java Encoder, qui comprend encodeForLDAP(String) et encodeForDN(String)](https://owasp.org/www-project-java-encoder/).

#### Construire une requête LDAP en Java : version vulnérable et version sûre

❌ **Exemple non sûr (vulnérable à l'injection LDAP)**

```java
// User input directly concatenated into the filter
String filter = "(&(uid=" + userInput + ")(objectClass=person))";
NamingEnumeration<SearchResult> results =
    ctx.search("ou=users,dc=example,dc=com", filter, controls);

✅ Secure Example (using parameterized filter)

// User input safely passed as a parameter
String filter = "(&(uid={0})(objectClass=person))";
NamingEnumeration<SearchResult> results =
    ctx.search("ou=users,dc=example,dc=com", filter, new Object[]{ userInput }, controls);
```

#### Exemple sûr en C Sharp .NET (à définir)

[.NET AntiXSS](https://blogs.msdn.microsoft.com/securitytools/2010/09/30/antixss-4-0-released/) (désormais la classe Encoder) propose des fonctions d'encodage LDAP, dont `Encoder.LdapFilterEncode(string)`, `Encoder.LdapDistinguishedNameEncode(string)` et `Encoder.LdapDistinguishedNameEncode(string, bool, bool)`.

`Encoder.LdapFilterEncode` encode l'entrée selon la [RFC4515](https://datatracker.ietf.org/doc/html/rfc4515) : les valeurs dangereuses deviennent `\XX`, où `XX` représente le caractère dangereux.

`Encoder.LdapDistinguishedNameEncode` encode l'entrée selon la [RFC2253](https://tools.ietf.org/html/rfc2253) : les caractères dangereux deviennent `#XX`, où `XX` représente le caractère dangereux, et la virgule, le plus, le guillemet, la barre oblique et les signes inférieur et supérieur sont échappés par une barre oblique inversée (`\X`). De plus, un espace ou un dièse (`#`) au début de la chaîne est échappé par `\`, comme un espace à la fin.

`LdapDistinguishedNameEncode(string, bool, bool)` permet en outre de désactiver l'échappement du premier ou du dernier caractère, par exemple pour insérer un fragment échappé au milieu d'un nom distinctif complet.

### Défense 2 : utiliser un framework qui protège automatiquement de l'injection LDAP

#### Exemple sûr en .NET

En DotNet, nous conseillons [LINQ to LDAP](https://www.nuget.org/packages/LinqToLdap/) (pour .NET Framework 4.5 ou antérieur [jusqu'à sa mise à jour](https://github.com/madhatter22/LinqToLdap/issues/31)). Il encode automatiquement les requêtes LDAP qu'il construit. Voir le [fichier Readme](https://github.com/madhatter22/LinqToLdap/blob/master/README.md) du dépôt du projet.

## Défenses supplémentaires

En plus de l'une des deux défenses principales, nous conseillons d'adopter toutes celles-ci, pour une défense en profondeur :

- **Moindre privilège**
- **Validation par liste d'autorisation**

### Moindre privilège

Pour limiter les dégâts d'une injection LDAP réussie, réduisez au minimum les privilèges du compte de liaison LDAP de votre environnement.

### Activer l'authentification par liaison (bind)

Si LDAP est configuré avec l'authentification par liaison, l'attaquant ne peut pas mener d'injection LDAP, car les identifiants fournis sont vérifiés et leurs autorisations contrôlées. Il peut toutefois contourner cette protection par une connexion anonyme ou une liaison non authentifiée : Anonymous Bind (LDAP) et Unauthenticated Bind (LDAP).

### Validation par liste d'autorisation

La validation des entrées permet de repérer une entrée non autorisée avant qu'elle n'atteigne la requête LDAP. Voir la fiche [Input Validation Cheat Sheet](input-validation.md).

## Articles liés

- Article de l'OWASP sur les vulnérabilités d'[injection LDAP](https://owasp.org/www-community/attacks/LDAP_Injection).
- Article de l'[OWASP Testing Guide](https://owasp.org/www-project-web-security-testing-guide/) sur le [test de l'injection LDAP](https://owasp.org/www-project-web-security-testing-guide/stable/4-Web_Application_Security_Testing/07-Input_Validation_Testing/06-Testing_for_LDAP_Injection.html).

---

- Source : [OWASP Cheat Sheet Series, LDAP Injection Prevention](https://cheatsheetseries.owasp.org/cheatsheets/LDAP_Injection_Prevention_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

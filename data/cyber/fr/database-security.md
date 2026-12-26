# Sécurité des bases de données

## Introduction

Cette fiche explique comment configurer de façon sûre une base SQL comme MySQL, PostgreSQL, MariaDB ou Microsoft SQL Server. Elle s'adresse surtout aux développeurs et aux administrateurs qui gèrent ou utilisent des bases relationnelles.

Pour les défenses contre l'injection au niveau de l'application, voir la fiche [SQL Injection Prevention Cheat Sheet](sql-injection-prevention.md). Pour les systèmes non relationnels (MongoDB, Redis, Cassandra, DynamoDB), voir la fiche [NoSQL Security Cheat Sheet](nosql-security.md)

## Protéger la base de données

La base de l'application doit être isolée des autres serveurs et communiquer avec le moins d'hôtes possible. La méthode dépend du système et de l'architecture réseau. Quelques pistes :

- Désactiver l'accès réseau (TCP) et exiger un accès par socket local ou tube nommé.
- Configurer la base pour n'écouter que sur localhost.
- Limiter l'accès au port réseau à certains hôtes avec le pare-feu.
- Placer le serveur de base de données sur un segment réseau interne dédié, isolé du serveur d'application.
- Protéger les outils d'administration web (phpMyAdmin, pgAdmin) par une authentification, HTTPS et des restrictions réseau.

Quand l'application tourne sur un système non fiable (un client lourd, par exemple), elle doit toujours passer par une API qui applique le contrôle d'accès et les restrictions. Un client lourd ne doit **jamais** se connecter directement à la base.

### Protéger la couche transport

Par défaut, la plupart des bases utilisent des connexions réseau non chiffrées, même si certaines chiffrent l'authentification initiale (comme Microsoft SQL Server). Le reste du trafic n'est alors pas chiffré, et toutes sortes d'informations sensibles circulent en clair. Pour l'éviter :

- Configurez la base pour n'accepter que des connexions chiffrées.
- Installez un certificat numérique de confiance sur le serveur.
- Faites connecter l'application en TLSv1.2+ avec des algorithmes modernes (AES-GCM ou ChaCha20).
- Faites vérifier le certificat par l'application cliente.

La fiche [Transport Layer Security Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Transport_Layer_Security_Cheat_Sheet.html) donne plus de conseils sur la configuration de TLS.

## Configurer une authentification sûre

La base doit toujours exiger une authentification, même depuis le serveur local. Les comptes doivent être :

- Protégés par un mot de passe fort et unique.
- Utilisés par une seule application ou un seul service.
- Configurés avec les permissions minimales, comme expliqué dans la [partie sur les permissions](#creating-secure-permissions).

Comme pour tout système qui a ses propres comptes, suivez les procédures habituelles :

- Vérifier régulièrement que chaque compte est encore nécessaire.
- Revoir régulièrement les permissions.
- Supprimer les comptes quand une application est retirée.
- Changer les mots de passe quand quelqu'un quitte l'équipe, ou en cas de soupçon de compromission.

Pour Microsoft SQL Server, envisagez l'[authentification Windows ou intégrée](https://learn.microsoft.com/en-us/dotnet/framework/data/adonet/sql/authentication-in-sql-server), qui utilise les comptes Windows existants. L'application n'a alors plus d'identifiants à stocker, car elle se connecte avec ceux de l'utilisateur Windows qui la fait tourner. Les [Windows Native Authentication Plugins](https://dev.mysql.com/doc/connector-net/en/connector-net-programming-authentication-windows-native.html) offrent une fonction semblable pour MySQL.

### Stocker les identifiants de base de façon sûre

Les identifiants de base ne doivent jamais se trouver dans le code source, surtout non chiffrés. Placez-les dans un fichier de configuration qui :

- Se trouve hors de la racine web.
- N'est lisible que par les utilisateurs nécessaires.
- N'est pas ajouté au dépôt de code.

Si possible, chiffrez aussi ces identifiants ou protégez-les avec une fonction intégrée, comme le chiffrement de `web.config` dans [ASP.NET](https://learn.microsoft.com/en-us/dotnet/framework/data/adonet/connection-strings-and-configuration-files#encrypting-configuration-file-sections-using-protected-configuration).

## Définir des permissions sûres

Appliquez le moindre privilège aux comptes de base de données : seulement les permissions nécessaires au fonctionnement de l'application. Ce principe s'applique à des niveaux de plus en plus fins selon la base. Dans tous les environnements :

- N'utilisez pas les comptes intégrés `root`, `sa` ou `SYS`.
- Ne donnez pas au compte de droits d'administration sur l'instance.
- Ne permettez la connexion que depuis les hôtes autorisés, souvent `localhost` ou l'adresse du serveur d'application.
- Ne donnez accès qu'aux bases nécessaires. Développement, recette et production doivent utiliser des bases et des comptes séparés.
- N'accordez que les permissions nécessaires. La plupart des applications n'ont besoin que de `SELECT`, `UPDATE` et `DELETE`. Le compte ne doit pas être propriétaire de la base, car cela peut permettre une élévation de privilèges.
- Évitez les liens entre bases et les serveurs liés. S'il en faut, utilisez un compte limité au strict minimum de bases, de tables et de privilèges système.

Les applications les plus critiques appliquent des permissions plus fines :

- Permissions par table.
- Permissions par colonne.
- Permissions par ligne
- Accès aux tables bloqué, avec passage obligatoire par des [vues](<https://en.wikipedia.org/wiki/View_(SQL)>) restreintes.

## Configuration et durcissement

Le système d'exploitation du serveur doit être durci à partir d'une référence sûre, comme les [CIS Benchmarks](https://www.cisecurity.org/cis-benchmarks/) ou les [Microsoft Security Baselines](https://learn.microsoft.com/en-us/windows/security/threat-protection/windows-security-baselines).

La base elle-même doit aussi être bien configurée et durcie. Ces principes valent pour toute base et toute plateforme :

- Installez les mises à jour et correctifs de sécurité.
- Faites tourner les services de la base avec un compte à faibles privilèges.
- Supprimez les comptes et bases par défaut.
- Stockez les [journaux de transactions](https://en.wikipedia.org/wiki/Transaction_log) sur un autre disque que les fichiers principaux.
- Sauvegardez régulièrement la base. Protégez les sauvegardes par des droits adaptés et, dans l'idéal, chiffrez-les.

Les parties suivantes ajoutent des recommandations propres à certains logiciels.

### Durcir Microsoft SQL Server

- Désactivez `xp_cmdshell`, `xp_dirtree` et les autres procédures stockées inutiles.
- Désactivez l'exécution du CLR (Common Language Runtime).
- Désactivez le service SQL Browser.
- Désactivez l'[authentification en mode mixte](https://learn.microsoft.com/en-us/sql/relational-databases/security/choose-an-authentication-mode?view=sql-server-ver15), sauf si elle est nécessaire.
- Vérifiez que les [bases d'exemple Northwind et AdventureWorks](https://learn.microsoft.com/en-us/dotnet/framework/data/adonet/sql/linq/downloading-sample-databases) ont été supprimées.
- Voir les articles de Microsoft sur la [sécurisation de SQL Server](https://learn.microsoft.com/en-us/sql/relational-databases/security/securing-sql-server).

### Durcir MySQL ou MariaDB

- Lancez le script `mysql_secure_installation` pour retirer les bases et comptes par défaut.
- Retirez le privilège [FILE](https://dev.mysql.com/doc/refman/8.0/en/privileges-provided.html#priv_file) à tous les utilisateurs, pour les empêcher de lire ou d'écrire des fichiers.
- Voir les guides de durcissement d'[Oracle MySQL](https://dev.mysql.com/doc/refman/8.0/en/security-guidelines.html) et de [MariaDB](https://mariadb.com/kb/en/library/securing-mariadb/).

### Durcir PostgreSQL

- Voir la [documentation d'installation et d'exploitation de PostgreSQL](https://www.postgresql.org/docs/current/runtime.html) et l'ancienne [documentation de sécurité](https://www.postgresql.org/docs/7.0/security.htm).

### MongoDB

- Voir la fiche [NoSQL Security Cheat Sheet](nosql-security.md) pour des conseils généraux sur les bases NoSQL.
- Voir la [liste de contrôle de sécurité de MongoDB](https://docs.mongodb.com/manual/administration/security-checklist/).

### Redis

- Voir le [guide de sécurité de Redis](https://redis.io/topics/security).

---

- Source : [OWASP Cheat Sheet Series, Database Security](https://cheatsheetseries.owasp.org/cheatsheets/Database_Security_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

# SQL Injection

Une injection SQL arrive quand une application colle une saisie utilisateur dans une requête SQL. La base ne fait plus la différence entre la donnée et le code. L'attaquant peut alors lire des tables, contourner un formulaire de connexion ou modifier des lignes.

Ça arrive presque toujours pour la même raison : une requête construite par concaténation de chaînes. Un ORM mal utilisé ou une procédure stockée qui assemble du SQL dynamique posent le même problème.

La défense tient en une règle : des requêtes préparées avec des paramètres liés, partout. J'ajoute un compte de base de données aux droits réduits, pour limiter la casse si une requête passe quand même. Filtrer les caractères ne suffit pas.

- Défense, côté OWASP : [SQL Injection Prevention](sql-injection-prevention.md), [Database Security](database-security.md)
- Techniques détaillées, en amont : [PayloadsAllTheThings, SQL Injection](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/SQL%20Injection)

---

- Note rédigée par Yanis Lameche, inspirée de [PayloadsAllTheThings](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/SQL%20Injection) (Swissky, licence MIT). Aucun payload n'est repris.
- À n'utiliser que sur des systèmes pour lesquels vous avez une autorisation.

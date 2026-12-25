# CSRF

Une attaque CSRF pousse le navigateur d'une victime connectée à envoyer une requête qu'elle n'a pas voulue. Le navigateur joint le cookie de session tout seul, donc le serveur croit à une action légitime : changement d'e-mail, virement, suppression.

Ça marche quand le serveur se fie au seul cookie pour reconnaître l'utilisateur, et que la requête est prévisible.

La parade classique est un jeton anti-CSRF, unique par session, vérifié à chaque requête qui modifie quelque chose. L'attribut `SameSite` sur le cookie de session ajoute une couche. Les actions sensibles ne passent jamais en GET. Le formulaire de contact de ce site suit ce schéma.

- Défense, côté OWASP : [Cross-Site Request Forgery Prevention](cross-site-request-forgery-prevention.md)
- Techniques détaillées, en amont : [PayloadsAllTheThings, Cross-Site Request Forgery](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/Cross-Site%20Request%20Forgery)

---

- Note rédigée par Yanis Lameche, inspirée de [PayloadsAllTheThings](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/Cross-Site%20Request%20Forgery) (Swissky, licence MIT). Aucun payload n'est repris.
- À n'utiliser que sur des systèmes pour lesquels vous avez une autorisation.

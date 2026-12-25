# XSS

Une faille XSS permet de faire exécuter du JavaScript dans le navigateur d'un autre utilisateur. Le script tourne avec les droits de la victime sur le site : il peut lire la page, agir à sa place ou voler une session mal protégée.

Trois formes existent. Réfléchie : la charge vient de l'URL et repart dans la réponse. Stockée : elle est enregistrée en base puis servie à tout le monde. DOM : tout se passe côté client, dans un script qui écrit une donnée non fiable dans la page.

La cause est un oubli d'encodage en sortie. Je me protège en échappant chaque donnée selon son contexte (HTML, attribut, JavaScript, URL), en évitant `innerHTML` avec des données externes, et en ajoutant une Content Security Policy stricte comme seconde barrière. Ce site applique cette règle : tout passe par `htmlspecialchars` et la CSP n'autorise que les scripts qui portent un nonce.

- Défense, côté OWASP : [Cross Site Scripting Prevention](cross-site-scripting-prevention.md), [Content Security Policy](content-security-policy.md)
- Techniques détaillées, en amont : [PayloadsAllTheThings, XSS Injection](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/XSS%20Injection)

---

- Note rédigée par Yanis Lameche, inspirée de [PayloadsAllTheThings](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/XSS%20Injection) (Swissky, licence MIT). Aucun payload n'est repris.
- À n'utiliser que sur des systèmes pour lesquels vous avez une autorisation.

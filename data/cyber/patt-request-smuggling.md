# Request Smuggling

Le request smuggling exploite un désaccord entre deux serveurs placés en chaîne, par exemple un reverse proxy et le serveur applicatif. Ils ne découpent pas le flux HTTP au même endroit. Une partie de la requête de l'attaquant reste dans le tuyau et se colle à la requête de l'utilisateur suivant.

La cause est une ambiguïté sur la longueur du corps, quand `Content-Length` et `Transfer-Encoding` se contredisent, ou lors d'une conversion entre HTTP/2 et HTTP/1.1.

Côté défense : HTTP/2 de bout en bout quand c'est possible, des serveurs à jour, et un frontal qui rejette les requêtes ambiguës au lieu de les corriger. L'OWASP n'a pas de fiche dédiée dans ma sélection. Je range ce sujet avec l'analyse de la surface d'attaque, parce qu'il dépend de l'architecture et pas du code.

- À lire avec : [Attack Surface Analysis](attack-surface-analysis.md)
- Techniques détaillées, en amont : [PayloadsAllTheThings, Request Smuggling](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/Request%20Smuggling)

---

- Note rédigée par Yanis Lameche, inspirée de [PayloadsAllTheThings](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/Request%20Smuggling) (Swissky, licence MIT). Aucun payload n'est repris.
- À n'utiliser que sur des systèmes pour lesquels vous avez une autorisation.

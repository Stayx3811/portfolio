# SSRF

Avec une SSRF, l'attaquant fait émettre une requête par le serveur lui-même. Il fournit une URL, le serveur va la chercher. Or le serveur a souvent accès à ce que l'extérieur ne voit pas : réseau interne, interfaces d'administration, service de métadonnées du cloud.

La faille apparaît dès qu'une fonction récupère une ressource à partir d'une adresse fournie par l'utilisateur : aperçu de lien, import d'image, webhook.

Je me protège avec une liste blanche de destinations quand c'est possible. Sinon : résoudre le nom, refuser les adresses privées et de bouclage, interdire les redirections, et isoler le service qui fait les requêtes dans un segment réseau qui ne voit pas l'interne. Une liste noire seule se contourne.

- Défense, côté OWASP : [Server-Side Request Forgery Prevention](server-side-request-forgery-prevention.md)
- À lire avec : [Cloud Architecture Security](secure-cloud-architecture.md)
- Techniques détaillées, en amont : [PayloadsAllTheThings, Server Side Request Forgery](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/Server%20Side%20Request%20Forgery)

---

- Note rédigée par Yanis Lameche, inspirée de [PayloadsAllTheThings](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/Server%20Side%20Request%20Forgery) (Swissky, licence MIT). Aucun payload n'est repris.
- À n'utiliser que sur des systèmes pour lesquels vous avez une autorisation.

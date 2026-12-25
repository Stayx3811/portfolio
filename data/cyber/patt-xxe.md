# XXE

Une XXE exploite un analyseur XML qui accepte les entités externes. Le document envoyé déclare une entité qui pointe vers un fichier local ou une URL, et l'analyseur va la chercher. Résultat possible : lecture de fichiers du serveur, requêtes vers le réseau interne, déni de service.

Le problème vient de la configuration par défaut de nombreuses bibliothèques XML, qui traitent encore les DTD.

La défense est simple à dire : désactiver les DTD et les entités externes dans l'analyseur. Chaque bibliothèque a son réglage, la fiche OWASP les liste par langage. Quand j'ai le choix, je prends un format plus simple comme JSON.

- Défense, côté OWASP : [XML External Entity Prevention](xml-external-entity-prevention.md)
- Techniques détaillées, en amont : [PayloadsAllTheThings, XXE Injection](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/XXE%20Injection)

---

- Note rédigée par Yanis Lameche, inspirée de [PayloadsAllTheThings](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/XXE%20Injection) (Swissky, licence MIT). Aucun payload n'est repris.
- À n'utiliser que sur des systèmes pour lesquels vous avez une autorisation.

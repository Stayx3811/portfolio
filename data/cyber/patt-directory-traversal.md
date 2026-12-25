# Directory Traversal

Une traversée de répertoires permet de sortir du dossier prévu par l'application. L'attaquant glisse des séquences de remontée dans un nom de fichier et atteint des fichiers qu'il ne devrait pas voir : configuration, clés, code source.

Elle apparaît quand un chemin est construit à partir d'un paramètre : téléchargement de pièce jointe, affichage d'une image, choix d'un modèle.

Je n'accepte jamais un chemin libre. Soit le paramètre est un identifiant que je compare à une liste connue, soit je résous le chemin réel et je vérifie qu'il reste dans le dossier autorisé. Cette page fait le premier choix : l'identifiant d'une fiche est validé contre l'index avant toute lecture.

- Défense, côté OWASP : [Input Validation](input-validation.md), [File Upload](file-upload.md)
- Techniques détaillées, en amont : [PayloadsAllTheThings, Directory Traversal](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/Directory%20Traversal)

---

- Note rédigée par Yanis Lameche, inspirée de [PayloadsAllTheThings](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/Directory%20Traversal) (Swissky, licence MIT). Aucun payload n'est repris.
- À n'utiliser que sur des systèmes pour lesquels vous avez une autorisation.

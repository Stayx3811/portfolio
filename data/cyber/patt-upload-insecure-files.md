# Upload Insecure Files

Un envoi de fichier mal contrôlé laisse entrer autre chose que ce qui était prévu : un script que le serveur va exécuter, un fichier énorme, un document piégé servi ensuite aux autres utilisateurs.

Les contrôles faibles sont connus : se fier à l'extension, au type MIME annoncé par le navigateur ou à une liste noire.

Ce que j'applique : liste blanche d'extensions, vérification du type réel, taille maximale, nom de fichier régénéré côté serveur. Les fichiers sont stockés hors de la racine web, ou sur un domaine séparé, dans un dossier où rien ne s'exécute.

- Défense, côté OWASP : [File Upload](file-upload.md)
- Techniques détaillées, en amont : [PayloadsAllTheThings, Upload Insecure Files](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/Upload%20Insecure%20Files)

---

- Note rédigée par Yanis Lameche, inspirée de [PayloadsAllTheThings](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/Upload%20Insecure%20Files) (Swissky, licence MIT). Aucun payload n'est repris.
- À n'utiliser que sur des systèmes pour lesquels vous avez une autorisation.

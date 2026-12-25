# File Inclusion

Une inclusion de fichier détourne une instruction comme `include` ou `require`. Si le nom du fichier vient de l'utilisateur, l'application peut charger un fichier local imprévu (LFI), voire un fichier distant (RFI). Selon le cas, l'attaquant lit des fichiers ou fait exécuter son propre code.

C'est une faille typique des vieilles applications PHP qui choisissent une page avec un paramètre d'URL.

La règle : aucun `include` piloté par une saisie. Je passe par une table de correspondance entre une clé et un fichier connu. Côté configuration PHP, `allow_url_include` reste désactivé et `open_basedir` limite les dossiers lisibles.

- Défense, côté OWASP : [Input Validation](input-validation.md), [PHP Configuration](php-configuration.md)
- Techniques détaillées, en amont : [PayloadsAllTheThings, File Inclusion](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/File%20Inclusion)

---

- Note rédigée par Yanis Lameche, inspirée de [PayloadsAllTheThings](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/File%20Inclusion) (Swissky, licence MIT). Aucun payload n'est repris.
- À n'utiliser que sur des systèmes pour lesquels vous avez une autorisation.

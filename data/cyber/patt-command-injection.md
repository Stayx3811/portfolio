# Command Injection

Une injection de commande survient quand une application passe une saisie utilisateur à un interpréteur de commandes. Les caractères spéciaux du shell permettent alors d'enchaîner une seconde commande, qui s'exécute avec les droits du service.

On la trouve dans les outils d'administration web : un champ pour lancer un ping, convertir un fichier, interroger un équipement.

Le plus sûr est de ne pas appeler le shell du tout et d'utiliser la fonction native du langage. Si la commande est nécessaire, je passe les arguments sous forme de tableau, sans interpréteur, et je valide chaque valeur contre une liste blanche. Le service tourne avec un compte sans privilèges.

- Défense, côté OWASP : [OS Command Injection Defense](os-command-injection-defense.md), [Input Validation](input-validation.md)
- Techniques détaillées, en amont : [PayloadsAllTheThings, Command Injection](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/Command%20Injection)

---

- Note rédigée par Yanis Lameche, inspirée de [PayloadsAllTheThings](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/Command%20Injection) (Swissky, licence MIT). Aucun payload n'est repris.
- À n'utiliser que sur des systèmes pour lesquels vous avez une autorisation.

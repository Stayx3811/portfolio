# Insecure Deserialization

Désérialiser, c'est reconstruire un objet à partir d'une suite d'octets. Si ces octets viennent de l'utilisateur, il peut fabriquer un objet que l'application n'attendait pas. Selon le langage et les classes disponibles, ça va de la modification de données à l'exécution de code.

Le risque existe dès qu'un format natif (sérialisation Java, PHP, pickle en Python) traverse une frontière de confiance : cookie, champ caché, file de messages.

Je ne désérialise pas de données non fiables avec ces formats. Je préfère JSON avec un schéma validé. Quand ce n'est pas possible : signature des données avant envoi, vérification avant lecture, et liste blanche des classes autorisées.

- Défense, côté OWASP : [Input Validation](input-validation.md), [Deserialization](https://cheatsheetseries.owasp.org/cheatsheets/Deserialization_Cheat_Sheet.html)
- Techniques détaillées, en amont : [PayloadsAllTheThings, Insecure Deserialization](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/Insecure%20Deserialization)

---

- Note rédigée par Yanis Lameche, inspirée de [PayloadsAllTheThings](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/Insecure%20Deserialization) (Swissky, licence MIT). Aucun payload n'est repris.
- À n'utiliser que sur des systèmes pour lesquels vous avez une autorisation.

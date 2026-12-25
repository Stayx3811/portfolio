# Race Condition

Une situation de concurrence apparaît quand le résultat dépend de l'ordre d'arrivée de plusieurs requêtes. Entre la vérification et l'action, il existe une courte fenêtre. En envoyant des requêtes en parallèle, l'attaquant passe plusieurs fois dans cette fenêtre : un code promo utilisé dix fois, un solde dépensé deux fois, une limite d'essais contournée.

Le code est correct pour un utilisateur seul. Il ne l'est plus quand deux requêtes lisent le même état avant que l'une d'elles l'ait modifié.

La correction se fait là où l'état est stocké : transaction avec verrou, contrainte d'unicité, opération atomique du type « décrémente si supérieur à zéro ». Un simple test avant l'écriture ne protège pas. L'OWASP n'a pas de fiche dédiée dans ma sélection. Je repère ces opérations sensibles au moment de la modélisation des menaces.

- À lire avec : [Threat Modeling](threat-modeling.md), [Database Security](database-security.md)
- Techniques détaillées, en amont : [PayloadsAllTheThings, Race Condition](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/Race%20Condition)

---

- Note rédigée par Yanis Lameche, inspirée de [PayloadsAllTheThings](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/Race%20Condition) (Swissky, licence MIT). Aucun payload n'est repris.
- À n'utiliser que sur des systèmes pour lesquels vous avez une autorisation.

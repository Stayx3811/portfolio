# JSON Web Token

Un JWT est un jeton signé qui transporte l'identité et les droits d'un utilisateur. Le serveur ne garde pas de session : il fait confiance au jeton tant que la signature est valide. Toute erreur de vérification devient donc une faille d'authentification.

Les erreurs courantes : accepter l'algorithme `none`, laisser le jeton choisir son algorithme, utiliser un secret trop court, oublier de vérifier l'expiration ou le destinataire.

Je fixe l'algorithme côté serveur, je garde des durées de vie courtes et je stocke les clés comme n'importe quel secret. Un JWT n'est pas chiffré : aucune donnée sensible dans son contenu. Il faut aussi prévoir comment révoquer un jeton avant son expiration.

- Défense, côté OWASP : [Authentication](authentication.md), [Key Management](key-management.md), [JSON Web Token for Java](https://cheatsheetseries.owasp.org/cheatsheets/JSON_Web_Token_for_Java_Cheat_Sheet.html)
- Techniques détaillées, en amont : [PayloadsAllTheThings, JSON Web Token](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/JSON%20Web%20Token)

---

- Note rédigée par Yanis Lameche, inspirée de [PayloadsAllTheThings](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/JSON%20Web%20Token) (Swissky, licence MIT). Aucun payload n'est repris.
- À n'utiliser que sur des systèmes pour lesquels vous avez une autorisation.

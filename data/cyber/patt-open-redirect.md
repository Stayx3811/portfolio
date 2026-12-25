# Open Redirect

Une redirection ouverte laisse l'attaquant choisir la destination d'une redirection faite par un site de confiance. Le lien commence par le bon domaine, la victime clique, et arrive sur une page de hameçonnage.

On la trouve dans les paramètres de retour après connexion ou dans les liens de suivi.

Je n'accepte que des chemins relatifs internes, ou une clé qui correspond à une destination connue. Si une URL complète est indispensable, elle est comparée à une liste blanche de domaines. Seule, la faille paraît mineure. Elle sert souvent de maillon pour en exploiter une autre, par exemple un vol de jeton OAuth.

- Défense, côté OWASP : [Unvalidated Redirects and Forwards](unvalidated-redirects-and-forwards.md)
- Techniques détaillées, en amont : [PayloadsAllTheThings, Open Redirect](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/Open%20Redirect)

---

- Note rédigée par Yanis Lameche, inspirée de [PayloadsAllTheThings](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/Open%20Redirect) (Swissky, licence MIT). Aucun payload n'est repris.
- À n'utiliser que sur des systèmes pour lesquels vous avez une autorisation.

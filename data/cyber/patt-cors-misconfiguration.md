# CORS Misconfiguration

CORS permet à un site d'autoriser d'autres origines à lire ses réponses. Mal réglé, il ouvre l'API à n'importe quel site : une page malveillante lit les données de la victime connectée depuis son navigateur.

Le cas le plus fréquent : le serveur recopie l'en-tête `Origin` reçu dans `Access-Control-Allow-Origin` et autorise les cookies. On trouve aussi des validations par expression régulière trop larges, ou l'origine `null` acceptée.

Je garde une liste exacte d'origines autorisées, comparée chaîne à chaîne. Pas de joker quand des identifiants sont envoyés. Et CORS ne remplace pas le contrôle d'accès côté serveur : il encadre seulement ce que le navigateur laisse lire.

- Défense, côté OWASP : [HTML5 Security](html5-security.md)
- À lire avec : [Cross-Site Request Forgery Prevention](cross-site-request-forgery-prevention.md)
- Techniques détaillées, en amont : [PayloadsAllTheThings, CORS Misconfiguration](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/CORS%20Misconfiguration)

---

- Note rédigée par Yanis Lameche, inspirée de [PayloadsAllTheThings](https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/CORS%20Misconfiguration) (Swissky, licence MIT). Aucun payload n'est repris.
- À n'utiliser que sur des systèmes pour lesquels vous avez une autorisation.

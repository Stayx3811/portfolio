# HTTP Strict Transport Security (HSTS)

## Introduction

HTTP [Strict Transport Security](https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Strict-Transport-Security) (ou **HSTS**) est une protection qu'une application web active par un en-tête de réponse spécial. Quand un navigateur compatible reçoit cet en-tête, il refuse toute communication en HTTP avec le domaine et passe tout en HTTPS. Il empêche aussi de passer outre un avertissement HTTPS d'un simple clic.

La spécification a été publiée fin 2012 par l'IETF, dans la [RFC 6797](http://tools.ietf.org/html/rfc6797) (HTTP Strict Transport Security (HSTS)).

## Menaces

HSTS répond à ces menaces :

- L'utilisateur ouvre `http://example.com` depuis un favori ou en le tapant, et s'expose à une attaque de l'homme du milieu
    - HSTS redirige automatiquement les requêtes HTTP du domaine vers HTTPS
- Une application censée être entièrement en HTTPS contient par erreur des liens HTTP ou sert du contenu en HTTP
    - HSTS redirige automatiquement les requêtes HTTP du domaine vers HTTPS
- Un attaquant en position d'homme du milieu tente d'intercepter le trafic avec un certificat invalide, en espérant que l'utilisateur l'accepte
    - HSTS ne permet pas de passer outre l'avertissement de certificat invalide

## Exemples

Exemple simple, avec un max-age long (2 ans = 63072000 secondes). Il est dangereux, car il lui manque `includeSubDomains` :

`Strict-Transport-Security: max-age=63072000`

Cet exemple convient si tous les sous-domaines, présents et futurs, sont en HTTPS. C'est plus sûr, mais cela bloque l'accès aux pages qui n'existent qu'en HTTP :

`Strict-Transport-Security: max-age=63072000; includeSubDomains`

Cet exemple convient si tous les sous-domaines, présents et futurs, sont en HTTPS. Le max-age y est très court, en cas d'erreur pendant la mise en place :

`Strict-Transport-Security: max-age=86400; includeSubDomains`

**Recommandé :**

- Pour faire inscrire votre domaine sur la [liste de préchargement HSTS](https://hstspreload.org) tenue par Chrome (et utilisée par Firefox et Safari), utilisez l'en-tête ci-dessous.
- Envoyer la directive `preload` peut avoir des **CONSÉQUENCES DÉFINITIVES** et empêcher les utilisateurs d'accéder à votre site et à ses sous-domaines si vous devez revenir à HTTP. Lisez les détails du [retrait de la liste](https://hstspreload.org/#removal) avant d'envoyer l'en-tête avec `preload`.

`Strict-Transport-Security: max-age=63072000; includeSubDomains; preload`

L'indicateur `preload` signale que le propriétaire du site accepte le préchargement de son domaine. Il doit encore soumettre lui-même le domaine à la liste.

## Problèmes

Un site peut utiliser HSTS pour identifier les utilisateurs sans cookie, ce qui peut porter gravement atteinte à la vie privée. Voir [ici](http://www.leviathansecurity.com/blog/the-double-edged-sword-of-hsts-persistence-and-privacy) pour les détails.

Un sous-domaine peut manipuler les cookies : omettre l'option `includeSubDomains` permet donc de nombreuses attaques sur les cookies que HSTS empêcherait en exigeant un certificat valide pour le sous-domaine. Mettre l'indicateur `secure` sur tous les cookies en bloque aussi une partie, mais pas toutes.

## Prise en charge par les navigateurs

Depuis septembre 2019, HSTS est pris en charge par [tous les navigateurs modernes](https://caniuse.com/#feat=stricttransportsecurity), à la seule exception notable d'Opera Mini.

## Références

- [Chromium Projects/HSTS](https://www.chromium.org/hsts/)
- [OWASP TLS Protection Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Transport_Layer_Security_Cheat_Sheet.html)
- [sslstrip](https://github.com/moxie0/sslstrip)
- [AppSecTutorial Series - Episode 4](https://www.youtube.com/watch?v=zEV3HOuM_Vw)
- [Nmap NSE script to detect HSTS configuration](https://github.com/icarot/NSE_scripts/blob/master/http-hsts-verify.nse)

---

- Source : [OWASP Cheat Sheet Series, HTTP Strict Transport Security](https://cheatsheetseries.owasp.org/cheatsheets/HTTP_Strict_Transport_Security_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

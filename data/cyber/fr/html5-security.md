# Sécurité HTML5

## Introduction

Cette fiche explique comment utiliser HTML 5 de façon sûre.

## API de communication

### Web Messaging

Le Web Messaging (ou Cross Domain Messaging) permet à des documents d'origines différentes d'échanger des messages, de façon en général plus sûre que les anciennes astuces. Quelques recommandations restent valables :

- En envoyant un message, indiquez explicitement l'origine attendue comme second argument de `postMessage` plutôt que `*`, pour ne pas l'envoyer à une origine inconnue si celle de la fenêtre cible a changé, par une redirection ou autrement.
- La page qui reçoit doit **toujours** :
    - Vérifier l'attribut `origin` de l'expéditeur, pour s'assurer que les données viennent de l'endroit attendu.
    - Valider l'attribut `data` de l'événement, pour s'assurer qu'il a le format voulu.
- Ne supposez pas que vous contrôlez l'attribut `data`. Une seule faille [Cross Site Scripting](cross-site-scripting-prevention.md) dans la page émettrice permet à un attaquant d'envoyer des messages de n'importe quel format.
- Les deux pages ne doivent interpréter les messages que comme des **données**. Ne les évaluez jamais comme du code (avec `eval()`) et ne les insérez pas dans le DOM (avec `innerHTML`), cela créerait une XSS DOM. Voir la fiche [DOM based XSS Prevention Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/DOM_based_XSS_Prevention_Cheat_Sheet.html).
- Pour affecter la donnée à un élément, au lieu d'une méthode dangereuse comme `element.innerHTML=data;`, utilisez la méthode sûre : `element.textContent=data;`
- Comparez l'origine exactement aux noms de domaine complets attendus. Le code `if(message.origin.indexOf(".owasp.org")!=-1) { /* ... */ }` est très peu sûr et ne fait pas ce qu'on attend, car `owasp.org.attacker.com` correspondra.
- Si vous devez intégrer du contenu externe ou des gadgets non fiables et autoriser des scripts contrôlés par l'utilisateur (ce qui est fortement déconseillé), voir la partie sur les [cadres en bac à sable](html5-security.md#sandboxed-frames).

### Partage de ressources entre origines (CORS)

- Validez les URL passées à `XMLHttpRequest.open`. Les navigateurs actuels permettent qu'elles visent un autre domaine, ce qui peut mener à une injection de code à distance. Faites très attention aux URL absolues.
- Les URL qui répondent avec `Access-Control-Allow-Origin: *` ne doivent contenir aucun contenu sensible ni aucune information utile à un attaquant. N'utilisez l'en-tête `Access-Control-Allow-Origin` que sur les URL qui doivent être accessibles depuis un autre domaine, pas sur le domaine entier.
- N'autorisez que des domaines choisis et de confiance dans l'en-tête `Access-Control-Allow-Origin`. Préférez autoriser des domaines précis plutôt que d'en bloquer ou de tous les autoriser (n'utilisez pas le joker `*` et ne renvoyez pas l'en-tête `Origin` sans le vérifier).
- CORS n'empêche pas les données demandées d'aller à un endroit non autorisé. Le serveur doit toujours appliquer la prévention habituelle des [CSRF](cross-site-request-forgery-prevention.md).
- Le [Fetch Standard](https://fetch.spec.whatwg.org/#http-cors-protocol) recommande une requête préalable avec la méthode `OPTIONS`, mais certaines implémentations ne la font pas : les requêtes « ordinaires » (`GET` et `POST`) doivent donc faire tous les contrôles d'accès nécessaires.
- Rejetez les requêtes reçues en HTTP simple avec une origine HTTPS, pour éviter les problèmes de contenu mixte.
- Ne vous fiez pas au seul en-tête Origin pour le contrôle d'accès. Le navigateur l'envoie toujours dans les requêtes CORS, mais il peut être falsifié hors du navigateur. Protégez les données sensibles par des protocoles au niveau de l'application.

### WebSockets

- Voir la fiche [WebSocket Security Cheat Sheet](websocket-security.md) pour les protections propres aux WebSockets.

### Server-Sent Events

- Validez les URL passées au constructeur `EventSource`, même si seules celles de la même origine sont permises.
- Comme indiqué plus haut, traitez les messages (`event.data`) comme des données et n'évaluez jamais leur contenu comme du HTML ou du script.
- Vérifiez toujours l'origine du message (`event.origin`) pour vous assurer qu'il vient d'un domaine de confiance. Utilisez une liste d'autorisation.

## API de stockage

### Stockage local

- Aussi appelé stockage hors ligne ou Web Storage. Le mécanisme varie d'un navigateur à l'autre. Toute authentification de votre application peut donc être contournée par un utilisateur qui a des droits locaux sur la machine. Évitez d'y stocker des informations sensibles dont l'accès suppose une authentification.
- Vu les garanties de sécurité du navigateur, le stockage local convient quand l'accès aux données ne suppose ni authentification ni autorisation.
- Utilisez sessionStorage plutôt que localStorage si la persistance est inutile. L'objet sessionStorage n'est accessible qu'à cette fenêtre ou cet onglet, jusqu'à sa fermeture.
- Une seule faille [Cross Site Scripting](https://owasp.org/www-community/attacks/xss/) permet de voler toutes les données de ces objets : là encore, n'y stockez rien de sensible.
- Une seule faille [Cross Site Scripting](https://owasp.org/www-community/attacks/xss/) permet aussi d'y placer des données malveillantes : ne considérez pas leur contenu comme fiable.
- Surveillez les appels à « localStorage.getItem » et « setItem » dans une page HTML5. Ils aident à repérer quand un développeur place des informations sensibles dans le stockage local, un risque grave si l'on suppose à tort que l'accès est authentifié ou autorisé.
- Ne stockez pas d'identifiant de session dans le stockage local, car JavaScript y a toujours accès. Un cookie réduit ce risque avec l'indicateur `httpOnly`.
- On ne peut pas limiter la visibilité d'un objet à un chemin, comme avec l'attribut path d'un cookie : chaque objet est partagé dans toute l'origine et protégé par la politique de même origine. Évitez d'héberger plusieurs applications sur la même origine, car elles partageraient le même localStorage ; utilisez des sous-domaines différents.

### Bases de données côté client

- Web SQL Database a été abandonné par le W3C en 2010 et **retiré de tous les grands navigateurs** : Chromium a cessé de le prendre en charge en version 119 (octobre 2023), et Safari et Firefox ne l'ont jamais proposé aux origines tierces. N'utilisez pas Web SQL. Si vous avez vraiment besoin de SQL dans le navigateur, préférez un moteur embarqué comme la [version WebAssembly officielle de SQLite (`sqlite-wasm`)](https://sqlite.org/wasm/doc/trunk/about.md), avec IndexedDB ou l'Origin Private File System (OPFS) pour la persistance.
- Le standard actuel du stockage structuré côté client est **[IndexedDB](https://developer.mozilla.org/en-US/docs/Web/API/IndexedDB_API)**, une base clé-valeur transactionnelle, recommandée par le W3C depuis 2015 et prise en charge par tous les navigateurs à jour.
- Le mécanisme de stockage varie selon le navigateur et le système. Un utilisateur (ou tout processus qui a ses droits, y compris un malware) qui peut lire le dossier du profil du navigateur peut lire ou modifier les données : ne supposez pas que ce stockage est confidentiel. N'y mettez pas de jetons de session, d'identifiants ou d'autres secrets, sauf chiffrés avec une clé qu'on ne peut pas récupérer dans le navigateur (par exemple dérivée d'une phrase de passe jamais enregistrée, ou protégée par une `CryptoKey` [Web Crypto](https://developer.mozilla.org/en-US/docs/Web/API/Web_Crypto_API) non extractible).
- Une seule vulnérabilité [Cross-Site Scripting](https://owasp.org/www-community/attacks/xss/) permet de lire ou d'écrire toutes les données d'IndexedDB : à la lecture, traitez-les comme une entrée non fiable.
- Appliquez aux données d'IndexedDB la même validation et le même encodage en sortie qu'aux données venant du réseau.

## Géolocalisation

- L'[API de géolocalisation](https://www.w3.org/TR/2021/WD-geolocation-20211124/#security) oblige le navigateur à demander la permission avant de calculer la position. La façon de mémoriser ce choix varie. Certains navigateurs demandent de revenir sur la page pour retirer l'autorisation : par respect de la vie privée, attendez une action de l'utilisateur avant d'appeler `getCurrentPosition` ou `watchPosition`.

## Web Workers

- Un Web Worker peut utiliser l'objet `XMLHttpRequest` pour des requêtes vers le même domaine ou d'autres origines. Voir la partie de cette fiche sur la sécurité de CORS.
- Un Web Worker n'a pas accès au DOM de la page appelante, mais un worker malveillant peut saturer le processeur jusqu'au déni de service, ou abuser de CORS. Vérifiez que le code de tous les scripts de Web Workers est sain. N'en créez pas à partir d'une entrée utilisateur.
- Validez les messages échangés avec un Web Worker. N'échangez pas d'extraits de JavaScript à évaluer, par exemple avec `eval()`, cela pourrait introduire une [XSS DOM](https://cheatsheetseries.owasp.org/cheatsheets/DOM_based_XSS_Prevention_Cheat_Sheet.html).

## Tabnabbing

L'attaque est décrite en détail dans cet [article](https://owasp.org/www-community/attacks/Reverse_Tabnabbing).

En résumé, une page nouvellement ouverte peut agir sur le contenu ou l'adresse de la page parente, par le lien de retour qu'expose l'objet JavaScript **opener**.

Cela concerne un lien HTML ou la fonction JavaScript `window.open` avec l'attribut `target` et une [cible de chargement](https://www.w3schools.com/tags/att_a_target.asp) qui ne remplace pas la page actuelle, et laisse donc celle-ci accessible.

Pour l'éviter, plusieurs actions sont possibles :

Couper le lien de retour entre la page parente et la page enfant :

- Pour les liens HTML :
    - Ajoutez l'attribut `rel="noopener"` à la balise du lien. Il coupe le lien de retour mais, selon le navigateur, laisse l'information de referrer dans la requête vers la page enfant.
    - Pour retirer aussi le referrer, utilisez : `rel="noopener noreferrer"`.
- Pour la fonction JavaScript `window.open`, ajoutez les valeurs `noopener,noreferrer` au paramètre [windowFeatures](https://developer.mozilla.org/en-US/docs/Web/API/Window/open) de `window.open`.

Comme le comportement varie selon les navigateurs, utilisez soit un lien HTML, soit JavaScript pour ouvrir une fenêtre ou un onglet, avec cette configuration pour une compatibilité maximale :

- Pour les [liens HTML](https://www.scaler.com/topics/html/html-links/), ajoutez l'attribut `rel="noopener noreferrer"` à chaque lien.
- En JavaScript, utilisez cette fonction pour ouvrir une fenêtre ou un onglet :

``` javascript
function openPopup(url, name, windowFeatures){
  //Open the popup and set the opener and referrer policy instruction
  var newWindow = window.open(url, name, 'noopener,noreferrer,' + windowFeatures);
  //Reset the opener link
  newWindow.opener = null;
}
```

- Ajoutez l'en-tête `Referrer-Policy: no-referrer` à toutes les réponses HTTP de l'application ([informations sur l'en-tête Referrer-Policy](https://owasp.org/www-project-secure-headers/)). Ainsi, aucune information de referrer n'accompagne les requêtes de la page.

Tableau de compatibilité :

- [noopener](https://caniuse.com/#search=noopener)
- [noreferrer](https://caniuse.com/#search=noreferrer)
- [referrer-policy](https://caniuse.com/#feat=referrer-policy)

## Cadres en bac à sable

- Utilisez l'attribut `sandbox` d'un `iframe` pour du contenu non fiable.
- L'attribut `sandbox` d'un `iframe` restreint le contenu de cet `iframe`. Quand `sandbox` est présent :
    1. Tout le contenu est traité comme venant d'une origine unique.
    2. Tous les formulaires et scripts sont désactivés.
    3. Aucun lien ne peut viser un autre contexte de navigation.
    4. Tout ce qui se déclenche automatiquement est bloqué.
    5. Tous les plugins sont désactivés.

La valeur de l'attribut `sandbox` permet un [contrôle fin](https://html.spec.whatwg.org/multipage/iframe-embed-object.html#attr-iframe-sandbox) des capacités de l'`iframe`.

- Les anciens navigateurs qui ne gèrent pas cette fonction ignorent l'attribut. Utilisez-le comme couche supplémentaire, ou vérifiez que le navigateur le prend en charge et n'affichez le contenu non fiable que dans ce cas.
- En plus de cet attribut, utilisez l'en-tête `X-Frame-Options`, avec les valeurs `deny` et `same-origin`, contre le clickjacking et l'encadrement non voulu. D'autres solutions, comme le framebusting `if(window!==window.top) { window.top.location=location;}`, sont déconseillées.

## Champs d'identifiants et de données personnelles

- Empêchez le navigateur de mettre en cache les valeurs saisies.

> Imaginez qu'on consulte son compte bancaire depuis un ordinateur public. Même après la déconnexion, la personne suivante pourrait se connecter grâce au remplissage automatique du navigateur. Pour l'éviter, on demande aux champs de ne proposer aucune aide.

```html
<input type="text" spellcheck="false" autocomplete="off" autocorrect="off" autocapitalize="off"></input>
```

Les zones de texte et champs contenant des données personnelles (nom, e-mail, adresse, téléphone) ou des identifiants (nom d'utilisateur, mot de passe) ne doivent pas être enregistrés par le navigateur. Utilisez ces attributs HTML5 :

- `spellcheck="false"`
- `autocomplete="off"`
- `autocorrect="off"`
- `autocapitalize="off"`

## Applications hors ligne

- L'Application Cache d'HTML5 (`<html manifest="...">` et fichiers `.appcache`) a été **retiré de tous les grands navigateurs** (Firefox 85, Chrome 93). Ne l'utilisez pas dans une nouvelle application, et migrez ce qui reste vers les **Service Workers** avec la [Cache API](https://developer.mozilla.org/en-US/docs/Web/API/Cache).
- Un Service Worker tourne sur un fil séparé, programmable, et intercepte les requêtes réseau de son périmètre. Comme il peut servir discrètement des réponses en cache, son impact sur la sécurité est important :
    - N'enregistrez que des Service Workers de votre propre origine et **ne servez leur script qu'en HTTPS**, avec un nom de fichier qui invalide le cache (par exemple `sw.<hash>.js`).
    - Vérifiez que le périmètre du Service Worker est limité (option `scope` ou en-tête de réponse `Service-Worker-Allowed`), pour qu'un worker compromis ne puisse pas intercepter d'autres chemins.
    - Un Service Worker malveillant ou compromis peut intercepter *toutes* les requêtes de son périmètre jusqu'à sa désinscription ou l'expiration du cache : prévoyez un arrêt d'urgence documenté (par exemple une désinscription livrable dans un correctif).
    - Ne mettez pas en cache les réponses contenant des données sensibles. Envoyez `Cache-Control: no-store` sur ces réponses pour que la Cache API ne les conserve pas.

## Risques des améliorations progressives et des modes dégradés

- La bonne pratique est de détecter ce que le navigateur prend en charge et de n'ajouter des substituts que pour ce qui manque. Ne vous repliez pas sur des plugins obsolètes : Adobe Flash Player est en fin de vie depuis le 31 décembre 2020 et retiré de tous les navigateurs ; les applets Java, Silverlight et ActiveX ne sont plus pris en charge non plus. Le HTML5 natif (`<video>`, `<audio>`, `<canvas>`, WebAssembly) couvre ces anciens usages.

## En-têtes HTTP pour renforcer la sécurité

Le projet [OWASP Secure Headers](https://owasp.org/www-project-secure-headers/) donne la liste des en-têtes de sécurité HTTP qui activent les défenses du navigateur.

---

- Source : [OWASP Cheat Sheet Series, HTML5 Security](https://cheatsheetseries.owasp.org/cheatsheets/HTML5_Security_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

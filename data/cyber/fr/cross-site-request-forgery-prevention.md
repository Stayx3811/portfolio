# Prévention des CSRF

## Introduction

Une attaque [Cross-Site Request Forgery (CSRF)](https://owasp.org/www-community/attacks/csrf) survient quand un site, un e-mail, un blog, un message ou un programme malveillant pousse le navigateur d'un utilisateur authentifié à faire une action non voulue sur un site de confiance. Si l'utilisateur est connecté, un site non protégé ne peut pas distinguer une requête légitime d'une requête falsifiée.

Le navigateur joint automatiquement tous les cookies à ses requêtes, y compris ceux de session. L'attaque marche donc sauf si le site vérifie réellement l'identité et l'autorité du demandeur. En pratique, une CSRF fait exécuter au système visé des fonctions choisies par l'attaquant, par le navigateur de la victime et à son insu (en général jusqu'à ce que les actions soient faites).

Une CSRF ne peut toutefois exploiter que les possibilités de l'application et les privilèges de l'utilisateur. Selon ceux-ci, l'attaquant peut transférer des fonds, changer un mot de passe, faire un achat non autorisé, élever les privilèges d'un compte ou faire toute action permise à l'utilisateur.

En bref, voici les principes à suivre contre les CSRF :

**IMPORTANT : une faille XSS peut contourner toutes les protections CSRF !** Les jetons CSRF restent toutefois essentiels pour les applications qui s'appuient sur des cookies pour l'authentification. Tenez compte du client et de la méthode d'authentification pour choisir la meilleure protection.

- **La fiche [XSS Prevention Cheat Sheet](cross-site-scripting-prevention.md) de l'OWASP explique en détail comment éviter les XSS.**
- **Vérifiez d'abord si votre framework a une [protection CSRF intégrée](#built-in-or-existing-csrf-implementations), et utilisez-la**
- **Sinon, ajoutez des [jetons CSRF](#token-based-mitigation) à toutes les requêtes qui modifient l'état du site, et validez-les côté serveur.**
- **Si votre logiciel ne vise que des navigateurs modernes, vous pouvez vous appuyer sur les [en-têtes Fetch Metadata](#fetch-metadata-headers), avec les solutions de repli décrites plus bas, pour bloquer les requêtes intersites qui modifient l'état.**
- **Un logiciel avec état doit utiliser le [modèle du jeton synchronisé](#synchronizer-token-pattern)**
- **Un logiciel sans état doit utiliser les [cookies à double envoi](#alternative-using-a-double-submit-cookie-pattern)**
- **Si un site piloté par API ne peut pas utiliser de balises `<form>`, envisagez des [en-têtes de requête personnalisés](#employing-custom-request-headers-for-ajaxapi)**
- **Mettez en place au moins une mesure de la partie [défense en profondeur](#defense-in-depth-techniques)**
- **L'[attribut SameSite](#samesite-cookie-attribute) peut servir pour les cookies de session**, mais ne définissez PAS le cookie pour un domaine précis : tous ses sous-domaines le partageraient, ce qui crée une vulnérabilité, surtout si un sous-domaine a un CNAME vers un domaine que vous ne contrôlez pas.
- **Envisagez une [protection par action de l'utilisateur](#user-interaction-based-csrf-defense) pour les opérations très sensibles**
- **Envisagez de [vérifier l'origine par les en-têtes standard](#using-standard-headers-to-verify-origin)**
- **N'utilisez pas de requêtes GET pour des opérations qui modifient l'état.**
- **Si vous le faites malgré tout, protégez ces ressources des CSRF**

### Protections CSRF intégrées ou existantes

Avant de développer vos propres jetons ou une solution Fetch Metadata, vérifiez si votre framework ou votre plateforme en propose déjà une. Les défenses intégrées sont en général préférables : leurs auteurs les maintiennent et le risque d'erreur subtile est plus faible. Par exemple :

- .NET a une [protection intégrée](https://docs.microsoft.com/en-us/aspnet/core/security/anti-request-forgery?view=aspnetcore-2.1) qui ajoute des jetons aux ressources exposées aux CSRF. Vous restez responsable de sa bonne configuration (gestion des clés et des jetons).
- Depuis la [version 1.25](https://pkg.go.dev/net/http@go1.25), les développeurs Go disposent du type [CrossOriginProtection](https://pkg.go.dev/net/http@go1.25#CrossOriginProtection), intégré à la bibliothèque standard. Il met en œuvre une défense CSRF fondée sur Fetch Metadata (avec validation de Sec-Fetch-Site et des en-têtes associés).

## Protection par jetons

Le [modèle du jeton synchronisé](#synchronizer-token-pattern) est l'une des méthodes les plus répandues et les plus conseillées contre les CSRF.

### Modèle du jeton synchronisé

Les jetons CSRF doivent être générés côté serveur, une seule fois par session ou par requête. Un jeton par requête est plus sûr qu'un jeton par session, car un jeton volé n'est exploitable que très peu de temps, mais il peut gêner l'utilisation.

Par exemple, le bouton « Précédent » du navigateur peut mal fonctionner, car la page précédente peut contenir un jeton périmé. Agir sur cette page provoque alors un faux positif CSRF côté serveur. Avec un jeton par session, la valeur est générée une fois, stockée en session et utilisée pour toutes les requêtes jusqu'à l'expiration.

À chaque requête, le serveur doit vérifier que le jeton existe, qu'il est valide et qu'il correspond à celui de la session. Sinon, il rejette la requête. Pensez aussi à journaliser l'événement comme une possible attaque CSRF en cours.

Un jeton CSRF doit être :

- Unique par session utilisateur.
- Secret
- Imprévisible (grande valeur aléatoire générée par une [méthode sûre](https://cheatsheetseries.owasp.org/cheatsheets/Cryptographic_Storage_Cheat_Sheet.html#rule---use-cryptographically-secure-pseudo-random-number-generators-csprng)).

Les jetons empêchent les CSRF parce que, sans eux, un attaquant ne peut pas créer de requête valide.

#### Transmettre les jetons CSRF dans le modèle synchronisé

Le jeton peut être envoyé au client dans la réponse (HTML ou JSON), puis revenir au serveur dans un champ caché de formulaire, ou par une requête AJAX dans un en-tête personnalisé ou du JSON. Dans ce modèle, il ne doit pas passer par un cookie. Il ne doit pas non plus fuiter dans les journaux du serveur ou dans l'URL. Une requête GET peut le laisser fuiter à plusieurs endroits : historique du navigateur, journaux, outils réseau qui enregistrent la première ligne d'une requête HTTP, en-tête Referer si le site pointe vers un site externe.

Par exemple :

```html
<form action="/transfer.do" method="post">
<input type="hidden" name="CSRFToken" value="OWY4NmQwODE4ODRjN2Q2NTlhMmZlYWEwYzU1YWQwMTVhM2JmNGYxYjJiMGI4MjJjZDE1ZDZMGYwMGEwOA==">
[...]
</form>
```

Comme les requêtes à en-têtes personnalisés sont automatiquement soumises à la politique de même origine, il est plus sûr de placer le jeton dans un en-tête par JavaScript que dans un champ caché de formulaire.

### AUTRE SOLUTION : le cookie à double envoi

Si conserver l'état du jeton côté serveur pose problème, vous pouvez utiliser le cookie à double envoi (Double Submit Cookie). C'est facile à mettre en place et sans état. Il en existe plusieurs variantes, dont la plus courante est la version _naïve_.

#### Cookie à double envoi signé (RECOMMANDÉ)

La variante la plus sûre est le _cookie à double envoi signé_, qui lie explicitement le jeton à la session authentifiée (à son identifiant, par exemple). Signer le jeton sans le lier à la session protège très peu et reste vulnérable à l'injection de cookies. Liez toujours le jeton à une donnée propre à la session.

Si le jeton contient des informations sensibles (identifiant de session, revendications), utilisez toujours un HMAC avec une clé secrète côté serveur. Cela empêche de falsifier le jeton et en garantit l'intégrité. Préférez toujours un HMAC à un simple hachage, car il résiste à diverses attaques cryptographiques. Si le contenu du jeton doit rester confidentiel, utilisez plutôt un chiffrement authentifié.

##### Utiliser des jetons CSRF HMAC

Pour générer des jetons CSRF HMAC (liés à la session), le système doit avoir :

- **Une valeur liée à la session, qui change à chaque connexion**. Elle ne doit être valide que pendant la session authentifiée. Évitez les valeurs fixes comme l'e-mail ou l'identifiant de l'utilisateur, qui ne sont pas sûres ([1](https://stackoverflow.com/a/8656417) | [2](https://stackoverflow.com/a/30539335) | [3](https://security.stackexchange.com/a/22936)). Renouveler le jeton trop souvent, par exemple à chaque requête, est une erreur : on croit gagner beaucoup en sécurité, mais on dégrade surtout l'expérience utilisateur ([1](https://security.stackexchange.com/a/22936)). Vous pouvez choisir une ou plusieurs de ces valeurs :
    - L'identifiant de session côté serveur (par exemple [PHP](https://www.php.net/manual/en/function.session-start.php) ou [ASP.NET](<https://learn.microsoft.com/en-us/previous-versions/aspnet/ms178581(v=vs.100)>)). Il ne doit jamais quitter le serveur ni figurer en clair dans le jeton CSRF.
    - Une valeur aléatoire (un UUID, par exemple) dans un JWT, renouvelée à chaque création de JWT.
- **Une clé cryptographique secrète**, à ne pas confondre avec la valeur aléatoire de la version naïve. Elle sert à générer le HMAC. Dans l'idéal, stockez-la comme expliqué dans la [fiche sur le stockage cryptographique](https://cheatsheetseries.owasp.org/cheatsheets/Cryptographic_Storage_Cheat_Sheet.html#key-storage).
- **Une valeur aléatoire contre les collisions**. Générez une valeur aléatoire (de préférence cryptographique), pour que deux appels dans la même seconde ne donnent pas la même empreinte ([1](https://github.com/data-govt-nz/ckanext-security/issues/23#issuecomment-479752531)).

**Faut-il mettre un horodatage dans le jeton CSRF pour qu'il expire ?**

Beaucoup pensent à tort qu'il faut un horodatage pour fixer l'expiration du jeton. Un jeton CSRF n'est pas un jeton d'accès : il sert à vérifier l'authenticité des requêtes pendant une session, à partir de celle-ci. Une nouvelle session doit générer un nouveau jeton ([1](https://stackoverflow.com/a/30539335)).

##### Pseudo-code des jetons CSRF HMAC

Exemple en pseudo-code des étapes ci-dessus :

```code
// Gather the values
secret = getSecretSecurely("CSRF_SECRET") // HMAC secret key
sessionID = session.sessionID // Current authenticated user session
randomValue = cryptographic.randomValue(64) // Cryptographic random value

// Create the CSRF Token
message = sessionID.length + "!" + sessionID + "!" + randomValue.length + "!" + randomValue.toHex() // HMAC message payload
hmac = hmac("SHA256", secret, message) // Generate the HMAC hash
// Add the `randomValue` to the HMAC hash to create the final CSRF token.
// Avoid using the `message` because it contains the sessionID in plain text,
// which the server already stores separately.
csrfToken = hmac.toHex() + "." + randomValue.toHex()

// Store the CSRF Token in a cookie
response.setCookie("csrf_token=" + csrfToken + "; Secure") // Set Cookie without HttpOnly flag
```

Exemple en pseudo-code de la validation du jeton renvoyé par le client :

```code
// Get the CSRF token from the request
csrfToken = request.getParameter("csrf_token") // From header or form field (NOT cookie)

// Split the token to get the randomValue
const tokenParts = csrfToken.split(".");
const hmacFromRequest = tokenParts[0];
const randomValue = tokenParts[1];

// Recreate the HMAC with the current session and the randomValue from the request
secret = getSecretSecurely("CSRF_SECRET") // HMAC secret key
sessionID = session.sessionID // Current authenticated user session
message = sessionID.length + "!" + sessionID + "!" + randomValue.length + "!" + randomValue

// Generate the expected HMAC
expectedHmac = hmac("SHA256", secret, message)

// Compare the HMAC from the request with the expected HMAC
if (!constantTimeEquals(hmacFromRequest, expectedHmac)) {
    // HMAC validation failed, reject the request
    response.sendError(403, "Invalid CSRF token")
    logError("Invalid CSRF token", hmacFromRequest, expectedHmac)
    return
}

// CSRF validation passed, continue processing the request
// ...
```

Note : utilisez la fonction `constantTimeEquals` pour comparer les HMAC, contre les attaques temporelles. Elle compare deux chaînes en temps constant, quel que soit le nombre de caractères identiques.

### Cookie à double envoi naïf (DÉCONSEILLÉ)

> [!WARNING]
> Ce modèle se contourne si l'attaquant peut écrire des cookies sur le domaine visé (par un sous-domaine vulnérable, une prise de contrôle DNS ou une injection de cookie en HTTP simple sur un cookie sans `__Host-`). Pour du nouveau code, utilisez le [cookie à double envoi signé](#signed-double-submit-cookie-recommended) décrit plus haut. Le modèle naïf n'est documenté qu'à titre de référence.

Le _cookie à double envoi naïf_ passe bien à l'échelle et est facile à mettre en place : une valeur aléatoire cryptographiquement forte sert à la fois de cookie et de paramètre de requête (même avant l'authentification). Le serveur vérifie que les deux correspondent.

Le site doit exiger que chaque transaction contienne cette valeur dans un **en-tête personnalisé ou un paramètre de formulaire UNIQUEMENT. La vérifier dans le cookie N'EST PAS SÛR**.

**Pourquoi ?** Le navigateur envoie automatiquement les cookies sur les requêtes intersites, et un attaquant peut le provoquer. La sécurité demande un envoi _explicite_ par le client (en-tête ou paramètre), qui prouve l'intention de l'utilisateur.

Si la valeur correspond, le serveur accepte la requête comme légitime ; sinon, il la rejette.

Comme un attaquant ne peut pas lire la valeur du cookie pendant une requête intersite, il ne peut pas fournir la valeur correspondante dans un champ caché, un paramètre ou un en-tête.

Cette méthode simple reste vulnérable à l'injection de cookies, surtout quand l'attaquant contrôle un sous-domaine ou un réseau qui lui permet de poser ou d'écraser des cookies. Par exemple, un sous-domaine contrôlé par l'attaquant (après une prise de contrôle DNS) peut injecter un cookie correspondant et donc falsifier un jeton valide. [Cette ressource](https://owasp.org/www-chapter-london/assets/slides/David_Johansson-Double_Defeat_of_Double-Submit_Cookie.pdf) détaille ces vulnérabilités. Préférez donc toujours le _cookie à double envoi signé_, avec des jetons HMAC liés à la session.

## En-têtes Fetch Metadata

Les en-têtes Fetch Metadata donnent des informations sur le contexte d'une requête HTTP. Le serveur peut s'en servir, surtout de `Sec-Fetch-Site`, comme méthode légère et fiable pour bloquer les requêtes intersites évidentes. Voir la [spécification Fetch Metadata](https://www.w3.org/TR/fetch-metadata/).

Certains navigateurs anciens n'envoient pas les en-têtes `Sec-Fetch-*` : prévoir un repli sur la [vérification standard de l'origine](#using-standard-headers-to-verify-origin) **est donc obligatoire**. `Sec-Fetch-*` [est pris en charge](https://caniuse.com/mdn-http_headers_sec-fetch-site) par tous les grands navigateurs depuis mars 2023.

Les en-têtes Fetch Metadata sont :

- Sec-Fetch-Site : le signal principal contre les CSRF. Il indique la relation entre l'origine de l'initiateur et celle de la cible : `same-origin`, `same-site`, `cross-site` ou `none`.
- Sec-Fetch-Mode, Sec-Fetch-Dest, Sec-Fetch-User : des en-têtes supplémentaires sur le contexte (mode de la requête, type de destination, déclenchement par une navigation de l'utilisateur). Détails dans la [documentation MDN](https://developer.mozilla.org/en-US/docs/Glossary/Fetch_metadata_request_header).

Si l'un de ces en-têtes contient une valeur absente de la spécification, le serveur doit l'ignorer, pour rester compatible avec les évolutions futures.

### Simplicité

Contrairement aux [jetons synchronisés](#synchronizer-token-pattern) et aux [cookies à double envoi](#alternative-using-a-double-submit-cookie-pattern), qui demandent une coordination entre client et serveur et sont difficiles à bien mettre en place, les contrôles Fetch Metadata sont bien plus simples. Il suffit en général d'un peu de logique côté serveur (examiner Sec-Fetch-Site, et affiner éventuellement avec Sec-Fetch-Mode et Sec-Fetch-Dest), sans rien changer côté client. Cette simplicité les rend intéressants pour beaucoup d'applications.

### Compatibilité des navigateurs

Tous les navigateurs modernes les prennent en charge, sur ordinateur comme sur mobile (Chrome, Edge, Firefox, Safari 16.4+, et même les webviews iOS et Android), avec [plus de 98 % de couverture mondiale](https://caniuse.com/mdn-http_headers_sec-fetch-site). Voir le [tableau de compatibilité](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/Sec-Fetch-Site#browser_compatibility).

Pour les rares navigateurs anciens ou embarqués sans `Sec-Fetch-*`, un repli sur la [vérification standard de l'origine](#using-standard-headers-to-verify-origin) devrait suffire. Si c'est acceptable pour votre projet, invitez ces utilisateurs à mettre à jour leur navigateur, ancien et peut-être peu sûr.

### Traiter les en-têtes Fetch Metadata côté serveur

`Sec-Fetch-Site` est l'en-tête le plus utile contre les requêtes d'autres origines de type CSRF, et doit être le signal principal. Servez-vous des autres (`Sec-Fetch-Mode`, `Sec-Fetch-Dest`, `Sec-Fetch-User`) pour affiner la politique selon vos besoins (par exemple autoriser la navigation de premier niveau, ou certaines valeurs de Dest pour des points d'accès de ressources). **Politique (vue d'ensemble)**

1. Si `Sec-Fetch-Site` est présent

   1.1. Considérez cross-site comme non fiable pour les actions qui modifient l'état. Par défaut, rejetez les méthodes non sûres (POST / PUT / PATCH / DELETE) quand `Sec-Fetch-Site: cross-site`.

   ```JavaScript
   const SAFE_METHODS = new Set(['GET','HEAD','OPTIONS']);
   const site = req.get('Sec-Fetch-Site'); // e.g. 'cross-site','same-site','same-origin','none'

   if (site === 'cross-site' && !SAFE_METHODS.has(req.method)) {
     return false; // forbid this request
   }
   ```

   1.2 Si votre application utilise des [méthodes HTTP sûres](https://developer.mozilla.org/en-US/docs/Glossary/Safe/HTTP) (GET, HEAD ou OPTIONS) pour modifier l'état, votre politique doit le prévoir explicitement, par exemple en exigeant un contrôle Fetch Metadata pour ces points d'accès, avec une règle comme :

   ```JavaScript
   const SAFE_METHODS = new Set(['GET','HEAD','OPTIONS']);
   const SENSITIVE_ENDPOINTS = new Set([
     '/user/profile',
     '/account/details',
   ]);

   const site = req.get('Sec-Fetch-Site');
   const path = req.path;

   // Block if cross-site + unsafe method OR cross-site + sensitive endpoint
   if (site === 'cross-site' && (!SAFE_METHODS.has(req.method) || SENSITIVE_ENDPOINTS.has(path))) {
     return false; // forbid this request
   }
   ```

   1.3. Autorisez `same-origin`. N'autorisez `same-site` que si votre modèle de menace fait confiance aux sous-domaines voisins ; sinon, traitez `same-site` avec prudence (en demandant une validation supplémentaire, par exemple).

   ```JavaScript
   const trustSameSite = false; // set true only if you trust sibling subdomains

   if (site === 'same-origin') {
     return true;
   } else if (site === 'same-site') {
     // handle same-site separately so the subcondition is clearly scoped to same-site
     if (!trustSameSite && !SAFE_METHODS.has(req.method)) {
       return false; // treat same-site as untrusted for state-changing methods
     }
     return true;
   }
   ```

   1.4. Autorisez none pour la navigation de premier niveau lancée par l'utilisateur (favoris, URL tapées, envoi explicite d'un formulaire) quand c'est approprié.

2. Si les en-têtes `Sec-Fetch-*` sont absents, choisissez un repli selon le risque et la compatibilité : 2.1. Fermé par défaut (conseillé pour les points d'accès sensibles) : traitez l'absence comme inconnue et bloquez la requête. 2.2. Ouvert par défaut (priorité à la compatibilité) : repliez-vous sur la ([vérification standard de l'origine](#using-standard-headers-to-verify-origin), les jetons CSRF ou une validation supplémentaire).

3. Options supplémentaires

   3.1 Pour que d'autres sites puissent toujours pointer vers le vôtre, autorisez la navigation simple de premier niveau (HTTP GET).

   ```JavaScript
   if (req.get('Sec-Fetch-Mode') === 'navigate' &&
       req.method === 'GET' &&
       req.get('Sec-Fetch-Dest') !== 'object' &&
       req.get('Sec-Fetch-Dest') !== 'embed') {
     return true; // Allow this request
   }
   ```

   3.2 Autorisez explicitement les flux d'autres origines. Si certains points d'accès acceptent volontairement ces requêtes (API JSON en CORS, intégrations tierces, webhooks), exemptez-les de la règle Sec-Fetch globale et sécurisez-les par une bonne configuration CORS, une authentification et une journalisation.

### Prérequis

- L'application doit être servie par des URL de confiance. Les en-têtes Fetch Metadata ne sont envoyés qu'aux [URL potentiellement dignes de confiance](https://www.w3.org/TR/secure-contexts/#is-url-trustworthy), en pratique `https`, `wss`, `file` et `localhost` (dont `127.0.0.0/8` et `::1/128`). Voir la [spécification W3C Secure Contexts](https://www.w3.org/TR/secure-contexts/#is-origin-trustworthy).
- HTTPS doit être imposé dans toute l'application, pour que les en-têtes Fetch Metadata soient toujours présents. Activer [HTTP Strict Transport Security (HSTS)](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/Strict-Transport-Security) y contribue, en passant automatiquement toutes les requêtes HTTP en HTTPS.
- Les [méthodes HTTP sûres](https://developer.mozilla.org/en-US/docs/Glossary/Safe/HTTP) ne doivent pas servir à modifier l'état.

### Points d'attention

- Le pré-rendu, le préchargement et les autres [navigations spéculatives](https://developer.mozilla.org/en-US/docs/Web/Performance/Guides/Speculative_loading) peuvent envoyer des valeurs `Sec-Fetch-*` différentes de la navigation finale, et des flux lancés par le navigateur (comme [PaymentRequest](https://developer.mozilla.org/en-US/docs/Web/API/Payment_Request_API)) peuvent produire des requêtes sans en-têtes prévisibles. Ces comportements évoluent encore : la transmission des en-têtes n'est pas stable pour tous les types de navigation.
- Des intermédiaires (proxys, passerelles, répartiteurs de charge) peuvent retirer ou modifier les en-têtes `Origin` et `Sec-*`, par filtrage de confidentialité, optimisation réseau ou simple erreur de configuration, ce qui peut casser ces protections. C'est problématique, mais courant.

### Conseils de déploiement et de test

- Ajoutez un en-tête `Vary` adapté, pour que les caches gèrent bien la réponse. Par exemple, `Vary: Sec-Fetch-Site, Origin`. Voir la [spécification Fetch Metadata](https://w3c.github.io/webappsec-fetch-metadata/#vary).
    - L'en-tête `Vary` n'a aucun effet sur les défenses CSRF. C'est un en-tête de réponse, ajouté après la décision d'autoriser ou de refuser. Son rôle est opérationnel, pas défensif.
    - Si le serveur répond différemment selon les en-têtes HTTP (par exemple `Sec-Fetch-Site`, `Origin`), les caches doivent en tenir compte. Sinon, un CDN ou un proxy peut réutiliser une réponse produite pour un autre contexte, ce qui casse le comportement ou favorise l'empoisonnement de cache. L'en-tête `Vary` garantit que ces réponses restent séparées.
- Commencez en mode « journal seulement ». Enregistrez les requêtes qui seraient bloquées et cherchez les faux positifs avant d'appliquer la règle. C'est la façon la plus sûre de découvrir les flux légitimes à autoriser.
- Suivez la couverture des navigateurs. Notez lesquels envoient `Sec-Fetch-*` et lesquels non, et vérifiez que votre repli couvre les en-têtes absents. Appuyez-vous sur ces mesures pour décider quand durcir la politique.
- Documentez les exceptions. Tenez une liste explicite des points d'accès ouverts aux autres origines.

## Refuser les requêtes simples

Une balise `<form>` envoie une [requête « simple »](https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS#simple_requests), que le navigateur ne soumet pas à une vérification préalable (preflight). Ces requêtes créent un risque de CSRF, car le navigateur permet de les envoyer vers n'importe quelle origine. Si votre application utilise des balises `<form>`, il faut les protéger par une autre méthode de cette fiche, comme les jetons.

> **Réserve :**
Un bug du navigateur qui autoriserait des en-têtes personnalisés, ou n'imposerait pas la vérification préalable pour les types de contenu non simples, pourrait compromettre votre sécurité. C'est peu probable, mais tenez-en compte dans votre modèle de menace. Des jetons CSRF ajoutent une couche de défense et vous donnent plus de contrôle.

### Refuser les types de contenu simples

Pour être simple, une requête doit avoir l'un de ces types de contenu : `application/x-www-form-urlencoded`, `multipart/form-data` ou `text/plain`. Beaucoup d'applications modernes utilisent des API JSON, qui exigent donc CORS, mais acceptent parfois `text/plain`, vulnérable aux CSRF. Une protection simple est de refuser ces types de contenu sur le serveur ou l'API.

### En-têtes de requête personnalisés pour AJAX et les API

Le jeton synchronisé et le cookie à double envoi empêchent la falsification des formulaires, mais ils peuvent être délicats à mettre en place et gêner l'utilisation. Beaucoup d'applications modernes n'utilisent pas de balises `<form>`. Pour AJAX et les API, une défense simple et bien adaptée est l'**en-tête de requête personnalisé**. Aucun jeton n'est nécessaire.

Le client ajoute un en-tête personnalisé aux requêtes à protéger. N'importe quel couple clé et valeur convient, tant qu'il n'entre pas en conflit avec un en-tête existant.

```
X-CSRF-Token: RANDOM-TOKEN-VALUE
```

Beaucoup de frameworks utilisent des noms d'en-tête standard contre les CSRF :

- `X-CSRF-Token` : Ruby on Rails, Laravel, Django
- `X-XSRF-Token` : AngularJS
- `CSRF-Token` : Express.js (middleware csurf)
- `X-CSRFToken` : Django

N'importe quel nom convient, mais l'un de ces noms standard améliore la compatibilité avec les outils et les habitudes des développeurs.

L'API vérifie la présence de cet en-tête. S'il manque, le serveur rejette la requête comme une possible falsification. Cette approche a plusieurs avantages :

- aucun changement d'interface
- aucun état serveur pour suivre les jetons

Cette défense repose sur la vérification préalable CORS, qui envoie une requête `OPTIONS` pour vérifier la conformité avec le serveur de destination. Tous les navigateurs modernes soumettent les requêtes à en-têtes personnalisés à cette vérification. Quand l'API constate la présence de l'en-tête, elle sait donc que la requête a été vérifiée si elle vient d'un navigateur.

#### En-têtes personnalisés et CORS

Par défaut, les cookies ne sont pas envoyés sur les requêtes d'autres origines (CORS). Pour les activer sur une API, on règle `Access-Control-Allow-Credentials=true`. Le navigateur rejette toute réponse contenant `Access-Control-Allow-Origin=*` si les identifiants sont autorisés. Pour permettre CORS tout en se protégeant des CSRF, le serveur ne doit autoriser que quelques origines que vous contrôlez vraiment, avec l'en-tête `Access-Control-Allow-Origin`. Toute requête venant d'un domaine autorisé pourra définir des en-têtes personnalisés.

Par exemple, vous pouvez autoriser CORS avec cookies depuis `http://www.yoursite.com` et `http://mobile.yoursite.com`, de sorte que les seules réponses préalables possibles sont :

```
Access-Control-Allow-Origin=http://mobile.yoursite.com
Access-Control-Allow-Credentials=true
```

ou

```
Access-Control-Allow-Origin=http://www.yoursite.com
Access-Control-Allow-Credentials=true
```

Une configuration moins sûre autoriserait CORS depuis tous les sous-domaines avec une expression régulière. Si un attaquant peut [prendre le contrôle d'un sous-domaine](https://owasp.org/www-project-web-security-testing-guide/latest/4-Web_Application_Security_Testing/02-Configuration_and_Deployment_Management_Testing/10-Test_for_Subdomain_Takeover) (ce qui n'est pas rare avec les services cloud), cette configuration lui permettrait de contourner la politique de même origine et de falsifier une requête avec votre en-tête personnalisé.

## Se défendre des CSRF côté client (IMPORTANT)

La [CSRF côté client](https://soheilkhodayari.github.io/same-site-wiki/docs/attacks/csrf.html#client-side-csrf) est une variante récente : l'attaquant amène le JavaScript du client à envoyer une requête HTTP falsifiée vers un site vulnérable, en manipulant les entrées du programme. Elle vient d'un programme JavaScript qui utilise des entrées contrôlées par l'attaquant, comme l'URL, pour générer des requêtes HTTP asynchrones.

**Note :** ces variantes sont particulièrement importantes, car elles contournent certaines protections courantes, comme les [jetons](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html#token-based-mitigation) et les [cookies SameSite](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html#samesite-cookie-attribute). Par exemple, avec des [jetons synchronisés](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html#synchronizer-token-pattern) ou des [en-têtes personnalisés](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html#use-of-custom-request-headers), le programme JavaScript les joint lui-même aux requêtes asynchrones. Et le navigateur joint les cookies aux requêtes du même site lancées par JavaScript, ce qui contourne les [politiques SameSite](https://soheilkhodayari.github.io/same-site-wiki/docs/policies/overview.html).

**CSRF côté client ou classique :** dans le modèle classique, le composant le plus vulnérable est le programme serveur, qui ne peut pas savoir si la requête authentifiée a été faite **intentionnellement** (problème du « confused deputy »). Dans le modèle côté client, c'est le JavaScript : un attaquant peut lui faire générer des requêtes asynchrones arbitraires en manipulant le point d'accès ou ses paramètres. La cause est un défaut de validation des entrées, et le même problème réapparaît : le serveur ne peut toujours pas savoir si la requête était intentionnelle.

Pour en savoir plus sur les CSRF côté client, voir les parties 2 et 5 de cet [article scientifique](https://www.usenix.org/system/files/sec21-khodayari.pdf), le [chapitre CSRF](https://soheilkhodayari.github.io/same-site-wiki/docs/attacks/csrf.html) du [wiki SameSite](https://soheilkhodayari.github.io/same-site-wiki) et [ce billet](https://www.facebook.com/notes/facebook-bug-bounty/client-side-csrf/2056804174333798/) du [Meta Bug Bounty Program](https://www.facebook.com/whitehat).

### Exemple de CSRF côté client

Cet extrait montre un exemple simple de vulnérabilité CSRF côté client.

```html
<script type="text/javascript">
    const csrf_token = document.querySelector("meta[name='csrf-token']").getAttribute("content");

    const ajaxLoad = () => {
        // process the URL hash fragment
        const hashFragment = window.location.hash.slice(1);

        // hash fragment should be of the format: /^(get|post);(.*)$/
        // e.g., https://site.com/index/#post;/profile
        if (hashFragment.length > 0 && hashFragment.includes(';')) {
            const params = hashFragment.match(/^(get|post);(.*)$/);

            if (params && params.length) {
                const requestMethod = params[1];
                const requestEndpoint = params[3];

                fetch(requestEndpoint, {
                    method: requestMethod,
                    headers: {
                        'X-CSRF-Token': csrf_token,
                        // [...]
                    },
                    // [...]
                })
                .then(response => { /* [...] */ })
                .catch(error => console.error('Request failed:', error));
            }
        }
    };

    // trigger the async request on page load - better practice is to use event listeners
    window.addEventListener('DOMContentLoaded', ajaxLoad);
</script>
```

**Vulnérabilité :** au chargement de la page, le programme appelle la fonction `ajaxLoad()`, qui charge divers éléments. Elle lit le [fragment de l'URL](https://developer.mozilla.org/en-US/docs/Web/API/Location/hash) (ligne 4) et en tire deux informations (la méthode et le point d'accès) pour générer une requête HTTP asynchrone (lignes 11 à 13). La vulnérabilité se trouve aux lignes 15 à 22, où le programme utilise le fragment de l'URL pour obtenir le point d'accès (ligne 15) et la méthode. Un attaquant contrôle ces deux entrées : il peut choisir leur valeur et fabriquer une URL malveillante.

**Attaque :** en général, l'attaquant transmet une URL malveillante à la victime (par un e-mail ciblé, par exemple). Comme elle semble venir d'un site honnête et réputé, mais vulnérable, l'utilisateur clique souvent dessus. L'attaquant peut aussi créer une page qui abuse des API du navigateur (comme [`window.open()`](https://developer.mozilla.org/en-US/docs/Web/API/Window/open)) pour amener le JavaScript vulnérable de la page visée à envoyer la requête, ce qui ressemble beaucoup aux CSRF classiques.

Pour d'autres exemples, voir [ce billet](https://www.facebook.com/notes/facebook-bug-bounty/client-side-csrf/2056804174333798/) du [Meta Bug Bounty Program](https://www.facebook.com/whitehat) et cet [article](https://www.usenix.org/system/files/sec21-khodayari.pdf) d'USENIX Security.

### Se protéger des CSRF côté client

**Requêtes indépendantes :** on évite ces CSRF quand les requêtes asynchrones ne peuvent pas être générées à partir d'entrées contrôlables par l'attaquant, comme l'[URL](https://developer.mozilla.org/en-US/docs/Web/API/Window/location), le [nom de la fenêtre](https://developer.mozilla.org/en-US/docs/Web/API/Window/name), le [referrer du document](https://developer.mozilla.org/en-US/docs/Web/API/Document/referrer) ou les [postMessages](https://developer.mozilla.org/en-US/docs/Web/API/Window/postMessage), pour ne citer qu'elles.

**Validation des entrées :** isoler complètement les entrées des paramètres de requête n'est pas toujours possible. Il faut alors valider les entrées : contrôler strictement le format et les valeurs des paramètres, et décider s'ils ne peuvent servir qu'à des opérations sans effet sur l'état (par exemple n'autoriser que les requêtes GET et les points d'accès commençant par un préfixe défini).

**Données de requête prédéfinies :** on peut aussi conserver dans le code JavaScript une liste de requêtes prédéfinies et sûres (combinaisons de points d'accès, de méthodes et de paramètres qu'on peut rejouer sans danger). Un paramètre du fragment de l'URL indique ensuite quelle entrée de la liste utiliser.

## Techniques de défense en profondeur

### SameSite (attribut de cookie)

SameSite est un attribut de cookie (comme HTTPOnly, Secure, etc.) qui vise à limiter les CSRF. Il est défini dans la [RFC6265bis](https://tools.ietf.org/html/draft-ietf-httpbis-rfc6265bis-02#section-5.3.7). Il aide le navigateur à décider s'il envoie les cookies avec les requêtes intersites. Ses valeurs possibles sont `Lax`, `Strict` ou `None`.

Avec Strict, le navigateur n'envoie jamais le cookie au site visé depuis un autre site, même en suivant un lien normal. Par exemple, si un site comme GitHub utilisait Strict, un utilisateur connecté qui suivrait un lien vers un projet privé depuis un forum d'entreprise ou un e-mail n'y aurait pas accès, car GitHub ne recevrait pas de cookie de session. Un site bancaire n'a aucune raison de laisser d'autres sites pointer vers ses pages de transaction : Strict lui convient bien.

Pour garder la session ouverte quand l'utilisateur arrive d'un lien externe, la valeur par défaut Lax offre un bon équilibre entre sécurité et confort. Dans l'exemple de GitHub, le cookie serait envoyé en suivant un lien normal depuis un autre site, mais bloqué pour les méthodes exposées aux CSRF, comme POST. En mode Lax, seules sont permises les requêtes intersites qui sont des navigations de premier niveau avec une méthode HTTP [sûre](https://tools.ietf.org/html/rfc7231#section-4.2.1).

Pour les détails des valeurs de `SameSite`, voir cette [partie](https://tools.ietf.org/html/draft-ietf-httpbis-rfc6265bis-02#section-5.3.7.1) de la [rfc](https://tools.ietf.org/html/draft-ietf-httpbis-rfc6265bis-02).

Exemples de cookies avec cet attribut :

```text
Set-Cookie: JSESSIONID=xxxxx; SameSite=Strict
Set-Cookie: JSESSIONID=xxxxx; SameSite=Lax
```

Tous les navigateurs modernes, sur ordinateur et mobile, gèrent l'attribut `SameSite`. Les principales exceptions sont d'anciens navigateurs : Opera Mini (toutes versions), UC Browser pour Android et d'anciens navigateurs mobiles (iOS Safari < 13.2, Android Browser < 97). Pour suivre sa prise en charge, voir ce [service](https://caniuse.com/#feat=same-site-cookie-attribute). Chrome a fait de `SameSite=Lax` le comportement par défaut en 2020, suivi par Firefox et Edge. L'indicateur `Secure` est en outre obligatoire pour les cookies marqués `SameSite=None`.

#### Limites de SameSite

`SameSite` est utile en défense en profondeur, mais ne remplace pas une vraie défense CSRF dans la plupart des cas. Voici ses lacunes connues :

- **`Lax` ne bloque que les méthodes non sûres.** Par défaut, `Lax` envoie quand même le cookie pour les navigations de premier niveau avec une [méthode sûre](https://tools.ietf.org/html/rfc7231#section-4.2.1) (`GET`, `HEAD`, `OPTIONS`, `TRACE`). Si une opération qui modifie l'état est accessible en `GET`, `SameSite=Lax` ne l'arrêtera pas. C'est de loin la cause d'échec la plus fréquente des défenses fondées sur `SameSite`. Passez en revue chaque point d'accès `GET` et vérifiez qu'aucun ne modifie l'état du serveur.
- **`SameSite` porte sur le domaine enregistrable, pas sur l'origine.** Un cookie posé sur `app.example.com`, quelle que soit sa valeur `SameSite`, reste « same-site » quand la requête vient de `anything.example.com`. Si votre application partage un domaine avec du contenu que vous ne contrôlez pas entièrement (SaaS multilocataire, contenu d'utilisateurs sur des sous-domaines, anciens sous-domaines, produit racheté, services tiers), une vulnérabilité ou une personne malveillante sur l'un de ces hôtes peut émettre des requêtes que le navigateur considère comme same-site. Cela aggrave aussi les [prises de contrôle de sous-domaines](https://cheatsheetseries.owasp.org/cheatsheets/Subdomain_Takeover_Prevention_Cheat_Sheet.html) : un attaquant qui récupère un sous-domaine abandonné peut émettre des requêtes accompagnées de vos cookies protégés par `SameSite`.
- **Navigation de premier niveau et ouverture de fenêtres.** Un attaquant qui amène la victime à naviguer vers votre site ou à y ouvrir une fenêtre (par un pré-rendu, `window.open` ou un lien fabriqué) peut générer une requête considérée comme same-site. `SameSite=Strict` bloque la plupart de ces cas, mais casse les liens légitimes venant d'autres sites.
- **Tous les navigateurs ne sont pas couverts.** Les grands navigateurs actuels appliquent `SameSite=Lax` par défaut, mais sur un navigateur ancien, embarqué ou peu répandu, les cookies peuvent se comporter comme si `SameSite` n'était pas défini. Ne supposez pas que tout le trafic est protégé.
- **Les CSRF côté client ne sont pas concernées.** `SameSite` agit sur les requêtes intersites. Il ne protège pas des CSRF côté client (voir la partie _Se défendre des CSRF côté client_), où une entrée malveillante amène le JavaScript de votre propre application, de même origine, à émettre une requête qui modifie l'état.

##### Quand SameSite peut suffire seul

Dans quelques déploiements restreints, `SameSite` seul peut offrir une défense CSRF raisonnable, à condition que tous ces points soient vrais :

- L'application ne partage son domaine enregistrable avec aucun hôte, sous-domaine ou service que vous ne contrôlez pas entièrement.
- Aucun point d'accès `GET` (ou autre méthode sûre) ne modifie l'état. Toute modification demande `POST`, `PUT`, `PATCH` ou `DELETE`.
- Le cookie de session utilise `SameSite=Strict`, ou `SameSite=Lax` avec le préfixe `__Host-` et un audit strict de chaque gestionnaire `GET`.
- La vérification d'Origin ou de Referer (voir plus bas) est en place, en défense en profondeur, sur les points d'accès qui modifient l'état.
- Vous acceptez d'exclure les utilisateurs dont le navigateur n'applique pas `SameSite`, ou vous acceptez le risque restant pour eux.

Si l'un de ces points n'est pas rempli, traitez `SameSite` comme une couche de défense en profondeur, et combinez-le à un jeton CSRF ou à un double envoi au lieu de compter sur lui seul.

### Vérifier l'origine avec les en-têtes standard

Cette méthode a deux étapes, qui examinent toutes deux un en-tête de requête HTTP :

1. Déterminer l'origine d'où vient la requête (origine source), avec les en-têtes Origin ou Referer.
2. Déterminer l'origine vers laquelle va la requête (origine cible).

Le serveur vérifie que les deux correspondent. Si oui, il accepte la requête comme légitime (même origine) ; sinon, il la rejette (elle vient d'un autre domaine). Ces en-têtes sont fiables parce qu'on ne peut pas les modifier par programme : ils font partie des [en-têtes interdits](https://developer.mozilla.org/en-US/docs/Glossary/Forbidden_header_name), que seul le navigateur peut définir.

#### Identifier l'origine source (en-têtes Origin et Referer)

##### Vérifier l'en-tête Origin

Si l'en-tête Origin est présent, vérifiez que sa valeur correspond à l'origine cible. Contrairement au referer, il est présent dans les requêtes HTTP qui viennent d'une URL HTTPS.

##### Vérifier l'en-tête Referer si Origin est absent

Si l'en-tête Origin est absent, vérifiez que le nom d'hôte de l'en-tête Referer correspond à l'origine cible. Cette méthode sert aussi souvent pour les requêtes non authentifiées, par exemple celles faites avant l'ouverture d'une session, nécessaire pour suivre un jeton de synchronisation.

Dans les deux cas, la vérification doit être stricte. Par exemple, si votre site est `example.org`, vérifiez que `example.org.attacker.com` ne passe pas (comparez jusqu'au / qui suit l'origine, pour comparer l'origine entière).

Si aucun de ces en-têtes n'est présent, vous pouvez accepter ou bloquer la requête. Nous conseillons de la **bloquer**. Vous pouvez aussi journaliser ces cas, les observer, et ne commencer à bloquer qu'une fois en confiance.

#### Identifier l'origine cible

L'origine cible n'est pas toujours facile à déterminer. On ne peut pas toujours la lire (nom d'hôte et port `#`) dans l'URL de la requête, car le serveur d'application est souvent derrière un ou plusieurs proxys : l'URL d'origine peut différer de celle qu'il reçoit. Si les utilisateurs accèdent directement au serveur, utiliser l'origine de l'URL convient.

Derrière un proxy, plusieurs options existent.

- **Configurer l'application pour qu'elle connaisse son origine cible :** c'est votre application, vous pouvez donc inscrire cette valeur dans la configuration du serveur. C'est le plus sûr, car la valeur, définie côté serveur, est de confiance. Mais c'est peut-être difficile à maintenir si l'application est déployée à plusieurs endroits (développement, test, recette, production, plusieurs instances). Si une configuration centrale peut fournir la valeur à chaque instance, tant mieux ! (**Note :** cette configuration centrale doit être bien protégée, car une grande partie de votre défense CSRF en dépend.)
- **Utiliser la valeur de l'en-tête Host :** pour que l'application trouve elle-même son origine cible sans configuration par instance, nous conseillons la famille des en-têtes Host. L'en-tête Host contient en principe l'origine cible. Mais derrière un proxy, il est sans doute remplacé par l'origine de l'URL située derrière le proxy, différente de l'URL d'origine. Il ne correspondra alors pas à l'origine source des en-têtes Origin ou Referer.
- **Utiliser la valeur de l'en-tête X-Forwarded-Host :** pour éviter que le proxy ne modifie l'en-tête Host, un autre en-tête, X-Forwarded-Host, conserve la valeur d'origine reçue par le proxy. La plupart des proxys la transmettent. C'est donc probablement l'origine cible à comparer à l'origine source d'Origin ou de Referer.

Cette méthode fonctionne quand les en-têtes origin ou referrer sont présents. C'est le cas la **plupart** du temps, avec quelques exceptions (souvent légitimes, pour protéger la vie privée ou s'adapter aux navigateurs).

**Cas où X-Forward-Host n'est pas utilisé :**

- Après une [redirection 302 vers une autre origine](https://stackoverflow.com/questions/22397072/are-there-any-browsers-that-set-the-origin-header-to-null-for-privacy-sensitiv), Origin n'est pas joint à la requête redirigée, car l'information peut être jugée sensible et ne pas devoir être transmise.
- Dans certains [contextes de confidentialité](https://wiki.mozilla.org/Security/Origin#Privacy-Sensitive_Contexts), Origin vaut « null ». Voir un exemple [ici](https://www.google.com/search?q=origin+header+sent+null+value+site%3Astackoverflow.com&oq=origin+header+sent+null+value+site%3Astackoverflow.com).
- L'en-tête Origin est joint à toutes les requêtes d'autres origines, mais pour une même origine, la plupart des navigateurs ne le joignent qu'aux POST/DELETE/PUT. **Note :** même si ce n'est pas idéal, beaucoup de développeurs utilisent GET pour modifier l'état.
- L'en-tête Referer n'y échappe pas : il est absent dans plusieurs cas ([1](https://stackoverflow.com/questions/6880659/in-what-cases-will-http-referer-be-empty), [2](https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Referer), [3](https://en.wikipedia.org/wiki/HTTP_referer#Referer_hiding), [4](https://seclab.stanford.edu/websec/csrf/csrf.pdf) et [5](https://www.google.com/search?q=referrer+header+sent+null+value+site:stackoverflow.com)). Les répartiteurs de charge, proxys et équipements réseau sont aussi connus pour le retirer, par respect de la vie privée dans leurs journaux.

En général, une petite part du trafic relève de ces cas ([1-2%](http://homakov.blogspot.com/2012/04/playing-with-referer-origin-disquscom.html)), et aucune entreprise ne veut la perdre. Une technique répandue consiste à accepter la requête si Origin ou Referer correspond à votre liste de domaines « OU » vaut null (exemples [ici](http://homakov.blogspot.com/2012/04/playing-with-referer-origin-disquscom.html) ; la valeur null couvre les cas limites ci-dessus, où ces en-têtes ne sont pas envoyés). Un attaquant peut en profiter, mais on l'utilise volontiers en défense en profondeur, car elle demande peu d'effort.

#### Cookies à préfixe Host pour identifier l'origine

Les attributs `SameSite` et `Secure` limitent l'envoi des cookies déjà posés, et `HttpOnly` limite leur lecture, mais un attaquant peut encore tenter d'injecter ou d'écraser des cookies pourtant sécurisés (voir les [attaques par fixation de session](http://www.acrossecurity.com/papers/session_fixation.pdf)). Utiliser des `Cookie Prefixes` pour les cookies contenant des jetons CSRF protège aussi de ces attaques. Avec le préfixe `__Host-`, par exemple `Set-Cookie: __Host-token=RANDOM; path=/; Secure`, chaque cookie :

- Ne peut pas être écrit ni écrasé depuis un autre sous-domaine et
- ne peut pas avoir d'attribut `Domain`.
- Doit avoir le chemin `/`.
- Doit être marqué Secure (il ne peut pas être envoyé en HTTP non chiffré).

En plus de `__Host-`, les navigateurs gèrent aussi le préfixe `__Secure-`, moins strict. Il assouplit les restrictions sur le domaine. Ces cookies

- Peuvent avoir un attribut `Domain` et
- peuvent être écrasés par un sous-domaine.
- Peuvent avoir un `Path` autre que `/`.

Cette variante remplace le préfixe `__Host-`, « verrouillé sur le domaine », si les utilisateurs connectés doivent visiter plusieurs (sous-)domaines. Dans tous les autres cas, utilisez `__Host-` en plus de l'attribut `SameSite`.

Les préfixes de cookies [sont pris en charge par tous les grands navigateurs](https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Set-Cookie#Browser_compatibility).

Pour en savoir plus, voir le [Mozilla Developer Network](https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Set-Cookie#Directives) et le [brouillon de l'IETF](https://tools.ietf.org/html/draft-west-cookie-prefixes-05).

### Défense CSRF par action de l'utilisateur

Aucune des techniques précédentes ne demande d'action de l'utilisateur. Il est parfois plus simple ou plus adapté de l'impliquer pour empêcher les opérations non autorisées, par CSRF ou autrement. Bien mises en place, ces techniques sont une défense forte :

- Nouvelle authentification
- Jetons à usage unique

N'utilisez PAS de CAPTCHA : il est conçu contre les robots. Avec certaines implémentations, on peut encore obtenir une preuve de présence humaine depuis une autre session. L'exploitation d'une CSRF devient plus complexe, mais reste possible.

Ces défenses sont très fortes, mais peuvent gêner nettement l'utilisateur. On les réserve donc en général aux opérations critiques (changement de mot de passe, transfert d'argent, etc.), avec les autres défenses de cette fiche.

## CSRF possibles dans les formulaires de connexion

Beaucoup de développeurs ignorent les CSRF sur les formulaires de connexion, en pensant qu'elles ne s'y appliquent pas puisque l'utilisateur n'est pas encore authentifié. Ce n'est pas toujours vrai : elles y sont possibles, avec un impact et un risque différents.

Par exemple, un attaquant peut utiliser une CSRF pour connecter la victime à un site marchand avec son propre compte. Si la victime saisit alors sa carte bancaire, l'attaquant pourra peut-être faire des achats avec les coordonnées enregistrées. Pour en savoir plus sur ces CSRF de connexion, voir la partie 3 de [cet](https://seclab.stanford.edu/websec/csrf/csrf.pdf) article.

On s'en protège en créant des pré-sessions (avant l'authentification) et en ajoutant des jetons au formulaire de connexion, avec l'une des techniques ci-dessus. Une pré-session ne doit pas devenir une vraie session après l'authentification : détruisez-la et créez-en une nouvelle, contre les [attaques par fixation de session](http://www.acrossecurity.com/papers/session_fixation.pdf). Cette technique est décrite dans [Robust Defenses for Cross-Site Request Forgery, partie 4.1](https://seclab.stanford.edu/websec/csrf/csrf.pdf). On peut aussi ajouter un en-tête personnalisé à la requête AJAX, comme décrit [plus haut](#employing-custom-request-headers-for-ajaxapi).

## RÉFÉRENCE : filtre JEE d'exemple contre les CSRF

Ce [filtre web JEE](https://github.com/righettod/poc-csrf/blob/master/src/main/java/eu/righettod/poccsrf/filter/CSRFValidationFilter.java) illustre certains concepts de cette fiche. Il met en œuvre ces protections sans état ([OWASP CSRFGuard](https://github.com/aramrami/OWASP-CSRFGuard) couvre une approche avec état).

- Vérification de la même origine avec les en-têtes standard
- Cookie à double envoi
- Attribut SameSite

**Attention**, ce n'est qu'un exemple de référence, incomplet (par exemple, il ne gère pas la suite quand la vérification d'Origin et de Referer réussit, et ne valide pas le port, l'hôte et le protocole du Referer). Construisez votre protection complète par-dessus. Il faut aussi mettre en place l'authentification et l'autorisation avant que le contrôle CSRF soit considéré comme efficace.

Le code source complet est [ici](https://github.com/righettod/poc-csrf), avec une démonstration exécutable.

## JavaScript : ajouter automatiquement le jeton CSRF aux requêtes AJAX

Ces conseils considèrent par défaut les méthodes **GET**, **HEAD** et **OPTIONS** comme sûres. Les appels AJAX en **GET**, **HEAD** et **OPTIONS** n'ont donc pas besoin de jeton. S'ils servent à modifier l'état, il leur en faut un aussi (mais c'est une mauvaise pratique, à éviter).

Les méthodes **POST**, **PUT**, **PATCH** et **DELETE**, qui modifient l'état, doivent porter un jeton CSRF. Les exemples suivants montrent comment surcharger des bibliothèques JavaScript pour l'ajouter automatiquement à chaque requête AJAX de ce type.

### Stocker le jeton CSRF dans le DOM

Un jeton CSRF peut être placé dans une balise `<meta>`, comme ci-dessous. Tous les appels suivants de la page peuvent l'extraire de cette balise `<meta>`. On peut aussi le garder dans une variable JavaScript ou ailleurs dans le DOM. En revanche, il est déconseillé de le stocker dans un cookie ou dans le stockage local du navigateur.

Cet extrait place un jeton CSRF dans une balise `<meta>` :

```html
<meta name="csrf-token" content="{{ csrf_token() }}">
```

La syntaxe exacte pour remplir l'attribut content dépend du langage du serveur.

### Surcharger les réglages par défaut pour ajouter l'en-tête

Plusieurs bibliothèques JavaScript permettent de surcharger les réglages par défaut, pour ajouter automatiquement un en-tête à toutes les requêtes AJAX.

#### XMLHttpRequest (JavaScript natif)

On peut surcharger la méthode open() de XMLHttpRequest pour définir l'en-tête `X-CSRF-Token` à chaque appel de `open()`. La fonction `csrfSafeMethod()` ci-dessous écarte les méthodes HTTP sûres et n'ajoute l'en-tête qu'aux autres.

Comme dans cet extrait :

```html
<script type="text/javascript">
    const csrf_token = document.querySelector("meta[name='csrf-token']").getAttribute("content");

    const csrfSafeMethod = (method) => {
        // these HTTP methods do not require CSRF protection
        return /^(GET|HEAD|OPTIONS)$/.test(method);
    };

    const originalOpen = XMLHttpRequest.prototype.open;
    XMLHttpRequest.prototype.open = function(...args) {
        const result = originalOpen.apply(this, args);

        if (!csrfSafeMethod(args[0])) {
            this.setRequestHeader('X-CSRF-Token', csrf_token);
        }

        return result;
    };
</script>
```

#### Prévention des CSRF dans les frameworks modernes

Les frameworks d'applications monopages (SPA) comme Angular, React et Vue utilisent en général le modèle du cookie recopié dans un en-tête. Il s'appuie sur le fait que le navigateur joint automatiquement les cookies aux requêtes d'autres origines, alors que seul un JavaScript de même origine peut lire les valeurs et définir des en-têtes : on peut donc détecter et bloquer les requêtes falsifiées. Son fonctionnement :

1. Le serveur génère un jeton CSRF : à l'authentification ou au chargement de l'application, il place un jeton dans un cookie (par exemple `XSRF-TOKEN`). Ce cookie est lisible par JavaScript (donc pas `HttpOnly`) et a en général `SameSite=Lax` ou `Strict`.
2. Le client lit le jeton : la SPA (souvent avec HttpClient d'Angular, ou axios en React et Vue) lit le jeton dans le cookie.
3. Le client place le jeton dans un en-tête : pour chaque requête qui modifie l'état (`POST`, `PUT`, `DELETE`, etc.), il le recopie dans un en-tête HTTP personnalisé (souvent `X-XSRF-TOKEN` ou `X-CSRF-TOKEN`).
4. Le serveur valide le jeton : il vérifie que le jeton de l'en-tête correspond à celui du cookie. Si oui, la requête est acceptée ; sinon, elle est rejetée comme potentiellement falsifiée.

Angular propose ce modèle d'origine et gère automatiquement les étapes 2 et 3 avec HttpClient. React et Vue demandent de l'écrire soi-même, ou avec une bibliothèque comme les intercepteurs d'axios. Ainsi, même si le navigateur joint les cookies à une requête falsifiée, l'attaquant ne peut pas définir l'en-tête correspondant depuis une autre origine.

#### Angular

HttpClient d'Angular gère le modèle du cookie recopié dans un en-tête contre les attaques XSRF. À chaque requête HTTP, un intercepteur lit un jeton dans un cookie, par défaut `XSRF-TOKEN`, et le place dans l'en-tête HTTP `X-XSRF-TOKEN`. Voir la documentation d'Angular sur la [sécurité XSRF/CSRF de HttpClient](https://angular.dev/best-practices/security#httpclient-xsrf-csrf-security).

```typescript
// app.config.ts
export const appConfig: ApplicationConfig = {
  providers: [
    provideHttpClient(withXsrfConfiguration({})),
    provideRouter(routes, withComponentInputBinding()),
  ],
};
```

Cet extrait a été testé avec Angular 19.2.11.

#### React

Pour une application React, les intercepteurs d'axios permettent de mettre en œuvre ce modèle :

```jsx
// csrf-protection.js
import axios from 'axios';

// Function to get the CSRF token from cookies
const getCsrfToken = () => {
  const tokenCookie = document.cookie
    .split('; ')
    .find(cookie => cookie.startsWith('XSRF-TOKEN='));
  
  return tokenCookie ? tokenCookie.split('=')[1] : '';
};

// Create an axios instance with interceptors
const api = axios.create();

// Add a request interceptor to include the CSRF token in headers
api.interceptors.request.use(config => {
  // Only add for state-changing methods
  if (!/^(GET|HEAD|OPTIONS)$/i.test(config.method)) {
    config.headers['X-CSRF-Token'] = getCsrfToken();
  }
  return config;
});

export default api;
```

#### Axios

[Axios](https://github.com/axios/axios) permet de définir des en-têtes par défaut pour les actions POST, PUT, DELETE et PATCH.

```html
<script type="text/javascript">
    const csrf_token = document.querySelector("meta[name='csrf-token']").getAttribute("content");

    // Set CSRF token for state-changing methods
    axios.defaults.headers.post['X-CSRF-Token'] = csrf_token;
    axios.defaults.headers.put['X-CSRF-Token'] = csrf_token;
    axios.defaults.headers.delete['X-CSRF-Token'] = csrf_token;
    axios.defaults.headers.patch['X-CSRF-Token'] = csrf_token;

    // For TRACE method
    axios.defaults.headers.trace = {
        'X-CSRF-Token': csrf_token
    };

    // Alternative: Using interceptors for all requests
    axios.interceptors.request.use(config => {
        // Only add for state-changing methods
        if (!/^(GET|HEAD|OPTIONS)$/i.test(config.method)) {
            config.headers['X-CSRF-Token'] = csrf_token;
        }
        return config;
    });
</script>
```

Cet extrait a été testé avec Axios 1.9.0.

#### jQuery

JQuery propose l'API `$.ajaxSetup()`, qui permet d'ajouter l'en-tête `X-CSRF-Token` à la requête AJAX. La documentation de `$.ajaxSetup()` se trouve ici. La fonction `csrfSafeMethod()` ci-dessous écarte les méthodes HTTP sûres et n'ajoute l'en-tête qu'aux autres.

Cet extrait configure jQuery pour ajouter automatiquement le jeton à tous les en-têtes de requête. C'est une protection CSRF simple et pratique pour vos applications AJAX :

```html
<script type="text/javascript">
    const csrf_token = $('meta[name="csrf-token"]').attr('content');

    const csrfSafeMethod = method => {
        // these HTTP methods do not require CSRF protection
        return /^(GET|HEAD|OPTIONS)$/i.test(method);
    };

    $.ajaxSetup({
        beforeSend: (xhr, settings) => {
            if (!csrfSafeMethod(settings.type) && !settings.crossDomain) {
                xhr.setRequestHeader("X-CSRF-Token", csrf_token);
            }
        }
    });
</script>
```

Cet extrait a été testé avec jQuery 3.7.1.

### Outils TypeScript contre les CSRF

TypeScript permet de créer des outils fortement typés contre les CSRF. Voici un module réutilisable de gestion des jetons :

```typescript
// csrf-protection.ts

/**
 * Configuration options for CSRF protection
 */
interface CSRFOptions {
  /** Cookie name where the CSRF token is stored */
  cookieName: string;
  /** HTTP header name to use when sending the token */
  headerName: string;
  /** HTTP methods that require CSRF protection */
  unsafeMethods: string[];
}

/**
 * Default configuration for CSRF protection
 */
const DEFAULT_CSRF_OPTIONS: CSRFOptions = {
  cookieName: 'XSRF-TOKEN',
  headerName: 'X-CSRF-Token',
  unsafeMethods: ['POST', 'PUT', 'PATCH', 'DELETE']
};

/**
 * CSRF Protection utility class
 */
export class CSRFProtection {
  private options: CSRFOptions;

  constructor(options: Partial<CSRFOptions> = {}) {
    this.options = { ...DEFAULT_CSRF_OPTIONS, ...options };
  }

  /**
   * Extract CSRF token from cookies
   * @returns The CSRF token or empty string if not found
   */
  public getToken(): string {
    const cookieValue = document.cookie
      .split('; ')
      .find(cookie => cookie.startsWith(`${this.options.cookieName}=`));

    return cookieValue ? cookieValue.split('=')[1] : '';
  }

  /**
   * Check if the given HTTP method requires CSRF protection
   */
  public requiresProtection(method: string): boolean {
    return this.options.unsafeMethods.includes(method.toUpperCase());
  }

  /**
   * Add CSRF token to the provided headers object if needed
   */
  public addTokenToHeaders(method: string, headers: Record<string, string>): Record<string, string> {
    if (this.requiresProtection(method)) {
      const token = this.getToken();
      if (token) {
        headers[this.options.headerName] = token;
      }
    }
    return headers;
  }
}

// Usage example:
// const csrfProtection = new CSRFProtection();
// const headers = csrfProtection.addTokenToHeaders('POST', {});
```

#### Angular avec TypeScript

Angular est écrit en TypeScript et se prête donc bien à une protection fortement typée. Cet exemple configure la protection CSRF d'Angular en TypeScript :

```typescript
// app.config.ts
import { ApplicationConfig } from '@angular/core';
import { provideRouter } from '@angular/router';
import { provideHttpClient, withXsrfConfiguration } from '@angular/common/http';

import { routes } from './app.routes';

// Configure CSRF protection with custom options
export const appConfig: ApplicationConfig = {
  providers: [
    provideHttpClient(
      withXsrfConfiguration({
        cookieName: 'XSRF-TOKEN', // Name of cookie containing token
        headerName: 'X-XSRF-TOKEN' // Header name for token submission
      })
    ),
    provideRouter(routes)
  ]
};
```

Pour un intercepteur HTTP personnalisé qui gère les jetons CSRF :

```typescript
// csrf.interceptor.ts
import { Injectable } from '@angular/core';
import {
  HttpRequest,
  HttpHandler,
  HttpEvent,
  HttpInterceptor
} from '@angular/common/http';
import { Observable } from 'rxjs';

@Injectable()
export class CsrfInterceptor implements HttpInterceptor {
  private readonly TOKEN_HEADER_NAME = 'X-CSRF-Token';
  private readonly SAFE_METHODS = ['GET', 'HEAD', 'OPTIONS'];

  constructor() {}

  intercept(request: HttpRequest<unknown>, next: HttpHandler): Observable<HttpEvent<unknown>> {
    // Skip CSRF protection for safe methods
    if (this.SAFE_METHODS.includes(request.method)) {
      return next.handle(request);
    }

    // Get token from cookie
    const token = this.getTokenFromCookie();

    if (token) {
      // Clone the request and add the CSRF token header
      const modifiedRequest = request.clone({
        headers: request.headers.set(this.TOKEN_HEADER_NAME, token)
      });
      return next.handle(modifiedRequest);
    }

    return next.handle(request);
  }

  private getTokenFromCookie(): string {
    const tokenCookie = document.cookie
      .split('; ')
      .find(cookie => cookie.startsWith('XSRF-TOKEN='));

    return tokenCookie ? tokenCookie.split('=')[1] : '';
  }
}
```

#### React avec TypeScript

Implémentation TypeScript pour une application React avec axios :

```typescript
// csrf-axios.ts
import axios, { AxiosInstance, AxiosRequestConfig } from 'axios';

/**
 * Create an axios instance with CSRF protection
 */
export function createCSRFProtectedAxios(
  options: {
    baseURL?: string;
    csrfHeaderName?: string;
    csrfCookieName?: string;
  } = {}
): AxiosInstance {
  const {
    baseURL = '',
    csrfHeaderName = 'X-CSRF-Token',
    csrfCookieName = 'XSRF-TOKEN'
  } = options;

  // Create axios instance
  const instance = axios.create({ baseURL });

  // Add CSRF token interceptor
  instance.interceptors.request.use((config: AxiosRequestConfig) => {
    // Only add for non-GET requests
    if (config.method && !['get', 'head', 'options'].includes(config.method.toLowerCase())) {
      const token = getCsrfToken(csrfCookieName);

      if (token && config.headers) {
        config.headers[csrfHeaderName] = token;
      }
    }
    return config;
  });

  return instance;
}

/**
 * Extract CSRF token from cookies
 */
function getCsrfToken(cookieName: string): string {
  const tokenCookie = document.cookie
    .split('; ')
    .find(cookie => cookie.startsWith(`${cookieName}=`));
  
  return tokenCookie ? tokenCookie.split('=')[1] : '';
}

// USAGE EXAMPLE

// Define api.ts
// import { createCSRFProtectedAxios } from './csrf-axios';
// export const api = createCSRFProtectedAxios({
//   baseURL: '/api',
//   csrfHeaderName: 'X-CSRF-Token'
// });

// In a React component:
// import { api } from './api';
// 
// function UserProfile() {
//   const updateUser = async (userData: UserData) => {
//     try {
//       // CSRF token is automatically added
//       const response = await api.post('/users/profile', userData);
//       return response.data;
//     } catch (error) {
//       console.error('Failed to update profile', error);
//     }
//   };
//   
//   // Rest of component...
// }
```

Pour une application React avec l'API fetch et TypeScript :

```typescript
// csrf-fetch.ts

/**
 * Interface for CSRF protection options
 */
interface CSRFFetchOptions {
  csrfHeaderName: string;
  csrfCookieName: string;
  baseUrl: string;
}

/**
 * A wrapper around fetch API with CSRF protection
 */
export class CSRFProtectedFetch {
  private options: CSRFFetchOptions;

  constructor(options: Partial<CSRFFetchOptions> = {}) {
    this.options = {
      csrfHeaderName: 'X-CSRF-Token',
      csrfCookieName: 'XSRF-TOKEN',
      baseUrl: '',
      ...options
    };
  }

  /**
   * Performs a fetch request with CSRF protection
   */
  public async fetch<T>(
    url: string, 
    options: RequestInit = {}
  ): Promise<T> {
    const { method = 'GET' } = options;
    const fullUrl = `${this.options.baseUrl}${url}`;

    // Create headers with CSRF token for unsafe methods
    const headers = new Headers(options.headers);

    if (!['GET', 'HEAD', 'OPTIONS'].includes(method.toUpperCase())) {
      const token = this.getCsrfToken();
      if (token) {
        headers.append(this.options.csrfHeaderName, token);
      }
    }

    // Perform request
    const response = await fetch(fullUrl, {
      ...options,
      headers
    });

    if (!response.ok) {
      throw new Error(`Request failed with status ${response.status}`);
    }

    return response.json();
  }

  /**
   * Shorthand for POST requests
   */
  public async post<T>(url: string, data: any, options: RequestInit = {}): Promise<T> {
    return this.fetch<T>(url, {
      ...options,
      method: 'POST',
      body: JSON.stringify(data),
      headers: {
        ...options.headers,
        'Content-Type': 'application/json'
      }
    });
  }

  /**
   * Extract CSRF token from cookies
   */
  private getCsrfToken(): string {
    const tokenCookie = document.cookie
      .split('; ')
      .find(cookie => cookie.startsWith(`${this.options.csrfCookieName}=`));

    return tokenCookie ? tokenCookie.split('=')[1] : '';
  }
}

// USAGE EXAMPLE

// Create an instance
// const api = new CSRFProtectedFetch({
//   baseUrl: '/api',
//   csrfHeaderName: 'X-CSRF-Token'
// });
// 
// // In React component
// const updateUser = async (userData: UserData) => {
//   try {
//     // CSRF token is automatically added
//     return await api.post('/users/profile', userData);
//   } catch (error) {
//     console.error('Failed to update profile', error);
//   }
// };
```

## Références dans les fiches liées

### CSRF

- [OWASP Cross-Site Request Forgery (CSRF)](https://owasp.org/www-community/attacks/csrf)
- [PortSwigger Web Security Academy](https://portswigger.net/web-security/csrf)
- [Mozilla Web Security Cheat Sheet](https://infosec.mozilla.org/guidelines/web_security#csrf-prevention)
- [Common CSRF Prevention Misconceptions](https://medium.com/keylogged/common-csrf-prevention-misconceptions-67fd026d94a8)
- [Robust Defenses for Cross-Site Request Forgery](https://seclab.stanford.edu/websec/csrf/csrf.pdf)
- Pour Java : OWASP [CSRF Guard](https://owasp.org/www-project-csrfguard/) ou [Spring Security](https://docs.spring.io/spring-security/site/docs/5.5.x-SNAPSHOT/reference/html5/#csrf)
- Pour PHP et Apache : [CSRFProtector Project](https://github.com/OWASP/www-project-csrfprotector )
- Pour Angular : [Cross-Site Request Forgery (XSRF) Protection](https://angular.dev/best-practices/security#httpclient-xsrf-csrf-security)

---

- Source : [OWASP Cheat Sheet Series, Cross-Site Request Forgery Prevention](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

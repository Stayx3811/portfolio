# Sécurité WebSocket

## Introduction

Les WebSockets permettent une communication bidirectionnelle en temps réel entre clients et serveurs : messageries, plateformes de trading, outils collaboratifs. Contrairement aux requêtes HTTP classiques, la connexion reste ouverte et permet un échange continu.

Mais ils posent des problèmes de sécurité différents de ceux d'une application web classique :

- **Détournement de WebSocket intersites (CSWSH)** : un attaquant détourne une connexion authentifiée depuis un site malveillant
- **Contournement de l'authentification** : aucune authentification intégrée, donc un contrôle d'accès facile à oublier
- **Injections** : les messages WebSocket peuvent transporter des XSS, injections SQL et autres charges malveillantes
- **Déni de service** : les connexions persistantes ouvrent de nouveaux vecteurs, comme l'épuisement des connexions
- **Angles morts de surveillance** : les journaux HTTP classiques n'enregistrent que la requête de mise à niveau initiale, pas les messages

**Vulnérabilités réelles :**

- **CSWSH de Gitpod (2023)** : une [validation insuffisante de l'origine](https://github.com/advisories/GHSA-f53g-frr2-jhpf) permettait de prendre entièrement un compte par des connexions WebSocket détournées
- **Vulnérabilité RCE de Spring** : [CVE-2018-1270](https://spring.io/security/cve-2018-1270) permettait d'exécuter du code avec des messages STOMP fabriqués

## Défenses principales

### Sécurité du transport

#### Toujours utiliser WSS (WebSocket sécurisé)

N'utilisez jamais de connexion `ws://` non chiffrée en production. Une connexion `ws://` peut être écoutée et modifiée.

```javascript
// Secure - always use this
const socket = new WebSocket('wss://app.example.com/socket');

// Insecure - never use in production
// const socket = new WebSocket('ws://app.example.com/socket');
```

Voir la fiche [Transport Layer Security Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Transport_Layer_Security_Cheat_Sheet.html) pour les détails.

#### Configuration du protocole WebSocket

**Utilisez une version moderne du protocole :**

Ne prenez en charge que la [RFC 6455](https://datatracker.ietf.org/doc/html/rfc6455) (le standard actuel). Abandonnez la compatibilité avec les versions dépassées comme [Hixie-76](https://datatracker.ietf.org/doc/html/draft-hixie-thewebsocketprotocol-76) et [hybi-00](https://datatracker.ietf.org/doc/html/draft-ietf-hybi-thewebsocketprotocol-00), aux failles connues.

**Sécurité de la compression :**

Désactivez la compression `permessage-deflate`, sauf besoin précis. Elle peut introduire des vulnérabilités semblables aux attaques CRIME/BREACH, où compresser des données secrètes laisse fuir des informations.

```javascript
// Node.js - disable compression for security
const wss = new WebSocket.Server({
  perMessageDeflate: false
});
```

#### Configuration de l'infrastructure

**Proxys et répartiteurs de charge :**

Vérifiez que les proxys inverses, répartiteurs de charge et CDN gèrent la mise à niveau WebSocket :

- Configurez le proxy pour le mécanisme de mise à niveau HTTP/1.1  
- Transmettez correctement les en-têtes `Upgrade` et `Connection: upgrade`
- Réglez des délais de lecture adaptés aux connexions longues
- Vérifiez que le trafic WebSocket n'est pas bloqué par les politiques de sécurité

**WAF :**

Vérifiez que votre WAF inspecte le trafic WebSocket au-delà de la négociation initiale. Sinon, comptez sur la validation côté serveur et les journaux de l'application.

### Authentification et autorisation

Les WebSockets n'ont pas d'authentification intégrée. Le navigateur joint les cookies à la négociation WebSocket, ce qui expose l'application au détournement intersites (CSWSH).

Une CSWSH permet de détourner une connexion WebSocket authentifiée depuis un site malveillant :

1. L'utilisateur se connecte à votre application (cookie de session posé)
2. Il visite ensuite un site malveillant
3. Ce site ouvre un WebSocket vers votre application, et le navigateur envoie les cookies automatiquement
4. Le serveur accepte la connexion → l'attaquant obtient un accès WebSocket authentifié et actif

#### Valider l'en-tête Origin

Validez l'en-tête `Origin` à chaque négociation, avec une liste explicite d'origines de confiance. Le navigateur joint cet en-tête, et un JavaScript malveillant ne peut pas le remplacer.

```javascript
const wss = new WebSocket.Server({
  verifyClient: (info) => {
    const allowedOrigins = ['https://app.example.com'];
    if (!allowedOrigins.includes(info.origin)) {
      console.log(`Rejected unauthorized origin: ${info.origin}`);
      return false;
    }
    return true;
  }
});
```

**Important :** utilisez une liste d'autorisation, pas de blocage. Évitez les jokers et les correspondances partielles, sources d'erreurs.

#### Protections CSWSH supplémentaires

Si l'application a déjà une protection CSRF, ajoutez des **jetons CSRF** à la négociation WebSocket.

#### Gestion de session

Une connexion WebSocket dure souvent plus longtemps qu'une session normale, ce qui demande un traitement particulier.

**Utilisez des cookies SameSite** (`SameSite=Lax` ou `Strict`) pour empêcher leur envoi depuis un autre site et renforcer la défense contre les CSWSH.

**Gérez l'expiration de la session** en validant côté serveur les connexions longues. Fermez les connexions WebSocket quand la session expire. Revalidez régulièrement les sessions (toutes les 30 minutes, par exemple).

```javascript
// Example: Close WebSocket on session expiry
function validateSession(ws, sessionId) {
  if (!isSessionValid(sessionId)) {
    ws.close(1008, 'Session expired');
    return false;
  }
  return true;
}
```

**À la déconnexion de l'utilisateur**, fermez immédiatement toutes ses connexions WebSocket. Gardez une correspondance entre sessions et connexions actives pour pouvoir couper l'accès aussitôt.

**Authentification par jeton :**

Pour plus de sécurité, utilisez des jetons au lieu de compter seulement sur les cookies. Ils peuvent passer dans les paramètres d'URL (attention, ils apparaissent alors dans les journaux d'accès et doivent y être masqués) ou dans les messages WebSocket une fois la connexion établie. Cette seconde méthode évite les journaux, mais demande de la prévoir dans le protocole.

**Renouvellement des jetons :**

Renouvelez les jetons des connexions longues, pour qu'une session détournée ne dure pas.

#### Autorisation par message

Une connexion WebSocket ne donne pas un accès illimité. Vérifiez l'autorisation de chaque action :

```javascript
ws.on('message', (data) => {
  const message = JSON.parse(data);
  
  // Check authorization for each action
  if (message.action === 'delete_user' && !user.hasRole('admin')) {
    ws.send(JSON.stringify({type: 'error', message: 'Access denied'}));
    return;
  }
  
  handleAuthorizedMessage(ws, user, message);
});
```

### Validation des entrées

Traitez tous les messages WebSocket comme des entrées non fiables. Ils peuvent transporter des injections SQL, des XSS et des injections de commandes.

**Validez la structure et le contenu des messages** avec des schémas JSON et des listes d'autorisation. Limitez la taille (en général 64 Ko ou moins) et le débit, pour éviter l'inondation de messages.

**Pour les données binaires**, vérifiez le type de fichier par ses nombres magiques au lieu de vous fier au content-type. Analysez les envois à la recherche de malwares si nécessaire, et désérialisez de façon sûre les protocoles comme protobuf ou MessagePack.

```javascript
ws.on('message', (data, isBinary) => {
  if (isBinary) {
    // Validate binary data
    if (data.length > MAX_BINARY_SIZE) {
      ws.close(1009, 'Message too large');
      return;
    }
    
    // Check file type by magic numbers
    if (!isValidFileType(data)) {
      ws.close(1008, 'Invalid file type');
      return;
    }
  }
  
  processBinaryData(data);
});
```

**Contre le rejeu de messages**, ajoutez un horodatage ou un nonce et rejetez les doublons, pour qu'un ancien message ne puisse pas être renvoyé.

```javascript
ws.on('message', (data) => {
  const message = JSON.parse(data);
  
  // Check timestamp or nonce to prevent replay
  if (!isValidNonce(message.nonce)) {
    ws.close(1008, 'Replay detected');
    return;
  }

  processMessage(message);
});
```

**Utilisez toujours `JSON.parse()` au lieu de `eval()`** pour traiter du JSON : `eval()` permet d'exécuter du code venant d'une entrée non fiable.

```javascript
// Safe
const message = JSON.parse(data);

// Dangerous - enables code execution
// const message = eval('(' + data + ')');
```

Voir la fiche [Input Validation Cheat Sheet](input-validation.md) pour les détails.

### Risques du tunneling de services

Un WebSocket peut transporter des services TCP (VNC, FTP, SSH), mais c'est risqué. Si votre application a une faille XSS, un attaquant pourrait accéder à ces services depuis le navigateur de la victime. Si le tunneling est nécessaire, ajoutez une authentification et des contrôles d'accès au-delà de la couche WebSocket.

### Protection contre le déni de service

Les connexions WebSocket persistantes augmentent le risque de déni de service.

**Limitez les connexions et les ressources** : nombre total de connexions, et limite par utilisateur (de préférence) ou par IP si l'utilisateur n'est pas identifiable. Fixez une **taille maximale des messages** (en général 64 Ko ou moins) et une **limite de débit** contre l'inondation ; 100 messages par minute est un point de départ courant.

**Gérez les connexions inactives et mortes** : fermez celles qui sont inactives après un délai. Utilisez une **surveillance par battements (heartbeat)** avec des trames ping/pong pour repérer et nettoyer les connexions mortes.

**Mettez en place une contre-pression** pour qu'un producteur de messages trop rapide n'épuise pas la mémoire. Beaucoup d'implémentations gèrent mal le flux, et un attaquant peut saturer la mémoire du serveur en envoyant des messages plus vite qu'ils ne sont traités.

```javascript
const wss = new WebSocket.Server({
  maxPayload: 64 * 1024
});
```

### Surveillance et journalisation

Les journaux d'accès HTTP classiques n'enregistrent que la requête de mise à niveau, pas les messages suivants. Vous raterez les échecs d'authentification, les tentatives d'injection, les dépassements de débit et les abus.

**Journalisez les événements WebSocket** : ouverture et fermeture de connexion (avec utilisateur, IP et origine), authentification et autorisation, violations de sécurité comme les dépassements de débit et les messages invalides, déconnexions anormales et erreurs de protocole.

**Ne journalisez pas de données sensibles** : jamais de message complet, de jeton d'authentification, d'identifiant de session ni d'information personnelle qui violerait la réglementation.

Voir la fiche [Logging Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Logging_Cheat_Sheet.html) pour les détails.

### Tester la sécurité WebSocket

**Tests essentiels :**

- **Validation de l'origine** : se connecter depuis des domaines non autorisés
- **Contournement de l'authentification** : tenter une connexion sans identifiants valides
- **Injection dans les messages** : envoyer des charges XSS, SQL et de commandes
- **Résistance au déni de service** : tester les limites de connexion, l'inondation et les messages trop gros
- **Gestion de session** : tester l'expiration et la déconnexion

**Outils de test :**

- Les outils de développement du navigateur pour les tests manuels
- [wscat](https://github.com/websockets/wscat) pour des connexions WebSocket en ligne de commande
- Des scripts sur mesure pour des tests automatisés
- OWASP ZAP (qui teste aussi la sécurité WebSocket)

### Bonnes pratiques par framework

**Node.js :** utilisez la fonction `verifyClient` pour vérifier l'origine et l'authentification, fixez une limite `maxPayload` et désactivez la compression `perMessageDeflate`.

**Python :** avec Django Channels, ajoutez un middleware d'authentification et la validation de l'origine. Gérez les exceptions asynchrones pour qu'un message malformé ne fasse pas planter l'application.

**Java Spring :** configurez explicitement les origines permises et utilisez Spring Security pour l'autorisation. Limitez la taille des messages dans la configuration du conteneur WebSocket, contre l'épuisement des ressources.

**Go :** avec Gorilla WebSocket, écrivez une vraie validation dans la fonction `CheckOrigin`, sans simplement renvoyer `true`. Fixez des limites de lecture et des délais, et utilisez l'annulation de contexte pour fermer proprement les connexions.

#### Tenir les dépendances à jour

Mettez régulièrement à jour les bibliothèques WebSocket et suivez les avis de sécurité. D'anciennes versions de bibliothèques répandues (`ws`, Spring STOMP, `websockets` pour Python) ont eu des vulnérabilités critiques, dont des dénis de service et des exécutions de code à distance.

## Références

- [Cross Site Scripting Prevention Cheat Sheet](cross-site-scripting-prevention.md)
- [SQL Injection Prevention Cheat Sheet](sql-injection-prevention.md)
- [Authentication Cheat Sheet](authentication.md)
- [Session Management Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html)
- [CWE-1385: Missing Origin Validation in WebSockets](https://cwe.mitre.org/data/definitions/1385.html)

---

- Source : [OWASP Cheat Sheet Series, WebSocket Security](https://cheatsheetseries.owasp.org/cheatsheets/WebSocket_Security_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

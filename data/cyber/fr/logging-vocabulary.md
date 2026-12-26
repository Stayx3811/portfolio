# Vocabulaire de journalisation

Ce document propose un vocabulaire standard pour journaliser les événements de sécurité. Le but est de simplifier la surveillance et les alertes : si les développeurs interceptent les erreurs et les journalisent avec ce vocabulaire, il suffit de chercher ces termes.

## Vue d'ensemble

Chaque année, IBM Security fait interroger par le Ponemon Institute des entreprises du monde entier sur les violations de sécurité, leur traitement et leur coût. Le résultat s'appelle le Cost of a Data Breach Report.

En plus des millions de dollars perdus, le rapport constate que le **délai moyen pour repérer** une violation reste d'environ **200 jours**. Mieux surveiller les applications et signaler les comportements anormaux permettrait clairement de repérer et de contrer plus vite une attaque.

> IBM Cost of a Data Breach Study 2025, fig. 4, p. 12, [https://www.ibm.com/reports/data-breach]

Cette norme définit des mots-clés précis. Appliqués de façon cohérente dans tous les logiciels, ils permettent de surveiller ces événements dans toutes les applications et de réagir vite en cas d'attaque.

## Hypothèses

- Les équipes d'observabilité et de SRE doivent soutenir cette norme et encourager les développeurs à l'utiliser
- L'équipe de réponse aux incidents doit soit ingérer ces données, SOIT permettre aux autres équipes de surveillance d'envoyer une alerte, de préférence par programme.
- Les architectes doivent soutenir, adopter et enrichir cette norme
- Les développeurs doivent adopter cette norme et commencer à la mettre en œuvre (il faut connaître les attaques possibles et vouloir intercepter ces erreurs dans le code).

## Pour commencer

Rappel : on journalise pour pouvoir donner l'alerte sur des événements de sécurité précis. La première étape est une bonne gestion des erreurs : si vous n'interceptez pas les événements, il n'y a rien à journaliser.

### Identifier les événements

Pour mieux comprendre la journalisation de sécurité, une bonne idée générale de la modélisation des menaces est utile, même avec une approche aussi simple que :

1. **Qu'est-ce qui pourrait mal se passer ?**

- Commandes : quelqu'un pourrait-il commander au nom d'un autre ?
- Authentification : pourrais-je me connecter à la place d'un autre ?
- Autorisation : pourrais-je voir le compte d'un autre ?

2. **Que se passerait-il dans ce cas ?**

- Commandes : j'ai passé une commande au nom d'un autre... livrée dans un entrepôt abandonné du New Jersey. Oups.
- Puis je m'en suis vanté sur 4Chan.
- Puis j'en ai parlé au New York Times.

3. **Qui pourrait vouloir le faire ?**

- Des pirates, dans une attaque volontaire.
- Un employé qui « teste » le fonctionnement.
- Une API mal codée, qui fait ce que son auteur n'avait pas prévu.

### Mise en œuvre

Certains langages ont des bibliothèques qui facilitent l'adoption de ce vocabulaire :

- Python : [lucabello/owasp-logger](https://github.com/lucabello/owasp-logger)
- C#/.NET : [byteguard-hq/byteguard-security-logger](https://github.com/ByteGuard-HQ/byteguard-security-logger)
- Python / Java / Go / Node.js : [thatsjet/security_event_logger](https://github.com/thatsjet/security_event_logger)

## Format

_NOTE : journalisez toutes les dates au format [ISO 8601](https://en.wikipedia.org/wiki/ISO_8601) **AVEC** le décalage UTC, pour une portabilité maximale_

```
{
    "datetime": "2021-01-01T01:01:01-0700",
    "appid": "foobar.netportal_auth",
    "event": "AUTHN_login_success:joebob1",
    "level": "INFO",
    "description": "User joebob1 login successfully",
    "useragent": "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_14_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/78.0.3904.108 Safari/537.36",
    "source_ip": "165.225.50.94",
    "host_ip": "10.12.7.9",
    "hostname": "portalauth.foobar.com",
    "protocol": "https",
    "port": "440",
    "request_uri": "/api/v2/auth/",
    "request_method": "POST",
    "region": "AWS-US-WEST-2",
    "geo": "USA"
}
```

## Le vocabulaire

Voici les types d'événements à enregistrer. Chacun a un préfixe, comme « authn », et des données supplémentaires possibles.

Les exemples ne montrent que des parties du format, mais un journal complet doit suivre le format ci-dessus.

**Note sur la confidentialité des données :**

Tous les champs qui suivent le type d'événement sont facultatifs. Pesez l'intérêt de chaque champ et votre responsabilité vis-à-vis des données journalisées. Par exemple, l'adresse IP de l'utilisateur aide à détecter et à réagir, mais combinée à d'autres données, elle peut être une donnée personnelle, soumise à la réglementation ou à des demandes de suppression.

---

## Authentification [AUTHN]

### authn_login_success[:userid]

**Description** Toutes les connexions doivent être enregistrées, y compris les réussites.

**Niveau :** INFO

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "authn_login_success:joebob1",
    "level": "INFO",
    "description": "User joebob1 login successfully",
    ...
}
```

---

### authn_login_successafterfail[:userid,retries]

**Description** L'utilisateur s'est connecté après un ou plusieurs échecs.

**Niveau :** INFO

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "authn_login_successafterfail:joebob1,2",
    "level": "INFO",
    "description": "User joebob1 login successfully",
    ...
}
```

---

### authn_login_fail[:userid]

**Description** Toutes les connexions doivent être enregistrées, y compris les échecs.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "authn_login_fail:joebob1",
    "level": "WARN",
    "description": "User joebob1 login failed",
    ...
}
```

---

### authn_login_fail_max[:userid,maxlimit(int)]

**Description** Toutes les connexions doivent être enregistrées, y compris les échecs.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "authn_login_fail_max:joebob1,3",
    "level": "WARN",
    "description": "User joebob1 reached the login fail limit of 3",
    ...
}
```

---

### authn_login_lock[:userid,reason]

**Description** Si un compte peut être verrouillé après x essais ou pour une autre raison, le verrouillage doit être journalisé avec les données utiles.

**Niveau :** WARN

**Raisons :**

- maxretries : nombre maximal d'essais atteint
- suspicious : activité suspecte observée sur le compte
- customer : verrouillage demandé par le client
- other : autre

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "authn_login_lock:joebob1,maxretries",
    "level": "WARN",
    "description": "User joebob1 login locked because maxretries exceeded",
    ...
}
```

---

### authn_password_change[:userid]

**Description** Chaque changement de mot de passe doit être journalisé, avec l'identifiant concerné.

**Niveau :** INFO

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "authn_password_change:joebob1",
    "level": "INFO",
    "description": "User joebob1 has successfully changed their password",
    ...
}
```

---

### authn_password_change_fail[:userid]

**Description** Échec d'une tentative de changement de mot de passe. Peut aussi déclencher d'autres événements, comme `authn_login_lock`.

**Niveau :** CRITICAL

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "authn_password_change_fail:joebob1",
    "level": "CRITICAL",
    "description": "User joebob1 failed to change their password",
    ...
}
```

---

### authn_impossible_travel[:userid,region1,region2]

**Description** Un utilisateur connecté dans une ville apparaît soudain dans une autre, trop éloignée pour un déplacement réaliste. C'est souvent le signe d'une prise de contrôle du compte.

**Niveau :** CRITICAL

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "authn_impossible_travel:joebob1,US-OR,CN-SH",
    "level": "CRITICAL",
    "description": "User joebob1 has accessed the application in two distant cities at the same time",
    ...
}
```

---

### authn_token_created[:userid, entitlement(s)]

**Description** La création d'un jeton d'accès à un service doit être enregistrée

**Niveau :** INFO

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "aws.foobar.com",
    "event": "authn_token_created:app.foobarapi.prod,create,read,update",
    "level": "INFO",
    "description": "A token has been created for app.foobarapi.prod with create,read,update",
    ...
}
```

---

### authn_token_revoked[:userid,tokenid]

**Description** Un jeton du compte indiqué a été révoqué.

**Niveau :** INFO

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "aws.foobar.com",
    "event": "authn_token_revoked:app.foobarapi.prod,xyz-abc-123-gfk",
    "level": "INFO",
    "description": "Token ID: xyz-abc-123-gfk was revoked for user app.foobarapi.prod",
    ...
}
```

---

### authn_token_reuse[:userid,tokenid]

**Description** Tentative de réutilisation d'un jeton déjà révoqué.

**Niveau :** CRITICAL

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "aws.foobar.com",
    "event": "authn_token_reuse:app.foobarapi.prod,xyz-abc-123-gfk",
    "level": "CRITICAL",
    "description": "User app.foobarapi.prod attempted to use token ID: xyz-abc-123-gfk which was previously revoked",
    ...
}
```

---

### authn_token_delete[:appid]

**Description** La suppression d'un jeton doit être enregistrée

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "authn_token_delete:foobarapi",
    "level": "WARN",
    "description": "The token for foobarapi has been deleted",
    ...
}
```

---

## Autorisation [AUTHZ]

---

### authz_fail[:userid,resource]

**Description** Tentative d'accès à une ressource non autorisée

**Niveau :** CRITICAL

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "authz_fail:joebob1,resource",
    "level": "CRITICAL",
    "description": "User joebob1 attempted to access a resource without entitlement",
    ...
}
```

---

### authz_change[:userid,from,to]

**Description** Les droits de l'utilisateur ou de l'entité ont changé

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "authz_change:joebob1,user,admin",
    "level": "WARN",
    "description": "User joebob1 access was changed from user to admin",
    ...
}
```

---

### authz_admin[:userid,event]

**Description** Toute activité d'un utilisateur privilégié, comme un administrateur, doit être enregistrée.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "authz_admin:joebob1,user_privilege_change",
    "level": "WARN",
    "description": "Administrator joebob1 has updated privileges of user foobarapi from user to admin",
    ...
}
```

---

## Chiffrement et déchiffrement [CRYPT]

### crypt_decrypt_fail[userid]

**Description** Un échec de chiffrement ou de déchiffrement peut venir d'une simple erreur système, ou d'un utilisateur qui n'a pas les permissions sur les données.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "crypt_decrypt_fail:joebob1",
    "level": "WARN",
    "description": "User joebob1 was unable to perform decryption" + err,
    ...
}
```

---

### crypt_encrypt_fail[userid]

**Description** Un échec de chiffrement ou de déchiffrement peut venir d'une simple erreur système, ou d'un utilisateur qui n'a pas les permissions sur les données.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "crypt_encrypt_fail:joebob1",
    "level": "WARN",
    "description": "User joebob1 was unable to perform encryption" + err,
    ...
}
```

---

## Usage excessif [EXCESS]

### excess_rate_limit_exceeded[userid,max]

**Description** Fixez des plafonds d'utilisation du service et donnez l'alerte quand ils sont dépassés, ne serait-ce que pour gérer les coûts et la montée en charge.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "excess_rate_limit_exceeded:app.foobarapi.prod,100000",
    "level": "WARN",
    "description": "User app.foobarapi.prod has exceeded max:100000 requests",
    ...
}
```

---

### excess_sessions_exceeded[userid,max]

**Description** À journaliser quand un utilisateur dépasse le nombre maximal de sessions simultanées. Un nombre anormalement élevé peut indiquer un partage d'identifiants ou une prise de contrôle du compte.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "excess_sessions_exceeded:app.foobarapi.prod,5",
    "level": "WARN",
    "description": "User app.foobarapi.prod exceeded the max of 5 concurrent sessions",
    ...
}
```

---

## Envoi de fichiers [UPLOAD]

### upload_complete[userid,filename,type]

**Description** La première étape de validation d'un fichier est de constater que l'envoi est terminé.

**Niveau :** INFO

**Exemple :**

```
    {
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "upload_complete:joebob1,user_generated_content.png,PNG",
    "level": "INFO",
    "description": "User joebob1 has uploaded user_generated_content.png",
    ...
}
```

---

### upload_stored[filename,from,to]

**Description** Une bonne validation consiste entre autres à déplacer ou renommer le fichier, et à ne jamais utiliser le nom d'origine au téléchargement. Cela vaut pour un système de fichiers comme pour un stockage par blocs.

**Niveau :** INFO

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "upload_stored:user_generated_content.png,kjsdhkrjhwijhsiuhdf000010202002",
    "level": "INFO",
    "description": "File user_generated_content.png was stored in the database with key abcdefghijk101010101",
    ...
}
```

---

### upload_validation[filename,(virusscan|imagemagick|...):(FAILED|incomplete|passed)]

**Description** Tout fichier envoyé doit être validé, pour son exactitude (il est bien du type x) et sa sûreté (il ne contient pas de virus).

**Niveau :** INFO|CRITICAL

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "upload_validation:filename,virusscan:FAILED",
    "level": "CRITICAL",
    "description": "File user_generated_content.png FAILED virus scan and was purged",
    ...
}
```

---

### upload_delete[userid,fileid]

**Description** La suppression normale d'un fichier doit être enregistrée.

**Niveau :** INFO

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "upload_delete:joebob1,",
    "level": "INFO",
    "description": "User joebob1 has marked file abcdefghijk101010101 for deletion.",
    ...
}
```

---

## Validation des entrées [INPUT]

### input_validation_fail:[(fieldone,fieldtwo...),userid]

**Description** Si la validation échoue côté serveur, c'est que a) la validation côté client était insuffisante, ou b) elle a été contournée. Dans les deux cas, c'est une occasion d'attaque à traiter vite.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "input_validation_fail:(zip,date_of_birth),joebob1",
    "level": "WARN",
    "description": "User joebob1 submitted data that failed validation.",
    ...
}
```

---

### input_validation_discrete_fail[:field,userid]

**Description** Si la validation côté serveur d'une valeur parmi une liste fermée (liste déroulante, boutons radio) échoue, c'est un signe fort d'activité malveillante : le code côté client a été modifié.

**Niveau :** WARN

**Exemple :**

```json
{
    "datetime": "2021-02-01T08:30:00-0500",
    "appid": "foobar.netportal_auth",
    "event": "input_validation_discrete_fail:country,joebob1",
    "level": "WARN",
    "description": "User joebob1 submitted an invalid value for the 'country' field.",
    ...
}
```

---

## Comportement malveillant [MALICIOUS]

### malicious_excess_404:[userid|IP,useragent]

**Description** De nombreuses requêtes vers des fichiers inexistants indiquent souvent qu'on cherche à deviner des fichiers qui pourraient exister, avec une intention malveillante.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "malicious_excess404:123.456.789.101,M@l1c10us-Hax0rB0t0-v1",
    "level": "WARN",
    "description": "A user at 123.456.789.101 has generated a large number of 404 requests.",
    ...
}
```

---

### malicious_extraneous:[userid|IP,inputname,useragent]

**Description** Des données inattendues envoyées au serveur peuvent indiquer une recherche d'erreurs de validation. Si votre service reçoit des données qu'il ne gère pas, un abus malveillant est probable.

**Niveau :** CRITICAL

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "malicious_extraneous:dr@evil.com,creditcardnum,Mozilla/5.0 (X11; Linux x86_64; rv:10.0) Gecko/20100101 Firefox/10.0",
    "level": "CRITICAL",
    "description": "User dr@evil.com included field creditcardnum in the request which is not handled by this service.",
    ...
}
```

---

### malicious_attack_tool:[userid|IP,toolname,useragent]

**Description** Les outils d'attaque reconnus par leur signature ou leur user agent doivent être journalisés.

Par exemple, l'outil « Nikto » laisse par défaut un user agent comme **_"Mozilla/5.00 (Nikto/2.1.6) (Evasions:None) (Test:Port Check)"_**

**Niveau :** CRITICAL

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "malicious_attack_tool:127.0.0.1,nikto,Mozilla/5.00 (Nikto/2.1.6) (Evasions:None) (Test:Port Check)",
    "level": "CRITICAL",
    "description": "Attack traffic indicating use of Nikto coming from 127.0.0.1",
    ...
}
```

---

### malicious_sqli:[userid|IP,parameter,ruleid,useragent]

**Description** Si l'entrée correspond à une signature ou une heuristique d'injection SQL (délimiteurs de commentaire, tautologies comme `' OR 1=1 --`, requêtes empilées, `UNION SELECT`, etc.), bloquez la requête et journalisez la tentative.

_NOTE : journaliser la charge est dangereux et peut permettre une injection dans les journaux. Enregistrez plutôt un identifiant de règle ou une catégorie, et le nom du paramètre._

**Niveau :** CRITICAL

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "malicious_sqli:127.0.0.1,search,SQLI-UNION,Mozilla/5.0 (X11; Linux x86_64; rv:10.0) Gecko/20100101 Firefox/10.0",
    "level": "CRITICAL",
    "description": "Request from 127.0.0.1 contained a SQL injection pattern (rule SQLI-UNION) in parameter 'search'.",
    ...
}
```

---

### malicious_cors:[userid|IP,useragent,referer]

**Description** Les tentatives venant d'origines non autorisées doivent être bloquées, et si possible journalisées. Même bloquée, une requête illégale d'une autre origine peut indiquer une attaque.

_NOTE : saviez-vous que le mot « referer » est mal orthographié dans la spécification HTTP d'origine ? La bonne orthographe anglaise est « referrer », mais la faute a survécu jusqu'à aujourd'hui et est utilisée ici volontairement._

**Niveau :** CRITICAL

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "malicious_cors:127.0.0.1,Mozilla/5.0 (X11; Linux x86_64; rv:10.0) Gecko/20100101 Firefox/10.0,attack.evil.com",
    "level": "CRITICAL",
    "description": "An illegal cross-origin request from 127.0.0.1 was referred from attack.evil.com"
    ...
}
```

---

### malicious_direct_reference:[userid|IP, useragent]

**Description** Une attaque courante consiste à accéder directement à un objet sans identifiants ni droits suffisants. Cette faille figurait autrefois dans le Top Ten de l'OWASP sous le nom **Insecure Direct Object Reference**. Si vous la bloquez bien, journaliser la tentative aide à repérer les utilisateurs malveillants.

**Niveau :** CRITICAL

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "malicious_direct_reference:joebob1, Mozilla/5.0 (X11; Linux x86_64; rv:10.0) Gecko/20100101 Firefox/10.0",
    "level": "CRITICAL",
    "description": "User joebob1 attempted to access an object to which they are not authorized",
    ...
}
```

---

### malicious_csrf:[userid|IP]

**Description** Une requête qui modifie l'état sans jeton anti-CSRF valide (ou avec un jeton, un Origin ou un Referer qui ne correspond pas) peut indiquer une tentative de CSRF. Bloquez-la et journalisez-la. Voir la fiche [OWASP Cross-Site Request Forgery Prevention Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html) pour la validation du jeton et d'Origin/Referer.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "malicious_csrf:joebob1",
    "level": "WARN",
    "description": "A state-changing request from joebob1 was missing a valid anti-CSRF token",
    ...
}
```

---

### malicious_csp_violation:[userid|IP,effective_directive,blocked_uri,useragent]

**Description** Journalisez les violations de Content-Security-Policy signalées par le navigateur à votre point de collecte. En mode Report-Only, il y a beaucoup de bruit : les extensions du navigateur et les scripts tiers injectés provoquent des violations sans gravité. WARN convient alors ; passez à CRITICAL seulement si vous considérez les blocages du mode appliqué comme un signe d'attaque.

_NOTE : des champs comme `document-uri`, `referrer` et `blocked-uri` contiennent des URL (voir la définition des rapports de violation dans [W3C Content Security Policy Level 3](https://www.w3.org/TR/CSP3/#violation-events)), souvent complètes, avec des jetons de session ou de réinitialisation dans les paramètres. Retirez les paramètres et le fragment avant de journaliser, et préférez effective-directive et blocked-uri (origine et chemin) au rapport complet, pour éviter de créer un risque de fuite ou d'injection dans les journaux._

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "malicious_csp_violation:203.0.113.7,script-src,https://foobar.com/dashboard,Mozilla/5.0",
    "level": "WARN",
    "description": "A CSP violation for directive script-src was reported by a browser at 203.0.113.7",
    ...
}
```

---

## Serveurs MCP [MCP]

Cette partie traite des serveurs MCP, dans les applications de productivité ou à l'échelle de l'entreprise.

---

### mcp_prompt_injection[:userid]

**Description** Quand un client ou un serveur MCP détecte des signes d'injection de prompt (consignes d'ignorer les messages système ou développeur, tentatives de contourner les règles d'usage des outils, demandes de révéler des secrets, tentatives de provoquer des appels d'outils hors de la tâche prévue), bloquez ou limitez l'action et journalisez l'événement.

_NOTE : ne journalisez pas le prompt ni les entrées et sorties complètes. Préférez une catégorie ou un identifiant de règle, l'outil ou serveur visé et les identifiants de requête, pour permettre le tri sans créer un risque de fuite ou d'injection dans les journaux._

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.cooldevapp_mcp_toolname",
    "event": "mcp_prompt_injection:joebob1",
    "level": "WARN",
    "description": "A possible prompt injection has occurred",
    ...
}
```

---

### mcp_resource_exhaustion[:userid]

**Description** Quand un client ou un serveur MCP détecte des requêtes destinées à épuiser les ressources (prompts anormalement longs, essais répétés, boucles d'appels d'outils ou tout comportement qui fait exploser les jetons et le coût), arrêtez ou ralentissez l'activité et journalisez la tentative.

_NOTE : ne journalisez pas les prompts ni les entrées et sorties d'outils complets. Préférez la consommation mesurée (jetons en entrée et en sortie), les seuils, les identifiants de requête et l'outil ou modèle concerné._

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.cooldevapp_mcp_toolname",
    "event": "mcp_resource_exhaustion:joebob1",
    "level": "WARN",
    "description": "Request blocked due to token budget overrun (tokens_in=18240, tokens_out=0, budget=8000)",
    ...
}
```

---

### mcp_tool_poisoning[:userid]

**Description** Quand un client ou un serveur MCP détecte qu'un outil est peut-être malveillant ou altéré (changement inattendu, échec de vérification de signature ou d'empreinte, métadonnées suspectes, outil venant d'une place de marché peu contrôlée), bloquez-le ou mettez-le en quarantaine et journalisez la tentative.

_NOTE : les écosystèmes d'outils et les places de marché d'agents peuvent multiplier vite des outils tiers peu contrôlés. Une place de marché interne, ou une liste d'autorisation avec empreintes, est fortement conseillée._

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.cooldevapp_mcp_toolname",
    "event": "mcp_tool_poisoning:joebob1",
    "level": "WARN",
    "description": "Tool execution blocked (tool=\"calendar_sync\", source=\"https://marketplace.example/tools/calendar_sync\", version=\"2.4.1\", signature=\"missing\", policy=\"allowlist_required\")",
    ...
}
```

---

## Changements de privilèges [PRIVILEGE]

Cette partie traite des changements de privilèges sur des objets, comme les droits de lecture, d'écriture et d'exécution, ou les métadonnées d'autorisation d'objets en base.

Les changements d'utilisateurs et de comptes sont traités dans la partie Gestion des utilisateurs.

---

### privilege_permissions_changed:[userid,file|object,fromlevel,tolevel]

**Description** Suivre les changements des objets à accès restreint peut révéler des tentatives d'élévation de privilèges par des utilisateurs non autorisés.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "permissions_changed:joebob1, /users/admin/some/important/path,0511,0777",
    "level": "WARN",
    "description": "User joebob1 changed permissions on /users/admin/some/important/path",
    ...
}
```

---

## Changements de données sensibles [DATA]

Il n'est pas nécessaire de journaliser les changements de tous les fichiers, mais il est important de surveiller ceux des fichiers ou données très sensibles et de donner l'alerte.

---

### sensitive_create:[userid,file|object]

**Description** La création d'une donnée marquée comme sensible, ou placée dans un dossier, une table ou un dépôt de données sensibles, doit être journalisée et revue régulièrement.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "sensitive_create:joebob1, /users/admin/some/important/path",
    "level": "WARN",
    "description": "User joebob1 created a new file in /users/admin/some/important/path",
    ...
}
```

---

### sensitive_read:[userid,file|object]

**Description** Tout accès à une donnée marquée comme sensible, ou placée dans un dossier, une table ou un dépôt de données sensibles, doit être journalisé et revu régulièrement.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "sensitive_read:joebob1, /users/admin/some/important/path",
    "level": "WARN",
    "description": "User joebob1 read file /users/admin/some/important/path",
    ...
}
```

---

### sensitive_update:[userid,file|object]

**Description** Toute modification d'une donnée marquée comme sensible, ou placée dans un dossier, une table ou un dépôt de données sensibles, doit être journalisée et revue régulièrement.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "sensitive_update:joebob1, /users/admin/some/important/path",
    "level": "WARN",
    "description": "User joebob1 modified file /users/admin/some/important/path",
    ...
}
```

---

### sensitive_delete:[userid,file|object]

**Description** Toute suppression d'une donnée marquée comme sensible, ou placée dans un dossier, une table ou un dépôt de données sensibles, doit être journalisée et revue régulièrement. Le fichier ne doit pas être supprimé tout de suite, mais marqué pour suppression et archivé selon les exigences juridiques et de confidentialité.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "sensitive_delete:joebob1, /users/admin/some/important/path",
    "level": "WARN",
    "description": "User joebob1 marked file /users/admin/some/important/path for deletion",
    ...
}
```

---

## Erreurs de séquence [SEQUENCE]

Aussi appelée **_attaque de la logique métier_** : si un parcours précis est attendu et qu'on essaie d'en sauter une étape ou d'en changer l'ordre, cela peut indiquer une intention malveillante.

---

### sequence_fail:[userid]

**Description** Un utilisateur qui atteint une partie de l'application hors de l'ordre prévu abuse peut-être volontairement de la logique métier : à suivre.

**Niveau :** CRITICAL

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "sequence_fail:joebob1",
    "level": "CRITICAL",
    "description": "User joebob1 has reached a part of the application out of the normal application flow.",
    ...
}
```

---

## Gestion de session [SESSION]

### session_created:[userid]

**Description** La création d'une session authentifiée peut être journalisée et son activité surveillée.

**Niveau :** INFO

**Exemple :**

```
    {
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "session_created:joebob1",
    "level": "INFO",
    "description": "User joebob1 has started a new session",
    ...
}
```

---

### session_renewed:[userid]

**Description** Quand un utilisateur averti de l'expiration ou de la révocation de sa session choisit de la prolonger, il faut le journaliser. Si le système contient des données très confidentielles, la prolongation peut demander une vérification supplémentaire.

**Niveau :** INFO

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "session_renewed:joebob1",
    "level": "INFO",
    "description": "User joebob1 was warned of expiring session and extended.",
    ...
}
```

---

### session_expired:[userid,reason]

**Description** L'expiration d'une session, surtout authentifiée ou liée à des données sensibles, peut être journalisée avec des précisions. La raison peut être : logout, timeout, revoked, etc. Une session à révoquer ne doit jamais être supprimée, mais expirée.

**Niveau :** INFO

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "session_expired:joebob1,revoked",
    "level": "INFO",
    "description": "User joebob1 session expired due to administrator revocation.",
    ...
}
```

---

### session_logout:[userid,sessionid]

**Description** Une déconnexion volontaire (et non une expiration ou une révocation par un administrateur) peut être journalisée. C'est une forme plus explicite de `session_expired:[userid,logout]`, pour les systèmes qui distinguent la déconnexion par l'utilisateur.

**Niveau :** INFO

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "session_logout:joebob1,kx12ab",
    "level": "INFO",
    "description": "User joebob1 logged out",
    ...
}
```

---

### session_use_after_expire:[userid]

**Description** Une tentative d'accès avec une session expirée peut être utile à journaliser, surtout si elle est suivie d'un échec de connexion. Elle peut révéler un détournement de session ou l'usage de la machine ou du navigateur d'une autre personne.

**Niveau :** CRITICAL

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "session_use_after_expire:joebob1",
    "level": "CRITICAL",
    "description": "User joebob1 attempted access after session expired.",
    ...
}
```

---

## Événements système [SYS]

### sys_startup:[userid]

**Description** Il peut être utile de journaliser le démarrage d'un système, même serverless ou en conteneur, surtout si l'on peut noter l'utilisateur qui l'a lancé.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "sys_startup:joebob1",
    "level": "WARN",
    "description": "User joebob1 spawned a new instance",
    ...
}
```

---

### sys_shutdown:[userid]

**Description** Il peut être utile de journaliser l'arrêt d'un système, même serverless ou en conteneur, surtout si l'on peut noter l'utilisateur à l'origine de l'action.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "sys_shutdown:joebob1",
    "level": "WARN",
    "description": "User joebob1 stopped this instance",
    ...
}
```

---

### sys_restart:[userid]

**Description** Il peut être utile de journaliser le redémarrage d'un système, même serverless ou en conteneur, surtout si l'on peut noter l'utilisateur à l'origine de l'action.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "sys_restart:joebob1",
    "level": "WARN",
    "description": "User joebob1 initiated a restart",
    ...
}
```

---

### sys_crash[:reason]

**Description** Si l'on peut intercepter l'état instable qui mène au plantage, le journaliser peut aider, surtout s'il est provoqué par une attaque.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "sys_crash:outofmemory,
    "level": "WARN",
    "description": "The system crashed due to Out of Memory error.",
    ...
}
```

---

### sys_monitor_disabled:[userid,monitor]

**Description** Si vos systèmes ont des agents chargés de l'intégrité des fichiers, des ressources, des journaux, des virus, etc., il est très utile de savoir s'ils sont arrêtés et par qui.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "sys_monitor_disabled:joebob1,crowdstrike",
    "level": "WARN",
    "description": "User joebob1 has disabled CrowdStrike",
    ...
}
```

---

### sys_monitor_enabled:[userid,monitor]

**Description** Si vos systèmes ont des agents chargés de l'intégrité des fichiers, des ressources, des journaux, des virus, etc., il est très utile de savoir s'ils sont relancés après un arrêt et par qui.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "sys_monitor_enabled:joebob1,crowdstrike",
    "level": "WARN",
    "description": "User joebob1 has enabled CrowdStrike",
    ...
}
```

---

## Gestion des utilisateurs [USER]

### user_created:[userid,newuserid,attributes[one,two,three]]

**Description** Journalisez les détails de la création d'un utilisateur, surtout s'il peut recevoir des privilèges d'administration.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "user_created:joebob1,user1,admin:create,update,delete",
    "level": "WARN",
    "description": "User joebob1 created user1 with admin:create,update,delete privilege attributes",
    ...
}
```

---

### user_updated:[userid,onuserid,attributes[one,two,three]]

**Description** Journalisez les détails de la modification d'un utilisateur, surtout s'il peut recevoir des privilèges d'administration.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "user_updated:joebob1,user1,admin:create,update,delete",
    "level": "WARN",
    "description": "User joebob1 updated user1 with attributes admin:create,update,delete privilege attributes",
    ...
}
```

---

### user_archived:[userid,onuserid]

**Description** Il vaut toujours mieux archiver un utilisateur que le supprimer, sauf obligation. Journalisez les détails de l'archivage : une personne malveillante pourrait s'en servir pour priver des utilisateurs légitimes du service.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "user_archived:joebob1,user1",
    "level": "WARN",
    "description": "User joebob1 archived user1",
    ...
}
```

---

### user_deleted:[userid,onuserid]

**Description** Il vaut toujours mieux archiver un utilisateur que le supprimer, sauf obligation. Journalisez les détails de la suppression : une personne malveillante pourrait s'en servir pour priver des utilisateurs légitimes du service.

**Niveau :** WARN

**Exemple :**

```
{
    "datetime": "2019-01-01 00:00:00,000",
    "appid": "foobar.netportal_auth",
    "event": "user_deleted:joebob1,user1",
    "level": "WARN",
    "description": "User joebob1 has deleted user1",
    ...
}
```

---

## Exclusions

Ce que vous NE journalisez PAS compte autant que ce que vous journalisez. Informations privées ou secrètes, code source, clés, certificats, etc. ne doivent jamais l'être.

Pour la liste complète de ce qu'il faut exclure, voir la fiche [OWASP Logging Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Logging_Cheat_Sheet.html#data-to-exclude).

---

- Source : [OWASP Cheat Sheet Series, Application Logging Vocabulary](https://cheatsheetseries.owasp.org/cheatsheets/Logging_Vocabulary_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

# Mot de passe oublié

## Introduction

Un bon système de gestion des utilisateurs comprend un service de **mot de passe oublié**, qui permet de demander une réinitialisation.

Cette fonction paraît simple à mettre en place, mais c'est une source fréquente de vulnérabilités, comme la célèbre [énumération d'utilisateurs](https://owasp.org/www-project-web-security-testing-guide/stable/4-Web_Application_Security_Testing/03-Identity_Management_Testing/04-Testing_for_Account_Enumeration_and_Guessable_User_Account.html).

Ces courtes consignes servent d'aide-mémoire pour protéger ce service :

- **Renvoyez le même message, que le compte existe ou non.**
- **Gardez un temps de réponse uniforme.**
- **Utilisez un canal séparé pour communiquer le moyen de réinitialiser le mot de passe.**
- **Utilisez des [jetons d'URL](#url-tokens) pour l'implémentation la plus simple et la plus rapide.**
- **Vérifiez que les jetons ou codes générés sont :**
    - **Générés aléatoirement par un algorithme cryptographiquement sûr.**
    - **Assez longs pour résister à la force brute.**
    - **Stockés de façon sûre.**
    - **À usage unique, avec une expiration adaptée.**
- **Ne modifiez rien sur le compte (par exemple en le verrouillant) tant qu'un jeton valide n'a pas été présenté.**

Cette fiche porte sur la réinitialisation des mots de passe. Pour celle de la MFA, voir la partie correspondante de la fiche [Multifactor Authentication Cheat Sheet](multifactor-authentication.md#resetting-mfa).

## Le service de mot de passe oublié

La réinitialisation se fait en deux grandes étapes, détaillées ci-dessous.

### La demande

Quand un utilisateur saisit son nom ou son e-mail dans ce service, suivez ces règles :

- Renvoyez le même message, que le compte existe ou non.
- Répondez dans un temps constant pour qu'un attaquant ne puisse pas déduire quels comptes existent. Vous pouvez utiliser des appels asynchrones, ou suivre toujours la même logique au lieu d'une sortie rapide.
- Protégez-vous des envois automatisés excessifs : limitation de débit par compte, CAPTCHA ou autre contrôle. Sinon, un attaquant pourrait lancer des milliers de demandes par heure pour un compte et noyer la boîte mail ou les SMS de l'utilisateur.
- Appliquez les mesures de sécurité habituelles, comme la [prévention des injections SQL](sql-injection-prevention.md) et la [validation des entrées](input-validation.md).

### La réinitialisation

Une fois son identité prouvée par le jeton (reçu par e-mail) ou le code (reçu par SMS ou autrement), l'utilisateur choisit un nouveau mot de passe sûr. Pour sécuriser cette étape :

- Demandez de saisir le nouveau mot de passe deux fois.
- Appliquez une politique de mots de passe sûre, cohérente avec le reste de l'application.
- Mettez à jour et stockez le mot de passe selon les [bonnes pratiques](password-storage.md).
- Envoyez un e-mail pour prévenir que le mot de passe a été réinitialisé (sans jamais y mettre le mot de passe !).
- Une fois le nouveau mot de passe défini, l'utilisateur se connecte par la voie habituelle. Ne le connectez pas automatiquement : cela complique le code d'authentification et de gestion de session, et augmente le risque de vulnérabilités.
- Proposez à l'utilisateur d'invalider toutes ses sessions existantes, ou faites-le automatiquement.

## Méthodes

Pour permettre une réinitialisation, il faut pouvoir identifier l'utilisateur ou le joindre par un canal séparé.

Plusieurs méthodes sont possibles :

- [URL tokens](#url-tokens).
- [PINs](#pins)
- [Offline methods](#offline-methods)
- [Security questions](#security-questions).

Elles peuvent se combiner pour être plus certain de l'identité de l'utilisateur. Dans tous les cas, il doit toujours exister un moyen de récupérer le compte, même s'il faut contacter le support et prouver son identité à une personne.

### Bonnes pratiques générales

Les identifiants de réinitialisation (jetons, codes, PIN, etc.) doivent suivre de bonnes pratiques. Certains points, comme la durée de vie limitée, ne concernent pas les [méthodes hors ligne](#offline-methods). Tous les jetons et codes doivent être :

- Générés par un [générateur aléatoire cryptographiquement sûr](https://cheatsheetseries.owasp.org/cheatsheets/Cryptographic_Storage_Cheat_Sheet.html#secure-random-number-generation).
    - On peut aussi utiliser des JSON Web Tokens (JWT) au lieu de jetons aléatoires, mais cela peut introduire d'autres vulnérabilités, décrites dans la fiche [JSON Web Token Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/JSON_Web_Token_Cheat_Sheet.html).
- Assez longs pour résister à la force brute.
- Liés à un utilisateur précis dans la base de données.
- Invalidés après usage.
- Stockés de façon sûre, comme expliqué dans la fiche [Password Storage Cheat Sheet](password-storage.md).

### Jetons d'URL

Un jeton d'URL est placé dans les paramètres de l'URL, en général envoyée par e-mail. Le déroulement :

1. Générez un jeton pour l'utilisateur et ajoutez-le aux paramètres de l'URL.
2. Envoyez ce jeton par e-mail.
   - Ne vous fiez pas à l'en-tête [Host](https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Host) pour construire l'URL de réinitialisation, afin d'éviter les attaques par [injection d'en-tête Host](https://owasp.org/www-project-web-security-testing-guide/stable/4-Web_Application_Security_Testing/07-Input_Validation_Testing/17-Testing_for_Host_Header_Injection). L'URL doit être codée en dur ou vérifiée par rapport à une liste de domaines de confiance.
   - Vérifiez que l'URL est en HTTPS.
3. L'utilisateur reçoit l'e-mail et ouvre l'URL avec son jeton.
   - La page de réinitialisation doit définir la [Referrer Policy](https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Referrer-Policy) avec la valeur `noreferrer`, pour éviter une [fuite par le referrer](https://portswigger.net/kb/issues/00500400_cross-domain-referer-leakage).
   - Empêchez la force brute sur les jetons de l'URL, par exemple avec une limitation de débit.
4. Si besoin, ajoutez des étapes de validation, comme des [questions de sécurité](#security-questions).
5. Laissez l'utilisateur créer et confirmer un nouveau mot de passe, avec la même politique que dans le reste de l'application.

*Note :* les jetons d'URL peuvent suivre le même principe que les [codes PIN](#pins), en créant une session restreinte à partir du jeton. À décider selon les besoins et l'expérience du développeur.

### Codes PIN

Un code PIN est un nombre de 6 à 12 chiffres envoyé par un canal séparé, comme le SMS.

1. Générez un code PIN.
2. Envoyez-le par SMS ou autrement.
   - Couper le code par des espaces le rend plus facile à lire et à saisir.
3. L'utilisateur saisit le code et son nom d'utilisateur sur la page de réinitialisation.
4. Créez à partir de ce code une session limitée, qui permet seulement de réinitialiser le mot de passe.
5. Laissez l'utilisateur créer et confirmer un nouveau mot de passe, avec la même politique que dans le reste de l'application.

### Méthodes hors ligne

Avec une méthode hors ligne, l'utilisateur réinitialise son mot de passe sans demander d'identifiant spécial (jeton ou PIN) au serveur. Celui-ci doit quand même authentifier la demande pour s'assurer qu'elle est légitime. L'identifiant est fourni à l'inscription, ou quand l'utilisateur souhaite le configurer.

Ces identifiants doivent être conservés hors ligne et de façon sûre (*par exemple* dans un gestionnaire de mots de passe), et le serveur doit suivre les [bonnes pratiques générales](#general-security-practices). Certaines implémentations reposent sur des [jetons OTP matériels](multifactor-authentication.md#hardware-otp-tokens), des [certificats](multifactor-authentication.md#certificates) ou d'autres moyens propres à une entreprise. Elles sortent du cadre de cette fiche.

Si le compte utilise la MFA et que vous cherchez à la récupérer, voir les méthodes de la fiche [Multifactor Authentication cheat sheet](multifactor-authentication.md#resetting-mfa).

### Questions de sécurité

Les questions de sécurité ne doivent pas être le seul moyen de réinitialiser un mot de passe, car leurs réponses sont souvent faciles à deviner ou à obtenir. Elles peuvent en revanche apporter une couche supplémentaire, combinées aux autres méthodes de cette fiche. Dans ce cas, choisissez-les comme expliqué dans la fiche [Security Questions cheat sheet](https://cheatsheetseries.owasp.org/cheatsheets/Choosing_and_Using_Security_Questions_Cheat_Sheet.html).

## Verrouillage de compte

Ne verrouillez pas un compte en réponse à une attaque sur le mot de passe oublié : cela permettrait de bloquer l'accès d'utilisateurs dont le nom est connu. Pour le verrouillage de compte, voir la fiche [Authentication Cheat Sheet](authentication.md).

---

- Source : [OWASP Cheat Sheet Series, Forgot Password](https://cheatsheetseries.owasp.org/cheatsheets/Forgot_Password_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

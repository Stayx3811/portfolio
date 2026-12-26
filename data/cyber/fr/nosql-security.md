# Sécurité NoSQL

## Introduction

Les bases NoSQL (MongoDB, CouchDB, Cassandra, etc.) font tourner beaucoup d'applications modernes, avec des schémas souples et une montée en charge horizontale. Mais leurs modèles de requête et leurs modes de déploiement créent **davantage de risques** que les bases relationnelles. Cette fiche résume comment les réduire.

## Menaces et défaillances courantes

- **Injection NoSQL** : objets ou chaînes de requête construits de façon dangereuse à partir d'entrées non fiables.
- **Interfaces d'administration exposées** : consoles, ports de base de données ou points d'accès REST ouverts sur Internet.
- **Authentification et autorisation faibles ou absentes** : accès ouvert par défaut ou privilèges excessifs.
- **Exposition réseau dangereuse** : pas de TLS, ports ouverts, segmentation insuffisante.
- **Réglages par défaut dangereux** : comptes administrateur et mots de passe par défaut, configuration non sécurisée.
- **Modèles de contrôle d'accès faibles** : rôles trop larges, qui permettent des abus latéraux.
- **Sérialisation ou désérialisation dangereuse** : exécution de code à distance par la désérialisation d'objets non sûrs.
- **CORS ou API publiques mal configurés** : API qui acceptent par erreur des requêtes d'autres origines ou un accès trop large.
- **Fuites d'identifiants et de secrets** : identifiants de base écrits en dur dans le code, les images ou les journaux de CI.
- **Sauvegardes exposées** : sauvegardes non chiffrées ou accessibles publiquement.
- **Risques de la chaîne d'approvisionnement** : pilotes, ORM/ODM ou plugins vulnérables.

## Principes de sécurité dès la conception

- **Traiter toute entrée comme non fiable** : valider, assainir et normaliser.
- **Appliquer le moindre privilège** : des rôles étroits pour les utilisateurs, les services et les opérateurs.
- **Défendre en profondeur** : combiner contrôles réseau, authentification, validation et surveillance.
- **Choisir des réglages sûrs par défaut** : changer les ports et comptes par défaut, activer l'authentification et TLS.
- **Automatiser les secrets et leur rotation** : coffres et identifiants de courte durée.
- **Surveiller et auditer** : journaliser les accès et détecter les anomalies.

## Défenses pratiques et exemples

### Empêcher l'injection NoSQL

**Non sûr (filtre construit par chaîne, Node.js / MongoDB) :**

```js
// DANGEROUS: building query from untrusted input
const q = "{ name: '" + req.query.name + "' }";
const filter = eval("(" + q + ")"); // NEVER do this
db.collection('users').find(filter)
```

**Sûr (objets de requête du pilote, paramétrage) :**

```js
// SAFE: let driver handle query structure
const filter = { name: req.query.name };
db.collection('users').find(filter)
```

**Sûr (liste d'autorisation pour les opérateurs) :**

```js
// Reject operator injection by disallowing $ in keys or operator values
if (JSON.stringify(req.body).includes('"$')) throw Error("Invalid input");
```

Notes :

- N'acceptez **pas** de fragments JSON bruts du client pour les exécuter comme requêtes.
- Interdisez les opérateurs contrôlés par le client (comme `$where`, `$regex` ou `$expr`), sauf s'ils sont strictement nécessaires et validés.
- Pour les recherches textuelles, utilisez les API sûres du pilote (par exemple `$text` avec une entrée contrôlée).

### Utiliser des pilotes et ODM de façon sûre

- Préférez les API de haut niveau (ODM/ORM) qui construisent les requêtes de façon sûre (Mongoose, Spring Data, pilotes Datastax).
- Évitez les fonctions de type `.eval()` et l'exécution de requêtes brutes à partir de données non fiables.
- Assainissez et validez toute expression brute avant de l'envoyer à la base.

#### Exemple : usage sûr de PyMongo

```python
from pymongo import MongoClient
client = MongoClient(uri, tls=True)
collection = client.mydb.users
user = collection.find_one({"email": email_input})
```

### Authentification et autorisation

- **Activez l'authentification** (ne faites pas tourner une base sans elle).
- Utilisez le **contrôle d'accès basé sur les rôles (RBAC)** et le moindre privilège pour les comptes de service.
- Utilisez des **comptes séparés** pour l'administration, la sauvegarde, la lecture seule et l'application.
- Utilisez la fédération d'identité ou des identifiants de courte durée quand c'est possible (par exemple AWS IAM -> DynamoDB).

Pour en savoir plus, voir ces fiches :

[Authentication Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html)

[Authorization Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html)

### Sécurité du réseau et du transport

- **Liez les services aux interfaces internes**, pas à `0.0.0.0`.
- Utilisez la **segmentation réseau, des sous-réseaux privés** et des groupes de sécurité.
- **Imposez TLS** (chiffrement en transit) pour les connexions des pilotes et les consoles d'administration.
- Désactivez l'administration à distance ou limitez-la aux réseaux d'administration et aux VPN.

### Durcissement de la configuration

- Changez les ports par défaut et désactivez les utilisateurs d'exemple ou de démonstration.
- Désactivez ou limitez les fonctions qui exécutent du code sur le serveur (`db.eval` de MongoDB, scripts côté serveur).
- Exigez TLS pour les liens de réplication internes quand c'est possible.

### Gestion des secrets

- N'écrivez **pas** les identifiants de base en dur : utilisez un gestionnaire de secrets (Vault, AWS Secrets Manager, Azure Key Vault).
- N'intégrez pas d'identifiants aux images de conteneurs ni aux variables d'environnement visibles dans les journaux de CI.
- Renouvelez régulièrement les identifiants et utilisez des jetons éphémères quand c'est possible.

### Journalisation, surveillance et audit

- Activez les journaux d'audit (tentatives de connexion, actions d'administration, échecs d'authentification).
- Envoyez les journaux vers un SIEM où toute altération est détectable.
- Déclenchez des alertes sur les anomalies (pic de requêtes, requêtes lentes, gros exports de données).
- Surveillez les commandes suspectes (actions d'administration, `$where`, traitements map-reduce).

### Sauvegardes et instantanés

- Chiffrez les sauvegardes au repos et pendant le transfert.
- Limitez l'accès au stockage des sauvegardes.
- Retirez les données personnelles des sauvegardes si la politique l'exige.
- Vérifiez régulièrement les procédures de restauration.

## Liste de contrôle rapide

- Activer l'authentification et le RBAC
- Imposer TLS entre clients et nœuds
- Lier la base à des IP internes, utiliser des réseaux privés
- Utiliser des comptes de service au moindre privilège
- Interdire les opérateurs contrôlés par le client, sauf validation
- Éviter les requêtes brutes et eval sur le serveur
- Ranger les identifiants dans un gestionnaire de secrets et les renouveler
- Durcir la configuration (désactiver les réglages par défaut dangereux)
- Chiffrer et protéger les sauvegardes
- Surveiller et auditer les accès et les actions d'administration
- Tenir la base et les pilotes à jour

## À faire et à éviter

**À faire** :

- Utiliser les objets de requête du pilote plutôt que construire des chaînes.
- Valider les champs fournis par l'utilisateur (colonnes, clés) par liste d'autorisation.
- Restreindre les interfaces d'administration et y exiger la MFA.
- Automatiser les tests de sécurité dans les pipelines CI/CD.

**À éviter** :

- Exposer les ports de la base ou les consoles d'administration sur Internet.
- Accepter des requêtes JSON brutes des clients ou évaluer des chaînes non fiables.
- Utiliser des comptes root ou administrateur pour les connexions de l'application.
- Compter seulement sur le réseau pour protéger des requêtes mal écrites.

## Exemples de pratiques dangereuses (en bref)

- Laisser le client envoyer `{ "$where": "this.balance > 0" }` → exécution de code à distance ou forte charge du processeur.
- Concaténer une entrée utilisateur dans une chaîne de requête ou une commande shell pour les outils de base de données.
- Laisser MongoDB sans protection (sans authentification) à l'écoute sur une IP publique.

## Références

- [MongoDB Security Official Document](https://www.mongodb.com/docs/manual/security/)
- [Security best practices for Amazon DynamoDB](https://docs.aws.amazon.com/amazondynamodb/latest/developerguide/best-practices-security.html)
- [WSTG - Testing for NoSQL Injection](https://owasp.org/www-project-web-security-testing-guide/latest/4-Web_Application_Security_Testing/07-Input_Validation_Testing/05.6-Testing_for_NoSQL_Injection)

---

- Source : [OWASP Cheat Sheet Series, NoSQL Security](https://cheatsheetseries.owasp.org/cheatsheets/NoSQL_Security_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

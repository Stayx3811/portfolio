# Gestion des dépendances vulnérables

## Introduction

Cette fiche propose une approche pour traiter les dépendances tierces vulnérables quand elles sont détectées, selon la situation.

Elle n'est pas centrée sur les outils, mais une partie [outils](#tools) présente des solutions gratuites et commerciales de détection, selon les technologies prises en charge

**Note :**

Ces propositions ne sont pas des recettes miracles qui marchent dans tous les cas, mais elles peuvent servir de base à adapter à votre contexte.

## Contexte

La plupart des projets utilisent des dépendances tierces pour leur confier différentes opérations : génération de documents dans un format donné, communications HTTP, analyse de données, etc.

C'est une bonne approche, car l'équipe se concentre sur le code qui apporte la fonction attendue. L'inconvénient, attendu, est que la sécurité de l'application repose alors aussi sur ces dépendances.

Ces projets en parlent :

- [OWASP TOP 10 2017](https://owasp.org/www-project-top-ten/OWASP_Top_Ten_2017/), au point _[A9 - Using Components with Known Vulnerabilities](https://owasp.org/www-project-top-ten/OWASP_Top_Ten_2017/Top_10-2017_A9-Using_Components_with_Known_Vulnerabilities.html)_.
- [OWASP Application Security Verification Standard Project](https://owasp.org/www-project-application-security-verification-standard/), dans la partie _V14.2 Dependency_.

Un projet doit donc s'assurer que ses dépendances tierces n'ont pas de problème de sécurité et, si elles en ont, l'équipe doit le savoir et appliquer les mesures nécessaires pour protéger l'application.

Il est fortement conseillé d'analyser automatiquement les dépendances dès le début du projet. Ajoutée au milieu ou à la fin, cette tâche peut demander un travail énorme pour traiter tous les problèmes trouvés, peser lourdement sur l'équipe et bloquer l'avancement.

**Note :**

Dans la suite, _équipe de développement_ suppose qu'un membre a les compétences nécessaires en sécurité applicative, ou que l'équipe peut s'adresser à quelqu'un qui les a pour analyser la vulnérabilité.

## Remarque sur la détection

Un problème de sécurité peut être traité de différentes façons après sa découverte.

### 1. Divulgation responsable

Voir une description [ici](https://en.wikipedia.org/wiki/Responsible_disclosure).

Un chercheur découvre une vulnérabilité dans un composant et, avec son fournisseur, fait émettre une [CVE](https://en.wikipedia.org/wiki/Common_Vulnerabilities_and_Exposures) (parfois un identifiant propre au fournisseur, mais la CVE est en général préférée), qui permet de référencer publiquement le problème et sa correction ou son atténuation.

Si le fournisseur ne coopère pas correctement, on peut s'attendre à ceci :

- La CVE est acceptée, mais le fournisseur [refuse de corriger](https://www.excellium-services.com/cert-xlm-advisory/cve-2019-7161/).
- Le plus souvent, sans réponse sous 30 jours, le chercheur procède à une [divulgation complète](#2-full-disclosure).

Ici, la vulnérabilité figure toujours dans la [base mondiale des CVE](https://nvd.nist.gov/vuln/data-feeds), que les outils de détection utilisent en général parmi leurs sources.

### 2. Divulgation complète

Voir une description [ici](https://en.wikipedia.org/wiki/Full_disclosure), dans la partie **Computers**, à propos de **Computer Security**.

Le chercheur décide de publier toutes les informations, y compris le code ou la méthode d'exploitation, sur des services comme la [liste Full Disclosure](https://seclists.org/fulldisclosure/) ou [Exploit-DB](https://www.exploit-db.com).

Il n'y a pas toujours de CVE, donc la vulnérabilité ne figure pas toujours dans la base mondiale. Les outils de détection peuvent la manquer, sauf s'ils utilisent d'autres sources.

## Remarque sur la décision à prendre

Quand un problème est détecté, on peut décider d'accepter le risque. Mais cette décision revient au [directeur des risques](https://en.wikipedia.org/wiki/Chief_risk_officer) (à défaut, au [responsable de la sécurité des systèmes d'information](https://en.wikipedia.org/wiki/Chief_information_security_officer)), sur la base de l'analyse technique de l'équipe de développement (voir la partie _[Cas](#cases)_) et du score [CVSS](https://www.first.org/cvss/user-guide) des CVE.

## Cas de figure

Quand un problème est détecté, l'équipe se trouve dans l'une des situations suivantes, appelées _Cas_ dans cette fiche.

Si la vulnérabilité touche une [dépendance transitive](https://en.wikipedia.org/wiki/Transitive_dependency), agissez sur la dépendance directe du projet, car toucher à une dépendance transitive nuit souvent à la stabilité de l'application.

Agir sur une dépendance transitive demande de comprendre toute la chaîne de relations et d'usages, de la dépendance de premier niveau jusqu'à celle qui est touchée. C'est très long.

### Cas 1

#### Contexte

Le fournisseur a publié une version corrigée du composant.

#### Conditions idéales

Des tests automatisés (unitaires, d'intégration, fonctionnels ou de sécurité) couvrent les fonctions qui utilisent la dépendance, et permettent de vérifier qu'elles marchent.

#### Démarche

**Étape 1 :**

Mettez à jour la dépendance dans un environnement de test.

**Étape 2 :**

Lancez les tests. Deux issues possibles :

- Tous les tests réussissent : la mise à jour peut partir en production.
- Un ou plusieurs tests échouent, pour l'une de ces raisons :
    - Certains appels de fonctions ont changé (signature, argument, paquet, etc.). L'équipe adapte son code à la nouvelle bibliothèque, puis relance les tests.
    - La nouvelle version est techniquement incompatible (elle demande un environnement d'exécution plus récent, par exemple). Il faut alors :
    1. Signaler le problème au fournisseur.
    2. Appliquer le [cas 2](#case-2) en attendant sa réponse.

### Cas 2

#### Contexte

Le fournisseur annonce que la correction prendra du temps, et qu'aucune version corrigée ne sera disponible avant des mois.

#### Conditions idéales

Il peut communiquer à l'équipe :

- Le code d'exploitation.
- La liste des fonctions touchées.
- Un contournement qui empêche l'exploitation.

#### Démarche

**Étape 1 :**

Si un contournement est fourni, appliquez-le et validez-le en test, puis déployez-le en production.

S'il a donné la liste des fonctions touchées, entourez leurs appels d'un code protecteur qui vérifie que les données en entrée et en sortie sont sûres.

Des équipements comme un pare-feu applicatif web (WAF) peuvent aussi protéger les applications internes, en validant les paramètres et avec des règles de détection propres à ces bibliothèques. Cette fiche se concentre toutefois sur l'application, pour corriger au plus près de la source.

_Exemple en Java, où la fonction touchée a une faille d'[exécution de code à distance](https://www.netsparker.com/blog/web-security/remote-code-evaluation-execution/) :_

```java
public void callFunctionWithRCEIssue(String externalInput){
    //Apply input validation on the external input using regex
    if(Pattern.matches("[a-zA-Z0-9]{1,50}", externalInput)){
        //Call the flawed function using safe input
        functionWithRCEIssue(externalInput);
    }else{
        //Log the detection of exploitation
        SecurityLogger.warn("Exploitation of the RCE issue XXXXX detected !");
        //Raise an exception leading to a generic error send to the client...
    }
}
```

Si le fournisseur n'a rien communiqué, appliquez le [cas 3](#case-3) en sautant l'_étape 2_ de ce cas. On suppose ici que la [CVE](https://en.wikipedia.org/wiki/Common_Vulnerabilities_and_Exposures), au moins, est connue.

**Étape 2 :**

Si le fournisseur a donné le code d'exploitation et que vous avez entouré la bibliothèque ou le code vulnérable d'une protection, exécutez-le pour vérifier que la bibliothèque est désormais sûre et n'affecte plus l'application.

Si l'application a des tests automatisés (unitaires, d'intégration, fonctionnels ou de sécurité), lancez-les pour vérifier que la protection ne nuit pas à sa stabilité.

Ajoutez un commentaire dans le _README_ du projet, pour expliquer que le problème (avec sa [CVE](https://en.wikipedia.org/wiki/Common_Vulnerabilities_and_Exposures)) est traité en attendant une version corrigée, car l'outil de détection continuera de donner l'alerte.

**Note :** vous pouvez ajouter la dépendance à la liste des exceptions, mais seulement pour la [CVE](https://en.wikipedia.org/wiki/Common_Vulnerabilities_and_Exposures) concernée, car une dépendance peut avoir plusieurs vulnérabilités, chacune avec sa [CVE](https://en.wikipedia.org/wiki/Common_Vulnerabilities_and_Exposures).

### Cas 3

#### Contexte

Le fournisseur annonce qu'il ne peut pas corriger : aucune version corrigée ne sortira (cela vaut aussi s'il ne veut pas corriger ou ne répond pas).

L'équipe n'a alors que la [CVE](https://en.wikipedia.org/wiki/Common_Vulnerabilities_and_Exposures).

**Notes :**

- Ce cas est vraiment complexe et long. C'est en général le dernier recours.
- Si la dépendance est une bibliothèque open source, l'équipe peut créer un correctif et une [pull request](https://help.github.com/en/articles/about-pull-requests) : elle protège ainsi son application à la source et aide les autres.

#### Conditions idéales

Rien de particulier, car il faut ici _corriger soi-même_.

#### Démarche

**Étape 1 :**

Si vous êtes dans ce cas pour l'une des raisons suivantes, cherchez en parallèle un autre composant mieux maintenu. Si c'est un composant commercial avec support, **faites pression** sur le fournisseur avec l'aide du [directeur des risques](https://en.wikipedia.org/wiki/Chief_risk_officer) (à défaut, du [responsable de la sécurité des systèmes d'information](https://en.wikipedia.org/wiki/Chief_information_security_officer)) :

- Le fournisseur ne veut pas corriger.
- Le fournisseur ne répond pas.

Dans tous les cas, il faut traiter la vulnérabilité tout de suite.

**Étape 2 :**

Comme on connaît la dépendance vulnérable, on sait où elle est utilisée. Si elle est transitive, l'[IDE](https://en.wikipedia.org/wiki/Integrated_development_environment) ou le gestionnaire de dépendances (Maven, Gradle, NuGet, npm, etc.) permet de trouver la dépendance de premier niveau qui l'utilise. L'IDE sert aussi à repérer les appels à la dépendance.

Repérer ces appels n'est que la première étape. L'équipe ne sait pas encore quel type de correctif appliquer.

Le contenu de la CVE indique le type de vulnérabilité. La propriété `description` donne la réponse : injection SQL, exécution de code à distance, Cross-Site Scripting, Cross-Site Request Forgery, etc.

Avec ces deux éléments, l'équipe sait quel correctif appliquer (le code protecteur du [cas 2](#case-2)) et où l'ajouter.

_Exemple :_

Une application utilise l'API Jackson dans une version exposée à la [CVE-2016-3720](https://nvd.nist.gov/vuln/detail/CVE-2016-3720).

La description de la CVE est la suivante :

```text
XML external entity (XXE) vulnerability in XmlMapper in the Data format extension for Jackson
(aka jackson-dataformat-xml) allows attackers to have unspecified impact via unknown vectors.
```

L'équipe en déduit qu'il faut ajouter une [validation préalable des données XML](xml-external-entity-prevention.md) passées à l'API Jackson, pour éviter une vulnérabilité [XML external entity (XXE)](https://www.acunetix.com/blog/articles/xml-external-entity-xxe-vulnerabilities/).

**Étape 3 :**

Si possible, créez un test unitaire qui imite la vulnérabilité, pour vérifier que le correctif est efficace et qu'il reste en place pendant toute l'évolution du projet.

Si l'application a des tests automatisés (unitaires, d'intégration, fonctionnels ou de sécurité), lancez-les pour vérifier que le correctif ne nuit pas à sa stabilité.

### Cas 4

#### Contexte

La dépendance vulnérable est découverte dans l'une de ces situations, sans que le fournisseur connaisse la vulnérabilité :

- Par une divulgation complète publiée sur Internet.
- Pendant un test d'intrusion.

#### Conditions idéales

Le fournisseur coopère avec vous une fois informé.

#### Démarche

**Étape 1 :**

Informez le fournisseur en lui transmettant la publication.

**Étape 2 :**

Avec les informations de la publication ou du pentester, appliquez le [cas 2](#case-2) si le fournisseur coopère, sinon le [cas 3](#case-3). Au lieu d'analyser la CVE, l'équipe analyse la publication ou le retour du pentester.

## Outils

Voici plusieurs outils qui analysent les dépendances d'un projet à la recherche de vulnérabilités.

Au moment de choisir un outil, vérifiez qu'il :

- Utilise plusieurs sources fiables, pour couvrir les deux modes de divulgation.
- Permet de marquer un problème comme [faux positif](https://www.whitehatsec.com/glossary/content/false-positive).

- Gratuits
    - [OWASP Dependency Check](https://owasp.org/www-project-dependency-check/):
        - Prise en charge complète : Java, .Net.
        - Prise en charge expérimentale : Python, Ruby, PHP (composer), NodeJS, C, C++.
    - [NPM Audit](https://docs.npmjs.com/cli/audit)
        - Prise en charge complète : NodeJS, JavaScript.
        - Rapport HTML disponible avec ce [module](https://www.npmjs.com/package/npm-audit-html).
    - [OWASP Dependency Track](https://dependencytrack.org/) permet de gérer les dépendances vulnérables de toute une organisation.
    - [Trivy](https://github.com/aquasecurity/trivy)
        - Prise en charge complète : système de base, Java, NodeJS, JavaScript, Ruby, Python, Go, .NET, Rust, PHP, Dart, Swift
        - Cibles : Kubernetes (nœuds et conteneurs), Docker (nœuds et conteneurs), système de fichiers, dépôts Git, images cloud
    - [Grype](https://github.com/anchore/grype)
        - Prise en charge complète des principaux langages, avec une analyse fondée sur le SBOM
        - Cibles : images de conteneurs, systèmes de fichiers et SBOM produits par [Syft](https://github.com/anchore/syft)
- Commerciaux
    - [Snyk](https://snyk.io/) (open source, offre gratuite disponible) :
        - [Prise en charge complète](https://snyk.io/docs/) de nombreux langages et gestionnaires de paquets.
    - [JFrog XRay](https://jfrog.com/xray/):
        - [Prise en charge complète](https://jfrog.com/integration/) de nombreux langages et gestionnaires de paquets.
    - [Renovate](https://renovatebot.com) (repère les dépendances anciennes) :
        - [Prise en charge complète](https://renovatebot.com/docs/) de nombreux langages et gestionnaires de paquets.
    - [Requires.io](https://requires.io/) (repère les dépendances anciennes, open source, offre gratuite disponible) :
        - [Prise en charge complète](https://requires.io/features/) : Python uniquement.

---

- Source : [OWASP Cheat Sheet Series, Vulnerable Dependency Management](https://cheatsheetseries.owasp.org/cheatsheets/Vulnerable_Dependency_Management_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

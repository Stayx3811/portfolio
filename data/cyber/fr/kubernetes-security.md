# Sécurité Kubernetes

## Vue d'ensemble

Cette fiche donne un point de départ pour sécuriser un cluster Kubernetes. Elle est divisée ainsi :

- Recevoir des alertes sur les mises à jour de Kubernetes
- INTRODUCTION : qu'est-ce que Kubernetes ?
- Sécuriser les hôtes Kubernetes
- Sécuriser les composants Kubernetes
- Utiliser le tableau de bord Kubernetes
- Bonnes pratiques Kubernetes : phase de construction
- Bonnes pratiques Kubernetes : phase de déploiement
- Bonnes pratiques Kubernetes : phase d'exécution

Pour en savoir plus sur Kubernetes, voir l'annexe.

## Recevoir les alertes de sécurité et signaler des vulnérabilités

Rejoignez le groupe kubernetes-announce (<https://kubernetes.io/docs/reference/issues-security/security/>) pour recevoir les annonces de sécurité par e-mail. La page de signalement (<https://kubernetes.io/docs/reference/issues-security/security>) explique comment signaler une vulnérabilité.

## INTRODUCTION : qu'est-ce que Kubernetes ?

Kubernetes est un moteur open source d'orchestration de conteneurs, qui automatise le déploiement, la mise à l'échelle et la gestion d'applications en conteneurs. Le projet est hébergé par la Cloud Native Computing Foundation (CNCF).

Déployer Kubernetes crée un cluster : un ensemble de machines de travail, appelées nœuds, qui font tourner des applications en conteneurs. Le plan de contrôle gère les nœuds et les pods du cluster.

### Composants du plan de contrôle

Les composants du plan de contrôle prennent les décisions globales du cluster, et détectent ses événements pour y répondre. Ce sont notamment kube-apiserver, etcd, kube-scheduler, kube-controller-manager et cloud-controller-manager.

**Composant :** kube-apiserver  
**Description :** expose l'API Kubernetes. Le serveur d'API est la façade du plan de contrôle.

**Composant :** etcd  
**Description :** base clé-valeur cohérente et hautement disponible, où Kubernetes stocke toutes les données du cluster.

**Composant :** kube-scheduler  
**Description :** repère les nouveaux pods sans nœud attribué et choisit le nœud où les faire tourner.

**Composant :** kube-controller-manager  
**Description :** fait tourner les contrôleurs. Chacun est en théorie un processus séparé mais, pour simplifier, ils sont tous compilés en un seul binaire et tournent dans un seul processus.

**Composant :** cloud-controller-manager  
**Description :** relie le cluster à l'API de votre fournisseur cloud, et sépare les composants qui parlent à cette plateforme de ceux qui ne parlent qu'au cluster.

### Composants des nœuds

Ils tournent sur chaque nœud, maintiennent les pods en marche et fournissent l'environnement d'exécution Kubernetes. Ce sont kubelet, kube-proxy et l'environnement d'exécution des conteneurs.

**Composant :** kubelet  
**Description :** agent présent sur chaque nœud du cluster. Il s'assure que les conteneurs tournent dans un pod.

**Composant :** kube-proxy  
**Description :** proxy réseau présent sur chaque nœud, qui met en œuvre une partie de la notion de Service Kubernetes.

**Conteneur :** runtime (environnement d'exécution)  
**Description :** logiciel chargé de faire tourner les conteneurs |

## PARTIE 1 : sécuriser les hôtes Kubernetes

Kubernetes se déploie de plusieurs façons : sur du matériel nu, sur site ou dans le cloud public (installation personnalisée sur des machines virtuelles OU service géré). Il est conçu pour être très portable : on peut facilement migrer ses charges de travail et passer d'une installation à l'autre.

Cette souplesse, qui lui permet de s'adapter à beaucoup de situations, est aussi une faiblesse pour la sécurité. Les ingénieurs qui déploient la plateforme doivent connaître tous les vecteurs d'attaque et vulnérabilités possibles de leurs clusters.

Pour durcir les hôtes, nous conseillons d'installer la dernière version du système d'exploitation, de le durcir, de gérer les correctifs et la configuration, de mettre en place les règles de pare-feu essentielles et des mesures propres au centre de données.

### Mettre à jour Kubernetes

Personne ne peut suivre tous les vecteurs d'attaque possibles. La première et la meilleure défense est donc de toujours utiliser la dernière version stable de Kubernetes.

Si vous trouvez une vulnérabilité dans un conteneur en marche, mettez à jour l'image source et redéployez. **Évitez de modifier directement un conteneur en marche, cela peut rompre le lien entre l'image et le conteneur.**

```
Example: apt-update
```

**Mettre à jour les conteneurs est très facile avec les mises à jour progressives (rolling updates) de Kubernetes, qui remplacent peu à peu les images d'une application en marche par leur dernière version.**

#### Calendrier des versions de Kubernetes

Le projet maintient des branches pour les trois dernières versions mineures, et y reporte les correctifs applicables, dont ceux de sécurité, selon leur gravité et leur faisabilité. Des versions correctives sortent régulièrement de ces branches, avec des versions urgentes si nécessaire. Il est donc toujours conseillé de passer à la dernière version stable. Pour les détails, voir la politique d'écart de versions : <https://kubernetes.io/docs/setup/release/version-skew-policy/>.

Plusieurs techniques, comme les mises à jour progressives et la migration de groupes de nœuds, permettent une mise à jour avec peu d'interruption.

--

## PARTIE 2 : sécuriser les composants Kubernetes

Cette partie couvre les sujets suivants :

- Sécuriser le tableau de bord Kubernetes
- Restreindre l'accès à etcd (important)
- Contrôler l'accès réseau aux ports sensibles
- Contrôler l'accès à l'API Kubernetes
- Mettre en place le contrôle d'accès par rôles dans Kubernetes
- Limiter l'accès aux kubelets

--

### Sécuriser le tableau de bord Kubernetes

Le tableau de bord est une application web de gestion du cluster. Il n'en fait pas partie : c'est à son propriétaire de l'installer. Il existe donc beaucoup de tutoriels, dont la plupart créent malheureusement un compte de service aux privilèges très élevés. C'est ainsi que Tesla et d'autres ont été piratés, par un tableau de bord K8s mal configuré. (Référence : des ressources cloud de Tesla piratées pour miner de la cryptomonnaie, <https://arstechnica.com/information-technology/2018/02/tesla-cloud-resources-are-hacked-to-run-cryptocurrency-mining-malware/>)

Pour empêcher les attaques par le tableau de bord :

- Ne l'exposez pas au public sans authentification supplémentaire. Un outil aussi puissant n'a pas à être accessible hors de votre réseau local
- Activez le contrôle d'accès par rôles (voir plus bas), pour limiter le compte de service qu'il utilise
- Ne donnez pas de privilèges élevés au compte de service du tableau de bord
- Accordez les permissions par utilisateur, pour que chacun ne voie que ce qu'il doit voir
- Si vous utilisez des règles réseau, vous pouvez bloquer les requêtes vers le tableau de bord, même depuis les pods internes (cela n'affecte pas le tunnel de kubectl proxy)
- Avant la version 1.8, le tableau de bord avait un compte de service avec tous les privilèges : vérifiez qu'il ne reste aucune liaison de rôle vers cluster-admin.
- Déployez-le derrière un proxy inverse avec authentification multifacteur, avec des `id_tokens` OIDC intégrés ou la fonction Impersonation de Kubernetes. Le tableau de bord utilise alors les identifiants de l'utilisateur et non un `ServiceAccount` privilégié. Cela marche sur site comme avec un cluster cloud géré.

--

### Restreindre l'accès à etcd (IMPORTANT)

etcd est un composant critique, qui stocke les états et les secrets. Il doit être protégé différemment du reste du cluster. Un accès en écriture à l'etcd du serveur d'API équivaut à un accès root sur tout le cluster, et même un accès en lecture permet assez facilement une élévation de privilèges.

L'ordonnanceur Kubernetes cherche dans etcd les définitions de pods sans nœud, puis les envoie à un kubelet disponible. C'est le serveur d'API qui valide les pods avant de les écrire dans etcd : un utilisateur malveillant qui écrit directement dans etcd peut donc contourner beaucoup de mécanismes de sécurité, comme les PodSecurityPolicies.

Utilisez toujours des identifiants forts entre les serveurs d'API et etcd, comme une authentification mutuelle par certificats TLS clients. Il est souvent conseillé d'isoler les serveurs etcd derrière un pare-feu accessible aux seuls serveurs d'API.

#### Limiter l'accès à l'instance etcd principale

Permettre à d'autres composants du cluster de lire ou d'écrire dans tout l'espace de clés de l'etcd principal revient à leur donner un accès cluster-admin. Il est fortement conseillé d'utiliser des instances etcd séparées pour eux, ou des ACL etcd qui limitent leur accès à une partie des clés.

--

### Contrôler l'accès réseau aux ports sensibles

Il est fortement conseillé de configurer l'authentification et l'autorisation sur le cluster et ses nœuds. Les clusters Kubernetes écoutent en général sur des ports bien connus et reconnaissables : un attaquant les repère plus facilement.

Voici les ports par défaut de Kubernetes. Vérifiez que votre réseau en bloque l'accès, et envisagez sérieusement de limiter l'accès au serveur d'API aux réseaux de confiance.

**Nœud(s) du plan de contrôle :**

| Protocole | Plage de ports | Rôle |
| -------- | ---------- | ----------------------- |
| TCP | 6443 | Serveur d'API Kubernetes |
| TCP | 2379-2380 | API client du serveur etcd |
| TCP | 10250 | API kubelet |
| TCP | 10259 | kube-scheduler |
| TCP | 10257 | kube-controller-manager |
| TCP | 10255 | API kubelet en lecture seule |

**Nœuds de travail :**

| Protocole | Plage de ports | Rôle |
| -------- | ----------- | ---------------------- |
| TCP | 10248 | API Healthz de kubelet |
| TCP | 10249 | API de métriques de kube-proxy |
| TCP | 10250 | API kubelet |
| TCP | 10255 | API kubelet en lecture seule |
| TCP | 10256 | API Healthz de kube-proxy |
| TCP | 30000-32767 | Services NodePort |

--

### Contrôler l'accès à l'API Kubernetes

La première ligne de défense de Kubernetes consiste à limiter et à sécuriser les requêtes à l'API, puisqu'elles servent à piloter la plateforme. Voir la documentation : <https://kubernetes.io/docs/reference/access-authn-authz/controlling-access/>.

Cette partie couvre :

- Comment Kubernetes gère l'autorisation de l'API
- Authentification externe pour l'API Kubernetes (conseillée)
- Authentification intégrée de l'API Kubernetes (déconseillée)
- Mettre en place l'accès par rôles dans Kubernetes
- Limiter l'accès aux kubelets

--

#### Comment Kubernetes gère l'autorisation de l'API

Dans Kubernetes, il faut être authentifié (connecté) avant que la requête puisse être autorisée (permission accordée), et Kubernetes attend les attributs habituels des requêtes REST. Les systèmes de contrôle d'accès de l'entreprise ou du fournisseur cloud, qui gèrent peut-être d'autres API, fonctionnent donc avec l'autorisation Kubernetes.

Quand le serveur d'API autorise une requête, les permissions sont refusées par défaut. Il compare tous les attributs de la requête à toutes les politiques, puis autorise ou refuse. Chaque partie de la requête doit être permise par une politique.

--

#### Authentification externe pour l'API Kubernetes (CONSEILLÉE)

Les mécanismes internes d'authentification de Kubernetes étant faibles, nous conseillons vivement une méthode externe pour les grands clusters et ceux de production.

- [OpenID Connect](https://kubernetes.io/docs/reference/access-authn-authz/authentication/#openid-connect-tokens) (OIDC) permet d'externaliser l'authentification, d'utiliser des jetons de courte durée et de s'appuyer sur des groupes centralisés pour l'autorisation.
- Les distributions gérées comme GKE, EKS et AKS prennent en charge l'authentification avec les identifiants de leur IAM respectif.
- [Kubernetes Impersonation](https://kubernetes.io/docs/reference/access-authn-authz/authentication/#user-impersonation) fonctionne avec les clusters cloud gérés et sur site. Il externalise l'authentification sans avoir accès aux paramètres du serveur d'API.

Au-delà du système d'authentification choisi, considérez l'accès à l'API comme privilégié et exigez l'authentification multifacteur (MFA) pour tous les utilisateurs.

Pour en savoir plus, voir la documentation de référence : <https://kubernetes.io/docs/reference/access-authn-authz/authentication>.

--

#### Options d'authentification intégrée de l'API Kubernetes (DÉCONSEILLÉES)

Kubernetes propose plusieurs mécanismes internes d'authentification, mais ils ne conviennent en général qu'aux clusters petits ou hors production. Voici chacun d'eux et pourquoi l'éviter.

- [Static Token File](https://kubernetes.io/docs/reference/access-authn-authz/authentication/#static-token-file) : l'authentification utilise des jetons en clair, stockés dans un fichier CSV sur les nœuds du serveur d'API. ATTENTION : les identifiants de ce fichier ne peuvent pas être modifiés sans redémarrer le serveur d'API.

- [X509 Client Certs](https://kubernetes.io/docs/reference/access-authn-authz/authentication/#x509-client-certs) : ces certificats sont disponibles, mais ne conviennent pas à la production, car Kubernetes ne gère [pas la révocation des certificats](https://github.com/kubernetes/kubernetes/issues/18982). On ne peut donc pas modifier ni révoquer ces identifiants sans changer la clé de l'autorité racine et réémettre tous les certificats du cluster.

- [Service Accounts Tokens](https://kubernetes.io/docs/reference/access-authn-authz/authentication/#service-account-tokens) : ces jetons permettent aussi de s'authentifier. Ils sont surtout prévus pour que les charges du cluster s'authentifient auprès du serveur d'API, mais peuvent aussi servir à des utilisateurs.

--

### Mettre en place le contrôle d'accès par rôles dans Kubernetes

Le contrôle d'accès par rôles (RBAC) règle l'accès aux ressources selon le rôle de chaque utilisateur dans l'organisation. Kubernetes a heureusement un composant RBAC intégré, avec des rôles par défaut qui définissent les responsabilités selon les actions possibles. Utilisez ensemble les autorisations Node et RBAC, avec le plugin d'admission NodeRestriction.

Le composant RBAC associe un utilisateur ou un groupe à un ensemble de permissions liées à des rôles. Ces permissions combinent des verbes (get, create, delete) et des ressources (pods, services, nodes), pour un espace de noms ou tout le cluster. Il s'appuie sur le groupe d'API rbac.authorization.k8s.io, ce qui permet de configurer les politiques dynamiquement par l'API Kubernetes.

Pour activer RBAC, lancez le serveur d'API avec l'option --authorization-mode et une liste séparée par des virgules qui contient RBAC, par exemple :

```bash
kube-apiserver --authorization-mode=Example,RBAC --other-options --more-options
```

Pour des exemples détaillés, voir la documentation : <https://kubernetes.io/docs/reference/access-authn-authz/rbac>

--

### Limiter l'accès aux kubelets

Les kubelets exposent des points d'accès HTTPS qui donnent un contrôle étendu sur le nœud et les conteneurs. Par défaut, cette API accepte des accès non authentifiés. Un cluster de production doit activer l'authentification et l'autorisation des kubelets.

Pour en savoir plus, voir la documentation : <https://kubernetes.io/docs/reference/access-authn-authz/kubelet-authn-authz/>

--

## PARTIE 3 : bonnes pratiques Kubernetes, phase de construction

Pendant la phase de construction, sécurisez vos images de conteneurs : construisez des images sûres et analysez-les à la recherche de vulnérabilités connues.

--

### Qu'est-ce qu'une image de conteneur ?

Une image de conteneur (CI) est un paquet immuable, léger et autonome qui contient tout ce qu'il faut pour faire tourner une application : code, environnement d'exécution, bibliothèques, configuration et outils système. Les images sont faites de couches en lecture seule, portables d'un hôte à l'autre, mais partagent le noyau de l'hôte. Voir Docker : qu'est-ce qu'un conteneur ? (<https://www.docker.com/resources/what-container>).

Vos images doivent partir d'une image de base approuvée et sûre, analysée et surveillée régulièrement. Mettez en place des règles strictes sur la construction des images et leur stockage dans des registres de confiance.

--

#### Tenir les images à jour

Vérifiez que vos images (et les outils tiers qu'elles contiennent) sont à jour et utilisent les dernières versions de leurs composants.

--

### N'utiliser que des images autorisées

Télécharger et lancer des images de source inconnue est très dangereux. Ne laissez tourner que des images conformes à la politique de l'organisation, sinon vous risquez de lancer des conteneurs vulnérables, voire malveillants.

--

### Utiliser un pipeline CI pour contrôler et repérer les vulnérabilités

Le registre de conteneurs centralise toutes les images du système. Il peut être public ou privé. Nous conseillons de stocker les images approuvées dans un registre privé, et de n'y pousser que celles-ci : le nombre d'images qui entrent dans votre pipeline devient une petite fraction des centaines de milliers d'images publiques.

Nous conseillons aussi vivement un pipeline CI qui intègre une évaluation de sécurité (comme une analyse de vulnérabilités) à la construction. Il doit contrôler tout le code approuvé pour la production et utilisé dans les images. Une fois construite, l'image est analysée ; si aucun problème n'est trouvé, elle est poussée vers un registre privé, puis déployée. Si l'évaluation rejette du code, le pipeline doit échouer : vous repérez ainsi les images à problème et les empêchez d'entrer dans le registre.

Beaucoup de dépôts de code proposent une analyse (par exemple [Github](https://docs.github.com/en/code-security/supply-chain-security), [GitLab](https://docs.gitlab.com/ee/user/application_security/container_scanning/index.html)), et beaucoup d'outils CI s'intègrent à des analyseurs open source comme [Trivy](https://github.com/aquasecurity/trivy) ou [Grype](https://github.com/anchore/grype).

Des plugins d'autorisation d'images sont en développement pour Kubernetes, afin d'empêcher la livraison d'images non autorisées. Voir la PR <https://github.com/kubernetes/kubernetes/pull/27129>.

--

### Réduire les fonctions de toutes les images

Google et d'autres géants du numérique limitent strictement depuis des années le code de leurs conteneurs. Les analyseurs (de CVE, par exemple) remontent alors moins de bruit, et il n'y a que le nécessaire dont il faut établir la provenance.

Envisagez des images minimales, comme les images distroless (voir plus bas). Si c'est impossible, n'y mettez ni gestionnaire de paquets ni shell, car ils peuvent avoir des vulnérabilités inconnues. Si vous devez absolument ajouter des paquets système, retirez le gestionnaire à une étape ultérieure de la construction.

--

#### Utiliser des images distroless ou vides quand c'est possible

Les images distroless réduisent beaucoup la surface d'attaque : elles n'ont pas de shell et contiennent moins de paquets que les autres. Pour en savoir plus : <https://github.com/GoogleContainerTools/distroless>.

Une image vide est idéale pour les langages compilés statiquement comme Go. La surface d'attaque y est vraiment minimale : seulement votre code !

Pour en savoir plus : <https://hub.docker.com/_/scratch>

---

## PARTIE 4 : bonnes pratiques Kubernetes, phase de déploiement

Une fois l'infrastructure en place, configurez-la de façon sûre avant de déployer la moindre charge. Gardez une visibilité sur les images déployées et la façon dont elles le sont, sinon vous ne pourrez pas repérer les violations de vos règles ni y répondre. Avant le déploiement, votre système doit pouvoir vous dire :

- **Ce qui est déployé** : l'image utilisée, avec ses composants ou ses vulnérabilités, et les pods à déployer.
- **Où ce sera déployé** : quels clusters, espaces de noms et nœuds.
- **Comment c'est déployé** : en mode privilégié ou non, avec quels autres déploiements il peut communiquer, et le contexte de sécurité du pod éventuel.
- **À quoi il a accès** : secrets, volumes et autres composants de l'infrastructure, comme l'hôte ou l'API de l'orchestrateur.
- **Est-ce conforme ?** : respecte-t-il vos politiques et exigences de sécurité ?

--

### Isoler les ressources Kubernetes avec des espaces de noms

Les espaces de noms (namespaces) permettent de créer des partitions logiques, de séparer vos ressources et de limiter la portée des permissions.

--

#### Définir l'espace de noms d'une requête

Pour définir l'espace de noms de la requête en cours, utilisez l'option --namespace, comme dans ces exemples :

```bash
kubectl run nginx --image=nginx --namespace=<insert-namespace-name-here>
kubectl get pods --namespace=<insert-namespace-name-here>
```

--

#### Définir l'espace de noms préféré

Vous pouvez enregistrer durablement l'espace de noms de toutes les commandes kubectl suivantes dans ce contexte :

```bash
kubectl config set-context --current --namespace=<insert-namespace-name-here>
```

Vérifiez-le ensuite avec cette commande :

```bash
kubectl config view --minify | grep namespace:
```

Pour en savoir plus sur les espaces de noms : <https://kubernetes.io/docs/concepts/overview/working-with-objects/namespaces>

--

### Contrôler la provenance des images avec ImagePolicyWebhook

Nous conseillons vivement le contrôleur d'admission ImagePolicyWebhook pour empêcher l'usage d'images non approuvées, rejeter les pods qui en utilisent, et refuser :

- Les images qui n'ont pas été analysées récemment
- Les images dont l'image de base n'est pas explicitement autorisée
- Les images de registres non sûrs

Pour en savoir plus sur ce webhook : <https://kubernetes.io/docs/reference/access-authn-authz/admission-controllers/#imagepolicywebhook>

--

### Analyser les vulnérabilités en continu

De nouvelles vulnérabilités sont découvertes sans cesse : vous ne savez pas toujours si vos conteneurs ont des CVE récentes ou des paquets obsolètes. Analysez donc régulièrement en production vos propres conteneurs (construits et déjà analysés par vous) et ceux de tiers (venant de dépôts et fournisseurs de confiance).

Des projets open source comme [Trivy](https://github.com/aquasecurity/trivy), [Grype](https://github.com/anchore/grype) et [Clair](https://github.com/quay/clair) aident à repérer les vulnérabilités et à les classer par priorité.

--

### Appliquer un contexte de sécurité aux pods et aux conteneurs

Le contexte de sécurité est une propriété du fichier yaml de déploiement, qui règle les paramètres de sécurité des pods, conteneurs et volumes. Appliquez-le dans toute l'infrastructure. Bien utilisé partout, il élimine des classes entières d'attaques fondées sur un accès privilégié. Par exemple, un système de fichiers racine en lecture seule arrête toute attaque qui doit installer un logiciel ou écrire sur le disque.

N'accordez que les privilèges nécessaires au fonctionnement des conteneurs et volumes. Quelques paramètres importants :

Réglages du contexte de sécurité :

1. SecurityContext->**runAsNonRoot**  
   Description : indique que les conteneurs doivent tourner avec un utilisateur non root.

2. SecurityContext->**Capabilities**  
   Description : règle les capabilities Linux attribuées au conteneur.

3. SecurityContext->**readOnlyRootFilesystem**  
   Description : indique si un conteneur peut écrire dans le système de fichiers racine.

4. PodSecurityContext->**runAsNonRoot**  
   Description : empêche de lancer un conteneur avec l'utilisateur « root » dans le pod |

#### Exemple : une définition de pod avec des paramètres de contexte de sécurité

```yaml
apiVersion: v1

kind: Pod
metadata:
  name: hello-world
spec:
  containers:
  # specification of the pod’s containers
  # ...
  # ...
  # Security Context
  securityContext:
    readOnlyRootFilesystem: true
    runAsNonRoot: true
```

Pour en savoir plus sur le contexte de sécurité des pods : <https://kubernetes.io/docs/tasks/configure-pod-container/security-context>

--

### Évaluer en continu les privilèges des conteneurs

Nous conseillons vivement d'appliquer le moindre privilège à tous les conteneurs, car votre risque dépend beaucoup de leurs capabilities, liaisons de rôles et privilèges. Chaque conteneur ne doit avoir que le minimum nécessaire à sa fonction.

#### Imposer les niveaux de privilège avec les Pod Security Standards et le contrôleur d'admission intégré

Avec les Pod Security Standards et le contrôleur Pod Security Admission, l'administrateur du cluster impose des exigences sur les champs `securityContext` des pods. Il existe trois profils :

- **Privileged** : aucune restriction, élévations de privilèges connues permises. Prévu pour les charges système et d'infrastructure qui ont besoin de privilèges. Tous les réglages securityContext sont permis
- **Baseline** : restrictions minimales, conçues pour les charges courantes tout en empêchant les élévations de privilèges connues. Destiné aux développeurs et exploitants d'applications non critiques. Les réglages les plus dangereux, comme securityContext.privileged, hostPID, hostPath et hostIPC, sont interdits.
- **Restricted** : le profil le plus strict, qui impose les bonnes pratiques actuelles de durcissement au prix d'une certaine compatibilité. Destiné aux charges critiques et aux utilisateurs non fiables. Il reprend toutes les règles de baseline et y ajoute des exigences bien plus fortes, comme le retrait de toutes les capabilities et runAsNotRoot.

Les réglages de chaque profil sont détaillés [ici](https://kubernetes.io/docs/concepts/security/pod-security-standards/#profile-details).

Le contrôleur Pod Security Admission peut imposer une politique, journaliser ses violations ou émettre un avertissement. Les modes `audit` et `warn` permettent de voir si un profil empêcherait le déploiement d'un pod en mode `enforce`.

Voici un espace de noms qui n'autorise que les pods conformes au profil restricted :

```yaml
apiVersion: v1
kind: Namespace
metadata:
  name: policy-test
  labels:    
    pod-security.kubernetes.io/enforce: restricted
    pod-security.kubernetes.io/audit: restricted
    pod-security.kubernetes.io/warn: restricted
```

Organisez bien les espaces de noms du cluster et leurs politiques. N'autorisez le profil privileged que là où il est absolument nécessaire, par exemple pour des services critiques qui ont besoin d'accéder à l'hôte. Donnez à chaque espace le profil le plus bas possible compatible avec son niveau de risque.

Si vous avez besoin de règles plus fines que ces trois profils (Privileged, Baseline, Restricted), utilisez un contrôleur d'admission tiers comme OPA Gatekeeper ou Kyverno, ou la Validating Admission Policy intégrée.

#### Régler les attributs de sécurité des pods, dont les niveaux de privilège, avec les Pod Security Policies

> **Attention**  
> Kubernetes a abandonné les Pod Security Policies au profit des Pod Security Standards et du contrôleur Pod Security Admission, et les a retirées en v1.25. Utilisez plutôt ces derniers.

Toute politique de sécurité doit prévoir que :

- Les processus de l'application ne tournent pas en root.
- L'élévation de privilèges est interdite.
- Le système de fichiers racine est en lecture seule.
- Le montage /proc par défaut (masqué) est utilisé.
- Le réseau et l'espace de processus de l'hôte ne sont PAS utilisés : avec `hostNetwork: true`, les NetworkPolicies sont ignorées, car le pod utilise le réseau de l'hôte.
- Les capabilities Linux inutiles sont retirées.
- Les options SELinux servent à un contrôle plus fin des processus.
- Chaque application a son propre compte de service Kubernetes.
- Un conteneur qui n'a pas besoin de l'API Kubernetes ne monte pas les identifiants du compte de service.

Pour en savoir plus sur les Pod Security Policies : <https://kubernetes.io/docs/concepts/policy/pod-security-policy/>.

--

### Renforcer la sécurité avec un maillage de services

Un maillage de services (service mesh) est une couche d'infrastructure qui gère les communications entre services de façon rapide, sûre et fiable, et réduit la complexité des microservices. Il offre une manière uniforme de les sécuriser, de les relier et de les surveiller, et résout bien les problèmes d'exploitation.

#### Avantages d'un maillage de services

Ses avantages :

1. Observabilité

Il produit des traces et des métriques qui aident à comprendre le système et à trouver vite la cause d'un problème.

2. Fonctions de sécurité spécialisées

Bien mis en place, il repère vite un trafic malveillant qui entre dans le cluster et protège les services internes. Il aide aussi à gérer la sécurité avec mTLS, le contrôle des entrées et sorties, etc.

3. Sécuriser les microservices avec mTLS

Sécuriser des microservices est difficile, et beaucoup d'outils s'y consacrent. Le maillage de services reste la solution la plus élégante pour chiffrer le trafic dans le réseau.

Il chiffre le trafic entre services avec TLS mutuel (mTLS), et chiffre et déchiffre automatiquement requêtes et réponses, ce qui décharge les développeurs. Il peut aussi améliorer les performances en réutilisant des connexions persistantes, au lieu d'en créer de nouvelles, coûteuses en calcul. Vous sécurisez ainsi le trafic, avec une authentification et une autorisation fortes, fondées sur l'identité, pour chaque microservice.

Pour une entreprise, un maillage a beaucoup de valeur : il montre si mTLS est actif et fonctionne entre tous les services, et alerte immédiatement si l'état de sécurité change.

4. Contrôle des entrées et des sorties

Il permet de surveiller et de traiter le trafic malveillant qui le traverse. Par exemple, si Istio sert de contrôleur d'entrée à Kubernetes, il peut répartir la charge entrante. Les règles d'entrée ajoutent un niveau de sécurité au périmètre, et le contrôle des sorties permet de voir et de gérer les services externes et leurs échanges avec les vôtres.

5. Contrôle opérationnel

Il aide les équipes sécurité et plateforme à fixer les grands contrôles d'accès, tout en laissant les développeurs adapter ce dont ils ont besoin pour avancer vite dans ce cadre.

6. Gestion du RBAC

Un maillage de services aide à mettre en place un système RBAC solide, sans doute l'un des besoins les plus critiques d'une grande organisation technique. Même un système sûr peut être contourné par des utilisateurs ou employés trop privilégiés. Un système RBAC peut :

- Limiter les utilisateurs privilégiés au minimum nécessaire à leur travail
- Garantir que l'accès aux systèmes est réglé sur « tout refuser » par défaut
- Aider les développeurs à tenir une documentation correcte des rôles et responsabilités, l'une des préoccupations de sécurité les plus critiques en entreprise.

#### Inconvénients d'un maillage de services

Il a beaucoup d'avantages, mais pose aussi ses propres difficultés :

- Une couche de complexité en plus

Ajouter des proxys, des sidecars et d'autres composants à un environnement déjà élaboré complique beaucoup le développement et l'exploitation.

- Des compétences supplémentaires

Ajouter un maillage comme Istio à un orchestrateur comme Kubernetes oblige les exploitants à maîtriser les deux technologies.

- Une infrastructure parfois ralentie

C'est une technologie intrusive et complexe, qui peut ralentir nettement une architecture.

- Une plateforme de plus à adopter

Un maillage est intrusif : il oblige développeurs et exploitants à s'adapter à une plateforme aux choix très marqués et à suivre ses règles.

### Centraliser la gestion des politiques

De nombreux projets permettent de centraliser la gestion des politiques d'un cluster Kubernetes, dont [Open Policy Agent](https://www.openpolicyagent.org/) (OPA), [Kyverno](https://kyverno.io/) et la [Validating Admission Policy](https://kubernetes.io/docs/reference/access-authn-authz/validating-admission-policy/) (fonction intégrée, disponible pour tous depuis la version 1.30). Pour donner un exemple un peu approfondi, cette fiche se concentre sur OPA.

OPA a été lancé en 2016 pour unifier l'application des politiques entre différentes technologies, et peut servir sur une plateforme comme Kubernetes. Il fait partie de la CNCF, comme projet en incubation. Il offre une méthode unique pour toute la pile. RBAC et les Pod Security Policies donnent un contrôle fin, mais seulement dans le cluster.

OPA est un outil généraliste, indépendant du domaine et de tout autre projet : les requêtes et décisions n'ont pas de format imposé. On peut donc l'intégrer à des API, au démon SSH de Linux ou à un stockage objet comme Ceph, et utiliser toute donnée JSON valide comme attribut, du moment qu'elle contient ce qu'il faut. Vous choisissez ce qui entre et ce qui sort : OPA peut renvoyer un objet JSON True ou False, un nombre, une chaîne ou même un objet complexe.

#### Usages les plus courants d'OPA

##### OPA pour l'autorisation dans l'application

OPA offre aux développeurs une technologie d'autorisation déjà prête, qu'ils n'ont pas à créer de zéro. Son langage déclaratif est conçu pour écrire et appliquer des règles comme « Alice peut écrire dans ce dépôt » ou « Bob peut modifier ce compte ». Ses outils permettent aux développeurs d'intégrer des politiques à leurs applications, et aux utilisateurs finaux d'en créer pour leurs locataires.

Si vous avez déjà une solution maison, vous n'avez peut-être pas envie de la remplacer. Mais pour gagner en efficacité avec une solution qui suit la croissance des microservices et permet de découper des applications monolithiques, il vous faudra un système d'autorisation distribué. OPA (ou l'un de ses concurrents) peut être la réponse.

##### OPA pour le contrôle d'admission Kubernetes

Kubernetes donne aux développeurs un énorme contrôle sur les domaines traditionnels du calcul, du réseau et du stockage : ils peuvent les configurer exactement comme ils veulent. Les administrateurs et les équipes de sécurité doivent donc veiller à ce qu'ils ne se tirent pas une balle dans le pied (ni dans celui des voisins).

OPA permet à la sécurité d'écrire des politiques qui exigent des images de sources fiables, interdisent les logiciels en root, imposent le chiffrement du stockage, empêchent sa suppression au simple redémarrage d'un pod, limitent l'accès à Internet, etc.

Il aide aussi à vérifier qu'un changement de politique ne fait pas plus de mal que de bien. OPA s'intègre directement au serveur d'API Kubernetes, avec tout pouvoir de rejeter une ressource que la politique exclut du cluster, qu'elle touche au calcul, au réseau, au stockage, etc. On peut aussi exécuter les politiques hors bande pour observer leurs résultats, et les montrer tôt dans le développement (dans le pipeline CICD, voire sur les postes des développeurs) pour un retour rapide.

##### OPA pour l'autorisation dans le maillage de services

Enfin, OPA peut encadrer l'usage d'un maillage de services. Les administrateurs assurent souvent la conformité réglementaire en y intégrant des politiques, même quand il faut modifier du code source. Même sans intégrer OPA à la logique d'autorisation de l'application (premier usage ci-dessus), vous pouvez contrôler les API des microservices par des politiques d'autorisation dans le maillage. Et si votre motivation est la sécurité, vous pouvez y limiter les déplacements latéraux dans l'architecture.

### Limiter l'usage des ressources du cluster

Définissez des quotas de ressources pour les conteneurs : par défaut, toutes les ressources d'un cluster Kubernetes sont créées sans limite de CPU ni de mémoire. Des conteneurs sans limite exposent le système au déni de service (DoS) ou aux « voisins bruyants ». OPA peut heureusement appliquer des quotas à un espace de noms, en limitant le nombre ou la capacité des ressources : CPU, mémoire ou espace disque persistant.

OPA peut aussi limiter le nombre de pods, services ou volumes de chaque espace de noms, et la taille minimale ou maximale de certaines ressources. Les quotas fournissent des limites par défaut quand aucune n'est indiquée, et empêchent de demander des valeurs déraisonnables pour des ressources courantes comme la mémoire.

Voici un quota de ressources pour un espace de noms, en yaml. Il limite le nombre de pods à 4, les demandes de CPU entre 1 et 2, et celles de mémoire entre 1 et 2 Go.

`compute-resources.yaml`:

```yaml
apiVersion: v1
kind: ResourceQuota
metadata:
  name: compute-resources
spec:
  hard:
    pods: "4"
    requests.cpu: "1"
    requests.memory: 1Gi
    limits.cpu: "2"
    limits.memory: 2Gi
```

Attribuer un quota à un espace de noms :

```bash
kubectl create -f ./compute-resources.yaml --namespace=myspace
```

Pour en savoir plus sur les quotas : <https://kubernetes.io/docs/concepts/policy/resource-quotas/>.

### Contrôler le trafic entre pods et clusters avec les règles réseau de Kubernetes

Si votre cluster fait tourner plusieurs applications, une application compromise peut attaquer ses voisines, car Kubernetes permet par défaut à chaque pod d'en joindre un autre. Si l'entrée depuis un réseau externe est permise, le pod pourra aussi envoyer son trafic hors du cluster.

Il est fortement conseillé de segmenter le réseau : c'est un contrôle essentiel, qui garantit que les conteneurs ne parlent qu'à d'autres conteneurs approuvés et empêche les déplacements latéraux. C'est toutefois difficile dans le cloud, car les identités réseau (IP) des conteneurs sont « dynamiques ».

Google Cloud Platform propose des règles de pare-feu automatiques, qui empêchent la communication entre clusters. Les autres peuvent faire de même sur site avec des pare-feu réseau ou des solutions SDN. Le groupe Network de Kubernetes travaille aussi à de bien meilleures règles entre pods : une nouvelle API devrait permettre de créer des règles de pare-feu autour des pods et de limiter l'accès réseau des conteneurs.

Voici une règle réseau pour les pods « backend », qui n'autorise que les accès entrants depuis les pods « frontend » :

```json
POST /apis/net.alpha.kubernetes.io/v1alpha1/namespaces/tenant-a/networkpolicys
{
  "kind": "NetworkPolicy",
  "metadata": {
    "name": "pol1"
  },
  "spec": {
    "allowIncoming": {
      "from": [{
        "pods": { "segment": "frontend" }
      }],
      "toPorts": [{
        "port": 80,
        "protocol": "TCP"
      }]
    },
    "podSelector": {
      "segment": "backend"
    }
  }
}
```

Pour en savoir plus sur les règles réseau : <https://kubernetes.io/docs/concepts/services-networking/network-policies>.

### Sécuriser les données

#### Garder les secrets secrets

Il est important de savoir comment les données sensibles, comme les identifiants et les clés, sont stockées et lues dans votre infrastructure. Kubernetes les garde dans un « secret », un petit objet qui contient une donnée sensible comme un mot de passe ou un jeton.

Montez les secrets dans des volumes en lecture seule plutôt que de les exposer en variables d'environnement. Gardez-les aussi séparés de l'image ou du pod, sinon toute personne ayant accès à l'image aurait accès au secret, même si un pod ne peut pas lire les secrets d'un autre. Les applications complexes, à plusieurs processus et accessibles au public, y sont particulièrement exposées.

#### Chiffrer les secrets au repos

Chiffrez toujours vos sauvegardes avec une solution bien éprouvée, et envisagez le chiffrement complet du disque quand c'est possible, car la base etcd contient tout ce qui est accessible par l'API Kubernetes. Y accéder donnerait à un attaquant une large vue sur l'état du cluster.

Kubernetes prend en charge le chiffrement au repos, introduit en 1.7 et en version bêta v1 depuis 1.13. Il chiffre les ressources Secret dans etcd, et empêche ceux qui ont accès aux sauvegardes d'etcd de lire leur contenu. Même en bêta, cette fonction ajoute un niveau de défense quand les sauvegardes ne sont pas chiffrées ou qu'un attaquant peut lire etcd.

#### Alternatives aux ressources Secret de Kubernetes

Un gestionnaire de secrets externe peut stocker et gérer vos secrets à la place de Kubernetes. Il a plusieurs avantages : gérer les secrets de plusieurs clusters (ou clouds), et les contrôler et les renouveler de façon centralisée.

Pour en savoir plus sur les secrets et leurs alternatives : <https://kubernetes.io/docs/concepts/configuration/secret/>.

Voir aussi la fiche [Secrets Management](https://cheatsheetseries.owasp.org/cheatsheets/Secrets_Management_Cheat_Sheet.html) pour les détails et les bonnes pratiques.

#### Trouver les secrets exposés

Nous conseillons vivement d'examiner les secrets présents dans le conteneur selon le principe du moindre privilège, et d'évaluer le risque d'une compromission.

Des outils open source comme [Trivy](https://github.com/aquasecurity/trivy) et [Gitleaks](https://github.com/gitleaks/gitleaks) cherchent dans les systèmes de fichiers des conteneurs des éléments sensibles : jetons d'API, mots de passe, clés. Tout utilisateur ayant accès au système de fichiers non chiffré pourrait les lire, à la construction, au repos dans un registre ou une sauvegarde, ou à l'exécution.

---

## PARTIE 5 : bonnes pratiques Kubernetes, phase d'exécution

À l'exécution, les applications en conteneurs sont exposées à une série de nouveaux problèmes de sécurité. Vous devez voir ce qui se passe dans votre environnement, pour détecter les menaces et y répondre.

Sécuriser les conteneurs et les déploiements dès la construction et le déploiement réduit beaucoup la probabilité d'incidents à l'exécution et l'effort pour y répondre.

Surveillez d'abord les activités les plus importantes pour la sécurité :

- L'activité des processus
- Les communications réseau entre services en conteneurs
- Les communications réseau avec des clients et serveurs externes

Repérer une anomalie est en général plus facile avec des conteneurs qu'avec des machines virtuelles, car les conteneurs et Kubernetes sont déclaratifs : on sait plus facilement ce qui est déployé et ce qu'il doit faire.

### Empêcher le déploiement de conteneurs ou pods risqués avec Pod Security Admission

La [Pod Security Policy](https://kubernetes.io/docs/concepts/policy/pod-security-policy/), autrefois conseillée, est abandonnée et remplacée par [Pod Security Admission](https://kubernetes.io/docs/concepts/security/pod-security-admission/), qui permet d'imposer des politiques de sécurité aux pods d'un cluster.

Utilisez au minimum le niveau `baseline` pour tous les pods, afin d'avoir un niveau de sécurité homogène. Visez toutefois le niveau `restricted`, qui suit les bonnes pratiques de durcissement.

Pour en savoir plus sur la configuration de Pod Security Admission : <https://kubernetes.io/docs/tasks/configure-pod-container/enforce-standards-admission-controller/>.

### Sécurité à l'exécution des conteneurs

Si les conteneurs sont durcis à l'exécution, les équipes de sécurité peuvent détecter les menaces et anomalies pendant qu'ils tournent, et y répondre. On intercepte en général les appels système de bas niveau pour y chercher des signes de compromission. Quelques événements qui doivent déclencher une alerte :

- Un shell est lancé dans un conteneur
- Un conteneur monte un chemin sensible de l'hôte, comme /proc
- Un fichier sensible comme /etc/shadow est lu de façon inattendue
- Une connexion réseau sortante est établie

Des outils open source comme Falco, de Sysdig, aident à démarrer : ils fournissent beaucoup de détections prêtes à l'emploi et permettent d'écrire ses propres règles.

### Mettre les conteneurs en bac à sable

Quand les environnements d'exécution peuvent appeler directement le noyau de l'hôte, celui-ci interagit souvent avec le matériel pour répondre. Les cgroups et les espaces de noms isolent en partie les conteneurs, mais le noyau reste une grande surface d'attaque. Avec des clusters multilocataires et très peu fiables, on ajoute souvent un bac à sable contre les évasions de conteneur et les exploits du noyau. Voici quelques technologies open source qui isolent davantage les conteneurs du noyau de l'hôte :

- Kata Containers : projet open source qui utilise des machines virtuelles allégées pour réduire la consommation, optimiser les performances et mieux isoler les conteneurs.
- gVisor : noyau plus léger qu'une machine virtuelle, même allégée. C'est un noyau indépendant écrit en Go, placé entre le conteneur et le noyau de l'hôte. Le bac à sable est solide : gVisor gère environ 70 % des appels système Linux du conteneur, mais n'en utilise qu'une vingtaine vers le noyau de l'hôte.
- Firecracker : machine virtuelle très légère qui tourne en espace utilisateur. Verrouillée par des politiques seccomp, cgroup et d'espaces de noms, elle permet très peu d'appels système. Elle est conçue pour la sécurité, mais n'est pas compatible avec tous les déploiements Kubernetes ou environnements d'exécution.

### Empêcher les conteneurs de charger des modules du noyau

Le noyau Linux charge automatiquement des modules depuis le disque dans certains cas, par exemple quand on branche du matériel ou qu'on monte un système de fichiers. C'est une surface d'attaque importante. Pour Kubernetes en particulier, même un processus sans privilège peut faire charger des modules de protocoles réseau, en créant simplement un socket du bon type. Un attaquant pourrait ainsi exploiter une faille dans un module que l'administrateur croyait inutilisé.

Pour empêcher le chargement automatique de certains modules, désinstallez-les du nœud ou ajoutez des règles de blocage. Sur la plupart des distributions Linux, créez un fichier comme `/etc/modprobe.d/kubernetes-blacklist.conf` contenant par exemple :

```conf
# DCCP is unlikely to be needed, has had multiple serious
# vulnerabilities, and is not well-maintained.
blacklist dccp

# SCTP is not used in most Kubernetes clusters, and has also had
# vulnerabilities in the past.
blacklist sctp
```

Pour un blocage plus général, un module de sécurité Linux (comme SELinux) peut refuser complètement la permission module_request aux conteneurs : le noyau ne chargera alors jamais de module pour eux. (Les pods pourront toujours utiliser les modules chargés à la main, ou chargés par le noyau pour un processus plus privilégié.)

### Comparer l'activité des pods d'un même déploiement

Quand une application est répliquée pour la disponibilité, la tolérance aux pannes ou la charge, ses copies doivent se comporter presque à l'identique. Si l'une s'écarte nettement des autres, il faut enquêter. Votre outil de sécurité Kubernetes doit s'intégrer aux autres systèmes (e-mail, PagerDuty, Slack, Google Cloud Security Command Center, SIEM [gestion des informations et événements de sécurité], etc.) et utiliser les étiquettes ou annotations de déploiement pour alerter l'équipe responsable de l'application. Un produit commercial doit proposer un large choix d'intégrations.

### Surveiller le trafic réseau pour limiter les communications inutiles ou peu sûres

Les applications en conteneurs utilisent beaucoup le réseau du cluster. Observer le trafic aide donc à comprendre comment elles interagissent et à repérer une communication inattendue. Comparez le trafic réel à ce que permettent vos règles réseau Kubernetes.

Cette comparaison montre aussi ce qui est permis mais n'arrive jamais. Vous pouvez alors resserrer vos règles, retirer les connexions superflues et réduire la surface d'attaque.

Des projets open source comme <https://github.com/kinvolk/inspektor-gadget> ou <https://github.com/deepfence/PacketStreamer> peuvent aider, et des solutions commerciales analysent plus ou moins finement le trafic des conteneurs.

### En cas d'intrusion, ramener les pods suspects à zéro

Contenez une intrusion avec les fonctions natives de Kubernetes : ramenez les pods suspects à zéro, ou arrêtez puis relancez les instances des applications touchées.

### Renouveler souvent les identifiants de l'infrastructure

Plus la durée de vie d'un secret est courte, plus il est difficile à exploiter. Donnez une vie courte aux certificats et automatisez leur renouvellement. Utilisez un fournisseur d'authentification qui contrôle la durée des jetons émis, avec des durées courtes si possible. Si vous utilisez des jetons de compte de service dans des intégrations externes, renouvelez-les souvent. Par exemple, une fois l'amorçage terminé, le jeton qui a servi à installer les nœuds doit être révoqué ou perdre son autorisation.

### Journalisation

Kubernetes propose une journalisation au niveau du cluster, qui regroupe l'activité des conteneurs dans un point central. À la création du cluster, un agent Fluentd sur chaque nœud peut collecter les sorties standard et d'erreur de chaque conteneur (vers Google Stackdriver Logging ou Elasticsearch), à consulter avec Kibana.

#### Activer les journaux d'audit

Le journal d'audit est une fonction bêta qui enregistre les actions de l'API, à analyser en cas de compromission. Activez-le et archivez son fichier sur un serveur sûr

Surveillez les journaux à la recherche d'appels d'API anormaux ou non voulus, surtout les échecs d'autorisation (leur entrée porte le statut « Forbidden »). Ils peuvent indiquer qu'un attaquant essaie d'utiliser des identifiants volés.

Les fournisseurs de Kubernetes géré, dont GKE, donnent accès à ces données dans leur console et permettent parfois de créer des alertes sur les échecs d'autorisation.

##### Journaux d'audit

Les journaux d'audit servent à la conformité : ils aident à savoir ce qui s'est passé, qui a fait quoi et quand. Kubernetes permet un audit souple des requêtes à kube-apiserver, selon des politiques, et suit toutes les activités dans l'ordre chronologique.

Voici un exemple de journal d'audit :

```json
{
  "kind":"Event",
  "apiVersion":"audit.k8s.io/v1beta1",
  "metadata":{ "creationTimestamp":"2019-08-22T12:00:00Z" },
  "level":"Metadata",
  "timestamp":"2019-08-22T12:00:00Z",
  "auditID":"23bc44ds-2452-242g-fsf2-4242fe3ggfes",
  "stage":"RequestReceived",
  "requestURI":"/api/v1/namespaces/default/persistentvolumeclaims",
  "verb":"list",
  "user": {
    "username":"user@example.org",
    "groups":[ "system:authenticated" ]
  },
  "sourceIPs":[ "172.12.56.1" ],
  "objectRef": {
    "resource":"persistentvolumeclaims",
    "namespace":"default",
    "apiVersion":"v1"
  },
  "requestReceivedTimestamp":"2019-08-22T12:00:00Z",
  "stageTimestamp":"2019-08-22T12:00:00Z"
}
```

#### Définir les politiques d'audit

La politique d'audit définit quels événements enregistrer et quelles données garder. Sa structure est définie dans le groupe d'API audit.k8s.io. Chaque événement est comparé aux règles dans l'ordre, et la première qui correspond fixe son « niveau d'audit ».

Les niveaux d'audit connus sont :

- None : ne pas journaliser les événements qui correspondent à cette règle
- Metadata : journaliser les métadonnées de la requête (utilisateur, horodatage, ressource, verbe, etc.), mais ni son corps ni celui de la réponse
- Request : journaliser les métadonnées et le corps de la requête, mais pas celui de la réponse. Ne s'applique pas aux requêtes hors ressource
- RequestResponse : journaliser les métadonnées et les corps de la requête et de la réponse. Ne s'applique pas aux requêtes hors ressource

Passez le fichier de politique à kube-apiserver avec l'option --audit-policy-file. Sans elle, rien n'est journalisé. Le champ rules est obligatoire dans ce fichier ; une politique sans règle (0) est considérée comme invalide.

#### Comprendre la journalisation

La difficulté principale est de savoir quels journaux sont produits et comment les utiliser. Commençons par une vue d'ensemble de l'architecture de journalisation de Kubernetes.

##### Journaux des conteneurs

La première couche de journaux d'un cluster vient des applications en conteneurs. Le plus simple est d'écrire dans les flux de sortie standard (stdout) et d'erreur (stderr).

Le manifeste est le suivant.

```yaml
apiVersion: v1
kind: Pod
metadata:
  name: example
spec:
  containers:
    - name: example
      image: busybox
      args: [/bin/sh, -c, 'while true; do echo $(date); sleep 1; done']
```

Pour l'appliquer, lancez :

```bash
kubectl apply -f example.yaml
```

Pour voir les journaux de ce conteneur, lancez :

```bash
kubectl log <container-name> command.
```

Pour conserver les journaux d'un conteneur, on les écrit en général dans un fichier, traité par un conteneur annexe (sidecar). Comme dans la configuration ci-dessus, il tourne dans le même pod que l'application, monte le même volume et traite les journaux séparément.

Voici un exemple de manifeste de pod :

```yaml
apiVersion: v1
kind: Pod
metadata:
  name: example
spec:
  containers:
  - name: example
    image: busybox
    args:
    - /bin/sh
    - -c
    - >
      while true;
      do
        echo "$(date)\n" >> /var/log/example.log;
        sleep 1;
      done
    volumeMounts:
    - name: varlog
      mountPath: /var/log
  - name: sidecar
    image: busybox
    args: [/bin/sh, -c, 'tail -f /var/log/example.log']
    volumeMounts:
    - name: varlog
      mountPath: /var/log
  volumes:
  - name: varlog
    emptyDir: {}
```

##### Journaux des nœuds

Quand un conteneur écrit dans stdout ou stderr, le moteur de conteneurs transmet ces flux au pilote de journalisation défini par la configuration Kubernetes.

Le plus souvent, ces journaux arrivent dans le dossier /var/log/containers de l'hôte. Docker gère plusieurs pilotes, mais leur configuration n'est malheureusement pas possible par l'API Kubernetes.

Quand un conteneur s'arrête ou redémarre, kubelet conserve ses journaux sur le nœud. Pour qu'ils ne remplissent pas le disque, le nœud applique une rotation. Quand un conteneur est évincé du nœud, ses fichiers journaux le sont aussi.

Selon le système d'exploitation et les autres services de l'hôte, vous devrez peut-être consulter d'autres journaux.

Par exemple, les journaux de systemd se lisent avec cette commande :

```bash
journalctl -u
```

##### Journaux du cluster

Le cluster lui-même a une longue liste de composants à journaliser, et d'autres types de données utiles (événements, journaux d'audit). Ensemble, ils montrent comment Kubernetes se comporte.

Certains composants tournent dans un conteneur, d'autres au niveau du système (le plus souvent comme service systemd). Les services systemd écrivent dans journald ; les composants en conteneur écrivent dans le dossier /var/log, sauf si le moteur de conteneurs est configuré autrement.

#### Événements

Les événements Kubernetes signalent les changements d'état et les erreurs des ressources, comme un quota dépassé ou des pods en attente, ainsi que des messages d'information.

Cette commande renvoie tous les événements d'un espace de noms :

```bash
kubectl get events -n <namespace>

NAMESPACE LAST SEEN TYPE   REASON OBJECT MESSAGE
kube-system  8m22s  Normal   Scheduled            pod/metrics-server-66dbbb67db-lh865                                       Successfully assigned kube-system/metrics-server-66dbbb67db-lh865 to aks-agentpool-42213468-1
kube-system     8m14s               Normal    Pulling                   pod/metrics-server-66dbbb67db-lh865                                       Pulling image "aksrepos.azurecr.io/mirror/metrics-server-amd64:v0.2.1"
kube-system     7m58s               Normal    Pulled                    pod/metrics-server-66dbbb67db-lh865                                       Successfully pulled image "aksrepos.azurecr.io/mirror/metrics-server-amd64:v0.2.1"
kube-system     7m57s               Normal     Created                   pod/metrics-server-66dbbb67db-lh865                                       Created container metrics-server
kube-system     7m57s               Normal    Started                   pod/metrics-server-66dbbb67db-lh865                                       Started container metrics-server
kube-system     8m23s               Normal    SuccessfulCreate          replicaset/metrics-server-66dbbb67db             Created pod: metrics-server-66dbbb67db-lh865
```

Cette commande montre les derniers événements d'une ressource Kubernetes :

```bash
kubectl describe pod <pod-name>

Events:
  Type    Reason     Age   From                               Message
  ----    ------     ----  ----                               -------
  Normal  Scheduled  14m   default-scheduler                  Successfully assigned kube-system/coredns-7b54b5b97c-dpll7 to aks-agentpool-42213468-1
  Normal  Pulled     13m   kubelet, aks-agentpool-42213468-1  Container image "aksrepos.azurecr.io/mirror/coredns:1.3.1" already present on machine
  Normal  Created    13m   kubelet, aks-agentpool-42213468-1  Created container coredns
  Normal  Started    13m   kubelet, aks-agentpool-42213468-1  Started container coredns
```

## PARTIE 5 : sécuriser un Kubernetes géré par un fournisseur cloud

### AWS

Quelques outils open source aident à sécuriser un Kubernetes géré sur AWS [(EKS)](https://aws.amazon.com/eks/)

- [hardeneks](https://github.com/aws-samples/hardeneks)
- [MKAD](https://github.com/DataDog/managed-kubernetes-auditing-toolkit) (Managed Kubernetes Auditing Toolkit), de DataDog

## PARTIE 6 : sécurité de la chaîne d'approvisionnement

Sécuriser la chaîne d'approvisionnement des conteneurs est essentiel contre les attaques qui exploitent la livraison logicielle. Une chaîne compromise peut mener au déploiement de code malveillant en production, et toucher des milliers de conteneurs et d'applications.

Dans un environnement Kubernetes, ces attaques visent en général :

- Les images de base et les dépendances
- Les processus de construction et pipelines CI/CD
- Les registres de conteneurs
- Les manifestes de déploiement et charts Helm
- Les bibliothèques et paquets tiers

Des attaques récentes et retentissantes (SolarWinds, Codecov, ua-parser-js) montrent la gravité de ces compromissions.

### Bonnes pratiques pour la chaîne d'approvisionnement des conteneurs

1. Utiliser des images de base fiables : partez d'images minimales et vérifiées, de sources réputées, pour réduire les vulnérabilités.
2. Analyser les images : cherchez régulièrement les vulnérabilités avec des outils comme Clair, Trivy ou Aqua Security.
3. Sécuriser les pipelines CI/CD : protégez la construction par un contrôle d'accès et une surveillance adaptés.
4. Signer et vérifier les images : utilisez des outils comme Notary ou Cosign pour garantir leur intégrité.
5. Utiliser des registres privés : stockez-y les images, avec un contrôle d'accès.
6. Surveiller les vulnérabilités : suivez en continu celles des dépendances et des images de base.
7. Sécuriser l'exécution : surveillez le comportement des conteneurs et détectez les anomalies.

## PARTIE 7 : pour finir

### Intégrer la sécurité au cycle de vie des conteneurs le plus tôt possible

Intégrez la sécurité plus tôt dans le cycle de vie des conteneurs, avec des objectifs communs aux équipes sécurité et DevOps. La sécurité peut (et doit) aider vos équipes à construire et à déployer en confiance des applications prêtes pour la production, en charge, en stabilité et en sécurité.

### Réduire le risque opérationnel avec les contrôles natifs de Kubernetes

Utilisez dès que possible les contrôles intégrés à Kubernetes pour appliquer vos politiques, afin qu'ils n'entrent pas en conflit avec l'orchestrateur. Pour segmenter le réseau, par exemple, préférez les règles réseau de Kubernetes à un proxy ou une surcouche tiers.

### Prioriser les corrections grâce au contexte fourni par Kubernetes

Dans un grand environnement Kubernetes, trier à la main les incidents et les violations de politique prend beaucoup de temps.

Par exemple, un déploiement avec une vulnérabilité de gravité 7 ou plus doit passer en priorité s'il contient des conteneurs privilégiés et est ouvert sur Internet, mais peut attendre s'il est en environnement de test et sert une application non critique.

---

## Références

Documentation du plan de contrôle : <https://kubernetes.io>

1. Kubernetes Security Best Practices everyone must follow : <https://www.cncf.io/blog/2019/01/14/9-kubernetes-security-best-practices-everyone-must-follow>
2. Securing a Cluster : <https://kubernetes.io/docs/tasks/administer-cluster/securing-a-cluster>
3. Security Best Practices for Kubernetes Deployment : <https://kubernetes.io/blog/2016/08/security-best-practices-kubernetes-deployment>
4. Kubernetes Security Best Practices : <https://phoenixnap.com/kb/kubernetes-security-best-practices>
5. Kubernetes Security 101: Risks and 29 Best Practices : <https://www.stackrox.com/post/2020/05/kubernetes-security-101>
6. 15 Kubernetes security best practice to secure your cluster : <https://www.mobilise.cloud/15-kubernetes-security-best-practice-to-secure-your-cluster>
7. The Ultimate Guide to Kubernetes Security : <https://neuvector.com/container-security/kubernetes-security-guide>
8. A hacker's guide to Kubernetes security : <https://techbeacon.com/enterprise-it/hackers-guide-kubernetes-security>
9. 11 Ways (Not) to Get Hacked : <https://kubernetes.io/blog/2018/07/18/11-ways-not-to-get-hacked>
10. 12 Kubernetes configuration best practices : <https://www.stackrox.com/post/2019/09/12-kubernetes-configuration-best-practices/#6-securely-configure-the-kubernetes-api-server>
11. A Practical Guide to Kubernetes Logging : <https://logz.io/blog/a-practical-guide-to-kubernetes-logging>
12. Interface web de Kubernetes (Dashboard) : <https://kubernetes.io/docs/tasks/access-application-cluster/web-ui-dashboard>
13. Tesla cloud resources are hacked to run cryptocurrency-mining malware : <https://arstechnica.com/information-technology/2018/02/tesla-cloud-resources-are-hacked-to-run-cryptocurrency-mining-malware>
14. OPEN POLICY AGENT: CLOUD-NATIVE AUTHORIZATION : <https://blog.styra.com/blog/open-policy-agent-authorization-for-the-cloud>
15. Introducing Policy As Code: The Open Policy Agent (OPA) : <https://www.magalix.com/blog/introducing-policy-as-code-the-open-policy-agent-opa>
16. What service mesh provides : <https://aspenmesh.io/wp-content/uploads/2019/10/AspenMesh_CompleteGuide.pdf>
17. Three Technical Benefits of Service Meshes and their Operational Limitations, Part 1 : <https://glasnostic.com/blog/service-mesh-istio-limits-and-benefits-part-1>
18. Open Policy Agent: What Is OPA and How It Works (Examples) : <https://spacelift.io/blog/what-is-open-policy-agent-and-how-it-works>
19. Send Kubernetes Metrics To Kibana and Elasticsearch : <https://logit.io/sources/configure/kubernetes/>
20. Kubernetes Security Checklist : <https://kubernetes.io/docs/concepts/security/security-checklist/>

---

- Source : [OWASP Cheat Sheet Series, Kubernetes Security](https://cheatsheetseries.owasp.org/cheatsheets/Kubernetes_Security_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

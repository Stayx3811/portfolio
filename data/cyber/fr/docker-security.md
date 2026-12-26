# Sécurité Docker

## Introduction

Docker est la technologie de conteneurs la plus répandue. Bien utilisé, il peut renforcer la sécurité par rapport à des applications lancées directement sur l'hôte. Mais certaines erreurs de configuration l'affaiblissent ou introduisent de nouvelles vulnérabilités.

Cette fiche liste simplement les erreurs courantes et les bonnes pratiques pour sécuriser vos conteneurs Docker.

## Règles

### RÈGLE \#0 : garder l'hôte et Docker à jour

Pour se protéger des évasions de conteneur connues, comme [Leaky Vessels](https://snyk.io/blog/cve-2024-21626-runc-process-cwd-container-breakout/), qui donnent en général un accès root à l'hôte, il est essentiel de garder l'hôte et Docker à jour : mettez régulièrement à jour le noyau et Docker Engine.

En effet, les conteneurs partagent le noyau de l'hôte. Si celui-ci est vulnérable, ils le sont aussi. Par exemple, l'exploit d'élévation de privilèges [Dirty COW](https://github.com/scumjr/dirtycow-vdso), lancé dans un conteneur bien isolé, donne quand même un accès root sur un hôte vulnérable.

### RÈGLE \#1 : ne pas exposer le socket du démon Docker (même aux conteneurs)

Le socket Docker _/var/run/docker.sock_ est le socket UNIX sur lequel Docker écoute. C'est le point d'entrée principal de l'API Docker, et il appartient à root. Y donner accès revient à donner un accès root illimité à l'hôte.

**N'activez pas le socket _tcp_ du démon Docker.** Si vous lancez le démon avec `-H tcp://0.0.0.0:XXX` ou équivalent, vous exposez un accès direct, ni chiffré ni authentifié. Si l'hôte est relié à Internet, n'importe qui peut utiliser le démon de votre machine. Si vous devez vraiment, **vraiment** le faire, sécurisez-le en suivant la [documentation officielle de Docker](https://docs.docker.com/engine/reference/commandline/dockerd/#daemon-socket-option).

**N'exposez pas _/var/run/docker.sock_ à d'autres conteneurs**. Si vous lancez une image avec `-v /var/run/docker.sock://var/run/docker.sock` ou équivalent, changez cela. Monter le socket en lecture seule n'est pas une solution, cela complique seulement l'exploitation. L'équivalent dans un fichier docker compose ressemble à ceci :

```yaml
volumes:
  - "/var/run/docker.sock:/var/run/docker.sock"
```

### RÈGLE \#2 : définir un utilisateur

Utiliser un utilisateur sans privilège dans le conteneur est la meilleure façon d'éviter une élévation de privilèges. Trois méthodes sont possibles :

1. À l'exécution, avec l'option `-u` de la commande `docker run`, par exemple :

```bash
docker run -u 4000 alpine
```

2. À la construction : ajoutez un utilisateur dans le Dockerfile et utilisez-le. Par exemple :

```dockerfile
FROM alpine
RUN groupadd -r myuser && useradd -r -g myuser myuser
#    <HERE DO WHAT YOU HAVE TO DO AS A ROOT USER LIKE INSTALLING PACKAGES ETC.>
USER myuser
```

3. Activer les espaces de noms utilisateur (`--userns-remap=default`) dans le [démon Docker](https://docs.docker.com/engine/security/userns-remap/#enable-userns-remap-on-the-daemon)

Plus d'informations dans la [documentation officielle de Docker](https://docs.docker.com/engine/security/userns-remap/). Pour plus de sécurité, vous pouvez aussi utiliser le mode sans root, décrit dans la [règle \#11](#rule-11---run-docker-in-rootless-mode).

Dans Kubernetes, cela se configure dans le [Security Context](https://kubernetes.io/docs/tasks/configure-pod-container/security-context/) avec le champ `runAsUser` et l'identifiant de l'utilisateur, par exemple :

```yaml
apiVersion: v1
kind: Pod
metadata:
  name: example
spec:
  containers:
    - name: example
      image: gcr.io/google-samples/node-hello:1.0
      securityContext:
        runAsUser: 4000 # <-- This is the pod user ID
```

En tant qu'administrateur d'un cluster Kubernetes, vous pouvez définir un réglage durci par défaut avec le [niveau `Restricted`](https://kubernetes.io/docs/concepts/security/pod-security-standards/#restricted) et le [contrôleur Pod Security intégré](https://kubernetes.io/docs/concepts/security/pod-security-admission/). Pour plus de souplesse, envisagez les [Admission Webhooks](https://kubernetes.io/docs/reference/access-authn-authz/extensible-admission-controllers/#what-are-admission-webhooks) ou une [solution tierce](https://kubernetes.io/docs/concepts/security/pod-security-standards/#alternatives).

### RÈGLE \#3 : limiter les capabilities (n'accorder que celles dont le conteneur a besoin)

Les [capabilities du noyau Linux](http://man7.org/linux/man-pages/man7/capabilities.7.html) sont un ensemble de privilèges. Par défaut, Docker n'en utilise qu'une partie. Vous pouvez en retirer (avec `--cap-drop`) pour durcir vos conteneurs, ou en ajouter si besoin (avec `--cap-add`). Ne lancez jamais un conteneur avec l'option `--privileged` : elle ajoute TOUTES les capabilities.

Le plus sûr est de tout retirer avec `--cap-drop all`, puis de n'ajouter que le nécessaire. Par exemple :

```bash
docker run --cap-drop all --cap-add CHOWN alpine
```

**Et surtout : ne lancez pas de conteneurs avec l'option _--privileged_ !!!**

Dans Kubernetes, cela se configure dans le [Security Context](https://kubernetes.io/docs/tasks/configure-pod-container/security-context/) avec le champ `capabilities`, par exemple :

```yaml
apiVersion: v1
kind: Pod
metadata:
  name: example
spec:
  containers:
    - name: example
      image: gcr.io/google-samples/node-hello:1.0
      securityContext:
        capabilities:
          drop:
            - ALL
          add: ["CHOWN"]
```

En tant qu'administrateur d'un cluster Kubernetes, vous pouvez définir un réglage durci par défaut avec le [niveau `Restricted`](https://kubernetes.io/docs/concepts/security/pod-security-standards/#restricted) et le [contrôleur Pod Security intégré](https://kubernetes.io/docs/concepts/security/pod-security-admission/). Pour plus de souplesse, envisagez les [Admission Webhooks](https://kubernetes.io/docs/reference/access-authn-authz/extensible-admission-controllers/#what-are-admission-webhooks) ou une [solution tierce](https://kubernetes.io/docs/concepts/security/pod-security-standards/#alternatives).

### RÈGLE \#4 : empêcher l'élévation de privilèges dans le conteneur

Lancez toujours vos images avec `--security-opt=no-new-privileges`. Le conteneur ne peut alors pas obtenir de nouveaux privilèges par des binaires `setuid` ou `setgid`.

Dans Kubernetes, cela se configure dans le [Security Context](https://kubernetes.io/docs/tasks/configure-pod-container/security-context/) avec le champ `allowPrivilegeEscalation`, par exemple :

```yaml
apiVersion: v1
kind: Pod
metadata:
  name: example
spec:
  containers:
    - name: example
      image: gcr.io/google-samples/node-hello:1.0
      securityContext:
        allowPrivilegeEscalation: false
```

En tant qu'administrateur d'un cluster Kubernetes, vous pouvez définir un réglage durci par défaut avec le [niveau `Restricted`](https://kubernetes.io/docs/concepts/security/pod-security-standards/#restricted) et le [contrôleur Pod Security intégré](https://kubernetes.io/docs/concepts/security/pod-security-admission/). Pour plus de souplesse, envisagez les [Admission Webhooks](https://kubernetes.io/docs/reference/access-authn-authz/extensible-admission-controllers/#what-are-admission-webhooks) ou une [solution tierce](https://kubernetes.io/docs/concepts/security/pod-security-standards/#alternatives).

### RÈGLE \#5 : surveiller les communications entre conteneurs

La communication entre conteneurs (icc) est activée par défaut : ils peuvent tous se joindre par le [réseau ponté `docker0`](https://docs.docker.com/network/drivers/bridge/). Plutôt que l'option `--icc=false` du démon, qui la coupe complètement, définissez des réseaux Docker personnalisés et choisissez quels conteneurs y rattacher. Le contrôle est plus fin.

Pour les détails, voir la [documentation Docker](https://docs.docker.com/network/#communication-between-containers).

Dans Kubernetes, les [Network Policies](https://kubernetes.io/docs/concepts/services-networking/network-policies/) définissent des règles sur les échanges entre pods. Elles offrent un cadre solide pour contrôler leurs communications entre eux et avec d'autres points du réseau. Le [Network Policy Editor](https://networkpolicy.io/) aide à créer et gérer ces règles dans une interface simple.

### RÈGLE \#5a : attention aux ports publiés avec un pare-feu comme UFW

[UFW (Uncomplicated Firewall)](https://help.ubuntu.com/community/UFW) est un pare-feu d'hôte répandu sous Linux. On croit souvent que ses règles protègent tout le trafic entrant, y compris vers les conteneurs. Or **Docker gère directement ses propres règles `iptables` et `nftables` et contourne complètement UFW**. D'autres outils fondés sur `iptables` ou `nftables` peuvent avoir le même conflit : si vous en utilisez, vérifiez qu'ils fonctionnent.

Quand vous publiez un port avec `-p 8000:8000`, Docker ajoute des règles `iptables` qui l'ouvrent sur **toutes les interfaces et à toutes les adresses sources**, et elles s'appliquent en général avant les règles `DENY` du pare-feu. Le trafic peut donc passer malgré vos règles `DENY`, et exposer sans le vouloir des services sur Internet.

#### Protections conseillées

**Option 1 : ne publier les ports que sur localhost :**

Liez le côté hôte à `127.0.0.1`, pour que le service ne soit joignable que localement :

```bash
# Vulnerable: exposes port on all interfaces
docker run -p 8000:8000 myimage

# Safe: binds only to localhost
docker run -p 127.0.0.1:8000:8000 myimage
```

Dans un fichier Docker Compose :

```yaml
services:
  web:
    image: myimage
    ports:
      - "127.0.0.1:8000:8000"  # safe — localhost only
```

**Option 2 : utiliser `ufw-docker` (ou équivalent) pour appliquer les règles du pare-feu aux réseaux Docker :**

Pour UFW, le projet [ufw-docker](https://github.com/chaifeng/ufw-docker) fournit un script et des règles `iptables` supplémentaires qui font respecter à Docker les politiques d'UFW. Vous pouvez alors contrôler le trafic vers les conteneurs avec les commandes UFW habituelles :

```bash
# Install ufw-docker integration rules
sudo ufw-docker install

# Allow external access to a specific container port
sudo ufw-docker allow mycontainer 8000/tcp
```

La [documentation Docker et iptables](https://docs.docker.com/engine/network/packet-filtering-firewalls/) explique plus en détail les interactions entre Docker et le pare-feu de l'hôte.

### RÈGLE \#6 : utiliser un module de sécurité Linux (seccomp, AppArmor ou SELinux) à l'exécution

**Avant tout, ne désactivez pas le profil de sécurité par défaut !** Partez toujours du profil par défaut de Docker ou de l'hôte.

**Conseils sur les profils :**

- **Seccomp** : limitez les appels système au strict nécessaire. Partez du profil seccomp par défaut de Docker et adaptez-le à chaque charge. [Docker Seccomp](https://docs.docker.com/engine/security/seccomp/)

- **AppArmor** : appliquez un profil AppArmor par conteneur pour imposer un contrôle d'accès obligatoire. [Docker AppArmor](https://docs.docker.com/engine/security/apparmor/)

- **SELinux** : activez SELinux sur l'hôte et étiquetez correctement les conteneurs. Appliquez ses politiques pour empêcher l'accès non autorisé aux ressources de l'hôte. [Guide SELinux pour Docker](https://docs.docker.com/engine/security/selinux/)

**Améliorer la sécurité à l'exécution :**

- **Surveillance du comportement** : des outils comme [Falco](https://falco.org/), [Tetragon](https://tetragon.io/) ou [Cilium eBPF](https://cilium.io/) détectent une activité inattendue ou malveillante, comme des appels exec imprévus, des tentatives d'élévation de privilèges ou des connexions réseau inhabituelles.  

- **Détection d'anomalies** : surveillez en continu les processus, les changements de fichiers et l'activité réseau, pour repérer en temps réel ce qui sort de l'ordinaire.  

- **Security Context Kubernetes** : configurez les pods ou conteneurs avec des profils seccomp et AppArmor. [Configurer un Security Context pour un pod ou un conteneur](https://kubernetes.io/docs/tutorials/security/seccomp/)

### RÈGLE \#7 : limiter les ressources (mémoire, CPU, descripteurs de fichiers, processus, redémarrages)

Limiter les ressources est la meilleure façon d'éviter les dénis de service. On peut limiter la [mémoire](https://docs.docker.com/config/containers/resource_constraints/#memory), le [CPU](https://docs.docker.com/config/containers/resource_constraints/#cpu), le nombre de redémarrages (`--restart=on-failure:<number_of_restarts>`), le nombre de descripteurs de fichiers (`--ulimit nofile=<number>`) et le nombre de processus (`--ulimit nproc=<number>`).

[Check documentation for more details about ulimits](https://docs.docker.com/engine/reference/commandline/run/#set-ulimits-in-container---ulimit)

Dans Kubernetes aussi : [attribuer de la mémoire aux conteneurs et aux pods](https://kubernetes.io/docs/tasks/configure-pod-container/assign-memory-resource/), [attribuer du CPU aux conteneurs et aux pods](https://kubernetes.io/docs/tasks/configure-pod-container/assign-cpu-resource/) et [attribuer des ressources étendues à un conteneur](https://kubernetes.io/docs/tasks/configure-pod-container/extended-resource/)

### RÈGLE \#8 : mettre le système de fichiers et les volumes en lecture seule

**Lancez les conteneurs avec un système de fichiers en lecture seule**, grâce à l'option `--read-only`. Par exemple :

```bash
docker run --read-only alpine sh -c 'echo "whatever" > /tmp'
```

Si une application doit enregistrer quelque chose temporairement, combinez `--read-only` et `--tmpfs` :

```bash
docker run --read-only --tmpfs /tmp alpine sh -c 'echo "whatever" > /tmp/file'
```

L'équivalent dans un fichier Docker Compose `compose.yml` :

```yaml
version: "3"
services:
  alpine:
    image: alpine
    read_only: true
```

L'équivalent dans Kubernetes, dans le [Security Context](https://kubernetes.io/docs/tasks/configure-pod-container/security-context/) :

```yaml
apiVersion: v1
kind: Pod
metadata:
  name: example
spec:
  containers:
    - name: example
      image: gcr.io/google-samples/node-hello:1.0
      securityContext:
        readOnlyRootFilesystem: true
```

De plus, si un volume n'est monté que pour être lu, **montez-le en lecture seule**, en ajoutant `:ro` à l'option `-v` :

```bash
docker run -v volume-name:/path/in/container:ro alpine
```

Ou avec l'option `--mount` :

```bash
docker run --mount source=volume-name,destination=/path/in/container,readonly alpine
```

### RÈGLE \#9 : intégrer des outils d'analyse de conteneurs au pipeline CI/CD

Les [pipelines CI/CD](https://cheatsheetseries.owasp.org/cheatsheets/CI_CD_Security_Cheat_Sheet.html) sont essentiels au cycle de développement et doivent contenir plusieurs contrôles de sécurité : lint, analyse statique du code, analyse des conteneurs.

Quelques bonnes pratiques dans le Dockerfile évitent déjà beaucoup de problèmes. Ajouter un linter de sécurité au pipeline en évite bien d'autres. Il vérifie en général que :

- Une directive `USER` est définie
- La version de l'image de base est fixée
- Les versions des paquets système sont fixées
- `COPY` est préféré à `ADD`
- Les directives `RUN` ne passent pas un curl directement à bash

Références :

- [Docker Baselines on DevSec](https://dev-sec.io/baselines/docker/)
- [Use the Docker command line](https://docs.docker.com/engine/reference/commandline/cli/)
- [Overview of Docker Compose v2 CLI](https://docs.docker.com/compose/reference/overview/)
- [Configuring Logging Drivers](https://docs.docker.com/config/containers/logging/configure/)
- [View logs for a container or service](https://docs.docker.com/config/containers/logging/)
- [Dockerfile Security Best Practices](https://cloudberry.engineering/article/dockerfile-security-best-practices/)

Les outils d'analyse de conteneurs sont particulièrement importants. Ils détectent les vulnérabilités connues, les secrets et les erreurs de configuration dans les images, et proposent des corrections. Quelques outils répandus :

- Gratuits
    - [Clair](https://github.com/quay/clair)
    - [Grype](https://github.com/anchore/grype)
    - [Trivy](https://github.com/aquasecurity/trivy)
- Commerciaux
    - [Snyk](https://snyk.io/) **(open source, offre gratuite disponible)**
    - [Anchore](https://github.com/anchore/grype/) **(open source, offre gratuite disponible)**
    - [Docker Scout](https://www.docker.com/products/docker-scout/) **(open source, offre gratuite disponible)**
    - [JFrog XRay](https://jfrog.com/xray/)
    - [Qualys](https://www.qualys.com/apps/container-security/)

Pour détecter des secrets dans les images :

- [ggshield](https://github.com/GitGuardian/ggshield) **(open source, offre gratuite disponible)**
- [Gitleaks](https://github.com/gitleaks/gitleaks) **(open source)**
- [TruffleHog](https://github.com/trufflesecurity/trufflehog) **(open source)**

Pour détecter les erreurs de configuration dans Kubernetes :

- [kubeaudit](https://github.com/Shopify/kubeaudit)
- [kubesec.io](https://kubesec.io/)
- [kube-bench](https://github.com/aquasecurity/kube-bench)

Pour détecter les erreurs de configuration dans Docker :

- [inspec.io](https://www.inspec.io/docs/reference/resources/docker/)
- [dev-sec.io](https://dev-sec.io/baselines/docker/)
- [Docker Bench for Security](https://github.com/docker/docker-bench-security)

### RÈGLE \#10 : garder le niveau de journalisation du démon Docker à `info`

Par défaut, le démon Docker journalise au niveau `info`. Vérifiez la clé `log-level` dans le fichier `/etc/docker/daemon.json` ; si elle est absente, le niveau est `info`. Si le démon est lancé avec l'option `--log-level`, celle-ci remplace la valeur de `log-level` du fichier. Pour vérifier si le démon utilise un autre niveau :

```bash
ps aux | grep '[d]ockerd.*--log-level' | awk '{for(i=1;i<=NF;i++) if ($i ~ /--log-level/) print $i}'
```

Un niveau adapté permet de journaliser les événements que vous voudrez revoir. Le niveau « info » et au-dessus capture tous les journaux sauf ceux de débogage. Sauf besoin, ne faites pas tourner le démon au niveau « debug ».

### Règle \#11 : lancer Docker en mode sans root

Le mode sans root (rootless) fait tourner le démon et les conteneurs avec un utilisateur sans privilège : même si un attaquant s'évade du conteneur, il n'aura pas les droits root sur l'hôte, ce qui réduit beaucoup la surface d'attaque. C'est différent du mode [userns-remap](#rule-2---set-a-user), où le démon garde ses privilèges root.

Évaluez les [exigences](attack-surface-analysis.md) et la [posture de sécurité](threat-modeling.md) de votre environnement pour savoir si ce mode vous convient. Si la sécurité est primordiale et que les [limites du mode sans root](https://docs.docker.com/engine/security/rootless/#known-limitations) ne vous gênent pas, il est fortement conseillé. Vous pouvez aussi envisager [Podman](#podman-as-an-alternative-to-docker) à la place de Docker.

> Ce mode atténue les vulnérabilités éventuelles du démon et de l'environnement d'exécution des conteneurs.
> Il ne demande pas les droits root, même pour installer le démon Docker, à condition de remplir les [prérequis](https://docs.docker.com/engine/security/rootless/#prerequisites).

Pour en savoir plus sur ce mode, ses limites, son installation et son usage, voir la [documentation Docker](https://docs.docker.com/engine/security/rootless/).

### RÈGLE \#12 : utiliser Docker Secrets pour les données sensibles

Docker Secrets stocke et gère de façon sûre des données sensibles : mots de passe, jetons, clés SSH. Elles n'apparaissent alors ni dans les images ni dans les commandes.

```bash
docker secret create my_secret /path/to/super-secret-data.txt
docker service create --name web --secret my_secret nginx:latest
```

Ou avec Docker Compose :

```yaml
version: "3.8"
secrets:
  my_secret:
    file: ./super-secret-data.txt
services:
  web:
    image: nginx:latest
    secrets:
      - my_secret
```

Docker Secrets convient en général aux environnements Docker, mais pas à Kubernetes, où les secrets sont stockés en clair par défaut. Envisagez-y d'autres mesures, comme le chiffrement d'etcd ou des outils tiers. Voir la fiche [Secrets Management Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Secrets_Management_Cheat_Sheet.html).

### RÈGLE \#13 : renforcer la sécurité de la chaîne d'approvisionnement

Dans la continuité de la [règle \#9](#rule-9---integrate-container-scanning-tools-into-your-cicd-pipeline), il s'agit de sécuriser tout le cycle de vie des images, de leur création à leur déploiement. Les pratiques essentielles :

- [Provenance des images](https://slsa.dev/spec/v1.0/provenance) : documentez l'origine et l'historique des images, pour la traçabilité et l'intégrité.
- [Génération d'un SBOM](https://cyclonedx.org/guides/CycloneDX%20One%20Pager.pdf) : créez une nomenclature logicielle (SBOM) par image, avec tous ses composants, bibliothèques et dépendances, pour la transparence et la gestion des vulnérabilités.
- [Signature des images](https://github.com/notaryproject/notary) : signez numériquement les images pour prouver leur intégrité et leur authenticité.
- [Registre de confiance](https://snyk.io/learn/container-security/container-registry-security/) : stockez les images documentées et signées, avec leur SBOM, dans un registre sûr qui applique un [contrôle d'accès](https://cheatsheetseries.owasp.org/cheatsheets/Access_Control_Cheat_Sheet.html) strict et gère les métadonnées.
- [Déploiement sûr](https://www.openpolicyagent.org/docs/latest/#overview) : appliquez des règles de déploiement comme la validation des images, la sécurité à l'exécution et la surveillance continue.

## Podman, une alternative à Docker

[Podman](https://podman.io/) est un outil open source de gestion de conteneurs, conforme à l'OCI et développé par [Red Hat](https://www.redhat.com/en), avec une ligne de commande compatible avec Docker et une application de bureau. Il se veut plus sûr et plus léger que Docker, surtout là où l'on préfère des réglages sûrs par défaut. Ses avantages pour la sécurité :

1. Architecture sans démon : Docker a besoin d'un démon central (dockerd) pour créer, lancer et gérer les conteneurs. Podman utilise directement le modèle fork-exec : il se duplique depuis le processus en cours, puis le processus enfant exécute l'environnement du conteneur.
2. Conteneurs sans root : le modèle fork-exec permet de lancer des conteneurs sans privilèges root. Quand un utilisateur ordinaire lance un conteneur, Podman agit avec ses permissions.
3. Intégration de SELinux : Podman est conçu pour fonctionner avec SELinux, qui ajoute une couche de sécurité par un contrôle d'accès obligatoire sur les conteneurs et leurs échanges avec l'hôte.

## Références et lectures complémentaires

[OWASP Docker Top 10](https://github.com/OWASP/Docker-Security) [Docker Security Best Practices](https://docs.docker.com/develop/security-best-practices/) [Docker Engine Security](https://docs.docker.com/engine/security/) [Kubernetes Security Cheat Sheet](kubernetes-security.md) [SLSA - Supply Chain Levels for Software Artifacts](https://slsa.dev/) [Sigstore](https://sigstore.dev/) [Docker Build Attestation](https://docs.docker.com/build/attestations/) [Docker Content Trust](https://docs.docker.com/engine/security/trust/)

---

- Source : [OWASP Cheat Sheet Series, Docker Security](https://cheatsheetseries.owasp.org/cheatsheets/Docker_Security_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

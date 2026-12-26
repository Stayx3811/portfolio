# Prévention des SSRF

## Introduction

Cette fiche donne des conseils pour se protéger des attaques [Server Side Request Forgery](https://www.acunetix.com/blog/articles/server-side-request-forgery-vulnerability/) (SSRF), où le serveur est amené à envoyer des requêtes à la place de l'attaquant.

Elle adopte un point de vue défensif et n'explique pas comment mener l'attaque. Cette [présentation](https://cheatsheetseries.owasp.org/assets/Server_Side_Request_Forgery_Prevention_Cheat_Sheet_Orange_Tsai_Talk.pdf) du chercheur en sécurité [Orange Tsai](https://twitter.com/orange_8361) et ce [document](https://cheatsheetseries.owasp.org/assets/Server_Side_Request_Forgery_Prevention_Cheat_Sheet_SSRF_Bible.pdf) en décrivent les techniques.

## Contexte

Une SSRF détourne une application pour interagir avec le réseau interne ou externe, ou avec la machine elle-même. L'une de ses causes est la mauvaise gestion des URL, comme dans ces exemples :

- Image sur un serveur externe (*par exemple*, l'utilisateur saisit l'URL de son avatar, que l'application télécharge et utilise).
- [WebHook](https://en.wikipedia.org/wiki/Webhook) personnalisé (l'utilisateur indique des URL de rappel).
- Requêtes internes vers un autre service pour assurer une fonction précise. Le plus souvent, des données de l'utilisateur sont transmises ; mal traitées, elles permettent certaines injections.

## Déroulement courant d'une SSRF

*Notes :*

- La SSRF ne se limite pas au protocole HTTP. En général la première requête est en HTTP, mais quand l'application fait elle-même la seconde, elle peut utiliser d'autres protocoles (*par exemple* FTP, SMB, SMTP) et d'autres schémas (*par exemple* `file://`, `phar://`, `gopher://`, `data://`, `dict://`).
- Si l'application est vulnérable à l'[injection d'entités externes XML (XXE)](https://portswigger.net/web-security/xxe), celle-ci peut servir à mener une [attaque SSRF](https://portswigger.net/web-security/xxe#exploiting-xxe-to-perform-ssrf-attacks). Voir la [fiche XXE](xml-external-entity-prevention.md) pour s'en protéger.

## Cas de figure

Selon les fonctions et les besoins de l'application, une SSRF peut survenir dans deux cas :

- L'application n'envoie de requêtes qu'à des **applications identifiées et de confiance** : une [liste d'autorisation](https://en.wikipedia.org/wiki/Whitelisting) est possible.
- L'application peut envoyer des requêtes à **N'IMPORTE QUELLE adresse IP ou domaine externe** : une [liste d'autorisation](https://en.wikipedia.org/wiki/Whitelisting) est impossible.

Comme ces deux cas sont très différents, la fiche décrit leurs défenses séparément.

### Cas 1 : l'application n'envoie de requêtes qu'à des applications identifiées et de confiance

Une application doit parfois interroger une autre application, souvent sur un autre réseau, pour une tâche précise. Selon le besoin métier, une entrée de l'utilisateur est nécessaire.

#### Exemple

 > Prenons une application web qui reçoit des informations personnelles (prénom, nom, date de naissance, etc.) pour créer un profil dans un système RH interne. Elle doit communiquer avec lui par un protocole qu'il comprend.
 > L'utilisateur ne peut pas atteindre le système RH directement, mais si l'application web est vulnérable à une SSRF, il peut passer par elle pour y accéder.
 > L'application web lui sert de proxy vers le système RH.

La liste d'autorisation convient ici, car l'application interne appelée par *VulnerableApplication* est clairement identifiée dans le flux technique et métier. Les appels nécessaires ne visent que ces applications identifiées et de confiance.

#### Protections disponibles

Plusieurs mesures sont possibles aux couches **application** et **réseau**. Pour appliquer la **défense en profondeur**, il faut durcir les deux.

##### Couche application

La première protection qui vient à l'esprit est la [validation des entrées](input-validation.md).

Une question se pose alors : *comment faire cette validation ?*

Comme le montre [Orange Tsai](https://twitter.com/orange_8361) dans sa [présentation](https://cheatsheetseries.owasp.org/assets/Server_Side_Request_Forgery_Prevention_Cheat_Sheet_Orange_Tsai_Talk.pdf), les analyseurs peuvent être trompés selon le langage utilisé. Une contre-mesure est la [liste d'autorisation](input-validation.md#allow-list-vs-block-list), car le format attendu est en général connu.

La requête envoyée à l'application interne repose sur ces informations :

- Une chaîne contenant des données métier.
- Une adresse IP (V4 ou V6).
- Un nom de domaine.
- Une URL.

**Note :** désactivez le suivi des [redirections](https://developer.mozilla.org/en-US/docs/Web/HTTP/Redirections) dans votre client web, pour empêcher le contournement de la validation décrit dans la partie `Exploitation tricks > Bypassing restrictions > Input validation > Unsafe redirect` de ce [document](https://cheatsheetseries.owasp.org/assets/Server_Side_Request_Forgery_Prevention_Cheat_Sheet_SSRF_Bible.pdf).

###### Chaîne

Dans le contexte d'une SSRF, on peut vérifier que la chaîne respecte le format métier ou technique attendu.

Une [expression régulière](https://www.regular-expressions.info/) convient si le format est simple (*par exemple* un jeton ou un code postal). Sinon, utilisez les bibliothèques de l'objet `string`, car les expressions pour des formats complexes sont difficiles à maintenir et très sujettes aux erreurs.

On suppose que l'entrée ne concerne pas le réseau et contient les informations personnelles de l'utilisateur.

Exemple :

```java
//Regex validation for a data having a simple format
if(Pattern.matches("[a-zA-Z0-9\\s\\-]{1,50}", userInput)){
    //Continue the processing because the input data is valid
}else{
    //Stop the processing and reject the request
}
```

###### Adresse IP

Dans le contexte d'une SSRF, deux validations sont possibles :

1. Vérifier que la donnée est une adresse IP V4 ou V6 valide.
2. Vérifier que cette adresse appartient à l'une des applications identifiées et de confiance.

La première couche de validation peut s'appuyer sur une bibliothèque qui contrôle le format de l'adresse, selon la technologie utilisée. On lui délègue ainsi la gestion du format, avec une fonction éprouvée :

> Les bibliothèques proposées ont été vérifiées face aux contournements (encodages hexadécimal, octal, Dword, URL et mixte) décrits dans cet [article](https://medium.com/@vickieli/bypassing-ssrf-protection-e111ae70727b).

- **JAVA :** méthode [InetAddressValidator.isValid](http://commons.apache.org/proper/commons-validator/apidocs/org/apache/commons/validator/routines/InetAddressValidator.html#isValid(java.lang.String)) de la bibliothèque [Apache Commons Validator](http://commons.apache.org/proper/commons-validator/).
    - **N'est PAS exposée** au contournement par encodage hexadécimal, octal, Dword, URL ou mixte.
- **.NET** : méthode [IPAddress.TryParse](https://docs.microsoft.com/en-us/dotnet/api/system.net.ipaddress.tryparse?view=netframework-4.8) du SDK.
    - **Est exposée** au contournement par encodage hexadécimal, octal, Dword et mixte, mais **PAS** par encodage URL.
    - Comme on utilise ici une liste d'autorisation, toute tentative de contournement sera bloquée lors de la comparaison avec les adresses permises.
- **JavaScript** : bibliothèque [ip-address](https://www.npmjs.com/package/ip-address).
    - **N'est PAS exposée** au contournement par encodage hexadécimal, octal, Dword, URL ou mixte.
- **Ruby** : classe [IPAddr](https://ruby-doc.org/stdlib-2.0.0/libdoc/ipaddr/rdoc/IPAddr.html) du SDK.
    - **N'est PAS exposée** au contournement par encodage hexadécimal, octal, Dword, URL ou mixte.

> **Comparez à la liste d'autorisation la valeur renvoyée par la méthode ou la bibliothèque.**

Une fois l'adresse jugée valide, on applique la seconde couche. On dresse la liste de toutes les adresses IP (v4 et v6, pour éviter les contournements) des applications identifiées et de confiance, puis on compare l'adresse à cette liste (comparaison stricte de chaînes, sensible à la casse).

###### Nom de domaine

Pour valider un nom de domaine, on pense tout de suite à une résolution DNS pour vérifier qu'il existe. L'idée n'est pas mauvaise en général, mais elle expose l'application à des attaques, selon les serveurs DNS utilisés :

- Elle peut divulguer des informations à des résolveurs DNS externes.
- Un attaquant peut s'en servir pour associer un nom de domaine légitime à une adresse IP interne. Voir la partie `Exploitation tricks > Bypassing restrictions > Input validation > DNS pinning` de ce [document](https://cheatsheetseries.owasp.org/assets/Server_Side_Request_Forgery_Prevention_Cheat_Sheet_SSRF_Bible.pdf).
- Un attaquant peut s'en servir pour transmettre une charge malveillante aux résolveurs DNS internes et à l'API (SDK ou tierce) qui gère le DNS, et y déclencher une vulnérabilité.

Dans le contexte d'une SSRF, deux validations sont à faire :

1. Vérifier que la donnée est un nom de domaine valide.
2. Vérifier que ce domaine appartient à l'une des applications identifiées et de confiance (c'est là que la liste d'autorisation intervient).

Comme pour l'adresse IP, la première couche peut s'appuyer sur une bibliothèque qui contrôle le format du nom de domaine, selon la technologie utilisée :

> Nous avons vérifié que les fonctions proposées ne font aucune requête DNS.

- **JAVA :** méthode [DomainValidator.isValid](https://commons.apache.org/proper/commons-validator/apidocs/org/apache/commons/validator/routines/DomainValidator.html#isValid(java.lang.String)) de la bibliothèque [Apache Commons Validator](http://commons.apache.org/proper/commons-validator/).
- **.NET** : méthode [Uri.CheckHostName](https://docs.microsoft.com/en-us/dotnet/api/system.uri.checkhostname?view=netframework-4.8) du SDK.
- **JavaScript** : bibliothèque [is-valid-domain](https://www.npmjs.com/package/is-valid-domain).
- **Python** : module [validators.domain](https://validators.readthedocs.io/en/latest/#module-validators.domain).
- **Ruby** : aucun gem dédié valable n'a été trouvé.
    - [domainator](https://github.com/mhuggins/domainator), [public_suffix](https://github.com/weppos/publicsuffix-ruby) et [addressable](https://github.com/sporkmonger/addressable) ont été testés, mais tous considèrent `<script>alert(1)</script>.owasp.org` comme un nom de domaine valide.
    - Cette expression régulière, tirée d'[ici](https://stackoverflow.com/a/26987741), peut convenir : `^(((?!-))(xn--|_{1,1})?[a-z0-9-]{0,61}[a-z0-9]{1,1}\.)*(xn--)?([a-z0-9][a-z0-9\-]{0,60}|[a-z0-9-]{1,30}\.[a-z]{2,})$`

Exemple d'exécution de cette expression en Ruby :

```ruby
domain_names = ["owasp.org","owasp-test.org","doc-test.owasp.org","doc.owasp.org",
                "<script>alert(1)</script>","<script>alert(1)</script>.owasp.org"]
domain_names.each { |domain_name|
    if ( domain_name =~ /^(((?!-))(xn--|_{1,1})?[a-z0-9-]{0,61}[a-z0-9]{1,1}\.)*(xn--)?([a-z0-9][a-z0-9\-]{0,60}|[a-z0-9-]{1,30}\.[a-z]{2,})$/ )
        puts "[i] #{domain_name} is VALID"
    else
        puts "[!] #{domain_name} is INVALID"
    end
}
```

```bash
$ ruby test.rb
[i] owasp.org is VALID
[i] owasp-test.org is VALID
[i] doc-test.owasp.org is VALID
[i] doc.owasp.org is VALID
[!] <script>alert(1)</script> is INVALID
[!] <script>alert(1)</script>.owasp.org is INVALID
```

Une fois le nom de domaine jugé valide, on applique la seconde couche :

1. Dressez la liste d'autorisation de tous les domaines des applications identifiées et de confiance.
2. Vérifiez que le domaine reçu en fait partie (comparaison stricte de chaînes, sensible à la casse).

L'application reste malheureusement vulnérable au contournement par `DNS pinning` décrit dans ce [document](https://cheatsheetseries.owasp.org/assets/Server_Side_Request_Forgery_Prevention_Cheat_Sheet_SSRF_Bible.pdf), car une résolution DNS a lieu à l'exécution du code métier. En plus de valider le domaine, il faut donc :

1. Faire résoudre les domaines de votre organisation d'abord par votre serveur DNS interne.
2. Surveiller les domaines de la liste d'autorisation, pour détecter quand l'un d'eux est résolu vers :
   - Une adresse IP locale (V4 + V6).
   - Une IP interne de votre organisation (dans les plages privées), pour un domaine qui ne lui appartient pas.

Ce script Python3 peut servir de point de départ à cette surveillance :

```python
# Dependencies: pip install ipaddress dnspython
import ipaddress
import dns.resolver

# Configure the allowlist to check
DOMAINS_ALLOWLIST = ["owasp.org", "labslinux"]

# Configure the DNS resolver to use for all DNS queries
DNS_RESOLVER = dns.resolver.Resolver()
DNS_RESOLVER.nameservers = ["1.1.1.1"]

def verify_dns_records(domain, records, type):
    """
    Verify if one of the DNS records resolve to a non public IP address.
    Return a boolean indicating if any error has been detected.
    """
    error_detected = False
    if records is not None:
        for record in records:
            value = record.to_text().strip()
            try:
                ip = ipaddress.ip_address(value)
                # See https://docs.python.org/3/library/ipaddress.html#ipaddress.IPv4Address.is_global
                if not ip.is_global:
                    print("[!] DNS record type '%s' for domain name '%s' resolve to
                    a non public IP address '%s'!" % (type, domain, value))
                    error_detected = True
            except ValueError:
                error_detected = True
                print("[!] '%s' is not valid IP address!" % value)
    return error_detected

def check():
    """
    Perform the check of the allowlist of domains.
    Return a boolean indicating if any error has been detected.
    """
    error_detected = False
    for domain in DOMAINS_ALLOWLIST:
        # Get the IPs of the current domain
        # See https://en.wikipedia.org/wiki/List_of_DNS_record_types
        try:
            # A = IPv4 address record
            ip_v4_records = DNS_RESOLVER.query(domain, "A")
        except Exception as e:
            ip_v4_records = None
            print("[i] Cannot get A record for domain '%s': %s\n" % (domain,e))
        try:
            # AAAA = IPv6 address record
            ip_v6_records = DNS_RESOLVER.query(domain, "AAAA")
        except Exception as e:
            ip_v6_records = None
            print("[i] Cannot get AAAA record for domain '%s': %s\n" % (domain,e))
        # Verify the IPs obtained
        if verify_dns_records(domain, ip_v4_records, "A")
        or verify_dns_records(domain, ip_v6_records, "AAAA"):
            error_detected = True
    return error_detected

if __name__== "__main__":
    if check():
        exit(1)
    else:
        exit(0)
```

###### URL

N'acceptez pas d'URL complète de l'utilisateur : une URL est difficile à valider et l'analyseur peut être trompé selon la technologie, comme le montre cette [présentation](https://cheatsheetseries.owasp.org/assets/Server_Side_Request_Forgery_Prevention_Cheat_Sheet_Orange_Tsai_Talk.pdf) d'[Orange Tsai](https://twitter.com/orange_8361).

Si une information réseau est vraiment nécessaire, n'acceptez qu'une adresse IP ou un nom de domaine valide.

##### Couche réseau

Le but est ici d'empêcher *VulnerableApplication* d'appeler des applications arbitraires. Seules les *routes* autorisées lui sont ouvertes, pour limiter son accès réseau à ce dont elle a besoin.

Le pare-feu, qu'il s'agisse d'un équipement ou de celui du système d'exploitation, définit les flux légitimes.

Dans le schéma ci-dessous, un pare-feu limite l'accès de l'application, et donc l'impact d'une SSRF :

La [ségrégation réseau](https://www.mwrinfosecurity.com/our-thinking/making-the-case-for-network-segregation) (voir ces [conseils de mise en œuvre](https://www.cyber.gov.au/acsc/view-all-content/publications/implementing-network-segmentation-and-segregation)) est aussi possible et **fortement recommandée, pour bloquer les appels illégitimes directement au niveau du réseau**.

### Cas 2 : l'application peut envoyer des requêtes à N'IMPORTE QUELLE adresse IP ou domaine externe

Ce cas survient quand un utilisateur contrôle une URL vers une ressource **externe** et que l'application l'interroge (par exemple avec des [WebHooks](https://en.wikipedia.org/wiki/Webhook)). Une liste d'autorisation est impossible, car les IP et domaines sont souvent inconnus à l'avance et changent sans cesse.

Ici, *externe* désigne toute IP qui n'appartient pas au réseau interne et qu'on atteint par l'Internet public.

L'appel venant de *Vulnerable Application* :

- **Ne vise PAS** une IP ou un domaine situé *à l'intérieur* du réseau global de l'entreprise.
- Utilise une convention établie entre *VulnerableApplication* et l'IP ou le domaine attendu, pour *prouver* que l'appel est légitime.

#### Pourquoi bloquer des URL au niveau application est difficile

Vu les besoins métier, la liste d'autorisation n'est pas possible ici. Une liste de blocage n'est pas un mur infranchissable, mais c'est la meilleure solution dans ce cas : elle dit à l'application ce qu'elle ne doit **pas** faire.

Voici pourquoi il est difficile de filtrer des URL au niveau de l'application :

- L'application doit savoir détecter, dans le code, que l'IP fournie (V4 + V6) ne fait pas partie des [plages privées](https://en.wikipedia.org/wiki/Private_network) officielles, ni de *localhost*, ni des adresses *Link-Local IPv4/v6*. Tous les SDK n'offrent pas cette vérification : le développeur doit alors en comprendre lui-même tous les pièges et toutes les valeurs possibles, ce qui est exigeant.
- Même remarque pour les noms de domaine : l'entreprise doit tenir la liste de tous ses domaines internes et fournir un service central qui permet de vérifier si un domaine est interne. L'application peut interroger un résolveur DNS interne, à condition qu'il ne résolve pas les domaines externes.

#### Protections disponibles

Les parties suivantes reprennent les hypothèses de cet [exemple](server-side-request-forgery-prevention.md#example).

##### Couche application

Comme dans le cas [n°1](server-side-request-forgery-prevention.md#case-1-application-can-send-request-only-to-identified-and-trusted-applications), on suppose que l'`IP Address` ou le `domain name` est nécessaire pour créer la requête envoyée à *TargetApplication*.

La première validation des 3 types de données est la même que dans le cas [n°1](server-side-request-forgery-prevention.md#application-layer), **MAIS la seconde diffère** : il faut ici utiliser une liste de blocage.

> **Preuve de légitimité de la requête** : l'application *TargetedApplication* qui reçoit la requête doit générer un jeton aléatoire (par exemple 20 caractères alphanumériques), que l'appelant doit fournir pour que la requête soit valide (dans le corps, par un paramètre dont le nom est aussi défini par l'application et limité aux caractères `[a-z]{1,10}`). Le point d'accès ne doit accepter que des requêtes HTTP POST.

**Déroulement de la validation (si une étape échoue, la requête est rejetée) :**

1. L'application reçoit l'adresse IP ou le domaine de *TargetedApplication* et applique la première validation avec les bibliothèques ou l'expression citées dans cette [partie](server-side-request-forgery-prevention.md#application-layer).
2. La seconde validation s'applique à l'adresse IP ou au domaine de *TargetedApplication*, avec cette liste de blocage :
   - Pour une adresse IP :
     - L'application vérifie qu'elle est publique (voir l'indication du paragraphe suivant, avec l'exemple en Python).
   - Pour un nom de domaine :
        1. L'application vérifie qu'il est public en tentant de le résoudre avec le résolveur DNS qui ne connaît que les domaines internes. Celui-ci doit répondre qu'il ne connaît pas ce domaine, puisqu'on attend un domaine public.
        2. Contre l'attaque par `DNS pinning` décrite dans ce [document](https://cheatsheetseries.owasp.org/assets/Server_Side_Request_Forgery_Prevention_Cheat_Sheet_SSRF_Bible.pdf), l'application récupère toutes les adresses IP associées au domaine (enregistrements *A* + *AAAA* pour IPv4 + IPv6) et leur applique la même vérification que ci-dessus.
3. L'application reçoit le protocole à utiliser par un paramètre dédié, vérifié par rapport à une liste de protocoles permis (`HTTP` ou `HTTPS`).
4. L'application reçoit le nom du paramètre du jeton à transmettre à *TargetedApplication* par un paramètre dédié, limité aux caractères `[a-z]{1,10}`.
5. L'application reçoit le jeton lui-même par un paramètre dédié, limité aux caractères `[a-zA-Z0-9]{20}`.
6. L'application reçoit et valide, du point de vue de la sécurité, toute donnée métier nécessaire à l'appel.
7. L'application construit la requête HTTP POST **avec les seules informations validées**, puis l'envoie (*n'oubliez pas de désactiver le suivi des [redirections](https://developer.mozilla.org/en-US/docs/Web/HTTP/Redirections) dans le client web*).

##### Couche réseau

Semblable à cette [partie](server-side-request-forgery-prevention.md#network-layer).

## IMDSv2 sur AWS

Dans le cloud, une SSRF sert souvent à voler des identifiants et des jetons d'accès dans les services de métadonnées (AWS Instance Metadata Service, Azure Instance Metadata Service, serveur de métadonnées GCP).

[IMDSv2](https://aws.amazon.com/blogs/security/defense-in-depth-open-firewalls-reverse-proxies-ssrf-vulnerabilities-ec2-instance-metadata-service/) est un mécanisme de défense en profondeur d'AWS, qui atténue certains cas de SSRF.

Pour en profiter, passez à IMDSv2 et désactivez l'ancien IMDSv1. Voir la [documentation AWS](https://docs.aws.amazon.com/AWSEC2/latest/UserGuide/instancedata-data-retrieval.html) pour les détails.

## Liste de blocage (en dernier recours)

**Une liste de blocage se contourne facilement. Préférez une liste d'autorisation.**

**Si elle est inévitable, bloquez au minimum ces plages :**

| Service | IP ou domaines à bloquer |
|---------|-------------------|
| **AWS IMDS** | `169.254.169.254`, `metadata.amazonaws.com` |
| **Métadonnées GCP** | `metadata.google.internal`, `169.254.169.254` |
| **Azure IMDS** | `169.254.169.254` |
| **Localhost** | `127.0.0.0/8`, `0.0.0.0/8`, `::1/128` |
| **Adresses privées RFC1918** | `10.0.0.0/8`, `172.16.0.0/12`, `192.168.0.0/16` |
| **Multicast** | `224.0.0.0/4`, `ff00::/8` |

**Exemple complet de production :** [liste de blocage SSRF de ComputerCraft](https://github.com/cc-tweaked/CC-Tweaked/blob/b9ed66983d714bcb5c6bf15b428e01a035106dbf/projects/core/src/main/java/dan200/computercraft/core/apis/http/options/AddressPredicate.java#L112-L157)

**Sources :**

- [IANA IPv4 Special Registry](https://www.iana.org/assignments/iana-ipv4-special-registry/iana-ipv4-special-registry.xhtml)
- [IANA IPv6 Special Registry](https://www.iana.org/assignments/iana-ipv6-special-registry/iana-ipv6-special-registry.xhtml)

## Règles Semgrep

[Semgrep](https://semgrep.dev/) est un outil d'analyse statique hors ligne, en ligne de commande. Des règles toutes faites ou sur mesure permettent d'imposer des standards de code et de sécurité. Voir les [règles Semgrep](https://semgrep.dev/r?q=ssrf) sur la SSRF pour repérer et étudier d'éventuelles vulnérabilités.

## Références

Version en ligne de la [SSRF bible](https://docs.google.com/document/d/1v1TkWZtrhzRLy0bYXBcdLUedXGb9njTNIJXa3u9akHM) (cette fiche utilise la version PDF).

Article sur le [contournement des protections SSRF](https://medium.com/@vickieli/bypassing-ssrf-protection-e111ae70727b).

Articles sur les attaques SSRF : [partie 1](https://medium.com/poka-techblog/server-side-request-forgery-ssrf-attacks-part-1-the-basics-a42ba5cc244a), [partie 2](https://medium.com/poka-techblog/server-side-request-forgery-ssrf-attacks-part-2-fun-with-ipv4-addresses-eb51971e476d) et [partie 3](https://medium.com/poka-techblog/server-side-request-forgery-ssrf-part-3-other-advanced-techniques-3f48cbcad27e).

Article sur [IMDSv2](https://aws.amazon.com/blogs/security/defense-in-depth-open-firewalls-reverse-proxies-ssrf-vulnerabilities-ec2-instance-metadata-service/)

## Outils et code des schémas

- [Éditeur Mermaid en ligne](https://mermaidjs.github.io/mermaid-live-editor) et [documentation de Mermaid](https://mermaidjs.github.io/).
- [Draw.io Online Editor](https://www.draw.io/).

Code Mermaid du déroulement courant d'une SSRF (l'image PNG de cette fiche vient d'une capture d'écran) :

```text
sequenceDiagram
    participant Attacker
    participant VulnerableApplication
    participant TargetedApplication
    Attacker->>VulnerableApplication: Crafted HTTP request
    VulnerableApplication->>TargetedApplication: Request (HTTP, FTP...)
    Note left of TargetedApplication: Use payload included<br>into the request to<br>VulnerableApplication
    TargetedApplication->>VulnerableApplication: Response
    VulnerableApplication->>Attacker: Response
    Note left of VulnerableApplication: Include response<br>from the<br>TargetedApplication
```

Code XML Draw.io du schéma « [cas 1, protection de la couche réseau et flux à empêcher](https://cheatsheetseries.owasp.org/assets/Server_Side_Request_Forgery_Prevention_Cheat_Sheet_Case1_NetworkLayer_PreventFlow.xml) » (l'image PNG de cette fiche vient d'une capture d'écran).

---

- Source : [OWASP Cheat Sheet Series, Server-Side Request Forgery Prevention](https://cheatsheetseries.owasp.org/cheatsheets/Server_Side_Request_Forgery_Prevention_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

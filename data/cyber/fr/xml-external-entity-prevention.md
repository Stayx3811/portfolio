# Prévention des entités externes XML (XXE)

## Introduction

L'*injection d'entités externes XML* (XXE), qui figure au point **A4** du [Top 10 de l'OWASP](https://owasp.org/www-project-top-ten/OWASP_Top_Ten_2017/Top_10-2017_A4-XML_External_Entities_%28XXE%29), vise les applications qui analysent du XML. Elle porte l'identifiant [611](https://cwe.mitre.org/data/definitions/611.html) dans la [Common Weakness Enumeration](https://cwe.mitre.org/index.html). Elle survient quand un XML non fiable contenant une **référence à une entité externe est traité par un analyseur mal configuré**, et peut servir à plusieurs types d'incidents :

- Un déni de service du système
- Une attaque [Server Side Request Forgery](https://owasp.org/www-community/attacks/Server_Side_Request_Forgery) (SSRF)
- Un scan de ports depuis la machine de l'analyseur
- D'autres effets sur le système.

Cette fiche vous aide à éviter cette vulnérabilité.

Pour en savoir plus sur les XXE, voir [XML External Entity (XXE)](https://en.wikipedia.org/wiki/XML_external_entity_attack).

## Conseils généraux

**Le plus sûr est toujours de désactiver complètement les DTD (entités externes).** Selon l'analyseur, la méthode ressemble à ceci :

``` java
factory.setFeature("http://apache.org/xml/features/disallow-doctype-decl", true);
```

Désactiver les [DTD](https://www.w3schools.com/xml/xml_dtd.asp) protège aussi l'analyseur des dénis de service comme [Billion Laughs](https://en.wikipedia.org/wiki/Billion_laughs_attack). **Si c'est impossible, désactivez les entités externes et les déclarations de type de document externes, de la façon propre à chaque analyseur.**

### Tableau des protections d'un analyseur XML

| Protection | Par défaut (selon l'analyseur) | Rôle | **Que se passe-t-il sans elle ?** |
| ----------------------------------------------- | --------------------------- | ----------------------------------------------------- | --------------------------------------------------------- |
| **Entités externes désactivées** | En général **désactivées** (sûr) | Bloque le chargement de ressources externes | XXE complète possible → SSRF, divulgation de fichiers, scans internes |
| **Interdire la déclaration DOCTYPE** | Variable | Empêche les définitions ENTITY | Les charges XXE classiques fonctionnent pleinement |
| **Désactiver le chargement de DTD externes** | En général **désactivé** | Empêche de charger des DTD distantes | Permet les XXE aveugles et les SSRF derrière un pare-feu |
| **Mode de traitement sécurisé** | Variable | Limite la récursion, l'accès réseau et l'expansion d'entités | Déni de service Billion Laughs et épuisement des ressources possibles |
| **Désactiver les entités paramètres** | Variable | Empêche les injections `%entity;` | Des charges XXE avancées contournent les protections simples |
| **XInclude désactivé** | En général **désactivé** | Empêche d'inclure des fichiers externes | Lecture de fichiers par `file://` et SSRF possibles |
| **Limiter le nombre d'expansions d'entités** | En général **activé** | Empêche l'abus d'entités récursives | Mémoire épuisée → déni de service de l'analyseur ou du serveur |
| **Validation de schéma sans accès externe** | En général sûr | Garantit que la validation ne charge pas d'URL externes | Appels HTTP externes discrets pendant la validation |

### Tableau d'impact rapide (que se passe-t-il sans protection ?)

| Protection absente | Vulnérabilité obtenue |
| --------------------------------------- | -------------------------------------------- |
| DOCTYPE non désactivé | XXE classique pleinement exploitable |
| Entités externes activées | SSRF, exfiltration de fichiers, scan de ports |
| Chargement de DTD externes permis | XXE aveugle → SSRF cachées |
| Aucune limite d'expansion | Déni de service Billion Laughs |
| XInclude activé | Divulgation de fichiers locaux + SSRF |
| Traitement sécurisé désactivé | Protections critiques contournées |
| La validation de schéma charge des URL externes | L'application envoie des requêtes sortantes non voulues |

### Règles minimales de durcissement XML

- Désactiver DOCTYPE
- Désactiver les entités externes
- Désactiver le chargement de DTD externes
- Activer le mode de traitement sécurisé
- Désactiver XInclude
- Limiter l'expansion d'entités
- Ne pas utiliser d'anciens analyseurs XML
- Ne jamais analyser du XML non fiable avec les réglages par défaut

**Les parties suivantes détaillent la prévention des XXE dans plusieurs langages (C++, Cold Fusion, Java, .NET, iOS, PHP, Python, règles Semgrep) et leurs analyseurs XML courants.**

## C/C++

### libxml2

L'énumération [xmlParserOption](http://xmlsoft.org/html/libxml-parser.html#xmlParserOption) ne doit pas contenir ces options :

- `XML_PARSE_NOENT` : développe les entités et les remplace par leur texte
- `XML_PARSE_DTDLOAD` : charge la DTD externe

Note :

Selon [ce message](https://mail.gnome.org/archives/xml/2012-October/msg00045.html), les XXE sont désactivées par défaut depuis la version 2.9 de libxml2, grâce à ce [correctif](https://gitlab.gnome.org/GNOME/libxml2/commit/4629ee02ac649c27f9c0cf98ba017c6b5526070f).

Cherchez si ces API sont utilisées et vérifiez que ni `XML_PARSE_NOENT` ni `XML_PARSE_DTDLOAD` ne figurent dans les paramètres :

- `xmlCtxtReadDoc`
- `xmlCtxtReadFd`
- `xmlCtxtReadFile`
- `xmlCtxtReadIO`
- `xmlCtxtReadMemory`
- `xmlCtxtUseOptions`
- `xmlParseInNodeContext`
- `xmlReadDoc`
- `xmlReadFd`
- `xmlReadFile`
- `xmlReadIO`
- `xmlReadMemory`

### libxerces-c

Avec `XercesDOMParser`, faites ceci pour éviter les XXE :

``` cpp
XercesDOMParser *parser = new XercesDOMParser;
parser->setCreateEntityReferenceNodes(true);
parser->setDisableDefaultEntityResolution(true);
```

Avec SAXParser, faites ceci pour éviter les XXE :

``` cpp
SAXParser* parser = new SAXParser;
parser->setDisableDefaultEntityResolution(true);
```

Avec SAX2XMLReader, faites ceci pour éviter les XXE :

``` cpp
SAX2XMLReader* reader = XMLReaderFactory::createXMLReader();
parser->setFeature(XMLUni::fgXercesDisableDefaultEntityResolution, true);
```

## ColdFusion

Selon [cet article](https://hoyahaxa.blogspot.com/2022/11/on-coldfusion-xxe-and-other-xml-attacks.html), Adobe ColdFusion et Lucee ont tous deux des mécanismes intégrés pour désactiver les entités externes XML.

### Adobe ColdFusion

Depuis ColdFusion 2018 Update 14 et ColdFusion 2021 Update 4, toutes les fonctions natives qui traitent du XML ont un argument qui désactive les entités externes. Comme il n'existe pas de réglage global, le développeur doit vérifier que chaque appel utilise les bonnes options.

D'après la [documentation de la fonction XmlParse()](https://helpx.adobe.com/coldfusion/cfml-reference/coldfusion-functions/functions-t-z/xmlparse.html), ce code désactive les XXE :

```
<cfset parseroptions = structnew()>
<cfset parseroptions.ALLOWEXTERNALENTITIES = false>
<cfscript>
a = XmlParse("xml.xml", false, parseroptions);
writeDump(a);
</cfscript>
```

La structure « parseroptions » ci-dessus peut aussi servir d'argument aux autres fonctions qui traitent du XML, comme :

```
XxmlSearch(xmldoc, xpath,parseroptions);

XmlTransform(xmldoc,xslt,parseroptions);

isXML(xmldoc,parseroptions);
```

### Lucee

Depuis Lucee 5.3.4.51, vous pouvez désactiver les entités externes XML en ajoutant ceci à votre Application.cfc :

```
this.xmlFeatures = {
     externalGeneralEntities: false,
     secure: true,
     disallowDoctypeDecl: true
};
```

Les entités externes XML sont désactivées par défaut depuis Lucee 5.4.2.10 et Lucee 6.0.0.514.

## Java

**La plupart des analyseurs XML Java activent les XXE par défaut : ce langage est donc particulièrement exposé, et il faut les désactiver explicitement.** Cette partie explique comment faire dans les analyseurs Java les plus courants.

### JAXP DocumentBuilderFactory, SAXParserFactory et DOM4J

Les analyseurs `XML` `DocumentBuilderFactory,` `SAXParserFactory` et `DOM4J` se protègent des XXE par les mêmes techniques.

**Pour rester bref, nous ne montrons que la protection de `DocumentBuilderFactory`. Des consignes supplémentaires figurent dans le code d'exemple**

 La méthode [setFeature](https://docs.oracle.com/javase/7/docs/api/javax/xml/parsers/DocumentBuilderFactory.html#setFeature(java.lang.String,%20boolean)) de `DocumentBuilderFactory` (JAXP) permet de choisir les fonctions de l'analyseur à activer ou à désactiver.

Ces fonctions se règlent sur la fabrique ou par la méthode [setFeature](https://docs.oracle.com/javase/7/docs/api/org/xml/sax/XMLReader.html#setFeature%28java.lang.String,%20boolean%29) du `XMLReader` sous-jacent.

**Chaque analyseur a ses propres réglages pour les DTD et les entités externes. Désactiver tout traitement des DTD évite la plupart des XXE, mais il faut aussi désactiver XInclude, ou vérifier qu'il n'est pas activé.**

**Depuis le JDK 6, l'option [FEATURE_SECURE_PROCESSING](https://docs.oracle.com/javase/6/docs/api/javax/xml/XMLConstants.html#FEATURE_SECURE_PROCESSING) demande à l'analyseur de traiter le XML de façon sécurisée**. Son comportement dépend de l'implémentation. Elle peut aider contre l'épuisement des ressources, sans toujours empêcher l'expansion d'entités. Plus de détails [ici](https://docs.oracle.com/en/java/javase/13/security/java-api-xml-processing-jaxp-security-guide.html#GUID-88B04BE2-35EF-4F61-B4FA-57A0E9102342).

Pour un exemple avec coloration syntaxique utilisant `SAXParserFactory`, voir [ici](https://gist.github.com/asudhakar02/45e2e6fd8bcdfb4bc3b2). Exemple de code qui désactive complètement les DTD (doctypes) :

``` java
import javax.xml.parsers.DocumentBuilderFactory;
import javax.xml.parsers.ParserConfigurationException; // catching unsupported features
import javax.xml.XMLConstants;

...

DocumentBuilderFactory dbf = DocumentBuilderFactory.newInstance();
String FEATURE = null;
try {
    // This is the PRIMARY defense. If DTDs (doctypes) are disallowed, almost all
    // XML entity attacks are prevented
    // Xerces 2 only - http://xerces.apache.org/xerces2-j/features.html#disallow-doctype-decl
    FEATURE = "http://apache.org/xml/features/disallow-doctype-decl";
    dbf.setFeature(FEATURE, true);

    // and these as well, per Timothy Morgan's 2014 paper: "XML Schema, DTD, and Entity Attacks"
    dbf.setXIncludeAware(false);

    // remaining parser logic
    ...
} catch (ParserConfigurationException e) {
    // This should catch a failed setFeature feature
    // NOTE: Each call to setFeature() should be in its own try/catch otherwise subsequent calls will be skipped.
    // This is only important if you're ignoring errors for multi-provider support.
    logger.info("ParserConfigurationException was thrown. The feature '" + FEATURE
    + "' is not supported by your XML processor.");
    ...
} catch (SAXException e) {
    // On Apache, this should be thrown when disallowing DOCTYPE
    logger.warning("A DOCTYPE was passed into the XML document");
    ...
} catch (IOException e) {
    // XXE that points to a file that doesn't exist
    logger.error("IOException occurred, XXE may still possible: " + e.getMessage());
    ...
}

// Load XML file or stream using a XXE agnostic configured parser...
DocumentBuilder safebuilder = dbf.newDocumentBuilder();
```

Si vous ne pouvez pas désactiver complètement les DTD :

``` java
import javax.xml.parsers.DocumentBuilderFactory;
import javax.xml.parsers.ParserConfigurationException; // catching unsupported features
import javax.xml.XMLConstants;

...

DocumentBuilderFactory dbf = DocumentBuilderFactory.newInstance();

String[] featuresToDisable = {
    // Xerces 1 - http://xerces.apache.org/xerces-j/features.html#external-general-entities
    // Xerces 2 - http://xerces.apache.org/xerces2-j/features.html#external-general-entities
    // JDK7+ - http://xml.org/sax/features/external-general-entities
    //This feature has to be used together with the following one, otherwise it will not protect you from XXE for sure
    "http://xml.org/sax/features/external-general-entities",

    // Xerces 1 - http://xerces.apache.org/xerces-j/features.html#external-parameter-entities
    // Xerces 2 - http://xerces.apache.org/xerces2-j/features.html#external-parameter-entities
    // JDK7+ - http://xml.org/sax/features/external-parameter-entities
    //This feature has to be used together with the previous one, otherwise it will not protect you from XXE for sure
    "http://xml.org/sax/features/external-parameter-entities",

    // Disable external DTDs as well
    "http://apache.org/xml/features/nonvalidating/load-external-dtd"
}

for (String feature : featuresToDisable) {
    try {    
        dbf.setFeature(feature, false); 
    } catch (ParserConfigurationException e) {
        // This should catch a failed setFeature feature
        logger.info("ParserConfigurationException was thrown. The feature '" + feature
        + "' is probably not supported by your XML processor.");
        ...
    }
}

try {
    // Add these as per Timothy Morgan's 2014 paper: "XML Schema, DTD, and Entity Attacks"
    dbf.setXIncludeAware(false);
    dbf.setExpandEntityReferences(false);
        
    // As stated in the documentation, "Feature for Secure Processing (FSP)" is the central mechanism that will
    // help you safeguard XML processing. It instructs XML processors, such as parsers, validators, 
    // and transformers, to try and process XML securely, and the FSP can be used as an alternative to
    // dbf.setExpandEntityReferences(false); to allow some safe level of Entity Expansion
    // Exists from JDK6.
    dbf.setFeature(XMLConstants.FEATURE_SECURE_PROCESSING, true);

    // And, per Timothy Morgan: "If for some reason support for inline DOCTYPEs are a requirement, then
    // ensure the entity settings are disabled (as shown above) and beware that SSRF attacks
    // (http://cwe.mitre.org/data/definitions/918.html) and denial
    // of service attacks (such as billion laughs or decompression bombs via "jar:") are a risk."

    // remaining parser logic
    ...
} catch (ParserConfigurationException e) {
    // This should catch a failed setFeature feature
    logger.info("ParserConfigurationException was thrown. The feature 'XMLConstants.FEATURE_SECURE_PROCESSING'"
    + " is probably not supported by your XML processor.");
    ...
} catch (SAXException e) {
    // On Apache, this should be thrown when disallowing DOCTYPE
    logger.warning("A DOCTYPE was passed into the XML document");
    ...
} catch (IOException e) {
    // XXE that points to a file that doesn't exist
    logger.error("IOException occurred, XXE may still possible: " + e.getMessage());
    ...
}

// Load XML file or stream using a XXE agnostic configured parser...
DocumentBuilder safebuilder = dbf.newDocumentBuilder();
```

[Xerces 1](https://xerces.apache.org/xerces-j/) [Features](https://xerces.apache.org/xerces-j/features.html):

- N'incluez pas d'entités externes : réglez [cette option](https://xerces.apache.org/xerces-j/features.html#external-general-entities) sur `false`.
- N'incluez pas d'entités paramètres : réglez [cette option](https://xerces.apache.org/xerces-j/features.html#external-parameter-entities) sur `false`.
- N'incluez pas de DTD externes : réglez [cette option](https://xerces.apache.org/xerces-j/features.html#load-external-dtd) sur `false`.

[Xerces 2](https://xerces.apache.org/xerces2-j/) [Features](https://xerces.apache.org/xerces2-j/features.html):

- Interdisez les DTD internes : réglez [cette option](https://xerces.apache.org/xerces2-j/features.html#disallow-doctype-decl) sur `true`.
- N'incluez pas d'entités externes : réglez [cette option](https://xerces.apache.org/xerces2-j/features.html#external-general-entities) sur `false`.
- N'incluez pas d'entités paramètres : réglez [cette option](https://xerces.apache.org/xerces2-j/features.html#external-parameter-entities) sur `false`.
- N'incluez pas de DTD externes : réglez [cette option](https://xerces.apache.org/xerces-j/features.html#load-external-dtd) sur `false`.

**Note :** ces défenses demandent au moins Java 7 update 67 ou Java 8 update 20, car les contre-mesures de `DocumentBuilderFactory` et SAXParserFactory ne fonctionnent pas dans les versions antérieures, voir [CVE-2014-6517](http://www.cvedetails.com/cve/CVE-2014-6517/).

### XMLInputFactory (un analyseur StAX)

Les analyseurs [StAX](http://en.wikipedia.org/wiki/StAX) comme [`XMLInputFactory`](http://docs.oracle.com/javase/7/docs/api/javax/xml/stream/XMLInputFactory.html) permettent de régler diverses propriétés et fonctions.

Pour protéger un `XMLInputFactory` Java des XXE, désactivez complètement les DTD (doctypes) :

``` java
// This disables DTDs entirely for that factory
xmlInputFactory.setProperty(XMLInputFactory.SUPPORT_DTD, false);
```

ou, si vous ne pouvez pas les désactiver complètement :

``` java
// This causes XMLStreamException to be thrown if external DTDs are accessed.
xmlInputFactory.setProperty(XMLConstants.ACCESS_EXTERNAL_DTD, "");
// disable external entities
xmlInputFactory.setProperty("javax.xml.stream.isSupportingExternalEntities", false);
```

Le réglage `xmlInputFactory.setProperty(XMLConstants.ACCESS_EXTERNAL_SCHEMA, "");` n'est pas nécessaire, car XMLInputFactory dépend de Validator pour valider le XML par rapport aux schémas. Voir la partie [Validator](#validator) pour la configuration.

### Analyseur DOM d'Oracle

Suivez la [recommandation d'Oracle](https://docs.oracle.com/en/database/oracle/oracle-database/18/adxdk/security-considerations-oracle-xml-developers-kit.html#GUID-45303542-41DE-4455-93B3-854A826EF8BB), par exemple :

``` java
    // Extend oracle.xml.parser.v2.XMLParser
    DOMParser domParser = new DOMParser();

    // Do not expand entity references
    domParser.setAttribute(DOMParser.EXPAND_ENTITYREF, false);

    // dtdObj is an instance of oracle.xml.parser.v2.DTD
    domParser.setAttribute(DOMParser.DTD_OBJECT, dtdObj);

    // Do not allow more than 11 levels of entity expansion
    domParser.setAttribute(DOMParser.ENTITY_EXPANSION_DEPTH, 12);
```

### TransformerFactory

Pour protéger un `javax.xml.transform.TransformerFactory` des XXE, faites ceci :

``` java
TransformerFactory tf = TransformerFactory.newInstance();
tf.setAttribute(XMLConstants.ACCESS_EXTERNAL_DTD, "");
tf.setAttribute(XMLConstants.ACCESS_EXTERNAL_STYLESHEET, "");
```

### Validator

Pour protéger un `javax.xml.validation.Validator` des XXE, faites ceci :

``` java
SchemaFactory factory = SchemaFactory.newInstance("http://www.w3.org/2001/XMLSchema");
factory.setProperty(XMLConstants.ACCESS_EXTERNAL_DTD, "");
factory.setProperty(XMLConstants.ACCESS_EXTERNAL_SCHEMA, "");
Schema schema = factory.newSchema();
Validator validator = schema.newValidator();
validator.setProperty(XMLConstants.ACCESS_EXTERNAL_DTD, "");
validator.setProperty(XMLConstants.ACCESS_EXTERNAL_SCHEMA, "");
```

### SchemaFactory

Pour protéger un `javax.xml.validation.SchemaFactory` des XXE, faites ceci :

``` java
SchemaFactory factory = SchemaFactory.newInstance("http://www.w3.org/2001/XMLSchema");
factory.setProperty(XMLConstants.ACCESS_EXTERNAL_DTD, "");
factory.setProperty(XMLConstants.ACCESS_EXTERNAL_SCHEMA, "");
Schema schema = factory.newSchema(Source);
```

### SAXTransformerFactory

Pour protéger un `javax.xml.transform.sax.SAXTransformerFactory` des XXE, faites ceci :

``` java
SAXTransformerFactory sf = SAXTransformerFactory.newInstance();
sf.setAttribute(XMLConstants.ACCESS_EXTERNAL_DTD, "");
sf.setAttribute(XMLConstants.ACCESS_EXTERNAL_STYLESHEET, "");
sf.newXMLFilter(Source);
```

**Note : ces `XMLConstants` demandent JAXP 1.5, ajouté à Java dans les versions 7u40 et 8 :**

- `javax.xml.XMLConstants.ACCESS_EXTERNAL_DTD`
- `javax.xml.XMLConstants.ACCESS_EXTERNAL_SCHEMA`
- `javax.xml.XMLConstants.ACCESS_EXTERNAL_STYLESHEET`

### XMLReader

Pour protéger le `org.xml.sax.XMLReader` de Java des XXE, faites ceci :

``` java
XMLReader reader = XMLReaderFactory.createXMLReader();
reader.setFeature("http://apache.org/xml/features/disallow-doctype-decl", true);
// This may not be strictly required as DTDs shouldn't be allowed at all, per previous line.
reader.setFeature("http://apache.org/xml/features/nonvalidating/load-external-dtd", false);
reader.setFeature("http://xml.org/sax/features/external-general-entities", false);
reader.setFeature("http://xml.org/sax/features/external-parameter-entities", false);
```

### SAXReader

Pour protéger un `org.dom4j.io.SAXReader` Java des XXE, faites ceci :

``` java
saxReader.setFeature("http://apache.org/xml/features/disallow-doctype-decl", true);
saxReader.setFeature("http://xml.org/sax/features/external-general-entities", false);
saxReader.setFeature("http://xml.org/sax/features/external-parameter-entities", false);
```

S'il manque l'une de ces lignes à votre code, il peut être vulnérable aux XXE.

### SAXBuilder

Pour protéger un `org.jdom2.input.SAXBuilder` Java des XXE, interdisez complètement les DTD (doctypes) :

``` java
SAXBuilder builder = new SAXBuilder();
builder.setFeature("http://apache.org/xml/features/disallow-doctype-decl",true);
Document doc = builder.build(new File(fileName));
```

Si c'est impossible, désactivez les entités externes et l'expansion d'entités :

``` java
SAXBuilder builder = new SAXBuilder();
builder.setFeature("http://xml.org/sax/features/external-general-entities", false);
builder.setFeature("http://xml.org/sax/features/external-parameter-entities", false);
builder.setFeature("http://apache.org/xml/features/nonvalidating/load-external-dtd", false);
builder.setExpandEntities(false);
Document doc = builder.build(new File(fileName));
```

### EntityResolver sans effet

Pour les API qui acceptent un `EntityResolver`, on peut empêcher la résolution des entités en [fournissant une implémentation sans effet](https://wiki.sei.cmu.edu/confluence/display/java/IDS17-J.+Prevent+XML+External+Entity+Attacks) :

```java
public final class NoOpEntityResolver implements EntityResolver {
    public InputSource resolveEntity(String publicId, String systemId) {
        return new InputSource(new StringReader(""));
    }
}

// ...

xmlReader.setEntityResolver(new NoOpEntityResolver());
documentBuilder.setEntityResolver(new NoOpEntityResolver());
```

ou plus simplement :

```java
EntityResolver noop = (publicId, systemId) -> new InputSource(new StringReader(""));
xmlReader.setEntityResolver(noop);
documentBuilder.setEntityResolver(noop);
```

### JAXB Unmarshaller

**La source passée à la fonction `unmarshal` de `javax.xml.bind.Unmarshaller` doit être un `javax.xml.stream.XMLStreamReader` créé par un `javax.xml.stream.XMLInputFactory` aux propriétés sûres, c'est-à-dire avec `XMLInputFactory.SUPPORT_DTD` et `XMLInputFactory.IS_SUPPORTING_EXTERNAL_ENTITIES` à `false`.** Par exemple :

``` java
File file = new File(xmlPath);
XMLInputFactory xif = XMLInputFactory.newFactory();
xif.setProperty(XMLInputFactory.SUPPORT_DTD, false);
xif.setProperty(XMLInputFactory.IS_SUPPORTING_EXTERNAL_ENTITIES, false);
XMLStreamReader xsr = null;
try {
    xsr = xif.createXMLStreamReader(new StreamSource(file));
} catch (XMLStreamException e) {
    throw new RuntimeException(e);
}  
Unmarshaller um = jc.createUnmarshaller();
um.unmarshal(xsr);
```

Les méthodes `createXMLStreamReader` et `unmarshal` ont plusieurs surcharges selon le type de source : choisissez la bonne et convertissez si besoin.

### XPathExpression

**Comme `javax.xml.xpath.XPathExpression` ne peut pas être sécurisé seul, les données non fiables doivent d'abord passer par un autre analyseur XML qui peut l'être.**

Par exemple :

``` java
DocumentBuilderFactory df = DocumentBuilderFactory.newInstance();
df.setAttribute(XMLConstants.ACCESS_EXTERNAL_DTD, "");
df.setAttribute(XMLConstants.ACCESS_EXTERNAL_SCHEMA, "");
DocumentBuilder builder = df.newDocumentBuilder();
String result = new XPathExpression().evaluate( builder.parse(
                            new ByteArrayInputStream(xml.getBytes())) );
```

### java.beans.XMLDecoder

**La méthode [readObject()](https://docs.oracle.com/javase/8/docs/api/java/beans/XMLDecoder.html#readObject--) de cette classe est fondamentalement dangereuse.**

**Non seulement le XML qu'elle analyse est exposé aux XXE, mais la méthode peut construire n'importe quel objet Java et [exécuter du code arbitraire, comme décrit ici](http://stackoverflow.com/questions/14307442/is-it-safe-to-use-xmldecoder-to-read-document-files).**

**Il n'existe aucun moyen de l'utiliser de façon sûre, sauf à faire confiance à l'entrée ou à la valider correctement.**

**Nous conseillons donc fortement d'éviter complètement cette classe et de la remplacer par un analyseur XML sûr ou bien configuré, comme décrit dans cette fiche.**

### Autres analyseurs XML

**Beaucoup de bibliothèques tierces analysent du XML, directement ou par d'autres bibliothèques. Testez et vérifiez que leur analyseur est protégé des XXE par défaut.** Sinon, cherchez les options qui désactivent toute inclusion de ressource externe, comme dans les exemples ci-dessus. Si aucun réglage n'est accessible, faites d'abord passer le contenu non fiable par un analyseur sûr, puis par l'analyseur tiers, comme pour l'Unmarshaller.

#### Vulnérabilités XXE de Spring Framework MVC/OXM

Des vulnérabilités XXE ont été trouvées dans [Spring OXM](https://pivotal.io/security/cve-2013-4152) et [Spring MVC](https://pivotal.io/security/cve-2013-7315). Ces versions de Spring Framework sont vulnérables :

- **3.0.0** à **3.2.3** (Spring OXM et Spring MVC)
- **4.0.0.M1** (Spring OXM)
- **4.0.0.M1-4.0.0.M2** (Spring MVC)

D'autres problèmes ont été corrigés plus tard : pour tous les régler, Spring conseille de passer à Spring Framework 3.2.8+ ou 4.0.2+.

Pour Spring OXM, il s'agit de l'usage de org.springframework.oxm.jaxb.Jaxb2Marshaller. **La CVE de Spring OXM précise que deux situations d'analyse XML relèvent du développeur, et que les deux autres relèvent de Spring et ont été corrigées.**

Voici ce qu'elle dit :

Deux situations à gérer par le développeur :

- Avec un `DOMSource`, le XML a déjà été analysé par le code de l'utilisateur, et c'est à ce code de se protéger des XXE.
- Avec un `StAXSource`, le XMLStreamReader a déjà été créé par le code de l'utilisateur, et c'est à ce code de se protéger des XXE.

Le problème corrigé par Spring :

Pour les instances SAXSource et StreamSource, Spring traitait par défaut les entités externes, ce qui créait la vulnérabilité.

Voici un usage de StreamSource qui était vulnérable, et qui est désormais sûr avec une version corrigée de Spring OXM ou Spring MVC :

``` java
import org.springframework.oxm.Jaxb2Marshaller;
import org.springframework.oxm.jaxb.Jaxb2Marshaller;

Jaxb2Marshaller marshaller = new Jaxb2Marshaller();
// Must cast return Object to whatever type you are unmarshalling
marshaller.unmarshal(new StreamSource(new StringReader(some_string_containing_XML));
```

Selon le [descriptif de la CVE de Spring OXM](https://pivotal.io/security/cve-2013-4152), ce code est donc sûr. Mais avec un DOMSource ou un StAXSource, c'est à vous de protéger ces sources des XXE.

#### Castor

**Castor est un framework de liaison de données pour Java. Il convertit entre objets Java, XML et tables relationnelles. Ses fonctions XML antérieures à la version 1.3.3 sont vulnérables aux XXE : passez à la dernière version.** Pour en savoir plus, voir le [fichier de configuration XML](https://castor-data-binding.github.io/castor/reference-guide/reference/xml/xml-properties.html) officiel

## .NET

**Les informations à jour sur les XXE en .NET viennent directement de l'[application web de tests unitaires de Dean Fleming](https://github.com/deanf1/dotnet-security-unit-tests), qui couvre tous les analyseurs XML .NET pris en charge et montre quand ils sont protégés ou non. Ces tests ne portent que sur l'injection depuis un fichier, pas sur les DTD directes (utilisées par les dénis de service).**

Pour les dénis de service par DTD directe (comme [Billion laughs](https://en.wikipedia.org/wiki/Billion_laughs_attack)), une [application de test distincte de Josh Grossman, de Bounce Security](https://github.com/BounceSecurity/BillionLaughsTester), vérifie que .NET >=4.5.2 est protégé.

Auparavant, ces informations venaient d'articles plus anciens, peut-être pas exacts à 100 %, dont :

- [James Jardine's excellent .NET XXE article](https://www.jardinesoftware.net/2016/05/26/xxe-and-net/).
- [Guidance from Microsoft on how to prevent XXE and XML Denial of Service in .NET](http://msdn.microsoft.com/en-us/magazine/ee335713.aspx).

### Vue d'ensemble de la sécurité des analyseurs .NET

Voici tous les analyseurs XML .NET pris en charge et leur niveau de sécurité par défaut. Chacun est détaillé après cette liste.

XDocument (LINQ to XML)

Cet analyseur est protégé des entités externes en version 4.5.2 de .NET Framework, et de Billion Laughs à partir de la version 4.5.2 ; on ne sait pas s'il l'est avant.

#### XmlDocument, XmlTextReader, XPathNavigator : sécurité par défaut

Ces analyseurs sont vulnérables aux entités externes et à Billion Laughs avant la version 4.5.2, et protégés à partir de celle-ci.

#### XmlDictionaryReader, XmlNodeReader, XmlReader : sécurité par défaut

Ces analyseurs ne sont vulnérables ni aux entités externes ni à Billion Laughs, avant comme après la version 4.5.2. À partir de ≥4.5.2, ils ne traitent même plus la DTD interne par défaut. Si vous l'autorisez, une tentative de déni de service déclenche quand même une exception, comme indiqué plus haut.

### ASP.NET

Une application ASP.NET ≥ .NET 4.5.2 doit aussi régler `<httpRuntime targetFramework="..." />` à ≥4.5.2 dans son `Web.config`, sous peine d'être vulnérable quelle que soit la version réelle de .NET. Omettre cette balise donne aussi un comportement dangereux par défaut.

Pour lire le tableau ci-dessus, la `.NET Framework Version` d'une application ASP.NET est soit la version de .NET utilisée pour la compiler, soit le `targetFramework` de httpRuntime (Web.config) : **la plus basse des deux**.

Ne confondez pas cette balise avec une balise semblable : `<compilation targetFramework="..." />`, ni avec le targetFramework des assemblies ou projets, qui **ne suffisent pas** à obtenir la sécurité par défaut du tableau ci-dessus.

### LINQ to XML

**Les objets `XElement` et `XDocument` de la bibliothèque `System.Xml.Linq` sont protégés par défaut des XXE par fichier externe et des dénis de service.** `XElement` n'analyse que les éléments du fichier XML et ignore donc les DTD. `XDocument` a son XmlResolver [désactivé par défaut](https://docs.microsoft.com/en-us/dotnet/standard/linq/linq-xml-security), ce qui le protège des SSRF. Les DTD y sont [activées par défaut](https://referencesource.microsoft.com/#System.Xml.Linq/System/Xml/Linq/XLinq.cs,71f4626a3d6f9bad), mais depuis les versions ≥4.5.2 il n'est **pas** vulnérable au déni de service ; il peut l'être dans les versions antérieures. Voir les [conseils de Microsoft contre les XXE et les dénis de service XML en .NET](http://msdn.microsoft.com/en-us/magazine/ee335713.aspx)

### XmlDictionaryReader

**`System.Xml.XmlDictionaryReader` est sûr par défaut : quand il tente d'analyser la DTD, le compilateur lève l'exception « CData elements not valid at top level of an XML document ». Il devient dangereux s'il est construit avec un autre analyseur XML non sûr.**

### XmlDocument

**Avant .NET Framework 4.5.2, `System.Xml.XmlDocument` est dangereux par défaut. L'objet `XmlDocument` contient un `XmlResolver` qu'il faut mettre à null avant la version 4.5.2. À partir de celle-ci, `XmlResolver` vaut null par défaut.**

L'exemple suivant montre comment le rendre sûr :

``` csharp
 static void LoadXML()
 {
   string xxePayload = "<!DOCTYPE doc [<!ENTITY win SYSTEM 'file:///C:/Users/testdata2.txt'>]>"
                     + "<doc>&win;</doc>";
   string xml = "<?xml version='1.0' ?>" + xxePayload;

   XmlDocument xmlDoc = new XmlDocument();
   // Setting this to NULL disables DTDs - Its NOT null by default.
   xmlDoc.XmlResolver = null;
   xmlDoc.LoadXml(xml);
   Console.WriteLine(xmlDoc.InnerText);
   Console.ReadLine();
 }
```

**À partir de .NET Framework ≥4.5.2, il est sûr par défaut**.

`XmlDocument` peut devenir dangereux si vous créez votre propre `XmlResolver` non nul, avec des réglages par défaut ou peu sûrs. Si vous devez activer les DTD, l'[article MSDN cité](https://msdn.microsoft.com/en-us/magazine/ee335713.aspx) explique en détail comment le faire sans danger.

### XmlNodeReader

Les objets `System.Xml.XmlNodeReader` sont sûrs par défaut et ignorent les DTD, même construits avec un analyseur non sûr ou enveloppés dans un autre.

### XmlReader

Les objets `System.Xml.XmlReader` sont sûrs par défaut.

Leur propriété ProhibitDtd vaut false par défaut jusqu'à .NET Framework 4.0, et leur propriété `DtdProcessing` vaut Prohibit à partir de .NET 4.0.

De plus, à partir de .NET 4.5.2, le `XmlReaderSettings` du `XmlReader` a son `XmlResolver` à null par défaut, ce qui ajoute une couche de sécurité.

À partir de la version 4.5.2, un `XmlReader` ne devient donc dangereux que si `DtdProcessing` vaut Parse et que le `XmlResolver` de `XmlReaderSetting` est non nul, avec des réglages par défaut ou peu sûrs. Si vous devez activer les DTD, l'[article MSDN cité](https://msdn.microsoft.com/en-us/magazine/ee335713.aspx) explique en détail comment le faire sans danger.

### XmlTextReader

`System.Xml.XmlTextReader` est **dangereux** par défaut avant .NET Framework 4.5.2. Voici comment le rendre sûr selon la version :

#### Avant .NET 4.0

Avant .NET Framework 4.0, l'analyse des DTD par les objets `XmlReader` comme `XmlTextReader` dépend de la propriété booléenne `ProhibitDtd` des classes `System.Xml.XmlReaderSettings` et `System.Xml.XmlTextReader`.

Mettez-la à true pour désactiver complètement les DTD internes.

``` csharp
XmlTextReader reader = new XmlTextReader(stream);
// NEEDED because the default is FALSE!!
reader.ProhibitDtd = true;  
```

#### .NET 4.0 à .NET 4.5.2

**Dans .NET Framework 4.0, l'analyse des DTD a changé. La propriété `ProhibitDtd` est obsolète et remplacée par `DtdProcessing`.**

**Mais les réglages par défaut n'ont pas changé : `XmlTextReader` reste donc vulnérable aux XXE par défaut.**

**Régler `DtdProcessing` sur `Prohibit` lève une exception si le XML contient un élément `<!DOCTYPE>`.**

Pour définir cette valeur vous-même :

``` csharp
XmlTextReader reader = new XmlTextReader(stream);
// NEEDED because the default is Parse!!
reader.DtdProcessing = DtdProcessing.Prohibit;  
```

Vous pouvez aussi régler `DtdProcessing` sur `Ignore` : un élément `<!DOCTYPE>` ne lève alors pas d'exception, il est simplement ignoré. Enfin, réglez `DtdProcessing` sur `Parse` si vous voulez vraiment traiter les DTD internes.

#### .NET 4.5.2 et suivants

À partir de .NET Framework 4.5.2, le `XmlResolver` interne de `XmlTextReader` vaut null par défaut, donc `XmlTextReader` ignore les DTD. `XmlTextReader` peut devenir dangereux si vous créez votre propre `XmlResolver` non nul, avec des réglages par défaut ou peu sûrs.

### XPathNavigator

`System.Xml.XPath.XPathNavigator` est **dangereux** par défaut avant .NET Framework 4.5.2.

En effet, il implémente des objets `IXPathNavigable` comme `XmlDocument`, eux aussi dangereux par défaut avant la version 4.5.2.

Vous pouvez rendre `XPathNavigator` sûr en passant un analyseur sûr comme `XmlReader` (sûr par défaut) au constructeur de `XPathDocument`.

Voici un exemple :

``` csharp
XmlReader reader = XmlReader.Create("example.xml");
XPathDocument doc = new XPathDocument(reader);
XPathNavigator nav = doc.CreateNavigator();
string xml = nav.InnerXml.ToString();
```

À partir de .NET Framework ≥4.5.2, XPathNavigator est **sûr par défaut**.

### XslCompiledTransform

`System.Xml.Xsl.XslCompiledTransform` (un transformateur XML) est sûr par défaut, tant que l'analyseur qu'on lui donne l'est aussi.

En effet, l'analyseur par défaut des méthodes `Transform()` est un `XmlReader`, sûr par défaut (voir plus haut).

[The source code for this method is here.](http://www.dotnetframework.org/default.aspx/4@0/4@0/DEVDIV_TFS/Dev10/Releases/RTMRel/ndp/fx/src/Xml/System/Xml/Xslt/XslCompiledTransform@cs/1305376/XslCompiledTransform@cs)

Certaines méthodes `Transform()` acceptent un `XmlReader` ou un `IXPathNavigable` (par exemple `XmlDocument`) : si vous leur passez un analyseur non sûr, `Transform` ne le sera pas non plus.

## iOS

### libxml2

**iOS contient la bibliothèque C/C++ libxml2 décrite plus haut : les mêmes conseils s'appliquent si vous l'utilisez directement.**

**Mais la version fournie jusqu'à iOS6 est antérieure à libxml2 2.9 (qui protège des XXE par défaut).**

### NSXMLDocument

**iOS fournit aussi le type `NSXMLDocument`, construit sur libxml2.**

**`NSXMLDocument` apporte toutefois des protections contre les XXE absentes de libxml2 seul.**

Selon la partie « NSXMLDocument External Entity Restriction API » de cette [page](https://developer.apple.com/library/archive/releasenotes/Foundation/RN-Foundation-iOS/Foundation_iOS5.html) :

- iOS4 et antérieurs : toutes les entités externes sont chargées par défaut.
- iOS5 et suivants : seules les entités qui n'ont pas besoin du réseau sont chargées (plus sûr).

**Pour désactiver complètement les XXE dans un `NSXMLDocument`, quelle que soit la version d'iOS, indiquez `NSXMLNodeLoadExternalEntitiesNever` à la création du `NSXMLDocument`.**

## PHP

**Avec l'analyseur XML par défaut (fondé sur libxml2), PHP 8.0 et suivants [empêchent les XXE par défaut](https://www.php.net/manual/en/function.libxml-disable-entity-loader.php).**

**Avant PHP 8.0, selon [la documentation PHP](https://www.php.net/manual/en/function.libxml-set-external-entity-loader.php), il faut régler ceci avec l'analyseur par défaut pour empêcher les XXE :**

``` php
libxml_set_external_entity_loader(null);
```

Un bon [article de SensePost](https://www.sensepost.com/blog/2014/revisting-xxe-and-abusing-protocols/) décrit comment en abuser en PHP, à travers une vulnérabilité XXE corrigée chez Facebook.

## Python

La documentation officielle de Python 3 contient une partie sur les [vulnérabilités xml](https://docs.python.org/3/library/xml.html#xml-vulnerabilities). Python 2 n'est plus maintenu depuis le 1er janvier 2020, mais le site de Python garde [une ancienne documentation](https://docs.Python.org/2/library/xml.html#xml-vulnerabilities).

Le tableau suivant montre quels modules d'analyse XML de Python 3 sont vulnérables à certaines attaques.

| Type d'attaque | sax | etree | minidom | pulldom | xmlrpc |
|---------------------------|------------|------------|------------|------------|------------|
| Billion Laughs | Vulnérable | Vulnérable | Vulnérable | Vulnérable | Vulnérable |
| Quadratic Blowup | Vulnérable | Vulnérable | Vulnérable | Vulnérable | Vulnérable |
| Expansion d'entités externes | Sûr | Sûr | Sûr | Sûr | Sûr |
| Récupération de DTD | Sûr | Sûr | Sûr | Sûr | Sûr |
| Bombe de décompression | Sûr | Sûr | Sûr | Sûr | Vulnérable |

Pour vous protéger de ces attaques, [deux paquets](https://docs.python.org/3/library/xml.html#the-defusedxml-and-defusedexpat-packages) aident à assainir l'entrée et à protéger l'application des dénis de service et des attaques à distance.

## Règles Semgrep

[Semgrep](https://semgrep.dev/) est un outil d'analyse statique hors ligne, en ligne de commande. Des règles toutes faites ou sur mesure permettent d'imposer des standards de code et de sécurité.

### Java

Voici les règles pour différents analyseurs XML en Java

#### Digester

Détection des XXE dans la bibliothèque `org.apache.commons.digester3.Digester`. La règle se teste ici : [https://semgrep.dev/s/salecharohit:xxe-Digester](https://semgrep.dev/s/salecharohit:xxe-Digester)

#### DocumentBuilderFactory

Détection des XXE dans la bibliothèque `javax.xml.parsers.DocumentBuilderFactory`. La règle se teste ici : [https://semgrep.dev/s/salecharohit:xxe-dbf](https://semgrep.dev/s/salecharohit:xxe-dbf)

#### SAXBuilder

Détection des XXE dans la bibliothèque `org.jdom2.input.SAXBuilder`. La règle se teste ici : [https://semgrep.dev/s/salecharohit:xxe-saxbuilder](https://semgrep.dev/s/salecharohit:xxe-saxbuilder)

#### SAXParserFactory

Détection des XXE dans la bibliothèque `javax.xml.parsers.SAXParserFactory`. La règle se teste ici : [https://semgrep.dev/s/salecharohit:xxe-SAXParserFactory](https://semgrep.dev/s/salecharohit:xxe-SAXParserFactory)

#### SAXReader

Détection des XXE dans la bibliothèque `org.dom4j.io.SAXReader`. La règle se teste ici : [https://semgrep.dev/s/salecharohit:xxe-SAXReader](https://semgrep.dev/s/salecharohit:xxe-SAXReader)

#### XMLInputFactory

Détection des XXE dans la bibliothèque `javax.xml.stream.XMLInputFactory`. La règle se teste ici : [https://semgrep.dev/s/salecharohit:xxe-XMLInputFactory](https://semgrep.dev/s/salecharohit:xxe-XMLInputFactory)

#### XMLReader

Détection des XXE dans la bibliothèque `org.xml.sax.XMLReader`. La règle se teste ici : [https://semgrep.dev/s/salecharohit:xxe-XMLReader](https://semgrep.dev/s/salecharohit:xxe-XMLReader)

## Références

- [XXE by InfoSecInstitute](https://resources.infosecinstitute.com/identify-mitigate-xxe-vulnerabilities/)
- [OWASP Top 10-2017 A4: XML External Entities (XXE)](https://owasp.org/www-project-top-ten/OWASP_Top_Ten_2017/Top_10-2017_A4-XML_External_Entities_%28XXE%29)
- [Timothy Morgan's 2014 paper: "XML Schema, DTD, and Entity Attacks"](https://vsecurity.com//download/papers/XMLDTDEntityAttacks.pdf)
- [FindSecBugs XXE Detection](https://find-sec-bugs.github.io/bugs.htm#XXE_SAXPARSER)
- [XXEbugFind Tool](https://github.com/ssexxe/XXEBugFind)
- [Testing for XML Injection](https://owasp.org/www-project-web-security-testing-guide/stable/4-Web_Application_Security_Testing/07-Input_Validation_Testing/07-Testing_for_XML_Injection.html)

---

- Source : [OWASP Cheat Sheet Series, XML External Entity Prevention](https://cheatsheetseries.owasp.org/cheatsheets/XML_External_Entity_Prevention_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

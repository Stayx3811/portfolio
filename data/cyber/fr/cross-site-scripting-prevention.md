# Prévention des XSS

## Introduction

Cette fiche aide les développeurs à éviter les vulnérabilités XSS.

Le nom Cross-Site Scripting (XSS) est trompeur. Il vient des premières versions de l'attaque, qui servaient surtout à voler des données d'un site à l'autre. Depuis, il désigne l'injection de presque n'importe quel contenu. Les attaques XSS sont graves : usurpation de compte, observation du comportement de l'utilisateur, chargement de contenu externe, vol de données sensibles, etc.

**Cette fiche présente des techniques pour empêcher les XSS ou en limiter l'impact. Aucune ne suffit seule : il faut en combiner plusieurs, bien choisies.**

## Sécurité des frameworks

Heureusement, les applications construites avec un framework web moderne ont moins de failles XSS, car ces outils orientent vers de bonnes pratiques et limitent les XSS par les modèles, l'échappement automatique, etc. Mais des problèmes surviennent quand on les utilise mal, par exemple avec :

- les _échappatoires_ du framework qui manipulent directement le DOM
- `dangerouslySetInnerHTML` de React sans assainir le HTML
- React, qui ne sait pas gérer les URL `javascript:` ou `data:` sans validation particulière
- les fonctions `bypassSecurityTrustAs*` d'Angular
- la fonction `unsafeHTML` de Lit
- l'attribut `inner-h-t-m-l` et la fonction `htmlLiteral` de Polymer
- l'injection de modèles
- des plugins ou composants de framework obsolètes
- et d'autres

Avec un framework moderne, il faut savoir comment il empêche les XSS et où sont ses lacunes. Vous devrez parfois sortir de la protection qu'il offre : l'encodage en sortie et l'assainissement du HTML deviennent alors essentiels. L'OWASP prévoit des fiches propres à React, Vue et Angular.

## Philosophie de défense contre les XSS

Pour réussir, une attaque XSS doit pouvoir insérer et exécuter du contenu malveillant dans une page. Toutes les variables d'une application web doivent donc être protégées. S'assurer que **toutes les variables** sont validées, puis échappées ou assainies, s'appelle la **résistance parfaite à l'injection**. Toute variable qui y échappe est une faiblesse potentielle. Les frameworks facilitent ce travail.

Aucun framework n'est parfait pour autant, et des lacunes existent dans des outils populaires comme React et Angular. L'encodage en sortie et l'assainissement du HTML aident à les combler.

## Encodage en sortie

Pour afficher sans danger une donnée telle que l'utilisateur l'a tapée, utilisez l'encodage en sortie. Une variable ne doit pas être interprétée comme du code au lieu de texte. Cette partie décrit chaque forme d'encodage, où l'utiliser, et quand ne pas utiliser de variable dynamique du tout.

Pour afficher une donnée telle qu'elle a été saisie, commencez par la protection par défaut de votre framework. La plupart intègrent des fonctions d'encodage et d'échappement automatiques.

Sans framework, ou pour combler ses lacunes, utilisez une bibliothèque d'encodage. Chaque variable de l'interface doit passer par une fonction d'encodage. Une liste de bibliothèques figure en annexe.

Il existe plusieurs méthodes, car les navigateurs analysent différemment HTML, JS, URL et CSS. Une mauvaise méthode peut créer des faiblesses ou gêner le fonctionnement de l'application.

### Encodage pour les « contextes HTML »

Un « contexte HTML » désigne une variable insérée entre deux balises simples comme `<div>` ou `<b>`. Par exemple :

```HTML
<div> $varUnsafe </div>
```

Un attaquant pourrait modifier la donnée affichée par `$varUnsafe`, et donc ajouter une attaque à la page. Par exemple :

```HTML
<div> <script>alert`1`</script> </div> // Example Attack
```

Pour ajouter sans danger une variable à un contexte HTML dans un modèle, encodez-la en entités HTML.

Exemples de valeurs encodées pour certains caractères :

Si vous écrivez dans le HTML avec JavaScript, utilisez l'attribut `.textContent`. C'est un **point d'insertion sûr (safe sink)**, qui encode automatiquement en entités HTML.

```HTML
&    &amp;
<    &lt;
>    &gt;
"    &quot;
'    &#x27;
```

### Encodage pour les « contextes d'attribut HTML »

Un « contexte d'attribut HTML » désigne une variable placée dans la valeur d'un attribut, par exemple pour changer un lien, masquer un élément, ajouter un texte alternatif ou modifier un style. Appliquez l'encodage d'attribut HTML à la plupart des attributs. Une liste d'attributs sûrs figure dans la partie **Points d'insertion sûrs**.

```HTML
<div attr="$varUnsafe">
<div attr=”*x” onblur=”alert(1)*”> // Example Attack
```

**Entourez impérativement vos variables de guillemets comme `"` ou `'`.** Il devient alors difficile de changer le contexte de la variable, ce qui aide à éviter les XSS. Cela réduit aussi beaucoup le nombre de caractères à encoder : l'application est plus fiable et l'encodage plus simple.

Si vous écrivez dans un attribut avec JavaScript, utilisez les méthodes `.setAttribute` et `[attribute]`, qui encodent automatiquement. Ce sont des **points d'insertion sûrs** tant que le nom de l'attribut est écrit en dur et inoffensif, comme `id` ou `class`. En général, les attributs qui acceptent du JavaScript, comme `onClick`, ne sont **PAS sûrs** avec des valeurs non fiables.

### Encodage pour les « contextes JavaScript »

Un « contexte JavaScript » désigne une variable placée dans du JavaScript intégré à un document HTML. C'est courant dans les programmes qui utilisent beaucoup de JavaScript sur mesure dans leurs pages.

Le seul endroit « sûr » pour une variable en JavaScript est à l'intérieur d'une « valeur entre guillemets ». Tous les autres contextes sont dangereux : n'y placez pas de données variables.

Exemples de « valeurs entre guillemets »

```HTML
<script>alert('$varUnsafe’)</script>
<script>x=’$varUnsafe’</script>
<div onmouseover="'$varUnsafe'"</div>
```

Encodez tous les caractères au format `\xHH`. Les bibliothèques proposent souvent une fonction `EncodeForJavaScript` ou équivalente.

Voir les [exemples d'encodage JavaScript d'OWASP Java Encoder](https://owasp.org/www-project-java-encoder/) pour un bon usage de JavaScript avec un encodage minimal.

Pour du JSON, vérifiez que l'en-tête `Content-Type` vaut `application/json` et non `text/html`, pour éviter les XSS.

### Encodage pour les « contextes CSS »

Un « contexte CSS » désigne une variable placée dans du CSS intégré, courant quand les utilisateurs peuvent personnaliser l'apparence de leurs pages. Le CSS est étonnamment puissant et a servi à de nombreux types d'attaques. **Une variable ne doit être placée que dans la valeur d'une propriété CSS. Les autres « contextes CSS » sont dangereux : n'y placez pas de données variables.**

```HTML
<style> selector { property : $varUnsafe; } </style>
<style> selector { property : "$varUnsafe"; } </style>
<span style="property : $varUnsafe">Oh no</span>
```

Pour modifier une propriété CSS avec JavaScript, utilisez `style.property = x`. C'est un **point d'insertion sûr**, qui encode automatiquement la donnée en CSS.

Quand vous insérez une variable dans une propriété CSS, encodez-la et assainissez-la pour empêcher l'injection. Évitez de placer des variables dans les sélecteurs ou d'autres contextes CSS.

### Encodage pour les « contextes URL »

Un « contexte URL » désigne une variable placée dans une URL. Le plus souvent, on ajoute un paramètre ou un fragment à une URL de base, ensuite affichée ou utilisée. Employez alors l'encodage URL.

```HTML
<a href="http://www.owasp.org?test=$varUnsafe">link</a >
```

Encodez tous les caractères au format `%HH`. Comme pour JS et CSS, mettez tous les attributs entre guillemets.

#### Erreur courante

Une URL s'utilise parfois dans plusieurs contextes, le plus souvent dans l'attribut `href` ou `src` d'une balise `<a>`. Appliquez alors l'encodage URL, puis l'encodage d'attribut HTML.

```HTML
url = "https://site.com?data=" + urlencode(parameter)
<a href='attributeEncode(url)'>link</a>
```

Pour construire une valeur de paramètre d'URL en JavaScript, utilisez `window.encodeURIComponent(x)`. C'est un **point d'insertion sûr**, qui encode automatiquement la donnée.

### Contextes dangereux

L'encodage en sortie n'est pas parfait et n'empêche pas toujours les XSS. Ces endroits sont appelés **contextes dangereux**, parmi lesquels :

```HTML
<script>Directly in a script</script>
<!-- Inside an HTML comment -->
<style>Directly in CSS</style>
<div ToDefineAnAttribute=test />
<ToDefineATag href="/test" />
```

D'autres endroits demandent de la prudence :

- Les fonctions de rappel
- Les URL traitées dans du code, comme ce CSS { background-url : “javascript:alert(xss)”; }
- Tous les gestionnaires d'événements JavaScript (`onclick()`, `onerror()`, `onmouseover()`).
- Les fonctions JS dangereuses comme `eval()`, `setInterval()`, `setTimeout()`

Ne placez pas de variable dans un contexte dangereux : même encodée, elle n'empêchera pas complètement une attaque XSS.

## Assainissement du HTML

Quand les utilisateurs doivent écrire du HTML, on leur permet parfois de modifier le style ou la structure du contenu dans un éditeur WYSIWYG. L'encodage en sortie empêcherait les XSS, mais casserait la fonction voulue : le style ne s'afficherait pas. Il faut alors assainir le HTML.

L'assainissement retire le HTML dangereux d'une variable et renvoie une chaîne HTML sûre. L'OWASP recommande [DOMPurify](https://github.com/cure53/DOMPurify).

```js
let clean = DOMPurify.sanitize(dirty);
```

Quelques points à garder en tête :

- Si vous modifiez un contenu après l'avoir assaini, vous pouvez facilement annuler cette protection.
- Si vous assainissez un contenu puis l'envoyez à une bibliothèque, vérifiez qu'elle ne modifie pas la chaîne. Sinon, la protection est annulée aussi.
- Mettez régulièrement à jour DOMPurify ou la bibliothèque utilisée. Les navigateurs évoluent et des contournements sont découverts régulièrement.

## Points d'insertion sûrs

Les professionnels de la sécurité parlent souvent de sources et de « sinks » (points d'arrivée). Ce qui pollue une rivière finit quelque part en aval ; en sécurité informatique, c'est pareil. Les sinks XSS sont les endroits de la page où des variables sont insérées.

Beaucoup de ces endroits sont heureusement sûrs, car ils traitent la variable comme du texte et ne l'exécutent jamais. Remaniez votre code pour retirer les points dangereux comme innerHTML, et utilisez plutôt textContent ou value.

```js
elem.textContent = dangerVariable;
elem.insertAdjacentText(dangerVariable);
elem.className = dangerVariable;
elem.setAttribute(safeName, dangerVariable);
formfield.value = dangerVariable;
document.createTextNode(dangerVariable);
document.createElement(dangerVariable);
elem.innerHTML = DOMPurify.sanitize(dangerVar);
```

**Attributs HTML sûrs :** `align`, `alink`, `alt`, `bgcolor`, `border`, `cellpadding`, `cellspacing`, `class`, `color`, `cols`, `colspan`, `coords`, `dir`, `face`, `height`, `hspace`, `ismap`, `lang`, `marginheight`, `marginwidth`, `multiple`, `nohref`, `noresize`, `noshade`, `nowrap`, `ref`, `rel`, `rev`, `rows`, `rowspan`, `scrolling`, `shape`, `span`, `summary`, `tabindex`, `title`, `usemap`, `valign`, `value`, `vlink`, `vspace`, `width`.

Pour les attributs absents de cette liste, vérifiez que du code JavaScript fourni comme valeur ne peut pas s'exécuter.

## Autres contrôles

Les protections du framework, l'encodage en sortie et l'assainissement du HTML offrent la meilleure protection. L'OWASP les recommande dans tous les cas.

Envisagez en plus les contrôles suivants.

- Attributs de cookies : ils changent la façon dont JavaScript et les navigateurs utilisent les cookies. Ils limitent l'impact d'une XSS, mais n'empêchent pas l'exécution du contenu malveillant et ne traitent pas la cause de la vulnérabilité.
- Content Security Policy : une liste d'autorisation qui bloque le chargement de contenu. Il est facile de se tromper en la mettant en place : n'en faites pas votre défense principale. Utilisez-la comme couche supplémentaire, voir [cette fiche](https://cheatsheetseries.owasp.org/cheatsheets/Content_Security_Policy_Cheat_Sheet.html).
- Trusted Types : sur les navigateurs Chromium, activez les [Trusted Types](https://web.dev/articles/trusted-types) avec `Content-Security-Policy: require-trusted-types-for 'script'`. Les points d'insertion des XSS DOM (`innerHTML`, `outerHTML`, `document.write`, `script.src`, etc.) refusent alors les chaînes simples, et toute affectation doit passer par une politique vérifiée. C'est l'un des rares contrôles qui éliminent des classes entières de XSS DOM au lieu de les atténuer. Pour le code ancien, combinez-les avec une politique par défaut qui délègue à un outil d'assainissement (DOMPurify, par exemple).
- Pare-feu applicatifs (WAF) : ils cherchent des chaînes d'attaque connues et les bloquent. Ils sont peu fiables et de nouveaux contournements apparaissent régulièrement. Ils ne traitent pas la cause de la vulnérabilité et ratent les XSS qui se passent uniquement côté client. Ils sont déconseillés contre les XSS, surtout les XSS DOM.

### Résumé des règles de prévention

Ces extraits HTML montrent comment afficher sans danger des données non fiables dans différents contextes.

Type de donnée : chaîne. Contexte : corps HTML. Code : `<span>UNTRUSTED DATA </span>` Défense : encodage en entités HTML (règle \#1)

Type de donnée : chaîne. Contexte : attributs HTML sûrs. Code : `<input type="text" name="fname" value="UNTRUSTED DATA ">` Défense : encodage strict en entités HTML (règle \#2), données non fiables placées uniquement dans des attributs sûrs (liste plus bas), validation stricte des attributs dangereux comme background, ID et name.

Type de donnée : chaîne. Contexte : paramètre GET. Code : `<a href="/site/search?value=UNTRUSTED DATA ">clickme</a>` Défense : encodage URL (règle \#5).

Type de donnée : chaîne. Contexte : URL non fiable dans un attribut SRC ou HREF. Code : `<a href="UNTRUSTED URL ">clickme</a> <iframe src="UNTRUSTED URL " />` Défense : mise en forme canonique de l'entrée, validation de l'URL, vérification de sa sûreté, liste d'autorisation limitée à http et HTTPS (évitez le protocole JavaScript pour ouvrir une fenêtre), encodage d'attribut.

Type de donnée : chaîne. Contexte : valeur CSS. Code : `HTML <div style="width: UNTRUSTED DATA ;">Selection</div>` Défense : validation stricte de la structure (règle \#4), encodage hexadécimal CSS, bonne conception des fonctions CSS.

Type de donnée : chaîne. Contexte : variable JavaScript. Code : `<script>var currentValue='UNTRUSTED DATA ';</script> <script>someFunction('UNTRUSTED DATA ');</script>` Défense : variables JavaScript entre guillemets, encodage hexadécimal JavaScript, encodage Unicode JavaScript, pas d'encodage par barre oblique inversée (`\"`, `\'` ou `\\`).

Type de donnée : HTML. Contexte : corps HTML. Code : `<div>UNTRUSTED HTML</div>` Défense : validation du HTML (JSoup, AntiSamy, HTML Sanitizer...).

Type de donnée : chaîne. Contexte : XSS DOM. Code : `<script>document.write("UNTRUSTED INPUT: " + document.location.hash );<script/>`
Défense : [fiche sur la prévention des XSS DOM](https://cheatsheetseries.owasp.org/cheatsheets/DOM_based_XSS_Prevention_Cheat_Sheet.html) |

### Résumé des règles d'encodage

Contre les XSS, l'encodage en sortie convertit une entrée non fiable en une forme sûre, affichée comme une **donnée** sans s'exécuter comme du **code** dans le navigateur. Voici les méthodes d'encodage essentielles.

Encodage en entités HTML. Mécanisme : convertir `&` en `&amp;`, `<` en `&lt;`, `>` en `&gt;`, `"` en `&quot;`, `'` en `&#x27`

Encodage d'attribut HTML. Mécanisme : encoder tous les caractères au format d'entité `&#xHH;`, espaces compris, où **HH** est la valeur hexadécimale du caractère en Unicode. Par exemple, `A` devient `&#x41`. Les caractères alphanumériques (A à Z, a à z, 0 à 9) restent inchangés.

Encodage URL. Mécanisme : utiliser l'encodage pourcent standard de la [spécification du W3C](http://www.w3.org/TR/html401/interact/forms.html#h-17.13.4.1) pour les valeurs des paramètres. N'encodez que ces valeurs, pas l'URL entière ni ses fragments de chemin.

Encodage JavaScript. Mécanisme : encoder tous les caractères au format Unicode `\uXXXX`, où **XXXX** est le point de code hexadécimal. Par exemple, `A` devient `\u0041`. Les caractères alphanumériques (A à Z, a à z, 0 à 9) restent inchangés.

Encodage hexadécimal CSS. Mécanisme : le CSS accepte les formats `\XX` et `\XXXXXX`. Pour un encodage correct, au choix : (a) ajoutez un espace après l'encodage (ignoré par l'analyseur CSS), ou (b) utilisez le format complet à six caractères en complétant par des zéros. Par exemple, `A` devient `\41` (format court) ou `\000041` (format complet). Les caractères alphanumériques (A à Z, a à z, 0 à 9) restent inchangés.

## Fausses bonnes idées à éviter

Se défendre des XSS est difficile. Certains ont donc cherché des raccourcis.

Voici deux [antipatterns](https://en.wikipedia.org/wiki/Anti-pattern) courants, présents dans d'anciens articles, mais encore souvent cités comme solutions sur Stack Overflow et d'autres forums de développeurs.

### Compter uniquement sur l'en-tête Content-Security-Policy (CSP)

Soyons clairs : nous sommes très favorables à la CSP bien utilisée. Contre les XSS, elle marche mieux quand elle est :

- Utilisée comme technique de défense en profondeur.
- Adaptée à chaque application, au lieu d'une solution unique pour toute l'entreprise.

Nous sommes opposés à une CSP uniforme pour toute l'entreprise, pour ces raisons :

#### Problème 1 : supposer que tous les navigateurs gèrent la CSP de la même façon

On suppose en général que les navigateurs de tous les clients gèrent toutes les directives de cette CSP uniforme. Souvent, on ne teste même pas l'en-tête `User-Agent` pour vérifier que le navigateur est pris en charge et refuser l'accès sinon. Pourquoi ? Parce que la plupart des entreprises ne veulent pas perdre un client dont le navigateur ancien ne gère pas une directive CSP de niveau 2 ou 3 sur laquelle elles comptent contre les XSS. (Presque tous les navigateurs gèrent la CSP de niveau 1 : à moins de craindre que papi ressorte son vieux portable Windows 98 et un Internet Explorer d'un autre âge, vous pouvez sans doute compter dessus.)

#### Problème 2 : la prise en charge des anciennes applications

Imposer des en-têtes CSP à toute l'entreprise casse forcément certaines applications web, surtout les plus anciennes. Les métiers résistent alors aux consignes de sécurité, et l'équipe de sécurité finit par accorder des dérogations en attendant que le code soit corrigé. Ces exceptions créent des failles dans votre protection contre les XSS et, même temporaires, elles peuvent nuire à l'entreprise, au moins à sa réputation.

### Compter sur des intercepteurs HTTP

L'autre antipattern courant consiste à gérer la validation ou l'encodage en sortie dans un intercepteur, comme un Spring Interceptor qui implémente `org.springframework.web.servlet.HandlerInterceptor`, ou un filtre de servlet JavaEE qui implémente `javax.servlet.Filter`. Cela peut marcher pour des applications très particulières (par exemple si toutes les entrées affichées sont validées comme alphanumériques), mais viole le grand principe de la défense contre les XSS : encoder au plus près de l'affichage. En général, on examine les paramètres de requête et POST, mais pas les autres éléments qui peuvent être affichés, comme les en-têtes ou les cookies. Le plus souvent, on appelle `ESAPI.validator().getValidSafeHTML()` ou `ESAPI.encoder.canonicalize()` et, selon le résultat, on redirige vers une page d'erreur ou on appelle par exemple `ESAPI.encoder().encodeForHTML()`. Cette approche rate souvent des entrées altérées (en-têtes, informations de chemin supplémentaires dans une URI), et surtout elle ignore complètement le contexte. Comment un filtre saurait-il qu'un paramètre sera affiché dans un contexte HTML (entre des balises) plutôt que dans un contexte JavaScript, comme une balise `<script>` ou un gestionnaire d'événement ? Il ne le sait pas. Et comme les encodages JavaScript et HTML ne sont pas interchangeables, vous restez exposé aux XSS.

À moins que votre filtre ne connaisse parfaitement votre application, et l'usage de chaque paramètre dans chaque requête, il ne peut pas couvrir tous les cas limites. À notre avis, il n'y arrivera jamais : fournir ce contexte demande une conception bien trop complexe, et introduire par accident une autre vulnérabilité, peut-être bien pire qu'une XSS, est presque inévitable.

Cette approche naïve pose en général au moins l'un de ces quatre problèmes.

#### Problème 1 : l'encodage choisi ne convient pas à tous les chemins

Un encodage inadapté peut laisser des XSS exploitables sur certains chemins de l'application. Par exemple, un paramètre « lastname » envoyé en POST est normalement affiché entre des balises HTML, où l'encodage HTML suffit. Mais dans un ou deux cas limites, il est affiché dans un bloc JavaScript, où l'encodage HTML ne suffit pas : la page est vulnérable.

#### Problème 2 : un intercepteur peut casser l'affichage par un encodage inadapté ou double

L'encodage peut aussi être incorrect ou double. Dans l'exemple précédent, supposons que le développeur ait bien encodé lastname pour JavaScript. S'il a déjà été encodé en HTML, un nom légitime comme « O'Hara » peut s'afficher « O\&#39;Hara ».

Ce second cas n'est pas à proprement parler un problème de sécurité. Mais s'il se répète, les métiers peuvent refuser le filtre, le désactiver ou exiger des exceptions pour certaines pages ou certains paramètres, ce qui affaiblit la protection qu'il apportait.

#### Problème 3 : les intercepteurs sont inefficaces contre les XSS DOM

Pour y remédier, il faudrait qu'un filtre analyse tout le JavaScript de la réponse HTTP, repère les sorties altérées et vérifie leur exposition aux XSS DOM. Ce n'est tout simplement pas réaliste.

#### Problème 4 : les intercepteurs sont inefficaces quand les données de la réponse viennent d'ailleurs

Enfin, les intercepteurs ignorent en général les données de la réponse issues d'autres sources internes, comme un service REST ou une base de données internes. Sauf si votre application valide strictement ces données _au moment où elle les récupère_ (en général le seul moment où elle a assez de contexte pour une validation par liste d'autorisation), elles doivent toujours être considérées comme altérées. Or si vous tentez de les encoder ou de les valider côté réponse dans un intercepteur (un filtre de servlet Java, par exemple), celui-ci n'a aucun moyen de savoir que des données altérées viennent de ces services ou bases. En général, ces intercepteurs ne considèrent comme altérés que les « paramètres d'entrée » correspondants, qu'ils encodent ou assainissent, et tiennent le reste pour sûr. Et si ce n'était pas le cas ? On suppose souvent que tous les services et bases internes sont « de confiance » : c'est une très mauvaise hypothèse, sauf si une modélisation approfondie des menaces l'a établie pour votre application.

Prenons une application qui montre à un client sa facture mensuelle détaillée. Elle interroge une base ou un service REST internes, extérieurs à elle, pour obtenir le nom et l'adresse du client. Ces données viennent d'une autre application, supposée « de confiance », mais qui a en réalité une XSS persistante non signalée dans les champs d'adresse. Supposons aussi que le service client puisse consulter la facture pour aider le client. Un client malveillant place alors une charge XSS dans le champ adresse, puis appelle le service client à propos de sa facture. Un intercepteur ne verra rien, et le résultat sera bien pire qu'une fenêtre d'alerte affichant « 1 », « XSS » ou « pwn'd ».

### En résumé

Une dernière remarque : si les intercepteurs et les filtres étaient efficaces contre les XSS, ne pensez-vous pas que tous les WAF du commerce les intégreraient, et que l'OWASP les recommanderait dans cette fiche ?

## Articles liés

**Fiche sur les attaques XSS :**

L'article suivant décrit comment les attaquants exploitent différentes vulnérabilités XSS (cette fiche vous aide à les éviter) :

- OWASP : [XSS Filter Evasion Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/XSS_Filter_Evasion_Cheat_Sheet.html).

**Description des vulnérabilités XSS :**

- Article de l'OWASP sur les vulnérabilités [XSS](https://owasp.org/www-community/attacks/xss/).

**Les types de vulnérabilités XSS :**

- [Types of Cross-Site Scripting](https://owasp.org/www-community/Types_of_Cross-Site_Scripting).

**Comment relire du code à la recherche de XSS :**

- Article de l'[OWASP Code Review Guide](https://owasp.org/www-project-code-review-guide/) sur la [revue de code pour les XSS](https://wiki.owasp.org/index.php/Reviewing_Code_for_Cross-site_scripting).

**Comment tester les XSS :**

- Article de l'[OWASP Testing Guide](https://owasp.org/www-project-web-security-testing-guide/) sur le test des vulnérabilités XSS.
- [XSS Experimental Minimal Encoding Rules](https://wiki.owasp.org/index.php/XSS_Experimental_Minimal_Encoding_Rules) donne des exemples et des conseils sur des stratégies expérimentales d'encodage minimal contre les XSS.

---

- Source : [OWASP Cheat Sheet Series, Cross Site Scripting Prevention](https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

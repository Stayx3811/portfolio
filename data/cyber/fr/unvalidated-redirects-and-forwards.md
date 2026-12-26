# Redirections et transferts non validés

## Introduction

Ces failles apparaissent quand une application web accepte une entrée non fiable qui peut la conduire à rediriger la requête vers une URL contenue dans cette entrée. En remplaçant cette URL par celle d'un site malveillant, un attaquant peut monter un hameçonnage et voler des identifiants.

Comme le nom du serveur dans le lien modifié est celui du site d'origine, l'hameçonnage paraît plus digne de confiance. Un attaquant peut aussi fabriquer une URL qui passe le contrôle d'accès de l'application, puis le transfère vers des fonctions privilégiées auxquelles il n'aurait normalement pas accès.

## Redirections sûres

Pour rediriger automatiquement un utilisateur vers une autre page (sans qu'il clique sur un lien), on écrit par exemple :

Java

```java
response.sendRedirect("http://www.mysite.com");
```

PHP

```php
<?php
/* Redirect browser */
header("Location: http://www.mysite.com");
/* Exit to prevent the rest of the code from executing */
exit;
?>
```

ASP .NET

```csharp
Response.Redirect("~/folder/Login.aspx")
```

Rails

```ruby
redirect_to login_path
```

Rust actix web

```rust
  Ok(HttpResponse::Found()
        .insert_header((header::LOCATION, "https://mysite.com/"))
        .finish())
```

Dans ces exemples, l'URL est écrite en toutes lettres dans le code : un attaquant ne peut pas la modifier.

## Redirections dangereuses

Les exemples suivants montrent des redirections et des transferts dangereux.

### Redirection dangereuse, exemple 1

Ce code Java reçoit l'URL du paramètre `url` ([GET ou POST](https://docs.oracle.com/javaee/7/api/javax/servlet/ServletRequest.html#getParameter-java.lang.String-)) et redirige vers elle :

```java
response.sendRedirect(request.getParameter("url"));
```

Ce code PHP lit une URL dans la chaîne de requête (paramètre `url`) et y redirige l'utilisateur. De plus, le code PHP placé après la fonction `header()` continue de s'exécuter : si l'utilisateur règle son navigateur pour ignorer la redirection, il peut accéder au reste de la page.

```php
$redirect_url = $_GET['url'];
header("Location: " . $redirect_url);
```

Un exemple semblable de code C\# .NET vulnérable :

```csharp
string url = request.QueryString["url"];
Response.Redirect(url);
```

Et en Rails :

```ruby
redirect_to params[:url]
```

Rust actix web

```rust
  Ok(HttpResponse::Found()
        .insert_header((header::LOCATION, query_string.path.as_str()))
        .finish())
```

Ce code est vulnérable si aucune validation ni contrôle supplémentaire ne vérifie l'URL. La faille peut servir à un hameçonnage qui redirige les utilisateurs vers un site malveillant.

Sans validation, un utilisateur malveillant peut créer un lien qui redirige vos utilisateurs vers un site malveillant, par exemple :

```text
 http://example.com/example.php?url=http://malicious.example.com
```

L'utilisateur voit un lien vers le site de confiance (`example.com`) et ne se rend pas compte de la redirection possible

### Redirection dangereuse, exemple 2

Les [sites ASP .NET MVC 1 et 2](https://docs.microsoft.com/en-us/aspnet/mvc/overview/security/preventing-open-redirection-attacks) sont particulièrement exposés aux redirections ouvertes. Pour l'éviter, passez à MVC 3.

Voici le code de l'action LogOn d'une application ASP.NET MVC 2. Après une connexion réussie, le contrôleur redirige vers returnUrl, sans aucune validation de ce paramètre.

Action LogOn d'ASP.NET MVC 2 dans `AccountController.cs` (contexte dans le lien Microsoft Docs ci-dessus) :

```csharp
[HttpPost]
 public ActionResult LogOn(LogOnModel model, string returnUrl)
 {
   if (ModelState.IsValid)
   {
     if (MembershipService.ValidateUser(model.UserName, model.Password))
     {
       FormsService.SignIn(model.UserName, model.RememberMe);
       if (!String.IsNullOrEmpty(returnUrl))
       {
         return Redirect(returnUrl);
       }
       else
       {
         return RedirectToAction("Index", "Home");
       }
     }
     else
     {
       ModelState.AddModelError("", "The user name or password provided is incorrect.");
     }
   }

   // If we got this far, something failed, redisplay form
   return View(model);
 }
```

### Transfert dangereux, exemple

Quand une entrée de l'utilisateur peut transférer une requête entre différentes parties du site, l'application doit vérifier qu'il est autorisé à accéder à l'URL et aux fonctions qu'elle fournit, et que la demande est appropriée.

Sinon, une URL fabriquée par un attaquant peut passer le contrôle d'accès, puis le transférer vers une fonction d'administration normalement interdite.

Exemple :

```text
http://www.example.com/function.jsp?fwd=admin.jsp
```

Ce code est une servlet Java qui reçoit une requête `GET` avec un paramètre d'URL nommé `fwd`, et transfère vers l'adresse indiquée. Elle récupère la valeur du paramètre [dans la requête](https://docs.oracle.com/javaee/7/api/javax/servlet/ServletRequest.html#getParameter-java.lang.String-) et termine le transfert côté serveur avant de répondre au navigateur.

```java
public class ForwardServlet extends HttpServlet
{
  protected void doGet(HttpServletRequest request, HttpServletResponse response)
                    throws ServletException, IOException {
    String query = request.getQueryString();
    if (query.contains("fwd"))
    {
      String fwd = request.getParameter("fwd");
      try
      {
        request.getRequestDispatcher(fwd).forward(request, response);
      }
      catch (ServletException e)
      {
        e.printStackTrace();
      }
    }
  }
}
```

## Éviter les redirections et transferts non validés

Plusieurs moyens permettent de les utiliser sans danger :

- Évitez simplement les redirections et les transferts.
- Si vous en utilisez, ne laissez pas l'utilisateur fournir l'URL de destination.
- Si possible, demandez un nom court, un identifiant ou un jeton, associé côté serveur à une URL complète.
    - C'est la meilleure protection contre la modification de l'URL.
    - Attention à ne pas créer de vulnérabilité d'énumération, où un utilisateur essaierait tous les identifiants pour trouver les destinations possibles
- Si l'entrée de l'utilisateur est inévitable, vérifiez que la **valeur** est valide, adaptée à l'application et **autorisée** pour lui.
- Assainissez l'entrée avec une liste d'URL de confiance (liste d'hôtes ou expression régulière).
    - Utilisez une liste d'autorisation, pas une liste de blocage.
- Faites passer toutes les redirections par une page qui prévient l'utilisateur qu'il quitte le site, affiche clairement la destination et demande de cliquer sur un lien pour confirmer.

### Valider les URL

Valider et assainir une entrée pour savoir si une URL est sûre n'est pas simple. La méthode détaillée est décrite [dans la fiche sur la prévention des SSRF](server-side-request-forgery-prevention.md#application-layer)

## Références

- [CWE Entry 601 on Open Redirects](http://cwe.mitre.org/data/definitions/601.html).
- [WASC Article on URL Redirector Abuse](http://projects.webappsec.org/w/page/13246981/URL%20Redirector%20Abuse)
- [Google blog article on the dangers of open redirects](http://googlewebmastercentral.blogspot.com/2009/01/open-redirect-urls-is-your-site-being.html).
- [Preventing Open Redirection Attacks (C\#)](http://www.asp.net/mvc/tutorials/security/preventing-open-redirection-attacks).

---

- Source : [OWASP Cheat Sheet Series, Unvalidated Redirects and Forwards](https://cheatsheetseries.owasp.org/cheatsheets/Unvalidated_Redirects_and_Forwards_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.

<?php
/* ---------------------------------------------------------------------
   legal-notice.php — version anglaise de mentions-legales.php.

   Traduction de courtoisie. LA VERSION FRANCAISE FAIT FOI : en cas de
   divergence c'est mentions-legales.php qui s'applique, et c'est elle
   qu'il faut modifier d'abord. Les deux pages ont volontairement la
   meme suite de sections pour qu'un ecart se voie tout de suite. Le
   raisonnement juridique est commente dans la version francaise.
   --------------------------------------------------------------------- */?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Legal notice — Yanis LAMECHE</title>
<meta name="description" content="Legal notice and privacy policy for the portfolio of Yanis Lameche.">
<meta name="robots" content="noindex, follow">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400..700&amp;family=Space+Grotesk:wght@400..700&amp;family=JetBrains+Mono:wght@400;500;700&amp;display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/tokens.css?v=20260913e">
<link rel="stylesheet" href="assets/css/style.css?v=20260913e">
<style>
/* Page de texte : une seule colonne etroite, lisible. Elle reprend les
   jetons du site, elle n'introduit pas de palette propre. */
.lgwrap{max-width:760px;margin:0 auto;padding:clamp(28px,6vw,64px) 20px 80px}
.lgback{display:inline-flex;align-items:center;gap:8px;margin-bottom:28px;
  font-family:var(--ui);font-size:12.5px;font-weight:600;color:var(--text2);
  text-decoration:none;padding:8px 14px;border-radius:var(--radius-pill);
  border:1px solid var(--border);background:var(--surface);transition:.18s}
.lgback:hover{color:var(--text);border-color:var(--border2);background:var(--surface2)}
.lgback svg{width:14px;height:14px}
.lgwrap h1{font-family:var(--dp);font-size:clamp(1.8rem,4.5vw,2.5rem);font-weight:700;
  letter-spacing:-.03em;margin-bottom:8px}
.lgsub{color:var(--text3);font-size:.92rem;margin-bottom:10px}
.lgdate{font-family:var(--dp);font-size:11px;font-weight:600;letter-spacing:.1em;
  text-transform:uppercase;color:var(--text3);font-variant-numeric:tabular-nums;
  margin-bottom:38px}
/* style.css donne aux <section> le rembourrage des sections pleine page
   du portfolio (112 px en haut). Ici ce sont de simples blocs de texte :
   on remet le rembourrage a zero, sinon chacun des sept est precede d'un
   trou et la page s'etire inutilement. */
.lgwrap section{margin-bottom:34px;padding:0}
.lgwrap h2{font-family:var(--dp);font-size:1.12rem;font-weight:600;letter-spacing:-.015em;
  margin-bottom:12px;padding-bottom:9px;border-bottom:1px solid var(--border)}
.lgwrap h3{font-family:var(--dp);font-size:.95rem;font-weight:600;margin:18px 0 7px}
.lgwrap p,.lgwrap li{font-size:.9rem;line-height:1.72;color:var(--text2)}
.lgwrap p+p{margin-top:10px}
.lgwrap ul{list-style:none;display:flex;flex-direction:column;gap:7px;margin-top:9px}
.lgwrap ul li{padding-left:17px;position:relative}
.lgwrap ul li::before{content:'';position:absolute;left:3px;top:.68em;width:4px;height:4px;
  border-radius:50%;background:var(--accent2)}
.lgwrap a{color:var(--accent2)}
.lgdl{display:grid;grid-template-columns:auto 1fr;gap:7px 18px;margin-top:10px;
  font-size:.9rem;line-height:1.6}
.lgdl dt{color:var(--text3);white-space:nowrap}
.lgdl dd{color:var(--text2)}
@media(max-width:520px){.lgdl{grid-template-columns:1fr;gap:2px 0}
  .lgdl dd{margin-bottom:9px}}
.lgnote{border:1px solid var(--border);background:var(--panel);border-radius:var(--radius);
  padding:15px 17px;font-size:.86rem;line-height:1.65;color:var(--text2);margin-top:14px}
.lgnote b{color:var(--text)}
footer{text-align:center;padding:26px 20px 40px;font-size:.84rem;color:var(--text3)}
footer a{color:var(--accent2)}
</style>
</head>
<body>
<script>
/* Meme amorcage de theme que les autres pages : sans lui, un visiteur en
   mode clair verrait un flash sombre avant que le script de fin de page
   ne pose la classe. */
(function(){try{var t=localStorage.getItem('theme');
  if(t==='light') document.documentElement.classList.add('light');}catch(e){}})();
</script>

<main class="lgwrap">
  <a class="lgback" href="en.php">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
    Back to the portfolio</a>

  <h1>Legal notice</h1>
  <p class="lgsub">And privacy policy for <strong>yanislameche.fr</strong>.</p>
  <p class="lgdate">Last updated: <?php echo date('d/m/Y'); ?></p>

  <section>
    <h2>Site publisher</h2>
    <dl class="lgdl">
      <dt>Publisher</dt><dd>Yanis Lameche, private individual</dd>
      <dt>Status</dt><dd>Student, BUT in Networks &amp; Telecommunications, cybersecurity track</dd>
      <dt>Contact</dt><dd><a href="mailto:contact@yanislameche.fr">contact@yanislameche.fr</a></dd>
      <dt>Publication director</dt><dd>Yanis Lameche</dd>
    </dl>
    <p class="lgnote">This site is published <b>on a non-professional basis</b>: it presents
      a course of study and personal projects, sells nothing and offers no paid service.
      Under article 6-III-2 of the French Act for Confidence in the Digital Economy, only
      the host&rsquo;s details must therefore be published. The publisher&rsquo;s full details
      are held by that host and may be disclosed to the judicial authorities on request.</p>
  </section>

  <section>
    <h2>Hosting provider</h2>
    <dl class="lgdl">
      <dt>Company</dt><dd>IONOS SARL</dd>
      <dt>Legal form</dt><dd>SARL, share capital &euro;100,000</dd>
      <dt>Registered office</dt><dd>7 place de la Gare, BP 70109, 57201 Sarreguemines Cedex, France</dd>
      <dt>RCS</dt><dd>Sarreguemines 431 303 775</dd>
      <dt>Phone</dt><dd>09 70 80 89 11</dd>
      <dt>Website</dt><dd><a href="https://www.ionos.fr" target="_blank" rel="noopener">www.ionos.fr</a></dd>
    </dl>
  </section>

  <section>
    <h2>Personal data</h2>

    <h3>What is collected, and why</h3>
    <p>The contact form is the <strong>only</strong> place on the public site where personal
      data is entered. It collects a name, an e-mail address, a subject and a message,
      for the sole purpose of replying. The legal basis is the <strong>legitimate
      interest</strong> in answering someone who gets in touch of their own accord.</p>

    <h3>What happens to it</h3>
    <ul>
      <li>The form contents are sent <strong>by e-mail</strong> to the publisher&rsquo;s
        address. They are stored in <strong>no database</strong> on this site.</li>
      <li>The message is then kept in the publisher&rsquo;s mailbox for as long as the
        exchange requires, and deleted at the latest <strong>twelve months</strong> after
        the last contact.</li>
      <li>The data is never sold, shared or passed on to any third party, apart from the
        mail provider that carries the message.</li>
      <li>To filter out bots, the form uses <strong>Cloudflare Turnstile</strong>. When the
        form is displayed, Cloudflare receives technical data (IP address, browser
        characteristics) to check that a person is sending it; it receives neither your
        name, nor your address, nor your message. Cloudflare, Inc. is based in the United
        States and takes part in the EU–US Data Privacy Framework
        (<a href="https://www.cloudflare.com/privacypolicy/" target="_blank" rel="noopener">privacy policy</a>).</li>
      <li>Apart from this check, no transfer outside the European Union takes place.</li>
      <li>No automated decision-making or profiling is carried out.</li>
    </ul>

    <h3>Your rights</h3>
    <p>Under Regulation (EU) 2016/679 and the French Data Protection Act, you have the
      right to access, rectify, erase, restrict, object to and port the data concerning
      you. To exercise it, write to
      <a href="mailto:contact@yanislameche.fr">contact@yanislameche.fr</a>; you will
      receive an answer within one month.</p>
    <p>If the answer does not satisfy you, you may lodge a complaint with the French data
      protection authority,
      <a href="https://www.cnil.fr/en/home" target="_blank" rel="noopener">the CNIL</a>.</p>
  </section>

  <section>
    <h2>Cookies</h2>
    <p>This site <strong>sets no tracker</strong>: no analytics, no advertising pixel, no
      connected social button. That is why no consent banner appears.</p>
    <p>A single technical cookie is used, the PHP session cookie. It protects the contact
      form (anti-forgery token, sending limit) and, where applicable, keeps the private area signed
      in. Being strictly necessary to a service you expressly request, it is exempt from
      consent under article 82 of the French Data Protection Act. It allows no
      cross-site tracking.</p>
  </section>

  <section>
    <h2>Intellectual property</h2>
    <p>The text, layout and code of this site are the publisher&rsquo;s own work and are
      protected by copyright. Reproducing them, even in part, requires prior permission,
      except for short quotations naming the author and linking to the source.</p>
    <p>The logos and trademarks of the institutions and companies mentioned &mdash; IUT de
      Valence, Universit&eacute; Grenoble Alpes, AMGCOM, Cisco and others &mdash; remain the
      property of their respective owners and are shown only to illustrate a course of
      study, implying no partnership.</p>
  </section>

  <section>
    <h2>External links</h2>
    <p>This site links to third-party sites over which the publisher has no control. Their
      content is the sole responsibility of those who run them, and a link implies
      neither endorsement nor partnership.</p>
  </section>

  <section>
    <h2>Reporting an issue</h2>
    <p>Spotted a mistake, something to correct, or trouble reaching a piece of information?
      Write to <a href="mailto:contact@yanislameche.fr">contact@yanislameche.fr</a> and it
      will be put right as soon as possible.</p>
  </section>
</main>

<footer>
  <p>© <?php echo date('Y'); ?> Yanis LAMECHE — <a href="en.php">Back to the portfolio</a>
     &middot; <a href="mentions-legales.php">Version fran&ccedil;aise</a></p>
</footer>
</body>
</html>

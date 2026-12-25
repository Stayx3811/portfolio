<?php
/* ---------------------------------------------------------------------
   mentions-legales.php — mentions legales et politique de confidentialite

   POURQUOI CETTE PAGE EXISTE, ET CE QU'ELLE DOIT CONTENIR

   1. LCEN (loi 2004-575, article 6-III). Elle distingue deux cas :
      - editeur PROFESSIONNEL : doit publier son identite complete, son
        adresse et son telephone ;
      - editeur NON PROFESSIONNEL (un particulier, un etudiant, un site
        sans activite commerciale) : peut rester anonyme vis-a-vis du
        public et n'est tenu de publier que l'identite de son HEBERGEUR,
        a condition d'avoir communique la sienne a cet hebergeur.
      Ce portfolio ne vend rien et ne facture rien : il releve du second
      cas. La seule mention strictement obligatoire est donc le bloc
      « Hebergeur ». Le nom de l'editeur est publie quand meme, puisque
      le site est nominatif de bout en bout — l'anonymat que la loi
      protege n'aurait ici aucun objet.

   2. RGPD. Le formulaire de contact traite des donnees personnelles
      (nom, e-mail, message). L'exemption « activite strictement
      personnelle ou domestique » de l'article 2.2.c ne s'applique pas
      franchement a un site qui sert a demarcher une alternance : on
      considere donc que le reglement s'applique, et la section
      « Donnees personnelles » ci-dessous est la piece importante de
      cette page, bien plus que les mentions LCEN.

   3. Cookies. Le site ne depose aucun traceur : pas d'analytics, pas de
      pixel, pas de regie. Le seul cookie est celui de la session PHP,
      necessaire a la protection du formulaire et a l'espace prive. Les
      cookies strictement necessaires a un service expressement demande
      sont dispenses de consentement : aucun bandeau n'est requis.

   A TENIR A JOUR : si un jour le site gagne un traceur, une boutique ou
   un stockage des messages en base, cette page doit changer avec.
   --------------------------------------------------------------------- */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mentions légales — Yanis LAMECHE</title>
<meta name="description" content="Mentions légales et politique de confidentialité du portfolio de Yanis Lameche.">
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
  <a class="lgback" href="index.php">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
    Retour au portfolio</a>

  <h1>Mentions légales</h1>
  <p class="lgsub">Et politique de confidentialité du site <strong>yanislameche.fr</strong>.</p>
  <p class="lgdate">Dernière mise à jour : <?php echo date('d/m/Y'); ?></p>

  <section>
    <h2>Éditeur du site</h2>
    <dl class="lgdl">
      <dt>Éditeur</dt><dd>Yanis Lameche, personne physique</dd>
      <dt>Statut</dt><dd>Étudiant en BUT Réseaux &amp; Télécommunications, parcours cybersécurité</dd>
      <dt>Contact</dt><dd><a href="mailto:contact@yanislameche.fr">contact@yanislameche.fr</a></dd>
      <dt>Directeur de la publication</dt><dd>Yanis Lameche</dd>
    </dl>
    <p class="lgnote">Ce site est édité <b>à titre non professionnel</b> : il présente un
      parcours de formation et des projets personnels, il ne vend rien et ne propose
      aucune prestation payante. À ce titre, l'article 6-III-2 de la loi pour la
      confiance dans l'économie numérique n'impose la publication que des coordonnées
      de l'hébergeur. Les coordonnées complètes de l'éditeur sont détenues par ce
      dernier et communicables à l'autorité judiciaire sur réquisition.</p>
  </section>

  <section>
    <h2>Hébergeur</h2>
    <dl class="lgdl">
      <dt>Société</dt><dd>IONOS SARL</dd>
      <dt>Forme</dt><dd>SARL au capital de 100 000 €</dd>
      <dt>Siège social</dt><dd>7 place de la Gare, BP 70109, 57201 Sarreguemines Cedex, France</dd>
      <dt>RCS</dt><dd>Sarreguemines 431 303 775</dd>
      <dt>Téléphone</dt><dd>09 70 80 89 11</dd>
      <dt>Site</dt><dd><a href="https://www.ionos.fr" target="_blank" rel="noopener">www.ionos.fr</a></dd>
    </dl>
  </section>

  <section>
    <h2>Données personnelles</h2>

    <h3>Ce qui est collecté, et pourquoi</h3>
    <p>Le formulaire de contact est le <strong>seul</strong> endroit du site public où des
      données personnelles sont saisies. Il recueille un nom, une adresse e-mail, un
      objet et un message, dans le seul but de permettre une réponse. La base légale
      de ce traitement est l'<strong>intérêt légitime</strong> à répondre à une personne
      qui prend contact de sa propre initiative.</p>

    <h3>Ce qu'elles deviennent</h3>
    <ul>
      <li>Le contenu du formulaire est transmis <strong>par courrier électronique</strong> à
        l'adresse de l'éditeur. Il n'est enregistré dans <strong>aucune base de données</strong>
        de ce site.</li>
      <li>Le message est ensuite conservé dans la boîte de réception de l'éditeur le temps
        nécessaire à l'échange, puis supprimé — au plus tard <strong>douze mois</strong> après
        le dernier contact.</li>
      <li>Les données ne sont ni cédées, ni vendues, ni transmises à un tiers, hors le
        prestataire de messagerie qui achemine le courrier.</li>
      <li>Pour filtrer les robots, le formulaire utilise <strong>Cloudflare Turnstile</strong>.
        À l'affichage du formulaire, Cloudflare reçoit des données techniques (adresse IP,
        caractéristiques du navigateur) afin de vérifier que l'envoi vient d'une personne ;
        il ne reçoit ni votre nom, ni votre adresse, ni votre message. Cloudflare, Inc. est
        établie aux États-Unis et adhère au Data Privacy Framework UE–États-Unis
        (<a href="https://www.cloudflare.com/fr-fr/privacypolicy/" target="_blank" rel="noopener">politique de confidentialité</a>).</li>
      <li>Hors cette vérification, aucun transfert hors de l'Union européenne n'est effectué.</li>
      <li>Aucune décision automatisée ni profilage n'est réalisé.</li>
    </ul>

    <h3>Vos droits</h3>
    <p>Conformément au règlement (UE) 2016/679 et à la loi « Informatique et Libertés »,
      vous disposez d'un droit d'accès, de rectification, d'effacement, de limitation,
      d'opposition et de portabilité sur les données vous concernant. Pour l'exercer,
      écrivez à <a href="mailto:contact@yanislameche.fr">contact@yanislameche.fr</a> ;
      une réponse vous sera apportée dans un délai d'un mois.</p>
    <p>Si la réponse ne vous satisfait pas, vous pouvez introduire une réclamation
      auprès de la <a href="https://www.cnil.fr/fr/plaintes" target="_blank" rel="noopener">CNIL</a>.</p>
  </section>

  <section>
    <h2>Cookies</h2>
    <p>Ce site <strong>ne dépose aucun traceur</strong> : pas de mesure d'audience, pas de
      pixel publicitaire, pas de bouton de réseau social connecté. C'est la raison pour
      laquelle aucun bandeau de consentement n'apparaît.</p>
    <p>Un unique cookie technique est utilisé, celui de la session PHP. Il sert à protéger
      le formulaire de contact (jeton anti-falsification, limite d'envois) et, le cas échéant, à maintenir la
      connexion à l'espace privé. Strictement nécessaire à un service que vous demandez
      expressément, il est dispensé de consentement au titre de l'article 82 de la loi
      « Informatique et Libertés ». Il ne permet aucun suivi entre sites.</p>
  </section>

  <section>
    <h2>Propriété intellectuelle</h2>
    <p>Les textes, la mise en page et le code de ce site sont l'œuvre de l'éditeur et
      sont protégés par le droit d'auteur. Leur reproduction, même partielle, nécessite
      une autorisation préalable, sauf courte citation accompagnée du nom de l'auteur et
      d'un lien vers la source.</p>
    <p>Les logos et marques des établissements et entreprises cités — IUT de Valence,
      Université Grenoble Alpes, AMGCOM, Cisco et autres — demeurent la propriété de
      leurs titulaires respectifs et ne sont reproduits qu'à titre d'illustration d'un
      parcours de formation, sans lien de partenariat implicite.</p>
  </section>

  <section>
    <h2>Liens externes</h2>
    <p>Ce site renvoie vers des sites tiers sur lesquels l'éditeur n'exerce aucun
      contrôle. Leur contenu n'engage que leurs propres responsables, et la présence
      d'un lien ne vaut ni approbation ni partenariat.</p>
  </section>

  <section>
    <h2>Signalement</h2>
    <p>Une erreur, un contenu à corriger ou une difficulté d'accès à une information ?
      Écrivez à <a href="mailto:contact@yanislameche.fr">contact@yanislameche.fr</a>,
      la correction sera apportée dans les meilleurs délais.</p>
  </section>
</main>

<footer>
  <p>© <?php echo date('Y'); ?> Yanis LAMECHE — <a href="index.php">Retour au portfolio</a>
     · <a href="legal-notice.php">English version</a></p>
</footer>
</body>
</html>

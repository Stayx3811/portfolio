<?php
/* =====================================================================
   Construit la base de fiches de cyber.php. A lancer a la main :
       php data/build_cyber.php ["chemin/vers/OWASP-Cheatsheets"]
   Sortie : data/cyber/graph.json + data/cyber/<id>.md (une par fiche).
   ---------------------------------------------------------------------
   - OWASP Cheat Sheet Series (CC BY-SA 4.0) : une liste blanche de fiches
     defensives est recopiee, nettoyee (images retirees, liens relatifs
     reecrits) et recoit un pied d'attribution.
   - PayloadsAllTheThings (MIT, Swissky) : AUCUN contenu n'est copie. Les
     quinze notes "concept" ci-dessous sont ecrites a la main et renvoient
     vers le dossier amont. Ni payload, ni fichier Intruder, ni binaire.
   - Cinq notes de categorie (hubs) relient le tout.
   data/ est ferme par .htaccess : c'est cyber.php qui sert ces fichiers.
   ===================================================================== */

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

const OWASP_SITE = 'https://cheatsheetseries.owasp.org/cheatsheets/';
const PATT_TREE  = 'https://github.com/swisskyrepo/PayloadsAllTheThings/tree/master/';

$src = $argv[1] ?? 'C:/Users/yanis/Desktop/BUT RT/RT 3/Ressources cybersécurité/OWASP-Cheatsheets';
$out = __DIR__ . '/cyber';
if (!is_dir($src)) { fwrite(STDERR, "Dossier source introuvable : $src\n"); exit(1); }
if (!is_dir($out) && !mkdir($out, 0775, true)) { fwrite(STDERR, "Impossible de creer $out\n"); exit(1); }

/* ---------- categories (hubs) ---------- */
$HUBS = [
    'auth'      => ['Authentification',     'Prouver qui se connecte, décider ce qu\'il a le droit de faire, et stocker les secrets correctement.'],
    'injection' => ['Injection',            'Tout ce qui arrive quand une donnée fournie par l\'utilisateur est interprétée comme du code, une requête ou un chemin.'],
    'web'       => ['Navigateur et HTTP',   'Les attaques qui passent par le navigateur de la victime, et les en-têtes HTTP qui les limitent.'],
    'infra'     => ['Infra et conteneurs',  'Ce qui tourne sous l\'application : bases de données, conteneurs, cloud, configuration, gestion des clés.'],
    'method'    => ['Méthode',              'Avant et après le code : modéliser les menaces, mesurer la surface d\'attaque, journaliser, suivre les dépendances, recevoir un signalement.'],
];

/* ---------- liste blanche OWASP : fichier (sans _Cheat_Sheet.md) => categorie ---------- */
$OWASP = [
    'Authentication'                         => 'auth',
    'Authorization'                          => 'auth',
    'Password_Storage'                       => 'auth',
    'Multifactor_Authentication'             => 'auth',
    'Forgot_Password'                        => 'auth',
    'Credential_Stuffing_Prevention'         => 'auth',
    'Input_Validation'                       => 'injection',
    'Injection_Prevention'                   => 'injection',
    'SQL_Injection_Prevention'               => 'injection',
    'OS_Command_Injection_Defense'           => 'injection',
    'LDAP_Injection_Prevention'              => 'injection',
    'NoSQL_Security'                         => 'injection',
    'Server_Side_Request_Forgery_Prevention' => 'injection',
    'XML_External_Entity_Prevention'         => 'injection',
    'File_Upload'                            => 'injection',
    'Cross_Site_Scripting_Prevention'        => 'web',
    'Content_Security_Policy'                => 'web',
    'Cross-Site_Request_Forgery_Prevention'  => 'web',
    'HTML5_Security'                         => 'web',
    'HTTP_Strict_Transport_Security'         => 'web',
    'Unvalidated_Redirects_and_Forwards'     => 'web',
    'WebSocket_Security'                     => 'web',
    'Database_Security'                      => 'infra',
    'Docker_Security'                        => 'infra',
    'Kubernetes_Security'                    => 'infra',
    'Secure_Cloud_Architecture'              => 'infra',
    'Key_Management'                         => 'infra',
    'Denial_of_Service'                      => 'infra',
    'PHP_Configuration'                      => 'infra',
    'Threat_Modeling'                        => 'method',
    'Attack_Surface_Analysis'                => 'method',
    'Logging_Vocabulary'                     => 'method',
    'Vulnerable_Dependency_Management'       => 'method',
    'Vulnerability_Disclosure'               => 'method',
];

function owasp_id(string $name): string
{
    return strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $name), '-'));
}

/* ---------- concepts : textes originaux, aucun payload ----------
   [titre, dossier amont, categorie, fiches OWASP de prevention (mitigates),
    fiches liees (ref), liens OWASP externes [libelle, fichier], corps] */
$CONCEPTS = [
    'patt-sql-injection' => ['SQL Injection', 'SQL Injection', 'injection',
        ['sql-injection-prevention', 'database-security'], [], [], <<<MD
Une injection SQL arrive quand une application colle une saisie utilisateur dans une requête SQL. La base ne fait plus la différence entre la donnée et le code. L'attaquant peut alors lire des tables, contourner un formulaire de connexion ou modifier des lignes.

Ça arrive presque toujours pour la même raison : une requête construite par concaténation de chaînes. Un ORM mal utilisé ou une procédure stockée qui assemble du SQL dynamique posent le même problème.

La défense tient en une règle : des requêtes préparées avec des paramètres liés, partout. J'ajoute un compte de base de données aux droits réduits, pour limiter la casse si une requête passe quand même. Filtrer les caractères ne suffit pas.
MD],
    'patt-xss' => ['XSS', 'XSS Injection', 'web',
        ['cross-site-scripting-prevention', 'content-security-policy'], [], [], <<<MD
Une faille XSS permet de faire exécuter du JavaScript dans le navigateur d'un autre utilisateur. Le script tourne avec les droits de la victime sur le site : il peut lire la page, agir à sa place ou voler une session mal protégée.

Trois formes existent. Réfléchie : la charge vient de l'URL et repart dans la réponse. Stockée : elle est enregistrée en base puis servie à tout le monde. DOM : tout se passe côté client, dans un script qui écrit une donnée non fiable dans la page.

La cause est un oubli d'encodage en sortie. Je me protège en échappant chaque donnée selon son contexte (HTML, attribut, JavaScript, URL), en évitant `innerHTML` avec des données externes, et en ajoutant une Content Security Policy stricte comme seconde barrière. Ce site applique cette règle : tout passe par `htmlspecialchars` et la CSP n'autorise que les scripts qui portent un nonce.
MD],
    'patt-csrf' => ['CSRF', 'Cross-Site Request Forgery', 'web',
        ['cross-site-request-forgery-prevention'], [], [], <<<MD
Une attaque CSRF pousse le navigateur d'une victime connectée à envoyer une requête qu'elle n'a pas voulue. Le navigateur joint le cookie de session tout seul, donc le serveur croit à une action légitime : changement d'e-mail, virement, suppression.

Ça marche quand le serveur se fie au seul cookie pour reconnaître l'utilisateur, et que la requête est prévisible.

La parade classique est un jeton anti-CSRF, unique par session, vérifié à chaque requête qui modifie quelque chose. L'attribut `SameSite` sur le cookie de session ajoute une couche. Les actions sensibles ne passent jamais en GET. Le formulaire de contact de ce site suit ce schéma.
MD],
    'patt-ssrf' => ['SSRF', 'Server Side Request Forgery', 'injection',
        ['server-side-request-forgery-prevention'], ['secure-cloud-architecture'], [], <<<MD
Avec une SSRF, l'attaquant fait émettre une requête par le serveur lui-même. Il fournit une URL, le serveur va la chercher. Or le serveur a souvent accès à ce que l'extérieur ne voit pas : réseau interne, interfaces d'administration, service de métadonnées du cloud.

La faille apparaît dès qu'une fonction récupère une ressource à partir d'une adresse fournie par l'utilisateur : aperçu de lien, import d'image, webhook.

Je me protège avec une liste blanche de destinations quand c'est possible. Sinon : résoudre le nom, refuser les adresses privées et de bouclage, interdire les redirections, et isoler le service qui fait les requêtes dans un segment réseau qui ne voit pas l'interne. Une liste noire seule se contourne.
MD],
    'patt-xxe' => ['XXE', 'XXE Injection', 'injection',
        ['xml-external-entity-prevention'], [], [], <<<MD
Une XXE exploite un analyseur XML qui accepte les entités externes. Le document envoyé déclare une entité qui pointe vers un fichier local ou une URL, et l'analyseur va la chercher. Résultat possible : lecture de fichiers du serveur, requêtes vers le réseau interne, déni de service.

Le problème vient de la configuration par défaut de nombreuses bibliothèques XML, qui traitent encore les DTD.

La défense est simple à dire : désactiver les DTD et les entités externes dans l'analyseur. Chaque bibliothèque a son réglage, la fiche OWASP les liste par langage. Quand j'ai le choix, je prends un format plus simple comme JSON.
MD],
    'patt-command-injection' => ['Command Injection', 'Command Injection', 'injection',
        ['os-command-injection-defense', 'input-validation'], [], [], <<<MD
Une injection de commande survient quand une application passe une saisie utilisateur à un interpréteur de commandes. Les caractères spéciaux du shell permettent alors d'enchaîner une seconde commande, qui s'exécute avec les droits du service.

On la trouve dans les outils d'administration web : un champ pour lancer un ping, convertir un fichier, interroger un équipement.

Le plus sûr est de ne pas appeler le shell du tout et d'utiliser la fonction native du langage. Si la commande est nécessaire, je passe les arguments sous forme de tableau, sans interpréteur, et je valide chaque valeur contre une liste blanche. Le service tourne avec un compte sans privilèges.
MD],
    'patt-directory-traversal' => ['Directory Traversal', 'Directory Traversal', 'injection',
        ['input-validation', 'file-upload'], [], [], <<<MD
Une traversée de répertoires permet de sortir du dossier prévu par l'application. L'attaquant glisse des séquences de remontée dans un nom de fichier et atteint des fichiers qu'il ne devrait pas voir : configuration, clés, code source.

Elle apparaît quand un chemin est construit à partir d'un paramètre : téléchargement de pièce jointe, affichage d'une image, choix d'un modèle.

Je n'accepte jamais un chemin libre. Soit le paramètre est un identifiant que je compare à une liste connue, soit je résous le chemin réel et je vérifie qu'il reste dans le dossier autorisé. Cette page fait le premier choix : l'identifiant d'une fiche est validé contre l'index avant toute lecture.
MD],
    'patt-file-inclusion' => ['File Inclusion', 'File Inclusion', 'injection',
        ['input-validation', 'php-configuration'], [], [], <<<MD
Une inclusion de fichier détourne une instruction comme `include` ou `require`. Si le nom du fichier vient de l'utilisateur, l'application peut charger un fichier local imprévu (LFI), voire un fichier distant (RFI). Selon le cas, l'attaquant lit des fichiers ou fait exécuter son propre code.

C'est une faille typique des vieilles applications PHP qui choisissent une page avec un paramètre d'URL.

La règle : aucun `include` piloté par une saisie. Je passe par une table de correspondance entre une clé et un fichier connu. Côté configuration PHP, `allow_url_include` reste désactivé et `open_basedir` limite les dossiers lisibles.
MD],
    'patt-upload-insecure-files' => ['Upload Insecure Files', 'Upload Insecure Files', 'injection',
        ['file-upload'], [], [], <<<MD
Un envoi de fichier mal contrôlé laisse entrer autre chose que ce qui était prévu : un script que le serveur va exécuter, un fichier énorme, un document piégé servi ensuite aux autres utilisateurs.

Les contrôles faibles sont connus : se fier à l'extension, au type MIME annoncé par le navigateur ou à une liste noire.

Ce que j'applique : liste blanche d'extensions, vérification du type réel, taille maximale, nom de fichier régénéré côté serveur. Les fichiers sont stockés hors de la racine web, ou sur un domaine séparé, dans un dossier où rien ne s'exécute.
MD],
    'patt-json-web-token' => ['JSON Web Token', 'JSON Web Token', 'auth',
        ['authentication', 'key-management'], [], [['JSON Web Token for Java', 'JSON_Web_Token_for_Java_Cheat_Sheet']], <<<MD
Un JWT est un jeton signé qui transporte l'identité et les droits d'un utilisateur. Le serveur ne garde pas de session : il fait confiance au jeton tant que la signature est valide. Toute erreur de vérification devient donc une faille d'authentification.

Les erreurs courantes : accepter l'algorithme `none`, laisser le jeton choisir son algorithme, utiliser un secret trop court, oublier de vérifier l'expiration ou le destinataire.

Je fixe l'algorithme côté serveur, je garde des durées de vie courtes et je stocke les clés comme n'importe quel secret. Un JWT n'est pas chiffré : aucune donnée sensible dans son contenu. Il faut aussi prévoir comment révoquer un jeton avant son expiration.
MD],
    'patt-cors-misconfiguration' => ['CORS Misconfiguration', 'CORS Misconfiguration', 'web',
        ['html5-security'], ['cross-site-request-forgery-prevention'], [], <<<MD
CORS permet à un site d'autoriser d'autres origines à lire ses réponses. Mal réglé, il ouvre l'API à n'importe quel site : une page malveillante lit les données de la victime connectée depuis son navigateur.

Le cas le plus fréquent : le serveur recopie l'en-tête `Origin` reçu dans `Access-Control-Allow-Origin` et autorise les cookies. On trouve aussi des validations par expression régulière trop larges, ou l'origine `null` acceptée.

Je garde une liste exacte d'origines autorisées, comparée chaîne à chaîne. Pas de joker quand des identifiants sont envoyés. Et CORS ne remplace pas le contrôle d'accès côté serveur : il encadre seulement ce que le navigateur laisse lire.
MD],
    'patt-open-redirect' => ['Open Redirect', 'Open Redirect', 'web',
        ['unvalidated-redirects-and-forwards'], [], [], <<<MD
Une redirection ouverte laisse l'attaquant choisir la destination d'une redirection faite par un site de confiance. Le lien commence par le bon domaine, la victime clique, et arrive sur une page de hameçonnage.

On la trouve dans les paramètres de retour après connexion ou dans les liens de suivi.

Je n'accepte que des chemins relatifs internes, ou une clé qui correspond à une destination connue. Si une URL complète est indispensable, elle est comparée à une liste blanche de domaines. Seule, la faille paraît mineure. Elle sert souvent de maillon pour en exploiter une autre, par exemple un vol de jeton OAuth.
MD],
    'patt-insecure-deserialization' => ['Insecure Deserialization', 'Insecure Deserialization', 'injection',
        ['input-validation'], [], [['Deserialization', 'Deserialization_Cheat_Sheet']], <<<MD
Désérialiser, c'est reconstruire un objet à partir d'une suite d'octets. Si ces octets viennent de l'utilisateur, il peut fabriquer un objet que l'application n'attendait pas. Selon le langage et les classes disponibles, ça va de la modification de données à l'exécution de code.

Le risque existe dès qu'un format natif (sérialisation Java, PHP, pickle en Python) traverse une frontière de confiance : cookie, champ caché, file de messages.

Je ne désérialise pas de données non fiables avec ces formats. Je préfère JSON avec un schéma validé. Quand ce n'est pas possible : signature des données avant envoi, vérification avant lecture, et liste blanche des classes autorisées.
MD],
    'patt-request-smuggling' => ['Request Smuggling', 'Request Smuggling', 'web',
        [], ['attack-surface-analysis'], [], <<<MD
Le request smuggling exploite un désaccord entre deux serveurs placés en chaîne, par exemple un reverse proxy et le serveur applicatif. Ils ne découpent pas le flux HTTP au même endroit. Une partie de la requête de l'attaquant reste dans le tuyau et se colle à la requête de l'utilisateur suivant.

La cause est une ambiguïté sur la longueur du corps, quand `Content-Length` et `Transfer-Encoding` se contredisent, ou lors d'une conversion entre HTTP/2 et HTTP/1.1.

Côté défense : HTTP/2 de bout en bout quand c'est possible, des serveurs à jour, et un frontal qui rejette les requêtes ambiguës au lieu de les corriger. L'OWASP n'a pas de fiche dédiée dans ma sélection. Je range ce sujet avec l'analyse de la surface d'attaque, parce qu'il dépend de l'architecture et pas du code.
MD],
    'patt-race-condition' => ['Race Condition', 'Race Condition', 'method',
        [], ['threat-modeling', 'database-security'], [], <<<MD
Une situation de concurrence apparaît quand le résultat dépend de l'ordre d'arrivée de plusieurs requêtes. Entre la vérification et l'action, il existe une courte fenêtre. En envoyant des requêtes en parallèle, l'attaquant passe plusieurs fois dans cette fenêtre : un code promo utilisé dix fois, un solde dépensé deux fois, une limite d'essais contournée.

Le code est correct pour un utilisateur seul. Il ne l'est plus quand deux requêtes lisent le même état avant que l'une d'elles l'ait modifié.

La correction se fait là où l'état est stocké : transaction avec verrou, contrainte d'unicité, opération atomique du type « décrémente si supérieur à zéro ». Un simple test avant l'écriture ne protège pas. L'OWASP n'a pas de fiche dédiée dans ma sélection. Je repère ces opérations sensibles au moment de la modélisation des menaces.
MD],
];

/* ---------- utilitaires ---------- */
function word_count(string $md): int
{
    return count(preg_split('/\s+/u', trim($md), -1, PREG_SPLIT_NO_EMPTY));
}

/** Applique $fn aux lignes hors blocs de code clotures. */
function outside_fences(string $md, callable $fn): string
{
    $outLines = [];
    $fence = null;
    foreach (explode("\n", $md) as $line) {
        if (preg_match('/^\s*(`{3,}+(?!.*`)|~{3,})/', $line, $m)) {
            if ($fence === null) { $fence = $m[1][0]; }
            elseif ($m[1][0] === $fence) { $fence = null; }
            $outLines[] = $line;
            continue;
        }
        $outLines[] = $fence === null ? $fn($line) : $line;
    }
    return implode("\n", $outLines);
}

/* ---------- 1. fiches OWASP ---------- */
$ids = [];                       // Nom de fichier => id
foreach ($OWASP as $name => $cat) { $ids[$name] = owasp_id($name); }

$nodes = [];
$links = [];
$addLink = function (string $a, string $b, string $type) use (&$links): void {
    if ($a === $b) return;
    $links[$a . '>' . $b . '>' . $type] = ['source' => $a, 'target' => $b, 'type' => $type];
};

/* le dossier de sortie est reconstruit : on retire les anciennes fiches */
foreach (glob($out . '/*.md') ?: [] as $old) { unlink($old); }

foreach ($OWASP as $name => $cat) {
    $file = $src . '/' . $name . '_Cheat_Sheet.md';
    if (!is_file($file)) { fwrite(STDERR, "Fiche absente, ignoree : $name\n"); unset($ids[$name]); continue; }
    $id = $ids[$name];
    $md = str_replace(["\r\n", "\r"], "\n", (string)file_get_contents($file));
    $md = preg_replace('/^\xEF\xBB\xBF/', '', $md);

    $title = $name;
    if (preg_match('/^#\s+(.+?)\s*$/m', $md, $m)) {
        $title = trim(preg_replace('/\s+Cheat\s*Sheet$/i', '', $m[1]));
    }

    $md = outside_fences($md, function (string $line) use ($ids, $id, $addLink): ?string {
        /* commentaires HTML des outils amont (textlint, markdownlint) */
        $line = preg_replace('/<!--.*?-->/', '', $line);
        /* images : les fichiers ../assets ne sont pas redistribues ici */
        $line = preg_replace('/!\[[^\]]*\]\((?:[^()]|\([^()]*\))*\)/', '', $line);
        /* autres fichiers amont (PDF, XML) : lien absolu vers le site OWASP */
        $line = preg_replace('/\]\(\s*\.\.\/assets\/([^)\s]+)\s*\)/', '](https://cheatsheetseries.owasp.org/assets/$1)', $line);
        /* liens relatifs vers une autre fiche */
        return preg_replace_callback(
            '/\]\(\s*(?:\.\.\/cheatsheets\/|\.\/)?([A-Za-z0-9_\-]+?)(?:_Cheat_Sheet)?\.(?:md|html)(#[^)\s]*)?\s*\)/',
            function (array $m) use ($ids, $id, $addLink): string {
                $anchor = $m[2] ?? '';
                if (isset($ids[$m[1]])) {
                    $addLink($id, $ids[$m[1]], 'ref');
                    return '](' . $ids[$m[1]] . '.md' . $anchor . ')';
                }
                return '](' . OWASP_SITE . $m[1] . '_Cheat_Sheet.html' . $anchor . ')';
            },
            $line
        );
    });
    $md = rtrim(preg_replace("/\n{3,}/", "\n\n", $md));

    $url = OWASP_SITE . $name . '_Cheat_Sheet.html';
    $md .= "\n\n---\n\n"
         . "- Source: [OWASP Cheat Sheet Series, $title]($url)\n"
         . "- Authors: OWASP Cheat Sheet Series contributors\n"
         . "- License: [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)\n"
         . "- Changes: images removed, relative links rewritten. Shared under the same license.\n";

    file_put_contents($out . '/' . $id . '.md', $md);
    $nodes[$id] = ['id' => $id, 'title' => $title, 'source' => 'owasp', 'category' => $cat, 'words' => word_count($md), 'url' => $url];
    $addLink($id, 'hub-' . $cat, 'category');
}

/* ---------- 2. concepts (textes originaux) ---------- */
foreach ($CONCEPTS as $id => [$title, $folder, $cat, $mitigates, $refs, $extern, $body]) {
    $url = PATT_TREE . rawurlencode($folder);
    $def = [];
    foreach ($mitigates as $t) {
        if (!isset($nodes[$t])) { fwrite(STDERR, "$id : fiche de prevention inconnue $t\n"); continue; }
        $def[] = '[' . $nodes[$t]['title'] . '](' . $t . '.md)';
        $addLink($id, $t, 'mitigates');
    }
    foreach ($extern as [$label, $file]) {
        $def[] = '[' . $label . '](' . OWASP_SITE . $file . '.html)';
    }
    $see = [];
    foreach ($refs as $t) {
        if (!isset($nodes[$t])) { fwrite(STDERR, "$id : fiche liee inconnue $t\n"); continue; }
        $see[] = '[' . $nodes[$t]['title'] . '](' . $t . '.md)';
        $addLink($id, $t, 'ref');
    }
    $md = "# $title\n\n" . trim($body) . "\n\n";
    if ($def) $md .= '- Défense, côté OWASP : ' . implode(', ', $def) . "\n";
    if ($see) $md .= '- À lire avec : ' . implode(', ', $see) . "\n";
    $md .= "- Techniques détaillées, en amont : [PayloadsAllTheThings, $folder]($url)\n";
    $md .= "\n---\n\n"
         . "- Note rédigée par Yanis Lameche, inspirée de [PayloadsAllTheThings]($url) (Swissky, licence MIT). Aucun payload n'est repris.\n"
         . "- À n'utiliser que sur des systèmes pour lesquels vous avez une autorisation.\n";

    file_put_contents($out . '/' . $id . '.md', $md);
    $nodes[$id] = ['id' => $id, 'title' => $title, 'source' => 'patt', 'category' => $cat, 'words' => word_count($md), 'url' => $url];
    $addLink($id, 'hub-' . $cat, 'category');
}

/* ---------- 3. hubs ---------- */
foreach ($HUBS as $cat => [$title, $intro]) {
    $id = 'hub-' . $cat;
    $md = "# $title\n\n$intro\n";
    foreach (['owasp' => 'Fiches OWASP', 'patt' => 'Concepts'] as $source => $h) {
        $items = array_filter($nodes, fn($n) => $n['source'] === $source && $n['category'] === $cat);
        if (!$items) continue;
        $md .= "\n## $h\n\n";
        foreach ($items as $n) { $md .= '- [' . $n['title'] . '](' . $n['id'] . ".md)\n"; }
    }
    $md .= "\n---\n\n- Note de synthèse rédigée par Yanis Lameche.\n";
    file_put_contents($out . '/' . $id . '.md', $md);
    $nodes[$id] = ['id' => $id, 'title' => $title, 'source' => 'hub', 'category' => $cat, 'words' => word_count($md), 'url' => ''];
}

/* ---------- 4. graphe ---------- */
$links = array_values(array_filter($links, fn($l) => isset($nodes[$l['source']], $nodes[$l['target']])));
$graph = ['generated' => date('Y-m-d'), 'nodes' => array_values($nodes), 'links' => $links];
file_put_contents($out . '/graph.json', json_encode($graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n");

/* garde-fou : rien d'autre que du markdown et l'index dans la sortie */
foreach (scandir($out) as $f) {
    if ($f[0] === '.') continue;
    if (!preg_match('/^(graph\.json|fr|[a-z0-9-]+\.md)$/', $f)) { fwrite(STDERR, "Fichier inattendu dans data/cyber : $f\n"); exit(1); }
}

$by = array_count_values(array_column($nodes, 'source'));
$ty = array_count_values(array_column($links, 'type'));
printf("%d noeuds (owasp %d, patt %d, hub %d), %d liens (ref %d, category %d, mitigates %d)\n",
    count($nodes), $by['owasp'] ?? 0, $by['patt'] ?? 0, $by['hub'] ?? 0,
    count($links), $ty['ref'] ?? 0, $ty['category'] ?? 0, $ty['mitigates'] ?? 0);

/* titres et controle des traductions (data/cyber/fr/) */
require __DIR__ . '/build_cyber_fr.php';

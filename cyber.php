<?php
/* =====================================================================
   Fiches cyber : cyber.php[?note=<id>][&lang=en|es|it|de|zh]
   ---------------------------------------------------------------------
   Liste des fiches a gauche, note rendue au centre, graphe a droite
   (onglets sous la barre du haut sous 900 px). Donnees : data/cyber/graph.json et
   data/cyber/<id>.md, produits par `php data/build_cyber.php`.

   data/ est ferme par .htaccess : le markdown n'est servi que par ce
   script, et seulement pour un identifiant present dans graph.json.
     ?note=<id>&raw=1   le .md complet (text/markdown), pied d'attribution inclus
     ?note=<id>&part=1  la note rendue, en JSON, pour la navigation sans rechargement
     &fr=1 / &fr=0      version francaise des fiches OWASP (data/cyber/fr/), site en francais
                        seulement. Le choix vaut pour toutes les fiches et reste en session.
   Le rendu markdown est fait ici : tout le texte passe par htmlspecialchars
   avant transformation, aucun HTML des sources n'est rendu tel quel.
   ===================================================================== */

const CY_DIR = __DIR__ . '/data/cyber';

/** Index des fiches (id => noeud) et liens, ou null si la base n'est pas construite. */
function cy_graph(): ?array
{
    $f = CY_DIR . '/graph.json';
    $g = is_file($f) ? json_decode((string)file_get_contents($f), true) : null;
    if (!is_array($g) || empty($g['nodes'])) return null;
    $nodes = [];
    foreach ($g['nodes'] as $n) { $nodes[(string)$n['id']] = $n; }
    return ['nodes' => $nodes, 'links' => $g['links'] ?? []];
}

/** Identifiant valide : forme stricte ET presence dans l'index. Jamais de chemin libre. */
function cy_valid(string $id, array $nodes): bool
{
    return preg_match('/^[a-z0-9-]{1,64}$/', $id) === 1 && isset($nodes[$id]) && is_file(CY_DIR . '/' . $id . '.md');
}

/** Fichier de la fiche : la traduction si elle est demandee et existe, l'original sinon. */
function cy_file(string $id, bool $fr): string
{
    $tr = CY_DIR . '/fr/' . $id . '.md';
    return $fr && is_file($tr) ? $tr : CY_DIR . '/' . $id . '.md';
}

$GRAPH  = cy_graph();
$noteId = isset($_GET['note']) && is_string($_GET['note']) ? $_GET['note'] : '';

/* ---------- markdown brut : avant la session, la page n'en a pas besoin ---------- */
if (isset($_GET['raw'])) {
    header('X-Content-Type-Options: nosniff');
    header("Content-Security-Policy: default-src 'none'; frame-ancestors 'none'");
    header('X-Robots-Tag: noindex');
    header_remove('X-Powered-By');
    if ($GRAPH === null || !cy_valid($noteId, $GRAPH['nodes'])) {
        http_response_code(404);
        header('Content-Type: text/plain; charset=utf-8');
        echo "Not found\n";
        exit;
    }
    header('Content-Type: text/markdown; charset=utf-8');
    header('Content-Disposition: inline; filename="' . $noteId . '.md"');
    header('Cache-Control: public, max-age=3600');
    readfile(cy_file($noteId, ($_GET['fr'] ?? '') === '1'));
    exit;
}

$lang = (string)($_GET['lang'] ?? 'fr');   // valide par bootstrap.php (LANGS), sinon 'fr'
require __DIR__ . '/partials/bootstrap.php';
require __DIR__ . '/partials/layout.php';

$CI = require __DIR__ . '/data/cyber_i18n.php';
$C  = $CI[$lang] ?? $CI['fr'];
unset($CI);

/* traduction : seulement sur la version francaise du site, choix garde en session */
if (isset($_GET['fr'])) $_SESSION['cy_fr'] = $_GET['fr'] === '1';
$FR = $lang === 'fr' && !empty($_SESSION['cy_fr']);

function cy_url(string $id, string $lang): string
{
    $q = [];
    if ($id !== '') $q[] = 'note=' . rawurlencode($id);
    if ($lang !== 'fr') $q[] = 'lang=' . $lang;
    return 'cyber.php' . ($q ? '?' . implode('&', $q) : '');
}

/** Icones Lucide absentes de partials/icons.php, memes attributs que icon(). */
function cy_icon(string $name, string $class = ''): string
{
    static $paths = [
        'search'    => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        'copy'      => '<rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>',
        'file-text' => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/>',
        'list'      => '<path d="M3 12h.01"/><path d="M3 18h.01"/><path d="M3 6h.01"/><path d="M8 12h13"/><path d="M8 18h13"/><path d="M8 6h13"/>',
        'share-2'   => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.59 13.51 6.83 3.98"/><path d="m15.41 6.51-6.82 3.98"/>',
        'maximize-2' => '<path d="M15 3h6v6"/><path d="M9 21H3v-6"/><path d="m21 3-7 7"/><path d="m3 21 7-7"/>',
        'languages' => '<path d="m5 8 6 6"/><path d="m4 14 6-6 2-3"/><path d="M2 5h12"/><path d="M7 2h1"/><path d="m22 22-5-10-5 10"/><path d="M14 18h6"/>',
        'plus'      => '<path d="M5 12h14"/><path d="M12 5v14"/>',
        'minus'     => '<path d="M5 12h14"/>',
        'scan'      => '<path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/>',
        'triangle-alert' => '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
    ];
    if (!isset($paths[$name])) return icon($name, $class);
    return '<svg class="ico' . ($class !== '' ? ' ' . e($class) : '') . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[$name] . '</svg>';
}

/* =====================================================================
   Markdown -> HTML, volontairement minimal : titres, paragraphes, listes,
   citations, code en ligne et en bloc, liens, gras, italique, tableaux.
   Regle unique de securite : rien n'atteint la sortie sans e().
   ===================================================================== */

const CY_LIST_RE = '/^(\s*)([-*+]|\d{1,9}[.)])\s+(.*)$/';

/** Cible de lien autorisee : [href, externe] ou null (le texte reste, sans lien). */
function cy_href(string $raw, array $ctx): ?array
{
    if (preg_match('#^https?://[^\s"<>\\\\]+$#i', $raw)) return [$raw, true];
    if (preg_match('/^([a-z0-9-]{1,64})\.md(?:#([\w.%-]*))?$/', $raw, $m) && isset($ctx['nodes'][$m[1]])) {
        return [cy_url($m[1], $ctx['lang']) . (!empty($m[2]) ? '#h-' . strtolower($m[2]) : ''), false, $m[1]];
    }
    if (preg_match('/^#([\w.%-]+)$/u', $raw, $m)) return ['#h-' . strtolower($m[1]), false];
    return null;
}

function cy_inline(string $s, array $ctx): string
{
    $s = str_replace("\x1A", '', $s);
    $stash = [];
    $put = static function (string $html) use (&$stash): string {
        $stash[] = $html;
        return "\x1A" . (count($stash) - 1) . "\x1A";
    };
    /* code en ligne d'abord : son contenu ne doit subir aucune autre regle */
    $s = preg_replace_callback('/(?<!`)(`+)(?!`)(.+?)(?<!`)\1(?!`)/s', static fn($m) => $put('<code>' . e(trim($m[2])) . '</code>'), $s);
    /* echappements \* \_ \| ... */
    $s = preg_replace_callback('/\\\\([\\\\`*_{}\[\]()#+\-.!|<>~])/', static fn($m) => $put(e($m[1])), $s);

    $s = e($s);

    /* image restante : on garde son texte alternatif */
    $s = preg_replace('/!\[([^\]]*)\]\((?:[^()]|\([^()]*\))*\)/', '$1', $s);
    /* [texte](cible "titre") */
    $s = preg_replace_callback(
        '/\[((?:[^\[\]]|\[[^\[\]]*\])+)\]\(\s*((?:[^()\s]|\([^()\s]*\))+)(?:\s+(?:&quot;.*?&quot;|&\#039;.*?&\#039;))?\s*\)/',
        static function ($m) use ($ctx, $put) {
            $raw = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $raw = preg_replace('/^<(.*)>$/', '$1', $raw);
            $h = cy_href($raw, $ctx);
            if ($h === null) return $m[1];
            $attr = $h[1] ? ' target="_blank" rel="noopener noreferrer"' : (isset($h[2]) ? ' data-note="' . e($h[2]) . '"' : '');
            return $put('<a href="' . e($h[0]) . '"' . $attr . '>') . $m[1] . $put('</a>');
        },
        $s
    );
    /* <https://...> */
    $s = preg_replace_callback('/&lt;(https?:\/\/[^\s<>]+?)&gt;/', static function ($m) use ($ctx, $put) {
        $raw = html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if (cy_href($raw, $ctx) === null) return $m[0];
        return $put('<a href="' . e($raw) . '" target="_blank" rel="noopener noreferrer">') . $m[1] . $put('</a>');
    }, $s);

    $s = preg_replace('/\*\*(?=\S)(.+?)(?<=\S)\*\*/s', '<strong>$1</strong>', $s);
    $s = preg_replace('/(?<!\w)__(?=\S)(.+?)(?<=\S)__(?!\w)/s', '<strong>$1</strong>', $s);
    $s = preg_replace('/(?<![*\w])\*(?=[^\s*])(.+?)(?<=[^\s*])\*(?![*\w])/s', '<em>$1</em>', $s);
    $s = preg_replace('/(?<![\w_])_(?=[^\s_])(.+?)(?<=[^\s_])_(?![\w_])/s', '<em>$1</em>', $s);

    return preg_replace_callback('/\x1A(\d+)\x1A/', static fn($m) => $stash[(int)$m[1]] ?? '', $s);
}

/** Texte nu d'un titre, pour son ancre. */
function cy_slug(string $text, array &$seen): string
{
    $t = preg_replace('/!?\[([^\]]*)\]\([^)]*\)/', '$1', $text);
    $t = mb_strtolower(trim(str_replace(['`', '*'], '', $t)), 'UTF-8');
    $t = preg_replace('/[^\p{L}\p{N}\s_-]+/u', '', $t);
    $t = trim(preg_replace('/\s/u', '-', trim($t)), '-');   // un tiret par espace, comme GitHub : « A & B » donne a--b
    if ($t === '') $t = 'section';
    $base = $t;
    for ($i = 1; isset($seen[$t]); $i++) { $t = $base . '_' . $i; }
    $seen[$t] = true;
    return 'h-' . $t;
}

function cy_cells(string $row): array
{
    /* un | dans du code en ligne ne separe pas deux cellules */
    $row = preg_replace_callback('/`[^`]*`/', static fn($m) => str_replace('|', "\x1B", $m[0]), trim($row));
    $row = preg_replace('/^\||\|$/', '', $row);
    return array_map(static fn($c) => str_replace("\x1B", '|', trim(str_replace('\\|', "\x1B", $c))), explode('|', str_replace('\\|', "\x1B", $row)));
}

function cy_is_hr(string $line): bool
{
    return preg_match('/^\s{0,3}([-*_])(\s*\1){2,}\s*$/', $line) === 1;
}

/** Liste a partir de la ligne $i : renvoie [html, indice de la ligne suivante]. */
function cy_list(array $lines, int $i, array &$ctx, int $depth): array
{
    preg_match(CY_LIST_RE, $lines[$i], $m);
    $base    = strlen($m[1]);
    $ordered = ctype_digit($m[2][0]);
    $start   = $ordered ? (int)$m[2] : 1;
    $items = [];
    $offs  = [];
    $cur = -1;
    $n = count($lines);
    while ($i < $n) {
        $l = $lines[$i];
        if (trim($l) === '') {
            $j = $i + 1;
            while ($j < $n && trim($lines[$j]) === '') $j++;
            if ($j >= $n) break;
            $nx  = $lines[$j];
            $ind = strlen($nx) - strlen(ltrim($nx, ' '));
            $same = preg_match(CY_LIST_RE, $nx, $mm) && !cy_is_hr($nx) && strlen($mm[1]) >= $base && strlen($mm[1]) < $base + 2 && ctype_digit($mm[2][0]) === $ordered;
            if (!$same && $ind < $base + 2) break;
            $items[$cur][] = '';
            $i++;
            continue;
        }
        $ind = strlen($l) - strlen(ltrim($l, ' '));
        if ($ind < $base + 2 && !cy_is_hr($l) && preg_match(CY_LIST_RE, $l, $mm)) {
            if (strlen($mm[1]) < $base || ctype_digit($mm[2][0]) !== $ordered) break;
            $items[] = [$mm[3]];
            $cur++;
            $offs[$cur] = strlen($mm[1]) + strlen($mm[2]) + 1;
            $i++;
            continue;
        }
        if ($ind >= $base + 2) {
            $items[$cur][] = substr($l, min($ind, $offs[$cur]));
            $i++;
            continue;
        }
        /* suite d'un paragraphe ecrite sans retrait */
        $prev = end($items[$cur]);
        if ($prev !== '' && $prev !== false && !cy_is_hr($l) && !preg_match('/^\s*(#{1,6}\s|`{3,}+(?!.*`)|~{3}|>|\|)/', $l)) {
            $items[$cur][] = ltrim($l);
            $i++;
            continue;
        }
        break;
    }
    $html = $ordered ? '<ol' . ($start !== 1 ? ' start="' . $start . '"' : '') . ">\n" : "<ul>\n";
    foreach ($items as $it) {
        while ($it && end($it) === '') array_pop($it);
        $inner = trim(cy_blocks($it, $ctx, $depth + 1));
        if (!in_array('', $it, true)) {
            $inner = preg_replace('#^<p>(.*?)</p>#s', '$1', $inner, 1);   // liste serree
        }
        $html .= '<li>' . $inner . "</li>\n";
    }
    return [$html . ($ordered ? "</ol>\n" : "</ul>\n"), $i];
}

function cy_blocks(array $lines, array &$ctx, int $depth = 0): string
{
    if ($depth > 8) return '<p>' . e(implode(' ', $lines)) . "</p>\n";
    $out = '';
    $para = [];
    $flush = static function () use (&$para, &$out, &$ctx): void {
        if (!$para) return;
        /* deux espaces ou un \ en fin de ligne : retour a la ligne force */
        $txt = '';
        foreach ($para as $k => $l) {
            $hard = $k < count($para) - 1 && preg_match('/( {2,}|\\\\)$/', $l);
            $txt .= trim($hard ? preg_replace('/( {2,}|\\\\)$/', '', $l) : $l) . ($hard ? "\x1D" : "\n");
        }
        $out .= '<p>' . str_replace("\x1D", "<br>\n", cy_inline(rtrim($txt, "\n"), $ctx)) . "</p>\n";
        $para = [];
    };
    $n = count($lines);
    for ($i = 0; $i < $n;) {
        $line = $lines[$i];
        if (trim($line) === '') { $flush(); $i++; continue; }

        /* bloc de code cloture ; ```code``` sur une seule ligne est du code en ligne */
        if (preg_match('/^(\s*)(`{3,}+(?!.*`)|~{3,})\s*([\w+#.-]*)/', $line, $m)) {
            $flush();
            $ind = strlen($m[1]);
            $close = '/^\s*' . preg_quote($m[2][0], '/') . '{' . strlen($m[2]) . ',}\s*$/';
            $code = [];
            for ($i++; $i < $n && !preg_match($close, $lines[$i]); $i++) {
                $code[] = preg_replace('/^ {0,' . $ind . '}/', '', $lines[$i]);
            }
            $i++;
            $out .= '<pre class="cy-code" tabindex="0"' . ($m[3] !== '' ? ' data-lang="' . e($m[3]) . '"' : '') . '><code>' . e(implode("\n", $code)) . "</code></pre>\n";
            continue;
        }
        /* titre : le h1 de la page est celui de la fiche, le reste descend d'un cran au plus */
        if (preg_match('/^\s{0,3}(#{1,6})\s+(.+?)\s*#*\s*$/', $line, $m)) {
            $flush();
            $lvl = max(2, min(6, strlen($m[1])));
            /* une fiche traduite garde les ancres de l'original : les liens internes pointent dessus */
            $hid = $ctx['ids'] ? array_shift($ctx['ids']) : cy_slug($m[2], $ctx['seen']);
            $out .= '<h' . $lvl . ' id="' . e($hid) . '">' . cy_inline($m[2], $ctx) . '</h' . $lvl . ">\n";
            $i++;
            continue;
        }
        if (cy_is_hr($line)) { $flush(); $out .= "<hr>\n"; $i++; continue; }
        /* citation */
        if (preg_match('/^\s{0,3}>\s?(.*)$/', $line)) {
            $flush();
            $q = [];
            for (; $i < $n && preg_match('/^\s{0,3}>\s?(.*)$/', $lines[$i], $mm); $i++) { $q[] = $mm[1]; }
            $out .= '<blockquote>' . cy_blocks($q, $ctx, $depth + 1) . "</blockquote>\n";
            continue;
        }
        /* tableau : ligne d'en-tete puis ligne de tirets */
        if (strpos($line, '|') !== false && $i + 1 < $n && strpos($lines[$i + 1], '|') !== false
            && preg_match('/^\s*\|?\s*:?-+:?\s*(\|\s*:?-+:?\s*)*\|?\s*$/', $lines[$i + 1])) {
            $flush();
            $head = cy_cells($line);
            $out .= '<div class="cy-table" tabindex="0"><table><thead><tr>';
            foreach ($head as $c) { $out .= '<th scope="col">' . cy_inline($c, $ctx) . '</th>'; }
            $out .= "</tr></thead><tbody>\n";
            for ($i += 2; $i < $n && trim($lines[$i]) !== '' && strpos($lines[$i], '|') !== false; $i++) {
                $cells = array_slice(array_pad(cy_cells($lines[$i]), count($head), ''), 0, count($head));
                $out .= '<tr>';
                foreach ($cells as $c) { $out .= '<td>' . cy_inline($c, $ctx) . '</td>'; }
                $out .= "</tr>\n";
            }
            $out .= "</tbody></table></div>\n";
            continue;
        }
        if (preg_match(CY_LIST_RE, $line)) {
            $flush();
            [$html, $i] = cy_list($lines, $i, $ctx, $depth);
            $out .= $html;
            continue;
        }
        $para[] = ltrim($line);
        $i++;
    }
    $flush();
    return $out;
}

/** Rend une fiche : le premier titre de niveau 1 est retire (il devient le h1 de la page). */
function cy_render(string $md, array $nodes, string $lang, array $ids = []): string
{
    $md = str_replace(["\r\n", "\r"], "\n", $md);
    $lines = explode("\n", $md);
    foreach ($lines as $k => $l) {
        $lines[$k] = preg_replace_callback('/^[ \t]+/', static fn($m) => str_replace("\t", '    ', $m[0]), $l);
    }
    foreach ($lines as $k => $l) {
        if (trim($l) === '') continue;
        if (preg_match('/^#\s+/', $l)) unset($lines[$k]);
        break;
    }
    $ctx = ['nodes' => $nodes, 'lang' => $lang, 'seen' => [], 'ids' => $ids];
    return cy_blocks(array_values($lines), $ctx);
}

/** Ancres des titres d'une fiche rendue, dans l'ordre. */
function cy_ids(string $html): array
{
    preg_match_all('/<h[2-6] id="([^"]+)"/', $html, $m);
    return array_map(static fn($i) => html_entity_decode($i, ENT_QUOTES | ENT_HTML5, 'UTF-8'), $m[1]);
}

/* =====================================================================
   Donnees de la page
   ===================================================================== */

$NODES = $GRAPH['nodes'] ?? [];
$LINKS = $GRAPH['links'] ?? [];
foreach ($NODES as $id => $n) {
    if ($n['source'] === 'hub') $NODES[$id]['title'] = $C['cats'][$n['category']] ?? $n['title'];
    /* 'alt' : le titre dans l'autre langue, pour que la recherche trouve les deux */
    if ($lang === 'fr' && isset($n['title_fr'])) {
        $NODES[$id]['alt'] = $FR ? $n['title'] : $n['title_fr'];
        if ($FR) $NODES[$id]['title'] = $n['title_fr'];
    }
}

$has    = $noteId !== '' && cy_valid($noteId, $NODES);
$isPart = isset($_GET['part']);
$status = ($GRAPH === null) ? 503 : (($noteId !== '' && !$has) ? 404 : 200);

/** Voisins d'une fiche dans le graphe, dans l'ordre des liens. */
function cy_neighbours(string $id, array $links, array $nodes): array
{
    $out = [];
    foreach ($links as $l) {
        $o = $l['source'] === $id ? $l['target'] : ($l['target'] === $id ? $l['source'] : null);
        if ($o !== null && isset($nodes[$o])) $out[$o] = $nodes[$o];
    }
    return $out;
}

/** Contenu de la colonne centrale pour une fiche : en-tete, corps, fiches liees. */
function cy_note_html(array $node, string $md, array $nodes, array $links, array $C, string $lang, bool $fr): string
{
    $src   = $node['source'];
    $words = (int)$node['words'];
    $hasTr = $lang === 'fr' && isset($node['title_fr']);
    $isTr  = $hasTr && $fr;
    $note  = $src !== 'owasp' ? $C['in_fr'] : ($isTr ? $C['in_tr'] : $C['in_en']);
    $text  = $src === 'owasp' && !$isTr ? 'en' : 'fr';
    $la    = $text !== $lang ? ' lang="' . $text . '"' : '';
    $ids   = $isTr ? cy_ids(cy_render((string)file_get_contents(cy_file($node['id'], false)), $nodes, $lang)) : [];
    ob_start();
    ?>
<header class="cy-note__head">
  <p class="cy-note__meta">
    <span class="cy-badge cy-badge--<?= e($src) ?>"><i aria-hidden="true"></i><?= e($C['src'][$src]) ?></span>
    <?php if ($src !== 'hub'): ?><a class="cy-note__cat" href="<?= e(cy_url('hub-' . $node['category'], $lang)) ?>" data-note="hub-<?= e($node['category']) ?>"><?= e($C['cats'][$node['category']] ?? '') ?></a><?php endif; ?>
    <span class="cy-num"><?= e(sprintf($C['words'], number_format($words, 0, ',', ' '))) ?></span>
    <span class="cy-num"><?= e(sprintf($C['minutes'], max(1, (int)round($words / 220)))) ?></span>
  </p>
  <h1 class="cy-note__title" id="cy-title" tabindex="-1"<?= $la ?>><?= e($node['title']) ?></h1>
  <?php if ($note !== ''): ?><p class="cy-note__lang"><?= e($note) ?></p><?php endif; ?>
  <div class="cy-note__actions">
    <?php if ($hasTr): ?><a class="cy-btn cy-btn--tr" href="<?= e('cyber.php?note=' . rawurlencode($node['id']) . '&fr=' . ($isTr ? 0 : 1)) ?>" rel="nofollow" data-cy-tr><?= cy_icon('languages') ?><span><?= e($C[$isTr ? 'tr_off' : 'tr_on']) ?></span></a><?php endif; ?>
    <button class="cy-btn cy-btn--main" type="button" data-cy-copy>
      <span class="cy-btn__a"><?= cy_icon('copy') ?><span><?= e($C['copy']) ?></span></span>
      <span class="cy-btn__b" aria-hidden="true"><?= icon('check') ?><span><?= e($C['copied']) ?></span></span>
    </button>
    <?php if (!empty($node['url'])): ?><a class="cy-btn" href="<?= e($node['url']) ?>" target="_blank" rel="noopener noreferrer"><?= icon('external-link') ?><span><?= e($C['source']) ?></span></a><?php endif; ?>
    <a class="cy-btn" href="<?= e('cyber.php?note=' . rawurlencode($node['id']) . '&raw=1' . ($isTr ? '&fr=1' : '')) ?>" target="_blank" rel="noopener"><?= cy_icon('file-text') ?><span><?= e($C['raw']) ?></span></a>
    <span class="cy-sr" role="status" aria-live="polite" data-cy-copy-status></span>
  </div>
</header>
<div class="cy-md"<?= $la ?>>
<?= cy_render($md, $nodes, $lang, $ids) ?>
</div>
<?php $nb = cy_neighbours($node['id'], $links, $nodes); if ($nb): ?>
<section class="cy-rel" aria-labelledby="cy-rel-t">
  <h2 id="cy-rel-t"><?= e($C['related']) ?></h2>
  <ul>
    <?php foreach ($nb as $o): ?>
      <li><a href="<?= e(cy_url($o['id'], $lang)) ?>" data-note="<?= e($o['id']) ?>"><i class="cy-dot cy-dot--<?= e($o['source']) ?>" aria-hidden="true"></i><?= e($o['title']) ?></a></li>
    <?php endforeach; ?>
  </ul>
</section>
<?php endif; ?>
<textarea id="cy-md-src" class="cy-sr" readonly tabindex="-1" aria-hidden="true"><?= e($md) ?></textarea>
<?php
    return (string)ob_get_clean();
}

$node = $has ? $NODES[$noteId] : null;
$md   = $has ? (string)file_get_contents(cy_file($noteId, $FR)) : '';
$pageTitle = ($node ? $node['title'] . ' · ' : '') . $C['title'] . ' · Yanis Lameche';

/* ---------- note seule, pour la navigation sans rechargement ---------- */
if ($isPart) {
    header('Content-Type: application/json; charset=utf-8');
    header('X-Robots-Tag: noindex');
    if (!$has) { http_response_code(404); echo '{"error":"not_found"}'; exit; }
    echo json_encode([
        'id'    => $noteId,
        'title' => $pageTitle,
        'html'  => cy_note_html($node, $md, $NODES, $LINKS, $C, $lang, $FR),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

/* le menu des langues garde la fiche ouverte */
$LANG_URLS = [];
foreach (LANGS as $code => $info) {
    $LANG_URLS[$code] = cy_url($has ? $noteId : '', $code);
}

http_response_code($status);
$canon = 'https://yanislameche.fr/' . cy_url($has ? $noteId : '', $lang);
render_head($pageTitle, $C['desc'], $canon, 'https://yanislameche.fr/assets/img/me/yanis-profil.webp', 'page page--cyber');
render_nav(false);

$counts = array_count_values(array_column($NODES, 'source'));
$nOwasp = $counts['owasp'] ?? 0;
$nPatt  = $counts['patt'] ?? 0;
$totalWords = array_sum(array_column($NODES, 'words'));

/* credits : les noms propres deviennent des liens, le reste vient de l'i18n */
$credit = e($C['cc'] . ' ' . $C['mit']);
foreach ([
    'OWASP Cheat Sheet Series' => 'https://github.com/OWASP/CheatSheetSeries',
    'CC BY-SA 4.0'             => 'https://creativecommons.org/licenses/by-sa/4.0/',
    'PayloadsAllTheThings'     => 'https://github.com/swisskyrepo/PayloadsAllTheThings',
    'MIT'                      => 'https://github.com/swisskyrepo/PayloadsAllTheThings/blob/master/LICENSE',
] as $name => $url) {
    $credit = preg_replace('/' . preg_quote($name, '/') . '/', '<a href="' . e($url) . '" target="_blank" rel="noopener noreferrer">' . $name . '</a>', $credit, 1);
}
?>
<link rel="stylesheet" href="<?= e(asset('assets/css/cyber.css')) ?>">
<main id="main" class="cy" data-cy data-view="note" data-current="<?= e($has ? $noteId : '') ?>" data-lang="<?= e($lang) ?>">

  <header class="cy-top">
    <div class="cy-top__id">
      <p class="cy-kicker"><?= e($C['kicker']) ?></p>
      <p class="cy-top__title"><a href="<?= e(cy_url('', $lang)) ?>"><?= e($C['title']) ?></a></p>
    </div>
    <div class="cy-notice" role="note">
      <p class="cy-notice__warn"><?= cy_icon('triangle-alert') ?><span><?= e($C['warn']) ?></span></p>
      <p class="cy-notice__src"><?= $credit ?></p>
    </div>
  </header>

<?php if ($GRAPH === null): ?>
  <div class="cy-empty"><p><?= e($C['notfound']) ?></p></div>
<?php else: ?>
  <nav class="cy-tabs" aria-label="<?= e($C['tabs_label']) ?>" data-cy-tabs>
    <button type="button" data-cy-tab="list" aria-pressed="false"><?= cy_icon('list') ?><span><?= e($C['tab_list']) ?></span></button>
    <button type="button" data-cy-tab="note" aria-pressed="false"><?= cy_icon('file-text') ?><span><?= e($C['tab_note']) ?></span></button>
    <button type="button" data-cy-tab="graph" aria-pressed="false"><?= cy_icon('share-2') ?><span><?= e($C['tab_graph']) ?></span></button>
  </nav>

  <div class="cy-shell">

    <aside class="cy-side" id="cy-list" aria-label="<?= e($C['list_label']) ?>">
      <div class="cy-side__top">
        <label class="cy-search">
          <span class="cy-sr"><?= e($C['search']) ?></span>
          <?= cy_icon('search') ?>
          <input type="search" placeholder="<?= e($C['search']) ?>" autocomplete="off" spellcheck="false" data-cy-search>
        </label>
        <?php if ($lang === 'fr'): ?><a class="cy-btn cy-side__tr" href="<?= e('cyber.php?' . ($has ? 'note=' . rawurlencode($noteId) . '&' : '') . 'fr=' . ($FR ? 0 : 1)) ?>" rel="nofollow" data-cy-tr><?= cy_icon('languages') ?><span><?= e($C[$FR ? 'tr_off' : 'tr_all']) ?></span></a><?php endif; ?>
        <button class="cy-btn cy-side__graph" type="button" data-cy-expand hidden><?= cy_icon('share-2') ?><span><?= e($C['graph']) ?></span></button>
      </div>
      <nav class="cy-side__scroll" aria-label="<?= e($C['list_label']) ?>" data-lenis-prevent>
        <?php foreach ($C['cats'] as $cat => $catName): ?>
          <?php $inCat = array_filter($NODES, static fn($n) => $n['category'] === $cat && $n['source'] !== 'hub'); ?>
          <section class="cy-group" data-cy-group>
            <h2 class="cy-group__t"><a href="<?= e(cy_url('hub-' . $cat, $lang)) ?>" data-note="hub-<?= e($cat) ?>"<?= $noteId === 'hub-' . $cat ? ' aria-current="page"' : '' ?>><?= e($catName) ?></a><span class="cy-num"><?= count($inCat) ?></span></h2>
            <ul>
              <?php foreach ($inCat as $n): ?>
                <li><a href="<?= e(cy_url($n['id'], $lang)) ?>" data-note="<?= e($n['id']) ?>"<?= isset($n['alt']) ? ' data-alt="' . e($n['alt']) . '"' : '' ?> data-cy-item<?= $noteId === $n['id'] ? ' aria-current="page"' : '' ?>><i class="cy-dot cy-dot--<?= e($n['source']) ?>" aria-hidden="true"></i><span><?= e($n['title']) ?></span></a></li>
              <?php endforeach; ?>
            </ul>
          </section>
        <?php endforeach; ?>
        <p class="cy-none" data-cy-none hidden><?= e($C['none']) ?></p>
      </nav>
    </aside>

    <article class="cy-note" id="cy-note" data-cy-note aria-busy="false">
<?php if ($has): ?>
<?= cy_note_html($node, $md, $NODES, $LINKS, $C, $lang, $FR) ?>
<?php elseif ($noteId !== ''): ?>
      <header class="cy-note__head">
        <h1 class="cy-note__title" id="cy-title" tabindex="-1"><?= e($C['notfound']) ?></h1>
        <div class="cy-note__actions"><a class="cy-btn" href="<?= e(cy_url('', $lang)) ?>"><?= icon('arrow-left') ?><span><?= e($C['back']) ?></span></a></div>
      </header>
<?php else: ?>
      <header class="cy-note__head">
        <h1 class="cy-note__title cy-note__title--home" id="cy-title" tabindex="-1"><?= e($C['home_title']) ?></h1>
      </header>
      <div class="cy-md cy-home">
        <p><?= e(sprintf($C['home_p1'], $nOwasp, $nPatt)) ?></p>
        <p><?= e($C['home_p2']) ?></p>
        <dl class="cy-stats">
          <div><dt><?= e($C['stat_notes']) ?></dt><dd class="cy-num"><?= count($NODES) ?></dd></div>
          <div><dt><?= e($C['stat_links']) ?></dt><dd class="cy-num"><?= count($LINKS) ?></dd></div>
          <div><dt><?= e($C['stat_words']) ?></dt><dd class="cy-num"><?= e(number_format($totalWords, 0, ',', ' ')) ?></dd></div>
        </dl>
        <h2><?= e($C['home_start']) ?></h2>
        <ul class="cy-start">
          <?php foreach ($C['cats'] as $cat => $catName): ?>
            <?php $k = count(array_filter($NODES, static fn($n) => $n['category'] === $cat && $n['source'] !== 'hub')); ?>
            <li><a href="<?= e(cy_url('hub-' . $cat, $lang)) ?>" data-note="hub-<?= e($cat) ?>"><span><?= e($catName) ?></span><span class="cy-num"><?= $k ?></span><?= icon('arrow-right') ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
<?php endif; ?>
    </article>

    <aside class="cy-graph" id="cy-graph" aria-label="<?= e($C['graph']) ?>" data-cy-graph>
      <div class="cy-graph__bar">
        <h2><?= e($C['graph']) ?></h2>
        <div class="cy-graph__tools">
          <button type="button" class="cy-ib" data-cy-zoom="out" aria-label="<?= e($C['zoom_out']) ?>"><?= cy_icon('minus') ?></button>
          <button type="button" class="cy-ib" data-cy-zoom="in" aria-label="<?= e($C['zoom_in']) ?>"><?= cy_icon('plus') ?></button>
          <button type="button" class="cy-ib" data-cy-zoom="fit" aria-label="<?= e($C['fit']) ?>"><?= cy_icon('scan') ?></button>
          <button type="button" class="cy-ib cy-ib--expand" data-cy-expand aria-pressed="false"
                  data-label-open="<?= e($C['expand']) ?>" data-label-close="<?= e($C['close']) ?>" aria-label="<?= e($C['expand']) ?>"><?= cy_icon('maximize-2', 'when-small') ?><?= icon('x', 'when-wide') ?></button>
        </div>
      </div>
      <div class="cy-graph__stage" data-cy-stage data-lenis-prevent>
        <canvas aria-hidden="true" data-cy-canvas></canvas>
      </div>
      <p class="cy-sr"><?= e(sprintf($C['graph_alt'], count($NODES), count($LINKS))) ?></p>
      <div class="cy-graph__foot">
        <ul class="cy-legend" aria-hidden="true">
          <?php foreach ($C['legend'] as $k => $label): ?><li><i class="cy-dot cy-dot--<?= e($k) ?>"></i><?= e($label) ?></li><?php endforeach; ?>
        </ul>
        <p class="cy-graph__hint"><?= e($C['graph_hint']) ?></p>
      </div>
    </aside>
    <div class="cy-backdrop" data-cy-backdrop hidden></div>
  </div>

  <script type="application/json" id="cy-data" nonce="<?= e($CSP_NONCE) ?>"><?= json_encode([
      'nodes' => array_map(static fn($n) => ['id' => $n['id'], 'title' => $n['title'], 'source' => $n['source'], 'category' => $n['category']], array_values($NODES)),
      'links' => $LINKS,
      'langs' => array_keys(LANGS),
      'copyFail' => $C['copy_fail'],
      'copied'   => $C['copied'],
      'loading'  => $C['loading'],
  ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<?php endif; ?>
</main>
<script src="<?= e(asset('assets/js/cyber.js')) ?>" defer></script>
<?php
render_footer();
render_scripts();

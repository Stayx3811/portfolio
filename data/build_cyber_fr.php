<?php
/* =====================================================================
   Controle les traductions francaises des fiches OWASP et ecrit leur titre
   dans data/cyber/graph.json (cle title_fr). A lancer a la main :
       php data/build_cyber_fr.php
   build_cyber.php le lance aussi a la fin.
   ---------------------------------------------------------------------
   Une fiche traduite (data/cyber/fr/<id>.md) doit garder a l'identique :
   le nombre et le niveau des titres, les blocs de code, les adresses des
   liens et le nombre de lignes de tableau. Sinon le script sort en erreur
   et la fiche reste en anglais.
   ===================================================================== */

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

/** Ce qui doit etre identique entre l'original et la traduction. */
function fr_squelette(string $md): array
{
    $code = []; $prose = []; $fence = null; $buf = [];
    foreach (explode("\n", $md) as $l) {
        if ($fence !== null) {
            $buf[] = $l;
            if (preg_match('/^\s*' . $fence . '+\s*$/', $l)) { $code[] = implode("\n", $buf); $buf = []; $fence = null; }
        } elseif (preg_match('/^\s*(`{3,}+(?!.*`)|~{3})/', $l, $m)) { $fence = substr($m[1], 0, 3); $buf = [$l]; }
        else { $prose[] = $l; }
    }
    if ($buf) $code[] = implode("\n", $buf);
    $texte = implode("\n", $prose);
    preg_match_all('/^\s{0,3}(#{1,6})\s/m', $texte, $titres);
    preg_match_all('/\]\(((?:[^()]|\([^()]*\))*)\)/', $texte, $liens);
    preg_match_all('/(?<!`)(`+)(?!`)(.+?)(?<!`)\1(?!`)/', $texte, $inline);
    preg_match_all('/^\s*\|/m', $texte, $table);
    sort($liens[1]); sort($inline[2]);
    return ['blocs de code' => $code, 'titres' => $titres[1], 'liens' => $liens[1], 'code en ligne' => $inline[2], 'lignes de tableau' => count($table[0])];
}

$dir   = __DIR__ . '/cyber';
$index = json_decode((string)file_get_contents($dir . '/graph.json'), true);
$ko = 0; $ok = 0; $manque = [];
foreach ($index['nodes'] as &$n) {
    unset($n['title_fr']);
    if ($n['source'] !== 'owasp') continue;
    $f = $dir . '/fr/' . $n['id'] . '.md';
    if (!is_file($f)) { $manque[] = $n['id']; continue; }
    $fr = (string)file_get_contents($f);
    $en = (string)file_get_contents($dir . '/' . $n['id'] . '.md');
    $a = fr_squelette($en); $b = fr_squelette($fr);
    /* le pied de la traduction ajoute une ligne, sans titre ni code */
    $ecarts = array_keys(array_filter($a, static fn($v, $k) => $v !== $b[$k], ARRAY_FILTER_USE_BOTH));
    if (!preg_match('/^#\s+(.+)$/m', $fr, $t)) $ecarts[] = 'titre';
    if (strpos($fr, 'CC BY-SA 4.0') === false) $ecarts[] = 'licence';
    if ($ecarts) { $ko++; fwrite(STDERR, "FAIL {$n['id']} : " . implode(', ', $ecarts) . "\n"); continue; }
    $n['title_fr'] = trim($t[1]);
    $ok++;
}
unset($n);
file_put_contents($dir . '/graph.json', json_encode($index, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n");
printf("Traductions : %d conformes, %d en erreur, %d absentes%s\n", $ok, $ko, count($manque), $manque ? ' (' . implode(', ', $manque) . ')' : '');
if ($ko) exit(1);

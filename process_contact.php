<?php
/* =====================================================================
   Formulaire de contact du portfolio (partials/home.php).
   ---------------------------------------------------------------------
   Controles, dans l'ordre, avant tout envoi :
     1. methode POST, jeton CSRF de la session (bootstrap.php) ;
     2. champ piege « website » vide, delai minimal de 3 s ;
     3. limite : 3 messages par session et 5 par adresse IP sur 1 h ;
     4. Cloudflare Turnstile verifie cote serveur (cle secrete dans
        config.php, ignore par git, voir partials/settings.php) ;
     5. validation et nettoyage des champs, en-tetes sans CR/LF.
   Repond en JSON si le navigateur le demande (fetch), sinon redirige
   vers la page d'accueil avec ?sent=ok|err.
   ===================================================================== */

require __DIR__ . '/session_config.php';
require_once __DIR__ . '/partials/settings.php';
session_start();

header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

/* Six langues sur le site ; les messages de retour existent en francais et
   en anglais (anglais pour es, it, de, zh). $home renvoie a la bonne page. */
$langIn = (string)($_POST['lang'] ?? 'fr');
$homes  = ['fr' => 'classique.php', 'en' => 'en.php', 'es' => 'es.php', 'it' => 'it.php', 'de' => 'de.php', 'zh' => 'zh.php'];
if (!isset($homes[$langIn])) $langIn = 'fr';
$lang = $langIn === 'fr' ? 'fr' : 'en';
$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

$MSG = [
    'fr' => [
        'ok'      => 'Message envoyé. Je vous réponds dès que possible.',
        'expired' => 'La page a expiré. Rechargez-la puis renvoyez le message.',
        'fast'    => 'Envoi trop rapide. Patientez quelques secondes et réessayez.',
        'limit'   => 'Trop de messages envoyés. Réessayez dans une heure.',
        'captcha' => 'La vérification anti-robot a échoué. Réessayez.',
        'fields'  => 'Vérifiez le nom, l\'adresse e-mail et le message (10 caractères minimum).',
        'mail'    => 'L\'envoi a échoué. Réessayez dans quelques minutes, ou écrivez-moi sur LinkedIn.',
        'method'  => 'Méthode non autorisée.',
    ],
    'en' => [
        'ok'      => 'Message sent. I\'ll get back to you as soon as I can.',
        'expired' => 'This page has expired. Reload it and send your message again.',
        'fast'    => 'Sent too quickly. Wait a few seconds and try again.',
        'limit'   => 'Too many messages sent. Try again in an hour.',
        'captcha' => 'Bot verification failed. Please try again.',
        'fields'  => 'Check your name, email address and message (at least 10 characters).',
        'mail'    => 'Sending failed. Try again in a few minutes, or message me on LinkedIn.',
        'method'  => 'Method not allowed.',
    ],
];

function reply(bool $ok, string $key, int $code = 200): void
{
    global $MSG, $lang, $wantsJson;
    if ($wantsJson) {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $MSG[$lang][$key]], JSON_UNESCAPED_UNICODE);
    } else {
        global $homes, $langIn;
        $home = $homes[$langIn];
        header('Location: ' . $home . '?sent=' . ($ok ? 'ok' : 'err') . '#contact', true, 303);
    }
    exit;
}

/* ---------- 1. methode et CSRF ---------- */
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    reply(false, 'method', 405);
}
$csrf = (string)($_POST['csrf'] ?? '');
if (empty($_SESSION['contact_csrf']) || !hash_equals($_SESSION['contact_csrf'], $csrf)) {
    reply(false, 'expired', 403);
}

/* ---------- 2. piege et delai ---------- */
if (trim((string)($_POST['website'] ?? '')) !== '') {
    reply(true, 'ok');                      // un robot : on fait comme si tout allait bien
}
$shownAt = (int)($_SESSION['contact_form_ts'] ?? 0);
if ($shownAt === 0 || time() - $shownAt < 3) {
    reply(false, 'fast', 429);
}

/* ---------- 3. limite d'envois ---------- */
$now = time();
$_SESSION['contact_sent'] = array_values(array_filter($_SESSION['contact_sent'] ?? [], fn($t) => $t > $now - 3600));
if (count($_SESSION['contact_sent']) >= 3) {
    reply(false, 'limit', 429);
}
$ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
$ipKey = hash('sha256', $ip . '|portfolio-contact');     // on ne stocke pas l'adresse en clair
$rlFile = __DIR__ . '/cache_contact_rl.json';
$rl = [];
$fh = @fopen($rlFile, 'c+');
if ($fh && flock($fh, LOCK_EX)) {
    $rl = json_decode(stream_get_contents($fh) ?: '[]', true) ?: [];
    foreach ($rl as $k => $list) {
        $rl[$k] = array_values(array_filter((array)$list, fn($t) => $t > $now - 3600));
        if (!$rl[$k]) unset($rl[$k]);
    }
    if (count($rl[$ipKey] ?? []) >= 5) {
        flock($fh, LOCK_UN); fclose($fh);
        reply(false, 'limit', 429);
    }
    flock($fh, LOCK_UN);
}

/* ---------- 4. Turnstile ---------- */
$isLocal = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true);
$cfg = site_settings();
$secret = (string)$cfg['secret_key'];
$isTestKey = (bool)preg_match('/^[123]x0{10}/', $secret);
if ($secret === '' || ($isTestKey && !$isLocal)) {
    reply(false, 'captcha', 503);
}
$token = (string)($_POST['cf-turnstile-response'] ?? '');
if ($token === '' || strlen($token) > 2048) {
    reply(false, 'captcha', 400);
}
$payload = http_build_query([
    'secret'          => $secret,
    'response'        => $token,
    'remoteip'        => $ip,
    'idempotency_key' => bin2hex(random_bytes(16)),
]);
$verify = false;
if (function_exists('curl_init')) {
    $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
    curl_setopt_array($ch, [
        CURLOPT_POST => true, CURLOPT_POSTFIELDS => $payload, CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 8, CURLOPT_CONNECTTIMEOUT => 4,
        CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
    ]);
    $verify = curl_exec($ch);
    curl_close($ch);
} else {
    $verify = @file_get_contents('https://challenges.cloudflare.com/turnstile/v0/siteverify', false, stream_context_create([
        'http' => ['method' => 'POST', 'header' => "Content-Type: application/x-www-form-urlencoded\r\n", 'content' => $payload, 'timeout' => 8],
    ]));
}
$res = is_string($verify) ? json_decode($verify, true) : null;
$okHosts = [$cfg['domain'], 'www.' . $cfg['domain']];
if (!is_array($res) || empty($res['success'])
    || (!$isLocal && isset($res['hostname']) && !in_array($res['hostname'], $okHosts, true))) {
    reply(false, 'captcha', 400);
}

/* ---------- 5. champs ---------- */
$clean   = fn(string $s): string => trim(preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $s) ?? '');
$name    = mb_substr($clean(strip_tags((string)($_POST['name'] ?? ''))), 0, 80);
$email   = trim((string)($_POST['email'] ?? ''));
$message = trim(str_replace("\r\n", "\n", (string)($_POST['message'] ?? '')));
$topics  = ['emploi' => 'Alternance ou emploi', 'etudes' => 'Poursuite d\'études', 'site' => 'Site vitrine', 'autre' => 'Autre'];
$topic   = $topics[$_POST['topic'] ?? ''] ?? 'Autre';

if ($name === '' || mb_strlen($message) < 10 || mb_strlen($message) > 4000
    || strlen($email) > 160 || !filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $email)) {
    reply(false, 'fields', 422);
}

/* ---------- envoi ---------- */
// Envoi direct a la boite personnelle (config.php, ignore par git),
// pour eviter les redirections IONOS
$recipient = (string)$cfg['recipient'];
$from      = (string)$cfg['mail_from'] ?: $recipient;   // sans mail_from, la boite s'ecrit a elle-meme
if (!filter_var($recipient, FILTER_VALIDATE_EMAIL) || !filter_var($from, FILTER_VALIDATE_EMAIL)) {
    reply(false, 'mail', 503);
}
$subject = mb_encode_mimeheader('Portfolio · ' . $topic . ' · ' . $name, 'UTF-8', 'B', "\r\n");
$content = "Nom : $name\nE-mail : $email\nSujet : $topic\nLangue : $langIn\n\n$message\n";
$headers = [
    'From'         => 'Portfolio Yanis <' . $from . '>',
    'Reply-To'     => $email,
    'MIME-Version' => '1.0',
    'Content-Type' => 'text/plain; charset=utf-8',
    'Content-Transfer-Encoding' => '8bit',
];

// Le parametre -f sans espace est indispensable chez IONOS
// @ : un avertissement de mail() ne doit pas casser la reponse JSON
if (!@mail($recipient, $subject, $content, $headers, '-f' . $from)) {
    reply(false, 'mail', 502);
}

$_SESSION['contact_sent'][] = $now;
if ($fh && flock($fh, LOCK_EX)) {
    $rl[$ipKey][] = $now;
    ftruncate($fh, 0); rewind($fh);
    fwrite($fh, json_encode($rl));
    flock($fh, LOCK_UN);
}
if ($fh) fclose($fh);
$_SESSION['contact_csrf'] = bin2hex(random_bytes(32));   // un jeton par message
reply(true, 'ok');

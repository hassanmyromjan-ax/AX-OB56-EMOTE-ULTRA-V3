<?php
// AX EMOTE SERVER — PHP proxy (login/settings/tasks এর জন্য)
// Browser -> এই PHP -> Python backend (main.py)। Cookie এই domain-এ রেখে দেওয়া হয়,
// X-Forwarded-For দিয়ে আসল visitor IP পাঠানো হয় (একই Key / একই user চেনার জন্য)।
require __DIR__ . '/config.php';
$base = rtrim($AX_API_BASE, '/');

$allowed = [
    '/api/key/login'  => 'POST',
    '/api/key/logout' => 'POST',
    '/api/key/me'     => 'GET',
    '/api/key/fetch'  => 'GET',
    '/api/settings'   => 'GET',
    '/api/tasks'      => 'GET',
];
$p = isset($_GET['p']) ? (string)$_GET['p'] : '';
if (!isset($allowed[$p])) {
    http_response_code(404);
    header('Content-Type: application/json');
    echo '{"ok":false,"error":"not allowed"}';
    exit;
}
$method = $allowed[$p];
// query string (p বাদে)
$q = $_GET; unset($q['p']);
$url = $base . $p . ($q ? '?' . http_build_query($q) : '');

$body = '';
if ($method === 'POST') { $body = file_get_contents('php://input'); }

$ip = $_SERVER['REMOTE_ADDR'] ?? '';
if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) { $ip2 = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]; if ($ip2) $ip = trim($ip2); }

$ch = curl_init($url);
$headers = ['Accept: application/json', 'X-Forwarded-For: ' . $ip];
if (!empty($_SERVER['HTTP_USER_AGENT'])) $headers[] = 'User-Agent: ' . $_SERVER['HTTP_USER_AGENT'];
if ($method === 'POST') {
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $body !== false ? $body : '');
    $ct = $_SERVER['CONTENT_TYPE'] ?? 'application/json';
    $headers[] = 'Content-Type: ' . $ct;
}
if (!empty($_SERVER['HTTP_COOKIE'])) $headers[] = 'Cookie: ' . $_SERVER['HTTP_COOKIE'];
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HEADER => true,
    CURLOPT_TIMEOUT => 15,
    CURLOPT_HTTPHEADER => $headers,
    CURLOPT_FOLLOWLOCATION => false,
]);
$raw = curl_exec($ch);
if ($raw === false) {
    http_response_code(502);
    header('Content-Type: application/json');
    echo json_encode(['ok' => false, 'error' => 'Backend-এ সংযোগ করা যায়নি: ' . curl_error($ch)]);
    exit;
}
$status = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
$hsize  = (int)curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$head   = substr($raw, 0, $hsize);
$rbody  = substr($raw, $hsize);

http_response_code($status > 0 ? $status : 200);
foreach (explode("\r\n", $head) as $line) {
    if (stripos($line, 'Set-Cookie:') === 0) {
        // backend domain-এর cookie এই PHP domain-এর জন্য usable করা
        $line = preg_replace('/;\s*Domain=[^;]+/i', '', $line);
        header($line, false);
    } elseif (stripos($line, 'Content-Type:') === 0) {
        header($line, false);
    }
}
header('Cache-Control: no-store');
echo $rbody;

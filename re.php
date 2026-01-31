<?php
// =======================
// TELEGRAM DATA (READY)
// =======================
$bot_token = "8418031086:AAEvQYjfOlYgTykqquUWCAf_YXV-Sv11q4s";
$chat_id   = "650214985";

// =======================
// REDIRECT TARGET
// =======================
$target_url = "https://domain.com";

// =======================
// BLOCK BOTS & SCANNERS
// =======================
$user_agent = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');

$blocked = [
    'bot','crawl','spider','scanner',
    'curl','wget','python','java',
    'node','httpclient'
];

foreach ($blocked as $b) {
    if (strpos($user_agent, $b) !== false) {
        header("Location: $target_url");
        exit;
    }
}

// =======================
// GET VISITOR IP
// =======================
$ip   = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
$time = date("Y-m-d H:i:s");

// =======================
// IP LOOKUP LINK
// =======================
$lookup = "https://whatismyipaddress.com/ip/$ip";

// =======================
// TELEGRAM MESSAGE
// =======================
$message  = "✅ Human Visit Detected\n";
$message .= "🌍 IP: $ip\n";
$message .= "🕒 Time: $time\n";
$message .= "🔎 IP Scan:\n$lookup";

// =======================
// SEND TO TELEGRAM
// =======================
@file_get_contents(
    "https://api.telegram.org/bot$bot_token/sendMessage?chat_id=$chat_id&text=" . urlencode($message)
);

// =======================
// REDIRECT
// =======================
header("Location: $target_url");
exit;
?>

<?php
// Test v1 endpoint and gemini-pro model
$config = parse_ini_file(__DIR__ . '/api/config/app.ini', true);
$key = trim($config['ai']['gemini_api_key'] ?? '', '"');

$tests = [
    'v1/gemini-pro' => "https://generativelanguage.googleapis.com/v1/models/gemini-pro:generateContent?key=" . $key,
    'v1beta/gemini-1.5-flash-latest' => "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash-latest:generateContent?key=" . $key,
    'v1beta/gemini-2.0-flash (wait 20s)' => "WAIT",
];

foreach ($tests as $label => $url) {
    if ($url === "WAIT") {
        echo "<b>Waiting 20 seconds for quota reset...</b><br>";
        sleep(20);
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . $key;
    }

    $payload = json_encode(['contents' => [['parts' => [['text' => 'Say hi']]]]]);
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    echo "<b>$label</b> => HTTP $code<br>";
    if ($code === 200) {
        $data = json_decode($resp, true);
        $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
        echo "<small style='color:green'>SUCCESS: $text</small><br>";
    } else {
        $err = json_decode($resp, true);
        $msg = $err['error']['message'] ?? 'Unknown';
        echo "<small style='color:red'>" . substr($msg, 0, 200) . "</small><br>";
    }
    echo "<hr>";
}

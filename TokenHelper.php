<?php
$config = require __DIR__ . "/config.php";
function getAccessToken() {
    global $config;
    $tokenFile = $config['token_file'];

    function log_txt($api_name, $request, $response, $http_code = 0) {
        $log = date('Y-m-d H:i:s') . " | $api_name\n";
        $log .= "Request: " . (is_array($request) ? json_encode($request) : $request) . "\n";
        $log .= "Response: " . (is_array($response) ? json_encode($response) : $response) . "\n";
        if ($http_code) $log .= "HTTP Code: $http_code\n";
        $log .= "-----------------------------\n";
        file_put_contents('logs.txt', $log, FILE_APPEND);
    }

    // ==== 1. Check if token.json exists ====
    if (file_exists($tokenFile)) {
        $data = json_decode(file_get_contents($tokenFile), true);

        if (!empty($data['access_token']) && !empty($data['generated_at'])) {
            $generatedAt = strtotime($data['generated_at']);
            $expiryTime = $generatedAt + 3600; // 1 hour validity
            if (time() < $expiryTime) {
                return $data['access_token'];
            }
        }
    }

    // ==== 2. Token expired or not found → Generate new ====
    $apiUrl = $config['login_url'];
    $username = $config['username'];
    $password = $config['password'];
    $headers = [
        "Content-Type: application/json",
        "x-api-key: " . $config['x_api_key']
    ];
    $body = json_encode([
        "client_id" => $config['client_id']
    ]);

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");

    $response = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    log_txt('rugift_token', [
        'url' => $apiUrl,
        'headers' => $headers,
        'body' => $body,
        'auth' => "$username:$password"
    ], $response, $httpcode);

    $result = json_decode($response, true);

    if ($httpcode == 200 && isset($result['data']['access_token'])) {
        $token = $result['data']['access_token'];
        $tokenData = [
            "access_token" => $token,
            "generated_at" => date("Y-m-d H:i:s")
        ];
        file_put_contents($tokenFile, json_encode($tokenData, JSON_PRETTY_PRINT));
        return $token;
    } else {
        die("❌ Token Generation Failed: " . $response);
    }
}

// ==== Example usage ====
//$token = getAccessToken();
//echo "✅ Current Token: " . $token;






<?php
ob_start();
require_once __DIR__ . '/env.php';

date_default_timezone_set(env_value('APP_TIMEZONE', 'Asia/Kolkata'));
header("Content-Type: application/json");

include "connection.php";
include "ajax.php";

function log_api_txt($api_name, $request, $response, $http_code = 0, $error = '') {
    $log = date('Y-m-d H:i:s') . " | $api_name\n";
    $log .= "Request: " . (is_array($request) ? json_encode($request) : $request) . "\n";
    $log .= "Response: " . (is_array($response) ? json_encode($response) : $response) . "\n";
    if ($http_code) $log .= "HTTP Code: $http_code\n";
    if ($error) $log .= "Error: $error\n";
    $log .= "-----------------------------\n";
    file_put_contents('api_logs.txt', $log, FILE_APPEND);
}
// ==== 1. Input validate ====
if (!isset($_GET['order_id'])) {
    echo json_encode(["status" => "error", "message" => "order_id missing"]);
    exit;
}
$orderId = $_GET['order_id'];
$date_time = date('Y-m-d H:i:s');

// ==== 2. Verify payment from Cashfree ====
$url = rtrim(env_value('CASHFREE_BASE_URL', 'https://api.cashfree.com/pg'), '/') . "/orders/" . urlencode($orderId);
$cashfreeClientId = env_value('CASHFREE_CLIENT_ID');
$cashfreeClientSecret = env_value('CASHFREE_CLIENT_SECRET');
$headers = [
    "x-client-id: $cashfreeClientId",
    "x-client-secret: $cashfreeClientSecret",
    "x-api-version: " . env_value('CASHFREE_API_VERSION', '2022-09-01')
];


$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

$final_status = "failed";
if (!empty($result['order_status']) && strtoupper($result['order_status']) === "PAID") {
    $final_status = "success";
} elseif (!empty($result['order_status']) && in_array(strtoupper($result['order_status']), ["ACTIVE", "CREATED"])) {
    $final_status = "pending";
}

// ==== 3. Update DB logs ====
mysqli_query($conn, "
    UPDATE payment_logs 
    SET status = '$final_status', response_data = '".mysqli_real_escape_string($conn, json_encode($result))."', updated_at = '$date_time'
    WHERE order_id = '$orderId'
");

mysqli_query($conn, "
    UPDATE orders 
    SET payment_status = '$final_status'
    WHERE order_id = '$orderId'
");

// ==== 4. If payment success → Call Rugift API ====
$rugiftResponses = [];
if ($final_status === "success") {
    // Read Rugift token
    $tokenData   = json_decode(file_get_contents("token.json"), true);
    $accessToken = $tokenData['access_token'] ?? '';

    $email = $_SESSION['user_email'] ?? '';
    $name  = '';
    $phone = '';

    if (!empty($email)) {
        $res = mysqli_query($conn, "SELECT * FROM users WHERE email='" . mysqli_real_escape_string($conn, $email) . "' LIMIT 1");
        if ($res && mysqli_num_rows($res) > 0) {
            $user  = mysqli_fetch_assoc($res);
            $name  = $user['name'] ?? '';
            $phone = $user['phone'] ?? '';
        }
    }

    // Fetch cart items linked to this order
    $cartQuery = mysqli_query($conn, "SELECT * FROM order_giftcards WHERE order_id='$orderId'");
    while ($item = mysqli_fetch_assoc($cartQuery)) {
        $brand_code = $item['brand_code'];
        $quantity   = (int)$item['quantity'];
        $value      = (float)$item['card_value'];

        $postData = [
            "order_id"   => $orderId,
            "client_id"  => env_value('RUGIFT_ORDER_CLIENT_ID'),
            "sku_code"   => $brand_code,
            "no_of_card" => "$quantity",
            "amount"     => "$value",
            "receiptNo"  => "GIFT" . mt_rand(10000, 99999),
            "reqId"      => "G" . mt_rand(10000000, 99999999),
            "firstname"  => $name,
            "lastname"   => "k",
            "email"      => $email,
            "mobile_no"  => $phone,
            "address"    => "Golf City",
            "city"       => "gurgaon",
            "state"      => "haryana",
            "country"    => "IN",
            "pincode"    => "110002",
            "curr"       => "356"
        ];

        // Debugging -> logs only
        log_api_txt('rugift_get_evc', $postData, '', '', '');

        $ch = curl_init("https://uat.api.rugift.in/api/v1/rg/get_evc");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // for debug only
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); // for debug only
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer $accessToken"
        ]);

        $rugiftResponse = curl_exec($ch);
        $httpCode       = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error          = curl_error($ch);
        curl_close($ch);

        // Log request + response
        log_api_txt('rugift_get_evc', $postData, $rugiftResponse, $httpCode, $error);

        $rugiftArr = json_decode($rugiftResponse, true);

        // Step 6: Handle output
     if (isset($rugiftArr['data'])) {
              // Step 3: Convert HEX key and IV from your encryption system
            $key_hex = 'f71ef9377fd111f99357abc549a677938662757245ab584cc7026c77cea68c35'; // 32 bytes
            $iv_hex  = 'c7dec90b333b370c0f4253592697165f'; // 12 bytes

            $key = hex2bin($key_hex); // 32 bytes
            $iv  = hex2bin($iv_hex);  // 16 bytes (after fix)

            
$encrypted_b64 = $rugiftArr['data'];
$ciphertext = base64_decode($encrypted_b64);

// If using GCM, last 16 bytes = auth tag
$tag = substr($ciphertext, -16);
$cipher_raw = substr($ciphertext, 0, -16);

$plaintext = openssl_decrypt(
    $cipher_raw,
    'aes-256-gcm',
    $key,
    OPENSSL_RAW_DATA,
    $iv,
    $tag
);

            //$finalData = json_decode($plaintext, true);

if ($plaintext === false) {
    echo "❌ Decryption failed. Check key, IV, or data.";
    exit;
}

$brands = json_decode($plaintext, true);
if (!is_array($brands)) {
    echo "<br>❌ Decoded data is not an array.";
    exit;
}

   
            file_put_contents('rugift_decoded.txt', $ciphertext . "\n", FILE_APPEND);
            file_put_contents('rugift_plaintext.txt', $plaintext . "\n", FILE_APPEND);
            file_put_contents('rugift_json.txt', json_encode($brands) . "\n", FILE_APPEND);

    if (isset($brands['data']['brand_details'])) {
    $rugift_order_id  = $brands['order_id'] ?? '';
    $request_ref_no   = $brands['request_ref_no'] ?? '';

    foreach ($brands['data']['brand_details'] as $brand) {
        foreach ($brand['items'] as $item) {
            $code    = $item['getCardNo'] ?? '';
            $pin     = $item['getCardPin'] ?? '';
            $expiry  = $item['getExpiryDate'] ?? '';
            $status  = $item['getCardStatus'] ?? '';
            $balance = $item['balanceTotal'] ?? '';
            $receipt = $item['receiptNo'] ?? '';

            mysqli_query($conn, "INSERT INTO card_codes 
                (order_id, brand_code, card_code, card_pin, expiry, status, balance, rugift_order_id, request_ref_no, receipt_no, created_at)
                VALUES (
                    '$orderId',
                    '$brand_code',
                    '".mysqli_real_escape_string($conn, $code)."',
                    '".mysqli_real_escape_string($conn, $pin)."',
                    '$expiry',
                    '$status',
                    '$balance',
                    '".mysqli_real_escape_string($conn, $rugift_order_id)."',
                    '".mysqli_real_escape_string($conn, $request_ref_no)."',
                    '".mysqli_real_escape_string($conn, $receipt)."',
                    '$date_time'
                )");
        }
    }

    $rugiftResponses[] = [
        "status"        => "success",
        "sku_code"      => $brand_code,
        "rugift_order"  => $rugift_order_id,
        "request_ref"   => $request_ref_no,
        "brandDetails"  => $brands['data']['brand_details']
    ];
} else {
    $rugiftResponses[] = [
        "status"  => "error",
        "message" => "Failed to decode Rugift data",
        "raw"     => $plaintext
    ];
}
        } else {
            $rugiftResponses[] = [
                "status"  => "error",
                "message" => "Invalid Rugift response",
                "raw"     => $rugiftResponse
            ];
        }
    }
}

// ==== 5. Final JSON response ====
header('Content-Type: application/json');
echo json_encode([
    "status"            => $final_status,
    "order_id"          => $orderId,
    "cashfree_response" => $result,
    "rugift_responses"  => $rugiftResponses
]);

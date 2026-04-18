<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ob_start();
require_once __DIR__ . '/env.php';

date_default_timezone_set(env_value('APP_TIMEZONE', 'Asia/Kolkata'));
header("Content-Type: application/json");

include "connection.php";
include "ajax.php";

// ==== 1. Session check ====
if (!isset($_SESSION['user_email']) || !isset($_SESSION['add_to_cart'])) {
    echo json_encode(["status" => "error", "message" => "Session expired"]);
    exit;
}

// ==== 2. Cashfree Sandbox Credentials ====
$app_id = env_value('CASHFREE_CLIENT_ID');
$secret_key = env_value('CASHFREE_CLIENT_SECRET');
$cashfree_order_url = rtrim(env_value('CASHFREE_BASE_URL', 'https://api.cashfree.com/pg'), '/') . '/orders';

// ==== 3. User/cart details ====
$cart   = $_SESSION['add_to_cart'];
$email  = $_SESSION['user_email'];
$user_id = $_SESSION['user_id'];

$user_data = fetch_data('users', '*', "email='$email'");
if (empty($user_data['data'][0])) {
    echo json_encode(["status" => "error", "message" => "User data not found"]);
    exit;
}
$user  = $user_data['data'][0];
$name  = $user['name'] ?? '';
$phone = $user['phone'] ?? '';

$order_id     = "GC_" . substr(time(), -4) . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
$total_amount = 0;
$date_time    = date('Y-m-d H:i:s');
$year         = date('Y');

// ==== 4. Calculate total ====
foreach ($cart as $item) {
    $price    = (float) ($item['product_price'] ?? 0);
    $quantity = (int)   ($item['quantity'] ?? 1);
    $final    = (float) ($item['final_amount'] ?? ($price * $quantity));
    $total_amount += $final;
}
$total_amount = round($total_amount, 2);

// ==== 5. Insert into orders ====
$order_query = "INSERT INTO orders (user_id, order_id, total_amount, payment_status, created_at, year) 
                VALUES ('$user_id', '$order_id', '$total_amount', 'pending', '$date_time', '$year')";
if (!mysqli_query($conn, $order_query)) {
    echo json_encode(["status" => "error", "message" => "Failed to create order"]);
    exit;
}

// ==== 6. Insert cart items into order_giftcards ====
foreach ($cart as $item) {
    $brand_code = $conn->real_escape_string($item['product_id'] ?? '');
    $card_name  = $conn->real_escape_string($item['category'] ?? '');
    $quantity   = (int) ($item['quantity'] ?? 1);
    $discount   = (float) ($item['discount'] ?? 0);
    $value      = (float) ($item['product_price'] ?? 0);

    $gc_query = "INSERT INTO order_giftcards 
                 (order_id, brand_code, card_name, quantity, discount, card_value, status, issued_at) 
                 VALUES ('$order_id', '$brand_code', '$card_name', '$quantity', '$discount', '$value', 'active', '$date_time')";
    mysqli_query($conn, $gc_query);
}

// ==== 7. Prepare Cashfree payload ====
$payload = [
    "order_id" => $order_id,
    "order_amount" => $total_amount,
    "order_currency" => "INR",
    "customer_details" => [
        "customer_id" => $user_id,
        "customer_email" => $email,
        "customer_phone" => $phone,
        "customer_name" => $name
    ],
    "order_meta" => [
        "return_url" => "https://gifftcard.com/pay_response.php?order_id={$order_id}"
    ]
];

// ==== 8. Call Cashfree API ====
$ch = curl_init($cashfree_order_url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "x-api-version: 2022-09-01",
        "x-client-id: $app_id",
        "x-client-secret: $secret_key"
    ],
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_TIMEOUT => 30
]);

$response = curl_exec($ch);
if (curl_errno($ch)) {
    $err = curl_error($ch);
    curl_close($ch);
    echo json_encode(["status" => "error", "message" => $err]);
    exit;
}
curl_close($ch);

$data = json_decode($response, true);

// ==== 9. Insert into payment_logs ====
$payment_session_id = $data['payment_session_id'] ?? '';
$status = !empty($payment_session_id) ? 'pending' : 'error';

$log_query = "INSERT INTO payment_logs (order_id, payment_session_id, request_payload, response_data, status, created_at, updated_at) 
              VALUES (
                  '$order_id',
                  '" . mysqli_real_escape_string($conn, $payment_session_id) . "',
                  '" . mysqli_real_escape_string($conn, json_encode($payload)) . "',
                  '" . mysqli_real_escape_string($conn, json_encode($data)) . "',
                  '$status',
                  '$date_time',
                  '$date_time'
              )";
mysqli_query($conn, $log_query);

// ==== 10. Save session ID in JSON (debugging only) ====
if (!empty($payment_session_id)) {
    file_put_contents("cashfree_session.json", json_encode([
        "payment_session_id" => $payment_session_id
    ]));
}

// ==== 11. Final Response ====
if (!empty($payment_session_id)) {
    echo json_encode([
        "status" => "success",
        "payment_session_id" => $payment_session_id,
        "order_id" => $order_id
    ]);
    exit;
} else {
    echo json_encode([
        "status" => "error",
        "message" => $data['message'] ?? "Failed to create order",
        "raw" => $data
    ]);
    exit;
}

<?php
require_once __DIR__ . '/env.php';

// Use the order_id passed in return_url
$order_id = $_GET['order_id'] ?? '';
$client_id = env_value('CASHFREE_TEST_CLIENT_ID');
$client_secret = env_value('CASHFREE_TEST_CLIENT_SECRET');
$token = getCashfreeToken($client_id, $client_secret);
$baseUrl = rtrim(env_value('CASHFREE_SANDBOX_BASE_URL', 'https://sandbox.cashfree.com/pg'), '/');

$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => "$baseUrl/orders/$order_id",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json',
        'x-api-version: ' . env_value('CASHFREE_API_VERSION', '2022-09-01'),
        "Authorization: Bearer $token"
    )
));

$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);

if (($data['order_status'] ?? '') === 'PAID') {
    // ✅ Order is successful
    echo "✅ Payment successful for Order ID: $order_id";
    // Update DB, clear cart, etc.
} else {
    echo "❌ Payment failed or pending for Order ID: $order_id";
}

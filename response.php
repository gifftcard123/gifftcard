<?php
require_once __DIR__ . '/env.php';

if (isset($_GET['order_id'])) {
    $orderId = $_GET['order_id'];

    // Fetch order status from API
    $url = rtrim(env_value('CASHFREE_BASE_URL', 'https://api.cashfree.com/pg'), '/') . "/orders/{$orderId}";

    $headers = [
        'Content-Type: application/json',
        'x-api-version: ' . env_value('CASHFREE_API_VERSION', '2022-09-01'),
        'x-client-id: ' . env_value('CASHFREE_CLIENT_ID'),
        'x-client-secret: ' . env_value('CASHFREE_CLIENT_SECRET')
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $response = curl_exec($ch);

    $result = json_decode($response, true);

    if (($result['order_status'] ?? '') === 'PAID') {
        echo '✅ Payment Successful! Order ID: ' . $orderId;
    } else {
        echo '❌ Payment Failed or Pending.';
    }
} else {
    echo 'Invalid response!';
}
?>

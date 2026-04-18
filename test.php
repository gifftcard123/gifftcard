<?php

<?php
require_once __DIR__ . '/env.php';

// Sandbox Credentials
$appId = env_value('CASHFREE_TEST_CLIENT_ID');
$secretKey = env_value('CASHFREE_TEST_CLIENT_SECRET');
$isProduction = false; // true for live

$baseUrl = $isProduction ? env_value('CASHFREE_BASE_URL', 'https://api.cashfree.com/pg') : env_value('CASHFREE_SANDBOX_BASE_URL', 'https://sandbox.cashfree.com/pg');

// Create Order Data
$orderId = 'Order' . time();
$orderAmount = 100.00;
$orderCurrency = 'INR';
$customerEmail = 'test@example.com';
$customerPhone = '9876543210';
$customerName = 'Test User';

$data = [
  'order_id' => $orderId,
  'order_amount' => $orderAmount,
  'order_currency' => $orderCurrency,
  'customer_details' => [
    'customer_id' => 'cust123',
    'customer_email' => $customerEmail,
    'customer_phone' => $customerPhone,
    'customer_name' => $customerName,
  ],
  'order_meta' => [
    'return_url' => "http://localhost/giftcard/response.php?order_id={$orderId}"
  ]
];

// Generate Authorization Header
$headers = [
  'Content-Type: application/json',
  'x-api-version: ' . env_value('CASHFREE_API_VERSION', '2022-09-01'),
  "x-client-id: $appId",
  "x-client-secret: $secretKey"
];

// Initialize cURL
$ch = curl_init("$baseUrl/orders");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
$response = curl_exec($ch);
curl_close($ch);

// Decode Response
$responseData = json_decode($response, true);

// Redirect to Payment Page
if (isset($responseData['payment_link'])) {
  header('Location: ' . $responseData['payment_link']);
  exit;
} else {
  echo 'Error creating order: ';
  print_r($responseData);
}
?>


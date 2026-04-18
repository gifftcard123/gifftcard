<?php

require_once __DIR__ . '/env.php';

$orderId = env_value('RUGIFT_SAMPLE_ORDER_ID', 'OID22000dgfgn110146');
$clientId = env_value('RUGIFT_ORDER_CLIENT_ID');
$accessToken = env_value('RUGIFT_ACCESS_TOKEN');

echo "Rugift manual request template\n";
echo "Order ID: {$orderId}\n";
echo "Client ID loaded from env: " . ($clientId !== '' ? 'yes' : 'no') . "\n";
echo "Access token loaded from env: " . ($accessToken !== '' ? 'yes' : 'no') . "\n";

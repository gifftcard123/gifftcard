<?php
require_once __DIR__ . '/env.php';

return [
	'prod_client_id' => env_value('CASHFREE_CLIENT_ID'),
	'prod_client_secret' => env_value('CASHFREE_CLIENT_SECRET'),
	'test_client_id' => env_value('CASHFREE_TEST_CLIENT_ID'),
	'test_client_secret' => env_value('CASHFREE_TEST_CLIENT_SECRET'),
	'base_url' => env_value('CASHFREE_BASE_URL', 'https://api.cashfree.com/pg'),
	'sandbox_base_url' => env_value('CASHFREE_SANDBOX_BASE_URL', 'https://sandbox.cashfree.com/pg'),
	'api_version' => env_value('CASHFREE_API_VERSION', '2022-09-01'),
];

 

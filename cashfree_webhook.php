<?php
include "connection.php"; // DB connection

date_default_timezone_set("Asia/Kolkata");
header("Content-Type: application/json");

// 1. Raw input JSON le lo
$rawData = file_get_contents('php://input');
$data = json_decode($rawData, true);

// 2. Webhook secret key (Cashfree dashboard se lo)
$webhook_secret = "YOUR_WEBHOOK_SECRET_KEY"; // e.g., cf_webhook_secret_key

// 3. Signature verification
$provided_signature = $_SERVER['HTTP_X_WEBHOOK_SIGNATURE'] ?? '';
$calculated_signature = base64_encode(hash_hmac('sha256', $rawData, $webhook_secret, true));

if ($provided_signature !== $calculated_signature) {
    // Signature mismatch => suspicious request
    http_response_code(403);
    echo json_encode(["status" => "error", "message" => "Invalid signature"]);
    exit;
}

// 4. Extract required data
$order_id = $data['order_id'] ?? '';
$payment_status = strtoupper($data['order_status'] ?? 'FAILED'); // SUCCESS / FAILED / CANCELLED / REFUNDED
$payment_reference = $data['cf_payment_id'] ?? ''; // Cashfree payment ID
$date_time = date('Y-m-d H:i:s');

// 5. Update orders table
if (!empty($order_id)) {
    $updateQuery = "UPDATE orders 
                    SET payment_status = '$payment_status', 
                        payment_reference = '$payment_reference', 
                        updated_at = '$date_time'
                    WHERE order_id = '$order_id'";
    mysqli_query($conn, $updateQuery);
}

// 6. Insert into payment_logs
$logQuery = "INSERT INTO payment_logs (order_id, request_payload, response_data, status, created_at) 
             VALUES (
                 '$order_id',
                 '',
                 '" . mysqli_real_escape_string($conn, json_encode($data)) . "',
                 '$payment_status',
                 '$date_time'
             )";
mysqli_query($conn, $logQuery);

// 7. Respond back to Cashfree
http_response_code(200);
echo json_encode(["status" => "ok"]);

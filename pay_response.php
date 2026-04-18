<?php
ob_start();
require_once __DIR__ . '/env.php';

date_default_timezone_set(env_value('APP_TIMEZONE', 'Asia/Kolkata'));
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "connection.php";
include "ajax.php";

function log_api_txt($api_name, $request, $response, $http_code = 0, $error = '', $decrypted = '') {
    $log = date('Y-m-d H:i:s') . " | $api_name\n";
    $log .= "Request: " . (is_array($request) ? json_encode($request) : $request) . "\n";
    $log .= "Encrypted Response: " . (is_array($response) ? json_encode($response) : $response) . "\n";
    if ($decrypted) {
        $log .= "Decrypted Response: " . (is_array($decrypted) ? json_encode($decrypted) : $decrypted) . "\n";
    }
    if ($http_code) $log .= "HTTP Code: $http_code\n";
    if ($error) $log .= "Error: $error\n";
    $log .= "-----------------------------\n";
    file_put_contents('api_logs.txt', $log, FILE_APPEND);
}

// ==== 1. Input validate ====
if (!isset($_GET['order_id'])) {
    die("order_id missing");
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

        log_api_txt('rugift_get_evc', $postData, '', '', '', '');

        $ch = curl_init("https://api.business.rugift.in/api/v1/rg/get_evc");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer $accessToken"
        ]);

        $rugiftResponse = curl_exec($ch);
        $httpCode       = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error          = curl_error($ch);
        curl_close($ch);

        log_api_txt('rugift_get_evc', $postData, $rugiftResponse, $httpCode, $error, '');

        $rugiftArr = json_decode($rugiftResponse, true);

        // --- Decrypt or use plain data ---
        $brands = [];
        if (isset($rugiftArr['data']) && is_string($rugiftArr['data'])) {
            // Decrypt
            $encrypted_b64 = $rugiftArr['data'];
            $key_hex = env_value('RUGIFT_ENCRYPTION_KEY');
            $iv_hex  = env_value('RUGIFT_ENCRYPTION_IV');

            $key = hex2bin($key_hex);
            $iv  = hex2bin($iv_hex);

            $combined   = base64_decode($encrypted_b64);
            $tag        = substr($combined, -16); // last 16 bytes
            $cipher_raw = substr($combined, 0, -16);

            $plaintext = openssl_decrypt(
                $cipher_raw,
                'aes-256-gcm',
                $key,
                OPENSSL_RAW_DATA,
                $iv,
                $tag
            );

            log_api_txt('rugift_get_evc', $postData, $rugiftResponse, $httpCode, $error, $plaintext);

            $brands = json_decode($plaintext, true);
        } elseif (isset($rugiftArr['data']) && is_array($rugiftArr['data'])) {
            // Already decrypted
            $brands = $rugiftArr;
        }

        // --- Insert card codes if present ---
        $brandDetails = [];
        if (isset($brands['data']['brand_details'])) {
            $brandDetails = $brands['data']['brand_details'];
        } elseif (isset($brands['brand_details'])) {
            $brandDetails = $brands['brand_details'];
        }

        $rugift_order_id = $brands['order_id'] ?? '';
        $request_ref_no  = $brands['request_ref_no'] ?? '';

        if ($brandDetails) {
            foreach ($brandDetails as $brand) {
                foreach ($brand['items'] as $item) {
                    $code    = $item['getCardNo'] ?? '';
                    $pin     = $item['getCardPin'] ?? '';
                    $expiry  = $item['getExpiryDate'] ?? '';
                    $status  = $item['getCardStatus'] ?? '';
                    $balance = $item['balanceTotal'] ?? '';
                    $receipt = $item['receiptNo'] ?? '';

                    $insert = mysqli_query($conn, "INSERT INTO card_codes 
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
                    if (!$insert) {
                        file_put_contents('db_error.txt', mysqli_error($conn) . "\n", FILE_APPEND);
                    }
                }
            }
            $rugiftResponses[] = [
                "status"       => "success",
                "brandDetails" => $brandDetails
            ];
        }
    }
}

// ==== 5. Final Response Handling ====
if ($final_status === "failed") {
    header("Location: payment_fail.php");
    exit;
} elseif ($final_status === "success") {
    $cardApproved = false;
    $cardDetails  = [];

    if (!empty($rugiftResponses)) {
        foreach ($rugiftResponses as $resp) {
            if ($resp['status'] === "success" && !empty($resp['brandDetails'][0]['items'])) {
                foreach ($resp['brandDetails'][0]['items'] as $item) {
                    if ($item['getCardStatus'] === "A") {
                        $cardApproved = true;
                        $cardDetails[] = [
                            "card_no"   => $item['getCardNo'],
                            "card_pin"  => $item['getCardPin'],
                            "expiry"    => $item['getExpiryDate'],
                            "balance"   => $item['balanceTotal']
                        ];
                    }
                }
            }
        }
    }

    if ($cardApproved) {
        $_SESSION['cardDetails'] = $cardDetails;
    $sessionCardDetails = $_SESSION['cardDetails'];
    $user_email = $_SESSION['user_email'] ?? '';

        foreach ($sessionCardDetails as $card) {
        $card_no  = htmlspecialchars($card['card_no']);
        $card_pin = htmlspecialchars($card['card_pin']);
        $expiry   = htmlspecialchars($card['expiry']);
        $balance  = (int) htmlspecialchars($card['balance']);
        $expiry = date("d-m-Y", strtotime($expiry));

       
    }


    $body = "<html>
<html xmlns='http://www.w3d.org/1999/xhtml'>
<head>
    <meta http-equiv='Content-Type' content='text/html; charset=UTF-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1.0' />
    <title>Your Exclusive Gift Card</title>
    <style type='text/css'>
        /* Basic CSS Reset for Email Clients */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; }
        
        /* Mobile Specific Styles */
        @media only screen and (max-width: 600px) {
            .full-width { width: 100% !important; }
            .mobile-padding { padding: 0 20px !important; }
            .content-padding { padding: 40px 20px !important; }
            .text-center { text-align: center !important; }
            .hide-on-mobile { display: none !important; }
        }
    </style>
</head>
<body style='margin: 0; padding: 0; background-color: #F7F7F7; font-family: Roboto, sans-serif;'>

    <!-- Outer Table (Full width container for background color) -->
    <table border='0' cellpadding='0' cellspacing='0' width='100%' style='table-layout: fixed; background-color: #F7F7F7;'>
        <tr>
            <td align='center' style='padding: 20px 0;'>
                
                <!-- Content Container (Max width 600px, main template body) -->
                <table border='0' cellpadding='0' cellspacing='0' width='100%' class='full-width' style='max-width: 600px; background-color: #FFFFFF; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);'>

                    <!-- Header & Logo Section -->
                    <tr>
                        <td align='center' style='padding: 40px 30px 20px 30px;'>
                            
                        <img src='https://gifftcard.com/assets/images/Gifftcard.com.png' 
                                             alt='Gift Logo' 
                                             width='220' 
                                             style='max-width: 100%; height: auto; display: block;' />
                        </td>
                    </tr>

                    <!-- Introduction Text Section -->
                    <tr>
                        <td align='center' class='mobile-padding' style='padding: 0 40px 20px 40px;'>
                            <p style='font-size: 18px; line-height: 26px; color: #333333; margin: 0 0 10px 0; font-weight: 600;'>
                                You've received a special gift!
                            </p>
                            <p style='font-size: 16px; line-height: 24px; color: #555555; margin: 0;'>
                                Here are your exclusive gift card details.
                            </p>
                        </td>
                    </tr>

                    <!-- Gift Card Visual Section (Updated to two-column design) -->
                    <tr>
                        <td align='center' style='padding: 20px 40px;'>
                            <!-- Card Container with two-column layout -->
                            <table border='0' cellpadding='0' cellspacing='0' width='100%' style='border-radius: 12px; border: 1px solid #e0e0e0; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); background-color: #FFFFFF;'>
                                <tr>
                                    <!-- COLUMN 1: Gift Image (Left Side) - 40% Width -->
                                    <td align='center' width='40%' valign='top' style='padding: 20px 10px 20px 20px; border-right: 1px solid #EEEEEE;'>
                                        <!-- Placeholder image that resembles the uploaded gift boxes (Navy, Teal, Gold) -->
                                        <img src='https://gifftcard.com/assets/images/567463635535.jpg' 
                                             alt='Gift Icon' 
                                             width='220' 
                                             style='max-width: 100%; height: auto; display: block;' />
                                    </td>

                                    <td align='left' width='60%' valign='top' style='padding: 20px 20px 20px 10px;'>
                                       
                                        <p style='font-size: 14px; color: #1C3B68; margin: 0 0 5px 0; font-weight: bold; text-transform: uppercase; display:none;'>
                                            Gift Card Value
                                        </p>
                                        <h2 style='font-size: 38px; color: #18c407; margin: 0 0 12px 0; font-weight: bold;'>
                                            Rs.$balance
                                        </h2>

                                        <p style='font-size: 14px !important; color: #1C3B68; margin: 0 0 5px 0 !important; font-weight: bold; text-transform: uppercase;'>
                                            Card Code
                                        </p>
                                        <p style='font-size: 18px; color: #6d6f71; margin: 0 0 12px 0; font-weight: bold; letter-spacing: 1px; font-family: 'Lucida Console', Monaco, monospace;'>
                                            $card_no
                                        </p>
                                        
                                        <p style='font-size: 14px !important; color: #1C3B68; margin: 0 0 5px 0 !important; font-weight: bold; text-transform: uppercase;'>
                                            Card PIN
                                        </p>
                                        <p style='font-size: 18px !important; color: #6d6f71; margin: 0 0 12px 0 !important; font-weight: bold; letter-spacing: 1px; font-family: 'Lucida Console', Monaco, monospace;'>
                                           $card_pin
                                        </p>

                                        <p style='font-size: 14px !important; color: #1C3B68; margin: 0 0 5px 0 !important; font-weight: bold; text-transform: uppercase;'>
                                            Expiry Date
                                        </p>
                                        <p style='font-size: 16px !important; color: #fb5a5a; margin: 0 !important; font-weight: bold;'>
                                            $expiry
                                        </p>

                                    </td>
                                </tr>
                            </table>
                            <!-- End Card Container -->
                        </td>
                    </tr>
                    
                    <!-- Call To Action Button Section -->
                    <tr>
                        <td align='center' style='padding: 20px 40px 30px 40px;'>
                            <table border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='#e6cf04' style='border-radius: 8px;'>
                                        <a href='https://gifftcard.com/' target='_blank' style='font-size: 18px; font-family: Arial, sans-serif; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 15px 30px; border: 1px solid #dfc902; display: inline-block; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;'>
                                            REDEEM NOW
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer Section -->
                    <tr>
                        <td align='center' style='padding: 20px 40px; text-align: center; font-family: Arial, sans-serif; font-size: 12px; line-height: 18px; color: #999999; border-top: 1px solid #EEEEEE;'>
                           
                            
                            <p style='margin: 5px 0 0 0;'>
                                &copy; 2025 Gifftcard. All Rights Reserved.
                            </p>
                        </td>
                    </tr>
                </table>
                <!-- End Content Container -->
            </td>
        </tr>
    </table>
    <!-- End Outer Table -->

    $body .= '
       
    </body>
    </html>
    ";

    // Send email
    $subject = "You've received a special gift!";
    $mail_otp_send = send_mail($user_email, $body, $subject);

        header("Location: success.php?order_id=$orderId");
        exit;
    } else {
        // Refund Trigger
        $refundUrl = "https://api.cashfree.com/pg/orders/$orderId/refunds";
        $refundData = [
            "refund_amount" => $result['order_amount'],
            "refund_id"     => "RF" . time(),
            "refund_note"   => "Card not approved"
        ];

        $ch = curl_init($refundUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "x-client-id: $cashfreeClientId",
            "x-client-secret: $cashfreeClientSecret",
            "x-api-version: " . env_value('CASHFREE_API_VERSION', '2022-09-01')
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($refundData));
        $refundResp = curl_exec($ch);
        curl_close($ch);

        log_api_txt('cashfree_refund', $refundData, $refundResp, 0, '');

        $refundArr = json_decode($refundResp, true);

        // ✅ Update DB with refund status
        $refund_status = $refundArr['refund_status'] ?? 'initiated';
        $date_time = date('Y-m-d H:i:s');

        mysqli_query($conn, "
            UPDATE orders 
            SET payment_status = 'refunded', refund_status = '".mysqli_real_escape_string($conn, $refund_status)."',
                refund_id = '".mysqli_real_escape_string($conn, $refundArr['refund_id'] ?? '')."',
                updated_at = '$date_time'
            WHERE order_id = '$orderId'
        ");

        $_SESSION['refund_response'] = $refundArr;

        header("Location: refund.php?order_id=$orderId");
        exit;
    }
}
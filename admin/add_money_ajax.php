<?php
require('login_auth_admin.php');
require('../connection.php');
require('../php_helper.php');

require('../razorpay-php/Razorpay.php');
require('../payment_config.php');

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

$date = date('d-M-Y');
$time = date('g:i A');



if (isset($_POST['isset_add_money'])) {
    $user_id = realEscape('user_id');
    $_SESSION['add_money_user_id'] = $user_id;
    $amount = realEscape('amount');
    $get_user_data = fetch_data('users', '*', "user_id = '$user_id'");
    $get_user_data_f  = $get_user_data['data'][0];

    $name = $get_user_data_f['name'];
    $email = $get_user_data_f['email'];
    $phone = $get_user_data_f['phone'];

    $api = new Api($keyId, $keySecret);

    $orderData = [
        'amount'          => $amount * 100,
        'currency'        => 'INR'
    ];

    $razorpayOrder = $api->order->create($orderData);

    $razorpayOrderId = $razorpayOrder['id'];
    $razorpayOrder_amount = $razorpayOrder['amount'];

    $_SESSION['razorpay_wallet_amount'] = $amount;
    $_SESSION['razorpay_wallet_order_id'] = $razorpayOrderId;

    $response_arr = array();

    if ($razorpayOrderId != '') {
        $paymentData = [
            "key"               => $keyId,
            "amount"            => $razorpayOrder_amount,
            "name"              => "Gifi Gifts",
            "image"             => "http://gifigifts.com/assets/imgs/theme/logo.png",
            "confirm_close" => true,
            "prefill"           => [
                "name"              => $name,
                "email"             => $email,
                "contact"           => $phone,
            ],

            "theme"             => [
                "color"             => "#F56EB3"
            ],
            "order_id"          => $razorpayOrderId,

        ];


        array_push($response_arr, 'true', $paymentData);
    } else {
        array_push($response_arr, 'false', 'Payment failed. Please try again later');
    }
    echo json_encode($response_arr);
}

if (isset($_POST['isset_failed_payment'])) {
    $response_arr = array();
    array_push($response_arr, 'false', 'Failed to add money');
    echo json_encode($response_arr);
}


if (isset($_POST['isset_verifiy_add_money'])) {

    $response_arr = array();

    $handler_response = $_POST['handler_response'];
    $razorpay_payment_id = $handler_response['razorpay_payment_id'];
    $razorpay_order_id = $handler_response['razorpay_order_id'];
    $razorpay_signature = $handler_response['razorpay_signature'];


    $api = new Api($keyId, $keySecret);
    $success = true;
    try {
        $attributes = array(
            'razorpay_order_id' => $razorpay_order_id,
            'razorpay_payment_id' => $razorpay_payment_id,
            'razorpay_signature' => $razorpay_signature
        );
        $api->utility->verifyPaymentSignature($attributes);
    } catch (SignatureVerificationError $e) {
        $success = false;
        $error = 'Razorpay Error : ' . $e->getMessage();
    }

    if ($success === true) {
        $user_id = $_SESSION['add_money_user_id'];
        $get_user_data = fetch_data('users', '*', "user_id = '$user_id'");
        $get_user_data_f  = $get_user_data['data'][0];
        $wallet = $get_user_data_f['wallet'];
        $total_amount = $_SESSION['razorpay_wallet_amount'] + $wallet;
        $update = "
        `wallet` = '$total_amount'
        ";
        update_data('users', $update, "user_id = '$user_id'");
        $insert_col = "`user_id`, `amount`, `status`,`type`";
        $insert_val = "'$user_id','$_SESSION[razorpay_wallet_amount]','1','AddedByAdmin'";
        insert('wallet_history', $insert_col, $insert_val);
        array_push($response_arr, 'true', 'Money added successfully');
    } else {
        array_push($response_arr, 'false', 'Failed to add money');
    }

    echo json_encode($response_arr);
}

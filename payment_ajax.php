<?php
session_start();
require('php_helper.php');
if (!isset($_SESSION['user_login_id']) || !isset($_SESSION['user_email'])) {
    redirect('index.php');
}

require('razorpay-php/Razorpay.php');
require('payment_config.php');

use Razorpay\Api\Api;


$date = date('d-M-Y');
$time = date('g:i A');

$email =  $_SESSION['user_email'];
$get_user_data = fetch_data('users', '*', "email='$email'");

$get_user_r = $get_user_data['row'];
$get_user_f = $get_user_data['data'];

$name = $get_user_f[0]['name'];
$phone = $get_user_f[0]['phone'];
$address = $get_user_f[0]['address'];
$col_id = $get_user_f[0]['col_id'];
$user_id = $get_user_f[0]['user_id'];



$_SESSION['add_to_cart'];
$dl_date =  $_SESSION['checkout_date'];
$dl_slot = $_SESSION['checkout_slot_id'];
$dl_time_slot = $_SESSION['checkout_time_slot_id'];
$special_instruction =  $_SESSION['special_instruction'];
$dl_ship_add_id =  $_SESSION['dl_checkout_address'];


// ---------------------- Getting all data -----------------




if (isset($_POST['isset_pay_payment'])) {

    $_SESSION['payment_status'] = "Started";

    $api = new Api($keyId, $keySecret);


    $amount_for_order = 0;

    foreach ($_SESSION['add_to_cart'] as $pro_array) {

        $final_amount = $pro_array['final_amount'];
        $extra_items =  $pro_array['extra_items'];
        $extra_items_qty =  $pro_array['extra_items_qty'];
        for ($i = 0; $i < count($extra_items); $i++) {
            $extra_pro_id = $extra_items[$i];
            $get_extra_pro =  fetch_data('more_product', '*', "product_id = '$extra_pro_id'");
            $get_extra_pro_f = $get_extra_pro['data'];
            $extra_pro_price = $get_extra_pro_f[0]['price']  *  $extra_items_qty[$i];

            $amount_for_order += $extra_pro_price;
        }


        $amount_for_order += $final_amount;
    }

    if (isset($_SESSION['coupon_code'])) {
        $coupon_per = get_coupon_price($_SESSION['coupon_code']);
        $coupon_price_dis = ($amount_for_order * $coupon_per) / 100;
        $grand_total_amount = round($_SESSION['conversion_rate']  * (($amount_for_order + $_SESSION['ship_slot_price']) - $coupon_price_dis), 2);
    } else {
        $grand_total_amount = round($_SESSION['conversion_rate']  *  ($amount_for_order + $_SESSION['ship_slot_price']), 2);
    }

    $_SESSION['grand_total_amount'] =  $grand_total_amount;
    $orderData = [
        'amount'          => $grand_total_amount * 100,
        'currency'        => $_SESSION['currency_to']
    ];



    $razorpayOrder = $api->order->create($orderData);

    $razorpayOrderId = $razorpayOrder['id'];
    $razorpayOrder_amount =  $razorpayOrder['amount'];

    $_SESSION['razorpay_order_id'] = $razorpayOrderId;

    $response_arr = array();

    if ($razorpayOrderId != '') {
        $paymentData = [
            "key"               => $keyId,
            "currency"            => $_SESSION['currency_to'],
            "amount"            => $razorpayOrder_amount,
            "name"              => "Pickmyflowers.com",
            "image"             => "https://pickmyflowers.com/assets/imgs/logo.png",
            "confirm_close" => true,
            "prefill"           => [
                "name"              => $name,
                "email"             => $email,
                "contact"           => $phone,
            ],

            "theme"             => [
                "color"             => "#F37254"
            ],
            "order_id"          => $razorpayOrderId,

        ];


        array_push($response_arr, 'true', $paymentData);
    } else {
        array_push($response_arr, 'false', 'Payment failed. Please try again later');
    }
    echo json_encode($response_arr);
}


// if (isset($_POST['isset_failed_payment'])) {

//     $response_arr = array();

//     $_SESSION['add_to_cart'];
//     $dl_date =  $_SESSION['checkout_date'];
//     $dl_slot = $_SESSION['checkout_slot_id'];
//     $dl_time_slot = $_SESSION['checkout_time_slot_id'];
//     $pro_message = $_SESSION['pro_message'];
//     $special_instruction =  $_SESSION['special_instruction'];
//     $dl_ship_add_id =  $_SESSION['dl_checkout_address'];
//     $dl_slot_amount = $_SESSION['ship_slot_price'];
//     $grand_total_amount =  $_SESSION['grand_total_amount'];
//     $order_id = $_SESSION['razorpay_order_id'];

//     if (isset($_SESSION['coupon_code'])) {
//         $coupon = $_SESSION['coupon_code'];
//     } else {
//         $coupon = 0;
//     }

//     foreach ($_SESSION['add_to_cart'] as $pro_array) {
//         $product_id = $pro_array['product_id'];
//         $sub_cat_id = $pro_array['sub_cat_id'];
//         $weight = $pro_array['weight'];
//         $flavour = $pro_array['flavour'];
//         $quantity = $pro_array['quantity'];
//         $text_on_cake = $pro_array['text_on_cake'];
//         $amount_per_item = $pro_array['final_amount'];
//         $extra_items = $pro_array['extra_items'];
//         $extra_items_qty = $pro_array['extra_items_qty'];
//         $img_on_cake = $pro_array['img_on_cake'];
//         $extra_item_json = json_encode($extra_items);
//         $extra_item_qty_json = json_encode($extra_items_qty);


//         for ($i = 0; $i < count($extra_items); $i++) {
//             $extra_pro_id = $extra_items[$i];
//             $get_extra_pro =  fetch_data('more_product', '*', "product_id = '$extra_pro_id'");
//             $get_extra_pro_f = $get_extra_pro['data'];
//             $extra_pro_price = $get_extra_pro_f[0]['price']  *  $extra_items_qty[$i];

//             $amount_per_item += $extra_pro_price;
//         }



//         $insert_col = "`raz_order_id`,`user_id`, `product_id`, `sub_cat_id`, `cake_weight`,`cake_flavour`, `quantity`, `dl_date`,`delivery_slot_id`, `time_slot_id`, `text_on_cake`, `image_on_cake`, `extra_items`,`extra_items_qty`, `payment_status`, `amount`,`coupon_code`, `date`, `time`, `shipping_address`,`special_inst`,`msg`";
//         $insert_val = "'$order_id','$user_id','$product_id','$sub_cat_id','$weight','$flavour','$quantity','$dl_date','$dl_slot','$dl_time_slot','$text_on_cake','$img_on_cake','$extra_item_json','$extra_item_qty_json','C','$amount_per_item','$coupon','$date','$time','$dl_ship_add_id','$special_instruction','$pro_message'";
//         insert('cancelled_payment', $insert_col, $insert_val);
//     }




//     array_push($response_arr, 'false', 'Payment failed. Please try again later');
//     echo json_encode($response_arr);
// }

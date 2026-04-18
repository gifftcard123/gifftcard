<?php
session_start();
require('php_helper.php');
if (!isset($_SESSION['user_login_id']) || !isset($_SESSION['user_email'])) {
    redirect('index.php');
}

require('razorpay-php/Razorpay.php');
require('payment_config.php');

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

$response_array = array();

$date = date('d-M-Y');
$time = date('g:i A');

$email =  $_SESSION['user_email'];
$get_user_data = fetch_data('users', '*', "email='$email'");

$get_user_r = $get_user_data['row'];
$get_user_f = $get_user_data['data'];

$name = $get_user_f[0]['name'];
$phone = $get_user_f[0]['phone'];
$user_id = $get_user_f[0]['user_id'];


$_SESSION['add_to_cart'];
$dl_date =  $_SESSION['checkout_date'];
$dl_slot = $_SESSION['checkout_slot_id'];
$dl_time_slot = $_SESSION['checkout_time_slot_id'];
$dl_ship_add_id =  $_SESSION['dl_checkout_address'];
$dl_slot_amount = $_SESSION['ship_slot_price'];
$grand_total_amount =  $_SESSION['grand_total_amount'];
$order_id = $_SESSION['razorpay_order_id'];

$occassion = $_SESSION['occassion'];
$city = $_SESSION['city'];

if (isset($_SESSION['coupon_code'])) {
    $coupon = $_SESSION['coupon_code'];
} else {
    $coupon = 0;
}
if (isset($_SESSION['pro_message'])) {
    $pro_message = $_SESSION['pro_message'];
} else {
    $pro_message = '';
}
if (isset($_SESSION['special_instruction'])) {
    $special_instruction = $_SESSION['special_instruction'];
} else {
    $special_instruction = '';
}


$success = true;

$error = "Payment Failed";

if (empty($_POST['razorpay_payment_id']) === false) {
    $api = new Api($keyId, $keySecret);

    try {
        // Please note that the razorpay order ID must
        // come from a trusted source (session here, but
        // could be database or something else)
        $attributes = array(
            'razorpay_order_id' => $_SESSION['razorpay_order_id'],
            'razorpay_payment_id' => $_POST['razorpay_payment_id'],
            'razorpay_signature' => $_POST['razorpay_signature']
        );
        $api->utility->verifyPaymentSignature($attributes);
    } catch (SignatureVerificationError $e) {
        $success = false;
        $error = 'Razorpay Error : ' . $e->getMessage();
    }
}

// custom order id 

$custom_order_id =  generateId('product_orders', 'raz_order_id', 'PMF');

if ($success === true) {

    $product_id_array  = array();

    foreach ($_SESSION['add_to_cart'] as $pro_array) {
        $product_id = $pro_array['product_id'];
        $sub_cat_id = $pro_array['sub_cat_id'];
        $weight = $pro_array['weight'];
        $flavour = $pro_array['flavour'];
        $quantity = $pro_array['quantity'];
        $text_on_cake = $pro_array['text_on_cake'];
        $amount_per_item = $pro_array['final_amount'];
        $extra_items = $pro_array['extra_items'];
        $extra_items_qty = $pro_array['extra_items_qty'];
        $img_on_cake = $pro_array['img_on_cake'];
        $extra_item_json = json_encode($extra_items);
        $extra_item_qty_json = json_encode($extra_items_qty);


        for ($i = 0; $i < count($extra_items); $i++) {
            $extra_pro_id = $extra_items[$i];
            $get_extra_pro =  fetch_data('more_product', '*', "product_id = '$extra_pro_id'");
            $get_extra_pro_f = $get_extra_pro['data'];
            $extra_pro_price = $get_extra_pro_f[0]['price']  *  $extra_items_qty[$i];

            $amount_per_item += $extra_pro_price;
        }

        $amount_per_item = round($_SESSION['conversion_rate']  *  $amount_per_item, 2);

        $insert_col = "`raz_order_id`, `user_id`, `product_id`, `sub_cat_id`, `cake_weight`,`cake_flavour`, `quantity`, `dl_date`,`delivery_slot_id`, `time_slot_id`, `text_on_cake`, `image_on_cake`, `extra_items`,`extra_items_qty`, `payment_status`, `amount`,`coupon_code`, `date`, `time`, `shipping_address`,`special_inst`,`msg`,`occassion`,`city`,`currency`";
        $insert_val = "'$custom_order_id', '$user_id','$product_id','$sub_cat_id','$weight','$flavour','$quantity','$dl_date','$dl_slot','$dl_time_slot','$text_on_cake','$img_on_cake','$extra_item_json','$extra_item_qty_json','C','$amount_per_item','$coupon','$date','$time','$dl_ship_add_id','$special_instruction','$pro_message','$occassion','$city', '$_SESSION[currency_symbol]'";
        $insert = insert('product_orders', $insert_col, $insert_val);
        array_push($product_id_array, $product_id);

        update_stock($product_id, $quantity, 'minus');
    }

    $payment_id = $_POST['razorpay_payment_id'];

    $insert_order_status = "`raz_order_id`, `raz_pay_id`, `user_id`, `product_id`, `confirmed`, `confirmed_d`, `confirmed_t`,`year`";

    $combine_pro_id = json_encode($product_id_array);

    $year = date('Y');

    $insert_order_status_value = "'$custom_order_id','$payment_id','$user_id','$combine_pro_id','Y','$date','$time','$year'";

    insert('orders_status', $insert_order_status, $insert_order_status_value);

    $receiver = $email;
    $sub = "Order Confirmation";
    $body = "<h3>Your order has been confirmed</h3>";
    send_mail($receiver, $body, $sub);

    array_push($response_array, 'true', 'Payment successful');
    $_SESSION['payment_status'] = "Success";
} else {

    $product_id_array  = array();

    foreach ($_SESSION['add_to_cart'] as $pro_array) {
        $product_id = $pro_array['product_id'];
        $sub_cat_id = $pro_array['sub_cat_id'];
        $weight = $pro_array['weight'];
        $flavour = $pro_array['flavour'];
        $quantity = $pro_array['quantity'];
        $text_on_cake = $pro_array['text_on_cake'];
        $amount_per_item = $pro_array['final_amount'];
        $extra_items = $pro_array['extra_items'];
        $extra_items_qty = $pro_array['extra_items_qty'];
        $img_on_cake = $pro_array['img_on_cake'];
        $extra_item_json = json_encode($extra_items);
        $extra_item_qty_json = json_encode($extra_items_qty);


        for ($i = 0; $i < count($extra_items); $i++) {
            $extra_pro_id = $extra_items[$i];
            $get_extra_pro =  fetch_data('more_product', '*', "product_id = '$extra_pro_id'");
            $get_extra_pro_f = $get_extra_pro['data'];
            $extra_pro_price = $get_extra_pro_f[0]['price']  *  $extra_items_qty[$i];

            $amount_per_item += $extra_pro_price;
        }

        $amount_per_item = round($_SESSION['conversion_rate']  *  $amount_per_item, 2);

        $insert_col = "`raz_order_id`, `user_id`, `product_id`, `sub_cat_id`, `cake_weight`,`cake_flavour`, `quantity`, `dl_date`,`delivery_slot_id`, `time_slot_id`, `text_on_cake`, `image_on_cake`, `extra_items`,`extra_items_qty`, `payment_status`, `amount`,`coupon_code`, `date`, `time`, `shipping_address`,`special_inst`,`msg`,`occassion`,`city`,`currency`";
        $insert_val = "'$order_id', '$user_id','$product_id','$sub_cat_id','$weight','$flavour','$quantity','$dl_date','$dl_slot','$dl_time_slot','$text_on_cake','$img_on_cake','$extra_item_json','$extra_item_qty_json','C','$amount_per_item','$coupon','$date','$time','$dl_ship_add_id','$special_instruction','$pro_message','$occassion','$city', '$_SESSION[currency_symbol]'";
        $insert = insert('failed_orders', $insert_col, $insert_val);
        array_push($product_id_array, $product_id);
    }

    array_push($response_array, 'false', 'Payment failed', $error);
    $_SESSION['payment_status'] = "Failed";
}

echo json_encode($response_array);

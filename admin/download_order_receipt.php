<?php
require('../mpdf/autoload.php');
ob_start();
require('../php_helper.php');

if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
    $get_pro_data = fetch_data('product_orders', '*', "raz_order_id= '$order_id'");
    $get_pro_data_f = $get_pro_data['data'];
} elseif (isset($_GET['col_id'])) {
    $col_id = $_GET['col_id'];
    $get_pro_data = fetch_data('product_orders', '*', "col_id= '$col_id'");
    $get_pro_data_f = $get_pro_data['data'];
    $order_id = $get_pro_data_f[0]['raz_order_id'];
}




$get_order_status = fetch_data('orders_status', '*', "raz_order_id ='$order_id'");
$get_order_status_f = $get_order_status['data'];

$order_date = $get_order_status_f[0]['confirmed_d'];
$order_time = $get_order_status_f[0]['confirmed_t'];

$user_id =  $get_order_status_f[0]['user_id'];

$get_user_data = fetch_data('users', '*', "user_id = '$user_id'");
$get_user_data_f = $get_user_data['data'];
$user_name = $get_user_data_f[0]['name'];
$user_email = $get_user_data_f[0]['email'];
$user_phone = $get_user_data_f[0]['phone'];

$shipping_address_id = $get_pro_data_f[0]['shipping_address'];

$get_ship_data = fetch_data('user_shipping_add', '*', "col_id = '$shipping_address_id'");
$get_ship_data_f = $get_ship_data['data'];

$receiver_prefix = $get_ship_data_f[0]['receiver_prefix'];
$receiver_name = $get_ship_data_f[0]['receiver_name'];
$pincode = $get_ship_data_f[0]['pincode'];
$dl_city = $get_ship_data_f[0]['dl_city'];
$dl_address = $get_ship_data_f[0]['dl_address'];
$shipping_phone = $get_ship_data_f[0]['shipping_phone'];
$address_type = $get_ship_data_f[0]['address_type'];


// $delivery_slot_id = $get_pro_data_f[0]['delivery_slot_id'];
// $time_slot_id = $get_pro_data_f[0]['time_slot_id'];
$dl_date = $get_pro_data_f[0]['dl_date'];

// $get_ship_slot = fetch_data('ship_slot', '*', "col_id = '$delivery_slot_id'");
// $get_ship_slot_f = $get_ship_slot['data'];
// $slot_price = $get_ship_slot_f[0]['price']
?>

<html>

<head>
    <link rel="stylesheet" href="download_order_invoice.css" />
</head>

<body>
    <section class="invoice_box">
        <table style="width: 100%;">
            
            <tr>
                <td style="width:25%;border:1px solid; padding:10px;">
                    <p> <?php echo $get_pro_data_f[0]['msg'] ?></p>
                </td>
                <td style="width:75%;border:1px solid; padding:10px">

                    <table cellspacing="0" class="table" style="width:100%;margin:0px 20px;">
                        <tr>
                          <td colspan='2' style='border-bottom:1px solid'>
                              <img src='img/logo.png' style='height:80px'>
                          </td>
                        </tr> 
                        <tr>
                            <td style="width: 50%;height: 100%;">
                                <table cellspacing="0" class="table-order-user font-13">
                                    <tr>
                                        <th colspan="2" class="table-th-head">Order Details</th>
                                    </tr>
                                    <tr>
                                        <th>Order Id</th>
                                        <td><?php echo $order_id ?></td>
                                    </tr>
                                    <!--<tr>-->
                                    <!--    <th>Date</th>-->
                                    <!--    <td><?php echo $order_date ?></td>-->
                                    <!--</tr>-->
                                    <!--<tr>-->
                                    <!--    <th>Time</th>-->
                                    <!--    <td><?php echo $order_time ?></td>-->
                                    <!--</tr>-->
                                </table>
                            </td>

                        </tr>
                    </table>
                    <div class="pro-table-div">
                        <table cellspacing="0" class="font-13" style="width:100%;">
                            <thead>
                                <tr>
                                    <th style="padding: 10px 0;border:1px solid">Product Img</th>
                                    <th style="padding: 10px 0;border:1px solid">Product</th>
                                    <th style="padding: 10px 0;border:1px solid">Weight (Kg)</th>
                                    <th style="padding: 10px 0;border:1px solid">Quantity</th>
                                     
                                </tr>
                            </thead>
                            <tbody class="pro-details">
                                <?php
                                $total_amount = 0;
                                foreach ($get_pro_data_f as $pro_data_arr) {

                                    $product_id  = $pro_data_arr['product_id'];
                                    $sub_cat_id = $pro_data_arr['sub_cat_id'];

                                    $dl_date = $pro_data_arr['dl_date'];
                                    $dl_slot = slot_name($pro_data_arr['delivery_slot_id']);
                                    $dl_time_slot = time_slot($pro_data_arr['time_slot_id']);

                                    $quantity = $pro_data_arr['quantity'];
                                    $msg = $pro_data_arr['msg'];
                                    $special_inst = $pro_data_arr['special_inst'];
                                    $sender_name = $pro_data_arr['sender_name'];
                                    $amount = $pro_data_arr['amount'];
                                    $coupon =  $pro_data_arr['coupon_code'];

                                    $extra_items_arr = json_decode($pro_data_arr['extra_items'], true);
                                    $extra_items_qty_arr = json_decode($pro_data_arr['extra_items_qty'], true);

                                    // ----------Get coupon code data--------
                                    $get_coupon_data = fetch_data('discount_coupon', '*', "coupon_code = '$coupon'");
                                    if ($get_coupon_data['row'] != 0) {
                                        $coupon_data_f = $get_coupon_data['data'];
                                        $coupon_per = $coupon_data_f[0]['coupon_code'];
                                    } else {
                                        $coupon_per = '';
                                    }

                                    // ------------- Total Amount --------------
                                    $total_amount += $amount;

                                    // --------------------- Get sub category , category and navigation details -------------
                                    if (get_num_row('define_sub_category', "product_id = '$product_id' and sub_cat_id= '$sub_cat_id'") == 0) {
                                        $sub_cat_data = fetch_data('sub_category', '*', "sub_cat_id = '$sub_cat_id'");
                                        $sub_cat_data_f = $sub_cat_data['data'];
                                    } else {
                                        $sub_cat_data = fetch_data('define_sub_category', "*", "product_id = '$product_id' and sub_cat_id= '$sub_cat_id'");
                                        $sub_cat_data_f = $sub_cat_data['data'];
                                    }

                                    $nav_id = $sub_cat_data_f[0]['nav_id'];

                                    // ---------------- Product path --------------------

                                    $img_path = product_img_path($nav_id);

                                    // ------------------- Get table name -------------
                                    $table_name = return_table_name($nav_id);

                                    // ---------------------- Getting Product Details ----------------  

                                    $product_details = fetch_data($table_name, '*', "product_id = '$product_id'");
                                    $product_details_f = $product_details['data'];

                                    $product_name = $product_details_f[0]['name'];
                                    $product_img = $product_details_f[0]['main_pic'];

                                    if ($nav_id == 5) {
                                        $cake_weight = $pro_data_arr['cake_weight'];
                                        $price_arr = json_decode($product_details_f[0]['price'], true);
                                        $discount_arr =  json_decode($product_details_f[0]['discount'], true);

                                        $actual_price = $price_arr[$cake_weight];
                                        $discount = $discount_arr[$cake_weight];

                                        $price = percentage_calculator($actual_price, $discount);
                                    } else {
                                        $cake_weight = '---';
                                        $price = $product_details_f[0]['price'];
                                        $discount =   $product_details_f[0]['discount'];
                                    }

                                ?>
                                    <tr>
                                        <td><img src="../files/<?php echo $img_path . '/' . $product_img ?>" style="width: 50px;"></td>
                                        <td><?php echo $product_name ?></td>
                                        <td><?php echo $cake_weight ?></td>
                                        <td><?php echo $quantity ?></td>
                                         
                                    </tr>
                                    <?php
                                    foreach ($extra_items_arr as $keys => $extra_item_single) {
                                        $more_pro_id = $extra_item_single;
                                        $get_more_pro_data = fetch_data('more_product', '*', "product_id = '$more_pro_id'");
                                        $get_more_pro_data_f = $get_more_pro_data['data'];
                                        $more_pro_name =   $get_more_pro_data_f[0]['name'];
                                        $more_pro_price =   $get_more_pro_data_f[0]['price'];
                                        $more_pro_img = $get_more_pro_data_f[0]['img'];
                                        $more_pro_qty = $extra_items_qty_arr[$keys];
                                    ?>
                                        <tr>
                                            <td><img src="../files/more_products/<?php echo  $more_pro_img ?>" style="width: 50px;"></td>
                                            <td><?php echo $more_pro_name ?></td>
                                            <td>---</td>
                                            <td><?php echo $more_pro_qty ?></td>
                                            
                                        </tr>
                                <?php

                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <table cellspacing="0" class="table" style="width:100%;margin:10px 0;border:1px solid">
                        <tr>
                            <td style="width: 50%">
                                <table cellspacing="0" class="table-order-user font-13">
                                    <tr>
                                        <th colspan="2" class="table-th-head">Shipping Address</th>
                                    </tr>
                                    <tr>
                                        <th>Receiver's Name</th>
                                        <td><?php echo $receiver_prefix . ' ' . $receiver_name ?></td>
                                    </tr>
                                    <tr>
                                        <th>Pincode</th>
                                        <td><?php echo $pincode ?></td>
                                    </tr>
                                    <tr>
                                        <th>City</th>
                                        <td><?php echo $dl_city ?></td>
                                    </tr>
                                    <tr>
                                        <th>Phone</th>
                                        <td><?php echo $shipping_phone ?></td>
                                    </tr>
                                    <tr>
                                        <th>Address</th>
                                        <td><?php echo $dl_address ?></td>
                                    </tr>
                                    <tr>
                                        <th>Address Type</th>
                                        <td><?php echo $address_type ?></td>
                                    </tr>
                                </table>
                            </td>
                            <td style='width:50%'>
                                <table cellspacing="0" class="table-order-user font-13">
                                    <tr>
                                        <th colspan="2" class="table-th-head">Delivery Details</th>
                                    </tr>
                                    <tr>
                                        <th>Delivery Slot</th>
                                        <td><?php echo $dl_slot ?></td>
                                    </tr>
                                    <tr>
                                        <th>Delivery Date</th>
                                        <td><?php echo $dl_date ?></td>
                                    </tr>
                                    <tr>
                                        <th>Delivery Time</th>
                                        <td><?php echo $dl_time_slot ?></td>
                                    </tr>
                                    
                                </table>
                            </td>

                        </tr>

                    </table>

                    <table cellspacing="0" class="table-order-user font-13">
                        <tr>
                            <th colspan="2" style="padding-left: 20px;font-size:15px">Sender : <?php echo $sender_name ?></th>
                        </tr>

                    </table>



                </td>
            </tr>
        </table>


    </section>
</body>

</html>

<?php
$html = ob_get_contents();
ob_end_clean();

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'orientation' => 'L',
    'margin_top' => 10,
    'margin_left' => 0,
    'margin_right' => 0,
    'margin_bottom' => 10,
    'margin_header' => 0,
    'margin_footer' => 0,
    'default_font' => 'dejavusanscondensed'
]);

$mpdf->WriteHTML($html);
$file =  time() . '.pdf';
$mpdf->Output($file, 'I');


?>
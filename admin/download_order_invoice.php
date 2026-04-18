<?php
require('../mpdf/autoload.php');
ob_start();
require('../php_helper.php');

if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
    $get_pro_data = fetch_data('product_orders', '*', "raz_order_id= '$order_id'");
    $get_pro_data_f = $get_pro_data['data'];
    $order_id = $get_pro_data_f[0]['raz_order_id'];
    $sell_with_category = $get_pro_data_f[0]['sell_with_category'];
   
} elseif (isset($_GET['col_id'])) {
    $col_id = $_GET['col_id'];

    $get_pro_data = fetch_data('product_orders', '*', "col_id= '$col_id'");
    $get_pro_data_f = $get_pro_data['data'];
    $order_id = $get_pro_data_f[0]['raz_order_id'];
    $sell_with_category = $get_pro_data_f[0]['sell_with_category'];
    
}



$get_order_status = fetch_data('orders_status', '*', "raz_order_id ='$order_id'");
$get_order_status_f = $get_order_status['data'];

$order_date = $get_order_status_f[0]['placed_d'];
$order_time = $get_order_status_f[0]['placed_t'];

$user_id =  $get_order_status_f[0]['user_id'];

$get_user_data = fetch_data('users', '*', "user_id = '$user_id'");
$get_user_data_f = $get_user_data['data'];
$user_name = $get_user_data_f[0]['name'];
$user_email = $get_user_data_f[0]['email'];
$user_phone = $get_user_data_f[0]['phone'];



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
        <!-- <div class="header">
            <img src="header.jpg" />
        </div> -->
        <table cellspacing="0" class="table" style="width:100%;margin:0px 20px;background-color: #f5f5f5;">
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
                        <tr>
                            <th>Date</th>
                            <td><?php echo $order_date ?></td>
                        </tr>
                        <tr>
                            <th>Time</th>
                            <td><?php echo $order_time ?></td>
                        </tr>
                    </table>
                </td>
                <td style="width: 50%;">
                    <table cellspacing="0" class="table-order-user font-13">
                        <tr>
                            <th colspan="2" class="table-th-head">User Details</th>
                        </tr>
                        <!-- <tr>
                            <th>User Id</th>
                            <td><?php echo $user_id ?></td>
                        </tr> -->
                        <tr>
                            <th>Full Name</th>
                            <td><?php echo $user_name ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?php echo $user_email ?></td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td><?php echo $user_phone ?></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        <div class="pro-table-div">
            <table cellspacing="0" class="font-13" style="width:100%;">
                <thead>
                    <tr>
                        <th style="padding: 10px 0;">Product</th>
                        <th style="padding: 10px 0;">Quantity</th>
                        <th style="padding: 10px 0;">Price</th>
                        <th style="padding: 10px 0;">Discount</th>
                        <th style="padding: 10px 0;">Total </th>
                    </tr>
                </thead>
                <tbody class="pro-details">


                    <?php
                    $total_amount = 0;
                    foreach ($get_pro_data_f as $pro_data_arr) {

                        $product_id  = $pro_data_arr['product_id'];
                        $sub_cat_id = $pro_data_arr['sub_cat_id'];

                        $quantity = $pro_data_arr['quantity'];

                        $amount = $pro_data_arr['amount'];
                        $coupon =  $pro_data_arr['coupon_code'];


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


                        // ------------------- Get table name -------------
                        $table_name = return_table_name($nav_id);

                        // ---------------------- Getting Product Details ----------------  

                        $product_details = fetch_data($table_name, '*', "product_id = '$product_id'");
                        $product_details_f = $product_details['data'];
                        

                        $product_name = $product_details_f[0]['name'];

                        $actual_price = $product_details_f[0]['price'];
                        $price = percentage_calculator($product_details_f[0]['price'],  $product_details_f[0]['discount']);
                        $discount =  $product_details_f[0]['discount'];
                        $discount_amount = (floatval($actual_price) * floatval($discount))  / 100;


                    ?>
                        <tr>
                            <td><?php echo $product_name ?></td>
                            <td><?php echo $quantity ?></td>
                            <td><?php echo $actual_price  ?>/-</td>
                            <td><?php echo $discount_amount  * $quantity ?>/-</td>
                            <td><?php echo ($actual_price * $quantity) - ($discount_amount * $quantity) ?>/-</td>
                        </tr>
                        <?php

                        if($sell_with_category != 'loose'){
                            $sell_with_product_id = $get_pro_data_f[0]['sell_with_product_id'];
                            $data = sell_with_category_product_details($sell_with_category, $sell_with_product_id);
                            // EchoPre($data); 
                            $sell_with_product_price = $data['data'][0]['price'];
                        ?>
                            <tr>
                                <td style="text-transform:uppercase;"><?php echo "$sell_with_category - $sell_with_product_id"?></td>
                                <td><?php echo $quantity; ?></td>
                                <td><?php echo $sell_with_product_price ?>/-</td>
                                <td>0/-</td>
                                <td><?php echo ($sell_with_product_price * $quantity) ?>/-</td>
                            </tr>
                    <?php

                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <table style="width: 100%;margin:10px 20px; border-bottom:2px solid #00BF63">
            <tr>
                <td style="width: 50%;">
                    <table> </table>
                </td>
                <td style="width: 50%;">
                    <table cellspacing="0" class="table-amount" style="width: 100%;">
                        <tr>
                            <th>Product Amount</th>
                            <td><?php echo IND_num_format($total_amount) ?> /-</td>
                        </tr>

                        <tr>
                            <th>Coupon Discount</th>
                            <td>
                                <?php
                                if ($coupon_per != '') {
                                    echo $coupon_dis_amount = ($total_amount *  get_coupon_price($coupon_per)) / 100;
                                } else {
                                    echo $coupon_dis_amount  = 0;
                                }
                                ?> /-</td>
                        </tr>

                        <tr>
                            <th>Total Amount</th>
                            <td><?php echo IND_num_format($total_amount  - $coupon_dis_amount) ?> /-</td>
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
    'margin_top' => 35,
    'margin_left' => 0,
    'margin_right' => 0,
    'margin_bottom' => 30,
    'margin_header' => 0,
    'margin_footer' => 0,
    'default_font' => 'dejavusanscondensed'
]);
$mpdf->DefHTMLHeaderByName('header1', "<img src='header.png' style='margin:0'>");
$mpdf->DefHTMLFooterByName('footer1', "<img src='footer.png' style='margin:0'>");
$mpdf->SetHTMLHeaderByName('header1');
$mpdf->SetHTMLFooterByName('footer1');
$mpdf->WriteHTML($html);
$file =  time() . '.pdf';
$mpdf->Output($file, 'I');


?>
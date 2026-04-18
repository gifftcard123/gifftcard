<?php require('Common/Header.php') ?>
<?php
$order_id = $_GET['order_id'];
goback($order_id);

// -------------------- Getting Order status --------------

$order_status = fetch_data('orders_status', '*', "raz_order_id = '$order_id' ");
$order_status_r = $order_status['row'];
$order_status_f = $order_status['data'];

if ($order_status_r == 0) {
    echo "<script>window.history.back()</script>";
} else {
    $raz_pay_id = $order_status_f[0]['raz_pay_id'];
    $user_id = $order_status_f[0]['user_id'];
    $con_d = $order_status_f[0]['confirmed_d'];
    $con_t = $order_status_f[0]['confirmed_t'];
}

$get_user_data = fetch_data('users', '*', "user_id = '$user_id'");
$get_user_data_r = $get_user_data['row'];
$get_user_data_f = $get_user_data['data'];

$user_name = $get_user_data_f[0]['name'];
$user_email = $get_user_data_f[0]['email'];
$user_phone = $get_user_data_f[0]['phone'];
$user_address = $get_user_data_f[0]['address'];

?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Order Details</h6>
                    <div>
                        <a href='download_order_invoice.php?order_id=<?php echo $order_id ?>' target="_blank" class="btn btn-primary"><i class='fas fa-download'></i> Invoice</a>
                        <a href='download_order_receipt.php?order_id=<?php echo $order_id ?>' target="_blank" class="btn btn-primary"><i class='fas fa-download'></i> Order Receipt</a>
                    </div>

                </div>
                <div class="card-body shadow">
                    <table class="table table-bordered">

                        <tr>
                            <th>Order Id</th>
                            <td><?php echo $order_id ?></td>
                        </tr>
                        <tr>
                            <th>Razorpay Payment Id</th>
                            <td><?php echo $raz_pay_id ?></td>
                        </tr>


                        <tr>
                            <th>Dated</th>
                            <td><?php echo $con_d . ' ,  ' . $con_t ?></td>
                        </tr>

                    </table>
                    <table class="table table-bordered">
                        <tr>
                            <th class="text-center font-weight-bold bg-info text-white" colspan="2">User Details</th>
                        </tr>
                        <tr>
                            <th>User Id</th>
                            <td><?php echo $user_id ?></td>
                        </tr>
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
                        <tr>
                            <th>Address</th>
                            <td><?php echo $user_address ?></td>
                        </tr>
                    </table>
                    <table class="table table-bordered order-table">

                        <!-- <tr>
                            <th class="text-center text-info text-uppercase"><strong>Items </strong></th>
                        </tr> -->
                        <tr>
                            <th class="text-center font-weight-bold bg-info text-white">Product</th>
                            <th class="text-center font-weight-bold bg-info text-white">More<i class="invisible">_</i>Product</th>
                            <th class="text-center font-weight-bold bg-info text-white">Amount<i class="invisible">_</i>(INR)</th>
                        </tr>

                        <?php
                        $get_pro_data = fetch_data('product_orders', '*', "raz_order_id= '$order_id'");
                        if ($get_pro_data['row'] != 0) {
                            $total_amount = 0;
                            foreach ($get_pro_data['data'] as $order_data) {
                                $product_id = $order_data['product_id'];
                                $sub_cat_id = $order_data['sub_cat_id'];
                                $cake_weight = $order_data['cake_weight'];
                                $cake_flavour = $order_data['cake_flavour'];
                                $quantity = $order_data['quantity'];
                                $dl_date = $order_data['dl_date'];
                                $delivery_slot_id = $order_data['delivery_slot_id'];
                                $time_slot_id = $order_data['time_slot_id'];
                                $text_on_cake = $order_data['text_on_cake'];
                                $image_on_cake = $order_data['image_on_cake'];
                                $extra_items = $order_data['extra_items'];
                                $extra_items_qty = $order_data['extra_items_qty'];
                                $amount = $order_data['amount'];
                                $coupon = $order_data['coupon_code'];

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


                                $shipping_address_id = $order_data['shipping_address'];
                                $special_inst = $order_data['special_inst'];

                                // --------------------- Get sub category , category and navigation details -------------
                                if (get_num_row('define_sub_category', "product_id = '$product_id' and sub_cat_id = '$sub_cat_id'") == 0) {
                                    $sub_cat_data = fetch_data('sub_category', '*', "sub_cat_id = '$sub_cat_id'");
                                    $sub_cat_data_f = $sub_cat_data['data'];
                                } else {
                                    $sub_cat_data = fetch_data('define_sub_category', '*', "product_id = '$product_id' and sub_cat_id = '$sub_cat_id'");
                                    $sub_cat_data_f = $sub_cat_data['data'];
                                }


                                // $sub_cat_name = $sub_cat_data_f[0]['sub_cat_name'];
                                $nav_id = $sub_cat_data_f[0]['nav_id'];
                                // $category_id = $sub_cat_data_f[0]['cat_id'];

                                // $cat_name = get_category_name($category_id);

                                // ------------------- Get table name -------------
                                $table_name = return_table_name($nav_id);
                                // -------------------get path ----------------
                                $path = product_img_path($nav_id);
                                // ---------------------- Getting Product Details ----------------  

                                $product_details = fetch_data($table_name, '*', "product_id = '$product_id'");
                                $product_details_f = $product_details['data'];

                                $product_name = $product_details_f[0]['name'];
                                $product_main_pic = $product_details_f[0]['main_pic'];

                                $src = "../files/$path/$product_main_pic";
                        ?>
                                <tr>
                                    <td class="text-center font-weight-bold">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td>
                                                    <ul class="list-group">
                                                        <li class="list-group-item p-2 text-left d-flex"><img src="<?php echo $src ?>" height="100"></li>
                                                        <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Product Name </span> <span class="w-50 h-100 text-primary d-block"><?php echo $product_name ?></span> </li>
                                                        <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Product Id </span> <span class="w-50 h-100 text-primary d-block"><?php echo $product_id ?></span> </li>
                                                        <!-- <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Category </span> <span class="w-50 h-100 text-primary d-block"><?php echo $cat_name ?></span></li>
                                                        <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Sub-Category </span> <span class="w-50 h-100 text-primary d-block"><?php echo $sub_cat_name ?></span> </li> -->
                                                        <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Quantity </span> <span class="w-50 h-100 text-primary d-block"><?php echo $quantity ?></span> </li>
                                                        <?php
                                                        if ($nav_id == 5) {
                                                        ?>
                                                            <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Weight </span> <span class="w-50 h-100 text-primary d-block"><?php echo $cake_weight ?></span> </li>
                                                            <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Flavour</span> <span class="w-50 h-100 text-primary d-block"><?php echo $cake_flavour ?></span> </li>
                                                            <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Text </span> <span class="w-50 h-100 text-primary d-block"><?php echo $text_on_cake ?></span></li>
                                                            <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> File </span> <span class="w-50 h-100 text-primary d-block"><a href="#" class="text-primary" download>Download</a></span></li>
                                                        <?php
                                                        }
                                                        ?>
                                                    </ul>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="text-center font-weight-bold">
                                        <table class="table table-borderless">

                                            <?php
                                            $extra_items_arr = json_decode($extra_items, true);
                                            $extra_items_qty_arr = json_decode($extra_items_qty, true);
                                            $no_of_extra_items =  count($extra_items_arr);
                                            if ($no_of_extra_items != 0) {
                                                $m_pro_qty_index = 0;
                                                foreach ($extra_items_arr as $extra_item_single) {
                                                    $more_pro_id = $extra_item_single;
                                                    $get_more_pro_data = fetch_data('more_product', '*', "product_id = '$more_pro_id'");
                                                    $get_more_pro_data_f = $get_more_pro_data['data'];
                                                    $more_pro_name =   $get_more_pro_data_f[0]['name'];
                                                    $more_pro_img =   $get_more_pro_data_f[0]['img'];
                                                    $more_pro_category =   $get_more_pro_data_f[0]['cat_id'];

                                                    //  --------------- Get more pro cat name ------------
                                                    $more_pro_cat_name =  get_more_category_name($more_pro_category);
                                                    $more_pro_src = "../files/more_products/$more_pro_img";
                                            ?>

                                                    <tr>
                                                        <td>
                                                            <ul class="list-group">
                                                                <li class="list-group-item p-2 text-left d-flex"><img src="<?php echo $more_pro_src ?>" height="50"></li>
                                                                <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Product Name </span> <span class="w-50 h-100 text-primary d-block"><?php echo $more_pro_name ?></span> </li>
                                                                <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Product Id </span> <span class="w-50 h-100 text-primary d-block"><?php echo $more_pro_id  ?></span> </li>
                                                                <!-- <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Category </span> <span class="w-50 h-100 text-primary d-block"><?php echo $more_pro_cat_name  ?></span></li> -->
                                                                <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Quantity </span> <span class="w-50 h-100 text-primary d-block"><?php echo $extra_items_qty_arr[$m_pro_qty_index]  ?></span> </li>
                                                            </ul>

                                                        </td>
                                                    </tr>
                                            <?php
                                                    $m_pro_qty_index++;
                                                }
                                            }
                                            ?>




                                        </table>
                                    </td>

                                    <td class="text-center font-weight-bold"><?php echo IND_num_format($amount) ?></td>
                                </tr>

                            <?php

                            }
                            ?>
                            <?php
                            $get_shipping_price = fetch_data('ship_slot', '*', "col_id='$delivery_slot_id'");
                            $get_shipping_price_f = $get_shipping_price['data'];
                            $shipping_price = $get_shipping_price_f[0]['price'];
                            ?>

                            <tr>
                                <th class="text-center text-info text-uppercase" colspan="4"><strong> Amount </strong></th>
                            </tr>
                            <tr>
                                <th class="text-center text-uppercase pr-5"><span class="mr-3 text-success" style="font-size:13px"> Product Amount </span> </th>
                                <td>
                                    <?php
                                    echo IND_num_format($total_amount);
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <th class="text-center text-uppercase pr-5"><span class="mr-3 text-success" style="font-size:13px"> Delivery Slot Amount </span> </th>
                                <td>
                                    <?php
                                    echo IND_num_format($shipping_price);
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <th class="text-center text-uppercase pr-5"><span class="mr-3 text-success" style="font-size:13px"> Coupon Discount
                                        <?php
                                        if ($coupon_per != '') {
                                            echo   "<span class='text-info'>( $coupon )</span> ";
                                        }
                                        ?></span> </th>
                                <td>
                                    <?php
                                    if ($coupon_per != '') {
                                        echo $coupon_dis_amount = ($total_amount *  get_coupon_price($coupon_per)) / 100;
                                    } else {
                                        echo $coupon_dis_amount  = 0;
                                    }
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <th class="text-center text-uppercase pr-5"><span class="mr-3 text-success" style="font-size:13px"> Total Amount </span> </th>
                                <td>
                                    <?php
                                    echo IND_num_format($total_amount + $shipping_price - $coupon_dis_amount);
                                    ?>
                                </td>
                            </tr>
                    </table>

                    <table class="table table-bordered order-table">
                        <tr>
                            <th class="text-center text-info text-uppercase" colspan="2"><strong> Message </strong></th>
                            <th class="text-center text-info text-uppercase" colspan="2"><strong> Instructions </strong></th>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <?php echo $order_data['msg'] ?>
                                <a href="download_message.php?order_id=<?php echo $order_id ?>" style="font-size:15px" target="blank">Download</a>
                            </td>
                            <td colspan="2"><?php echo $order_data['special_inst'] ?></td>
                        </tr>
                        <tr>
                            <th class="text-center text-info text-uppercase" colspan="2"><strong> Shipping Address </strong></th>
                            <th class="text-center text-info text-uppercase" colspan="2"><strong> Delivery Slots </strong></th>
                        </tr>
                        <tr>
                            <?php
                            $get_shipping_address = fetch_data('user_shipping_add', '*', "col_id = '$shipping_address_id'");
                            $get_shipping_address_f = $get_shipping_address['data'];
                            $receiver_name  = $get_shipping_address_f[0]['receiver_prefix'] . '' . $get_shipping_address_f[0]['receiver_name'];
                            $ship_pincode = $get_shipping_address_f[0]['pincode'];
                            $dl_city = $get_shipping_address_f[0]['dl_city'];
                            $dl_address = $get_shipping_address_f[0]['dl_address'];
                            $shipping_phone = $get_shipping_address_f[0]['shipping_phone'];
                            $address_type = $get_shipping_address_f[0]['address_type'];
                            ?>
                            <td class="text-center font-weight-bold" colspan="2">
                                <ul class="list-group">
                                    <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Receiver's Name </span> <span class="w-50 h-100 text-primary d-block"><?php echo $receiver_name  ?></span> </li>
                                    <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Pincode </span> <span class="w-50 h-100 text-primary d-block"><?php echo $ship_pincode  ?></span> </li>
                                    <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> City </span> <span class="w-50 h-100 text-primary d-block"><?php echo $dl_city  ?></span> </li>
                                    <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Address </span> <span class="w-50 h-100 text-primary d-block"><?php echo $dl_address  ?></span> </li>
                                    <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Phone </span> <span class="w-50 h-100 text-primary d-block"><?php echo $shipping_phone  ?></span> </li>
                                    <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Address Type </span> <span class="w-50 h-100 text-primary d-block"><?php echo $address_type  ?></span> </li>
                                </ul>
                            </td>
                            <td class="text-center font-weight-bold" colspan="2">
                                <ul class="list-group">
                                    <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Date </span> <span class="w-50 h-100 text-primary d-block"><?php echo $dl_date  ?></span> </li>
                                    <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Slot </span> <span class="w-50 h-100 text-primary d-block"><?php echo slot_name($delivery_slot_id)  ?></span> </li>
                                    <li class="list-group-item p-2 text-left d-flex"> <span class="w-50 d-block pr-2"> Time Slot </span> <span class="w-50 h-100 text-primary d-block"><?php echo time_slot($time_slot_id)  ?></span> </li>
                                </ul>
                            </td>

                        </tr>
                        <tr>
                            <th class="text-center text-info text-uppercase" colspan="4"><strong> Order Status </strong></th>
                        <tr>
                            <th>Confirmed</th>
                            <td><strong class="text-success mr-2"> <?php echo ($order_status_f[0]['confirmed'] == 'Y') ? "YES" : "NO"   ?></strong> At : <?php echo $order_status_f[0]['confirmed_d']  ?>, <?php echo $order_status_f[0]['confirmed_t']  ?> </td>
                        </tr>
                        <tr>
                            <th>Processing</th>
                            <td><strong class="text-success mr-2"><?php echo ($order_status_f[0]['processing'] == 'Y') ? "YES" : "NO"   ?> </strong></td>
                        </tr>
                        <tr>
                            <th>Out For Delivery</th>
                            <td><strong class="text-success mr-2"><?php echo ($order_status_f[0]['out_for_delivery'] == 'Y') ? "YES" : "NO"   ?></strong> At : <?php echo $order_status_f[0]['out_for_delivery_d']  ?>, <?php echo $order_status_f[0]['out_for_delivery_t']  ?> </td>
                        </tr>
                        <tr>
                            <th>Delivered</th>
                            <td><strong class="text-success mr-2"><?php echo ($order_status_f[0]['delivered'] == 'Y') ? "YES" : "NO"   ?> </strong> At : <?php echo $order_status_f[0]['delivered_d']  ?>, <?php echo $order_status_f[0]['delivered_t']  ?> </td>
                        </tr>
                        <tr>
                            <th>Canceled</th>
                            <td><strong class="text-danger mr-2"><?php echo ($order_status_f[0]['cancelled'] == 'Y') ? "YES" : "NO"   ?> </strong> At : <?php echo $order_status_f[0]['cancelled_d']  ?>, <?php echo $order_status_f[0]['cancelled_t']  ?>, <?php echo $order_status_f[0]['cancelled_r']  ?> </td>
                        </tr>
                    <?php
                        }
                    ?>
                    </table>

                </div>

            </div>
        </div>
    </div>
</div>



<!-- ------------------------- Modal Tem--------------- -->


<div class="modal fade" id="Register-Institute" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header" style="background-color: #008080;">
                    <h5 class="modal-title text-light font-weight-bold">head</h5>
                    <button class="close text-light" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <i class="fas fa-times"></i>
                        </span>
                    </button>
                </div>
                <div class="modal-body">

                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>




<?php require('Common/Footer.php') ?>


</body>

</html>
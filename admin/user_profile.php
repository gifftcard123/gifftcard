<?php require('Common/Header.php') ?>
<?php
$user_id = $_GET['user_id'];
goback($user_id);
$get_data = fetch_data('users', '*', "user_id = '$user_id'");
$get_r  = $get_data['row'];
$get_f = $get_data['data'];
$user_name = $get_f[0]['name'];
$email = $get_f[0]['email'];
$phone = $get_f[0]['phone'];
$address = $get_f[0]['address'];
$dor = $get_f[0]['date'];
$tor = $get_f[0]['time'];
$wallet = $get_f[0]['wallet'];



// if (isset($_POST['add-money'])) {
//     $money = realEscape('money');
//     $new_wallet = $wallet + $money;
//     $update_field = "`wallet`='$new_wallet'";
//     if (update_data('users', $update_field, "user_id = '$user_id'")) {
//         $insert_col = "`user_id`, `amount`, `status`,`type`";
//         $insert_val = "'$user_id','$money','1','AddedByAdmin'";
//         insert('wallet_history', $insert_col, $insert_val);
//         SuccessFun('Money added successfully');
//     } else {
//         DangerFun('Failed to add money');
//     }
// }

?>

<div class="container-fluid">



    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">User Profile</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered" width="100%" cellspacing="0" id="Admi-Table">
                        <tbody>
                            <tr>
                                <td class="text-center text-info font-weight-bold">Full Name</td>
                                <td class="text-center"><?php echo $user_name ?></td>
                            </tr>
                            <tr>
                                <td class="text-center text-info font-weight-bold">Email</td>
                                <td class="text-center"> <?php echo $email ?></td>
                            </tr>
                            <tr>
                                <td class="text-center text-info font-weight-bold">Phone</td>
                                <td class="text-center"> <?php echo $phone ?></td>
                            </tr>
                           
                            <tr>
                                <td class="text-center text-info font-weight-bold">Date Of Registeration</td>
                                <td class="text-center"> <?php echo $dor ?></td>
                            </tr>
                            <tr>
                                <td class="text-center text-info font-weight-bold">Time Of Registeration</td>
                                <td class="text-center"> <?php echo $tor ?></td>
                            </tr>
                            <!-- <tr>
                                <td class="text-center text-info font-weight-bold">Wallet</td>
                                <td class="text-center"> <?php echo "Amount : Rs. " . $wallet ?>
                                    <button type="button" class="btn btn-primary float-right" onclick="show_modal('#add-money-model')">
                                        Add
                                    </button>
                                </td>
                            </tr> -->
                        </tbody>
                    </table>
                    <h6 class="text-center bg-info text-white font-weight-bold mt-3 mb-3 pt-3 pb-3">Shipping Addresses</h6>
                    <table class="table table-bordered DataTable w-100 ">
                        <thead>

                            <tr>
                                <th class="text-center">SR.NO.</th>
                                <th class="text-center">Receiver<i class="invisible">_</i>Name</th>
                                <th class="text-center">Contact</th>
                                <th class="text-center">Pincode</th>
                                <th class="text-center">Delivery<i class="invisible">_</i>City</th>
                                <th class="text-center">Delivery<i class="invisible">_</i>Address</th>
                                <th class="text-center">Address<i class="invisible">_</i>Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $get_ship_data = fetch_data('user_shipping_add', "*", "user_id = '$user_id'");
                            $get_ship_r = $get_ship_data['row'];
                            $get_ship_f = $get_ship_data['data'];
                            if ($get_ship_r != 0) {
                                foreach ($get_ship_f as $sr => $ship_add_data) {
                                    $receiver_name = $ship_add_data['receiver_prefix'] . ' ' . $ship_add_data['receiver_name'];
                                    $pincode = $ship_add_data['pincode'];
                                    $dl_city = $ship_add_data['dl_city'];
                                    $dl_address = $ship_add_data['dl_address'];
                                    $shipping_phone = $ship_add_data['shipping_phone'];
                                    $address_type = $ship_add_data['address_type'];
                            ?>

                                    <tr>
                                        <td class="text-center"><?php echo $sr + 1 ?></td>
                                        <td class="text-center"><?php echo $receiver_name ?></td>
                                        <td class="text-center"><?php echo $shipping_phone ?></td>
                                        <td class="text-center"><?php echo $pincode ?></td>
                                        <td class="text-center"><?php echo $dl_city ?></td>
                                        <td class="text-center"><?php echo $dl_address ?></td>
                                        <td class="text-center"><?php echo $address_type ?></td>
                                    </tr>
                            <?php
                                }
                            }
                            ?>

                        </tbody>
                    </table>
                    <h6 class="text-center bg-info text-white font-weight-bold mt-5 mb-3 pt-3 pb-3">Orders</h6>
                    <table class="table table-bordered DataTable" width="100%" cellspacing="0" id="Admi-Table">
                        <thead>
                            <tr>
                                <th class="text-center">Order<i class="invisible">_</i>ID</th>
                                <th class="text-center">Date<i class="invisible">_</i>&<i class="invisible">_</i>Time</th>

                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $get_order_data = fetch_data('orders_status', '*', "user_id = '$user_id' order by col_id desc");
                            // EchoPre($get_order_data);
                            $get_order_data_r = $get_order_data['row'];
                            $get_order_data_f = $get_order_data['data'];
                            if ($get_order_data_r != 0) {
                                foreach ($get_order_data_f as $order_data) {
                                    $order_id = $order_data['raz_order_id'];
                                    $confirmed_d = $order_data['placed_d'];
                                    $confirmed_t = $order_data['placed_t'];

                            ?>
                                    <tr>
                                        <td class="text-center"><?php echo $order_id ?> </td>
                                        <td class="text-center"><?php echo $confirmed_d . ', ' . $confirmed_t ?> </td>
                                        <td class="text-center">
                                            <div class='dropdown no-arrow'>
                                                <a class='dropdown-toggle' href='#' role='button' id='dropdownMenuLink' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                                    <i class='fas fa-ellipsis-v fa-sm fa-fw text-gray-400'></i>
                                                </a>
                                                <div class='dropdown-menu dropdown-menu-right shadow animated--fade-in' aria-labelledby='dropdownMenuLink'>
                                                    <div class='dropdown-header'>Action</div>
                                                    <a class='dropdown-item' href='order_information.php?order_id=<?php echo $order_id ?>'><i class='fas fa-eye'></i> View</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                            <?php
                                }
                            }
                            ?>
                        </tbody>
                    </table>



                </div>
            </div>
        </div>
    </div>


</div>


<div class="modal fade" id="add-money-model" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">

            <div class="modal-header" style="background-color: #008080;">
                <h5 class="modal-title text-light font-weight-bold">Add Money</h5>
                <button class="close text-light" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <i class="fas fa-times"></i>
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post">
                    <div class="container">
                        <div class="row">
                            <!-- <div class="col-12 error-box"></div>
                            <div class="col-12  mb-3">
                                <input type="hidden" name="user_id" id="user_id" value="<?php echo $user_id ?>">
                                <input type="number" name="money" id="add-money-input" class="form-control" required placeholder="Enter the amount">
                            </div>
                            <div class="col-12 text-center">
                                <button type="button" class="btn btn-info" id="add-money">Proceed</button>
                            </div> -->

                            <div class="col-12 mb-3">
                                <input type="number" name="money" class="form-control" required placeholder="Enter the amount">
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" name="add-money" class="btn btn-info">Proceed</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>



<?php require('Common/Footer.php') ?>


</body>

</html>
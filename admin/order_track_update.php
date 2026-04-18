<?php require('Common/Header.php') ?>
<?php
$order_id = $_GET['order_id'];
goback($order_id);

$get_data = fetch_data('orders_status', '*', "raz_order_id='$order_id'");
$get_r = $get_data['row'];
if ($get_r == 0) {
    echo "<script>window.history.back()</script>";
} else {
    $get_f = $get_data['data'];
}

$user_id = $get_f[0]['user_id'];

$get_user_data = fetch_data('users', '*', "user_id = '$user_id'");
if ($get_user_data['row'] != 0) {
    $get_user_data_f = $get_user_data['data'];
    $user_email = $get_user_data_f[0]['email'];
    $user_phone = $get_user_data_f[0]['phone'];
} else {
    $user_email = '';
    $user_phone = '';
}

if (isset($_POST['enable_processing'])) {
    $col_id = realEscape('col_id');
    // $receiver = $user_email;
    // $body = "<h3>Your order is in process</h3>";
    // $sub = "Order Status";

    $fileds = "`processing`='Y'";
    if (update_data('orders_status', $fileds, "raz_order_id= '$order_id' and col_id = '$col_id'")) {
        // send_mail($receiver, $body, $sub);
        SuccessFun("Status Updated Successfully");
        echo "<script>window.location.reload()</script>";
    } else {
        DangerFun('Failed To Update Status');
    }
}

if (isset($_POST['confirmed_order'])) {
    $col_id = realEscape('col_id');
    $status = realEscape('status');
    $date = realEscape('date');
    $time = realEscape('time');



    $new_date = date_format(date_create($date), 'd-M-Y');
    $new_time = date_format(date_create($time), 'g:i A');

    // echo $new_time;


    $fileds = "
    `confirmed` = '$status',
    `confirmed_d` = '$new_date',
    `confirmed_t`  = '$new_time'
    ";


    if (update_data('orders_status', $fileds, "raz_order_id= '$order_id' and col_id = '$col_id'")) {
        // send_mail($receiver, $body, $sub);
        SuccessFun("Status Updated Successfully");
        echo "<script>window.location.reload()</script>";
    } else {
        DangerFun('Failed To Update Status');
    }
}

if (isset($_POST['out_for_delivery'])) {
    $col_id = realEscape('col_id');
    $date = realEscape('date');
    $time = realEscape('time');
    $length = realEscape('length');
    $breath = realEscape('breath');
    $height = realEscape('height');
    $weight = realEscape('weight');


    $new_date = date_format(date_create($date), 'd-M-Y');
    $new_time = date_format(date_create($time), 'g:i A');

    $fileds = "
   `out_for_delivery` = 'Y',
   `out_for_delivery_d` = '$new_date',
   `out_for_delivery_t`  = '$new_time'
   ";
    $token = validShipRocketToken();
    placeShipRocketOrder($token, $order_id, $length , $breath , $height , $weight);

    $receiver = $user_email;
    $body = "<h3>Your order has been out for delivery</h3>";
    $sub = "Order Status";

    if (update_data('orders_status', $fileds, "raz_order_id= '$order_id' and col_id = '$col_id'")) {
        // send_mail($receiver, $body, $sub);
        SuccessFun("Status Updated Successfully");
        echo "<script>window.location.reload()</script>";
    } else {
        DangerFun('Failed To Update Status');
    }
}


if (isset($_POST['delivered'])) {
    $col_id = realEscape('col_id');
    $date = realEscape('date');
    $time = realEscape('time');

    $new_date = date_format(date_create($date), 'd-M-Y');
    $new_time = date_format(date_create($time), 'g:i A');

    // echo $new_time;



    $fileds = "
   `delivered` = 'Y',
   `delivered_d` = '$new_date',
   `delivered_t`  = '$new_time'
   ";

    $receiver = $user_email;
    $body = "<h3>Your has been delivered</h3>";
    $sub = "Order Status";

    if (update_data('orders_status', $fileds, "raz_order_id= '$order_id' and col_id = '$col_id'")) {
        // send_mail($receiver, $body, $sub);
        SuccessFun("Status Updated Successfully");
        echo "<script>window.location.reload()</script>";
    } else {
        DangerFun('Failed To Update Status');
    }
}




?>

<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center" style="width:300px">Order Tracking Update</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <table class="table table-bordered">
                                <tr>
                                    <td class="font-weight-bold text-center">Order Id</td>
                                    <td class="text-center"><?php echo $order_id ?></td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold text-center">User Id</td>
                                    <td class="text-center"><a href="user_profile.php?user_id=<?php echo $user_id ?> "><?php echo $user_id ?></a></td>
                                </tr>
                            </table>
                        </div>

                    </div>
                    <?php
                    foreach ($get_f as $order_details) {
                    ?>

                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-info text-md-left text-center" style="width:300px">Product Id :- <?php echo $order_details['product_id'] ?></h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <?php
                                        if ($order_details['placed'] == 'Y' && $order_details['confirmed'] != 'Y' && $order_details['cancelled'] != 'Y' && $order_details['delivered'] != 'Y' && $order_details['out_for_delivery'] != 'Y') {
                                            echo " <div class='alert alert-info' role='alert'><strong>Order has been Placed</strong> </div>";
                                        } else if ($order_details['placed'] == 'Y' && $order_details['confirmed'] == 'Y' && $order_details['cancelled'] != 'Y' && $order_details['delivered'] != 'Y' && $order_details['out_for_delivery'] != 'Y') {
                                            echo " <div class='alert alert-info' role='alert'><strong>Order has been confirmed</strong> </div>";
                                        } else if ($order_details['placed'] == 'Y' && $order_details['confirmed'] == 'Y' && $order_details['processing'] == 'Y' && $order_details['cancelled'] != 'Y' && $order_details['delivered'] != 'Y' && $order_details['out_for_delivery'] != 'Y') {
                                            echo " <div class='alert alert-info' role='alert'><strong>Order has been Under Process</strong> </div>";
                                        } elseif ($order_details['confirmed'] == 'Y' && $order_details['cancelled'] == 'Y') {
                                            echo " <div class='alert alert-danger' role='alert'><strong>Order has been cancelled</strong> </div>";
                                        } elseif ($order_details['confirmed'] == 'Y' && $order_details['cancelled'] != 'Y' && $order_details['delivered'] != 'Y' && $order_details['out_for_delivery'] == 'Y') {
                                            echo " <div class='alert alert-warning' role='alert'><strong>Order has been out for delivery</strong> </div>";
                                        } elseif ($order_details['confirmed'] == 'Y' && $order_details['cancelled'] != 'Y' && $order_details['delivered'] == 'Y' && $order_details['out_for_delivery'] == 'Y') {
                                            echo " <div class='alert alert-success' role='alert'><strong>Order has been delivered</strong> </div>";
                                        } elseif ($order_details['confirmed'] == 'N') {
                                            echo "<div class='alert alert-danger' role='alert'><strong>Order Has been Not Acknowledged Or Rejected</strong></div>";
                                        }
                                        ?>
                                    </div>
                                    <?php
                                    $placed = $order_details['placed'];
                                    $placed_d = $order_details['placed_d'];
                                    $placed_t = $order_details['placed_t'];
                                    if ($placed == 'Y') {
                                    ?>
                                        <div class="col-lg-6 mb-3">
                                            <form method="POST">
                                                <input type="hidden" name="col_id" value="<?php echo $order_details['col_id'] ?>">
                                                <div class="card">
                                                    <div class="card-header bg-info pb-0">
                                                        <h5 class="text-white h6 text-center font-weight-bold">Order Placed</h5>
                                                    </div>
                                                    <div class="card-body text-center">
                                                        <div class="list-group">
                                                            <div class="d-flex w-100 justify-content-center">
                                                                <h5 class="mb-1 h6 text-success font-weight-bold">Order has been placed</h5>
                                                            </div>
                                                            <p class="mb-1"><?php echo $order_details['placed_d'] . ', ' . $order_details['placed_t'] ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    <?php
                                    }
                                    ?>
                                    <?php
                                    $cancelled = $order_details['cancelled'];
                                    $cancelled_d = $order_details['cancelled_d'];
                                    $cancelled_t = $order_details['cancelled_t'];
                                    $cancelled_r = $order_details['cancelled_r'];
                                    if ($cancelled == 'Y') {
                                    ?>
                                        <div class="col-lg-6 mb-3">
                                            <form method="POST">
                                                <input type="hidden" name="col_id" value="<?php echo $order_details['col_id'] ?>">
                                                <div class="card">
                                                    <div class="card-header bg-info pb-0">
                                                        <h5 class="text-white h6 text-center font-weight-bold">Cancelled</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="list-group">
                                                            <div class="d-flex w-100 justify-content-between">
                                                                <h5 class="mb-1 h6 text-danger font-weight-bold">Order has been cancelled</h5>
                                                            </div>
                                                            <p class="mb-1"><?php echo $cancelled_d . ', ' . $cancelled_t ?></p>
                                                            <p class="mb-1"><?php echo $cancelled_r ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    <?php
                                    } else if ($order_details['confirmed'] == 'N') {
                                    ?>
                                        <div class="col-lg-6 mb-3">
                                            <form method="POST">
                                                <input type="hidden" name="col_id" value="<?php echo $order_details['col_id'] ?>">
                                                <div class="card">
                                                    <div class="card-header bg-info pb-0">
                                                        <h5 class="text-white h6 text-center font-weight-bold">Acknowledge Order</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="list-group">
                                                            <div class="d-flex w-100 justify-content-between">
                                                                <h5 class="mb-1 h6 text-danger font-weight-bold">Order has been Rejected</h5>
                                                            </div>
                                                            <p class="mb-1"><?php echo $order_details['confirmed_d'] . ', ' . $order_details['confirmed_t'] ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <?php
                                    } else {
                                        if ($order_details['confirmed'] == 'Y') {
                                        ?>
                                            <div class="col-lg-6 mb-3">
                                                <form method="POST">
                                                    <input type="hidden" name="col_id" value="<?php echo $order_details['col_id'] ?>">
                                                    <div class="card">
                                                        <div class="card-header bg-info pb-0">
                                                            <h5 class="text-white h6 text-center font-weight-bold">Acknowledge Order</h5>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="list-group">
                                                                <div class="d-flex w-100 justify-content-between">
                                                                    <h5 class="mb-1 h6 text-success font-weight-bold">Order has been Confirmed</h5>
                                                                </div>
                                                                <p class="mb-1"><?php echo $order_details['confirmed_d'] . ', ' . $order_details['confirmed_t'] ?></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <div class="col-lg-6 mb-3">
                                                <form method="POST">
                                                    <input type="hidden" name="col_id" value="<?php echo $order_details['col_id'] ?>">
                                                    <div class="card">
                                                        <div class="card-header bg-info pb-0">
                                                            <h5 class="text-white h6 text-center font-weight-bold">Acknowledge Order</h5>
                                                        </div>
                                                        <div class="card-body">
                                                            <select class="form-select form-control mb-3" aria-label="Default select example" name="status">
                                                                <option value="Y">Acknowledge</option>
                                                                <option value="N">Not Acknowledge</option>
                                                            </select>
                                                            <input type="date" name="date" class="form-control mb-3" required>
                                                            <input type="time" name="time" class="form-control mb-3" required>
                                                        </div>
                                                        <div class="card-footer text-center">
                                                            <button type="submit" name="confirmed_order" class="btn btn-info">Save</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                        <?php
                                        if (($order_details['out_for_delivery'] == 'Y')) {
                                        ?>

                                            <div class="col-lg-12 mb-3">
                                                <form method="POST">
                                                    <input type="hidden" name="col_id" value="<?php echo $order_details['col_id'] ?>">
                                                    <div class="card">
                                                        <div class="card-header bg-info pb-0">
                                                            <h5 class="text-white h6 text-center font-weight-bold">Order Processing</h5>
                                                        </div>
                                                        <div class="card-body text-center">
                                                            <div class="list-group">
                                                                <div class="d-flex w-100 justify-content-center">
                                                                    <h5 class="mb-1 h6 text-success font-weight-bold">Order Processed</h5>
                                                                </div>
                                                                <p class="mb-1">This order has been processed</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <div class="col-lg-12 mb-3">
                                                <form method="POST">
                                                    <input type="hidden" name="col_id" value="<?php echo $order_details['col_id'] ?>">
                                                    <div class="card">
                                                        <div class="card-header bg-info pb-0">
                                                            <h5 class="text-white h6 text-center font-weight-bold">Order Processing</h5>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="list-group">
                                                                <?php
                                                                if ($order_details['processing'] == 'Y') {
                                                                ?>
                                                                    <div class="d-flex w-100 justify-content-between">
                                                                        <h5 class="mb-1 h6 font-weight-bold text-success">Under Process</h5>
                                                                    </div>
                                                                    <p class="mb-1">
                                                                        This order is in under process
                                                                    </p>
                                                                <?php
                                                                } else {
                                                                ?>
                                                                    <div class="d-flex w-100 justify-content-center">
                                                                        <h5 class="mb-1 h6 text-dark font-weight-bold">Enable Processing</h5>
                                                                    </div>
                                                                    <p class="mb-1 d-flex justify-content-center">
                                                                        <label for="enable_process"><button type="submit" name="enable_processing" class="btn btn-danger m-0"><i class="fa fa-toggle-off"></i></button></label>
                                                                    </p>
                                                                <?php
                                                                }
                                                                ?>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                        <?php
                                        if ($order_details['out_for_delivery'] == 'Y') {
                                        ?>
                                            <div class="col-lg-6 mb-3">
                                                <form method="POST">
                                                    <input type="hidden" name="col_id" value="<?php echo $order_details['col_id'] ?>">
                                                    <div class="card">
                                                        <div class="card-header bg-info pb-0">
                                                            <h5 class="text-white h6 text-center font-weight-bold">Out For Delivery</h5>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="list-group">
                                                                <div class="d-flex w-100 justify-content-between">
                                                                    <h5 class="mb-1 h6 text-success font-weight-bold">Order has been out for delivery</h5>
                                                                </div>
                                                                <p class="mb-1"><?php echo $order_details['out_for_delivery_d'] . ', ' . $order_details['out_for_delivery_t'] ?></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <div class="col-lg-6 mb-3">
                                                <form method="POST">
                                                    <input type="hidden" name="col_id" value="<?php echo $order_details['col_id'] ?>">
                                                    <div class="card">
                                                        <div class="card-header bg-info pb-0">
                                                            <h5 class="text-white h6 text-center font-weight-bold">Out For Delivery</h5>
                                                        </div>
                                                        <div class="card-body">
                                                            <input type="date" name="date" class="form-control mb-3" required>
                                                            <input type="time" name="time" class="form-control mb-3" required>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <input type="text" name="length" class="form-control mb-3" required placeholder="Package Length">
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <input type="text" name="breath" class="form-control mb-3" required placeholder="Package Breath">
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <input type="text" name="height" class="form-control mb-3" required placeholder="Package Height">
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <input type="text" name="weight" class="form-control mb-3" required placeholder="Package Weight">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="card-footer text-center">
                                                            <button type="submit" name="out_for_delivery" class="btn btn-info">Save</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                        <?php
                                        if ($order_details['delivered'] == 'Y') {
                                        ?>
                                            <div class="col-lg-6 mb-3">
                                                <form method="POST">
                                                    <input type="hidden" name="col_id" value="<?php echo $order_details['col_id'] ?>">
                                                    <div class="card">
                                                        <div class="card-header bg-info pb-0">
                                                            <h5 class="text-white h6 text-center font-weight-bold">Delivered</h5>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="list-group">
                                                                <div class="d-flex w-100 justify-content-between">
                                                                    <h5 class="mb-1 h6 text-success font-weight-bold">Order has been delivered</h5>
                                                                </div>
                                                                <p class="mb-1"><?php echo $order_details['delivered_d'] . ', ' . $order_details['delivered_t'] ?></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <div class="col-lg-6 mb-3">
                                                <form method="POST">
                                                    <input type="hidden" name="col_id" value="<?php echo $order_details['col_id'] ?>">
                                                    <div class="card">
                                                        <div class="card-header bg-info pb-0">
                                                            <h5 class="text-white h6 text-center font-weight-bold">Delivered</h5>
                                                        </div>
                                                        <div class="card-body">
                                                            <input type="date" name="date" class="form-control mb-3" required>
                                                            <input type="time" name="time" class="form-control mb-3" required>
                                                        </div>
                                                        <div class="card-footer text-center">
                                                            <button type="submit" name="delivered" class="btn btn-info">Save</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>

                                    <?php
                                        }
                                    }
                                    ?>

                                </div>
                            </div>
                        </div>

                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

</div>






<?php require('Common/Footer.php') ?>


</body>

</html>
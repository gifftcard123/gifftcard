<?php require('Common/Header.php') ?>
<?php
$order_id = $_GET['order_id'];
goback($order_id);

// -------------------- Getting Order status --------------

$order_status = fetch_data('order_giftcards', '*', "order_id = '$order_id' ");
$order_status_r = $order_status['row'];
$order_status_f = $order_status['data'];

if ($order_status_r == 0) {
    echo "<script>window.history.back()</script>";
} else {
    $brand_code = $order_status_f[0]['brand_code'];
    $card_name = $order_status_f[0]['card_name'];
    $quantity = $order_status_f[0]['quantity'];
    $discount = $order_status_f[0]['discount'];
    $card_value = $order_status_f[0]['card_value'];
    $issued_at = $order_status_f[0]['issued_at'];
    $issued = date("d M Y, h:i A", strtotime($issued_at));
}


$get_user_data = fetch_data('orders', '*', "order_id = '$order_id'");
$get_user_data_r = $get_user_data['row'];
$get_user_data_f = $get_user_data['data'];

$user_id= $get_user_data_f[0]['user_id'];



$get_order_data = fetch_data('users', "*", "user_id = '$user_id' limit 1");
$get_order_data_f = $get_order_data['data'];
$user_name = $get_order_data_f[0]['name'];
$user_email = $get_order_data_f[0]['email'];
$user_phone = $get_order_data_f[0]['phone'];



$get_card_data = fetch_data('card_codes', '*', "order_id = '$order_id'");
$get_card_data_r = $get_card_data['row'];
$get_card_data_f = $get_card_data['data'];

$card_code= $get_card_data_f[0]['card_code'];
$card_pin= $get_card_data_f[0]['card_pin'];
$expiry= $get_card_data_f[0]['expiry'];

// --- Format card_code: show only last 4 digits ---
if (!empty($card_code)) {
    // Example: "1234567890123456" → "************3456"
    $visible_digits = 4;
    $masked_part = str_repeat('*', max(0, strlen($card_code) - $visible_digits));
    $card_code_display = $masked_part . substr($card_code, -$visible_digits);
} else {
    $card_code_display = 'N/A';
}

// --- Mask card_pin completely ---
if (!empty($card_pin)) {
    $card_pin_display = str_repeat('*', strlen($card_pin)); // e.g. ****
} else {
    $card_pin_display = 'N/A';
}

// expiry as-is (optional: format it)
$expiry_display = !empty($expiry) ? date("d/m/Y", strtotime($expiry)) : 'N/A';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Order Details</h6>
                    <div>
                        <form method="POST" id="send_mail" onsubmit="uploadData('send_mail', 'isset_send_mail', event)">
                            <input type="hidden" name="user_email" value="<?php echo $user_email; ?>">
                            <input type="hidden" name="user_name" value="<?php echo $user_name; ?>">
                            <input type="hidden" name="card_no" value="<?php echo $card_code; ?>">
                            <input type="hidden" name="card_pin" value="<?php echo $card_pin; ?>">
                            <input type="hidden" name="expiry" value="<?php echo $expiry; ?>">
                            <input type="hidden" name="card_value" value="<?php echo $card_value; ?>">
                            <button type="submit" name="send" class="btn btn-primary"><i class='fas fa-envelope'></i> Send Mail</button>
                        </form>
                        <!-- <a href='download_order_receipt.php?order_id=<?php echo $order_id ?>' target="_blank" class="btn btn-primary"><i class='fas fa-download'></i> Order Receipt</a> -->
                    </div>
                </div>
                <div class="card-body shadow">
                    <table class="table table-bordered">
                        <tr>
                            <th>Order Id</th>
                            <td><?php echo $order_id ?></td>
                        </tr>
                        <tr>
                            <th> User Name</th>
                            <td><?php echo $user_name ?></td>
                        </tr>
                         <tr>
                            <th> Eamil</th>
                            <td><?php echo $user_email ?></td>
                        </tr>
                         <tr>
                            <th>Phone</th>
                            <td><?php echo $user_phone ?></td>
                        </tr>
                       
                       
                    </table>
                    <table class="table table-bordered">
                        <tr>
                            <th class="text-center font-weight-bold bg-info text-white" colspan="2">Order Details</th>
                        </tr>
                        <tr>
                            <th>Brand Code</th>
                            <td><?php echo $brand_code ?></td>
                        </tr>
                        <tr>
                            <th>Card Name</th>
                            <td><?php echo $card_name ?></td>
                        </tr>
                        <tr>
                            <th>Quantity</th>
                            <td><?php echo $quantity ?></td>
                        </tr>
                        <tr>
                            <th>Discount</th>
                            <td><?php echo $discount ?>%</td>
                        </tr>
                        <tr>
                            <th>Card Value</th>
                            <td><?php echo $card_value ?></td>
                        </tr>
                        <tr>
                            <th>Issued At</th>
                            <td><?php echo $issued ?></td>
                        </tr>
                    </table>
                    

                    <table class="table table-bordered">
                        <tr>
                            <th class="text-center font-weight-bold bg-info text-white" colspan="2">Card Details</th>
                        </tr>
                        <tr>
                            <th>Card Number</th>
                            <td><?php echo $card_code_display ?></td>
                        </tr>
                        <tr>
                            <th>Card Pin</th>
                            <td><?php echo $card_pin_display ?></td>
                        </tr>
                        <tr>
                            <th>Expiry</th>
                            <td><?php echo $expiry_display?></td>
                        </tr>
                       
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
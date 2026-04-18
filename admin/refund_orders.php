<?php require('Common/Header.php') ?>

<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Refund Create </h6>

                </div>
                <div class="card-body">
                    <table class="table table-bordered DataTable" width="100%" cellspacing="0" id="Admi-Table">
                        <thead>
                            <tr>
                                <th class="text-center">Order<i class="invisible">_</i>ID</th>
                                <th class="text-center">User<i class="invisible">_</i>ID</th>
                                <th class="text-center">Transaction<i class="invisible">_</i>ID</th>
                                <th class="text-center">Payble<i class="invisible">_</i>Amount</th>
                                <th class="text-center">Refund<i class="invisible">_</i>ID</th>
                                <th class="text-center">Refund<i class="invisible">_</i>Status</th>
                                <th class="text-center">Date<i class="invisible">_</i>&<i class="invisible">_</i>Time</th>

                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $get_order_data = fetch_data('orders', "*", "payment_status='refunded' ORDER BY id DESC");

                            $get_order_data_r = $get_order_data['row'];
                            $get_order_data_f = $get_order_data['data'];
                            if ($get_order_data_r != 0) {
                                foreach ($get_order_data_f as $order_data) {
                                    $order_id = $order_data['order_id'];
                                    $user_id = $order_data['user_id'];
                                    $amount = $order_data['total_amount'];
                                    $refund_id = $order_data['refund_id'];
                                    $refund_status = $order_data['refund_status'];
                                    $datetime = $order_data['created_at'];
                                    $formatted = date("d M Y, h:i A", strtotime($datetime));

                                    
                                           // 🔹 Payment table se transaction id
            $fetch_payment = fetch_data(
                'payment_logs',
                'payment_session_id',
                "order_id = '$order_id' limit 1"
            );

            $transaction_id = ($fetch_payment['row'] > 0)
                ? $fetch_payment['data'][0]['payment_session_id']
                : 'N/A';

                            ?>

                                    <tr>
                                        <td class="text-center"><?php echo $order_id ?> </td>
                                        <td class="text-center"><?php echo $user_id ?> </td>
                                        <td class="text-center" style="max-width:250px; white-space: normal; word-break: break-all; "><?php echo $transaction_id; ?></td>
                                         <td class="text-center"><?php echo $amount ?> </td>
                                          <td class="text-center"><?php echo $refund_id ?> </td>
                                          <td class="text-center"><?php echo $refund_status ?> </td>
                                        <td class="text-center"><?php echo $formatted ?> </td>
                                        <td class="text-center">
                                            <div class='dropdown no-arrow'>
                                                <a class='dropdown-toggle' href='#' role='button' id='dropdownMenuLink' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                                    <i class='fas fa-ellipsis-v fa-sm fa-fw text-gray-400'></i>
                                                </a>
                                                <div class='dropdown-menu dropdown-menu-right shadow animated--fade-in' aria-labelledby='dropdownMenuLink'>
                                                    <div class='dropdown-header'>Action</div>
                                                    <a class='dropdown-item' href='failed_order_information.php?order_id=<?php echo $order_id ?>'><i class='fas fa-eye'></i> View</a>
                                                    <!--<a class='dropdown-item' target="blank" href='download_order_invoice.php?order_id=<?php echo $order_id ?>'><i class='fas fa-download'></i> Invoice</a>
                                                    <a class='dropdown-item' target="blank" href='download_order_receipt.php?order_id=<?php echo $order_id ?>'><i class='fas fa-download'></i> Order Receipt</a>-->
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

<?php require('Common/Footer.php') ?>

</body>

</html>
<?php
session_start();
require('../php_helper.php');
?>
<!doctype html>
<html lang="en">

<head>
    <title>Order Report</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
    <div class="container-fluid mt-4 mb-4">
        <div class="card">
            <div class="card-header">
                <button class="btn btn-primary" onclick="Export('order', 'order-report')">Download</button>
            </div>
            <div class="card-body overflow-auto">
                <table class="table table-bordered table-responsive" id="order">
                    <tr>

                        <th class="text-center">Razorpay<i class="invisible">_</i>Order<i class="invisible">_</i>Id</th>
                        <th class="text-center">Razorpay<i class="invisible">_</i>Payment<i class="invisible">_</i>Id</th>
                        <th class="text-center">User<i class="invisible">_</i>Id</th>
                        <th class="text-center">Confirmed<i class="invisible">_</i>Date</th>
                        <th class="text-center">Confirmed<i class="invisible">_</i>Time</th>
                        <th class="text-center">Out<i class="invisible">_</i>For<i class="invisible">_</i>Delivery<i class="invisible">_</i>Date</th>
                        <th class="text-center">Out<i class="invisible">_</i>For<i class="invisible">_</i>Delivery<i class="invisible">_</i>Time</th>
                        <th class="text-center">Delivered<i class="invisible">_</i>Date</th>
                        <th class="text-center">Delivered<i class="invisible">_</i>Time</th>
                        <th class="text-center">Cancelled<i class="invisible">_</i>Date</th>
                        <th class="text-center">Cancelled<i class="invisible">_</i>Time</th>
                        <th class="text-center">Cancelled<i class="invisible">_</i>Reason</th>
                        <th class="text-center">Amount</th>
                    </tr>
                    <?php
                    $_SESSION['order_report_year'];
                    $_SESSION['order_report_month'];

                    $get_data = fetch_data('orders_status', '*', "year = '$_SESSION[order_report_year]'");
                    $get_data_f = $get_data['data'];
                    if ($get_data['row'] != 0) {
                        foreach ($_SESSION['order_report_month'] as $month) {
                            foreach ($get_data_f as $order) {
                                $date = $order['confirmed_d'];
                                $order_id  = $order['raz_order_id'];
                                $get_amount = fetch_data('product_orders', '*', "raz_order_id = '$order_id' limit 1");
                                $get_amount_f = $get_amount['data'];
                                $amount =  $get_amount_f[0]['amount'];
                                $month_from_date = date_format(date_create($date), 'F');
                                if ($month_from_date == $month) {
                    ?>
                                    <tr>

                                        <td class="text-center"><?php echo $order['raz_order_id'] ?></td>
                                        <td class="text-center"><?php echo $order['raz_pay_id'] ?></td>
                                        <td class="text-center"><?php echo $order['user_id'] ?></td>
                                        <td class="text-center"><?php echo $order['confirmed_d'] ?></td>
                                        <td class="text-center"><?php echo $order['confirmed_t'] ?></td>
                                        <td class="text-center"><?php echo $order['out_for_delivery_d'] ?></td>
                                        <td class="text-center"><?php echo $order['out_for_delivery_t'] ?></td>
                                        <td class="text-center"><?php echo $order['delivered_d'] ?></td>
                                        <td class="text-center"><?php echo $order['delivered_t'] ?></td>
                                        <td class="text-center"><?php echo $order['cancelled_d'] ?></td>
                                        <td class="text-center"><?php echo $order['cancelled_t'] ?></td>
                                        <td class="text-center"><?php echo $order['cancelled_r'] ?></td>
                                        <td class="text-center"><?php echo  $amount ?></td>
                                    </tr>
                    <?php
                                }
                            }
                        }
                    }
                    ?>
                </table>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.min.js">
    </script>
    <script src="js/tabletoexcel.js"></script>
    <script>
        function Export($table, filename) {
            var table2excel = new Table2Excel();
            table2excel.export(document.getElementById($table), filename);
        }
    </script>
</body>

</html>
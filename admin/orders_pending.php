<?php require('Common/Header.php') ?>


<div class="container-fluid">



    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Not Acknowledge Orders</h6>

                </div>

                <div class="card-body">

                    <table class="table table-bordered DataTable" width="100%" cellspacing="0" id="Admi-Table">
                        <thead>
                            <tr>
                                <th class="text-center">Order<i class="invisible">_</i>ID</th>
                                <th class="text-center">User<i class="invisible">_</i>ID</th>
                                <th class="text-center">Order<i class="invisible">_</i>Status</th>
                                <th class="text-center">Date<i class="invisible">_</i>&<i class="invisible">_</i>Time</th>

                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $get_order_data = fetch_data('orders_status', "DISTINCT raz_order_id", "`placed`='Y' AND `confirmed`!='Y' AND `confirmed`!='N' AND `processing`!='Y' AND `out_for_delivery`!='Y'  AND `delivered`!='Y' AND `cancelled` != 'Y' order by col_id DESC");

                            $get_order_data_r = $get_order_data['row'];
                            $get_order_data_f = $get_order_data['data'];
                            $order_status = '';
                            $date = '';
                            $time = '';
                            if ($get_order_data_r != 0) {
                                foreach ($get_order_data_f as $order_id_data) {
                                    $order_id = $order_id_data['raz_order_id'];
                                    $fetch_order =  fetch_data('orders_status', '*', "raz_order_id = '$order_id' limit 1");
                                    $order_data = $fetch_order['data'][0];
                                    include('show_order_status.php');
                                    $user_id = $order_data['user_id'];


                            ?>

                                    <tr>
                                        <td class="text-center"><?php echo $order_id ?> </td>
                                        <td class="text-center"> <a href="user_profile.php?user_id=<?php echo $user_id ?> "><?php echo $user_id ?></a> </td>
                                        <td class="text-center"><?php echo $order_status; ?></td>
                                        <td class="text-center"><?php echo $date . ', ' . $time ?> </td>
                                        <td class="text-center">
                                            <div class='dropdown no-arrow'>
                                                <a class='dropdown-toggle' href='#' role='button' id='dropdownMenuLink' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                                    <i class='fas fa-ellipsis-v fa-sm fa-fw text-gray-400'></i>
                                                </a>
                                                <div class='dropdown-menu dropdown-menu-right shadow animated--fade-in' aria-labelledby='dropdownMenuLink'>
                                                    <div class='dropdown-header'>Action</div>
                                                    <a class='dropdown-item' href='order_information.php?order_id=<?php echo $order_id ?>'><i class='fas fa-eye'></i> View</a>
                                                    <a class='dropdown-item' href='order_track_update.php?order_id=<?php echo $order_id ?>'><i class='fas fa-flag text-primary'></i> Status</a>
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
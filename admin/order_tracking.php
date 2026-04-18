<?php require('Common/Header.php') ?>


<div class="container-fluid">



    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Orders Tracking</h6>

                </div>

                <div class="card-body">

                    <table class="table table-bordered DataTable" width="100%" cellspacing="0" id="Admi-Table">
                        <thead>
                            <tr>
                                <th class="text-center">Order<i class="invisible">_</i>ID</th>
                                <th class="text-center">User<i class="invisible">_</i>ID</th>
                                <th class="text-center">Product<i class="invisible">_</i>ID</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $get_order_data = fetch_data('orders_status', "*", '1=1 order by col_id DESC');

                            $get_order_data_r = $get_order_data['row'];
                            $get_order_data_f = $get_order_data['data'];
                            if ($get_order_data_r != 0) {
                                foreach ($get_order_data_f as $order_data) {
                                    // EchoPre($order_data);
                                    $order_id = $order_data['raz_order_id'];
                                    $user_id = $order_data['user_id'];
                                    $product_id = $order_data['product_id'];
                                    $confirmed_d = $order_data['confirmed_d'];
                                    $confirmed_t = $order_data['confirmed_t'];
                                    include('show_order_status.php');
                                      
                            ?>
                                    <tr>
                                        <td class="text-center"><?php echo $order_id ?> </td>
                                        <td class="text-center"> <a href="user_profile.php?user_id=<?php echo $user_id ?> "><?php echo $user_id ?></a> </td>
                                        <td class="text-center"><?php echo $product_id ?> </td>
                                        <td class="text-center"><?php echo $order_status; ?> </td>
                                        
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
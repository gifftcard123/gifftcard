<?php require('Common/Header.php') ?>

<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Cancelled Payments </h6>

                </div>
                <div class="card-body">
                    <table class="table table-bordered DataTable" width="100%" cellspacing="0" id="Admi-Table">
                        <thead>
                            <tr>
                                <th class="text-center">User<i class="invisible">_</i>ID</th>
                                <th class="text-center">DateTime</th>
                                <th class="text-center">Time</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $get_order_data = fetch_data('cancelled_payment', '*', '1=1 order by col_id DESC');

                            $get_order_data_r = $get_order_data['row'];
                            $get_order_data_f = $get_order_data['data'];
                            if ($get_order_data_r != 0) {
                                foreach ($get_order_data_f as $order_data) {
                                   
                                    $user_id = $order_data['user_id'];
                                    $date = $order_data['date'];
                                    $time = $order_data['time'];

                            ?>

                                    <tr>
                                        <td class="text-center"><?php echo $user_id ?> </td>
                                        <td class="text-center"><?php echo $date  ?> </td>
                                        <td class="text-center"><?php echo $time ?> </td>
                                         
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
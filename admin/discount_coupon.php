<?php require('Common/Header.php') ?>


<div class="container-fluid">



    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Discount Coupon</h6>
                    <div class="text-center text-md-right mt-2" style=" width:300px">
                        <a href='add_coupon_code.php' class="btn btn-primary" data-toggle="tooltip" data-placement="auto" title="Add"><i class="fas fa-plus"></i></a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered DataTable" width="100%" cellspacing="0" id="Admi-Table">
                        <thead>
                            <tr>
                                <th class="text-center">SR.NO.</th>
                                <th class="text-center">Coupon<i class="invisible">_</i>Code</th>
                                <th class="text-center">%</th>
                                <th class="text-center">Description</th>
                                <th class="text-center">Valid<i class="invisible">_</i>Upto</th>
                                <th class="text-center">Validity<i class="invisible">_</i>Start</th>
                                <th class="text-center">Validity<i class="invisible">_</i>End</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $get_data = fetch_data('discount_coupon', '*', '1=1 order by col_id DESC');

                            $get_data_r = $get_data['row'];
                            $get_data_f = $get_data['data'];
                            if ($get_data_r != 0) {
                                $i = 1;
                                foreach ($get_data_f as $data) {


                            ?>

                                    <tr id="tr_<?php echo $i ?>">
                                        <td class="text-center"><?php echo $i ?> </td>
                                        <td class="text-center"><?php echo $data['coupon_code'] ?> </td>
                                        <td class="text-center"><?php echo $data['amount'] ?> </td>
                                        <td class="text-center"><?php echo $data['des'] ?> </td>
                                        <td class="text-center"><?php echo $data['v_upto'] ?> </td>
                                        <td class="text-center"><?php echo show_date($data['v_start']) ?> </td>
                                        <td class="text-center">
                                            <?php
                                            if ($data['v_end'] < date('Y-m-d')) {
                                                echo "<b class='text-danger font-weight-bolder'>" . show_date($data['v_end']) . "</b>";
                                            } else {
                                                echo "<b class='text-success font-weight-bolder'>" . show_date($data['v_end']) . "</b>";
                                            }
                                            ?>


                                        </td>
                                        <td class="text-center">
                                            <div class='dropdown no-arrow'>
                                                <a class='dropdown-toggle' href='#' role='button' id='dropdownMenuLink' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                                    <i class='fas fa-ellipsis-v fa-sm fa-fw text-gray-400'></i>
                                                </a>
                                                <div class='dropdown-menu dropdown-menu-right shadow animated--fade-in' aria-labelledby='dropdownMenuLink'>
                                                    <div class='dropdown-header'>Action</div>
                                                    <a class='dropdown-item' href='show_discount_coupon.php?col_id=<?php echo $data['col_id'] ?>'><i class='fas fa-eye'></i> View</a>
                                                    <a class='dropdown-item' href='#' onclick="deleteSingle(['discount_coupon','<?php echo $data['col_id'] ?>','tr_<?php echo $i ?>'])"><i class='fas fa-trash-alt'></i> Delete </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                            <?php
                                    $i++;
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



<!-- ------------------------- Modal Tem--------------- -->



<?php require('Common/Footer.php') ?>


</body>

</html>
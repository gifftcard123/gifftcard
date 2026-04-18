<?php require('Common/Header.php');

if (isset($_POST['add'])) {
    $slot = realEscape('slot');
    $price = realEscape('price');

    $insert_col = "`slot`, `price`";
    $insert_val = "'$slot','$price'";

    if (insert('ship_slot', $insert_col, $insert_val)) {
        SuccessFun('Data added successfully');
    } else {
        DangerFun('Failed to add data ');
    }
}


?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <form method="post">

                    <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                        <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">All Shipping Slot</h6>
                        <div class="text-center text-md-right mt-2" style=" width:300px">

                            <a href="#" class="btn btn-primary" data-toggle="tooltip" data-placement="auto" title="Add" onclick="show_modal('#modal-id')"><i class="fas fa-plus"></i></a>

                        </div>
                    </div>

                    <div class="card-body">
                        <table class="table table-bordered DataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>

                                    <th class="text-center sr-no">S.NO</th>
                                    <th class="text-center">Slot</th>
                                    <th class="text-center">Price</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                $get_data = fetch_data("ship_slot", "*",  " 1 order by col_id desc");
                                $get_r = $get_data['row'];
                                $get_f = $get_data['data'];

                                if ($get_r != 0) {
                                    for ($i = 0; $i < count($get_f); $i++) {
                                        $col_id = $get_f[$i]['col_id'];
                                        $slot = $get_f[$i]['slot'];
                                        $price = $get_f[$i]['price'];
                                        $sr_no = $i + 1;
                                        echo "
                                            <tr id='tr_$i'>
                                               
                                               <td class='text-center sr-no'>$sr_no</td>
                                               <td class='text-center'>$slot</td>
                                               <td class='text-center'>$price</td>

                                               <td class = 'text-center'>
                                               <div class='dropdown no-arrow'>
                                               <a class='dropdown-toggle' href='#' role='button' id='dropdownMenuLink'
                                                   data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                                   <i class='fas fa-ellipsis-v fa-sm fa-fw text-gray-400'></i>
                                               </a>

                                               <div class='dropdown-menu dropdown-menu-right shadow animated--fade-in'
                                                   aria-labelledby='dropdownMenuLink'>
                                                   <div class='dropdown-header'>Action</div>                                                  
                                                   <a class='dropdown-item' href='ship_slot_edit.php?col_id=$col_id'><i class = 'fas fa-edit'></i> Edit</a>
                                                   <a class='dropdown-item' href='#' onclick=deleteSingle(['ship_slot','$col_id','tr_$i'])><i class='fas fa-trash-alt'></i> Delete
                                              </a>
                                               </div>
                                               </div>                   
                                               </td>


                                            </tr>
                                          ";
                                    }
                                }

                                ?>
                            </tbody>
                        </table>

                    </div>
                </form>
            </div>
        </div>

    </div>

</div>


<!-- ------------------------- Modal Start ----------------- -->

<div class="modal fade" id="modal-id" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header" style="background-color: #008080;">
                    <h5 class="modal-title text-light font-weight-bold">Add New Shipping Slot</h5>
                    <button class="close text-light" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <i class="fas fa-times"></i>
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label">Slot Name</label>
                            <input type="text" name="slot" class="form-control make_capital" required placeholder="Slot Name">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Price</label>
                            <input type="number" name="price" class="form-control" required placeholder="Price">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="add" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>




<?php require('Common/Footer.php') ?>


</body>

</html>
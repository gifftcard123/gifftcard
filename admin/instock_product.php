<?php require('Common/Header.php') ?>
<?php

?>

<div class="container-fluid">



    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">All Product Stock</h6>
                    <div class="text-center text-md-right mt-2" style=" width:300px">
                        <a href='#' class="btn btn-primary" data-toggle="tooltip" data-placement="auto" title="Add" onclick="show_modal('#product-stock')"><i class="fas fa-plus"></i></a>
                    </div>
                </div>

                <div class="card-body">

                    <table class="table table-bordered DataTable" width="100%" cellspacing="0" id="Admi-Table">
                        <thead>
                            <tr>
                                <th class="text-center">SR.NO.</th>
                                <th class="text-center">Navigation </th>
                                <th class="text-center">Category </th>
                                <th class="text-center">Sub-Category </th>
                                <th class="text-center">Product<i class="invisible">_</i>Name </th>
                                <th class="text-center">Stock</th>
                                <th class="text-center">Action</th>
                                 
                            </tr>
                        </thead>

                        <tbody>

                            <?php
                            $get_stock_data = fetch_data('product_stock', '*', '1=1');
                            $get_stock_data_f = $get_stock_data['data'];
                            $get_stock_data_r = $get_stock_data['row'];

                            for ($i = 0; $i < $get_stock_data_r; $i++) {
                                $col_id = $get_stock_data_f[$i]['col_id'];
                                $table_name = return_table_name($get_stock_data_f[$i]['nav_id']);
                                $nav_name = get_navigation_name($get_stock_data_f[$i]['nav_id']);
                                $cat_name = get_category_name($get_stock_data_f[$i]['cat_id']);
                                $sub_cat_name = get_sub_category_name($get_stock_data_f[$i]['sub_cat_id']);
                                $product_name =  product_name($table_name, $get_stock_data_f[$i]['product_id']);


                                $stock = $get_stock_data_f[$i]['stock'];
                                
                                $n = $i+1;
                                echo "<tr id='pro_tr_$i'>
                                      <td class='text-center'>$n </td>
                                      <td class='text-center'>$nav_name</td>
                                      <td class='text-center'>$cat_name</td>
                                      <td class='text-center'>$sub_cat_name</td>
                                      <td class='text-center'>$product_name</td>
                                      <td class='text-center'>$stock</td>
                                     

                                      <td class = 'text-center'>
                                      <div class='dropdown no-arrow'>
                                      <a class='dropdown-toggle' href='#' role='button' id='dropdownMenuLink'
                                          data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                          <i class='fas fa-ellipsis-v fa-sm fa-fw text-gray-400'></i>
                                      </a>

                                      <div class='dropdown-menu dropdown-menu-right shadow animated--fade-in'
                                          aria-labelledby='dropdownMenuLink'>
                                          <div class='dropdown-header'>Action</div>                                                  

                                          <a class='dropdown-item' href='pro_stock_edit.php?col_id=$col_id'><i class = 'fas fa-edit'></i> Edit</a>
                                          <a class='dropdown-item' href='#' onclick=deleteSingle(['product_stock','$col_id','pro_tr_$i'])><i class='fas fa-trash-alt'></i> Delete
                                         
                                     </a>
                                      </div>
                                      </div>                   
                                      </td>


                                </tr>";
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


<div class="modal fade" id="product-stock" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form method="POST" id="stock_form" onsubmit="uploadData('stock_form', 'isset_upload_stock_data' , event)">
                <div class="modal-header" style="background-color: #008080;">
                    <h5 class="modal-title text-light font-weight-bold">Product Stock</h5>
                    <button class="close text-light" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <i class="fas fa-times"></i>
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container">
                        <div class="row">

                            <div class="col-md-6 col-12 mb-3">
                                <label class="form-label label-color">Navigation</label>
                                <select name="navigation" class="form-control selectpicker border select_nav" data-live-search='true' required id="select_nav_id" onchange="navigation_select(this.value)">
                                    <option value="">---</option>
                                    <?php echo Navigation() ?>
                                </select>
                            </div>
                            <div class="col-md-6 col-12 mb-3">
                                <label class="form-label label-color">Category</label>
                                <select name="cat_id" class="form-control category_select" required id="category_select_id" onchange="category_select(this.value, 'select_nav_id')">
                                    <option value="">---</option>
                                </select>
                            </div>
                            <div class="col-md-6 col-12 mb-3">
                                <label class="form-label label-color">Sub-Category</label>
                                <select name="sub_cat_name" class="form-control sub_category_select" required onchange="select_sub_category(this.value, 'category_select_id','select_nav_id')">
                                    <option value="">---</option>
                                </select>
                            </div>
                            <div class="col-md-6 col-12 mb-3">
                                <label class="form-label label-color">Product Name</label>
                                <select name="pro_id" class="form-control product_name" required>
                                    <option value="">---</option>
                                </select>
                            </div>
                            <div class="col-md-6 col-12 mb-3">
                                <label class="form-label label-color">Stock</label>
                                <input type="text" name="stock" class="form-control" required placeholder="Stock">
                            </div>
                        </div>
                    </div>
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
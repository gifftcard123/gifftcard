<?php require('Common/Header.php') ?>
<?php
$pro_id = $_GET['pro_id'];
$nav_id = $_GET['nav_id'];
goback($pro_id);
goback($nav_id);
$table = return_table_name($nav_id);

$get_data = fetch_data($table, '*', "product_id='$pro_id'");
$get_r = $get_data['row'];
$get_f = $get_data['data'];



if ($get_r != 0) {
    $product_id = $get_f[0]['product_id'];
    $category_id = $get_f[0]['category'];
    $sub_cat_id = $get_f[0]['subcategory'];
} else {
    echo "<script>window.location.href='index.php'</script>";
}


$back_link = "my_products_" . $table . ".php";
$back_title = "My " . $table;
?>

<div class="container-fluid">

    <div class="row">

        <div class="col-12 mb-3">
            <?php back_btn($back_link, $back_title) ?>
        </div>

        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center text-uppercase" style="width:300px">PENDANT</h6>
                    <div class="text-center text-md-right mt-2" style=" width:300px">
                        <?php echo "<a href='add_pendant.php?cat_id=$category_id&sub_cat_id=$sub_cat_id&pro_id=$pro_id' class='btn btn-primary' data-toggle='tooltip' data-placement='auto' title='Add'><i class='fas fa-plus'></i></a>" ?>
                    </div>
                </div>

                <div class="card-body">
                    <table class="table table-bordered DataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>

                                <th class="text-center">Product<i class="invisible">_</i>Id</th>
                                <th class="text-center">Pendant<i class="invisible">_</i>Id</th>
                                <th class="text-center">Metal<i class="invisible">_</i>Type</th>
                                <th class="text-center">Price</th>
                                <th class="text-center">Pendant<i class="invisible">_</i>Image</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php
                            $get_data = fetch_data('pendant', '*', "`product_id`='$pro_id'");
                            $get_r = $get_data['row'];
                            $get_f = $get_data['data'];

                            for ($i = 0; $i < count($get_f); $i++) {
                                $col_id = $get_f[$i]['col_id'];
                                $product_id = $get_f[$i]['product_id'];
                                $ring_id = $get_f[$i]['pendant_id'];
                                $metal_type = $get_f[$i]['metal_type'];
                                $price = $get_f[$i]['price'];
                                $main_img = $get_f[$i]['pendant_image'];



                                echo "
                            <tr id='pro_tr_$i'>
                               
                                <td class='text-center'>$product_id</td>
                                <td class='text-center'>$ring_id</td>                                                       
                                <td class='text-center'>$metal_type</td>                                                       
                                <td class='text-center'>$price</td>                                                       
                                <td class='text-center'>
                                  <img src = '../files/$table/pendant/$main_img' width='100' height='100' class='image-click'>
                                </td>
                                 
                               <td class = 'text-center'>
                                    <div class='dropdown no-arrow'>
                                       <a class='dropdown-toggle' href='#' role='button' id='dropdownMenuLink'
                                           data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                           <i class='fas fa-ellipsis-v fa-sm fa-fw text-gray-400'></i>
                                       </a>

                                       <div class='dropdown-menu dropdown-menu-right shadow animated--fade-in'aria-labelledby='dropdownMenuLink'>
                                            <div class='dropdown-header'>Action</div>   
                                            <a class='dropdown-item' href='flower_edit.php?col_id=$col_id'><i class = 'fas fa-edit'></i> Edit</a>
                                            <a class='dropdown-item' href='#' onclick=deleteSingle_with_file('my_pendant_delete',[{'col_id':'$col_id','nav_id':'$nav_id'}],'pro_tr_$i')><i class='fas fa-trash-alt'></i> Delete</a>
                                        </div>
                                    </div>                   
                               </td>
                            </tr>
                            ";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="manage-sub-cat" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header" style="background-color: #008080;">
                    <h5 class="modal-title text-light font-weight-bold">Manage Sub-Category</h5>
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
                    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>




<?php require('Common/Footer.php') ?>

</body>

</html>
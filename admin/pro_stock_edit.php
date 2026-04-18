<?php require('Common/Header.php') ?>

<?php
$col_id = $_GET['col_id'];
goback($col_id);

$get_stock_data = fetch_data('product_stock', '*', "col_id='$col_id'");
$get_stock_data_f = $get_stock_data['data'];
$get_stock_data_r = $get_stock_data['row'];


$table_name = return_table_name($get_stock_data_f[0]['nav_id']);


$nav_name = get_navigation_name($get_stock_data_f[0]['nav_id']);
$cat_name = get_category_name($get_stock_data_f[0]['cat_id']);
$sub_cat_name = get_sub_category_name($get_stock_data_f[0]['sub_cat_id']);
$product_name =  product_name($table_name, $get_stock_data_f[0]['product_id']);


$stock = $get_stock_data_f[0]['stock'];
?>

<div class="container-fluid">

    <div class="row">

        <div class="col-12 mb-3">
            <?php back_btn('instock_product.php', 'Instock') ?>
        </div>



        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 text-center">
                    <h6 class="m-0 font-weight-bold text-primary  text-center ">
                        EDIT INSTOCK </h6>

                </div>

                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data" id="update_premium" onsubmit="updateData('update_premium', 'isset_Update_instock_details', event)">

                        <!-- ---------------------- Hidden Input ------------------- -->

                        <input type="hidden" name="col_id" value="<?php echo  $col_id ?>">
                        <!-- ---------------------- Hidden Input ------------------- -->


                        <div class="row">
                            <div class="col-md-6 col-12 mb-3">
                                <label class="form-label label-color">Navigation</label>
                                <select name="navigation" class="form-control selectpicker border select_nav" data-live-search='true' required id="select_nav_id" onchange="navigation_select(this.value)">
                                    <option value="<?php echo $get_stock_data_f[0]['nav_id'] ?>"><?php echo $nav_name ?></option>
                                    <?php echo Navigation() ?>
                                </select>
                            </div>
                            <div class="col-md-6 col-12 mb-3">
                                <label class="form-label label-color">Category</label>
                                <select name="cat_id" class="form-control category_select" required id="category_select_id" onchange="category_select(this.value, 'select_nav_id')">
                                <option value="<?php echo $get_stock_data_f[0]['cat_id'] ?>"><?php echo $cat_name ?></option>
                                </select>
                            </div>
                            <div class="col-md-6 col-12 mb-3">
                                <label class="form-label label-color">Sub-Category</label>
                                <select name="sub_cat_name" class="form-control sub_category_select" required onchange="select_sub_category(this.value, 'category_select_id','select_nav_id')">
                                <option value="<?php echo $get_stock_data_f[0]['sub_cat_id'] ?>"><?php echo $sub_cat_name ?></option>
                                </select>
                            </div>
                            <div class="col-md-6 col-12 mb-3">
                                <label class="form-label label-color">Product Name</label>
                                <select name="pro_id" class="form-control product_name" required>
                                <option value="<?php echo $get_stock_data_f[0]['product_id'] ?>"><?php echo $product_name ?></option>
                                </select>
                            </div>
                            <div class="col-md-6 col-12 mb-3">
                                <label class="form-label label-color">Stock</label>
                                <input type="text" name="stock" class="form-control" value="<?php echo $stock ?>" required placeholder="Stock">
                            </div>



                            <div class="col-12 mb-3 text-center">
                                <button type="submit" name="update" class="btn btn-primary pl-4 pr-4 pt-2 pb-2">Update</button>
                            </div>
                        </div>
                    </form>


                </div>

            </div>

        </div>
    </div>

</div>


<?php require('Common/Footer.php') ?>

<script>
    CKEDITOR.replace('editor');
</script>
</body>

</html>
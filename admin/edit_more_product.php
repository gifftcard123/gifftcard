<?php require('Common/Header.php') ?>

<?php
$col_id = $_GET['col_id'];

goback($col_id);

$get_data = fetch_data('more_product', '*', "col_id='$col_id'");
$get_r = $get_data['row'];
$get_f = $get_data['data'];

if (isset($_POST['update'])) {

    $cat_id = realEscape('cat_id');
    $name = realEscape('name');
    $price = realEscape('price');

    $fields = "
    `cat_id`='$cat_id',
    `name`='$name',
    `price`='$price'
    ";
    if (update_data('more_product', $fields, "col_id='$col_id'")) {
        SuccessFun('Data Updated Successfully');
    } else {
        DangerFun('Failed To Update Data');
    }
}

if (isset($_POST['img_update'])) {

    $img_name = realEscape('img_name');
    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];


    $new_file = new_fileName($file);

    $update = update_image('more_product', "`img`='$new_file'", "col_id='$col_id'", '../files/more_products/', $img_name, $new_file, $file_tmp);

    if ($update) {
        SuccessFun('Data Updated Successfully');
    } else {
        DangerFun('Failed To Update Data');
    }
}



?>
<div class="container-fluid">
    <div class="row">

        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 text-center">
                    <h4 class="text-center h5 text-primary font-weight-bold">Update Pictures</h4>

                </div>

                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label label-color">Category Name</label>
                                <select name="cat_id" class="form-control selectpicker border" data-live-search='true' required>
                                    <option value="<?php echo $get_f[0]['cat_id'] ?>"><?php echo get_more_category_name($get_f[0]['cat_id'])  ?></option>
                                    <?php echo get_more_category() ?>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label label-color">Product Name</label>
                                <input type="text" name="name" class="form-control" value="<?php echo $get_f[0]['name'] ?>" placeholder="Product Name" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label label-color">Price</label>
                                <input type="text" name="price" class="form-control" value="<?php echo $get_f[0]['price'] ?>" placeholder="Price" required>
                            </div>

                            <div class="col-12 mb-3 text-center">
                                <button type="submit" name="update" class="btn btn-primary pl-4 pr-4 pt-2 pb-2">Update</button>
                            </div>
                        </div>
                    </form>


                </div>

            </div>


            <div class="card shadow">
                <div class="card-header">
                    <h4 class="text-center h5 text-primary font-weight-bold">Update Pictures</h4>
                </div>

                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row border-bottom mb-3">
                            <div class="col-lg-4 col-md-4 col-12 mb-3 text-md-left text-center d-flex justify-content-center align-items-center">
                                <a href="../files/more_products/<?php echo $get_f[0]['img'] ?>" target="_blank">
                                    <img src="../files/more_products/<?php echo $get_f[0]['img'] ?>" width="100" height="100">
                                </a>
                            </div>
                            <div class="col-lg-4 col-md-4 col-12 mb-3 text-md-left text-center">
                                <input type="hidden" name="img_name" value="<?php echo $get_f[0]['img'] ?>">
                                <input type="file" name="file" accept="image/*" class="form-control" required>
                            </div>
                            <div class="col-lg-4 col-md-4 col-12 mb-3 text-center">
                                <button type="submit" name="img_update" class="btn" style="background-color:#008080;color:#FFFFFF">Change</button>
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
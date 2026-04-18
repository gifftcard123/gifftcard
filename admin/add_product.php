<?php require('Common/Header.php') ?>

<?php
$cat_id = $_GET['cat_id'];
$sub_cat_id = $_GET['sub_cat_id'];

goback($cat_id);
goback($sub_cat_id);


$get_cat_data = fetch_data('product_category', '*', "cat_id='$cat_id'");

$get_cat_f = $get_cat_data['data'];

$get_cat_name = $get_cat_f[0]['cat_name'];

$get_sub_cat_data = fetch_data('sub_category', '*', "sub_cat_id='$sub_cat_id'");
$get_sub_cat_f = $get_sub_cat_data['data'];
$get_sub_cat_name = $get_sub_cat_f[0]['sub_cat_name'];

?>


<div class="container-fluid">

    <div class="row">

        <div class="col-12 mb-3">
            <?php back_btn('category.php', 'category') ?>
        </div>



        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 text-center">
                    <h6 class="m-0 font-weight-bold text-primary  text-center ">
                        ADD CARD  </h6>
                    <h6 class="mt-3">
                       
                        <strong class="text-warning"><?php echo $get_sub_cat_name ?></strong>
                    </h6>
                </div>

                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data" id="add_product" onsubmit="uploadData('add_product', 'isset_add_product', event)">

                        <!-- ---------------------- Hidden Input ------------------- -->
                        <input type="hidden" name="category" value="<?php echo $cat_id ?>">
                        <input type="hidden" name="sub_cat" value="<?php echo $sub_cat_id ?>">
                        <!-- ---------------------- Hidden Input ------------------- -->

                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label label-color">Card Id</label>
                                <input type="text" name="pro_id" class="form-control" placeholder="Card Id" required onkeyup="check_pro_id(this.value, 'products','pro-id-error')">
                                <span class="" id="pro-id-error"></span>
                            </div>
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="form-label label-color">Card Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Card Name" required>
                            </div>

                            <!--<div class="col-lg-6 col-12 mb-3">
                                <label class="form-label label-color">Price per unit</label>
                                <input type="number" name="price" class="form-control" required placeholder="Price">

                            </div>-->
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="form-label label-color">Off Percentage</label>
                                <input type="number" name="off" class="form-control" required placeholder="Discount %">
                            </div>

                            <!--<div class="col-lg-6 col-12 mb-3">
                                <label class="form-label label-color">Stock</label>
                                <input type="number" name="stock" class="form-control" required placeholder="Stock">
                            </div>-->

                            <!--<div class="col-lg-12 col-12 mb-3">
                                <label class="form-label label-color">Wholesale Price</label>
                                <input type="number" name="wholesale" class="form-control" required placeholder="Wholesale Price">
                            </div>-->

                           
                            <div class="col-lg-12 col-12 mb-3">
                                <label class="form-label label-color">Main Pictures ( 600 x 600 )</label>
                                <input type="file" name="mainpic" accept="image/*" class="form-control files" id="main-pic" required onchange="image_preview('#main-pic', '#img-pre-1', 1)">
                            </div>
                            <div class="col-12 mb-3 img-priview" id="img-pre-1">

                            </div>
                            <div class="col-lg-12 col-12 mb-3">
                                <label class="form-label label-color">Other Pictures</label>
                                <input type="file" name="pic[]" accept="image/*" class="form-control files" id="other_pic" multiple onchange="image_preview('#other_pic', '#img-pre-2',5)">
                            </div>
                            <div class="col-12 mb-3 img-priview" id="img-pre-2">

                            </div>
                            <div class="col-lg-12 col-12 mb-3">
                                <label class="form-label label-color">Keywords (Seprate keywords using comma ( <b>,</b> ) and do not add (/) in last </label>
                                <textarea name="keywords" class="form-control" required> </textarea>
                            </div>
                            <div class="col-lg-12 col-12 mb-3">
                                <label class="form-label label-color">Short Description</label>
                                <textarea name="des" class="form-control" required> </textarea>
                            </div>
                            <div class="col-lg-12 col-12 mb-3">
                                <label class="form-label label-color">Description</label>
                                <textarea name="description" id="editor" class="form-control" required> </textarea>
                            </div>
                            <!--<div class="col-lg-12 col-12 mb-3">
                                <label for="sellwith" class="form-label label-color">Size</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault" checked name='sell_with[]' value="S">
                                    <label class="form-check-label" for="flexSwitchCheckDefault">S</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="sell_with[]" value="M">
                                    <label class="form-check-label" for="flexSwitchCheckChecked">M</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckDisabled" name="sell_with[]" value="L">
                                    <label class="form-check-label" for="flexSwitchCheckDisabled">L</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckCheckedDisabled" name="sell_with[]" value="XL">
                                    <label class="form-check-label" for="flexSwitchCheckCheckedDisabled" >XL</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckCheckedDisabled1" name="sell_with[]" value="XXL">
                                    <label class="form-check-label" for="flexSwitchCheckCheckedDisabled1" >XXL</label>
                                </div>
                            </div>-->
                            <div class="col-12 mb-3 text-center">
                                <button type="submit" name="add" class="btn btn-primary pl-4 pr-4 pt-2 pb-2">Add</button>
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
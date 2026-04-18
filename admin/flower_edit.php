<?php require('Common/Header.php') ?>

<?php
$col_id = $_GET['col_id'];

// fetching Product data
$get_data = fetch_data('flowers', '*', "col_id='$col_id'");
$get_f = $get_data['data'];

$product_id = $get_f[0]['product_id'];
// fetching keyword data 
$get_keywords = fetch_data('search_keywords', '*', "product_id='$product_id'");

$keywords_data = $get_keywords['data'];

$keyword_json = json_decode($keywords_data[0]['search_keys']);


$new_keyword = implode("/", $keyword_json);

$new_keyword;


$Product_price_str = $get_f[0]['price'];


$Product_discount_str = $get_f[0]['discount'];


$get_img = $get_f[0]['other_pic'];

$img_json = json_decode($get_img, true);


$dl_time_slots_arr = json_decode($get_f[0]['dl_slot'], true);

?>

<div class="container-fluid">

    <div class="row">

        <div class="col-12 mb-3">
            <?php back_btn('my_products_flowers.php', 'flowers') ?>
        </div>



        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 text-center">
                    <h6 class="m-0 font-weight-bold text-primary  text-center ">
                        EDIT FLOWER </h6>

                </div>

                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data" id="Product" onsubmit="updateData('Product', 'isset_update_flower_details', event)">

                        <!-- ---------------------- Hidden Input ------------------- -->

                        <input type="hidden" name="col_id" value="<?php echo  $col_id ?>">
                        <input type="hidden" name="Product_id" value="<?php echo  $product_id ?>">
                        <!-- ---------------------- Hidden Input ------------------- -->


                        <div class="row">
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="form-label label-color font-weight-bold">Product Name</label>
                                <input type="text" name="name" class="form-control" value="<?php echo $get_f[0]['name'] ?>" placeholder="Product Name" required>
                            </div>


                            <div class="col-lg-6 col-12 mb-3">
                                <label class="form-label label-color font-weight-bold">Price per unit</label>
                                <input type="number" name="price" class="form-control" value="<?php echo $Product_price_str ?>" required placeholder="Price">

                            </div>
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="form-label label-color font-weight-bold">Off Percentage</label>
                                <input type="number" name="off" class="form-control" value="<?php echo $Product_discount_str ?>" required placeholder="Discount %">
                            </div>

                            <div class="col-lg-12 col-12 mb-3">
                                <label class="form-label label-color font-weight-bold">Keywords (Seprate keywords using slash ( <b>/</b> ) and do not add (/) in last </label>
                                <textarea name="keywords" class="form-control" required><?php echo $new_keyword ?></textarea>
                            </div>
                            <div class="col-lg-12 col-12 mb-3">
                                <label class="form-label label-color font-weight-bold">Short Description</label>
                                <textarea name="des" class="form-control" required> <?php echo html_entity_decode($get_f[0]['short_des']) ?></textarea>
                            </div>
                            <div class="col-lg-12 col-12 mb-3">
                                <label class="form-label label-color font-weight-bold">Description</label>
                                <textarea name="description" id="editor" class="form-control" required><?php echo html_entity_decode($get_f[0]['des']) ?> </textarea>

                            </div>

                            
                            <div class="col-lg-12 mb-3">
                                <label class="form-label label-color font-weight-bold">Manage Delivery Slot</label>
                                <ul class="list-group">
                                    <li class="list-group-item p-0 border-0">
                                        <?php
                                        if ($get_f[0]['dl_date'] == 1) {
                                        ?>
                                            <input type="checkbox" name="dl_date" value="1" id="dl_date" checked>
                                        <?php
                                        } else {
                                        ?>
                                            <input type="checkbox" name="dl_date" value="1" id="dl_date">
                                        <?php
                                        }
                                        ?>

                                        <label for="dl_date">Allow Delivery Date</label>
                                    </li>
                                </ul>
                                <div class="row">
                                    <div class="col-lg-4 mb-3 border py-3 px-3">
                                        <ul class="nav nav-pills d-block manage-sub-cat-ul border">
                                            <?php
                                            $get_all_dl_slot = fetch_data('ship_slot', '*', "1 order by col_id desc");
                                            $slot_id_arr = [];
                                            if ($get_all_dl_slot['row'] != 0) {
                                                foreach ($get_all_dl_slot['data'] as $slot_key => $dl_slots) {
                                                    array_push($slot_id_arr, $dl_slots['col_id']);
                                                    if ($slot_key == 0) {
                                                        echo "<li class='nav-item '>
                                                        <a class='nav-link active' href='#slot$slot_key' data-toggle='tab'>$dl_slots[slot]</a>
                                                       </li>";
                                                    } else {
                                                        echo "<li class='nav-item'>
                                                        <a class='nav-link' href='#slot$slot_key' data-toggle='tab'>$dl_slots[slot]</a>
                                                       </li>";
                                                    }
                                                }
                                            }
                                            ?>

                                        </ul>
                                    </div>

                                    <div class="col-lg-8 mb-3 border py-3 px-3">
                                        <div class="tab-content">
                                            <?php
                                            foreach ($slot_id_arr as $ship_slot_key => $slot_id) {
                                                if ($ship_slot_key == 0) {
                                            ?>
                                                    <div class="tab-pane fade show active" id="slot<?php echo $ship_slot_key ?>" role="tabpanel" aria-labelledby="pills-profile-tab">
                                                        <ul class="list-group">

                                                            <?php
                                                            $get_all_dl_time_slot = fetch_data('time_slot', '*', "slot_id = '$slot_id' order by col_id desc");
                                                            if ($get_all_dl_time_slot['row'] != 0) {

                                                                foreach ($get_all_dl_time_slot['data'] as $time_key => $dl_time_slot) {
                                                            ?>
                                                                    <li class="list-group-item pt-1 pb-1 ">
                                                                        <label for="input<?php echo $ship_slot_key . $time_key ?>" class="m-0">
                                                                            <?php
                                                                            if (in_array($dl_time_slot['col_id'], $dl_time_slots_arr)) {
                                                                            ?>
                                                                                <input type="checkbox" name="time_slot[]" id="input<?php echo $ship_slot_key . $time_key ?>" value="<?php echo $dl_time_slot['col_id'] ?>" checked>
                                                                                <?php echo 'From -' . $dl_time_slot['time_from'] . ', To -' . $dl_time_slot['time_to'] . ', Till -' . $dl_time_slot['till'] ?>
                                                                            <?php
                                                                            } else {
                                                                            ?>
                                                                                <input type="checkbox" name="time_slot[]" id="input<?php echo $ship_slot_key . $time_key ?>" value="<?php echo $dl_time_slot['col_id'] ?>">
                                                                                <?php echo 'From -' . $dl_time_slot['time_from'] . ', To -' . $dl_time_slot['time_to'] . ', Till -' . $dl_time_slot['till'] ?>
                                                                            <?php
                                                                            }
                                                                            ?>

                                                                        </label>
                                                                    </li>
                                                            <?php
                                                                }
                                                            }
                                                            ?>
                                                        </ul>
                                                    </div>
                                                <?php
                                                } else {
                                                ?>
                                                    <div class="tab-pane fade" id="slot<?php echo $ship_slot_key ?>" role="tabpanel" aria-labelledby="pills-profile-tab">
                                                        <ul class="list-group">
                                                            <?php
                                                            $get_all_dl_time_slot = fetch_data('time_slot', '*', "slot_id = '$slot_id' order by col_id desc");
                                                            if ($get_all_dl_time_slot['row'] != 0) {

                                                                foreach ($get_all_dl_time_slot['data'] as $time_key => $dl_time_slot) {
                                                            ?>
                                                                    <li class="list-group-item pt-1 pb-1 ">
                                                                        <label for="input<?php echo $ship_slot_key . $time_key ?>" class="m-0">
                                                                            <?php
                                                                            if (in_array($dl_time_slot['col_id'], $dl_time_slots_arr)) {
                                                                            ?>
                                                                                <input type="checkbox" name="time_slot[]" id="input<?php echo $ship_slot_key . $time_key ?>" value="<?php echo $dl_time_slot['col_id'] ?>" checked>
                                                                                <?php echo 'From -' . $dl_time_slot['time_from'] . ', To -' . $dl_time_slot['time_to'] . ', Till -' . $dl_time_slot['till'] ?>
                                                                            <?php
                                                                            } else {
                                                                            ?>
                                                                                <input type="checkbox" name="time_slot[]" id="input<?php echo $ship_slot_key . $time_key ?>" value="<?php echo $dl_time_slot['col_id'] ?>">
                                                                                <?php echo 'From -' . $dl_time_slot['time_from'] . ', To -' . $dl_time_slot['time_to'] . ', Till -' . $dl_time_slot['till'] ?>
                                                                            <?php
                                                                            }
                                                                            ?>

                                                                        </label>
                                                                    </li>
                                                            <?php
                                                                }
                                                            }
                                                            ?>
                                                        </ul>
                                                    </div>
                                            <?php
                                                }
                                            }
                                            ?>

                                        </div>
                                    </div>
                                </div>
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
                    <form method="POST" enctype="multipart/form-data" id="main-img" onsubmit="updateData('main-img','isset_update_flower_main_pic',event)">
                        <div class="row border-bottom mb-3">
                            <div class="col-lg-4 col-md-4 col-12 mb-3 text-md-left text-center d-flex justify-content-center align-items-center">

                                <a href="../files/flowers/<?php echo $get_f[0]['main_pic'] ?>" target="_blank">
                                    <img src="../files/flowers/<?php echo $get_f[0]['main_pic'] ?>" width="100" height="100">
                                </a>
                            </div>
                            <div class="col-lg-4 col-md-4 col-12 mb-3 text-md-left text-center">
                                <input type="hidden" name="col_id" value="<?php echo $col_id ?>">
                                <input type="hidden" name="img_name" value="<?php echo $get_f[0]['main_pic'] ?>">

                                <input type="file" name="file" accept="image/*" class="form-control" required>
                            </div>
                            <div class="col-lg-4 col-md-4 col-12 mb-3 text-center">
                                <button type="submit" name="main_sub" class="btn" style="background-color:#008080;color:#FFFFFF">Change</button>
                            </div>
                        </div>
                    </form>

                    <form method="POST" enctype="multipart/form-data" id="other-img-1" onsubmit="updateData('other-img-1','isset_flower_img_up_one',event)">
                        <div class="row mb-3">
                            <div class="col-lg-4 col-md-4 col-12 mb-3 d-flex justify-content-center align-items-center">
                                <a href="../files/flowers/<?php echo $img_json[0] ?>" target="_blank">
                                    <img src="../files/flowers/<?php echo $img_json[0] ?>" width="100" height="100">
                                </a>
                            </div>
                            <div class="col-lg-4 col-md-4 col-12 mb-3 text-md-left text-center">
                                <input type="hidden" name="col_id" value="<?php echo $col_id ?>">
                                <input type="hidden" name="index_value" value="0">
                                <input type="hidden" name="img_name" value="<?php echo $img_json[0] ?>">
                                <input type="file" name="file" accept="image/*" class="form-control" required>
                            </div>
                            <div class="col-lg-4 col-md-4 col-12 mb-3 text-center">
                                <button type="submit" name="Product_img_up_one" class="btn" style="background-color:#008080;color:#FFFFFF">Change</button>
                            </div>
                        </div>
                    </form>

                    <form method="POST" enctype="multipart/form-data" id="other-img-2" onsubmit="updateData('other-img-2','isset_flower_img_up_two',event)">
                        <div class="row mb-3">
                            <div class="col-lg-4 col-md-4 col-12 mb-3 d-flex justify-content-center align-items-center">
                                <a href="../files/flowers/<?php echo $img_json[1] ?>" target="_blank">
                                    <img src="../files/flowers/<?php echo $img_json[1] ?>" width="100" height="100">
                                </a>
                            </div>
                            <div class="col-lg-4 col-md-4 col-12 mb-3 text-md-left text-center">
                                <input type="hidden" name="col_id" value="<?php echo $col_id ?>">
                                <input type="hidden" name="index_value" value="1">
                                <input type="hidden" name="img_name" value="<?php echo $img_json[1] ?>">
                                <input type="file" name="file" accept="image/*" class="form-control" required>
                            </div>
                            <div class="col-lg-4 col-md-4 col-12 mb-3 text-center">
                                <button type="submit" name="Product_img_up_two" class="btn" style="background-color:#008080;color:#FFFFFF">Change</button>
                            </div>
                        </div>
                    </form>
                    <form method="POST" enctype="multipart/form-data" id="other-img-3" onsubmit="updateData('other-img-3','isset_flower_img_up_three',event)">
                        <div class="row mb-3">
                            <div class="col-lg-4 col-md-4 col-12 mb-3 d-flex justify-content-center align-items-center">
                                <a href="../files/flowers/<?php echo $img_json[2] ?>" target="_blank">
                                    <img src="../files/flowers/<?php echo $img_json[2] ?>" width="100" height="100">
                                </a>
                            </div>
                            <div class="col-lg-4 col-md-4 col-12 mb-3 text-md-left text-center">
                                <input type="hidden" name="col_id" value="<?php echo $col_id ?>">
                                <input type="hidden" name="index_value" value="2">
                                <input type="hidden" name="img_name" value="<?php echo $img_json[2] ?>">
                                <input type="file" name="file" accept="image/*" class="form-control" required>
                            </div>
                            <div class="col-lg-4 col-md-4 col-12 mb-3 text-center">
                                <button type="submit" name="Product_img_up_three" class="btn" style="background-color:#008080;color:#FFFFFF">Change</button>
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
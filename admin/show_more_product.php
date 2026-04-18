<?php require('Common/Header.php') ?>
<?php

if (isset($_POST['submit'])) {
    $cat_id = realEscape('cat_id');
    $name = realEscape('name');
    $price = realEscape('price');


    $img = $_FILES['img']['name'];
    $img_tmp = $_FILES['img']['tmp_name'];

    $pro_id = uid_generator();

    if (file_format($img, $img_format)) {
        $new_img_name = new_fileName($img);
        $insert_col = "`cat_id`, `product_id`, `name`, `price`, `img`";
        $insert_val = "'$cat_id','$pro_id','$name','$price','$new_img_name'";

        if (insert('more_product', $insert_col, $insert_val)) {

            move_uploaded_file($img_tmp, "../files/more_products/" . $new_img_name);

            SuccessFun('Data uploaded successfully');
        } else {
            DangerFun('Failed to upload data');
        }
    } else {
        DangerFun('Invalid file formate');
    }
}

?>



<div class="container-fluid">



    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">All Products</h6>
                    <div class="text-center text-md-right mt-2" style=" width:300px">
                        <button type='button' class="btn btn-primary" data-toggle="tooltip" data-placement="auto" title="Add" onclick="show_modal('#add-modal')"><i class="fas fa-plus"></i></a>
                    </div>
                </div>

                <div class="card-body">

                    <table class="table table-bordered DataTable" width="100%" cellspacing="0" id="Admi-Table">
                        <thead>
                            <tr>
                                <th class="text-center">Sr.No.</th>
                                <th class="text-center">Category<i class="invisible">_</i>Name</th>
                                <th class="text-center">Product<i class="invisible">_</i>Name</th>
                                <th class="text-center">Price</th>
                                <th class="text-center">Product<i class="invisible">_</i>Image</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $get_data = fetch_data('more_product', '*', '1=1');
                            $get_r = $get_data['row'];
                            $get_f = $get_data['data'];
                            if ($get_r != 0) {
                                $i  = 1;
                                foreach ($get_f  as $cat_data) {
                                    $col_id = $cat_data['col_id'];
                                    $name = $cat_data['name'];
                                    $price = $cat_data['price'];
                                    $img = $cat_data['img'];
                                   $cat_id = $cat_data['cat_id'];
                                    $category_name = get_more_category_name($cat_id);

                                    echo "
                                  <tr id='pro_tr_$i'>
                                  
                                   <td class='text-center font-weight-bold'>$i</td>
                                   <td class='text-center'>$category_name</td>
                                   <td class='text-center'>$name</td>
                                   <td class='text-center'>$price</td>
                                   <td class='text-center'>
                                     <img src = '../files/more_products/$img' width='100' height='100' class='image-click'>
                                   </td>
                                   <td class = 'text-center'>
                                   <div class='dropdown no-arrow'>
                                   <a class='dropdown-toggle' href='#' role='button' id='dropdownMenuLink'
                                       data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                       <i class='fas fa-ellipsis-v fa-sm fa-fw text-gray-400'></i>
                                   </a>

                                   <div class='dropdown-menu dropdown-menu-right shadow animated--fade-in'
                                       aria-labelledby='dropdownMenuLink'>
                                       <div class='dropdown-header'>Action</div>                                                  

                                       <a class='dropdown-item' href='edit_more_product.php?col_id=$col_id'><i class = 'fas fa-edit'></i> Edit</a>
                                       <a class='dropdown-item' href='#' onclick=deleteSingle_with_file('isset_delete_more_product',[{'col_id':'$col_id'}],'pro_tr_$i')><i class='fas fa-trash-alt'></i> Delete</a>
                                   </div>
                                   </div>                   
                                   </td>

                                </tr>
                              ";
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


<div class="modal fade" id="add-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header" style="background-color: #008080;">
                    <h5 class="modal-title text-light font-weight-bold">Category</h5>
                    <button class="close text-light" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <i class="fas fa-times"></i>
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">

                        <div class="col-12 mb-3">
                            <label class="form-label label-color">Category Name</label>
                            <select name="cat_id" class="form-control selectpicker border" data-live-search='true' required>
                                <option value="">---</option>
                                <?php echo get_more_category() ?>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label label-color">Product Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Product Name" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label label-color">Price</label>
                            <input type="text" name="price" class="form-control" placeholder="Price" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label label-color">Image</label>
                            <input type="file" name="img" class="form-control" accept="image/*" required>
                        </div>
                    </div>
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
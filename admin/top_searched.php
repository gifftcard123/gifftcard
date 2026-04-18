<?php require('Common/Header.php') ?>


<div class="container-fluid">



    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Top Searched Products</h6>

                </div>

                <div class="card-body">

                    <table class="table table-bordered DataTable" width="100%" cellspacing="0" id="Admi-Table">
                        <thead>
                            <tr>
                                <th class="text-center">SR.NO.</th>
                                <th class="text-center">Product<i class="invisible">_</i>Id</th>
                                <th class="text-center">Product<i class="invisible">_</i>Image</th>
                                <th class="text-center">Product<i class="invisible">_</i>Name</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $get_data = fetch_data('top_searched', '*', "1");
                            if ($get_data['row'] != 0) {
                                foreach ($get_data['data'] as $n => $data) {
                                    $product_id = $data['product_id'];
                                    $table_name = $data['table'];
                                    //    ----------------- Get product info -----------------
                                    $get_pro_info = fetch_data($table_name, "*", "product_id = '$product_id'");
                                    if ($get_pro_info['row'] != 0) {
                                        $get_pro_info_f = $get_pro_info['data'];
                                        $product_name = $get_pro_info_f[0]['name'];
                                        $product_main_pic = $get_pro_info_f[0]['main_pic'];
                                        $product_sub_category = $get_pro_info_f[0]['subcategory'];
                                        $get_sub_cat = fetch_data('sub_category', '*', "sub_cat_id='$product_sub_category'");
                                        if ($get_sub_cat['row'] != 0) {
                                            $get_sub_cat_f = $get_sub_cat['data'];
                                            $nav_id = $get_sub_cat_f[0]['nav_id'];
                                            $pro_path = product_img_path($nav_id);
                                        } else {
                                            $pro_path = "";
                                        }
                                    } else {
                                        $product_name  = 'Not Found';
                                        $product_main_pic  = '---';
                                    }
                            ?>
                                    <tr>
                                        <td class='text-center'> <?php echo $n + 1 ?></td>
                                        <td class='text-center'> <?php echo $product_id ?></td>
                                        <td class='text-center'>
                                            <img src='../files/<?php echo $pro_path.'/'.$product_main_pic ?>' width='100' height='100' class='image-click'>
                                        </td>
                                        <td class='text-center'><?php echo $product_name ?> </td>
                                        <td class='text-center'>
                                            <div class='dropdown no-arrow'>
                                                <a class='dropdown-toggle' href='#' role='button' id='dropdownMenuLink' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                                    <i class='fas fa-ellipsis-v fa-sm fa-fw text-gray-400'></i>
                                                </a>
                                                <div class='dropdown-menu dropdown-menu-right shadow animated--fade-in' aria-labelledby='dropdownMenuLink'>
                                                    <div class='dropdown-header'>Action</div>
                                                    <a class='dropdown-item' href='#' onclick="set_top('isset_top_searched',[{'table':'','pro_id':'<?php echo $product_id ?>'}],'')"><i class="fa  fa-trash text-danger"></i> Remove</a>
                                                </div>
                                            </div>
                                        </td>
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
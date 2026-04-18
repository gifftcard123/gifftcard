<?php require('Common/Header.php') ?>


<div class="container-fluid">



    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Product Stock</h6>
                    <div class="text-center text-md-right mt-2" style=" width:300px">

                        <button type="button" class="btn btn-primary" onclick="Export('Admi-Table', 'stock-report')"><i class="fas fa-download"></i></button>

                    </div>
                </div>

                <div class="card-body">

                    <table class="table table-bordered DataTable" width="100%" cellspacing="0" id="Admi-Table">
                        <thead>
                            <tr>
                                <th class="text-center">Product<i class="invisible">_</i>Id</th>
                                <th class="text-center">Product<i class="invisible">_</i>Image</th>
                                <th class="text-center">Product<i class="invisible">_</i>Name</th>
                                <th class="text-center">Stock</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $nav_id_data = fetch_data('navigation', '*', "1 order by nav_id asc");
                            foreach ($nav_id_data['data'] as $nav_id_arr) {

                                $nav_id = $nav_id_arr['nav_id'];
                                $table = return_table_name($nav_id);
                                $img_path = product_img_path($nav_id);
                                $get_data = fetch_data($table, '*', "1 order by col_id desc");
                                foreach ($get_data['data'] as $pro_data) {
                                    $pro_id = $pro_data['product_id'];
                                    $pro_img = $pro_data['main_pic'];
                                    $pro_name = $pro_data['name'];
                                    $pro_stock = $pro_data['stock'];

                                    if ($pro_stock <= 5) {
                                        $show_stock = "<span class='text-danger font-weight-bolder'>$pro_stock</span>";
                                    } else {
                                        $show_stock = "<span class='text-success font-weight-bolder'>$pro_stock</span>";
                                    }
                                    if ($pro_stock == 0) {
                                        $status = "<span class='badge badge-danger'>out of stock</span>";
                                    } else {
                                        $status = "<span class='badge badge-success'>instock</span>";
                                    }

                            ?>

                                    <tr>
                                        <td class="text-center"><?php echo $pro_id ?></td>
                                        <td class="text-center">
                                            <img src='../files/<?php echo $img_path.'/'.$pro_img ?>' width='100' height='100' class='image-click'>
                                        </td>
                                        <td class="text-center"><?php echo $pro_name ?></td>
                                        <td class="text-center"><?php echo $show_stock ?></td>
                                        <td class="text-center"><?php echo $status ?></td>
                                        <!-- <td class='text-center'>
                                                <div class='dropdown no-arrow'>
                                                    <a class='dropdown-toggle' href='#' role='button' id='dropdownMenuLink' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                                        <i class='fas fa-ellipsis-v fa-sm fa-fw text-gray-400'></i>
                                                    </a>
                                                    <div class='dropdown-menu dropdown-menu-right shadow animated--fade-in' aria-labelledby='dropdownMenuLink'>
                                                        <div class='dropdown-header'>Action</div>
                                                        <a class='dropdown-item' href='#'><i class="fa  fa-trash text-danger"></i> Remove</a>
                                                    </div>
                                                </div>
                                            </td> -->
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
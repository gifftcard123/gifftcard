<?php require('Common/Header.php') ?>
<?php
if (isset($_POST['submit'])) {
    $pro_id = $_GET['pro_id'];
    echo $pro_id;
}
?>

<div class="container-fluid">

    <div class="row">

        <div class="col-12 mb-3">
            <?php back_btn('my_product.php', 'My Products') ?>
        </div>

        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center text-uppercase" style="width:300px">Product</h6>
                    <div class="text-center text-md-right mt-2" style=" width:300px">

                        <a href='category.php' class="btn btn-primary" data-toggle="tooltip" data-placement="auto" title="Add"><i class="fas fa-plus"></i></a>
                    </div>
                </div>

                <div class="card-body">
                    <table class="table table-bordered DataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th class="text-center">Image</th>
                                <th class="text-center">Category</th>
                                <th class="text-center">Brand<i class="invisible">_</i>Name</th>
                                <th class="text-center">Rucard_Discount</th>
                                <th class="text-center">Discount</th>
                                <th class="text-center">Denomination</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php
                            $get_data = fetch_data('brands', '*', '1=1');
                            $get_r = $get_data['row'];
                            $get_f = $get_data['data'];

                            for ($i = 0; $i < count($get_f); $i++) {
                                $BrandName = $get_f[$i]['BrandName'];
                                $Discount = $get_f[$i]['Discount'];
                                $CDiscount = $get_f[$i]['customer_dis'];
                                $Pricelist = $get_f[$i]['DenominationList'];
                                $category = $get_f[$i]['Category'];
                                $BrandCode = $get_f[$i]['BrandCode'];
                                $main_pic = $get_f[$i]['Images'];
                                $new_pic = $get_f[$i]['main_pic'];
                                $status = $get_f[$i]['status'];
                                $look_discount = (int)$Discount . '%';
                                $brand_name = ucfirst(str_replace('_', ' ', $BrandName));
                            if (!empty($new_pic)) {
                            $img_src = "'../files/card/$new_pic'";
                            } else {
                            $img_src = $main_pic;
                            }
                            if ($status == 1) {
    $status_btn = "<i class='fas fa-toggle-on text-success'></i> Active";
} else {
    $status_btn = "<i class='fas fa-toggle-off text-danger'></i> Deactive";
}

                            if (get_num_row('top_selling', "product_id='$BrandCode'") != 0) {
                                    $top_sell_btn = "<i class = 'fas fa-toggle-on text-success'></i>";
                                } else {
                                    $top_sell_btn = "<i class = 'fas fa-toggle-off text-secondary'></i>";
                                }

                                if (get_num_row('top_searched', "product_id='$BrandCode'") != 0) {
                                    $top_search_btn = "<i class = 'fas fa-toggle-on text-success'></i>";
                                } else {
                                    $top_search_btn = "<i class = 'fas fa-toggle-off text-secondary'></i>";
                                }
                                if (get_num_row('trending', "product_id='$BrandCode'") != 0) {
                                    $trending_btn = "<i class = 'fas fa-toggle-on text-success'></i>";
                                } else {
                                    $trending_btn = "<i class = 'fas fa-toggle-off text-secondary'></i>";
                                }

                            
                                echo "
                            <tr id='pro_tr_$i'>
                                <td class='text-center'><img src=$img_src  width='100' style='border-radius: 8px;'></td>
                                <td class='text-center'>$category</td>
                                <td class='text-center'>$BrandName</td>
                                <td class='text-center'>$look_discount</td>  
                                <td class='text-center'>$CDiscount%</td>  
                                <td class='text-center'>$Pricelist</td>                                                     
                              
                                 
                               <td class = 'text-center'>
                                    <div class='dropdown no-arrow'>
                                       <a class='dropdown-toggle' href='#' role='button' id='dropdownMenuLink'
                                           data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                           <i class='fas fa-ellipsis-v fa-sm fa-fw text-gray-400'></i>
                                       </a>

                                       <div class='dropdown-menu dropdown-menu-right shadow animated--fade-in'aria-labelledby='dropdownMenuLink'>
                                            <div class='dropdown-header'>Action</div>   
                                            <a class='dropdown-item' href='product_edit.php?col_id=$BrandCode'><i class = 'fas fa-edit'></i> Edit</a>
                                            <a class='dropdown-item' href='#' onclick=set_top('isset_top_selling',[{'table':'brands','pro_id':'$BrandCode'}],'pro_tr_$i')>$top_sell_btn Top Selling</a>
                                            <a class='dropdown-item' href='#' onclick=set_top('isset_top_searched',[{'table':'brands','pro_id':'$BrandCode'}],'pro_tr_$i')>$top_search_btn Top Searched</a>
                                            <a class='dropdown-item' href='#' onclick=set_top('isset_trending',[{'table':'brands','pro_id':'$BrandCode'}],'pro_tr_$i')>$trending_btn Trending</a>
                                            <a class='dropdown-item' href='#' onclick=set_top('isset_brand_status',[{'table':'brands','pro_id':'$BrandCode'}],'pro_tr_$i')>$status_btn</a>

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
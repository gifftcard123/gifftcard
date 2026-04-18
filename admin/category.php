<?php require('Common/Header.php') ?>


<div class="container-fluid">

    <div class="row">


        <div class="col-12 mb-3">
            <?php back_btn('my_product.php', 'Products') ?>
        </div>

        <div class="col-12 mb-3">
            <h4 class="text-center label-color font-weight-bold h5">Category</h4>
        </div>


        <?php
        $color_arr = ['primary', 'success', 'warning'];

        // ----------------- getting category name --------------

        $get_cake_category_data = fetch_data('product_category', '*', "nav_id='2'");

        $get_cake_category_f = $get_cake_category_data['data'];
        $get_cake_category_r = $get_cake_category_data['row'];

        if ($get_cake_category_r != 0) {

            for ($i = 0; $i < $get_cake_category_r; $i++) {
                $get_cat_name = $get_cake_category_f[$i]['cat_name'];
                $get_cat_id = $get_cake_category_f[$i]['cat_id'];


                // ----------------- getting sub category name---------------

                $get_sub_cat_data = fetch_data('sub_category', '*', "cat_id='$get_cat_id'");

                $get_sub_cat_r = $get_sub_cat_data['row'];
                $get_sub_cat_f = $get_sub_cat_data['data'];


                $color = $color_arr[$i];
                array_push($color_arr, $color);

                echo "
              <div class='col-lg-4 col-md-6 col-12'>
               <div class='card shadow mb-4 pro-add-card'>
               <div class='card-header py-3 d-flex justify-content-between align-items-center flex-wrap'>
                   <h6 class='m-0 font-weight-bold text-$color  text-center' style='width:300px'>$get_cat_name</h6>
               </div>

               <div class='card-body pro-add-card-body-$color'>
                <table class='table table-borderless pro-table pro-table-$color'>

                 ";


                if ($get_sub_cat_r != 0) {
                    for ($j = 0; $j < $get_sub_cat_r; $j++) {
                        $sub_cat_name = $get_sub_cat_f[$j]['sub_cat_name'];
                        $sub_cat_id = $get_sub_cat_f[$j]['sub_cat_id'];
                        echo "<tr>
                                <td>$sub_cat_name</td>
                                <td><a href='add_product.php?cat_id=$get_cat_id&sub_cat_id=$sub_cat_id' class='text-md'>+</a></td>
                              </tr>";
                    }
                } else {
                    echo "
                    <div class='h-100 w-100 d-flex justify-content-center align-items-center'>
                        <img src='../files/icons/not-found.png'>
                    </div>
                    ";
                }

                echo "
                </table>
                </div>
                 </div>
                 </div>
               ";
            }
        }else{
            echo "
            <div class='h-100 w-100 d-flex justify-content-center align-items-center'>
                <img src='../files/icons/not-found.png'>
            </div>
            ";
        }

        ?>

    </div>


</div>

<?php require('Common/Footer.php') ?>


</body>

</html>
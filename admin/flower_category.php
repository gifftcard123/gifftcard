<?php require('Common/Header.php') ?>


<div class="container-fluid">

    <div class="row">


        <div class="col-12 mb-3">
            <?php back_btn('add_new_product.php', 'Products') ?>
        </div>

        <div class="col-12 mb-3">
            <h4 class="text-center label-color font-weight-bold h5">Brands</h4>
        </div>

<?php
$color = "primary"; // single color for all category card

// Fetch unique categories
$get_cake_category_data = fetch_data('brands', 'DISTINCT(Category) as Category', "1");
$get_cake_category_f = $get_cake_category_data['data'];
$get_cake_category_r = $get_cake_category_data['row'];

echo "
<div class='col-12'>
    <div class='card shadow mb-4 pro-add-card'>
    
        <div class='card-header py-3 d-flex justify-content-between align-items-center flex-wrap'>
            <h6 class='m-0 font-weight-bold text-$color' style='width:300px'>
                ALL CATEGORY
            </h6>
        </div>

        <div class='card-body pro-add-card-body-$color'>
            <table class='table table-borderless pro-table pro-table-$color'>
";

if ($get_cake_category_r != 0) {

    for ($i = 0; $i < $get_cake_category_r; $i++) {

        $get_cat_name = $get_cake_category_f[$i]['Category'];

        echo "
                <tr>
                    <td>$get_cat_name</td>
                    <td><a href='manage_product.php?category=$get_cat_name' class='text-md'>+</a></td>
                </tr>
        ";
    }

} else {
    echo "
            <tr>
                <td colspan='2' class='text-center'>
                    <img src='../files/icons/not-found.png'>
                </td>
            </tr>
    ";
}

echo "
            </table>
        </div>

    </div>
</div>
";
?>



    </div>


</div>

<?php require('Common/Footer.php') ?>


</body>

</html>
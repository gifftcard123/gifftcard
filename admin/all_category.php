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

// Fetch all category values (JSON or CSV)
$sql = "SELECT Category FROM brands WHERE Category IS NOT NULL AND Category != ''";
$result = mysqli_query($conection, $sql);

$allCategories = [];

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {

        $categoryData = trim($row['Category']);

        // Try JSON
        $decoded = json_decode($categoryData, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {

            // JSON array → push values
            foreach ($decoded as $c) {
                $allCategories[] = trim($c);
            }

        } else {

            // Not JSON → Treat as comma separated
            $parts = explode(',', $categoryData);
            foreach ($parts as $c) {
                $allCategories[] = trim($c);
            }
        }
    }
}

// Remove duplicates + empty values
$uniqueCategories = array_unique(array_filter($allCategories));

// PRINT UI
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

if (!empty($uniqueCategories)) {

    foreach ($uniqueCategories as $cat) {

        $cat_safe = htmlspecialchars($cat);
        $cat_name_display = ucfirst(str_replace('_', ' ', $cat)); // nice formatting

        echo "
                <tr>
                    <td>$cat_name_display</td>
                    <td><a href='manage_product.php?category=$cat_safe' class='text-md'>+</a></td>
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
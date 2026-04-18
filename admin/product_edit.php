<?php require('Common/Header.php') ?>

<?php
$col_id = $_GET['col_id'] ?? '';
$get_data = fetch_data('brands', '*', "BrandCode='$col_id'");
$brand = $get_data['data'][0] ?? [];

$id                   = $brand['id'] ?? '';
$BrandCode            = $brand['BrandCode'] ?? '';
$BrandName            = $brand['BrandName'] ?? '';
$Brandtype            = $brand['Brandtype'] ?? '';
$Category             = $brand['Category'] ?? '';
$DenominationList     = $brand['DenominationList'] ?? '';
$Description          = html_entity_decode($brand['Description'] ?? '');
$Discount             = $brand['Discount'] ?? '';
$customer_dis         = $brand['customer_dis'] ?? '';
$offer_dis            = $brand['offerdes'] ?? '';
$main_pic             = json_decode($brand['Images'] ?? '{}', true);
$new_pic              = $brand['main_pic'] ?? '';
$ImportantInstruction = html_entity_decode($brand['ImportantInstruction'] ?? '');
$RedeemSteps          = html_entity_decode($brand['RedeemSteps'] ?? '');
$StockAvailable       = $brand['StockAvailable'] ?? '';
$TnC                  = html_entity_decode($brand['TnC'] ?? '');
$maxPrice             = $brand['maxPrice'] ?? '';
$minPrice             = $brand['minPrice'] ?? '';
$updated_at           = $brand['updated_at'] ?? '';

 if (!empty($new_pic)) {
    $img_src = "'../files/card/$new_pic'";
} else {
    $img_src = $main_pic;
}
$get_keywords = fetch_data('search_keywords', '*', "product_id='$col_id'");

// safe access — check if fetch_data returned something useful
$keywords_data = $get_keywords['data'] ?? []; // if no 'data' key, get empty array

// default empty array for keywords
$keyword_arr = [];

// check if at least one row exists and search_keys is not empty
if (!empty($keywords_data) && !empty($keywords_data[0]['search_keys'])) {
    // decode JSON (true => associative array)
    $decoded = json_decode($keywords_data[0]['search_keys'], true);

    // ensure we have an array after decode
    if (is_array($decoded)) {
        // optionally clean: trim, remove empty strings, unique
        $decoded = array_map('trim', $decoded);
        $decoded = array_filter($decoded, function($v) { return $v !== ''; });
        $decoded = array_values(array_unique($decoded));

        $keyword_arr = $decoded;
    }
}

$new_keyword = implode('/', $keyword_arr);
$new_keyword;

?>

<div class="container-fluid">
  <div class="row">
    <div class="col-12 mb-3">
      <?php back_btn('my_product.php', 'Brands') ?>
    </div>

    <div class="col-12">
      <div class="card shadow mb-4">
        <div class="card-header py-3 text-center">
          <h6 class="m-0 font-weight-bold text-primary text-center">EDIT BRAND</h6>
        </div>

        <div class="card-body">
          <form method="POST" enctype="multipart/form-data" id="update_brand" onsubmit="updateData('update_brand', 'update_brand_details', event)">
            <input type="hidden" name="id" value="<?php echo $id ?>">

            <div class="row">
              <div class="col-lg-6 col-12 mb-3">
                <label class="form-label label-color font-weight-bold">Brand Code</label>
                <input type="text" name="BrandCode" class="form-control" value="<?php echo $BrandCode ?>" readonly>
              </div>
              <div class="col-lg-6 col-12 mb-3">
                <label class="form-label label-color font-weight-bold">Brand Name</label>
                <input type="text" name="BrandName" class="form-control" value="<?php echo $BrandName ?>" required>
              </div>
              <div class="col-lg-6 col-12 mb-3">
                <label class="form-label label-color font-weight-bold">Brand Type</label>
                <input type="text" name="Brandtype" class="form-control" value="<?php echo $Brandtype ?>">
              </div>
              <div class="col-lg-6 col-12 mb-3">
                <label class="form-label label-color font-weight-bold">Category</label>
                <input type="text" name="Category" class="form-control" value="<?php echo $Category ?>">
              </div>
              <div class="col-lg-6 col-12 mb-3">
                <label class="form-label label-color font-weight-bold">Rucard Discount</label>
                <input type="text" name="Discount" class="form-control" value="<?php echo $Discount ?>" readonly>
              </div>
              <div class="col-lg-6 col-12 mb-3">
                <label class="form-label label-color font-weight-bold"> Customer Discount</label>
                <input type="text" name="customer_dis" class="form-control" value="<?php echo $customer_dis ?>">
              </div>
              <div class="col-lg-6 col-12 mb-3">
                <label class="form-label label-color font-weight-bold">Denomination List</label>
                <input type="text" name="DenominationList" class="form-control" value="<?php echo $DenominationList ?>">
              </div>
              <div class="col-lg-6 col-12 mb-3">
                <label class="form-label label-color font-weight-bold">Max Price</label>
                <input type="number" name="maxPrice" class="form-control" value="<?php echo $maxPrice ?>">
              </div>
              <div class="col-lg-6 col-12 mb-3">
                <label class="form-label label-color font-weight-bold">Min Price</label>
                <input type="number" name="minPrice" class="form-control" value="<?php echo $minPrice ?>">
              </div>
              <div class="col-lg-6 col-12 mb-3">
                 <label class="form-label label-color font-weight-bold">Offer Description</label>
                <textarea name="offerdes" class="form-control"><?php echo $offer_dis ?></textarea>
              </div>
              
              <div class="col-lg-12 col-12 mb-3">
                <label class="form-label label-color font-weight-bold">Description</label>
                <textarea name="Description" class="form-control"><?php echo $Description ?></textarea>
              </div>
              <div class="col-lg-12 col-12 mb-3">
                <label class="form-label label-color font-weight-bold">Keywords (Seprate keywords using slash ( <b>,</b> ) and do not add (/) in last )</label>
                <textarea name="keywords" class="form-control" required><?php echo $new_keyword ?></textarea>
              </div>

              <div class="col-12 mb-3 text-center">
                <button type="submit" name="update" class="btn btn-primary">Update Brand</button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <div class="card shadow">
        <div class="card-header">
          <h4 class="text-center h5 text-primary font-weight-bold">Update Brand Images</h4>
        </div>
        <div class="card-body">
           <form method="POST" enctype="multipart/form-data" id="main-img" onsubmit="updateData('main-img','brand_Update_main_pic',event)">
                        <div class="row border-bottom mb-3">
                            <div class="col-lg-4 col-md-4 col-12 mb-3 text-md-left text-center d-flex justify-content-center align-items-center">

                                <a href=<?php echo $img_src; ?> target="_blank">
                                    <img src=<?php echo $img_src; ?> width="130" style="border-radius: 8px;">
                                </a>
                            </div>
                            <div class="col-lg-4 col-md-4 col-12 mb-3 text-md-left text-center">
                                <input type="hidden" name="BrandCode" value="<?php echo $BrandCode;?>">
                                <input type="hidden" name="img_name" value="<?php echo $img_src;?>">

                                <input type="file" name="file" accept="image/*" class="form-control files" id="main-pic" required>
                            </div>
                            <div class="col-lg-4 col-md-4 col-12 mb-3 text-center">
                                <button type="submit" name="main_sub" class="btn" style="background-color:#008080;color:#FFFFFF">Change</button>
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

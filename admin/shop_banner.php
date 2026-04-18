<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php require('Common/Header.php') ?>
<?php

if (isset($_POST['uploade_banner'])) {

    $category    = isset($_POST['category']) ? realEscape($_POST['category']) : '';
    $link        = isset($_POST['link']) ? realEscape($_POST['link']) : '';
    $expire_date = isset($_POST['date']) ? $_POST['date'] : '';

    $banner     = $_FILES['banner']['name'] ?? '';
    $banner_tmp = $_FILES['banner']['tmp_name'] ?? '';
    $banner_err = $_FILES['banner']['error'] ?? 1;

    // Empty check
    if (empty($category) || empty($expire_date) || empty($banner)) {
        DangerFun("All fields are required");
        exit;
    }

    // File upload error check
    if ($banner_err !== UPLOAD_ERR_OK) {
        DangerFun("File upload error");
        exit;
    }

    // File format validation
    if (!file_format($banner, $img_format)) {
        DangerFun("Invalid File Format");
        exit;
    }

     // IMAGE DIMENSION VALIDATION (1600x300)
    $image_info = getimagesize($banner_tmp);
    if ($image_info === false) {
        DangerFun("Invalid image file");
        exit;
    }

    $width  = $image_info[0];
    $height = $image_info[1];

    if ($width != 1600 || $height != 300) {
        DangerFun("Banner size must be exactly 1600 x 300 pixels");
        exit;
    }

    // Upload directory
    $upload_path = $_SERVER['DOCUMENT_ROOT'] . "/files/banner/";


    if (!is_dir($upload_path)) {
        mkdir($upload_path, 0777, true);
    }

    if (!is_writable($upload_path)) {
        DangerFun("Upload directory is not writable");
        exit;
    }

    $new_file = new_fileName($banner);

    $insert_col = "`category`, `link`, `banner`, `expire_date`, `status`";
    $insert_val = "'$category', '$link', '$new_file', '$expire_date', 1";

    if (insert('shop_banner', $insert_col, $insert_val)) {

        if (move_uploaded_file($banner_tmp, $upload_path . $new_file)) {
            SuccessFun("Banner Uploaded Successfully");
        } else {
            DangerFun("File move failed (permission/path issue)");
        }

    } else {
        DangerFun("Failed To Upload Banner");
    }
}

?>


 


<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">All Shop Page Banner</h6>
                    <div class="text-center text-md-right mt-2" style=" width:300px">

                        <a href='#' class="btn btn-primary" data-toggle="tooltip" data-placement="auto" title="Add" onclick="show_modal('#add_banner')"><i class="fas fa-plus"></i></a>

                    </div>
                </div>

                <div class="card-body">

                    <table class="table table-bordered DataTable" width="100%" cellspacing="0" id="Admi-Table">
                        <thead>
                            <tr>
                                <th class="text-center">SR.NO.</th>
                                <th class="text-center">Banner</th>
                                
                                <th class="text-center">Category</th>
                                <th class="text-center">Link</th>
                                <th class="text-center">Expire_Date</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $get_data = fetch_data('shop_banner', '*', "1");
                            if ($get_data['row'] != 0) {
                                foreach ($get_data['data'] as $key => $data) {
                                    $col_id = $data['col_id'];
                                    $category = $data['category'];
                                    $link = $data['link'];
                                    $category = $data['category'];
                                    $expire_date = $data['expire_date'];
                                    $banner_img = $data['banner'];
                                    

                            ?>
                                    <tr id="<?php echo "tr" . $key ?>">
                                        <td class="text-center"><?php echo $key + 1 ?></td>
                                        <td class="text-center"> <img src="../files/banner/<?php echo $banner_img ?>" class="image-click" height="100"></td>
                                        <td class="text-center"><?php echo $category ?></td>
                                        <td class="text-center"><?php echo $link ?></td>
                                        <td class="text-center"><?php echo $expire_date ?></td>
                                        <td class='text-center'>
                                            <div class='dropdown no-arrow'>
                                                <a class='dropdown-toggle' href='#' role='button' id='dropdownMenuLink' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                                    <i class='fas fa-ellipsis-v fa-sm fa-fw text-gray-400'></i>
                                                </a>

                                                <div class='dropdown-menu dropdown-menu-right shadow animated--fade-in' aria-labelledby='dropdownMenuLink'>
                                                    <div class='dropdown-header'>Action</div>
                                                    <a class='dropdown-item' href='shop_banner_edit.php?col_id=<?php echo $col_id ?>'><i class='fas fa-edit'></i> Edit</a>
                                                    <a class='dropdown-item' href='#' onclick="deleteSingle_with_file('isset_delete_shop_banner',[{'col_id':'<?php echo $col_id ?>'}],'<?php echo 'tr' . $key ?>')"><i class='fas fa-trash-alt'></i> Delete</a>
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



<!-- ------------------------- Modal Tem--------------- -->


<div class="modal fade" id="add_banner" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header" style="background-color: #008080;">
                    <h5 class="modal-title text-light font-weight-bold">Add Slider Banner</h5>
                    <button class="close text-light" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <i class="fas fa-times"></i>
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container">
                        <div class="row">

                            <div class="col-12 mb-3">
                                <label class="form-label label-color">Category</label>
                                  <?php
$sql = "SELECT Category FROM brands WHERE Category IS NOT NULL AND Category != ''";
    $result = mysqli_query($conection, $sql);

if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $categoryData = trim($row['Category']);

            // Try to decode JSON
            $decoded = json_decode($categoryData, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                // Valid JSON array
                foreach ($decoded as $c) {
                    $allCategories[] = trim($c);
                }
            } else {
                // Not JSON — treat as comma-separated list
                $parts = explode(',', $categoryData);
                foreach ($parts as $c) {
                    $allCategories[] = trim($c);
                }
            }
        }
    }

     $uniqueCategories = array_unique(array_filter($allCategories));
echo "<select name='category' class='form-control border' required>";

    if (!empty($uniqueCategories)) {
        foreach ($uniqueCategories as $category) {
            $category_safe = htmlspecialchars($category);
            $category_name = ucfirst(str_replace('_', ' ', $category));
            echo "<option value='$category_name'>{$category_name}</option>";
        }
    } else {
        echo "<option value=''>No Categories Found</option>";
    }

    echo "  </select>";

?>                     
                            
                               
                                
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label label-color">Link</label>
                                <input type="text" name="link" class="form-control" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label label-color">Banner Image (1600*300)</label>
                                <input type="file" accept="image/*" name="banner" class="form-control" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label label-color">Expire Date</label>
                                <input type="date" name="date" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button type="submit"  name="uploade_banner" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require('Common/Footer.php') ?>


</body>

</html>
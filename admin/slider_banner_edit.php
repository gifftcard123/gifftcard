<?php require('Common/Header.php') ?>
<?php
$col_id = $_GET['col_id'];
goback($col_id);

$get_data = fetch_data('slider_banner', '*', "col_id='$col_id'");
$get_f = $get_data['data'];

$banner_link = $get_f[0]['link'];
$banner_img = $get_f[0]['banner'];

if (isset($_POST['update'])) {
    $link = realEscape($_POST['link']);
    $banner_file = $_FILES['banner_file']['name'];
    $banner_file_tmp = $_FILES['banner_file']['tmp_name'];

     // IMAGE DIMENSION VALIDATION (1600x480)
    $image_info = getimagesize($banner_file_tmp);
    if ($image_info === false) {
        DangerFun("Invalid image file");
    }

    $width  = $image_info[0];
    $height = $image_info[1];

    if ($width != 1600 || $height != 480) {
        DangerFun("Banner size must be exactly 1600 x 480 pixels");
    }

    if ($banner_file != '') {
        $new_file_name = new_fileName($banner_file);
        update_image('slider_banner', "`banner` = '$new_file_name'", "col_id = '$col_id'", "../files/banner/", $banner_img, $new_file_name, $banner_file_tmp);

        $update_field = "
         `link`='$link'
        ";
        $update_status =  update_data('slider_banner', $update_field, "col_id='$col_id'");
        if ($update_status) {
            SuccessFun('Banner updated successfully');
        } else {
            DangerFun('Failed to update banner');
        }
    } else {
        $update_field = "
        `link`='$link'
       ";
        $update_status =  update_data('slider_banner', $update_field, "col_id='$col_id'");
        if ($update_status) {
            SuccessFun('Banner updated successfully');
        } else {
            DangerFun('Failed to update banner');
        }
    }
}

?>

<div class="container-fluid">




    <div class="row">

      <div class="col-12 mb-3">
         <?php back_btn('slider_banner.php', 'All Slider') ?>
      </div> 

        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Update Banner</h6>

                </div>

                <div class="card-body d-flex justify-content-center align-items-center">
                    <form method="POST" class="border p-5 rounded" style="max-width:500px" enctype="multipart/form-data">
                        <div class="row">

                            <!-----------------------Hidden Input----------------->
                            <input type="hidden" name="col_id" value="<?php echo $col_id ?>">
                            <div class="col-12 mb-3 d-flex justify-content-center">
                                <img src="../files/banner/<?php echo $banner_img ?>" height="100">
                            </div>


                            <div class="col-12 mb-3">
                                <label class="form-label label-color">Banner Link</label>
                                <input type="text" name="link" class="form-control" value="<?php echo $banner_link ?>" placeholder="Banner Link">
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label label-color">Banner Image</label>
                                <input type="file" name="banner_file" accept="image/*" class="form-control">
                            </div>
                            <div class="col-12 mb-3 text-center">
                                <button type="submit" name="update" class="btn btn-primary pl-5 pr-5 pt-2 pb-2">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<?php require('Common/Footer.php') ?>


</body>

</html>
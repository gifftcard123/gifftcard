<?php require('Common/Header.php') ?>
<?php
// $get_data = fetch_data('slider_banner', "*", "1=1 limit 1");
// echo  $get_r = $get_data['row'];
// $get_f = $get_data['data'];
if (isset($_POST['uploade_banner'])) {
    $link =  realEscape($_POST['link']);
    $banner = $_FILES['banner']['name'];
    $banner_tmp = $_FILES['banner']['tmp_name'];

      // IMAGE DIMENSION VALIDATION (1600x300)
    $image_info = getimagesize($banner_tmp);
    if ($image_info === false) {
        DangerFun("Invalid image file");
        exit;
    }

    $width  = $image_info[0];
    $height = $image_info[1];

    if ($width != 1600 || $height != 480) {
        DangerFun("Banner size must be exactly 1600 x 480 pixels");
        exit;
    }


    if (file_format($banner, $img_format)) {
        $get_data = fetch_data('slider_banner', "*", "1 order by pos DESC limit 1");
        $get_r = $get_data['row'];
        $get_f = $get_data['data'];
        if ($get_r != 0) {
            $pos = $get_f[0]['pos'];
            $new_pos = $pos + 1;
        } else {
            $new_pos =  1;
        }

        $new_file  = new_fileName($banner);
        $new_link = htmlentities($link);

        $insert_col = "`banner`, `link`, `pos`";
        $inser_val = "'$new_file','$new_link','$new_pos'";

        if (insert('slider_banner', $insert_col, $inser_val)) {
            move_uploaded_file($banner_tmp, "../files/banner/" . $new_file);
            SuccessFun('Banner Uploaded Successfully');
        } else {
            DangerFun("Failed To Upload Banner");
        }
    } else {
        DangerFun("Invalid File Format");
    }
}

?>

<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">All Slider Banner</h6>
                    <div class="text-center text-md-right mt-2" style=" width:300px">
                        <a href='slider_reset_position.php' class="btn btn-primary" data-toggle="tooltip" data-placement="auto" title="Reset Position"><i class="fas fa-sync-alt"></i></a>
                        <a href='#' class="btn btn-primary" data-toggle="tooltip" data-placement="auto" title="Add" onclick="show_modal('#add_banner')"><i class="fas fa-plus"></i></a>

                    </div>
                </div>

                <div class="card-body">

                    <table class="table table-bordered DataTable" width="100%" cellspacing="0" id="Admi-Table">
                        <thead>
                            <tr>
                                <th class="text-center">SR.NO.</th>
                                <th class="text-center">Banner</th>
                                <th class="text-center">Link</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $get_banner = fetch_data('slider_banner', '*', "1");
                            if ($get_banner['row'] != 0) {
                                $n = 1;
                                foreach ($get_banner['data'] as $banner_f) {
                                    $col_id = $banner_f['col_id'];
                                    $banner_img = $banner_f['banner'];
                                    $banner_link = $banner_f['link'];

                            ?>

                                    <tr id="<?php echo 'tr' . $n; ?>">
                                        <td class="text-center font-weight-bold"><?php echo $n ?></td>
                                        <td class="text-center">
                                            <img src="../files/banner/<?php echo $banner_img ?>" class='image-click' height="100">
                                        </td>
                                        <td class="text-center"><?php echo html_entity_decode($banner_link)  ?></td>
                                        <td class='text-center'>
                                            <div class='dropdown no-arrow'>
                                                <a class='dropdown-toggle' href='#' role='button' id='dropdownMenuLink' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                                    <i class='fas fa-ellipsis-v fa-sm fa-fw text-gray-400'></i>
                                                </a>

                                                <div class='dropdown-menu dropdown-menu-right shadow animated--fade-in' aria-labelledby='dropdownMenuLink'>
                                                    <div class='dropdown-header'>Action</div>
                                                    <a class='dropdown-item' href='#' onclick="deleteSingle_with_file('isset_delete_slider_banner',[{'col_id':'<?php echo $col_id ?>'}],'<?php echo 'tr' . $n; ?>')"><i class='fas fa-trash-alt'></i> Delete</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                            <?php
                                    $n++;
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
                    <h5 class="modal-title text-light font-weight-bold">Add Home Banner</h5>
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
                                <label class="form-label label-color">Banner Link</label>
                                <input type="text" name="link" class="form-control" placeholder="Banner Link">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label label-color">Banner Image (1600*480)</label>
                                <input type="file" accept="image/*" name="banner" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="uploade_banner" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require('Common/Footer.php') ?>


</body>

</html>
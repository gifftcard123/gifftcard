<?php require('Common/Header.php') ?>
<?php
$col_id = $_GET['col_id'];
goback($col_id);

$get_data = fetch_data('shop_banner', '*', "col_id='$col_id'");
$get_f = $get_data['data'];
$category = $get_f[0]['category'];
$link = $get_f[0]['link'];
$expire_date = $get_f[0]['expire_date'];

$banner_img = $get_f[0]['banner'];

if (isset($_POST['update'])) {

    $link  = isset($_POST['link']) ? realEscape($_POST['link']) : '';
    $date = isset($_POST['date']) ? $_POST['date'] : '';

    $update_field = "
        `link` = '$link',
        `expire_date` = '$date'
    ";

    $update_status = update_data('shop_banner', $update_field, "col_id='$col_id'");

    if ($update_status) {
        SuccessFun('Link and Date updated successfully');
    } else {
        DangerFun('Failed to update Link and Date');
    }
}


?>

<div class="container-fluid">

    <div class="row">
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
                                <img src="../files/banner/<?php echo $banner_img ?>" width="100%">
                            </div>


                            <div class="col-12 mb-3">
                                <label class="form-label label-color">Link</label>
                                <input type="text" name="link" value="<?php echo $link ?>" class="form-control" required>
                            </div>
                            <div class="col-12 mb-3">
                                 <label class="form-label label-color">Expire Date</label>
                                <input type="date" name="date" value="<?php echo $expire_date?>" class="form-control" required>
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
<?php require('Common/Header.php') ?>
<?php
if (isset($_POST['update'])) {
    $col_arr = $_POST['col'];
    $pos_arr = $_POST['pos'];

   


    for ($i = 0; $i < count($col_arr); $i++) {
        $col = $col_arr[$i];
        $pos = $pos_arr[$i];
        $field = "`pos`='$pos'";
        update_data('slider_banner', $field, "col_id = '$col'");

    }
    SuccessFun('Position Updated Succssefully');
}
?>

<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Reset Banner Position</h6>

                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <table class="table table-bordered" width="100%" cellspacing="0" id="Admi-Table">
                            <?php
                            $get_data = fetch_data('slider_banner', '*', "1 order by pos asc");
                            if ($get_data['row'] != 0) {
                                foreach ($get_data['data'] as $data) {
                                    $col = $data['col_id'];
                                    $banner_img = $data['banner'];
                                    $banner_pos = $data['pos'];
                            ?>
                                    <tr>
                                        <td><img src="../files/banner/<?php echo $banner_img ?>" height="100" class="image-click"></td>
                                        <td>
                                            <input type="hidden" name="col[]" value="<?php echo $col ?>">
                                            <input type="number" name="pos[]" class="form-control" required value="<?php echo $banner_pos ?>">
                                        </td>
                                    </tr>
                                <?php
                                }
                                ?>
                                <tr>
                                    <td colspan="2" class="text-center">
                                        <button type="submit" name="update" class="btn btn-primary">Update</button>
                                    </td>
                                </tr>

                            <?php
                            }
                            ?>
                        </table>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require('Common/Footer.php') ?>


</body>

</html>
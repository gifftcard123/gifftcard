<?php require('Common/Header.php');
$col_id = $_GET['col_id'];
goback($col_id);


$get_data = fetch_data('discount_coupon', '*', "col_id = '$col_id'");

$get_data_r = $get_data['row'];
$get_data_f = $get_data['data'];


if (isset($_POST['update'])) {
    $coupon_code = realEscape('coupon_code');
    $amount = realEscape('amount');
    $v_upto = realEscape('v_upto');
    $v_start = realEscape('v_start');
    $v_end = realEscape('v_end');
    $des = realEscape('des');


    $insert_field = "`coupon_code`, `amount`, `v_start`, `v_end`, `des`";
    $insert_val = "'', '', '', '', ''";

    $update = "
        `coupon_code`='$coupon_code',
        `amount`='$amount',
        `v_upto`='$v_upto',
        `v_start`='$v_start',
        `v_end`='$v_end',
        `des`='$des'
        ";

    if (update_data('discount_coupon', $update, "col_id = '$col_id'")) {
        SuccessFun('Coupon code updated successfully');
    } else {
        DangerFun('Failed to updated coupon code');
    }
}

?>

<div class="container-fluid">

    <div class="row">

        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Add Discount Coupon</h6>
                </div>
                <div class="card-body">
                    <table class="table" width="100%" cellspacing="0">
                        <form method="POST">
                            <div class="row pb-4">
                                <div class="col-lg-6 col-12 mb-3">
                                    <label class="form-label label-color font-weight-bold">Coupon Code</label>
                                    <input type="text" name="coupon_code" class="form-control make_capital" value="<?php echo $get_data_f[0]['coupon_code'] ?>" required placeholder="Coupon Code" maxlength="10">
                                </div>
                                <div class="col-lg-6 col-12 mb-3">
                                    <label class="form-label label-color font-weight-bold">Amount %</label>
                                    <input type="number" name="amount" class="form-control make_capital" value="<?php echo $get_data_f[0]['amount'] ?>" required placeholder="Amount %">
                                </div>
                                <div class="col-lg-6 col-12 mb-3">
                                    <label class="form-label label-color font-weight-bold">Valid Upto</label>
                                    <input type="number" name="v_upto" value="<?php echo $get_data_f[0]['v_upto'] ?>" class="form-control" required>
                                </div>
                                <div class="col-lg-6 col-12 mb-3">
                                    <label class="form-label label-color font-weight-bold">Validity Start</label>
                                    <input type="date" name="v_start" value="<?php echo $get_data_f[0]['v_start'] ?>" class="form-control" required>
                                </div>
                                <div class="col-lg-6 col-12 mb-3">
                                    <label class="form-label label-color font-weight-bold">Validity End</label>
                                    <input type="date" name="v_end" class="form-control" value="<?php echo $get_data_f[0]['v_end'] ?>" required>
                                </div>
                                <div class="col-lg-6 col-12 mb-3">
                                    <label class="form-label label-color font-weight-bold">Description</label>
                                    <textarea type="text" name="des" class="form-control" required>
                                    <?php echo $get_data_f[0]['des'] ?>
                                    </textarea>
                                </div>
                                <div class="col-12 mb-3 text-center">
                                    <button type="submit" name="update" class="btn btn-primary ">Update</button>
                                </div>
                            </div>
                        </form>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require('Common/Footer.php') ?>


</body>

</html>
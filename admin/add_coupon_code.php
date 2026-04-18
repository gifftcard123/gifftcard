<?php require('Common/Header.php');
if (isset($_POST['add'])) {
    $coupon_code = realEscape('coupon_code');
    $amount = realEscape('amount');
    $v_upto = realEscape('v_upto');
    $v_start = realEscape('v_start');
    $v_end = realEscape('v_end');
    $des = realEscape('des');

    if (get_num_row('discount_coupon', "coupon_code = '$coupon_code'") == 0) {
        $insert_field = "`coupon_code`, `amount`,`v_upto`, `v_start`, `v_end`, `des`";
        $insert_val = "'$coupon_code', '$amount','$v_upto', '$v_start', '$v_end', '$des'";
        if (insert('discount_coupon', $insert_field, $insert_val)) {
            SuccessFun('Coupon code added successfully');
        } else {
            DangerFun('Failed to add coupon code');
        }
    } else {
        DangerFun('Coupon code already used. Please choose another coupon code');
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
                                    <input type="text" name="coupon_code" class="form-control make_capital" required placeholder="Coupon Code" maxlength="10">
                                </div>
                                <div class="col-lg-6 col-12 mb-3">
                                    <label class="form-label label-color font-weight-bold">Amount %</label>
                                    <input type="number" name="amount" class="form-control" required placeholder="Amount %">
                                </div>
                                <div class="col-lg-6 col-12 mb-3">
                                    <label class="form-label label-color font-weight-bold">Valid Upto</label>
                                    <input type="number" name="v_upto" class="form-control" placeholder="Valid Upto" required>
                                </div>
                                <div class="col-lg-6 col-12 mb-3">
                                    <label class="form-label label-color font-weight-bold">Validity Start</label>
                                    <input type="date" name="v_start" class="form-control" required>
                                </div>
                                <div class="col-lg-6 col-12 mb-3">
                                    <label class="form-label label-color font-weight-bold">Validity End</label>
                                    <input type="date" name="v_end" class="form-control" required>
                                </div>
                                <div class="col-lg-6 col-12 mb-3">
                                    <label class="form-label label-color font-weight-bold">Description</label>
                                    <textarea type="text" name="des" class="form-control" required></textarea>
                                </div>
                                <div class="col-12 mb-3 text-center">
                                    <button type="submit" name="add" class="btn btn-primary ">Add</button>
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
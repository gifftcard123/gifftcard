<?php require('Common/Header.php') ?>
<?php
$col_id = $_GET['col_id'];
goback($col_id);

$get_data = fetch_data('ship_slot', '*', "col_id='$col_id'");
$get_f = $get_data['data'];

if (isset($_POST['update'])) {
    $slot = realEscape('slot');
    $price = realEscape('price');

    $fields = "
      `slot`='$slot',
      `price`='$price'
       ";
    if (update_data('ship_slot', $fields, "col_id='$col_id'")) {
        SuccessFun('Data updated successfully');
    } else {
        DangerFun('Failed to update data');
    }
}
?>

<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Update Shipping Slot</h6>

                </div>

                <div class="card-body d-flex justify-content-center align-items-center">
                    <form method="POST" class="border p-5 rounded" style="max-width:500px">
                        <div class="row">

                            <!-----------------------Hidden Input----------------->
                            <input type="hidden" name="col_id" value="<?php echo $col_id ?>">

                            <div class="col-12 mb-3">
                                <label class="form-label label-color">Slot</label>
                                <input type="text" name="slot" class="form-control make_capital" value="<?php echo $get_f[0]['slot']  ?>" required placeholder="Slot">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label label-color">Price</label>
                                <input type="number" name="price" class="form-control" value="<?php echo $get_f[0]['price'] ?>" required placeholder="Price">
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
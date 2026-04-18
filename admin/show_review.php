<?php require('Common/Header.php') ?>
<?php
$col_id = $_GET['col_id'];
goback($col_id);
$get_data = fetch_data('reviews', '*', "col_id= '$col_id'");
if ($get_data['row'] == 0) {
    echo "<script>window.history.back()</script>";
} else {
    $get_data_f = $get_data['data'];
    $col_id = $get_data_f[0]['col_id'];
    $product_id = $get_data_f[0]['product_id'];
    $name = $get_data_f[0]['name'];
    $email = $get_data_f[0]['email'];
    $comment = $get_data_f[0]['comment'];
    $stars = $get_data_f[0]['stars'];
    $date = $get_data_f[0]['date'];
    $file = $get_data_f[0]['file'];
    $reply = $get_data_f[0]['reply'];
    $reply_date = $get_data_f[0]['reply_date'];
    $src = "../files/reviews/$file";
}


if (isset($_POST['submit'])) {
    $reply = realEscape('reply');

    if($reply_date == ''){
        $reply_date = date('d-M-Y'); 
    } 
    $field = "`reply`='$reply', `reply_date`='$reply_date'";

    if (update_data('reviews', $field, "col_id = '$col_id'")) {
        SuccessFun('Reply submitted successfully');
    } else {
        DangerFun('Failed to add reply');
    }
}
 
?>

<div class="container-fluid">



    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Reviews</h6>

                </div>

                <div class="card-body">
                    <table class="table table-bordered">

                        <tr>
                            <th class="text-center">Product ID</th>
                            <td><?php echo $product_id ?></td>
                        </tr>
                        <tr>
                            <th class="text-center">Name</th>
                            <td><?php echo $name ?></td>
                        </tr>
                        <tr>
                            <th class="text-center">Email</th>
                            <td><?php echo $email ?></td>
                        </tr>
                        <tr>
                            <th class="text-center">Stars</th>
                            <td><?php echo $stars ?></td>
                        </tr>
                        <tr>
                            <th class="text-center">Picture</th>
                            <td> <img src="<?php echo $src ?>" height="200"> </td>
                        </tr>
                        <tr>
                            <th class="text-center">Comment</th>
                            <td style="width: 70%;"><?php echo $comment ?></td>
                        </tr>
                        <tr>
                            <th class="text-center">Date </th>
                            <td><?php echo $date ?></td>
                        </tr>
                        <tr>
                            <th class="text-center">Reply Date </th>
                            <td><?php echo $reply_date ?></td>
                        </tr>
                        <tr>
                            <th class="text-center">Reply</th>
                            <td>
                                <form method="POST">
                                    <textarea name="reply" name="reply" class="form-control" required><?php echo $reply ?></textarea>
                                    <button type="submit" class="btn btn-primary mt-2" name="submit">Submit</button>
                                </form>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
</div>

<?php require('Common/Footer.php') ?>

</body>

</html>
<?php require('Common/Header.php') ?>
<?php


if ($_GET['col_id']) {
    $col_id = $_GET['col_id'];
    $select = mysqli_query($conn, "SELECT * FROM `customer_reviews` where col_id = '$col_id'");
    $fetch = mysqli_fetch_assoc($select);
}

if (isset($_POST['Update'])) {
    $name = trim($_POST['name']);
    $date = trim($_POST['date']);
    $time = trim($_POST['time']);
    $review = trim($_POST['review']);

    $Update = "UPDATE `customer_reviews` SET 
        `name` = '$name',
        `date` = '$date',
        `time` = '$time',
        `review` = '$review'
          where col_id = '$col_id'
          ";
    if (mysqli_query($conn, $Update)) {
        SuccessFun('Review Updated Successfully');
    } else {
        DangerFun('Failed To Update Review');
    }
}
 
?>


<!-- Begin Page Content -->
<div class="container-fluid">
    <div class="row bg-white shadow rounded pt-3 pb-3">
        <div class="col-12">
            <h3>Edit customer_Reviews</h3>
        </div>
        <div class="col-12">
            <form method="POST" enctype="multipart/form-data" class="mt-5 p-4 border">
                <div class="row">
                    <div class="col-lg-6 col-12 mb-3">
                        <label class="form-label font-weight-bolder">Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $fetch['name'] ?>"
                            required placeholder="Name">
                    </div>
                    <div class="col-lg-6 col-12 mb-3">
                        <label class="form-label font-weight-bolder">Date</label>
                        <input type="date" name="date" class="form-control" value="<?php echo $fetch['date'] ?>"
                            required>
                    </div>
                    <div class="col-lg-6 col-12 mb-3">
                        <label class="form-label font-weight-bolder">Time</label>
                        <input type="time" name="time" class="form-control" value="<?php echo $fetch['time'] ?>"
                            required>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label font-weight-bolder">Review</label>
                        <textarea name="review" class="form-control" rows="5" required>
                             <?php echo $fetch['review'] ?>
                      </textarea>
                    </div>
                    <div class="col-12 mb-3 text-center">
                        <button type="submit" name="Update" class="btn btn-primary pl-5 pr-5">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>



<!------------------------------ Modal Start ----------------------->








<?php require('Common/Footer.php') ?>

</body>

</html>
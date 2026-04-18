<?php require('Common/Header.php') ?>

<?php

if (isset($_GET['col_id'])) {
    $delete_col = $_GET['col_id'];

    $Delete = "DELETE FROM `customer_reviews` where col_id = '$delete_col'";
    if (mysqli_query($conn, $Delete)) {
        echo "<script>alert('Data Deleted Successfully')
         window.location.href = 'all_reviews.php'
        </script>";
    } else {
        echo "<script>alert('Failed To Delete Data')
        window.location.href = 'all_reviews.php'
       </script>";
    }
}


if (isset($_POST['add'])) {
    $name = realEscape( 'name');
    $date = realEscape( 'date');
    $time = realEscape( 'time');
    $review = realEscape( 'review');

    $insert_col  = "`name`, `review`, `date`, `time`";
    $insert_val = "'$name','$review','$date','$time'";

    if (insert('customer_reviews', $insert_col, $insert_val)) {
        SuccessFun('Review Added Successfully');
    } else {
        DangerFun('Failed To Add Review');
    }
}

 
?>


<div class="container-fluid">



    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">
                        Customers Reviews</h6>
                    <div class="text-center text-md-right mt-2" style=" width:300px">
                       
                        <a href='#' class="btn btn-primary" data-toggle="tooltip" data-placement="auto" title="Add"
                            onclick="show_modal('#add-review')"><i class="fas fa-plus"></i></a>

                    </div>
                </div>

                <div class="card-body">
                    <table class="table table-bordered DataTable" width="100%" cellspacing="0" id="Admi-Table">
                        <thead>
                            <tr>

                        
                                <th class="text-center">Name</th>
                                <th class="text-center">Date</th>
                                <th class="text-center">Time</th>
                                <th class="text-center">Review</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $select = mysqli_query($conn, "SELECT * FROM `customer_reviews` order by col_id DESC");
                            $get_data = fetch_data('customer_reviews', '*', "1");
                        
                            if($get_data['row'] != 0){
                                 foreach($get_data['data'] as $data){
                                    echo "
                                    <tr>
                                      <td class='text-center'>$data[name]</td>
                                      <td class='text-center'>$data[date]</td>
                                      <td class='text-center'>$data[time]</td>
                                      <td class='text-justify'>$data[review]</td>
                                      <td class='text-center'>
                                          <a href='all_reviews.php?col_id=$data[col_id]' class='btn btn-primary mt-3'><i class='fas fa-trash'></i></a>
                                          <a href='reviews_edit.php?col_id=$data[col_id]' class='btn btn-primary mt-3'><i class='fas fa-edit'></i></a>
                                      </td>
                                    </tr>
                               ";

                           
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



<div class="modal fade" id="add-review" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header" style="background-color: #008080;">
                    <h5 class="modal-title text-light font-weight-bold">Add Review</h5>
                    <button class="close text-light" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <i class="fas fa-times"></i>
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label font-weight-bolder">Name</label>
                                <input type="text" name="name" class="form-control" required placeholder="Name">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label font-weight-bolder">Date</label>
                                <input type="date" name="date" class="form-control" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label font-weight-bolder">Time</label>
                                <input type="time" name="time" class="form-control" required>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label font-weight-bolder">Review</label>
                                <textarea name="review" class="form-control" rows="5" required>  </textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="add" class="btn btn-primary">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>






<?php require('Common/Footer.php') ?>
</body>

</html>
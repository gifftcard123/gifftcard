<?php require('Common/Header.php') ?>


<div class="container-fluid">



    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Products Reviews</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered DataTable" width="100%" cellspacing="0" id="Admi-Table">
                        <thead>
                            <tr>
                                <th class="text-center">Product<i class="invisible">_</i>ID</th>
                                <th class="text-center">Name</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Stars</th>
                                <th class="text-center">Picture</th>
                                <th class="text-center">Comment</th>
                                <th class="text-center">Date<i class="invisible">_</i></th>
                                <th class="text-center">Reply</th>
                                <th class="text-center">Reply<i class="invisible">_</i>Date</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $get_review_data = fetch_data('reviews', '*', '1=1 order by col_id DESC');

                            $get_review_data_r = $get_review_data['row'];
                            $get_review_data_f = $get_review_data['data'];
                            if ($get_review_data_r != 0) {
                                foreach ($get_review_data_f as $review_data) {
                                    $col_id = $review_data['col_id'];
                                    $product_id = $review_data['product_id'];
                                    $name = $review_data['name'];
                                    $email = $review_data['email'];
                                    $comment = $review_data['comment'];
                                    $stars = $review_data['stars'];
                                    $date = $review_data['date'];
                                    $file = $review_data['file'];
                                    $reply = $review_data['reply'];
                                    $reply_date = $review_data['reply_date'];
                                    $src = "../files/reviews/$file";
                            ?>
                                    <tr id="<?php echo 'tr'.$col_id ?>">
                                        <td class="text-center"><?php echo  $product_id ?> </td>
                                        <td class="text-center"><?php echo  $name ?> </td>
                                        <td class="text-center"><?php echo  $email ?> </td>
                                        <td class="text-center"><?php echo  $stars ?> </td>
                                        <td class="text-center"> <img src="<?php echo $src ?>" class='image-click' height="100"> </td>
                                        <td class="text-center">
                                            <p style="width: 250px;"> <?php echo $comment ?> </p>
                                        </td>
                                        <td class="text-center"><?php echo $date ?> </td>
                                        <td class="text-center">
                                            <p style="width: 250px;"> <?php echo $reply ?> </p>
                                        </td>
                                        <td class="text-center"><?php echo $reply_date ?> </td>

                                        <td class="text-center">
                                            <div class='dropdown no-arrow'>
                                                <a class='dropdown-toggle' href='#' role='button' id='dropdownMenuLink' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                                    <i class='fas fa-ellipsis-v fa-sm fa-fw text-gray-400'></i>
                                                </a>
                                                <div class='dropdown-menu dropdown-menu-right shadow animated--fade-in' aria-labelledby='dropdownMenuLink'>
                                                    <div class='dropdown-header'>Action</div>
                                                    <a class='dropdown-item' href='show_review.php?col_id=<?php echo $col_id ?>'><i class='fas fa-eye'></i> View</a>
                                                    <a class='dropdown-item' href='#' onclick="deleteSingle_with_file('delete_product_review',[{'col_id':'<?php echo $col_id ?>'}],'<?php echo 'tr'.$col_id ?>')"><i class='fas fa-trash-alt'></i> Delete</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                            <?php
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
<?php require('Common/Footer.php') ?>
</body>
</html>
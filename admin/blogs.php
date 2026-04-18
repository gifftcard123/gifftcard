<?php require('Common/Header.php');


?>

<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <form method="post">

                    <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                        <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">All Blogs</h6>
                        <div class="text-center text-md-right mt-2" style=" width:300px">

                            <a href="add-blog.php" class="btn btn-primary" data-toggle="tooltip" data-placement="auto" title="Add"><i class="fas fa-plus"></i></a>
                        </div>
                    </div>

                    <div class="card-body">
                        <table class="table table-bordered DataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>

                                    <th class="text-center word-spacing-nowrap">Category</th>
                                    <th class="text-center word-spacing-nowrap">Title</th>
                                    <th class="text-center word-spacing-nowrap">Date</th>
                                    <th class="text-center word-spacing-nowrap">Time</th>
                                    <th class="text-center word-spacing-nowrap">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                $get_data = fetch_data("blogs", "*",  " 1 order by col_id desc");
                                $get_r = $get_data['row'];
                                $get_f = $get_data['data'];

                                if ($get_r != 0) {
                                    for ($i = 0; $i < count($get_f); $i++) {
                                        $col_id = $get_f[$i]['col_id'];
                                        $cat_id = $get_f[$i]['cat_id'];
                                        $cat_name = get_blog_category_name($cat_id);
                                        $title = $get_f[$i]['title'];
                                        $date_time = $get_f[$i]['datetime'];
                                        $date = show_date($date_time);
                                        $time = show_time($date_time);

                                        echo "
                                            <tr id='pro_tr_$i'>                                             
                                               <td class='text-center'>$cat_name</td>
                                               <td class='text-center'>$title</td>
                                               <td class='text-center'>$date</td>
                                               <td class='text-center'>$time</td>
                                               <td class = 'text-center'>
                                               <div class='dropdown no-arrow'>
                                               <a class='dropdown-toggle' href='#' role='button' id='dropdownMenuLink'
                                                   data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                                   <i class='fas fa-ellipsis-v fa-sm fa-fw text-gray-400'></i>
                                               </a>
                                               <div class='dropdown-menu dropdown-menu-right shadow animated--fade-in'
                                                   aria-labelledby='dropdownMenuLink'>
                                                   <div class='dropdown-header'>Action</div>                                                  
                                                   <a class='dropdown-item' href='blog-edit.php?col_id=$col_id'><i class = 'fas fa-edit'></i> Edit</a>
                                                   <a class='dropdown-item' href='#' onclick=deleteSingle_with_file('delete_blogs',[{'col_id':'$col_id'}],'pro_tr_$i')><i class='fas fa-trash-alt'></i> Delete</a>
                                               </div>
                                               </div>                   
                                               </td>
                                            </tr>
                                          ";
                                    }
                                }
                                ?>
                            </tbody>
                        </table>

                    </div>
                </form>
            </div>
        </div>

    </div>


</div>




<?php require('Common/Footer.php') ?>


</body>

</html>
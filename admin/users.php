<?php require('Common/Header.php') ?>


<div class="container-fluid">



    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">All Users</h6>
                </div>

                <div class="card-body">

                    <table class="table table-bordered DataTable" width="100%" cellspacing="0" id="Admi-Table">
                        <thead>
                            <tr>
                                <th class="text-center">S.No</th>
                                <th class="text-center">Name</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Phone</th>
                                <th class="text-center"><span data-toggle="tooltip" data-placement="auto" title="Date & Time Of Registration">Date<i class="invisible">_</i>&<i class="invisible">_</i>Time</span></th>
                                
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $get_user_data = fetch_data('users', '*', '1 order by col_id desc');
                            $get_r = $get_user_data['row'];
                            $get_f = $get_user_data['data'];

                            if($get_r != 0){
                                for($i = 0; $i<count($get_f); $i++){
                                    $col_id = $get_f[$i]['col_id'];
                                    $user_id = $get_f[$i]['user_id'];
                                    $name = $get_f[$i]['name'];
                                    $email = $get_f[$i]['email'];
                                    $phone = $get_f[$i]['phone'];
                                    $address = $get_f[$i]['address'];
                                    $shipping_address = $get_f[$i]['shipping_address'];
                                    $date = $get_f[$i]['date'];
                                    $time = $get_f[$i]['time'];

                                    $sr = $i+1;
                                    echo "
                                    <tr id='pro_tr_$i'>
                                       
                                       <td class='text-center'>$sr</td>
                                       <td class='text-center'>$name</td>
                                       <td class='text-center'>$email</td>
                                       <td class='text-center'>$phone</td>
                                       
                                       
                                       <td class='text-center'>$date, $time</td>
                                       
                                       <td class = 'text-center'>
                                       <div class='dropdown no-arrow'>
                                       <a class='dropdown-toggle' href='#' role='button' id='dropdownMenuLink'
                                           data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                           <i class='fas fa-ellipsis-v fa-sm fa-fw text-gray-400'></i>
                                       </a>

                                       <div class='dropdown-menu dropdown-menu-right shadow animated--fade-in'
                                           aria-labelledby='dropdownMenuLink'>
                                           <div class='dropdown-header'>Action</div>                                                  
                                           <a class='dropdown-item' href='user_profile.php?user_id=$user_id'><i class = 'fas fa-user'></i> Profile</a>
                                      </a>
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
            </div>
        </div>
    </div>


</div>



<!-- ------------------------- Modal Tem--------------- -->


<div class="modal fade" id="Register-Institute" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header" style="background-color: #008080;">
                    <h5 class="modal-title text-light font-weight-bold">head</h5>
                    <button class="close text-light" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <i class="fas fa-times"></i>
                        </span>
                    </button>
                </div>
                <div class="modal-body">

                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>




<?php require('Common/Footer.php') ?>


</body>

</html>
<?php require('Common/Header.php') ?>

 

<div class="container-fluid">



    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">
                        Contact Data</h6>
                     
                </div>

                <div class="card-body">
                    <table class="table table-bordered DataTable" width="100%" cellspacing="0" id="Admi-Table">
                        <thead>
                            <tr>
                                <th class="text-center">Name</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Phone</th>
                                <th class="text-center">Place</th>
                                <th class="text-center">DOB</th>
                                <th class="text-center">Father<i class="invisible">_</i>Name</th>
                                <th class="text-center">Message</th>
                                
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            
                            $get_data = fetch_data('ser_contact_us', '*', "1");
                        
                            if($get_data['row'] != 0){
                                 foreach($get_data['data'] as $data){
                                    echo "
                                    <tr>
                                      <td class='text-center'>$data[name]</td>
                                      <td class='text-center'>$data[email]</td>
                                      <td class='text-center'>$data[mobile]</td>
                                      <td class='text-center'>$data[place]</td>
                                      <td class='text-center'>$data[dob]</td>
                                      <td class='text-center'>$data[f_name]</td>
                                      <td class='text-justify'>$data[msg]</td>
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
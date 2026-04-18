<?php require('Common/Header.php') ?>
<?php
if (isset($_GET['col_id'])) {
    $col_id = $_GET['col_id'];
    $delete = delete_single_with_file('media', "col_id='$col_id'", ['file'], '../files/media/');
    if($delete){
         echo "<script>alert('Data deleted successfully')
          window.location.href='media.php'
         </script>";
    }else{
        echo "<script>alert('Failed delete data')
        window.location.href='media.php'
       </script>";
    }
}


if (isset($_POST['upload'])) {
    $media  = $_FILES['media']['name'];
    $media_tmp  = $_FILES['media']['tmp_name'];

    for ($i = 0; $i < count($media); $i++) {
        if (file_format($media[$i], $img_format)) {
            $new_file = new_fileName($media[$i]);
            $insert_col = "`file`";
            $insert_val = "'$new_file'";
            insert('media', $insert_col, $insert_val);
            move_uploaded_file($media_tmp[$i], '../files/media/' . $new_file);
            SuccessFun('File uploaded successfully');
        }
    }
}
?>

<div class="container-fluid">



    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">All Media</h6>
                    <a href='javascript:void(0)' onclick="show_modal('#add_media')" class="btn btn-primary" data-toggle="tooltip" data-placement="auto" title="Add"><i class="fas fa-plus"></i></a>
                </div>

                <div class="card-body">
                    <div class="container">
                        <div class="row">
                            <?php
                            $get_data = fetch_data('media', '*', "1 order by col_id DESC");
                            if ($get_data['row'] != 0) {
                                foreach ($get_data['data'] as $data) {
                                    $data_file = $data['file'];
                                    $src = "https://s3designsny.com/lovestone/files/media/" . $data_file;

                            ?>
                                    <div class="col-lg-3 col-md-6 col-12 mb-3">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <img src="<?php echo $src ?>" style='max-height:200px'>
                                                </div>
                                            </div>
                                            <div class="card-footer text-center">
                                                <button class="btn btn-primary" onclick="copy_link('<?php echo $src ?>')"><i class="fas fa-link"></i></button>
                                                <a href="media.php?col_id=<?php echo $data['col_id'] ?>" class="btn btn-danger"><i class="fas fa-trash"></i></a>
                                            </div>
                                        </div>
                                    </div>
                            <?php
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="add_media" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header" style="background-color: #008080;">
                    <h5 class="modal-title text-light font-weight-bold">Upload Photos</h5>
                    <button class="close text-light" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <i class="fas fa-times"></i>
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <input type="file" class="form-control" name="media[]" required accept="image/*" multiple>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="upload" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>




<?php require('Common/Footer.php') ?>


</body>

</html>
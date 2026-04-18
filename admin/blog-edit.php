<?php require('Common/Header.php') ?>
<?php

$col_id = $_GET['col_id'];
$get_blog_data = fetch_data('blogs', '*', "col_id = '$col_id'");
$blog_data_f = $get_blog_data['data'];

$blog_cat_name = get_blog_category_name($blog_data_f[0]['cat_id']);
$blog_main_pic = $blog_data_f[0]['main_pic'];
if (isset($_POST['update'])) {

    $title = realEscape('title');
    $cat_id = realEscape('cat_id');
    $content = realEscape('content');
    $blog_content = htmlentities($content);

    $mainpic = $_FILES['mainpic']['name'];
    $mainpic_tmp = $_FILES['mainpic']['tmp_name'];
    if ($mainpic !=  '') {
        $new_file_name = new_fileName($mainpic);
        $update = "
         `cat_id` = '$cat_id',
         `title` = '$title',
         `main_pic` = '$new_file_name',
         `blog_content` = '$blog_content'
         ";
        if (file_exists("../files/blog/$blog_main_pic")) {
            unlink("../files/blog/$blog_main_pic");
        }
        move_uploaded_file($mainpic_tmp, "../files/blog/" . $new_file_name);
    } else {
        $update = "
        `cat_id` = '$cat_id',
        `title` = '$title',
        `blog_content` = '$blog_content'
        ";
    }

    if (update_data('blogs', $update, "col_id = '$col_id'")) {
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
                <div class="card-header py-3 text-center">
                    <h6 class="m-0 font-weight-bold text-primary  text-center ">
                        EDIT BLOG
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="form-label label-color font-weight-bold">Title</label>
                                <input type="text" name="title" class="form-control" required placeholder="Title" value="<?php echo $blog_data_f[0]['title'] ?>">
                            </div>
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="form-label label-color font-weight-bold">Category</label>
                                <select name="cat_id" class="form-control category_select" data-live-search='true' required>
                                    <option value="<?php echo $blog_data_f[0]['cat_id'] ?>"><?php echo $blog_cat_name ?></option>
                                    <?php echo get_blog_category() ?>
                                </select>
                            </div>
                            <div class="col-lg-12 mb-3">
                                <img src="../files/blog/<?php echo $blog_data_f[0]['main_pic'] ?>" style='max-height:100px'>
                            </div>
                            <div class="col-lg-12 col-12 mb-3">
                                <label class="form-label label-color font-weight-bold">Main Pictures</label>
                                <input type="file" name="mainpic" accept="image/*" class="form-control files" id="main-pic" onchange="image_preview('#main-pic', '#img-pre-1', 1)">
                            </div>
                            <div class="col-12 mb-3 img-priview" id="img-pre-1">

                            </div>


                            <div class="col-lg-12 col-12 mb-3">
                                <label class="form-label label-color font-weight-bold">Blog Content</label>
                                <textarea name="content" id="editor" class="form-control" required> <?php echo html_entity_decode($blog_data_f[0]['blog_content']) ?> </textarea>
                            </div>
                            <div class="col-12 mb-3 text-center">
                                <button type="submit" name="update" class="btn btn-primary pl-4 pr-4 pt-2 pb-2">Add</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>



<?php require('Common/Footer.php') ?>
<script>
    CKEDITOR.replace('editor');
</script>

</body>

</html>
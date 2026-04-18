<?php require('Common/Header.php') ?>
<?php

if (isset($_POST['add'])) {
    // EchoPre('hello');
    $title = realEscape('title');
    $cat_id = realEscape('cat_id');
    $content = realEscape('content');
    $keywords = realEscape('keywords');
    $des = realEscape('des');

    $mainpic = $_FILES['mainpic']['name'];
    $mainpic_tmp = $_FILES['mainpic']['tmp_name'];

    $new_file_name = new_fileName($mainpic);

    $blog_content = htmlentities($content);

    $insert_col = "`cat_id`, `title`,`keywords`,`description`, `main_pic`, `blog_content`";
    $insert_val = "'$cat_id','$title','$keywords','$des','$new_file_name','$blog_content'";

    if (insert('blogs', $insert_col, $insert_val)) {
        move_uploaded_file($mainpic_tmp, "../files/blog/" . $new_file_name);
        SuccessFun('Data added successfully');
    } else {
        DangerFun('Failed to add data');
    }
}

?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 text-center">
                    <h6 class="m-0 font-weight-bold text-primary  text-center ">
                        ADD BLOG
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="form-label label-color font-weight-bold">Title</label>
                                <input type="text" name="title" class="form-control" required placeholder="Title">
                            </div>
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="form-label label-color font-weight-bold">Category</label>
                                <select name="cat_id" class="form-control category_select" data-live-search='true' required>
                                    <option value="">---</option>
                                    <?php echo get_blog_category() ?>
                                </select>
                            </div>
                            <div class="col-lg-12 col-12 mb-3">
                                <label class="form-label label-color font-weight-bold">Keywords</label>
                                <input type="text" class="form-control" name="keywords" required placeholder="Keywords">
                            </div>
                            <div class="col-lg-12 col-12 mb-3">
                                <label class="form-label label-color font-weight-bold">Description</label>
                                <input type="text" class="form-control" name="des" required placeholder="Description" maxlength="160">
                            </div>
                            <div class="col-lg-12 col-12 mb-3">
                                <label class="form-label label-color font-weight-bold">Main Pictures</label>
                                <input type="file" name="mainpic" accept="image/*" class="form-control files" id="main-pic" required onchange="image_preview('#main-pic', '#img-pre-1', 1)">
                            </div>
                            <div class="col-12 mb-3 img-priview" id="img-pre-1">

                            </div>


                            <div class="col-lg-12 col-12 mb-3">
                                <label class="form-label label-color font-weight-bold">Blog Content</label>
                                <textarea name="content" id="editor" class="form-control" required> </textarea>
                            </div>
                            <div class="col-12 mb-3 text-center">
                                <button type="submit" name="add" class="btn btn-primary pl-4 pr-4 pt-2 pb-2">Add</button>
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
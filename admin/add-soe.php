<?php require('Common/Header.php') ?>
<?php

if (isset($_POST['save'])) {
    $page = realEscape('page');
    $Title = realEscape('Title');
    $des = realEscape('des');
    $keywords = realEscape('keywords');
    $keyphrase = realEscape('keyphrase');


    $insert_col = "`url`,`keyword`, `keyphrase`, `des`, `title`";
    $insert_val = "'$page','$keywords','$keyphrase','$des','$Title'";
    if (insert('seo', $insert_col, $insert_val)) {
        SuccessFun('Data added successfully');
    } else {
        DangerFun('Failed to add data');
    }
}


if (isset($_POST['save_seo_two'])) {
    $id_of = realEscape('id_of');
    $id = realEscape('id');

    $Title = realEscape('Title');
    $des = realEscape('des');
    $keywords = realEscape('keywords');
    $keyphrase = realEscape('keyphrase');

    if (get_num_row('seo', "id_of = '$id_of' and id = '$id'") == 0) {
        $insert_col = "`id_of`,`id`,`keyword`, `keyphrase`, `des`, `title`";
        $insert_val = "'$id_of','$id','$keywords','$keyphrase','$des','$Title'";
        if (insert('seo', $insert_col, $insert_val)) {
            SuccessFun('Data added successfully');
        } else {
            DangerFun('Failed to add data');
        }
    } else {
        DangerFun('Already exists');
    }
}

?>

<div class="container-fluid">


    <div class="row">
        <div class="col-12 mb-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Add Website SEO</h6>

                </div>
                <div class="card-body">

                    <form method="POST">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="label-color form-label font-weight-bold">Page</label>
                                <select name="page" class="form-control selectpicker border" data-live-search=true required>
                                    <option value="">---</option>
                                    <?php echo pages() ?>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="label-color form-label font-weight-bold">Title</label>
                                <input type="text" name="Title" class="form-control" required placeholder="Website Title">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="label-color form-label font-weight-bold">Description</label>
                                <textarea name="des" class="form-control" required placeholder="Website Description"></textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="label-color form-label font-weight-bold">Keywords</label>
                                <textarea name="keywords" class="form-control" required placeholder="Website Keywords"></textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="label-color form-label font-weight-bold">Keyphrase</label>
                                <textarea name="keyphrase" class="form-control" required placeholder="Website Keyphrases"></textarea>
                            </div>
                            <div class="col-12 mb-3 text-center">
                                <button type="submit" name="save" class="btn btn-primary">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Add Products, Product Category, Blogs, Blog Category SEO</h6>

                </div>
                <div class="card-body">

                    <form method="POST">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="label-color form-label font-weight-bold">ID Of</label>
                                <select name="id_of" class="form-control selectpicker border" data-live-search=true required>
                                    <option value="">---</option>
                                    <option value="Product">Product</option>
                                    <option value="Product Subcategory">Product Subcategory</option>
                                    <option value="Blog">Blog</option>
                                    <option value="Blog Category">Blog Category</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="label-color form-label font-weight-bold">ID</label>
                                <input type="text" name="id" class="form-control" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="label-color form-label font-weight-bold">Title</label>
                                <input type="text" name="Title" class="form-control" required placeholder="Website Title">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="label-color form-label font-weight-bold">Description</label>
                                <textarea name="des" class="form-control" required placeholder="Website Description"></textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="label-color form-label font-weight-bold">Keywords</label>
                                <textarea name="keywords" class="form-control" required placeholder="Website Keywords"></textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="label-color form-label font-weight-bold">Keyphrase</label>
                                <textarea name="keyphrase" class="form-control" required placeholder="Website Keyphrases"></textarea>
                            </div>
                            <div class="col-12 mb-3 text-center">
                                <button type="submit" name="save_seo_two" class="btn btn-primary">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>


</div>



<!-- ------------------------- Modal Tem--------------- -->



<?php require('Common/Footer.php') ?>


</body>

</html>
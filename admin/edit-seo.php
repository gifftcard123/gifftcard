<?php require('Common/Header.php') ?>
<?php

$col_id = $_GET['col_id'];
$get_data = fetch_data('seo', '*', "col_id = '$col_id'");
$get_data_f = $get_data['data'];

if (isset($_POST['save'])) {
    if (isset($_POST['id_of']) && isset($_POST['id'])) {
        $id_of = realEscape('id_of');
        $id = realEscape('id');
    }

    if (isset($_POST['page'])) {
        $page = realEscape('page');
    }

    $Title = realEscape('Title');
    $des = realEscape('des');
    $keywords = realEscape('keywords');
    $keyphrase = realEscape('keyphrase');

    if ($get_data_f[0]['id_of'] != '') {
        $update = "
        `id_of` = '$id_of',
        `id` = '$id',
        `keyword` = '$keywords',
        `keyphrase` = '$keyphrase',
        `des` = '$des',
        `title` = '$Title'
        ";
    } else {
        $update = "
        
        `url` = '$page',
        `keyword` = '$keywords',
        `keyphrase` = '$keyphrase',
        `des` = '$des',
        `title` = '$Title'
        ";
    }

 
    if (update_data('seo', $update, "col_id = '$col_id'")) {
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
                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold text-primary text-md-left text-center " style="width:300px">Website SEO</h6>

                </div>
                <div class="card-body">

                    <form method="POST">
                        <div class="row">
                            <?php
                            if ($get_data_f[0]['id_of'] == '') {
                            ?>
                                <div class="col-12 mb-3">
                                    <label class="label-color form-label font-weight-bold">Page</label>
                                    <select name="page" class="form-control selectpicker border" data-live-search=true required>
                                        <option value="<?php echo $get_data_f[0]['url'] ?>"><?php echo $get_data_f[0]['url'] ?></option>
                                        <?php echo pages() ?>
                                    </select>
                                </div>
                            <?php
                            } else {
                            ?>
                                <div class="col-12 mb-3">
                                    <label class="label-color form-label font-weight-bold">ID Of</label>
                                    <select name="id_of" class="form-control selectpicker border" data-live-search=true required>
                                        <option value="<?php echo $get_data_f[0]['id_of'] ?>"><?php echo $get_data_f[0]['id_of'] ?></option>
                                        <option value="Product">Product</option>
                                        <option value="Product Subcategory">Product Subcategory</option>
                                        <option value="Blog">Blog</option>
                                        <option value="Blog Category">Blog Category</option>
                                    </select>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="label-color form-label font-weight-bold">ID</label>
                                    <input type="text" name="id" class="form-control" required value="<?php echo $get_data_f[0]['id'] ?>">
                                </div>
                            <?php
                            }
                            ?>

                            <div class="col-12 mb-3">
                                <label class="label-color form-label font-weight-bold">Title</label>
                                <input type="text" name="Title" class="form-control" required placeholder="Website Title" value="<?php echo $get_data_f[0]['title'] ?>">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="label-color form-label font-weight-bold">Description</label>
                                <textarea name="des" class="form-control" required placeholder="Website Description"><?php echo $get_data_f[0]['des'] ?></textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="label-color form-label font-weight-bold">Keywords</label>
                                <textarea name="keywords" class="form-control" required placeholder="Website Keywords"><?php echo $get_data_f[0]['keyword'] ?></textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="label-color form-label font-weight-bold">Keyphrase</label>
                                <textarea name="keyphrase" class="form-control" required placeholder="Website Keyphrases"><?php echo $get_data_f[0]['keyphrase'] ?></textarea>
                            </div>
                            <div class="col-12 mb-3 text-center">
                                <button type="submit" name="save" class="btn btn-primary">Save</button>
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
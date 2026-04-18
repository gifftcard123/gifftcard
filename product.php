<?php include "header.php"; 
$pro_id = $_GET['pro_id'];
$sub_cat_id = $_GET['sub_cat_id'];

goback($pro_id);
goback($sub_cat_id);


$reviews = review_calculation($pro_id);



if (!isset($_SESSION['more_pro_tab'])) {
    $_SESSION['more_pro_tab'] = "all";
}


if (!isset($_SESSION['add_to_cart_extra_item'])) {
    $_SESSION['add_to_cart_extra_item'] = array();
}



$get_data = fetch_data('products', '*', "product_id='$pro_id'");
$get_r = $get_data['row'];
$get_f = $get_data['data'];

if ($get_r != 0) {
    $product_id = $get_f[0]['product_id'];
    $category_name = get_category_name($get_f[0]['category']);
    $sub_cat_name = get_sub_category_name($get_f[0]['subcategory']);
    $name = $get_f[0]['name'];
    //$price = $get_f[0]['price'];
    $discount = $get_f[0]['discount'];
    $main_pic = $get_f[0]['main_pic'];
    $other_pic = json_decode($get_f[0]['other_pic']);
    $des = $get_f[0]['des'];
    $short_des = $get_f[0]['short_des'];
    //$sell_with_category = json_decode($get_f[0]['sell_with']);
} else {
    echo "<script>window.location.href='index.php'</script>";
}
// $stock = get_stock($pro_id, 2);

?>
        <main class="main">
            <div class="container">
                <nav aria-label="breadcrumb" class="breadcrumb-nav">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"><i class="icon-gift"></i></a></li>
                        <li class="breadcrumb-item"><a href="#">  E-GIFT CARD</a></li>
                    </ol>
                </nav>

                <div class="product-single-container product-single-default">
                    <div class="cart-message d-none">
                        <strong class="single-cart-notice"><?php echo $name; ?></strong>
                        <span>has been added to your cart.</span>
                    </div>

                    <div class="row">
                        <div class="col-lg-5 col-md-6 product-single-gallery">
                            <div class="product-slider-container">
                                <?php
                                    if ($discount != "0") {
                                    ?>
                                    <div class="label-group">
                                        <div class="product-label label-hot">HOT</div>

                                    <div class="product-label label-sale">
                                        - <?php echo $discount ?>%
                                    </div>
                                </div>
                                    <?php
                                        }
                                        ?>
                               

                                <div class="product-single-carousel owl-carousel owl-theme show-nav-hover">
                                    <div class="product-item">
                                        <img class="product-single-image" src="files/card/<?php echo $main_pic; ?>"
                                            data-zoom-image="files/card/<?php echo $main_pic; ?>" width="468" height="468"
                                            alt="product" />
                                    </div>
                                    <!--<div class="product-item">
                                        <img class="product-single-image" src="assets/images/fff.png"
                                            data-zoom-image="assets/images/fff.png" width="468" height="468"
                                            alt="product" />
                                    </div>
                                    <div class="product-item">
                                        <img class="product-single-image" src="assets/images/ff.png"
                                            data-zoom-image="assets/images/ff.png" width="468" height="468"
                                            alt="product" />
                                    </div>
                                    <div class="product-item">
                                        <img class="product-single-image" src="assets/images/fff.png"
                                            data-zoom-image="assets/images/fff.png" width="468" height="468"
                                            alt="product" />
                                    </div>
                                    <div class="product-item">
                                        <img class="product-single-image" src="assets/images/ff.png"
                                            data-zoom-image="assets/images/ff.png" width="468" height="468"
                                            alt="product" />
                                    </div>-->
                                </div>
                                <!-- End .product-single-carousel -->
                                <span class="prod-full-screen">
                                    <i class="icon-plus"></i>
                                </span>
                            </div>

                            <!--<div class="prod-thumbnail owl-dots">
                                <div class="owl-dot">
                                    <img src="assets/images/hh.png" width="110" height="110" alt="product-thumbnail" />
                                </div>
                                <div class="owl-dot">
                                    <img src="assets/images/hhh.png" width="110" height="110" alt="product-thumbnail" />
                                </div>
                                <div class="owl-dot">
                                    <img src="assets/images/hh.png" width="110" height="110" alt="product-thumbnail" />
                                </div>
                                <div class="owl-dot">
                                    <img src="assets/images/hhh.png" width="110" height="110" alt="product-thumbnail" />
                                </div>
                                <div class="owl-dot">
                                    <img src="assets/images/hh.png" width="110" height="110" alt="product-thumbnail" />
                                </div>
                            </div>-->
                        </div>
                        <!-- End .product-single-gallery -->

                        <div class="col-lg-7 col-md-6 product-single-details">
                            <h1 class="product-title"> <?php echo $name; ?></h1>

                            
                            
                            <!-- End .ratings-container -->

                           

                            <!--<div class="price-box">
                                <span class="old-price">$1,999.00</span>
                                <span class="new-price">$1,699.00</span>
                            </div>
                            <!-- End .price-box --

                            <div class="product-desc">
                                <p><?php echo  $short_des ?></p>
                            </div>
                            <!-- End .product-desc -->
                            <form class="mb-0" method="post" enctype="multipart/form-data" id="add-to-cart-form"
                                    onsubmit="add_to_cart_data('add-to-cart-form','isset_add_to_cart-card','error_box',event)">
							<input type="hidden" name="product_id" id="product_id"
                                        value="<?php echo $pro_id; ?>">
                                    <input type="hidden" name="category" id="category_id"
                                        value="<?php echo $get_f[0]['category']; ?>">
                                    <input type="hidden" name="sub_cat_id" id="sub_cat_id"
                                        value="<?php echo $sub_cat_id; ?>">
                                        <input type="hidden" name="discount" id="discount"
                                        value="<?php echo $discount; ?>">
                            <div class="form-group">
								<label class="mb-1" for="contact-name">Enter Denomination</label>
								<input type="text" class="form-control" id="contact-name" name="amount"
									required />
							</div>

							
                                           <!-- <label class="mb-1" for="contact-name">Delivery Options &nbsp; </label>
                                           
                                        <div class="deliver-option">
                                            <div class="form-group form-group-custom-control">
                                                <div class="custom-control custom-radio d-flex">
                                                    <input type="radio" class="custom-control-input" name="delivery-type" checked />
                                                    <label class="custom-control-label">Send as Gift  &nbsp;</label>
                                                </div>
                                                <!-- End .custom-checkbox --
                                            </div>
                                            <!-- End .form-group --

                                            <div class="form-group form-group-custom-control mb-0">
                                                <div class="custom-control custom-radio d-flex mb-0">
                                                    <input type="radio" name="delivery-type" class="custom-control-input">
                                                    <label class="custom-control-label">For Personal Use</label>
                                                </div>
                                                <!-- End .custom-checkbox --
                                            </div>
                                            <!-- End .form-group --
                                        </div>-->
						
                            <ul class="single-info-list">

                                <li><i class='fas fa-tag'></i> &nbsp; <?php echo  $short_des ?>
                                </li>


                               
                            </ul>

                            <div class="product-action">
                                <div class="product-single-qty">
                                    <input class="horizontal-quantity form-control" type="text" name="quantity">
                                </div>
                                <!-- End .product-single-qty -->

                                <button type="submit" name="addtocart" class="btn btn-dark mr-2" title="Add to Cart" id="buy_now_btn">Add to
                                    Cart</button>

                                <a href="cart.html" class="btn btn-gray view-cart d-none">View cart</a>
                            </div>
                            <!-- End .product-action -->
</form>
                            <!--<hr class="divider mb-0 mt-0">

                            <!--<div class="product-single-share mb-3">
                                <label class="sr-only">Share:</label>

                                <div class="social-icons mr-2">
                                    <a href="#" class="social-icon social-facebook icon-facebook" target="_blank"
                                        title="Facebook"></a>
                                    <a href="#" class="social-icon social-twitter icon-twitter" target="_blank"
                                        title="Twitter"></a>
                                    <a href="#" class="social-icon social-linkedin fab fa-linkedin-in" target="_blank"
                                        title="Linkedin"></a>

                                </div>
                                <!-- End .social-icons --

                                <a href="wishlist.html" class="btn-icon-wish add-wishlist" title="Add to Wishlist"><i
                                        class="icon-wishlist-2"></i><span>Add to
                                        Wishlist</span></a>
                            </div>
                            <!-- End .product single-share -->
                        </div>
                        <!-- End .product-single-details -->
                    </div>
                    <!-- End .row -->
                     <!--<div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Receiver's Name</label>
                                                        <input type="text" name="receiver-name" class="form-control" required />
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Receiver's Email</label>
                                                        <input type="text" name="receiver-email" class="form-control" required />
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Receiver's Mobile Number</label>
                                                        <input type="text" name="receiver-number" class="form-control" required />
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="order-comments">Message For Receiver (optional)</label>
                                                        <textarea class="form-control" name="message-for-receiver" placeholder="Special notes for Receiver." required></textarea>
                                                    </div>
                                                </div>
                                            </div>
                </div>
                <!-- End .product-single-container -->

                <div class="product-single-tabs">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="product-tab-desc" data-toggle="tab"
                                href="#product-desc-content" role="tab" aria-controls="product-desc-content"
                                aria-selected="true">Description</a>
                        </li>




                        <li class="nav-item">
                            <a class="nav-link" id="product-tab-reviews" data-toggle="tab"
                                href="#product-reviews-content" role="tab" aria-controls="product-reviews-content"
                                aria-selected="false">Terms & Conditions</a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="product-desc-content" role="tabpanel"
                            aria-labelledby="product-tab-desc">
                            <div class="product-desc-content">
                                <p> <?php echo html_entity_decode($des)  ?></p>
                            </div>
                            <!-- End .product-desc-content -->
                        </div>
                        <!-- End .tab-pane -->

                        

                       

                        <div class="tab-pane fade" id="product-reviews-content" role="tabpanel"
                            aria-labelledby="product-tab-reviews">
                            <div class="product-reviews-content">
                                
                                
                            </div>
                            <!-- End .product-reviews-content -->
                        </div>
                        <!-- End .tab-pane -->
                    </div>
                    <!-- End .tab-content -->
                </div>
                <!-- End .product-single-tabs -->

                
            </div>
            <!-- End .container -->
        </main>
        <!-- End .main -->

  <?php include "footer.php"; ?>
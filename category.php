<?php include "header.php"; ?>
<?php


$get_sub_cat_id = $_GET['category'];
goback($get_sub_cat_id);

//$escaped_cat = addslashes($get_sub_cat_id);
// Match exact category or categories stored as comma-separated values (e.g. "Travel, Accessories")
$get_nav = fetch_data("brands", "*", "Category LIKE '%$get_sub_cat_id%'", "ORDER BY CAST(sort_order AS UNSIGNED) ASC");
$get_nav_f = $get_nav['data'];

//$get_nav_id = $get_nav_f[0]['nav_id'];

$product_details =  sub_cat_product_details($get_sub_cat_id);

//$sub_cat_name = get_sub_category_name($get_sub_cat_id);

//$file_path = product_img_path($get_nav_id);

?>

        <main class="main">
           
             <div class="home-slider slide-animate owl-carousel owl-theme show-nav-hover nav-big mb-2 text-uppercase" data-owl-options="{
				'loop': true
			}">
              <?php 
    $today = date('Y-m-d');

    $get_data = fetch_data(
        'shop_banner',
        '*',
        "status = 1 
         AND expire_date >= '$today' 
         AND category = '$get_sub_cat_id'"
    );

    if ($get_data['row'] != 0) {

        foreach ($get_data['data'] as $data) {

            $link  = !empty($data['link']) ? $data['link'] : '#';
            $image = "files/banner/" . $data['banner'];

            echo "
            <div class='home-slide home-slide1 banner'>
                <a href='{$link}'>
                    <img class='slide-bg' src='{$image}' width='100%' alt='slider image'>
                </a>
                <div class='container d-flex align-items-center'>
                    <div class='banner-layer appear-animate' data-animation-name='fadeInUpShorter'></div>
                </div>
            </div>";
        }
    }
    ?>
                <!-- End .home-slide -->

                
            </div>
            <!-- End .home-slider -->

            
           

            <div class="container">
                <nav aria-label="breadcrumb" class="breadcrumb-nav">
                    <ol class="breadcrumb">
                        <!--<li class="breadcrumb-item"><a href="index.html"><i class="icon-home"></i></a></li>-->
                        
                    </ol>
                </nav>

                <div class="row">
                    <div class="col-lg-9 main-content">
                        <nav class="toolbox sticky-header" data-sticky-options="{'mobile': true}">
                            <!--<div class="toolbox-left">
                                <a href="#" class="sidebar-toggle">
                                    <svg data-name="Layer 3" id="Layer_3" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
										<line x1="15" x2="26" y1="9" y2="9" class="cls-1"></line>
										<line x1="6" x2="9" y1="9" y2="9" class="cls-1"></line>
										<line x1="23" x2="26" y1="16" y2="16" class="cls-1"></line>
										<line x1="6" x2="17" y1="16" y2="16" class="cls-1"></line>
										<line x1="17" x2="26" y1="23" y2="23" class="cls-1"></line>
										<line x1="6" x2="11" y1="23" y2="23" class="cls-1"></line>
										<path
											d="M14.5,8.92A2.6,2.6,0,0,1,12,11.5,2.6,2.6,0,0,1,9.5,8.92a2.5,2.5,0,0,1,5,0Z"
											class="cls-2"></path>
										<path d="M22.5,15.92a2.5,2.5,0,1,1-5,0,2.5,2.5,0,0,1,5,0Z" class="cls-2"></path>
										<path d="M21,16a1,1,0,1,1-2,0,1,1,0,0,1,2,0Z" class="cls-3"></path>
										<path
											d="M16.5,22.92A2.6,2.6,0,0,1,14,25.5a2.6,2.6,0,0,1-2.5-2.58,2.5,2.5,0,0,1,5,0Z"
											class="cls-2"></path>
									</svg>
                                    <span>Filter</span>
                                </a>

                                <div class="toolbox-item toolbox-sort">
                                    <label>Sort By:</label>

                                    <div class="select-custom">
                                        <select name="orderby" class="form-control">
											<option value="menu_order" selected="selected">Default sorting</option>
											<option value="popularity">Sort by popularity</option>
											<option value="rating">Sort by average rating</option>
											<option value="date">Sort by newness</option>
											<option value="price">Sort by price: low to high</option>
											<option value="price-desc">Sort by price: high to low</option>
										</select>
                                    </div>
                                    <!-- End .select-custom --


                                </div>
                                <!-- End .toolbox-item --
                            </div>
                            <!-- End .toolbox-left -->

                            <!--<div class="toolbox-right">
                                <div class="toolbox-item toolbox-show">
                                    <label>Show:</label>

                                    <div class="select-custom">
                                        <select name="count" class="form-control">
											<option value="12">12</option>
											<option value="24">24</option>
											<option value="36">36</option>
										</select>
                                    </div>
                                    <!-- End .select-custom --
                                </div>
                                <!-- End .toolbox-item --

                                <div class="toolbox-item layout-modes">
                                    <a href="category.html" class="layout-btn btn-grid active" title="Grid">
                                        <i class="icon-mode-grid"></i>
                                    </a>
                                    <a href="category-list.html" class="layout-btn btn-list" title="List">
                                        <i class="icon-mode-list"></i>
                                    </a>
                                </div>
                                <!-- End .layout-modes --
                            </div>
                            <!-- End .toolbox-right -->
                        </nav>

                        <div class="row">
                            <?php

for ($i = 0; $i < count($product_details); $i++) {
   $name = $product_details[$i]['BrandName'];
   $product_id = $product_details[$i]['BrandCode'];
   $main_pic = $product_details[$i]['Images'];
   $new_pic =  $product_details[$i]['main_pic'];
   $discount = $product_details[$i]['Discount'];
   $customer_dis = $product_details[$i]['customer_dis'];
   //$des = html_entity_decode($product_details[$i]['short_des']);
   //$path =  $product_details[$i]['path'];
   $look_discount = number_format($discount, 1) . '%';
   $reviews = review_calculation($product_id);
   $overall_rating_per  = $reviews['overall_rating_per'];
   $overall_rating   = $reviews['overall_rating'];
   if (!empty($new_pic)) {
    $img_src = "'files/card/$new_pic'";
} else {
    $img_src = $main_pic;
}

 if (!empty($customer_dis) && floatval($customer_dis) > 0) {
    $show_discount = "
        <div class='label-group'>
            <div class='product-label label-hot'> {$customer_dis}% OFF</div>
        </div>";
} else {
    $show_discount = "";
}


   echo "<div class='col-6 col-sm-4'>
                                <div class='product-default appear-animate' data-animation-name='fadeInRightShorter'>
                            <figure class='product-figure'>
                                <a href='card.php?brand=$product_id'>
                                    <img src=$main_pic alt='product'>
                                </a>
                                $show_discount
                            </figure>
                            <div class='product-details'>
                                <div class='category-list'>
                                    <a href='card.php?brand=$product_id' class='product-category'>$name</a>
                                </div>
                                <h3 class='product-title'>
                                    <a href='card.php?brand=$product_id'>Flat $customer_dis% OFF | Applicable on payment via UPI. | Use Code : BIGBASKET504</a>
                                </h3>
                               
                                <div class='product-action'>
                                    <!--<a href='wishlist.html' class='btn-icon-wish' title='wishlist'><i
											class='icon-heart'></i></a>-->
                                    <a href='card.php?brand=$product_id' class='btn-icon btn-add-cart'><i
											class='fa fa-arrow-right'></i><span>Buy Now</span></a>
                                    <!--a href='ajax/product-quick-view.html' class='btn-quickview' title='Quick View'><i
											class='fas fa-external-link-alt'></i></a>-->
                                </div>
                            </div>
                         
                        </div>
                            </div>";
            }
            ?>
                            <!-- End .col-sm-4 --

                            <div class="col-6 col-sm-4">
                                 <div class="product-default appear-animate" data-animation-name="fadeInRightShorter">
                            <figure>
                                <a href="product.html">
                                    <img src="assets/images/card/cleartrip.png" width="280" height="280" alt="product">
                                    <img src="assets/images/card/cleartrip.png" width="280" height="280" alt="product">
                                </a>
                            </figure>
                            <div class="product-details">
                                <div class="category-list">
                                    <a href="" class="product-category">CleanTrip E-Gift (Instant Voucher)</a>
                                </div>
                                <h3 class="product-title">
                                    <a href="product.html">Flat 8% OFF | Applicable on payment via UPI. | Use Code : CLEANSTRIP4</a>
                                </h3>
                               
                                <!-- End .product-container --
                               
                                 <div class="product-action">
                                    <!--<a href="wishlist.html" class="btn-icon-wish" title="wishlist"><i
											class="icon-heart"></i></a>--
                                    <a href="product.html" class="btn-icon btn-add-cart"><i
											class="fa fa-arrow-right"></i><span>Buy Now</span></a>
                                    <!--a href="ajax/product-quick-view.html" class="btn-quickview" title="Quick View"><i
											class="fas fa-external-link-alt"></i></a>--
                                </div>
                            </div>
                            <!-- End .product-details --
                        </div>
                        
                            </div>
                            <!-- End .col-sm-4 --

                            <div class="col-6 col-sm-4">
                                <div class="product-default appear-animate" data-animation-name="fadeInRightShorter">
                            <figure>
                                <a href="product.html">
                                   <img src="assets/images/card/yatra.png" width="280" height="280" alt="product">
                                    <img src="assets/images/card/yatra.png" width="280" height="280" alt="product">
                                </a>
                                <?php $show_discount;?>
                            </figure>
                            <div class="product-details">
                                <div class="category-list">
                                    <a href="" class="product-category">Gytra E-Gift (Instant Voucher)</a>
                                </div>
                                <h3 class="product-title">
                                    <a href="product.html">Flat 12% OFF | Applicable on payment via UPI. | Use Code :  GYTRA995</a>
                                </h3>
                               
                                <!-- End .product-container --
                               
                                <div class="product-action">
                                    <!--<a href="wishlist.html" class="btn-icon-wish" title="wishlist"><i
											class="icon-heart"></i></a>--
                                    <a href="product.html" class="btn-icon btn-add-cart"><i
											class="fa fa-arrow-right"></i><span>Buy Now</span></a>
                                    <!--a href="ajax/product-quick-view.html" class="btn-quickview" title="Quick View"><i
											class="fas fa-external-link-alt"></i></a>--
                                </div>
                            </div>
                            <!-- End .product-details --
                        </div>
                            </div>
                            <!-- End .col-sm-4 -->

                           
                            <!-- End .col-sm-4 -->
                        </div>
                        <!-- End .row -->

                        <!--<nav class="toolbox toolbox-pagination">
                            <div class="toolbox-item toolbox-show">
                                <label>Show:</label>

                                <div class="select-custom">
                                    <select name="count" class="form-control">
										<option value="12">12</option>
										<option value="24">24</option>
										<option value="36">36</option>
									</select>
                                </div>
                                <!-- End .select-custom --
                            </div>
                            <!-- End .toolbox-item --

                            <ul class="pagination toolbox-item">
                                <li class="page-item disabled">
                                    <a class="page-link page-link-btn" href="#"><i class="icon-angle-left"></i></a>
                                </li>
                                <li class="page-item active">
                                    <a class="page-link" href="#">1 <span class="sr-only">(current)</span></a>
                                </li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                <li class="page-item"><span class="page-link">...</span></li>
                                <li class="page-item">
                                    <a class="page-link page-link-btn" href="#"><i class="icon-angle-right"></i></a>
                                </li>
                            </ul>
                        </nav>-->
                    </div>
                    <!-- End .col-lg-9 -->

                    <div class="sidebar-overlay"></div>
                    <aside class="sidebar-shop col-lg-3 order-lg-first mobile-sidebar">
                        <div class="sidebar-wrapper">
                            <div class="widget">
                                <h3 class="widget-title">
                                    <a data-toggle="collapse" href="#widget-body-2" role="button" aria-expanded="true" aria-controls="widget-body-2">Categories</a>
                                </h3>

                                <div class="collapse show" id="widget-body-2">
                                    <div class="widget-body">

                               
                                            <?php
$sql = "SELECT Category FROM brands WHERE Category IS NOT NULL AND Category != ''";
    $result = mysqli_query($conection, $sql);

if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $categoryData = trim($row['Category']);

            // Try to decode JSON
            $decoded = json_decode($categoryData, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                // Valid JSON array
                foreach ($decoded as $c) {
                    $allCategories[] = trim($c);
                }
            } else {
                // Not JSON — treat as comma-separated list
                $parts = explode(',', $categoryData);
                foreach ($parts as $c) {
                    $allCategories[] = trim($c);
                }
            }
        }
    }

     $uniqueCategories = array_unique(array_filter($allCategories));
echo "<ul class='cat-list'>";

    if (!empty($uniqueCategories)) {
        foreach ($uniqueCategories as $category) {
            $category_safe = htmlspecialchars($category);
            $category_name = ucfirst(str_replace('_', ' ', $category));
            echo " <li>
                <a href='{$href}?category={$category_safe}'>{$category_name}</a></li>";
        }
    } else {
        echo "<li>No Categories Found</li>";
    }

    echo "  </ul>";

?>                     
                            
                          

                                        <!--<ul class="cat-list">
                                            <li><a href="#widget-category-1">Nykaa</a></li>
                                            <li>
                                                <a href="#widget-category-2" class="collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="widget-category-2">
													Ajio<span class="products-count">(4)</span>
													<span class="toggle"></span>
												</a>
                                                <div class="collapse" id="widget-category-2">
                                                    <ul class="cat-sublist">
                                                        <li>Card<span class="products-count">(4)</span></li>
                                                    </ul>
                                                </div>
                                            </li>
                                            <li>
                                                <a href="#widget-category-3" class="collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="widget-category-3">
													Zepto<span class="products-count">(2)</span>
													<span class="toggle"></span>
												</a>
                                                <div class="collapse" id="widget-category-3">
                                                    <ul class="cat-sublist">
                                                        <li>Zepto<span class="products-count">(1)</span></li>
                                                        <li>Zepto<span class="products-count">(1)</span></li>
                                                    </ul>
                                                </div>
                                            </li>
                                            <li>
                                                <a href="#widget-category-4" class="collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="widget-category-4">
													Zepto<span class="products-count">(6)</span>
													<span class="toggle"></span>
												</a>
                                                <div class="collapse" id="widget-category-4">
                                                    <ul class="cat-sublist">
                                                        <li>Zepto<span class="products-count">(4)</span></li>
                                                        <li>Zepto<span class="products-count">(2)</span></li>
                                                    </ul>
                                                </div>
                                            </li>
                                            <li><a href="#">Zepto<span class="products-count">(2)</span></a></li>
                                        </ul>-->
                                    </div>
                                    <!-- End .widget-body -->
                                </div>
                                <!-- End .collapse -->
                            </div>
                            <!-- End .widget -->

                           

                            
                        </div>
                        <!-- End .sidebar-wrapper -->
                    </aside>
                    <!-- End .col-lg-3 -->
                </div>
                <!-- End .row -->
            </div>
            <!-- End .container -->

            <div class="mb-4"></div>
            <!-- margin -->
        </main>
        <!-- End .main -->

       <?php include "footer.php"; ?>
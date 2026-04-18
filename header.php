<?php session_start() 
?>
<?php
require('php_helper.php');
if (!isset($_SESSION['add_to_cart'])) {
   $_SESSION['add_to_cart'] = array();
}
?>
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Gifftcard</title>

    <meta name="keywords" content="Gifftcard" />
    <meta name="description" content="Gifftcard">
    <meta name="author" content="">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/Gifftcard.com.png">


    <script>
        WebFontConfig = {
            google: {
                families: ['Open+Sans:300,400,600,700,800', 'Poppins:300,400,500,600,700,800', 'Oswald:300,400,500,600,700,800']
            }
        };
        (function(d) {
            var wf = d.createElement('script'),
                s = d.scripts[0];
            wf.src = 'assets/js/webfont.js';
            wf.async = true;
            s.parentNode.insertBefore(wf, s);
        })(document);
    </script>

    <!-- Plugins CSS File -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Main CSS File -->
    <link rel="stylesheet" href="assets/css/demo4.min.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/fontawesome-free/css/all.min.css">
      <link rel="stylesheet" type="text/css" href="assets/vendor/simple-line-icons/css/simple-line-icons.min.css">
</head>

<body>
    <div class="page-wrapper">
        <!--<div class="top-notice bg-primary text-white">
            <div class="container text-center">
                <h5 class="d-inline-block">Get Up to <b>40% OFF</b> offer of the day</h5>
                <!--<a href="category.html" class="category">Gift</a>
                <a href="category.html" class="category ml-2 mr-3">Cards</a>
                <small>* Limited time only.</small>
                <button title="Close (Esc)" type="button" class="mfp-close">×</button>--
            </div>
            <!-- End .container --
        </div>
        <!-- End .top-notice -->

        <header class="header">
            <div class="header-top">
                <div class="container">
                    <div class="header-left">
                        <p>Choose from over 200+ Gift cards</p>

                        
                    </div>

                    <div class="header-right d-none d-lg-flex">
                       <div class="header-dropdown dropdown-expanded">
                            <div class="header-menu">
                                <ul>
                                        <?php
if (!isset($_SESSION['user_login_id']) || !isset($_SESSION['user_email'])) {
    echo '<li><a href="#" id="open-login" class="open-login"><i class="sicon-user"></i> Log in</a></li>';
} else {
    echo '<li><a href="my_account.php"><i class="sicon-user"></i> My Account</a></li>';
}
?>

                                    <?php $cart_count = count($_SESSION['add_to_cart']); ?>
                                    <li><a href="cart.php"><i class="sicon-basket"></i> Cart&nbsp;<span class="count-box"><?php echo $cart_count; ?></span></a></li>
                                
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="header-middle sticky-header">
                <div class="container">
                    
                    <div class="header-left">
                       
                        <button class="mobile-menu-toggler" type="button">
                            <i class="fas fa-bars"></i>
                        </button>
                        <a href="index.php" class="logo">
                            <img src="assets/images/logo.jpg" alt="Logo" width="97" height="51">
                        </a>
                        <!--<div class="sticky-info-cart">
                        <?php $cart_count = count($_SESSION['add_to_cart']); ?>
                         
                        <a href="cart.php" class="">
                        <i class="icon-shopping-cart position-relative">
					       <span class="cart-count badge-circle"><?php echo $cart_count; ?></span>
				        </i>Cart
                        </a>
                        </div>-->
                        
        
                    </div>
                    
                    <div class="header-center d-none d-lg-block">
                        <nav class="main-nav">
                            <ul class="menu">
                                <li class="active">
                                    <a href="index.php">Home</a>
                                </li>
                                <li><a href="about.php">About Us</a></li>
                                <li><a href="contact.php">Contact </a></li>
                               
                                <li>
                                <a href="#">Shop</a>
                                <div class="megamenu megamenu-fixed-width megamenu-3cols">
                                    <div class="row">
                                        <?php get_unique_brand_categories('category.php'); ?>
                                        
                                    </div>
                                </div>
                                <!-- End .megamenu -->
                            </li>
                                
                            </ul>
                        </nav>
                    </div>

                    <div class="header-right">
                        <div
                            class="header-icon header-search header-search-inline header-search-category w-lg-max  d-none d-sm-block">
                            <a href="#" class="search-toggle" role="button"><i class="icon-magnifier"></i></a>
                            <form action=" #" method="get">
                                <div class="header-search-wrapper">
                                    <input type="search" class="form-control" name="q" id="q"
                                        placeholder="I'm searching for..." onkeyup="live_search(this.value)" required>
                                    
                                    <button class="btn icon-magnifier" title="search" type="submit"></button>
                                </div><!-- End .header-search-wrapper -->
                            </form>
                            <div class="search-result d-none">
                        <ul>

                        </ul>
                        </div><!-- End .header-search -->

                     
                    </div>
                </div>
            </div>
            
        </header>
        <!-- End .header -->
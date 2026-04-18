
	<footer class="bg-dark text-light pt-4 pb-2">
  <div class="container">
    <div class="row">
      <!-- Left Links -->
      <div class="col-md-8">
        <ul class="list-inline mb-2">
          <li class="list-inline-item"><a href="contact.php" class="text-light">Contact us</a></li>
          <li class="list-inline-item">|</li>
          <li class="list-inline-item"><a href="about.php" class="text-light">About us</a></li>
          <li class="list-inline-item">|</li>
<li class="list-inline-item"><a href="FAQ.php" class="text-light">FAQs</a></li>          <li class="list-inline-item">|</li>
          
         
          <li class="list-inline-item">|</li>
          <li class="list-inline-item"><a href="Terms-&-Conditions.php" class="text-light">Terms & Conditions </a></li>
          <li class="list-inline-item">|</li>
          <li class="list-inline-item"><a href="SSL-certificate.php" class="text-light">SSL certificate </a></li>
          <li class="list-inline-item">|</li>
          <li class="list-inline-item"><a href="Privacy-Policy.php" class="text-light">Privacy Policy </a></li>
        </ul>
        <hr class="bg-secondary my-3">
       <div class="footer-left my-3">
							<span class="footer-copyright">© Gifftcard. 2025. All Rights Reserved</span>
						</div>
        <!--<ul class="list-inline small mb-0">
          <li class="list-inline-item"><a href="#" class="text-light">Privacy Policy</a></li>
          <li class="list-inline-item">|</li>
          <li class="list-inline-item"><a href="#" class="text-light">Terms of Use</a></li>
          <li class="list-inline-item">|</li>
          <li class="list-inline-item"><a href="#" class="text-light">Loyalty-Program</a></li>
          <li class="list-inline-item">|</li>
          <li class="list-inline-item"><a href="#" class="text-light">Site Map</a></li>
          <li class="list-inline-item">|</li>
          <li class="list-inline-item"><a href="#" class="text-light">Offer Terms</a></li>
        </ul>-->
      </div>

      <!-- Right Social & App Links -->
      <div class="col-md-4 text-md-right mt-3 mt-md-0">
        <div class="mb-2">
          <span class="mr-2">Social Media :</span>
          <a href="#" class="text-light mx-1"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="text-light mx-1"><i class="fab fa-instagram"></i></a>
          <a href="#" class="text-light mx-1"><i class="fab fa-youtube"></i></a>
        </div>
        <div>
       
        <div class="payment-icons">
			<span class="payment-icon visa" style="background-image: url(assets/images/payments/payment-visa.svg)"></span>
			<span class="payment-icon paypal" style="background-image: url(assets/images/payments/payment-paypal.svg)"></span>
		</div>
        </div>
      </div>
    </div>
  </div>
</footer>
    </div>
    <!-- End .page-wrapper -->

    <div class="loading-overlay">
        <div class="bounce-loader">
            <div class="bounce1"></div>
            <div class="bounce2"></div>
            <div class="bounce3"></div>
        </div>
    </div>

    <div class="mobile-menu-overlay"></div>
    <!-- End .mobil-menu-overlay -->

    <div class="mobile-menu-container">
        <div class="mobile-menu-wrapper">
            <span class="mobile-menu-close"><i class="fa fa-times"></i></span>
            <nav class="mobile-nav">
                <ul class="mobile-menu">
                    <li><a href="index.html">Home</a></li>
                    <li>
                        <a href="product.html">Shop</a>
                        
                    </li>
                    <li>
                        <a href="about.html">About</a>
                    </li>
                       <li>
                                <a href="contact.html" class="nolink">Contact</a>
                                
                            </li>
                   
                   
                  
                </ul>

               

            </nav>
            <!-- End .mobile-nav -->

            <form class="search-wrapper mb-2" action="#">
                <input type="text" class="form-control mb-0" placeholder="Search..." required />
                <button class="btn icon-search text-white bg-transparent p-0" type="submit"></button>
            </form>

            <div class="social-icons">
                <a href="#" class="social-icon social-facebook icon-facebook" target="_blank">
                </a>
                <a href="#" class="social-icon social-twitter icon-twitter" target="_blank">
                </a>
                <a href="#" class="social-icon social-instagram icon-instagram" target="_blank">
                </a>
            </div>
        </div>
        <!-- End .mobile-menu-wrapper -->
    </div>
    <!-- End .mobile-menu-container -->

    <div class="sticky-navbar">
        <div class="sticky-info">
            <a href="index.html">
                <i class="icon-home"></i>Home
            </a>
        </div>
        <div class="sticky-info">
            <a href="category.html" class="">
                <i class="icon-bars"></i>Categories
            </a>
        </div>
        
        <div class="sticky-info">
            <a href="login.html" class="">
                <i class="icon-user-2"></i>Account
            </a>
        </div>
        <div class="sticky-info">
            <a href="cart.html" class="">
                <i class="icon-shopping-cart position-relative">
					<span class="cart-count badge-circle">3</span>
				</i>Cart
            </a>
        </div>
    </div>

   <div class="newsletter-popup mfp-hide bg-img" id="newsletter-popup-form" style="background: #f1f1f1 no-repeat center/cover url(assets/images/login-imgg.webp)">
        <div class="newsletter-popup-content">
            <img src="assets/images/Gifftcard.com.png" alt="Logo" class="logo-newsletter">
            <h2>Login</h2>

            <p>
                Welcome back ! Unlock your gift‑card world.            
            </p>
            <div id="user_login_sent_otp">
            <form method="POST" id="form" onsubmit="user_login('form', 'isset_user_login','status-msg','login_btn_box', event)">
                <div class="input-group">
                    <input type="email" class="form-control" id="email" name="email" placeholder="Your Email Address" required />
                    <button type="submit" id="login_btn_box" class="btn btn-primary">Submit</button>
                </div>
            </form>
            <!--<div class="newsletter-subscribe">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" value="0" id="show-again" />
                    <label for="show-again" class="custom-control-label">
						Don't show this popup again
					</label>
                </div>
            </div>-->
            <p>New to Giftcard? <a href="#" id="open-sign" class="open-sign">Register</a></p>
     

            </div>
            <div class="col-12 d-flex" id="status-msg"></div>
            <div class="d-none" id="user_login_veri_otp">
            
            <form method="POST" id="otp_form" onsubmit="user_login_otp_verification('otp_form', 'isset_user_login_otp_verification','status-msg','otp_login_btn_box', event)">
                <div class="input-group">
                    <input type="number" class="form-control" id="otp" name="otp" placeholder="Enter Verification Code" required />
                    <button type="submit" id="otp_login_btn_box" class="btn btn-success">Verify</button>
                </div>
            </form>
            </div>
            
        </div>
        <!-- End .newsletter-popup-content -->

        <button title="Close (Esc)" type="button" class="mfp-close">
			×
		</button>
    </div>
    <!-- End .newsletter-popup -->



    <div class="newsletter-popup mfp-hide bg-img" id="sign-popup-form" style="background: #f1f1f1 no-repeat center/cover url(assets/images/login-imgg.webp)">
        <div class="sign-up-form">
            <img src="assets/images/Gifftcard.com.png" alt="Logo" class="logo-newsletter">
            <h2>Sign Up</h2>

           
            <div id="user_register_sent_otp">
            <form method="POST" id="register-form" onsubmit="uploadData('register-form', 'isset_user_registration','reg-status-msg','user_register_btn_box', event)">
              
                    <input type="text" class="form-control" id="user_name" name="user_name" placeholder="Enter Name" required />
                    
                    <input type="number" class="form-control" id="mobile" name="mobile" placeholder="Enter Mobile No." required />

                    <input type="email" class="form-control" id="user_email_register" name="user_email_register" placeholder="Enter Email Address" required />

                    <button type="submit" id="user_register_btn_box" class="btn btn-primary" value="Submit">Register</button>
               
            </form>
             <!--<div class="newsletter-subscribe">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" value="0" id="show-again" />
                    <label for="show-again" class="custom-control-label">
						Don't show this popup again
					</label>
                </div>
            </div>-->
            <p>Already have an account? <a href="#" id="open-login" class="open-login"> Login</a></p>
            </div> 
            <div class="col-12 d-flex" id="reg-status-msg"></div>
          
            <div class="d-none newsletter-popup-content" id="email-otp-verification">
            
            <form method="POST" id="form_email_otp" onsubmit="verify_email_otp('form_email_otp', 'isset_user_email_otp','reg-status-msg','otp_email_btn_box', event)">
                <div class="input-group" id="email-status-otp-msg">
                   
                    <input type="number" class="form-control" id="otp" name="email_otp" placeholder="Enter OTP" required />
                    <button type="submit" id="otp_email_btn_box" class="btn btn-success" style="margin:0px 0px;">Verify</button>
                </div>
                </div>
            </form>
            </div>
            
        </div>
        <!-- End .newsletter-popup-content -->

        <button title="Close (Esc)" type="button" class="mfp-close">
			×
		</button>
    </div>
    <!-- End .newsletter-popup -->

    <a id="scroll-top" href="#top" title="Top" role="button"><i class="icon-angle-up"></i></a>

    <!-- Plugins JS File -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/optional/isotope.pkgd.min.js"></script>
    <script src="assets/js/plugins.min.js"></script>
    <script src="assets/js/jquery.appear.min.js"></script>

    <!-- Main JS File -->
    <script src="assets/js/main.min.js"></script>
        <script src="assets/js/custom.js"></script>

    <script>
      // Ensure jQuery is assigned
var t = jQuery;

var c = {
    // Popup function
    newsletterPopup: function () {
        t.magnificPopup.open({
            items: { src: "#newsletter-popup-form" },
            type: "inline",
            mainClass: "mfp-newsletter",
            removalDelay: 350,
            callbacks: {
                open: function () {
                    var scrollbarWidth = window.innerWidth - document.body.clientWidth;
                    t(".sticky-header.fixed").css("padding-right") && (
                        t(".sticky-header.fixed").css("padding-right", scrollbarWidth),
                        t(".sticky-header.fixed-nav").css("padding-right", scrollbarWidth),
                        t("#scroll-top").css("margin-right", scrollbarWidth),
                        t(".minipopup-area").css("padding-right", scrollbarWidth),
                        t(".wishlist-popup").css("padding-right", scrollbarWidth)
                    );
                },
                afterClose: function () {
                    t(".sticky-header.fixed").css("padding-right") && (
                        t(".sticky-header.fixed").css("padding-right", ""),
                        t(".sticky-header.fixed-nav").css("padding-right", ""),
                        t("#scroll-top").css("margin-right", ""),
                        t(".minipopup-area").css("padding-right", ""),
                        t(".wishlist-popup").css("padding-right", "")
                    );
                }
            }
        });
    }
};

// Wait for DOM to load, then attach the event
t(function () {
    // Open newsletter popup on button click
    t(document).on("click", ".open-login", function (e) {
        e.preventDefault();
        c.newsletterPopup();
    });
});



  // Ensure jQuery is assigned
var h = jQuery;

var g = {
    // Popup function
    newsletterPopup: function () {
        t.magnificPopup.open({
            items: { src: "#sign-popup-form" },
            type: "inline",
            mainClass: "mfp-newsletter",
            removalDelay: 350,
            callbacks: {
                open: function () {
                    var scrollbarWidth = window.innerWidth - document.body.clientWidth;
                    h(".sticky-header.fixed").css("padding-right") && (
                        h(".sticky-header.fixed").css("padding-right", scrollbarWidth),
                        h(".sticky-header.fixed-nav").css("padding-right", scrollbarWidth),
                        h("#scroll-top").css("margin-right", scrollbarWidth),
                        h(".minipopup-area").css("padding-right", scrollbarWidth),
                        h(".wishlist-popup").css("padding-right", scrollbarWidth)
                    );
                },
                afterClose: function () {
                    h(".sticky-header.fixed").css("padding-right") && (
                        h(".sticky-header.fixed").css("padding-right", ""),
                        h(".sticky-header.fixed-nav").css("padding-right", ""),
                        h("#scroll-top").css("margin-right", ""),
                        h(".minipopup-area").css("padding-right", ""),
                        h(".wishlist-popup").css("padding-right", "")
                    );
                }
            }
        });
    }
};

// Wait for DOM to load, then attach the event
h(function () {
    // Open newsletter popup on button click
    h(document).on("click", ".open-sign", function (e) {
        e.preventDefault();
        g.newsletterPopup();
    });
});

</script>
</body>


</html>
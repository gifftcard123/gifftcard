<?php
 include "header.php"; ?>

<main class="main">
   

    <div class="container">
           <img src="assets/images/cart-banner.png" width="100%" class="cart-banner" alt="image">
        <div class="row">
            <div class="col-lg-12">
              
                <div class="cart-table-container">
                    <table class="table table-cart">
                        <?php
                        $cartNotEmpty = !empty($_SESSION['add_to_cart']) && count($_SESSION['add_to_cart']) != 0;
                        if ($cartNotEmpty) {
                        ?>
                        <thead>
                            <tr>
                                <th class="thumbnail-col">Card</th>
                                <th class="product-col">Name</th>
                                <th class="price-col">Price</th>
                                <th class="qty-col">Quantity</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <?php } ?>
                        <tbody>
                        <?php
                        if ($cartNotEmpty) {
                            $i = 0;
                            $total_amount = 0;
                            foreach ($_SESSION['add_to_cart'] as $cart_array) {
                                $index =  $i;
                                $product_id = $cart_array['product_id'];
                                $category = $cart_array['category'];
                                $image = $cart_array['image'];
                                $product_price = $cart_array['product_price'];
                                $final_amount = $cart_array['final_amount'];
                                $quantity = $cart_array['quantity'];
                                $total_amount += $final_amount;
                        ?>
                            <tr class="product-row">
                                <td>
                                    <figure class="product-image-container">
                                        <a href="#" class="product-image">
                                            <img src=<?php echo $image; ?> width="120" alt="card">
                                        </a>
                                        <p class="btn-remove icon-cancel custom-btn" title="Remove Product" onclick="delete_from_cart('isset_delete_from_cart=1&&index=<?php echo $i ?>')"></p>
                                    </figure>
                                </td>
                                <td class="product-col">
                                    <h5 class="product-title">
                                        <a href="#"><?php echo $category ?></a>
                                    </h5>
                                </td>
                                <td><?php echo IND_num_format($product_price) ?></td>
                                <td>
                                    <div class="product-single-qty">
                                        <input class="horizontal-quantity form-control" type="text" value="<?php echo $quantity ?>">
                                    </div>
                                </td>
                                <td class="text-right"><span class="subtotal-price"><?php echo IND_num_format($product_price * $quantity) ?></span></td>
                            </tr>
                        <?php
                                $i++;
                            }
                        } else {
                            echo '<tr><td colspan="5" style="text-align:center;">Your cart is empty.</td></tr>';
                        }
                        ?>
                        </tbody>
                        <?php if ($cartNotEmpty) { ?>
                        <tr>
                            <td class="cart-total">Total</td>
                            <td class="cart-total"><?php echo $total_amount; ?>/-</td>
                        </tr>
                        <?php } ?>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="clearfix">
                                    <?php
                                    if (!isset($_SESSION['user_login_id']) || !isset($_SESSION['user_email'])) {
                                        echo '<div class="float-right">
                                                <a href=""  id="open-login" class="btn btn-block btn-warning open-login">
                                                    Proceed 
                                                </a>
                                              </div>';
                                    } else if ($cartNotEmpty) {
                                        echo '<div class="float-right">
                                                <a href="checkout.php" class="btn btn-block btn-dark">
                                                    Proceed to Checkout 
                                                </a>
                                              </div>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div><!-- End .cart-table-container -->
            </div><!-- End .col-lg-12 -->
        </div><!-- End .row -->
        <div class="mb-6"></div><!-- margin -->
    </div><!-- End .container -->
</main><!-- End .main -->

<?php include "footer.php";
<?php
// checkout.php
include "header.php";
include "TokenHelper.php";
session_start();
$token = getAccessToken();
//echo '<pre>';
        //var_dump($_SESSION);
        //echo '</pre>';
if (!isset($_SESSION['user_login_id']) || !isset($_SESSION['user_email'])) {
    echo "<script>window.location.href='cart.php';</script>";
    exit;
}

// Fetch user / cart (you already had these functions)
$email = $_SESSION['user_email'];
$get_user_data = fetch_data('users', '*', "email='$email'");
$user = $get_user_data['data'][0] ?? [];
$name = $user['name'] ?? '';
$phone = $user['phone'] ?? '';

// compute totals locally for display (as you already do)
$subtotal = 0;
$total_amount = 0;
if (!empty($_SESSION['add_to_cart'])) {
    foreach ($_SESSION['add_to_cart'] as $c) {
        $subtotal += ($c['product_price'] ?? 0) * ($c['quantity'] ?? 1);
        $total_amount += ($c['final_amount'] ?? ($c['product_price'] ?? 0));
    }
}
?>

<main class="main main-checkout">
  <div class="container checkout-container">
    <div class="row">
      <div class="col-lg-8">
        <!-- Delivery & cart summary (simplified) -->
        <div class="p-3 bg-white border rounded mb-2">
          <div class="">
           <p class="mb-1"><strong>Deliver to :</strong> &nbsp; <?= htmlspecialchars($name) ?> &nbsp; <i class="fas fa-phone"></i> <?= htmlspecialchars($phone) ?>  &nbsp; <i class="fa fa-envelope"></i> &nbsp; <?= htmlspecialchars($email) ?> </p>
                    <p class="mb-1"><strong>Deliver via :</strong> &nbsp;
                        <label class="mr-2"><input type="checkbox"> SMS</label>
                        <label><input type="checkbox" checked> Email</label>
                    </p>
                    <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="create-account" />
                                            <label class="custom-control-label" data-toggle="collapse" data-target="#collapseThree" aria-controls="collapseThree" for="create-account">I am Gyfting</label>
                                        </div>

                                    <div id="collapseThree" class="collapse">
                                        <div class="form-group">
                                            <p>Coming Soon....</p>
                                        </div>
                                    </div>
                                </div>
                        </div>
         
        <div class="payment-details bg-white p-3 border rounded mb-3">
          <?php if (!empty($_SESSION['add_to_cart'])): ?>
            <?php foreach ($_SESSION['add_to_cart'] as $item): ?>
              <div class="d-flex align-items-center py-3">
                <img src="<?= htmlspecialchars($item['image'] ?? '') ?>" style="width:120px" class="mr-4" />
                <div>
                  <h5 class="mb-1"><?= htmlspecialchars($item['category'] ?? '') ?></h5>
                  <p>Value: ₹<?= htmlspecialchars($item['product_price'] ?? 0) ?> | Qty: <?= htmlspecialchars($item['quantity'] ?? 1) ?> | Total: ₹<?= htmlspecialchars(($item['product_price']??0) * ($item['quantity']??1)) ?></p>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="bg-blue text-white p-3 mb-2"><strong>Payment Summary</strong></div>
        <div class="payment-summary border rounded bg-white p-3">
          <p class="d-flex justify-content-between"><span>Voucher Value</span><strong>₹<?= number_format($subtotal,2) ?></strong></p>
          <p class="d-flex justify-content-between"><span>Payable Amount</span><strong>₹<?= number_format($total_amount,2) ?></strong></p>
          <button id="paynow" class="btn btn-place-order btn-block">Place Order</button>
          <div id="orderMsg" class="mt-2"></div>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- Cashfree SDK (sandbox) -->
<script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>


<script>
document.getElementById('paynow').addEventListener('click', function(e) {
  e.preventDefault();
  document.getElementById('orderMsg').textContent = "Processing payment...";

  fetch("create_cashfree_order.php")
    .then(res => res.json())
    .then(data => {
        console.log("Cashfree order response:", data);
        if (data.status === "success" && data.payment_session_id) {
            const cashfree = Cashfree({ mode: "production" });
            cashfree.checkout({
                paymentSessionId: data.payment_session_id,
                redirectTarget: "_self"
            });
        } else {
            console.error("Failed to get payment_session_id", data);
        }
    })
    .catch(err => console.error("Error fetching order:", err));
    
});
</script>

<?php include "footer.php"; ?>
           
        

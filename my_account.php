
 <?php include 'header.php'; ?>
<?php 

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
$user_id = $user['user_id'] ?? '';


$get_order_data = fetch_data('orders', '*', "user_id = '$user_id' AND payment_status = 'success' AND refund_status = 'none'");
$get_order_data_r = $get_order_data['row'];
$get_order_data_f = $get_order_data['data'];

$order_id= $get_order_data_f[0]['order_id'];


$get_card_data = fetch_data('order_giftcards', '*', "order_id = '$order_id'");
$get_card_data_r = $get_card_data['row'];
$get_card_data_f = $get_card_data['data'];

$card_name= $get_card_data_f[0]['card_name'];
$card_value= $get_card_data_f[0]['card_value'];
$issued= $get_card_data_f[0]['issued_at'];

$date_display = !empty($issued) ? date("d/m/Y", strtotime($issued)) : 'N/A';

?>
<main class="main">
			

			<div class="container account-container custom-account-container">
				<div class="row">
					<div class="sidebar widget widget-dashboard mb-lg-0 mb-3 col-lg-3 order-0">
						<!--<h2 class="text-uppercase">My Account</h2>-->
						<ul class="nav nav-tabs list flex-column mb-0" role="tablist">
							<!--<li class="nav-item">
								<a class="nav-link" id="dashboard-tab" data-toggle="tab" href="#dashboard"
									role="tab" aria-controls="dashboard" aria-selected="true">Dashboard</a>
							</li>-->

							<li class="nav-item">
								<a class="nav-link" id="order-tab" data-toggle="tab" href="#order" role="tab"
									aria-controls="order" aria-selected="true">Orders</a>
							</li>

							
							<li class="nav-item">
								<a class="nav-link active" id="edit-tab" data-toggle="tab" href="#edit" role="tab"
									aria-controls="edit" aria-selected="false">Account
									details</a>
							</li>
							
							<li class="nav-item">
								<a class="nav-link" href="user_logout.php">Logout</a>
							</li>
						</ul>
					</div>
					<div class="col-lg-9 order-lg-last order-1 tab-content">
						<div class="tab-pane fade" id="dashboard" role="tabpanel">
							<div class="dashboard-content">
								

								

								<div class="mb-4"></div>

								<div class="row row-lg">
									<div class="col-6 col-md-4">
										<div class="feature-box text-center pb-4">
											<a href="#order" class="link-to-tab"><i
													class="sicon-social-dropbox"></i></a>
											<div class="feature-box-content">
												<h3>ORDERS</h3>
											</div>
										</div>
									</div>

									

									<div class="col-6 col-md-4">
										<div class="feature-box text-center pb-4">
											<a href="#edit" class="link-to-tab"><i class="icon-user-2"></i></a>
											<div class="feature-box-content p-0">
												<h3>ACCOUNT DETAILS</h3>
											</div>
										</div>
									</div>

								

									<div class="col-6 col-md-4">
										<div class="feature-box text-center pb-4">
											<a href="user_logout.php"><i class="sicon-logout"></i></a>
											<div class="feature-box-content">
												<h3>LOGOUT</h3>
											</div>
										</div>
									</div>
								</div><!-- End .row -->
							</div>
						</div><!-- End .tab-pane -->

						<div class="tab-pane fade" id="order" role="tabpanel">
							<div class="order-content">
								<h3 class="account-sub-title d-none d-md-block"><i
										class="sicon-social-dropbox align-middle mr-3"></i>Purchased Gift Cards</h3>
								<div class="order-table-container text-center">
									<?php
// Fetch all orders for this user
$get_order_data = fetch_data(
    'orders',
    '*',
    "user_id = '$user_id' AND payment_status = 'success' AND refund_status = 'none'"
);

$get_order_data_r = $get_order_data['row'];
$get_order_data_f = $get_order_data['data'];
?>

<table class="table table-order text-left">
    <thead>
        <tr>
            <th class="order-id">Order ID</th>
            <th class="order-date">Gift Card</th>
            <th class="order-status">Value</th>
            <th class="order-price">Purchase Date</th>
        </tr>
    </thead>
    <tbody>

        <?php if ($get_order_data_r > 0) { ?>

            <?php foreach ($get_order_data_f as $order) { 
                
                $order_id = $order['order_id'];

                // Fetch giftcard details for this order
                $get_card_data = fetch_data(
                    'order_giftcards',
                    '*',
                    "order_id = '$order_id'"
                );

                $get_card_data_f = $get_card_data['data'];

                // Assuming 1 giftcard per order (if multiple, add inner loop)
                $card_name  = $get_card_data_f[0]['card_name'] ?? 'N/A';
                $card_value = $get_card_data_f[0]['card_value'] ?? 'N/A';
                $issued     = $get_card_data_f[0]['issued_at'] ?? '';

                $date_display = !empty($issued) ? date("d/m/Y", strtotime($issued)) : 'N/A';
            ?>
                <tr>
                    <td><?= $order_id ?></td>
                    <td><?= $card_name ?></td>
                    <td><?= $card_value ?></td>
                    <td><?= $date_display ?></td>
                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td class="text-center p-0" colspan="5">
                    <p class="mb-5 mt-5">No Order has been made yet.</p>
                </td>
            </tr>

        <?php } ?>

    </tbody>
</table>

									<hr class="mt-0 mb-3 pb-2" />

									<!--<a href="index.php" class="btn btn-dark">Go Shop</a>-->
								</div>
							</div>
						</div><!-- End .tab-pane -->

						<div class="tab-pane fade" id="download" role="tabpanel">
							<div class="download-content">
								<h3 class="account-sub-title d-none d-md-block"><i
										class="sicon-cloud-download align-middle mr-3"></i>Downloads</h3>
								<div class="download-table-container">
									<p>No downloads available yet.</p> <a href="category.html"
										class="btn btn-primary text-transform-none mb-2">GO SHOP</a>
								</div>
							</div>
						</div><!-- End .tab-pane -->

						<div class="tab-pane fade" id="address" role="tabpanel">
							<h3 class="account-sub-title d-none d-md-block mb-1"><i
									class="sicon-location-pin align-middle mr-3"></i>Addresses</h3>
							<div class="addresses-content">
								<p class="mb-4">
									The following addresses will be used on the checkout page by
									default.
								</p>

								<div class="row">
									<div class="address col-md-6">
										<div class="heading d-flex">
											<h4 class="text-dark mb-0">Billing address</h4>
										</div>

										<div class="address-box">
											You have not set up this type of address yet.
										</div>

										<a href="#billing" class="btn btn-default address-action link-to-tab">Add
											Address</a>
									</div>

									<div class="address col-md-6 mt-5 mt-md-0">
										<div class="heading d-flex">
											<h4 class="text-dark mb-0">
												Shipping address
											</h4>
										</div>

										<div class="address-box">
											You have not set up this type of address yet.
										</div>

										<a href="#shipping" class="btn btn-default address-action link-to-tab">Add
											Address</a>
									</div>
								</div>
							</div>
						</div><!-- End .tab-pane -->

						<div class="tab-pane fade  show active" id="edit" role="tabpanel">
							<h3 class="account-sub-title d-none d-md-block mt-0 pt-1 ml-1"><i
									class="icon-user-2 align-middle mr-3 pr-1"></i>Account Details</h3>
							<div class="account-content">
								<form action="#">
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label for="acc-name">Full Name </label>
												<input type="text" class="form-control" placeholder="<?php echo $name;?>"
													id="acc-name" name="acc-name" disabled />
											</div>
										</div>

										
									</div>

									<div class="form-group">
										<label for="acc-email">Email Address </label>
										<input type="email" class="form-control" id="acc-email" name="acc-email"
											placeholder="<?php echo $email;?>" disabled />
									</div>
									<div class="form-group">
										<label for="acc-phone">Phone No. </label>
										<input type="text" class="form-control" id="acc-phone" name="acc-phone"
											placeholder="<?php echo $phone;?>" disabled />
									</div>

									

									
								</form>
							</div>
						</div><!-- End .tab-pane -->

						

						
					</div><!-- End .tab-content -->
				</div><!-- End .row -->
			</div><!-- End .container -->

			<div class="mb-5"></div><!-- margin -->
		</main><!-- End .main -->


		<?php include 'footer.php'; ?>
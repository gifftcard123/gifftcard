<?php require('Common/Header.php') ?>

<!-- Begin Page Content -->
<div class="container-fluid">
    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <a href="all_orders.php" class="text-decoration-none">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Today's Orders</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    </div>
                            </div>
                            <div class="col-auto">
                                <img src="img/icons/todays-orders.png" height="48">
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <a href="all_orders.php" class="text-decoration-none">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Total Orders</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                  
                                </div>
                            </div>
                            <div class="col-auto">
                                <img src="img/icons/icons8-logistics-64.png" height="48">
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <a href="product_stock.php" class="text-decoration-none">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Product Stock</div>

                                <div class="h6 mb-0 font-weight-bold text-gray-800">
                                    
                                    <span class='badge badge-danger'>Out of stock : <?php echo $stock_details['outofstock'] ?></span>
                                    <span class='badge badge-warning text-dark'>Low stock : <?php echo $stock_details['lowstock'] ?></span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <img src="img/icons/icons8-logistics-64.png" height="48">
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <a href="pro_category.php" class="text-decoration-none">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Category</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"> <?php echo total_category() ?> </div>
                            </div>
                            <div class="col-auto">
                                <img src="img/icons/total_category.png" height="48">
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>


        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <a href="sub_category.php" class="text-decoration-none">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Sub Category</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"> <?php echo total_sub_category() ?> </div>
                            </div>
                            <div class="col-auto">
                                <img src="img/icons/total_sub_cat.png" height="48">
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <a href="users.php" class="text-decoration-none">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Registered Users</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"> <?php echo  total_reg_user() ?> </div>
                            </div>
                            <div class="col-auto">
                                <img src="img/icons/total_users.png" height="48">
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="col-lg-6 mb-3">
            <div class="card">
                <div class="card-header bg-success">
                    <strong class="text-white"> Recent Orders</strong>
                </div>
                <div class="card-body bg-white p-0 border-0 overflow-auto" style="height: 300px;">
                    <table class="table table-bordered">
                        <tr class="bg-light">
                            <th class="text-center text-primary pt-1 pb-1">Order<i class="invisible">_</i>Id</th>
                            <th class="text-center text-primary pt-1 pb-1">User<i class="invisible">_</i>Id</th>
                            <th class="text-center text-primary pt-1 pb-1">Date</th>
                        </tr>
                        
                    </table>
                </div>
            </div>

        </div>
        <div class="col-lg-6 mb-3">
            <div class="card">
                <div class="card-header bg-success">
                    <strong class="text-white"> Orders Status Overview</strong>
                </div>
                <div class="card-body bg-white" style="height: 300px;">
                    <div class="d-flex justify-content-center align-items-center h-100">
                        <canvas id="chart-1" style="height: 100%;"></canvas>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<?php require('Common/Footer.php') ?>


</body>

</html>
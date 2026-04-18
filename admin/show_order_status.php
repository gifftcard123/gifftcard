<?php 
 if ($order_data['placed'] == 'Y' && $order_data['confirmed'] == 'Y' && $order_data['processing'] == 'Y' && $order_data['out_for_delivery'] == 'Y' && $order_data['delivered'] == 'Y') {
    $order_status = "<p class='text-success font-weight-bolder mb-0'>Delivered</p>";
    $date = $order_data['delivered_d'];
    $time = $order_data['delivered_t'];
} else if ($order_data['placed'] == 'Y' && $order_data['confirmed'] == 'Y' && $order_data['processing'] == 'Y' && $order_data['out_for_delivery'] == 'Y') {
    $order_status = "<p class='text-warning font-weight-bolder mb-0'>Out For Delivery</p>";
    $date = $order_data['out_for_delivery_d'];
    $time = $order_data['out_for_delivery_t'];
} else if ($order_data['placed'] == 'Y' && $order_data['confirmed'] == 'Y' && $order_data['processing'] == 'Y') {
    $order_status =  "<p class='text-secondary font-weight-bolder mb-0'>Processing...</p>";
    $date = $order_data['confirmed_d'];
    $time = $order_data['confirmed_t'];
} else if ($order_data['placed'] == 'Y' && $order_data['confirmed'] == 'Y') {
    $order_status =  "<p class='text-primary font-weight-bolder mb-0'>Order Confirmed</p>";
    $date = $order_data['confirmed_d'];
    $time = $order_data['confirmed_t'];
} else if ($order_data['placed'] == 'Y' && $order_data['confirmed'] == 'N') {
    $order_status =  "<p class='text-danger font-weight-bolder mb-0'>Order Rejected</p>";
    $date = $order_data['confirmed_d'];
    $time = $order_data['confirmed_t'];
} else if ($order_data['cancelled'] == 'Y') {
    $order_status = "<p class='text-danger font-weight-bolder mb-0'>Cancelled</p>";
    $date = $order_data['cancelled_d'];
    $time = $order_data['cancelled_t'];
} else if ($order_data['placed'] == 'Y') {
    $order_status = "<p class='text-info font-weight-bolder mb-0'>Order Placed</p>";
    $date = $order_data['placed_d'];
    $time = $order_data['placed_t'];
}

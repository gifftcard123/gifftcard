<?php
require('login_auth_admin.php');
require('../connection.php');
require('../php_helper.php');

$resaponse_arr = array();

if (isset($_POST['isset_create_order_doughnut_chart'])) {
    $get_confirmed_order_status = fetch_data('orders_status', '*', "confirmed='Y' AND processing != 'Y' and cancelled !='Y'");
    $get_confirmed_order_status_r = $get_confirmed_order_status['row'];

    $get_processing_order_status = fetch_data('orders_status', '*', "processing = 'Y' and out_for_delivery !='Y' and cancelled !='Y' ");
    $get_processing_order_status_r = $get_processing_order_status['row'];

    $get_out_for_delivery_order_status = fetch_data('orders_status', '*', "out_for_delivery = 'Y' and delivered !='Y' and cancelled !='Y' ");

    $get_out_for_delivery_order_status_r = $get_out_for_delivery_order_status['row'];

    $get_delivered_order_status = fetch_data('orders_status', '*', "delivered = 'Y' and cancelled !='Y' ");
    $get_delivered_order_status_r = $get_delivered_order_status['row'];

    $get_cancelled_order_status = fetch_data('orders_status', '*', " cancelled ='Y' ");

    $get_cancelled_order_status_r = $get_cancelled_order_status['row'];



    $data = array('Confirmed' => $get_confirmed_order_status_r, "Processing" => $get_processing_order_status_r, "Out_For_Delivery" => $get_out_for_delivery_order_status_r, "Delivered" => $get_delivered_order_status_r, "Cancelled" => $get_cancelled_order_status_r);

    array_push($resaponse_arr, $data);

    echo json_encode($resaponse_arr);
}


if (isset($_POST['isset_create_line_chart'])) {
    $data = realEscape('data');
    $_SESSION['line_chart_filter'] = $data;
}


if (isset($_POST['isset_create_order_line_chart'])) {

    $month = array('Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec');

    $year = date('Y');
    $chart_data = array();
    if (!isset($_SESSION['line_chart_filter']) || (isset($_SESSION['line_chart_filter']) && $_SESSION['line_chart_filter'] == 'monthly')) {

        $get_confirme_order = fetch_data('orders_status', '*', "confirmed= 'Y' and delivered !='Y' and cancelled != 'Y' and year='$year'");
        $get_confirme_order_r = $get_confirme_order['row'];
        $get_delivered_order = fetch_data('orders_status', '*', "confirmed= 'Y' and delivered ='Y' and cancelled != 'Y' and year='$year'");
        $get_delivered_order_r = $get_delivered_order['row'];
        $get_cancelled_order = fetch_data('orders_status', '*', "confirmed= 'Y' and cancelled = 'Y' and year='$year'");
        $get_cancelled_order_r = $get_cancelled_order['row'];

        $jan = array();
        $feb = array();
        $mar = array();
        $apr = array();
        $may = array();
        $jun = array();
        $jul = array();
        $aug = array();
        $sep = array();
        $oct = array();
        $nov = array();
        $dec = array();




        if ($get_confirme_order_r != 0) {
            foreach ($get_confirme_order['data'] as $con_data) {
                $order_confirm__d = date_format(date_create($con_data['confirmed_d']), 'M');
                if ($order_confirm__d  == 'Jan') {
                    array_push($jan, $con_data['confirmed_d']);
                } elseif ($order_confirm__d  == 'Feb') {
                    array_push($feb, $con_data['confirmed_d']);
                } elseif ($order_confirm__d  == 'Mar') {
                    array_push($mar, $con_data['confirmed_d']);
                } elseif ($order_confirm__d   == 'Apr') {
                    array_push($apr, $con_data['confirmed_d']);
                } elseif ($order_confirm__d  == 'May') {
                    array_push($may, $con_data['confirmed_d']);
                } elseif ($order_confirm__d  == 'Jun') {
                    array_push($jun, $con_data['confirmed_d']);
                } elseif ($order_confirm__d   == 'Jul') {
                    array_push($jul, $con_data['confirmed_d']);
                } elseif ($order_confirm__d  == 'Aug') {
                    array_push($aug, $con_data['confirmed_d']);
                } elseif ($order_confirm__d  == 'Sep') {
                    array_push($sep, $con_data['confirmed_d']);
                } elseif ($order_confirm__d  == 'Oct') {
                    array_push($oct, $con_data['confirmed_d']);
                } elseif ($order_confirm__d  == 'Nov') {
                    array_push($nov, $con_data['confirmed_d']);
                } elseif ($order_confirm__d  == 'Dec') {
                    array_push($dec, $con_data['confirmed_d']);
                }
            }

            $chart_data['Confirmed'] = array(
                'Jan' => count($jan),
                'Feb' => count($feb),
                'Mar' => count($mar),
                'Apr' => count($apr),
                'May' => count($may),
                'Jun' => count($jun),
                'Jul' => count($jul),
                'Aug' => count($aug),
                'Sep' => count($sep),
                'Oct' => count($oct),
                'Nov' => count($nov),
                'Dec' => count($dec)
            );
        } else {
            $chart_data['Confirmed'] = array(
                'Jan' => count(array()),
                'Feb' => count(array()),
                'Mar' => count(array()),
                'Apr' => count(array()),
                'May' => count(array()),
                'Jun' => count(array()),
                'Jul' => count(array()),
                'Aug' => count(array()),
                'Sep' => count(array()),
                'Oct' => count(array()),
                'Nov' => count(array()),
                'Dec' => count(array())
            );
        }

        if ($get_delivered_order_r != 0) {
            foreach ($get_delivered_order['data'] as $del_data) {
                $order_delivered_d = date_format(date_create($del_data['delivered_d']), 'M');
                if ($order_delivered_d  == 'Jan') {
                    array_push($jan, $del_data['delivered_d']);
                } elseif ($order_delivered_d  == 'Feb') {
                    array_push($feb, $del_data['delivered_d']);
                } elseif ($order_delivered_d  == 'Mar') {
                    array_push($mar, $del_data['delivered_d']);
                } elseif ($order_delivered_d  == 'Apr') {
                    array_push($apr, $del_data['delivered_d']);
                } elseif ($order_delivered_d  == 'May') {
                    array_push($may, $del_data['delivered_d']);
                } elseif ($order_delivered_d  == 'Jun') {
                    array_push($jun, $del_data['delivered_d']);
                } elseif ($order_delivered_d  == 'Jul') {
                    array_push($jul, $del_data['delivered_d']);
                } elseif ($order_delivered_d  == 'Aug') {
                    array_push($aug, $del_data['delivered_d']);
                } elseif ($order_delivered_d  == 'Sep') {
                    array_push($sep, $del_data['delivered_d']);
                } elseif ($order_delivered_d  == 'Oct') {
                    array_push($oct, $del_data['delivered_d']);
                } elseif ($order_delivered_d  == 'Nov') {
                    array_push($nov, $del_data['delivered_d']);
                } elseif ($order_delivered_d  == 'Dec') {
                    array_push($dec, $del_data['delivered_d']);
                }
            }

            $chart_data['Delivered'] = array(
                'Jan' => count($jan),
                'Feb' => count($feb),
                'Mar' => count($mar),
                'Apr' => count($apr),
                'May' => count($may),
                'Jun' => count($jun),
                'Jul' => count($jul),
                'Aug' => count($aug),
                'Sep' => count($sep),
                'Oct' => count($oct),
                'Nov' => count($nov),
                'Dec' => count($dec)
            );
        } else {
            $chart_data['Delivered'] = array(
                'Jan' => count(array()),
                'Feb' => count(array()),
                'Mar' => count(array()),
                'Apr' => count(array()),
                'May' => count(array()),
                'Jun' => count(array()),
                'Jul' => count(array()),
                'Aug' => count(array()),
                'Sep' => count(array()),
                'Oct' => count(array()),
                'Nov' => count(array()),
                'Dec' => count(array())
            );
        }
        if ($get_cancelled_order_r != 0) {
            foreach ($get_cancelled_order['data'] as $cancel_data) {
                $order_cancelled_d = date_format(date_create($cancel_data['cancelled_d']), 'M');
                if ($order_cancelled_d  == 'Jan') {
                    array_push($jan, $cancel_data['cancelled_d']);
                } elseif ($order_cancelled_d  == 'Feb') {
                    array_push($feb, $cancel_data['cancelled_d']);
                } elseif ($order_cancelled_d  == 'Mar') {
                    array_push($mar, $cancel_data['cancelled_d']);
                } elseif ($order_cancelled_d  == 'Apr') {
                    array_push($apr, $cancel_data['cancelled_d']);
                } elseif ($order_cancelled_d  == 'May') {
                    array_push($may, $cancel_data['cancelled_d']);
                } elseif ($order_cancelled_d  == 'Jun') {
                    array_push($jun, $cancel_data['cancelled_d']);
                } elseif ($order_cancelled_d  == 'Jul') {
                    array_push($jul, $cancel_data['cancelled_d']);
                } elseif ($order_cancelled_d  == 'Aug') {
                    array_push($aug, $cancel_data['cancelled_d']);
                } elseif ($order_cancelled_d  == 'Sep') {
                    array_push($sep, $cancel_data['cancelled_d']);
                } elseif ($order_cancelled_d  == 'Oct') {
                    array_push($oct, $cancel_data['cancelled_d']);
                } elseif ($order_cancelled_d  == 'Nov') {
                    array_push($nov, $cancel_data['cancelled_d']);
                } elseif ($order_cancelled_d  == 'Dec') {
                    array_push($dec, $cancel_data['cancelled_d']);
                }
            }

            $chart_data['Cancelled'] = array(
                'Jan' => count($jan),
                'Feb' => count($feb),
                'Mar' => count($mar),
                'Apr' => count($apr),
                'May' => count($may),
                'Jun' => count($jun),
                'Jul' => count($jul),
                'Aug' => count($aug),
                'Sep' => count($sep),
                'Oct' => count($oct),
                'Nov' => count($nov),
                'Dec' => count($dec)
            );
        } else {
            $chart_data['Cancelled'] = array(
                'Jan' => count(array()),
                'Feb' => count(array()),
                'Mar' => count(array()),
                'Apr' => count(array()),
                'May' => count(array()),
                'Jun' => count(array()),
                'Jul' => count(array()),
                'Aug' => count(array()),
                'Sep' => count(array()),
                'Oct' => count(array()),
                'Nov' => count(array()),
                'Dec' => count(array())
            );
        }

        $chart_data['title'] = "Monthly Order Status";
    } else {




        $get_day_wise_data = fetch_data('order_status', '*', "1");
        if ($get_day_wise_data['row'] != 0) {
            foreach ($get_day_wise_data['data'] as $day_data) {
                $date = $day_data['confirmed_d'];
                $get_date_data = fetch_data('order_status', '*', "confirmed_d = '$date'");
                if ($get_date_data['row'] != 0) {
                    $confirm_arr = array();
                    $delivered_arr = array();
                    $cancelled_arr = array();

                    foreach ($get_date_data['data'] as $get_date_data_f) {
                        if ($get_date_data_f['confirmed'] == 'Y' && $get_date_data_f['delivered'] != 'Y' && $get_date_data_f['cancelled'] != 'Y') {
                            array_push($confirm_arr, $date);
                        } elseif ($get_date_data_f['confirmed'] == 'Y' && $get_date_data_f['delivered'] != 'Y' && $get_date_data_f['cancelled'] = 'Y') {
                            array_push($cancelled_arr, $date);
                        } elseif ($get_date_data_f['confirmed'] == 'Y' && $get_date_data_f['delivered'] = 'Y' && $get_date_data_f['cancelled'] != 'Y') {
                            array_push($delivered_arr, $date);
                        }
                    }

                    $chart_data[$date] = count($confirm_arr);
                    $chart_data[$date] = count($delivered_arr);
                    $chart_data[$date] = count($cancelled_arr);
                }
            }
        }
    }


    echo json_encode($chart_data);
}

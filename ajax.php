<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require('php_helper.php');

if (isset($_POST['isset_user_mobile_verification'])) {
    $response_arr = array();
    $mobile = realEscape('mobile');
    $country = realEscape('country');

    $phone_code = get_country_code($country);

    if ($mobile != '') {
        $check_mobile = get_num_row('users', "phone='$mobile'");
        if ($check_mobile == 0) {
            if ($phone_code == 91) {
                $otp = mt_rand(100000, 1000000);
                $otp_send =  send_otp($mobile, $otp, $phone_code);
                $otp_response = json_decode($otp_send, true);
                if ($otp_response['type'] == 'success') {
                    $_SESSION['user_mobile_otp'] = $otp;
                    $_SESSION['user_mobile_number'] = $mobile;
                    $_SESSION['user_country'] = $country;
                    array_push($response_arr, 'true', "Verify mobile number", '#');
                } else {
                    array_push($response_arr, 'false', "Please try again", '#');
                }
            } else {
                $_SESSION['user_mobile_number'] = $mobile;
                $_SESSION['user_country'] = $country;
                if (verify_captcha($_POST['g-recaptcha-response'])) {
                    array_push($response_arr, 'true', '', '#');
                } else {
                    array_push($response_arr, 'false', "Captcha verification failed", '#');
                }
            }
        } else {
            array_push($response_arr, 'false', "Mobile number already registered", '#');
        }
    } else {
        array_push($response_arr, 'false', "Please fill this field", '#');
    }
    echo json_encode($response_arr);
}


if (isset($_POST['isset_mobile_otp_resend'])) {
    $otp = mt_rand(100000, 1000000);
    $_SESSION['user_mobile_otp'] = $otp;
    $mobile =  $_SESSION['user_mobile_number'];
    $country = $_SESSION['user_country'];
    send_otp($mobile, $otp, $country);
}

if (isset($_POST['isset_user_mobile_otp'])) {
    $response_arr = array();
    $mobile_otp = realEscape('mobile_otp');
    if ($mobile_otp != '') {

        if ($mobile_otp == $_SESSION['user_mobile_otp']) {
            unset($_SESSION['user_mobile_otp']);
            array_push($response_arr, 'true', "Mobile number verified", '#');
        } else {
            array_push($response_arr, 'false', "Invalid Otp", '#');
        }
    } else {
        array_push($response_arr, 'false', "Please fill this field", '#');
    }
    echo json_encode($response_arr);
}


if (isset($_POST['isset_user_email_verification'])) {
    $response_arr = array();
    $email = realEscape('email');
    if ($email != '') {
        $check_email = get_num_row('users', "email='$email'");
        if ($check_email == 0) {
            $otp = mt_rand(100000, 1000000);
            $body = file_get_contents('https://gifftcard.com/email-otp-verification.php?otp=' . $otp);
            $otp_send =  send_mail($email, $body, "Email Verification");

            if ($otp_send) {
                $_SESSION['user_email_otp'] = $otp;
                $_SESSION['user_email_register'] = $email;
                array_push($response_arr, 'true', "Verify Email", '#');
            } else {
                array_push($response_arr, 'false', "Please try again", '#');
            }
        } else {
            array_push($response_arr, 'false', "Email already registered", '#');
        }
    } else {
        array_push($response_arr, 'false', "Please fill this field", '#');
    }
    echo json_encode($response_arr);
}


if (isset($_POST['isset_email_otp_resend'])) {
    $otp = mt_rand(100000, 1000000);
    $_SESSION['user_email_otp'] = $otp;
    $email =   $_SESSION['user_email_register'];
    $body = "<h4>Your otp for email verification is : $otp</h4>";
    send_mail($email, $body, "Email Verification");
}


if (isset($_POST['isset_user_email_otp'])) {
    $email = $_SESSION['verify_email'];
    $entered_otp = realEscape($_POST['email_otp']);
    $user = get_row('users', "email='$email'");
    $response_arr = [];

    if (!$user) {
        array_push($response_arr, 'false', "User not found.", '#');
    } else {
        $otp_age = time() - strtotime($user['otp_created_at']);
        if ($otp_age > 300) {
            generateOtpForUser($email);
            array_push($response_arr, 'false', "OTP expired. New OTP sent.", '#');
        } elseif ($entered_otp == $user['otp']) {
            update('users', "status='active', otp=NULL, otp_created_at=NULL", "email='$email'");
            array_push($response_arr, 'true', "Congratulations Your Account has been Successfully Created.", 'checkout.php');
        } else {
            array_push($response_arr, 'false', "Invalid OTP.", '#');
        }
    }

    echo json_encode($response_arr);
}


/*if (isset($_POST['isset_user_email_otp'])) {
    $response_arr = array();
    $email_otp = realEscape('email_otp');
    if ($email_otp != '') {
        if ($email_otp == $_SESSION['user_email_otp']) {
            unset($_SESSION['user_email_otp']);
            array_push($response_arr, 'true', "Email verified", '#');
        } else {
            array_push($response_arr, 'false', "Invalid Otp", '#');
        }
    } else {
        array_push($response_arr, 'false', "Please fill this field", '#');
    }
    echo json_encode($response_arr);
}
*/


if (isset($_POST['isset_user_registration'])) {
    $email = realEscape($_POST['user_email_register']);
    $name = realEscape($_POST['user_name']);
    $phone = realEscape($_POST['mobile']);
    $user_id = 'user_' . uniqid();
    $response_arr = [];

    if (get_num_row('users', "email='$email'") > 0) {
        array_push($response_arr, 'false', "This email is already registered.", '#');
    } else {
        $otp = rand(100000, 999999);
        $otp_time = date('Y-m-d H:i:s');

        $fields = "`user_id`, `name`, `email`, `phone`, `status`, `otp`, `otp_created_at`";
        $values = "'$user_id', '$name', '$email', '$phone', 'inactive', '$otp', '$otp_time'";

        if (insert('users', $fields, $values)) {
               // Send OTP email
        $body = file_get_contents('https://gifftcard.com/email-otp-verification.php?otp=' . $otp);
        $mail_otp_send = send_mail($email, $body, "Email Verification");
            $_SESSION['verify_email'] = $email;
            array_push($response_arr, 'true', "Registered. Please verify your email.", '#');
        } else {
            array_push($response_arr, 'false', "Registration failed. Try again.", '#');
        }
    }

    echo json_encode($response_arr);
}


/*if (isset($_POST['isset_user_registration'])) {

    $user_id = 'user_' . uid_generator();

    $user_name = realEscape($_POST['user_name']);
    $mobile = realEscape($_POST['mobile']);
    $email = realEscape($_POST['email']);

    $check_user_email = get_num_row('users', "email='$email'");

    $response_arr = array();

    $date = date('d-m-Y');
    $time = date('g:i A');

    if ($check_user_email != 0) {
        array_push($response_arr, 'false', "$email already registered", '#');
    } else {
        $insert_field  = "`user_id`, `name`, `email`, `phone`, `date`, `time`, `status`";
        $insert_value = "'$user_id','$user_name','$email','$mobile','$date','$time','inactive'";

        $insert_status = insert('users', $insert_field, $insert_value);

        if ($insert_status) {
            // Generate OTP
            $otp = rand(100000, 999999);
            $otp_field = "`email`, `otp`";
            $otp_value = "'$email', '$otp'";
            insert('email_otp_verification', $otp_field, $otp_value);

            // Send OTP to email
            mail($email, "Verify your email", "Your OTP for verification is: $otp");

            $_SESSION['user_email_verify'] = $email;

            array_push($response_arr, 'true', "Registered. Please verify your email.", '#');
        } else {
            array_push($response_arr, 'false', "Registration failed. Please try again", '#');
        }
    }

    echo json_encode($response_arr);
}*/


if (isset($_POST['isset_user_login'])) {
    $email = realEscape($_POST['email']);
    
    $get_user_data = fetch_data('users', '*', "email='$email'");
    $get_user_r = $get_user_data['row'];
    $get_user_f = $get_user_data['data'];
    
    $response_arr = array();
    
    if ($get_user_r != 0) {
        $email = $get_user_f[0]['email'];
        $user_id = $get_user_f[0]['user_id'];
        $_SESSION['user_email'] = $email;
        $_SESSION['user_id'] = $user_id;
        
        // Generate OTP
        $_SESSION['user_login_otp'] = mt_rand(100000, 1000000);
        
        // Send OTP email
        $body = file_get_contents('https://gifftcard.com/email-otp-verification.php?otp=' . $_SESSION['user_login_otp']);
        $mail_otp_send = send_mail($email, $body, "Email Verification");

        // Debugging message
        if ($mail_otp_send) {
            array_push($response_arr, 'true', "Verification code sent to your Email.", '#');
        } else {
            array_push($response_arr, 'false', "Failed to send OTP. Try again.", '#');
        }
    } else {
        array_push($response_arr, 'false', "This email is not registered.", '#');
    }
    echo json_encode($response_arr);
}



/*if (isset($_POST['isset_send_mail'])) {
    $card_no = realEscape($_POST['card_no']);
    $card_pin = realEscape($_POST['card_pin']);
    $expiry = realEscape($_POST['expiry']);
    $user_email = realEscape($_POST['user_email']);
    $user_name = realEscape($_POST['user_name']);
    
    
    
        // Send OTP email
        $body = file_get_contents('https://gifftcard.com/admin/send_mail.php?otp=' . $_SESSION['user_login_otp']);
        $mail_otp_send = send_mail($email, $body, "Email Send");

   
    echo json_encode($response_arr);
}*/

if (isset($_POST['isset_send_mail'])) {
    $card_no = realEscape($_POST['card_no']);
    $card_pin = realEscape($_POST['card_pin']);
    $expiry = realEscape($_POST['expiry']);
    $user_email = realEscape($_POST['user_email']);
    $user_name = realEscape($_POST['user_name']);

    // Prepare HTML email body
    $body = "<!DOCTYPE html>
<html lang='en' xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:v='urn:schemas-microsoft-com:vml'>

<head>
    <title></title>
    <meta content='text/html; charset=utf-8' http-equiv='Content-Type' />
    <meta content='width=device-width, initial-scale=1.0' name='viewport' />
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH' crossorigin='anonymous'>
 
    <style>
        body {
  background-color: #f4f4f4;
  padding: 0;
  margin: 0;
}
.container-sec {
  background-color: #ffffff;
  border-radius: 8px;
  padding: 25px;
  margin-top: 30px;
  box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
  max-width: 600px;
}
.otp-code {
  font-size: 25px;
  font-weight: bold;
  background-color: #f8f9fa;
  padding: 15px;
  text-align: center;
  border-radius: 8px;
  border: 1px dashed #007bff;
  color: #007bff;
  letter-spacing: 5px;
  margin: 20px 15px;
}
.btn-verify {
  display: inline-block;
  padding: 10px 20px;
  color: #ffffff;
  background-color:green;
  border-radius: 6px;
  text-decoration: none;
  font-weight: bold;
}
.footer-text {
  color: #6c757d;
  font-size: 15px;
  text-align: center;
  margin-top: 20px;
}
.footer-text a {
  color: #0049ac;
  text-decoration: none;
  font-weight: 600;
}
.otp-lock {
  color: #333;
  font-size: 80px;
}
.welcome-section {
  background: #144fa9db;
  padding: 30px;
  border-radius: 4px;
  color: #fff;
  font-size: 20px;
  margin: 20px 0px;
}
.welcome-text {
  font-family: monospace;
}
.app-name {
  font-size: 30px;
  font-weight: 800;
  margin: 7px 0px;
}
.verify-text {
  margin-top: 25px;
  font-size: 25px;
  letter-spacing: 3px;
}
i.fas.fa-envelope-open {
  font-size: 35px !important;
  color: #ffffff;
}
.mx-auto {
  margin-left: auto !important; 
  margin-right: auto !important;
}


    </style>
</head>

<body>
<div class='container-sec mx-auto'>
    <div class='text-center'>
      <center><img src='https://s3designsny.com/lovestonefashion/images/logo.jpg' style='display: block; height: auto; border: 0; width: 230px; max-width: 100%;' width='160' /></center>
      
      <br>
      <p>Hello, $user_name</p>
      <p><strong>Card Number:</strong> $card_no</p>
            <p><strong>Card PIN:</strong> $card_pin</p>
            <p><strong>Expiry:</strong> $expiry</p>
      <p class='mt-4'>Please use this Card details to claim your Giftcard.</p>
      <a href='#' class='btn-verify'>Verify Now</a>
    </div>
    <div class='footer-text'>
      <p>If you did not request this Detail, please <a href='#'>contact us</a> immediately.</p>
      <p>Thank you,<br>The Gifftcard Team</p>
    </div>
    $body .= '
        </div>
    </body>
    </html>
    ";

    // Send email
    $subject = "Gift Card Details for $user_name";
    $mail_otp_send = send_mail($user_email, $body, $subject);

    // Response
    $response_arr = [
        'status' => $mail_otp_send ? 'success' : 'error',
        'message' => $mail_otp_send ? 'Mail sent successfully!' : 'Failed to send mail.'
    ];

    echo json_encode($response_arr);
}



if (isset($_POST['isset_login_otp_resend'])) {
    $email = $_SESSION['user_email'];
    // $phone = $_SESSION['user_phone'];
    $_SESSION['user_login_otp']  = mt_rand(100000, 1000000);

    $body = "<h4>Your otp for login verification is : $_SESSION[user_login_otp]</h4>";
    $mail_otp_send =  send_mail($email, $body, "Email Verification");
    // send_otp($phone, $_SESSION['user_login_otp'], $country);
}


if (isset($_POST['isset_user_login_otp_verification'])) {
    $otp  = realEscape($_POST['otp']);
    $response_arr = array();
    if ($otp == $_SESSION['user_login_otp']) {
        $_SESSION['user_login_id'] = session_id();
        array_push($response_arr, 'true', "Verification Successfull", '#');
        unset($_SESSION['user_login_otp']);
    } else {
        array_push($response_arr, 'false', "Verification Failed", '#');
    }

    echo json_encode($response_arr);
}


if (isset($_POST['isset_seller_login_otp_verification'])) {
    $otp  = realEscape('otp');
    $response_arr = array();
    if ($otp == $_SESSION['user_login_otp']) {
        $_SESSION['user_login_id'] = session_id();
        unset($_SESSION['user_login_otp']);
        echo "<script>window.location.href='bulk.php';</script>";
        exit;
    } else {
        array_push($response_arr, 'false', "Verification Failed", '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_update_user_details'])) {

    $col_id = realEscape('col_id');

    $name = realEscape('name');
    $email = realEscape('email');
    $number = realEscape('number');
    $address = realEscape('address');


    $response_arr = array();


    $updatable_fields = "
        `name`='$name',
        `email`='$email',
        `phone`='$number',
        `address`='$address'
        ";

    $update_status = update_data('users', $updatable_fields, "col_id='$col_id'");

    if ($update_status) {
        array_push($response_arr, 'true', "Data Updated Successfully", 'user_account.php');
    } else {
        array_push($response_arr, 'false', "Failed To Update Data", '#');
    }



    echo json_encode($response_arr);
}

if (isset($_POST['isset_dl_selected_date'])) {
    $dl_selected_date = realEscape('dl_selected_date');

    $get_slot_data =  fetch_data('ship_slot', '*', "1");


    $available_slot = array();

    $response_arr = array();

    $current_date = date('Y-m-d');

    if ($dl_selected_date == $current_date) {
        $current_time = date('H:i');
        $i = 0;
        foreach ($get_slot_data['data'] as $get_slot_f) {
            $get_slot_id =  $get_slot_f['col_id'];
            $d_slot_name = $get_slot_f['slot'];
            $get_all_time_slot_r = get_num_row('time_slot', "slot_id = '$get_slot_id'");
            $get_rest_time_slot_r = get_num_row('time_slot', "slot_id = '$get_slot_id' and till < '$current_time'");

            if ($get_all_time_slot_r - $get_rest_time_slot_r != 0) {
                // array_push($available_slot, $get_slot_id);
                echo "
                     <div class='delivery-slot'>
                     <label for='slot-$i'><span><input type='radio' class='form-check-input' id='slot-$i' name='d_slot' value='$get_slot_id' required onchange=delivery_slot_change(this.value)></span> 
                     <span> $d_slot_name</span></label>
                     </div>
                     ";
                $i++;
            }
        }
    } elseif ($dl_selected_date > $current_date) {
        $i = 0;
        foreach ($get_slot_data['data'] as $get_slot_f) {
            $get_slot_id =  $get_slot_f['col_id'];
            $d_slot_name = $get_slot_f['slot'];

            echo "
               <div class='delivery-slot'>
               <label for='slot-$i'><span><input type='radio' class='form-check-input' id='slot-$i' name='d_slot' value='$get_slot_id' required onchange=delivery_slot_change(this.value)></span> 
               <span> $d_slot_name</span></label>
               </div>
                ";
            $i++;
        }
    }
}



if (isset($_POST['selected_ship_slot'])) {
    $selected_ship_slot = realEscape('selected_ship_slot');
    $selected_ship_slot_date = realEscape('selected_ship_slot_date');
    $selected_dl_pro_id = realEscape('selected_dl_pro_id');

    $get_data =  fetch_data('time_slot', '*', "slot_id='$selected_ship_slot'");

    $get_f = $get_data['data'];
    $get_r = $get_data['row'];
    $data_arr = array();
    $response_arr = array();

    $product_table = get_table_name_using_pro_id($selected_dl_pro_id);

    $get_dl_slot = fetch_data($product_table, "*", "product_id = '$selected_dl_pro_id'");
    $get_dl_slot_f = $get_dl_slot['data'][0];
    $dl_slot = json_decode($get_dl_slot_f['dl_slot'], true);


    if ($selected_ship_slot_date != '') {
        if ($get_r != 0) {
            $current_date = date('Y-m-d');
            for ($i = 0; $i < $get_data['row']; $i++) {
                $from = $get_f[$i]['time_from'];
                $to = $get_f[$i]['time_to'];
                $till = $get_f[$i]['till'];
                $current_time = date('H:i');

                if (in_array($get_f[$i]['col_id'], $dl_slot)) {
                    if ($selected_ship_slot_date == $current_date) {
                        if ($current_time < $till) {
                            $slot = $from . ' - ' . $to;
                            array_push($data_arr, array($get_f[$i]['col_id'], $slot));
                        }
                    } else {
                        $slot = $from . ' - ' . $to;
                        array_push($data_arr, array($get_f[$i]['col_id'], $slot));
                    }
                }
            }
            $response_arr['status'] = 'true';
            $response_arr['data'] = $data_arr;
        } else {
            $response_arr['status'] = 'false';
            $response_arr['data'] = $data_arr;
        }
    } else {
        if ($get_r != 0) {
            for ($i = 0; $i < $get_data['row']; $i++) {
                $from = $get_f[$i]['time_from'];
                $to = $get_f[$i]['time_to'];
                $till = $get_f[$i]['till'];

                if (in_array($get_f[$i]['col_id'], $dl_slot)) {
                    $slot = $from . ' - ' . $to;
                    array_push($data_arr, array($get_f[$i]['col_id'], $slot));
                }
            }
            $response_arr['status'] = 'true';
            $response_arr['data'] = $data_arr;
        } else {
            $response_arr['status'] = 'false';
            $response_arr['data'] = $data_arr;
        }
    }




    echo json_encode($response_arr);
}



if (isset($_POST['isset_pin_code_validation'])) {
    $pin_code =  realEscape('pin_code');
    $response_arr = array();
    if (get_num_row('location', "pincode='$pin_code' and status != 'Locked'") == 1) {
        $_SESSION['pin_code_validate'] = $pin_code;
        array_push($response_arr, 'true', "Pincode is serviceable.");
    } else {
        array_push($response_arr, 'false', "Sorry, this pincode is not serviceable.");
    }
    echo json_encode($response_arr);
}

if (isset($_POST['isset_change_qty'])) {

    $type = realEscape('type');
    $index = realEscape('index');

    $qty = $_SESSION['add_to_cart'][$index]['quantity'];
    $current_price = $_SESSION['add_to_cart'][$index]['final_price'];
    $price_per_qty = round(($current_price / $qty), 2);;
    $response_arr = array();

    if ($type == 'increase') {
        $new_qty = $qty + 1;
        $new_amount = $current_price + $price_per_qty;
        $_SESSION['add_to_cart'][$index]['quantity'] =  $new_qty;
        $_SESSION['add_to_cart'][$index]['final_price'] =  $new_amount;
        array_push($response_arr, 'true');
    } elseif ($type == 'decrease') {
        if ($qty > 1) {
            $new_qty = $qty - 1;
            $new_amount = $current_price - $price_per_qty;
            $_SESSION['add_to_cart'][$index]['quantity'] =  $new_qty;
            $_SESSION['add_to_cart'][$index]['final_price'] =  $new_amount;
            array_push($response_arr, 'true');
        }
    }
    echo json_encode($response_arr);
}




if (isset($_POST['isset_add_to_cart-flower'])) {

    $response_arr = array();
    $pincode = realEscape('pincode');
    // echo $pincode;

    if (get_num_row('location', "pincode = '$pincode' and status = 'Unlocked'") != 0) {
        if (isset($_SESSION['checkout_slot']) && isset($_SESSION['checkout_time_slot'])) {

            if (!isset($_SESSION['checkout_date'])) {
                $_SESSION['checkout_date'] = "";
            }

            $quantity = realEscape('quantity');
            $pro_id = realEscape('pro_id');
            $sub_cat_id = realEscape('sub_cat_id');

            if (get_num_row('define_sub_category', "product_id = '$pro_id' and sub_cat_id = '$sub_cat_id'") == 0) {
                $get_sub_cat_data = fetch_data('sub_category', '*', "sub_cat_id='$sub_cat_id'");
                $get_sub_cat_data_f = $get_sub_cat_data['data'];

                $table_name = return_table_name($get_sub_cat_data_f[0]['nav_id']);
            } else {
                $get_sub_cat_data = fetch_data('define_sub_category', '*', "sub_cat_id='$sub_cat_id'");
                $get_sub_cat_data_f = $get_sub_cat_data['data'];

                $table_name = return_table_name($get_sub_cat_data_f[0]['nav_id']);
            }

            $get_data = fetch_data($table_name, '*', "product_id='$pro_id'");
            $get_r = $get_data['row'];
            $get_f = $get_data['data'];

            if ($get_r != 0) {
                $price = $get_f[0]['price'];
                $discount = $get_f[0]['discount'];

                $price_after_discount = percentage_calculator($price, $discount);
                $final_amount = round(($price_after_discount * $quantity), 2);

                $_SESSION['add_to_cart']["product_id"] = $pro_id;
                $_SESSION['add_to_cart']["sub_cat_id"] = $sub_cat_id;
                $_SESSION['add_to_cart']["weight"] = "";
                $_SESSION['add_to_cart']["text_on_cake"] = "";
                $_SESSION['add_to_cart']["img_on_cake"] = "";
                $_SESSION['add_to_cart']["flavour"] = "";
                $_SESSION['add_to_cart']["quantity"] = $quantity;
                $_SESSION['add_to_cart']["extra_items"] = "";
                $_SESSION['add_to_cart']["extra_items_qty"] = "";
                $_SESSION['add_to_cart']["pincode"] = "$_SESSION[pin_code_validate]";
                $_SESSION['add_to_cart']["checkout_date"] = "$_SESSION[checkout_date]";
                $_SESSION['add_to_cart']["checkout_slot"] = "$_SESSION[checkout_slot]";
                $_SESSION['add_to_cart']["checkout_time_slot"] = "$_SESSION[checkout_time_slot]";
                $_SESSION['add_to_cart']["final_amount"] = $final_amount;

                if (count($_SESSION['add_to_cart']) != 0) {
                    array_push($response_arr, 'true');
                } else {
                    array_push($response_arr, 'false');
                }
            } else {
                array_push($response_arr, 'false', 'Data not found ');
            }
        } else {
            array_push($response_arr, 'false', 'Please select a delivery slot');
        }
    } else {
        array_push($response_arr, 'false', 'Please choose a servicable pincode');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_add_more_product'])) {
    $more_pro_id  = realEscape('more_pro_id');

    $response_arr = array();

    if (in_array($more_pro_id, $_SESSION['add_to_cart_extra_item'])) {
        for ($i = 0; $i < count($_SESSION['add_to_cart_extra_item']); $i++) {
            if ($_SESSION['add_to_cart_extra_item'][$i] == $more_pro_id) {
                unset($_SESSION['add_to_cart_extra_item'][$i]);
                array_push($response_arr, 'Removed');
            }
        }
    } else {
        array_push($_SESSION['add_to_cart_extra_item'], $more_pro_id);
        array_push($response_arr, 'Added');
    }
    $_SESSION['add_to_cart_extra_item']  = array_values($_SESSION['add_to_cart_extra_item']);
    echo json_encode($response_arr);
}


if (isset($_POST['isset_remove_more_product'])) {
    $index = realEscape('index_id');
    unset($_SESSION['add_to_cart_extra_item'][$index]);
    $_SESSION['add_to_cart_extra_item']  = array_values($_SESSION['add_to_cart_extra_item']);
}


if (isset($_POST['isset_set_more_product_tab'])) {
    $tab_id = realEscape('tab_id');
    $_SESSION['more_pro_tab']  = $tab_id;
}




if (isset($_POST['isset_contine_add_to_cart'])) {
    $_SESSION['add_to_cart']['extra_items'] = $_SESSION['add_to_cart_extra_item'];

    $extra_items_count = count($_SESSION['add_to_cart_extra_item']);
    $extra_item_qty = array();
    for ($i = 0; $i < $extra_items_count; $i++) {
        array_push($extra_item_qty, 1);
    }

    $_SESSION['add_to_cart']['extra_items_qty'] = $extra_item_qty;

    array_push($_SESSION['add_to_cart'], $_SESSION['add_to_cart']);

    $response_arr = array();
    array_push($response_arr, 'true');
    unset($_SESSION['add_to_cart_extra_item']);
    unset($_SESSION['pin_code_validate']);
    unset($_SESSION['checkout_date']);
    unset($_SESSION['checkout_slot']);
    unset($_SESSION['checkout_time_slot']);
    echo json_encode($response_arr);
}

if (isset($_POST['isset_skip_add_to_cart'])) {
    $_SESSION['add_to_cart']['extra_items'] = array();

    $extra_items_count = count($_SESSION['add_to_cart_extra_item']);
    $extra_item_qty = array();


    $_SESSION['add_to_cart']['extra_items_qty'] = $extra_item_qty;

    array_push($_SESSION['add_to_cart'], $_SESSION['add_to_cart']);

    $response_arr = array();
    array_push($response_arr, 'true');
    unset($_SESSION['add_to_cart_extra_item']);
    unset($_SESSION['pin_code_validate']);
    unset($_SESSION['checkout_date']);
    unset($_SESSION['checkout_slot']);
    unset($_SESSION['checkout_time_slot']);
    echo json_encode($response_arr);
}


if (isset($_POST['isset_delete_from_cart'])) {
    $index = realEscape($_POST['index']);

    unset($_SESSION['add_to_cart'][$index]);
    $_SESSION['add_to_cart']  = array_values($_SESSION['add_to_cart']);
    $response_arr = array();
    array_push($response_arr, 'true');
    echo json_encode($response_arr);
}

if (isset($_POST['isset_upload_shipping_address'])) {

    $user_id = realEscape('user_id');

    $mr_ms = realEscape('mr_ms');
    $receiver_name = strtoupper(realEscape('receiver_name'));
    $pincode = realEscape('pincode');
    $delivery_city = realEscape('delivery_city');
    $delivery_address = realEscape('delivery_address');
    $shipping_phone = realEscape('shipping_phone');
    $address_type = realEscape('address_type');

    $insert_col = "`user_id`, `receiver_prefix`, `receiver_name`, `pincode`, `dl_city`, `dl_address`, `shipping_phone`, `address_type`";
    $insert_val = "'$user_id','$mr_ms','$receiver_name','$pincode','$delivery_city','$delivery_address','$shipping_phone','$address_type'";

    $response_arr = array();
    if (insert('user_shipping_add', $insert_col, $insert_val)) {
        array_push($response_arr, 'true', "Address added successfully", '');
    } else {
        array_push($response_arr, 'false', "Failed to add address", '#');
    }

    echo json_encode($response_arr);
}


if (isset($_POST['isset_edit_shipping_address'])) {
    $user_id = realEscape('user_id');
    $col_id = realEscape('col_id');

    $get_shipping_address = fetch_data('user_shipping_add', '*', "user_id='$user_id' and col_id='$col_id'");
    $get_r = $get_shipping_address['row'];
    $get_f = $get_shipping_address['data'];

    if ($get_r != 0) {

        $receiver_prefix = $get_f[0]['receiver_prefix'];
        $receiver_name = $get_f[0]['receiver_name'];
        $pincode = $get_f[0]['pincode'];
        $dl_city = $get_f[0]['dl_city'];
        $dl_address = $get_f[0]['dl_address'];
        $shipping_phone = $get_f[0]['shipping_phone'];
        $address_type = $get_f[0]['address_type'];



        echo "
              
        <div>
          <h5>Update Shipping Address</h5>
        </div>
     <div class='col-12'>
     <p id='edit-shipping-add-msg'></p>
     </div>
     <div class='col-12 mb-3 mt-3' id='edit-shipping-address-form'>
     <form method='POST' id='edit-shipping-address-add'
    onsubmit=uploadData('edit-shipping-address-add','isset_update_shipping_address_modal','edit-shipping-add-msg','edit-shipping-btn-box',event)>
    <div class='row'>

        <input type='hidden' name='col_id' value='$col_id'>

        <div class='col-lg-6 col-12 mb-3'>
            <label class='form-label'>Receiver Name <span class='text-danger'>*</span></label>
            <div class='d-flex justify-content-center align-items-center'>
                <select name='mr_ms' class='form-control' style='width:20%;border-radius:0'>
                    <option value='$receiver_prefix'>$receiver_prefix</option>
                    <option value='Mr.'>Mr.</option>
                    <option value='Mrs.'>Mrs.</option>
                    <option value='Ms.'>Ms.</option>
                    <option value='Others'>Others</option>
                </select>
                <input type='text' class='form-control make_capital' value='$receiver_name' name='receiver_name' required
                    style='width:80%;border-radius:0'>
            </div>
        </div>
        <div class='col-lg-6 col-12 mb-3'>
            <label class='form-label'>Pin Code <span class='text-danger'>*</span></label>
            <input type='number' name='pincode' class='rounded-0 form-control' value='$pincode' required onkeyup=auto_location(this.value,'edit-dl_city')>
        </div>
        <div class='col-lg-6 col-12 mb-3'>
            <label class='form-label'>Delivery City <span class='text-danger'>*</span></label>
            <input type='text' name='delivery_city' id='edit-dl_city' class='rounded-0 form-control' value='$dl_city' required>
        </div>
        <div class='col-lg-6 col-12 mb-3'>
            <label class='form-label'>Delivery Address <span class='text-danger'>*</span></label>
            <input type='text' name='delivery_address' class='rounded-0 form-control' value='$dl_address' required>
        </div>
        <div class='col-lg-6 col-12 mb-3'>
            <label class='form-label'>Shipping Phone No. <span class='text-danger'>*</span></label>
            <input type='number' name='shipping_phone' class='rounded-0 form-control' value='$shipping_phone' required>
        </div>
        <div class='col-lg-6 col-12 mb-3'>
            <label class='form-label'>Address Type <span class='text-danger'>*</span></label>
            <select name='address_type' class='rounded-0 form-control'>
                <option value='$address_type'>$address_type</option>
                <option value='Home'>Home</option>
                <option value='Office'>Office</option>
                <option value='Other'>Other</option>
            </select>
        </div>
        <div class='col-12 mb-3 d-flex justify-content-between align-items-center' id='edit-shipping-btn-box'>
            <button type='submit' name='' class='btn btn-primary'>Update</button>
        </div>


    </div>
  </form>
  </div>
        
        ";
    }
}




if (isset($_POST['isset_update_shipping_address_modal'])) {
    $col_id = realEscape('col_id');

    $mr_ms = realEscape('mr_ms');
    $receiver_name = strtoupper(realEscape('receiver_name'));
    $pincode = realEscape('pincode');
    $delivery_city = realEscape('delivery_city');
    $delivery_address = realEscape('delivery_address');
    $shipping_phone = realEscape('shipping_phone');
    $address_type = realEscape('address_type');

    $update_fields = "
    `receiver_prefix`= '$mr_ms', 
    `receiver_name`= '$receiver_name',
    `pincode`= '$pincode',
    `dl_city`= '$delivery_city',
    `dl_address`= '$delivery_address', 
    `shipping_phone`= '$shipping_phone', 
    `address_type`= '$address_type'
    ";

    $response_arr = array();
    if (update_data('user_shipping_add', $update_fields, "col_id='$col_id'")) {
        array_push($response_arr, 'true', "Address updated successfully", '');
    } else {
        array_push($response_arr, 'false', "Failed to update address", '#');
    }

    echo json_encode($response_arr);
}


if (isset($_POST['isset_delete_shipping_address'])) {

    $col_id = realEscape('col_id');
    $status = delete_single('user_shipping_add', "col_id='$col_id'");

    $response_arr = array();

    if ($status) {
        array_push($response_arr, 'true', 'Address Deleted Successfully');
    } else {
        array_push($response_arr, 'false', 'Failed to delete address');
    }

    echo json_encode($response_arr);
}



// if (isset($_POST['isset_auto_delevery_city_validation'])) {
//     $pin_code =  realEscape('pin_code');
//     $response_arr = array();

//     $get_data = fetch_data('location', '*', "pincode='$pin_code'");
//     $get_r = $get_data['row'];
//     $get_f = $get_data['data'];

//     if ($get_r != 0) {
//         array_push($response_arr, 'true', 'Pincode is servicable', $get_f[0]['city']);
//     } else {
//         array_push($response_arr, 'false', 'Sorry, this pincode is not servicable', 'Not Found');
//     }
//     echo json_encode($response_arr);
// }


if (isset($_POST['isset_set_dl_address'])) {
    $dl_address  = realEscape('dl_address');
    $_SESSION['dl_checkout_address']  = $dl_address;
}

if (isset($_POST['isset_set_checkout_d_slot'])) {
    $date = realEscape('date');
    $d_slot = realEscape('d_slot');
    $time_slot = realEscape('time_slot');

    $response_arr = array();

    $_SESSION['checkout_date'] = show_date($date);
    $_SESSION['checkout_slot'] = $d_slot;
    $_SESSION['checkout_time_slot'] = $time_slot;


    $_SESSION['checkout_slot_id'] = $d_slot;
    $_SESSION['checkout_time_slot_id'] = $time_slot;


    $get_slot_data = fetch_data('ship_slot', '*', "col_id = '$d_slot'");
    $get_slot_data_f = $get_slot_data['data'];
    $_SESSION['ship_slot_price'] = $get_slot_data_f[0]['price'];
    array_push($response_arr, 'true', 'Delivery slot set successfully', '#');
    echo json_encode($response_arr);
}



if (isset($_POST['isset_procceed_payment'])) {
    $_SESSION['payment_status'] = "Start";

    $response_arr = array();
    if (count($_SESSION['add_to_cart']) == 0) {
        array_push($response_arr, 'false', 'Your Cart Is Empty', 'index.php');
    } elseif (!isset($_SESSION['user_login_id'])) {
        array_push($response_arr, 'false', 'Please login into your account again', '');
    } else {
        array_push($response_arr, 'true', '', 'payment.php');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_set_modal_location'])) {
    $location = realEscape('set_location');

    $_SESSION['set_location'] = $location;
}
if (isset($_POST['isset_set_modal_location_by_region'])) {
    $location = realEscape('set_location');

    $get_data = fetch_data('location', '*', "col_id='$location'");
    $get_f = $get_data['data'];

    $_SESSION['set_location'] = $get_f[0]['region'];
}

if (isset($_POST['isset_search_modal_location'])) {
    $location = realEscape('set_location');
    $get_data = fetch_data('location', '*', "region like '$location%'");
    $get_r = $get_data['row'];
    $get_f = $get_data['data'];
    $response_arr = array();

    $location_array = array();

    if ($get_r != 0) {
        foreach ($get_f as $loc_data) {
            $col = $loc_data['col_id'];
            array_push($location_array, array($col, $loc_data['region']));
        }
        array_push($response_arr, 'true', $location_array);
    } else {
        array_push($response_arr, 'false');
    }
    echo json_encode($response_arr);
}


if (isset($_POST['isset_change_extra_pro_qty'])) {
    $type = realEscape('type');
    $addto_cart_index = realEscape('addto_cart_index');
    $more_pro_index = realEscape('more_pro_index');

    $extra_items_qty_arr = $_SESSION['add_to_cart'][$addto_cart_index]['extra_items_qty'];
    $qty = $extra_items_qty_arr[$more_pro_index];

    if ($type == 'up') {
        $new_qty = $qty + 1;
        $extra_items_qty_arr[$more_pro_index] = $new_qty;
    } elseif ($type == 'down') {
        if ($qty > 1) {
            $new_qty = $qty - 1;
            $extra_items_qty_arr[$more_pro_index] = $new_qty;
        }
    }
    $_SESSION['add_to_cart'][$addto_cart_index]['extra_items_qty'] = $extra_items_qty_arr;
    print_r($_SESSION['add_to_cart'][$addto_cart_index]['extra_items_qty']);
}



if (isset($_POST['isset_delete_extra_pro_from_cart'])) {

    $addto_cart_index = realEscape('addto_cart_index');
    $more_pro_index = realEscape('more_pro_index');

    $extra_items = $_SESSION['add_to_cart'][$addto_cart_index]['extra_items'];
    $extra_items_qty_arr = $_SESSION['add_to_cart'][$addto_cart_index]['extra_items_qty'];

    unset($extra_items[$more_pro_index]);
    unset($extra_items_qty_arr[$more_pro_index]);

    $_SESSION['add_to_cart'][$addto_cart_index]['extra_items'] = array_values($extra_items);
    $_SESSION['add_to_cart'][$addto_cart_index]['extra_items_qty'] = array_values($extra_items_qty_arr);
}


if (isset($_POST['isset_track_order'])) {
    $order_id = realEscape('order_id');
    $email = realEscape('email');

    $response_arr = array();

    if (get_num_row('orders_status', "raz_order_id = '$order_id'") != 0) {
        $get_order_status = fetch_data('orders_status', '*', "raz_order_id = '$order_id'");
        $get_order_f = $get_order_status['data'];
        $receiver = $email;
        $sub = "Order Tracking";
        $body = "";
        $body .= "<table cellspacing = '0' style='border:1px solid'>";


        $placed = $get_order_f[0]['placed'];
        $placed_d = $get_order_f[0]['placed_d'];
        $placed_t = $get_order_f[0]['placed_t'];
        $confirmed = $get_order_f[0]['confirmed'];
        $confirmed_d = $get_order_f[0]['confirmed_d'];
        $confirmed_t = $get_order_f[0]['confirmed_t'];
        $processing = $get_order_f[0]['processing'];
        $out_for_delivery = $get_order_f[0]['out_for_delivery'];
        $out_for_delivery_d = $get_order_f[0]['out_for_delivery_d'];
        $out_for_delivery_t = $get_order_f[0]['out_for_delivery_t'];
        $delivered = $get_order_f[0]['delivered'];
        $delivered_d = $get_order_f[0]['delivered_d'];
        $delivered_t = $get_order_f[0]['delivered_t'];
        $cancelled = $get_order_f[0]['cancelled'];
        $cancelled_d = $get_order_f[0]['cancelled_d'];
        $cancelled_t = $get_order_f[0]['cancelled_t'];
        $cancelled_r = $get_order_f[0]['cancelled_r'];

        if ($cancelled == "Y") {
            $body .= "<tr> <th colspan = '4' style='padding:5px 10px;text-align:center;border:1px solid'> Current Status : <span style='color:red'> Order Has Been Cancelled </span> </th></tr>";
        } elseif ($delivered == "Y") {
            $body .= "<tr> <th colspan = '4' style='padding:5px 10px;text-align:center;border:1px solid'> Current Status : <span style='color:green'> Order Has Been Delivered</span> </th></tr>";
        } elseif ($out_for_delivery == "Y") {
            $body .= "<tr> <th colspan = '4' style='padding:5px 10px;text-align:center;border:1px solid'> Current Status : <span style='color:green'> Order Has Been Out For Delivery</span> </th></tr>";
        } elseif ($processing == 'Y') {
            $body .= "<tr> <th colspan = '4' style='padding:5px 10px;text-align:center;border:1px solid'> Current Status : <span style='color:green'> Order Is In Process</span> </th></tr>";
        } elseif ($confirmed == "Y") {
            $body .= "<tr> <th colspan = '4' style='padding:5px 10px;text-align:center;border:1px solid'> Current Status : <span style='color:green'> Order Has Been Confirmed</span> </th></tr>";
        }elseif($placed == "Y"){
            $body .= "<tr> <th colspan = '4' style='padding:5px 10px;text-align:center;border:1px solid'> Current Status : <span style='color:green'> Order Has Been Placed</span> </th></tr>";
        }


        $new_placed  = ($placed) == 'Y' ? "Yes" : "No";
        $new_confirmed  = ($confirmed) == 'Y' ? "Yes" : "No";
        $new_processing  = ($processing) == 'Y' ? "Yes" : "No";
        $new_out_for_delivery  = ($out_for_delivery) == 'Y' ? "Yes" : "No";
        $new_delivered  = ($delivered) == 'Y' ? "Yes" : "No";
        $new_cancelled  = ($cancelled) == 'Y' ? "Yes" : "No";



        $body .= "
           <tr>
              <th style='text-align:center;padding:5px 10px;border:1px solid'>###</th>
              <th style='text-align:center;padding:5px 10px;border:1px solid'>Status</th>
              <th style='text-align:center;padding:5px 10px;border:1px solid'>Date</th>
              <th style='text-align:center;padding:5px 10px;border:1px solid'>Time</th>
           </tr>
           <tr>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>Placed</td>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>$new_placed</td>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>$placed_d</td>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>$placed_t</td>
           </tr>
           <tr>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>Confirmed</td>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>$new_confirmed</td>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>$confirmed_d</td>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>$confirmed_t</td>
           </tr>
           <tr>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>Processing</td>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>$new_processing</td>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>---</td>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>---</td>
           </tr>
           <tr>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>Out For Delivery</td>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>$new_out_for_delivery</td>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>$out_for_delivery_d</td>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>$out_for_delivery_t</td>
           </tr>
           <tr>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>Delivered</td>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>$new_delivered</td>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>$delivered_d</td>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>$delivered_t</td>
           </tr>
        ";

        if ($cancelled == "Y") {
            $body .= "
          <tr>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>Cancelled</td>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>$new_cancelled</td>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>$cancelled_d</td>
              <td style='text-align:center; padding:5px 10px;border:1px solid'>$cancelled_t</td>
           </tr>
          <tr>
               <td colspan = '4' style='border:1px solid;padding:5px 10px;'>Reason : <span style='color:red;'>$cancelled_r</span></td>
           </tr>

          ";
        }

        $body .= "</table>";

        if (send_mail($receiver, $body, $sub)) {
            array_push($response_arr, 'true', "Order status has been sent to email : $email", "#");
        } else {
            array_push($response_arr, 'false', 'Unable to track order. Please try again after some time', "#");
        }
    } else {
        array_push($response_arr, 'false', 'Invalid Order Id', "#");
    }


    echo json_encode($response_arr);
}


if (isset($_POST['isset_add_rating'])) {
    $response_arr = array();
    $pro_id = realEscape('product_id');
    $rating = realEscape('rating');
    $name = realEscape('name');
    $email = realEscape('email');
    $comment = realEscape('msg');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];


    $date = date('d-M-Y');

    $new_comment = htmlentities($comment);



    if ($file != '') {
        $new_filename = new_fileName($file);

        $insert_col = "`product_id`, `name`, `email`, `comment`, `stars`, `date`,`file`";
        $insert_val  = "'$pro_id','$name','$email','$new_comment','$rating','$date','$new_filename'";

        if (file_format($file, $img_format)) {

            if (get_num_row('reviews', "product_id = '$pro_id' and email = '$email'") != 0) {
                array_push($response_arr, 'false', 'You have already reviewd this product', '#');
            } else {
                if (insert('reviews', $insert_col, $insert_val)) {
                    move_uploaded_file($file_tmp, "files/reviews/" . $new_filename);
                    array_push($response_arr, 'true', 'Your review has been submitted.', '');
                } else {
                    array_push($response_arr, 'false', 'Failed to submit review.', '#');
                }
            }
        } else {
            array_push($response_arr, 'false', 'Invalid file format', '#');
        }
    } else {


        $insert_col = "`product_id`, `name`, `email`, `comment`, `stars`, `date`";
        $insert_val  = "'$pro_id','$name','$email','$new_comment','$rating','$date'";

        if (get_num_row('reviews', "product_id = '$pro_id' and email = '$email'") != 0) {
            array_push($response_arr, 'false', 'You have already reviewd this product', '#');
        } else {
            if (insert('reviews', $insert_col, $insert_val)) {
                array_push($response_arr, 'true', 'Your review has been submitted.', '');
            } else {
                array_push($response_arr, 'false', 'Failed to submit review.', '#');
            }
        }
    }



    echo json_encode($response_arr);
}


if (isset($_POST['isset_select_country'])) {
    $selected_country = realEscape('selected_country');

    echo get_country_code($selected_country);
}


if (isset($_POST['isset_apply_coupon_code'])) {
    $coupon_code = realEscape('coupon_code');
    $response_arr = array();
    $current_date = date('Y-m-d');

    if (get_num_row('discount_coupon', "coupon_code='$coupon_code'") != 0) {
        $get_data = fetch_data('discount_coupon', '*', "coupon_code='$coupon_code' ");
        $get_data_f = $get_data['data'];
        $v_end = $get_data_f[0]['v_end'];
        $v_upto = $get_data_f[0]['v_upto'];
        if ($_SESSION['sub_total_amount'] < $v_upto) {
            array_push($response_arr, 'false', "Coupon code is valid upto Rs. $v_upto ", '#');
        } elseif ($v_end < $current_date) {
            array_push($response_arr, 'false', 'Coupon validity has been ended', '#');
        } else {
            $_SESSION['coupon_code'] = $coupon_code;
            array_push($response_arr, 'true', 'Coupon code applied successfully', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Invalid coupon code', '#');
    }


    echo json_encode($response_arr);
}

if (isset($_POST['isset_delete_coupon_code'])) {
    $coupon_code = realEscape('coupon_code');
    $response_arr = array();
    unset($_SESSION['coupon_code']);
    array_push($response_arr, 'true', 'Coupon code removed', '#');
    echo json_encode($response_arr);
}


if (isset($_POST['isset_save_cart_info'])) {
    if (isset($_SESSION['user_login_id']) && isset($_SESSION['user_email'])) {
        $email =  $_SESSION['user_email'];

        $get_user_data = fetch_data('users', '*', "email='$email'");

        $get_user_r = $get_user_data['row'];
        $get_user_f = $get_user_data['data'];
        $user_id = $get_user_f[0]['user_id'];

        if (count($_SESSION['add_to_cart']) != 0) {

            if (get_num_row('cart_info', "user_id = '$user_id'") == 0) {

                foreach ($_SESSION['add_to_cart'] as $data) {

                    $product_id = $data['product_id'];
                    $sub_cat_id = $data['sub_cat_id'];
                    $quantity = $data['quantity'];
                    $amount_per_item = $data['final_price'];
                    $sell_with_category = $data['sell_with_category'];
                    $sell_with_product_id = '';
                    $metal_name = '';
                    $size_system = '';
                    $size = '';

                    if ($sell_with_category != 'loose') {
                        $sell_with_product_id = $data['sell_with_product_id'];
                        $metal_name = $data['metal_name'];
                    }

                    if ($sell_with_category == 'ring') {
                        $size_system = $data['size_system'];
                        $size = $data['size'];
                    }

                    $insert_cart_col = "`user_id`, `product_id`, `sub_cat_id`, `quantity`, `price`, `sell_with_category`, `sell_with_product_id`, `metal_name`, `size_system`, `size`";
                    $insert_cart_val = "'$user_id','$product_id','$sub_cat_id','$quantity','$amount_per_item','$sell_with_category','$sell_with_product_id','$metal_name','$size_system','$size'";

                    insert('cart_info', $insert_cart_col, $insert_cart_val);
                }
            } else {

                foreach ($_SESSION['add_to_cart'] as $data) {

                    $product_id = $data['product_id'];
                    $sub_cat_id = $data['sub_cat_id'];
                    $quantity = $data['quantity'];
                    $price = $data['final_price'];
                    $sell_with_category = $data['sell_with_category'];
                    $sell_with_product_id = '';
                    $metal_name = '';
                    $size_system = '';
                    $size = '';


                    if ($sell_with_category != 'loose') {
                        $sell_with_product_id = $data['sell_with_product_id'];
                        $metal_name = $data['metal_name'];
                    }

                    if ($sell_with_category == 'ring') {
                        $size_system = $data['size_system'];
                        $size = $data['size'];
                    }

                    if (get_num_row('cart_info', "user_id = '$user_id' and product_id = '$product_id'") == 0) {
                        $insert_cart_col = "`user_id`, `product_id`, `sub_cat_id`, `quantity`, `price`, `sell_with_category`, `sell_with_product_id`, `metal_name`, `size_system`, `size`";
                        $insert_cart_val = "'$user_id', '$product_id', '$sub_cat_id', '$quantity', '$price', '$sell_with_category', '$sell_with_product_id', '$metal_name','$size_system', '$size'";

                        insert('cart_info', $insert_cart_col, $insert_cart_val);
                    } else {
                        $update_fields = " 
                         `quantity`='$quantity',
                         `price`='$price'
                         ";
                        update_data('cart_info', $update_fields, "user_id = '$user_id' and product_id = '$product_id'");
                    }
                }
            }
        }
    }
}




if (isset($_POST['isset_contact_us'])) {
    // EchoPre('hello');
    $user_name = realEscape('user_name');
    $mobile = realEscape('mobile');
    $email = realEscape('email');
    $msg = realEscape('msg');



    $response_arr = array();

    $insert_col = "`name`, `email`, `phone`, `msg`";
    $insert_val = "'$user_name', '$email','$mobile','$msg'";

    if (insert('contact', $insert_col, $insert_val)) {
        array_push($response_arr, 'true', 'Contact form submitted successfully', '#');
    } else {
        array_push($response_arr, 'false', 'Failed to submit form', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_become_a_seller'])) {

    $response_arr = array();

    $storename = realEscape('storename');
    $pan = realEscape('pan');
    $gstin = realEscape('gstin');
    $phone = realEscape('phone');
    $email = realEscape('email');
    $state = realEscape('state');
    $city = realEscape('city');
    $region = realEscape('region');
    $pincode = realEscape('pincode');


    $vendor_id = 'ven-' . uid_generator();
    $token =  md5(mt_rand(1000, 100000));
    $insert_col = "`vendor_id`, `store_name`, `pan`, `gst`, `phone`, `email`, `state`, `city`, `region`, `pin`, `status`, `token`";

    $insert_val  = "'$vendor_id','$storename','$pan','$gstin','$phone','$email','$state','$city','$region','$pincode','0','$token'";

    $web_url = websiteUrl();
    $subject = "Email Verification";
    $to = $email;
    $body = "<p>Seller registration has been completed, please verify your email. </p>
    <a href='$web_url/vendore_verification.php?token=$token' target= 'blank' >Verify</a>
    ";

    if (send_mail($to, $body, $subject)) {
        if (insert('vendor', $insert_col, $insert_val)) {
            array_push($response_arr, 'true', 'Registration successfully. Please verify your email.', '#');
        } else {
            array_push($response_arr, 'false', 'Registration failed. Please try again after some time', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Registration failed. Please try again after some time', '#');
    }


    echo json_encode($response_arr);
}



if (isset($_POST['isset_ring_metal'])) {
    $metal_type = $_POST['metal_type'];
    $category = $_POST['category'];
    $sub_category = $_POST['subcategory'];
    $product_id = $_POST['product_id'];


    $get_sub_cat_data = fetch_data('sub_category', '*', "sub_cat_id='$sub_category'");
    $get_sub_cat_f = $get_sub_cat_data['data'];
    $get_sub_cat_name = $get_sub_cat_f[0]['sub_cat_name'];
    $nav_id = $get_sub_cat_f[0]['nav_id'];
    $table = return_table_name($nav_id);


    $get_ring_data = fetch_data('ring', '*', "`category_id`='$category' AND `sub_cat_id`='$sub_category' AND `product_id`='$product_id' AND `metal_type` = '$metal_type'");
    $get_ring_data_r = $get_ring_data['row'];
    $get_ring_data_f = $get_ring_data['data'];

    if ($get_ring_data_r != 0) {
        $html = "
        <input type='hidden' value='' name='sell_with_product_id' id='sell_with_product_id'>
        <input type='hidden' value='' name='sell_with_product_price' id='sell_with_product_price'>
        <div class='product_container' id='product_container'>
        <div class='row'>
            <div class='col-md-12 d-flex align-items-center'>
                <p for='exampleFormControlInput1' class='form-label theme_color theme_heading'>RING DESIGN($metal_type)</p>
            </div>";

        foreach ($get_ring_data_f as  $single_ring_details) {
            $html .= "<div class='col-3 p-1 d-flex justify-content-center'>
           <div class='zoom-box single_product_card'>
           <img src='files/$table/ring/$single_ring_details[ring_image]' class='img_Container' data-ring-price='$single_ring_details[price]' data-ring-id='$single_ring_details[ring_id]'/>
               <p class='ring_product_detail'>$single_ring_details[ring_id]</p>
               <p class='ring_product_detail'>+ ₹<span class='price'>$single_ring_details[price]</span></p>
           </div>
       </div>";
        }


        $html .= "</div>
    </div>
    
    
<div class='col-12 pro-opt-container' id='country-name'>   
    <div class='single-option mt-3'>
        <div class='row'>
            <div class='col-md-6 d-flex align-items-center'>
                <label for='exampleFormControlInput1' class='form-label theme_color theme_heading'>SELECT RING SIZE SYSTEM</label>
            </div>
            <div class='col-md-6'>
                <select class='form-select size_system' name='size_system' aria-label='Default select example' id='size-system' onsubmit=''>
                    <option value=''> -- Please Select -- </option>";
        $get_size_system_data = fetch_data('size_system', '*', '1 order by col_id asc');

        $get_size_system_data_f = $get_size_system_data['row'];
        $get_size_system_data_d = $get_size_system_data['data'];

        foreach ($get_size_system_data_d as $size_system_name) {
            $html .= "<option value='$size_system_name[size_system_id]'>$size_system_name[size_system_name]</option>";
        }

        $html .= "</select>
            </div>
        </div>
    </div>
</div>";

        echo $html;
    }
}
if (isset($_POST['isset_pendant_metal'])) {
    $metal_type = $_POST['metal_type'];
    $category = $_POST['category'];
    $sub_category = $_POST['subcategory'];
    $product_id = $_POST['product_id'];


    $get_sub_cat_data = fetch_data('sub_category', '*', "sub_cat_id='$sub_category'");
    $get_sub_cat_f = $get_sub_cat_data['data'];
    $get_sub_cat_name = $get_sub_cat_f[0]['sub_cat_name'];
    $nav_id = $get_sub_cat_f[0]['nav_id'];
    $table = return_table_name($nav_id);

    $get_ring_data = fetch_data('pendant', '*', "`category_id`='$category' AND `sub_cat_id`='$sub_category' AND `product_id`='$product_id' AND `metal_type` = '$metal_type'");
    $get_ring_data_r = $get_ring_data['row'];
    $get_ring_data_f = $get_ring_data['data'];

    if ($get_ring_data_r != 0) {
        $html = "
        <input type='hidden' value='' name='sell_with_product_id' id='sell_with_product_id'>
        <input type='hidden' value='' name='sell_with_product_price' id='sell_with_product_price'>
        <div class='product_container' id='product_container'>
        <div class='row'>
            <div class='col-md-12 d-flex align-items-center'>
                <p for='exampleFormControlInput1' class='form-label theme_color theme_heading'>PENDANT DESIGN($metal_type)</p>
            </div>";

        foreach ($get_ring_data_f as  $single_ring_details) {
            $html .= "<div class='col-3 p-1 d-flex justify-content-center'>
           <div class='zoom-box single_product_card'>
               <img src='files/$table/pendant/$single_ring_details[pendant_image]' class='img_Container' />
               <p class='ring_product_detail'>$single_ring_details[pendant_id]</p>
               <p class='ring_product_detail'>+ ₹<span class='price'>$single_ring_details[price]</span></p>
           </div>
       </div>";
        }


        $html .= "</div>
    </div>";
        echo $html;
    }
}

if (isset($_POST['isset_bracelet_metal'])) {
    $metal_type = $_POST['metal_type'];
    $category = $_POST['category'];
    $sub_category = $_POST['subcategory'];
    $product_id = $_POST['product_id'];

    $get_sub_cat_data = fetch_data('sub_category', '*', "sub_cat_id='$sub_category'");
    $get_sub_cat_f = $get_sub_cat_data['data'];
    $get_sub_cat_name = $get_sub_cat_f[0]['sub_cat_name'];
    $nav_id = $get_sub_cat_f[0]['nav_id'];
    $table = return_table_name($nav_id);

    $get_ring_data = fetch_data('bracelet', '*', "`category_id`='$category' AND `sub_cat_id`='$sub_category' AND `product_id`='$product_id' AND `metal_type` = '$metal_type'");
    $get_ring_data_r = $get_ring_data['row'];
    $get_ring_data_f = $get_ring_data['data'];

    if ($get_ring_data_r != 0) {
        $html = "
        <input type='hidden' value='' name='sell_with_product_id' id='sell_with_product_id'>
        <input type='hidden' value='' name='sell_with_product_price' id='sell_with_product_price'>
        <div class='product_container' id='product_container'>
        <div class='row'>
            <div class='col-md-12 d-flex align-items-center'>
                <p for='exampleFormControlInput1' class='form-label theme_color theme_heading'>BRACELET DESIGN($metal_type)</p>
            </div>";
        $i = 1;
        foreach ($get_ring_data_f as  $single_ring_details) {

            $html .= "<div class='col-3 p-1 d-flex justify-content-center'>
           <div class='zoom-box single_product_card'>
               <img src='files/$table/bracelet/$single_ring_details[bracelet_image]' class='img_Container' />
               <p class='ring_product_detail' id='bracelet_id_$i'>$single_ring_details[bracelet_id]</p>
               <p class='ring_product_detail' id='bracelet_price_$i'>+ ₹ <span class='price'>$single_ring_details[price]</span></p>
           </div>
       </div>";
            ++$i;
        }


        $html .= "</div>
    </div>";
        echo $html;
    }
}


if (isset($_POST['isset_size_system'])) {
    $size_system_id = realEscape('size_system_id');
    // EchoPre($size_system_id);

    $get_size_data = fetch_data('sizes', '*', "`size_system_id`='$size_system_id'");
    $get_size_data_r = $get_size_data['row'];
    $get_size_data_f = $get_size_data['data'];

    if ($get_size_data_r != 0) {

        $size_system_name = get_size_system_name($size_system_id);

        $html = "<div class='single-option mt-3'>
        <div class='row'>
            <div class='col-md-6 d-flex align-items-center'>
                <label for='exampleFormControlInput1' class='form-label theme_color theme_heading'>SELECT RING SIZE (<span id='country_Name_heading' class='theme_color'>$size_system_name</span>)</label>
            </div>
            <div class='col-md-6'>
                <select class='form-select size_system' name='size' aria-label='Default select example' id='size'>
                    <option value=''> -- Please Select -- </option>";

        foreach ($get_size_data_f as  $single_size_details) {
            $html .= "<option value='$single_size_details[sizes]'>$single_size_details[sizes]</option>";
        }


        $html .= "</select>
            </div>
            </div>
        </div>";
        echo $html;
    }
}









// <!-- ========================================= -->
//   Add To Cart Gemstone Code Start
// <!-- ========================================= -->          

if (isset($_POST['isset_add_to_cart-card'])) {
    $response_arr = array();

    $product_id = realEscape($_POST['sku_code']); // if coming from a form POST
    $category = realEscape($_POST['product_name']);
    $image = realEscape($_POST['image']);
    $discount = realEscape($_POST['discount']);
    $quantity = (float) realEscape($_POST['quantity']);
    $product_price = (float) realEscape($_POST['amount']);

    // Calculate final price based on given product details
    //$final_price = $quantity * $product_price;

    $price_after_discount = percentage_calculator($product_price, $discount);
    $final_amount = round(($price_after_discount * $quantity), 2);

    // Add to cart logic
    array_push($_SESSION['add_to_cart'], array(
        "product_id" => $product_id,
        "category" => $category,
        "image" => $image,
        "quantity" => $quantity,
        "discount" => $discount,
        "product_price" => $product_price,
        "final_amount" => $final_amount
    ));

    // Response logic
    if (count($_SESSION['add_to_cart']) > 0) {
        array_push($response_arr, 'true');
    } else {
        array_push($response_arr, 'false');
    }

    echo json_encode($response_arr);
}



// <!-- ========================================= -->
//   Add To Cart Gemstone Code End
// <!-- ========================================= -->      

// <!-- ========================================= -->
//   Add To Cart Rudraksha Code Start
// <!-- ========================================= -->          

if (isset($_POST['isset_add_to_cart-rudraksha'])) {

    $response_arr = array();
    $quantity = 1;
    $product_id  = realEscape('product_id');
    $category = realEscape('category');
    $sub_cat_id = realEscape('sub_cat_id');
    $product_price = realEscape('product_price');
    $sell_with_category = realEscape('sell_with_category');

    if ($sell_with_category != 'loose') {
        $metal_name = realEscape('metal_name');
        if ($metal_name != '') {
            $sell_with_product_id = realEscape('sell_with_product_id');
            $sell_with_product_price = realEscape('sell_with_product_price');
            if ($sell_with_product_id != '' && $sell_with_product_price != '') {

                if ($sell_with_category == 'ring') {
                    $size_system = realEscape('size_system');
                    if ($size_system != '') {
                        $size = realEscape('size');
                        if ($size != '') {
                            $final_price = $product_price + $sell_with_product_price;
                            array_push($_SESSION['add_to_cart'], array(
                                "product_id" => $product_id,
                                "category" => $category,
                                "sub_cat_id" => $sub_cat_id,
                                "quantity" => $quantity,
                                "product_price" => $product_price,
                                "final_price" => $final_price,
                                "metal_name" => $metal_name,
                                "sell_with_category" => $sell_with_category,
                                "sell_with_product_id" => $sell_with_product_id,
                                "sell_with_product_price" => $sell_with_product_price,
                                "size_system" => $size_system,
                                "size" => $size
                            ));

                            if (count($_SESSION['add_to_cart']) != 0) {
                                array_push($response_arr, 'true');
                            } else {
                                array_push($response_arr, 'false');
                            }
                        } else {
                            array_push($response_arr, 'false', 'This is An Required Fields');
                        }
                    } else {
                        array_push($response_arr, 'false', 'This is An Required Fields');
                    }
                } else {
                    $final_price = $product_price + $sell_with_product_price;
                    // EchoPre($final_price);

                    array_push($_SESSION['add_to_cart'], array(
                        "product_id" => $product_id,
                        "category" => $category,
                        "sub_cat_id" => $sub_cat_id,
                        "quantity" => $quantity,
                        "product_price" => $product_price,
                        "final_price" => $final_price,
                        "metal_name" => $metal_name,
                        "sell_with_category" => $sell_with_category,
                        "sell_with_product_id" => $sell_with_product_id,
                        "sell_with_product_price" => $sell_with_product_price,
                    ));

                    if (count($_SESSION['add_to_cart']) != 0) {
                        array_push($response_arr, 'true');
                    } else {
                        array_push($response_arr, 'false');
                    }
                }
            } else {
                array_push($response_arr, 'false', 'This is An Required Fields');
            }
        } else {
            array_push($response_arr, 'false', 'This is An Required Fields');
        }
    } else {

        array_push($_SESSION['add_to_cart'], array(
            "product_id" => $product_id,
            "category" => $category,
            "sub_cat_id" => $sub_cat_id,
            "quantity" => $quantity,
            "product_price" => $product_price,
            "final_price" => $product_price,
            "sell_with_category" => $sell_with_category
        ));

        if (count($_SESSION['add_to_cart']) != 0) {
            array_push($response_arr, 'true');
        } else {
            array_push($response_arr, 'false');
        }
    }





    echo json_encode($response_arr);
}


// <!-- ========================================= -->
//   Add To Cart Rudraksha Code End
// <!-- ========================================= -->     

// <!-- ========================================= -->
//   Add To Cart Yantra_mala Code Start
// <!-- ========================================= -->          

if (isset($_POST['isset_add_to_cart-yantra_mala'])) {

    $response_arr = array();
    $quantity = realEscape('quantity');
    $product_id  = realEscape('product_id');
    $category = realEscape('category');
    $sub_cat_id = realEscape('sub_cat_id');
    $product_price = realEscape('product_price');

    $final_price = $quantity * $product_price;

    array_push($_SESSION['add_to_cart'], array(
        "product_id" => $product_id,
        "category" => $category,
        "sub_cat_id" => $sub_cat_id,
        "quantity" => $quantity,
        "product_price" => $product_price,
        "final_price" => $final_price,
        "sell_with_category" => '',
    ));

    if (count($_SESSION['add_to_cart']) != 0) {
        array_push($response_arr, 'true');
    } else {
        array_push($response_arr, 'false');
    }
    echo json_encode($response_arr);
}


// <!-- ========================================= -->
//   Add To Cart Yantra_mala Code End
// <!-- ========================================= -->     
// <!-- ========================================= -->
//   Add To Cart jewellery Code Start
// <!-- ========================================= -->          

if (isset($_POST['isset_add_to_cart-jewellery'])) {

    $response_arr = array();
    $quantity = realEscape('quantity');
    $product_id  = realEscape('product_id');
    $category = realEscape('category');
    $sub_cat_id = realEscape('sub_cat_id');
    $product_price = realEscape('product_price');

    $final_price = $quantity * $product_price;

    array_push($_SESSION['add_to_cart'], array(
        "product_id" => $product_id,
        "category" => $category,
        "sub_cat_id" => $sub_cat_id,
        "quantity" => $quantity,
        "product_price" => $product_price,
        "final_price" => $final_price,
        "sell_with_category" => '',
    ));

    if (count($_SESSION['add_to_cart']) != 0) {
        array_push($response_arr, 'true');
    } else {
        array_push($response_arr, 'false');
    }
    echo json_encode($response_arr);
}


// <!-- ========================================= -->
//   Add To Cart Jewellery Code End
// <!-- ========================================= -->     

if (isset($_POST['isset_sell_with_category'])) {
    $product_id = realEscape('product_id');
    $category = realEscape('category');
    $sub_cat_id = realEscape('subcategory');
    $sell_with_category = realEscape('sell_with_category');
    $isset_variable = "isset_" . $sell_with_category . "_metal";
    $html = "";

    $html .= "<select class='form-select' aria-label='Default select example' name='metal_name' onclick='metalTypeProduct(`$isset_variable`,`$category`,`$sub_cat_id`,`$product_id`,`$sell_with_category`,this.value)' id='metal_name' >
    <option value=''> -- Please Select -- </option>";
    $get_metal_data = fetch_data('metal_type', 'DISTINCT metal_name', "product_id='$product_id' AND sell_with_category='$sell_with_category'");

    $get_metal_data_f = $get_metal_data['row'];
    $get_metal_data_d = $get_metal_data['data'];

    foreach ($get_metal_data_d as $metal_name) {
        $html .= "<option value='$metal_name[metal_name]'>$metal_name[metal_name]</option>";
    }

    $html .= "</select>";
    echo $html;
}



if (isset($_POST['isset_contact_us_services'])) {
    $name = realEscape('name');
    $mobile = realEscape('mobile');
    $place = realEscape('place');
    $dob = realEscape('dob');
    $f_name = realEscape('f_name');
    $email = realEscape('email');
    $msg = realEscape('msg');

    $response_arr = array();


    if ($name != '' && $mobile != '' && $place != '' && $dob != '' && $f_name != '' && $email != '' && $msg != '') {
        $insert_col = "`name`, `mobile`, `place`, `dob`, `f_name`, `email`, `msg`";
        $insert_val = "'$name','$mobile','$place','$dob','$f_name','$email','$msg'";
        if (insert('ser_contact_us', $insert_col, $insert_val)) {
            array_push($response_arr, 'true', 'Contact form submitted successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed to submit form', '#');
        }
    } else {
        array_push($response_arr, 'false', 'All Fields Are Required', '#');
    }
    echo json_encode($response_arr);
}


function placeOrder($conn, $user_id, $cart) {
    $response_arr = array();

    if (empty($cart) || count($cart) == 0) {
        array_push($response_arr, 'false', 'Cart is empty', '#');
        return $response_arr;
    }

    $custom_order_id = generateId('card_orders', 'order_id', 'PMF');
    $order_date = date('Y-m-d H:i:s');

    foreach ($cart as $pro_array) {
        $product_id = $pro_array['product_id'];
        $sub_cat_id = $pro_array['sub_cat_id'];
        $category = $pro_array['category'];
        $quantity = $pro_array['quantity'];
        $amount_per_item = $pro_array['final_amount'];
        $product_price = $pro_array['product_price'];

        $fields = "`order_id`, `user_id`, `product_id`, `sub_cat_id`, `category`, `quantity`, `amount_per_item`, `product_price`, `order_date`";
        $values = "'$custom_order_id', '$user_id', '$product_id', '$sub_cat_id', '$category', '$quantity', '$amount_per_item', '$product_price', '$order_date'";

        $result = insert('card_orders', $fields, $values);
        if (!$result) {
            array_push($response_arr, 'false', 'Order insert failed', '#');
            return $response_arr;
        }
    }

    array_push($response_arr, 'true', 'Order placed successfully', 'order-success.php');
    return $response_arr;
}

// AJAX handler for checkout
if (isset($_POST['ajax_checkout'])) {
    session_start();
    require('connection.php');
    $user_id = $_SESSION['user_id'];
    $cart = $_SESSION['add_to_cart'];

    $response = placeOrder($conn, $user_id, $cart);
    echo json_encode($response);
}


// ajax.php (only the getCashfreeToken helper shown)
if (!function_exists('getCashfreeToken')) {
    function getCashfreeToken($client_id, $client_secret) {
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.cashfree.com/pg/services/token",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "x-client-id: $client_id",
                "x-client-secret: $client_secret"
            ],
            CURLOPT_POSTFIELDS => json_encode(["grant_type" => "client_credentials"]),
            CURLOPT_TIMEOUT => 20
        ]);
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            file_put_contents('cf_token_error.txt', date('c') . " Curl err: $err\nResp: $response\n", FILE_APPEND);
            return null;
        }
        $data = json_decode($response, true);
        return $data['data']['token'] ?? null;
    }
}


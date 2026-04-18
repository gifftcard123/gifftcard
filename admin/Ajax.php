<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require('login_auth_admin.php');
require('../connection.php');
require('../php_helper.php');

// --------------------------------- Delete Single For All Start---------------------

if (isset($_POST['delete_singal'])) {
    $variables = $_POST['variables'];

    $var_arr = explode(',', $variables);

    $table = $var_arr[0];
    $col_id = $var_arr[1];


    $status = delete_single($table, "col_id='$col_id'");
    $response_arr = array();
    if ($status) {
        array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }

    echo json_encode($response_arr);
}

// --------------------------------- Delete Single For All End---------------------

// --------------------------------- Select Navigation , category and sub-category start----------------- 
if (isset($_POST['selected_nav'])) {
    $select_nav = realEscape('selected_nav');

    $get_data =  fetch_data('product_category', '*', "nav_id='$select_nav'");
    $get_f = $get_data['data'];
    $get_r = $get_data['row'];
    $data_arr = array();
    $response_arr = array();

    if ($get_r != 0) {
        for ($i = 0; $i < $get_data['row']; $i++) {
            $data_arr[$i] = array($get_f[$i]['cat_name'], $get_f[$i]['cat_id']);
        }
        $response_arr['status'] = 'true';
        $response_arr['data'] = $data_arr;
    } else {
        $response_arr['status'] = 'false';
        $response_arr['data'] = $data_arr;
    }

    echo json_encode($response_arr);
}


if (isset($_POST['selected_category_FSC'])) {
    $select_category = realEscape('selected_category_FSC');
    $selected_nav_FSC = realEscape('selected_nav_FSC');


    $get_data =  fetch_data('sub_category', '*', "nav_id='$selected_nav_FSC' and  cat_id='$select_category'");
    $get_f = $get_data['data'];
    $get_r = $get_data['row'];
    $data_arr = array();
    $response_arr = array();



    if ($get_r != 0) {
        for ($i = 0; $i < $get_data['row']; $i++) {
            $data_arr[$i] = array($get_f[$i]['sub_cat_name'], $get_f[$i]['sub_cat_id']);
        }
        $response_arr['status'] = 'true';
        $response_arr['data'] = $data_arr;
    } else {
        $response_arr['status'] = 'false';
        $response_arr['data'] = $data_arr;
    }

    echo json_encode($response_arr);
}

if (isset($_POST['selected_sub_category'])) {
    $selected_sub_category = realEscape('selected_sub_category');
    $selected_pro_category = realEscape('selected_pro_category');
    $selected_pro_nav = realEscape('selected_pro_nav');

    $table_name = return_table_name($selected_pro_nav);

    $get_data =  fetch_data($table_name, '*', "category='$selected_pro_category' and  subcategory='$selected_sub_category'");
    $get_f = $get_data['data'];
    $get_r = $get_data['row'];
    $data_arr = array();
    $response_arr = array();



    if ($get_r != 0) {
        for ($i = 0; $i < $get_data['row']; $i++) {
            $data_arr[$i] = array($get_f[$i]['name'], $get_f[$i]['product_id']);
        }
        $response_arr['status'] = 'true';
        $response_arr['data'] = $data_arr;
    } else {
        $response_arr['status'] = 'false';
        $response_arr['data'] = $data_arr;
    }

    echo json_encode($response_arr);
}

// --------------------------------- Select Navigation , category and sub-category end----------------- 




// ------------------ Add Category Start-------------------



if (isset($_POST['add_new_category'])) {
    $navigation = realEscape('navigation');
    $cat_name = realEscape('cat_name');

    $cat_id = uid_generator();



    $response_arr = array();


    $cat_insert = "INSERT INTO `product_category`(`nav_id`,`cat_id`, `cat_name`) 
            VALUES ('$navigation','$cat_id','$cat_name')";

    if (get_num_row("product_category", "cat_name='$cat_name' and nav_id='$navigation'") == 0) {
        if (mysqli_query($conn, $cat_insert)) {

            array_push($response_arr, 'true', 'Category added successfully', 'pro_category.php');
        } else {
            array_push($response_arr, 'false', 'Failed to add category', '#');
        }
    } else {
        array_push($response_arr, 'false', "Category '$cat_name' is already present", '#');
    }


    echo json_encode($response_arr);
}

// ------------------ Add Category End-------------------


// ------------------ Add Sub- Category start-------------------


if (isset($_POST['add_new_sub_category'])) {

    $navigation = realEscape('navigation');
    $cat_id = realEscape('cat_id');
    $sub_cat_name = realEscape('sub_cat_name');


    $sub_cat_id = uid_generator();

    $check = get_num_row('sub_category', "sub_cat_name='$sub_cat_name' and cat_id='$cat_id'");

    $response_arr = array();


    if ($check == 0) {

        $insert = "INSERT INTO `sub_category`(`nav_id`,`cat_id`, `sub_cat_id`, `sub_cat_name`) 
        VALUES ('$navigation','$cat_id','$sub_cat_id','$sub_cat_name')";

        if (mysqli_query($conn, $insert)) {
            array_push($response_arr, 'true', "Sub-Category '$sub_cat_name' added successfully ", "#");
        } else {
            array_push($response_arr, 'false', "Failed to add sub-category $sub_cat_name ", "#");
        }
    } else {
        array_push($response_arr, 'false', "Sub-Category '$sub_cat_name' is already present ", "#");
    }

    echo json_encode($response_arr);
}


// ------------------ Add Sub- Category end-------------------



if (isset($_POST['isset_send_mail'])) {
    $card_no = realEscape($_POST['card_no']);
    $card_pin = realEscape($_POST['card_pin']);
    $expiry = realEscape($_POST['expiry']);
    $user_email = realEscape($_POST['user_email']);
    $user_name = realEscape($_POST['user_name']);
    $card_value = (int) realEscape($_POST['card_value']);
    $expiry = date("d-m-Y", strtotime($expiry));

    $body = "<html>
<html xmlns='http://www.w3d.org/1999/xhtml'>
<head>
    <meta http-equiv='Content-Type' content='text/html; charset=UTF-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1.0' />
    <title>Your Exclusive Gift Card</title>
    <style type='text/css'>
        /* Basic CSS Reset for Email Clients */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; }
        
        /* Mobile Specific Styles */
        @media only screen and (max-width: 600px) {
            .full-width { width: 100% !important; }
            .mobile-padding { padding: 0 20px !important; }
            .content-padding { padding: 40px 20px !important; }
            .text-center { text-align: center !important; }
            .hide-on-mobile { display: none !important; }
        }
    </style>
</head>
<body style='margin: 0; padding: 0; background-color: #F7F7F7; font-family: Roboto, sans-serif;'>

    <!-- Outer Table (Full width container for background color) -->
    <table border='0' cellpadding='0' cellspacing='0' width='100%' style='table-layout: fixed; background-color: #F7F7F7;'>
        <tr>
            <td align='center' style='padding: 20px 0;'>
                
                <!-- Content Container (Max width 600px, main template body) -->
                <table border='0' cellpadding='0' cellspacing='0' width='100%' class='full-width' style='max-width: 600px; background-color: #FFFFFF; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);'>

                    <!-- Header & Logo Section -->
                    <tr>
                        <td align='center' style='padding: 40px 30px 20px 30px;'>
                            
                        <img src='https://gifftcard.com/assets/images/Gifftcard.com.png' 
                                             alt='Gift Logo' 
                                             width='220' 
                                             style='max-width: 100%; height: auto; display: block;' />
                        </td>
                    </tr>

                    <!-- Introduction Text Section -->
                    <tr>
                        <td align='center' class='mobile-padding' style='padding: 0 40px 20px 40px;'>
                            <p style='font-size: 18px; line-height: 26px; color: #333333; margin: 0 0 10px 0; font-weight: 600;'>
                                You've received a special gift!
                            </p>
                            <p style='font-size: 16px; line-height: 24px; color: #555555; margin: 0;'>
                                Here are your exclusive gift card details.
                            </p>
                        </td>
                    </tr>

                    <!-- Gift Card Visual Section (Updated to two-column design) -->
                    <tr>
                        <td align='center' style='padding: 20px 40px;'>
                            <!-- Card Container with two-column layout -->
                            <table border='0' cellpadding='0' cellspacing='0' width='100%' style='border-radius: 12px; border: 1px solid #e0e0e0; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); background-color: #FFFFFF;'>
                                <tr>
                                    <!-- COLUMN 1: Gift Image (Left Side) - 40% Width -->
                                    <td align='center' width='40%' valign='top' style='padding: 20px 10px 20px 20px; border-right: 1px solid #EEEEEE;'>
                                        <!-- Placeholder image that resembles the uploaded gift boxes (Navy, Teal, Gold) -->
                                        <img src='https://gifftcard.com/assets/images/567463635535.jpg' 
                                             alt='Gift Icon' 
                                             width='220' 
                                             style='max-width: 100%; height: auto; display: block;' />
                                    </td>

                                    <td align='left' width='60%' valign='top' style='padding: 20px 20px 20px 10px;'>
                                       
                                        <p style='font-size: 14px; color: #1C3B68; margin: 0 0 5px 0; font-weight: bold; text-transform: uppercase; display:none;'>
                                            Gift Card Value
                                        </p>
                                        <h2 style='font-size: 38px; color: #18c407; margin: 0 0 12px 0; font-weight: bold;'>
                                            Rs.$card_value
                                        </h2>

                                        <p style='font-size: 14px !important; color: #1C3B68; margin: 0 0 5px 0 !important; font-weight: bold; text-transform: uppercase;'>
                                            Card Code
                                        </p>
                                        <p style='font-size: 18px; color: #6d6f71; margin: 0 0 12px 0; font-weight: bold; letter-spacing: 1px; font-family: 'Lucida Console', Monaco, monospace;'>
                                            $card_no
                                        </p>
                                        
                                        <p style='font-size: 14px !important; color: #1C3B68; margin: 0 0 5px 0 !important; font-weight: bold; text-transform: uppercase;'>
                                            Card PIN
                                        </p>
                                        <p style='font-size: 18px !important; color: #6d6f71; margin: 0 0 12px 0 !important; font-weight: bold; letter-spacing: 1px; font-family: 'Lucida Console', Monaco, monospace;'>
                                           $card_pin
                                        </p>

                                        <p style='font-size: 14px !important; color: #1C3B68; margin: 0 0 5px 0 !important; font-weight: bold; text-transform: uppercase;'>
                                            Expiry Date
                                        </p>
                                        <p style='font-size: 16px !important; color: #fb5a5a; margin: 0 !important; font-weight: bold;'>
                                            $expiry
                                        </p>

                                    </td>
                                </tr>
                            </table>
                            <!-- End Card Container -->
                        </td>
                    </tr>
                    
                    <!-- Call To Action Button Section -->
                    <tr>
                        <td align='center' style='padding: 20px 40px 30px 40px;'>
                            <table border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='#e6cf04' style='border-radius: 8px;'>
                                        <a href='https://gifftcard.com/' target='_blank' style='font-size: 18px; font-family: Arial, sans-serif; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 15px 30px; border: 1px solid #dfc902; display: inline-block; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;'>
                                            REDEEM NOW
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer Section -->
                    <tr>
                        <td align='center' style='padding: 20px 40px; text-align: center; font-family: Arial, sans-serif; font-size: 12px; line-height: 18px; color: #999999; border-top: 1px solid #EEEEEE;'>
                           
                            
                            <p style='margin: 5px 0 0 0;'>
                                &copy; 2025 Gifftcard. All Rights Reserved.
                            </p>
                        </td>
                    </tr>
                </table>
                <!-- End Content Container -->
            </td>
        </tr>
    </table>
    <!-- End Outer Table -->

    $body .= '
       
    </body>
    </html>
    ";

    // Send email
    $subject = "You've received a special gift!";
    $mail_otp_send = send_mail($user_email, $body, $subject);

    // Response
    $response_arr = [
        'status' => $mail_otp_send ? 'success' : 'error',
        'message' => $mail_otp_send ? 'Mail sent successfully!' : 'Failed to send mail.'
    ];

    echo json_encode($response_arr);
}



// --------------------------- Product Section Start ---------------------
// --------------------------- Product Section Start ---------------------
// --------------------------- Product Section Start ---------------------
// --------------------------- Product Section Start ---------------------
// --------------------------- Product Section Start ---------------------


// ------------------ Add Cake Start  ----- 
// ------------------ Add Cake Start  ----- 

if (isset($_POST['add_cake'])) {
    $pro_id = realEscape('pro_id');
    $category = realEscape('category');
    $sub_cat = realEscape('sub_cat');
    $des = realEscape('des');
    $new_short_des = htmlentities($des);
    $cake_name = realEscape('cake_name');
    $veg_or_non_veg = $_POST['veg_or_non_veg'];
    $price = $_POST['price'];
    $off = $_POST['off'];
    $searck_key = realEscape('keywords');
    $description = realEscape('description');

    $mainpic = $_FILES['mainpic']['name'];
    $mainpic_tmp = $_FILES['mainpic']['tmp_name'];

    $pic = $_FILES['pic']['name'];
    $pic_tmp = $_FILES['pic']['tmp_name'];


    if (isset($_POST['time_slot'])) {
        $time_slot = $_POST['time_slot'];
    } else {
        $time_slot = [];
    }

    $new_time_slots = json_encode($time_slot);

    if (isset($_POST['dl_date'])) {
        $dl_date = $_POST['dl_date'];
    } else {
        $dl_date = 0;
    }

    if (isset($_POST['cake_flavour'])) {
        $cake_flavour = json_encode($_POST['cake_flavour']);
    } else {
        $cake_flavour = json_encode([]);
    }



    // ---------------- directory ------------
    $dir = "../files/cakes/";


    //  --------------- price & discount array------------
    $price_arr = array();
    $dis_arr = array();

    // ------------------ Quantity array -----------
    $qt_arr = ['0.5', '1', '2', '3', '4', '5'];

    // ----------------- converting price array into json string --------------
    for ($i = 0; $i < count($price); $i++) {
        $price_arr[$qt_arr[$i]] = $price[$i];
    }

    $new_price = json_encode($price_arr);  // new price

    // ----------------- converting discount array into json string --------------

    for ($i = 0; $i < count($off); $i++) {
        $dis_arr[$qt_arr[$i]] = $off[$i];
    }

    $new_dis = json_encode($dis_arr);  // new price discount


    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    // ----------------- converting image name into json format --------------
    $new_img_name_arr = array();
    for ($i = 0; $i < count($pic); $i++) {
        $img_new_name = new_fileName($pic[$i]);
        array_push($new_img_name_arr, $img_new_name);
    }

    $new_other_img_json = json_encode($new_img_name_arr);

    //    ------------------------- Creating New name of main image ---------------

    $new_main_img  = new_fileName($mainpic);

    //    ----------------------- Converting description into htmlentities ----------------

    $new_description = htmlentities($description);

    $cake_uid = $pro_id;

    $insert = "INSERT INTO `cakes`( `product_id`, `category`, `subcategory`, `name`, `cake_type`,`flavour`, `price`, `discount`, `main_pic`,`other_pic`,`des`,`short_des`,`dl_date`,`dl_slot`)
    VALUES ('$cake_uid','$category','$sub_cat','$cake_name','$veg_or_non_veg','$cake_flavour','$new_price','$new_dis','$new_main_img','$new_other_img_json','$new_description','$new_short_des','$dl_date','$new_time_slots')";


    $insert_key = "INSERT INTO `search_keywords`(`table_name`, `product_id`, `search_keys`)
     VALUES ('cakes','$cake_uid','$key_json')";

    $response_arr = array();

    if (mysqli_query($conn, $insert)) {
        for ($i = 0; $i < count($pic); $i++) {
            $new_tmp = $pic_tmp[$i];
            move_uploaded_file($new_tmp, $dir . $new_img_name_arr[$i]);
        }

        move_uploaded_file($mainpic_tmp,  $dir . $new_main_img);

        mysqli_query($conn, $insert_key);

        array_push($response_arr, 'true', 'Product Added Successfully', 'cakes_category.php');
    } else {
        array_push($response_arr, 'false', 'Failed to add product');
    }

    echo json_encode($response_arr);
}

// ------------------ Add Cake end ----- 
// ------------------ Add Cake end ----- 



// ------------------ Add Chocolate Start ----- 
// ------------------ Add Chocolate Start ----- 

if (isset($_POST['add_Chocolate'])) {

    $pro_id = realEscape('pro_id');
    $category = realEscape('category');
    $sub_cat = realEscape('sub_cat');

    $Chocolate_name = realEscape('Chocolate_name');
    $des = realEscape('des');
    $new_short_des = htmlentities($des);

    $price = $_POST['price'];
    $off = $_POST['off'];
    $searck_key = realEscape('keywords');
    $description =  trim($_POST['description']);

    $mainpic = $_FILES['mainpic']['name'];
    $mainpic_tmp = $_FILES['mainpic']['tmp_name'];

    $pic = $_FILES['pic']['name'];
    $pic_tmp = $_FILES['pic']['tmp_name'];


    if (isset($_POST['time_slot'])) {
        $time_slot = $_POST['time_slot'];
    } else {
        $time_slot = [];
    }

    $new_time_slots = json_encode($time_slot);

    if (isset($_POST['dl_date'])) {
        $dl_date = $_POST['dl_date'];
    } else {
        $dl_date = 0;
    }


    // ---------------- directory ------------
    $dir = "../files/chocolate/";


    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    // ----------------- converting image name into json format --------------
    $new_img_name_arr = array();
    for ($i = 0; $i < count($pic); $i++) {
        $img_new_name = new_fileName($pic[$i]);
        array_push($new_img_name_arr, $img_new_name);
    }

    $new_other_img_json = json_encode($new_img_name_arr);

    //    ------------------------- Creating New name of main image ---------------

    $new_main_img  = new_fileName($mainpic);

    //    ----------------------- Converting description into htmlentities ----------------

    $new_description = htmlentities($description);



    $choco_uid = $pro_id;



    $insert = "INSERT INTO `chocolates`(`product_id`, `category`, `subcategory`, `name`, `price`, `discount`, `main_pic`, `other_pic`, `des`,`short_des`,`dl_date`,`dl_slot`) VALUES ('$choco_uid','$category','$sub_cat','$Chocolate_name','$price','$off','$new_main_img','$new_other_img_json','$new_description','$new_short_des','$dl_date','$new_time_slots')";


    $insert_key = "INSERT INTO `search_keywords`(`table_name`, `product_id`, `search_keys`)
     VALUES ('chocolates','$choco_uid','$key_json')";

    $response_arr = array();

    if (mysqli_query($conn, $insert)) {
        for ($i = 0; $i < count($pic); $i++) {
            $new_tmp = $pic_tmp[$i];
            move_uploaded_file($new_tmp, $dir . $new_img_name_arr[$i]);
        }

        move_uploaded_file($mainpic_tmp,  $dir . $new_main_img);

        mysqli_query($conn, $insert_key);

        array_push($response_arr, 'true', 'Product Added Successfully', 'chocolate_category.php');
    } else {
        array_push($response_arr, 'false', 'Failed to add product');
    }

    echo json_encode($response_arr);
}


// ------------------ Add Chocolate End ----- 
// ------------------ Add Chocolate End ----- 



// ------------------ Add GemStone Start ----- 
// ------------------ Add GemStone Start ----- 

if (isset($_POST['isset_add_product'])) {

    $pro_id = realEscape('pro_id');
    $category = realEscape('category');
    $sub_cat = realEscape('sub_cat');
    $name = realEscape('name');
    $des = realEscape('des');
    //$stock = realEscape('stock');
    //$price = $_POST['price'];
    $off = $_POST['off'];
    //$wholesale = $_POST['wholesale'];
    $searck_key = realEscape('keywords');
    $description =  trim($_POST['description']);

    /*$sell_with = array();
    foreach ($_POST['sell_with'] as $selected) {
        array_push($sell_with, $selected);
    }
    $all_sell_with_category = json_encode($sell_with);*/


    $mainpic = $_FILES['mainpic']['name'];
    $mainpic_tmp = $_FILES['mainpic']['tmp_name'];

    $pic = $_FILES['pic']['name'];
    $pic_tmp = $_FILES['pic']['tmp_name'];

    // ---------------- directory ------------
    $dir = "../files/card/";


    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    // ----------------- converting image name into json format --------------
    $new_img_name_arr = array();
    for ($i = 0; $i < count($pic); $i++) {
        $img_new_name = new_fileName($pic[$i]);
        array_push($new_img_name_arr, $img_new_name);
    }

    $new_other_img_json = json_encode($new_img_name_arr);

    //    ------------------------- Creating New name of main image ---------------

    $new_main_img  = new_fileName($mainpic);

    //    ----------------------- Converting description into htmlentities ----------------

    $new_description = htmlentities($description);
    $new_short_des = htmlentities($des);


    $uid = $pro_id;



    $insert = "INSERT INTO  `products`(`product_id`, `category`, `subcategory`, `name`, `discount`, `main_pic`, `other_pic`, `des`, `short_des`) VALUES ('$uid','$category','$sub_cat','$name','$off','$new_main_img','$new_other_img_json','$new_description','$new_short_des')";

    $insert_key = "INSERT INTO `search_keywords`(`table_name`, `product_id`, `search_keys`)
     VALUES ('products','$uid','$key_json')";

    $response_arr = array();

    if (mysqli_query($conn, $insert)) {
        for ($i = 0; $i < count($pic); $i++) {
            $new_tmp = $pic_tmp[$i];
            move_uploaded_file($new_tmp, $dir . $new_img_name_arr[$i]);
        }

        move_uploaded_file($mainpic_tmp,  $dir . $new_main_img);

        mysqli_query($conn, $insert_key);

        array_push($response_arr, 'true', 'Product Added Successfully', 'category.php');
    } else {
        array_push($response_arr, 'false', 'Failed to add product');
    }

    echo json_encode($response_arr);
}

// ------------------ Add Gemstone End --------- 
// ------------------ Add Gemstone End --------- 

// ------------------ Add Rudraksha Start ----- 
// ------------------ Add Rudraksha Start ----- 

if (isset($_POST['isset_add_rudraksha'])) {

    $pro_id = realEscape('pro_id');
    $category = realEscape('category');
    $sub_cat = realEscape('sub_cat');
    $name = realEscape('name');
    $des = realEscape('des');
    $stock = realEscape('stock');
    $price = $_POST['price'];
    $off = $_POST['off'];
    $searck_key = realEscape('keywords');
    $description =  trim($_POST['description']);



    $sell_with = array();
    foreach ($_POST['sell_with'] as $selected) {
        array_push($sell_with, $selected);
    }
    $all_sell_with_category = json_encode($sell_with);


    $mainpic = $_FILES['mainpic']['name'];
    $mainpic_tmp = $_FILES['mainpic']['tmp_name'];

    $pic = $_FILES['pic']['name'];
    $pic_tmp = $_FILES['pic']['tmp_name'];

    // ---------------- directory ------------
    $dir = "../files/rudraksha/";


    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    // ----------------- converting image name into json format --------------
    $new_img_name_arr = array();
    for ($i = 0; $i < count($pic); $i++) {
        $img_new_name = new_fileName($pic[$i]);
        array_push($new_img_name_arr, $img_new_name);
    }

    $new_other_img_json = json_encode($new_img_name_arr);

    //    ------------------------- Creating New name of main image ---------------

    $new_main_img  = new_fileName($mainpic);

    //    ----------------------- Converting description into htmlentities ----------------

    $new_description = htmlentities($description);
    $new_short_des = htmlentities($des);


    $uid = $pro_id;



    $insert = "INSERT INTO  `rudraksha`(`product_id`, `category`, `subcategory`, `name`, `price`, `discount`, `main_pic`, `other_pic`, `des`, `short_des`,`sell_with`,`stock`) VALUES ('$uid','$category','$sub_cat','$name','$price','$off','$new_main_img','$new_other_img_json','$new_description','$new_short_des','$all_sell_with_category','$stock')";

    $insert_key = "INSERT INTO `search_keywords`(`table_name`, `product_id`, `search_keys`)
     VALUES ('rudraksha','$uid','$key_json')";

    $response_arr = array();

    if (mysqli_query($conn, $insert)) {
        for ($i = 0; $i < count($pic); $i++) {
            $new_tmp = $pic_tmp[$i];
            move_uploaded_file($new_tmp, $dir . $new_img_name_arr[$i]);
        }

        move_uploaded_file($mainpic_tmp,  $dir . $new_main_img);

        mysqli_query($conn, $insert_key);

        array_push($response_arr, 'true', 'Product Added Successfully', 'rudraksha_category.php');
    } else {
        array_push($response_arr, 'false', 'Failed to add product');
    }

    echo json_encode($response_arr);
}

// ------------------ Add Rudraksha End --------- 
// ------------------ Add Rudraksha End --------- 
// ------------------ Add Yantra & Mala Start ----- 
// ------------------ Add Yantra & Mala Start ----- 

if (isset($_POST['isset_yantra_mala'])) {

    $pro_id = realEscape('pro_id');
    $category = realEscape('category');
    $sub_cat = realEscape('sub_cat');
    $name = realEscape('name');
    $des = realEscape('des');
    $stock = realEscape('stock');
    $price = $_POST['price'];
    $off = $_POST['off'];
    $searck_key = realEscape('keywords');
    $description =  trim($_POST['description']);



    $mainpic = $_FILES['mainpic']['name'];
    $mainpic_tmp = $_FILES['mainpic']['tmp_name'];

    $pic = $_FILES['pic']['name'];
    $pic_tmp = $_FILES['pic']['tmp_name'];

    // ---------------- directory ------------
    $dir = "../files/yantra_mala/";


    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    // ----------------- converting image name into json format --------------
    $new_img_name_arr = array();
    for ($i = 0; $i < count($pic); $i++) {
        $img_new_name = new_fileName($pic[$i]);
        array_push($new_img_name_arr, $img_new_name);
    }

    $new_other_img_json = json_encode($new_img_name_arr);

    //    ------------------------- Creating New name of main image ---------------

    $new_main_img  = new_fileName($mainpic);

    //    ----------------------- Converting description into htmlentities ----------------

    $new_description = htmlentities($description);
    $new_short_des = htmlentities($des);


    $uid = $pro_id;



    $insert = "INSERT INTO  `yantra_mala`(`product_id`, `category`, `subcategory`, `name`, `price`, `discount`, `main_pic`, `other_pic`, `des`, `short_des`,`stock`) VALUES ('$uid','$category','$sub_cat','$name','$price','$off','$new_main_img','$new_other_img_json','$new_description','$new_short_des','$stock')";

    $insert_key = "INSERT INTO `search_keywords`(`table_name`, `product_id`, `search_keys`)
     VALUES ('yantra_mala','$uid','$key_json')";

    $response_arr = array();

    if (mysqli_query($conn, $insert)) {
        for ($i = 0; $i < count($pic); $i++) {
            $new_tmp = $pic_tmp[$i];
            move_uploaded_file($new_tmp, $dir . $new_img_name_arr[$i]);
        }

        move_uploaded_file($mainpic_tmp,  $dir . $new_main_img);

        mysqli_query($conn, $insert_key);

        array_push($response_arr, 'true', 'Product Added Successfully', 'yantra_mala_category.php');
    } else {
        array_push($response_arr, 'false', 'Failed to add product');
    }

    echo json_encode($response_arr);
}

// ------------------ Add Yantra & Mala End --------- 
// ------------------ Add Yantra & Mala End --------- 






// ------------------ Add Jewellery Start ----- 
// ------------------ Add Jewellery Start ----- 

if (isset($_POST['isset_add_jewellery'])) {

    $pro_id = realEscape('pro_id');
    $category = realEscape('category');
    $sub_cat = realEscape('sub_cat');
    $name = realEscape('name');
    $stock = realEscape('stock');
    $des = realEscape('des');
    $price = $_POST['price'];
    $off = $_POST['off'];
    $searck_key = realEscape('keywords');
    $description =  trim($_POST['description']);



    $mainpic = $_FILES['mainpic']['name'];
    $mainpic_tmp = $_FILES['mainpic']['tmp_name'];

    $pic = $_FILES['pic']['name'];
    $pic_tmp = $_FILES['pic']['tmp_name'];

    // ---------------- directory ------------
    $dir = "../files/jewellery/";


    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    // ----------------- converting image name into json format --------------
    $new_img_name_arr = array();
    for ($i = 0; $i < count($pic); $i++) {
        $img_new_name = new_fileName($pic[$i]);
        array_push($new_img_name_arr, $img_new_name);
    }

    $new_other_img_json = json_encode($new_img_name_arr);

    //    ------------------------- Creating New name of main image ---------------

    $new_main_img  = new_fileName($mainpic);

    //    ----------------------- Converting description into htmlentities ----------------

    $new_description = htmlentities($description);
    $new_short_des = htmlentities($des);


    $uid = $pro_id;



    $insert = "INSERT INTO  `jewellery`(`product_id`, `category`, `subcategory`, `name`, `price`, `discount`, `main_pic`, `other_pic`, `des`, `short_des`,`stock`) VALUES ('$uid','$category','$sub_cat','$name','$price','$off','$new_main_img','$new_other_img_json','$new_description','$new_short_des','$stock')";

    $insert_key = "INSERT INTO `search_keywords`(`table_name`, `product_id`, `search_keys`)
     VALUES ('yantra_mala','$uid','$key_json')";

    $response_arr = array();

    if (mysqli_query($conn, $insert)) {
        for ($i = 0; $i < count($pic); $i++) {
            $new_tmp = $pic_tmp[$i];
            move_uploaded_file($new_tmp, $dir . $new_img_name_arr[$i]);
        }

        move_uploaded_file($mainpic_tmp,  $dir . $new_main_img);

        mysqli_query($conn, $insert_key);

        array_push($response_arr, 'true', 'Product Added Successfully', 'jewellery_category.php');
    } else {
        array_push($response_arr, 'false', 'Failed to add product');
    }

    echo json_encode($response_arr);
}

// ------------------ Add Jewellery End --------- 
// ------------------ Add Jewellery End --------- 

// <!-- ========== Start Add Ring Metal Code ========== -->
if (isset($_POST['isset_add_ring_metal_type'])) {
    $pro_id = realEscape('product_id');
    $sell_with_category = realEscape('sell_with_category');
    $metal_name = realEscape('metal_name');

    $get_data =  fetch_data('metal_type', '*', "metal_name='$metal_name' and  product_id='$pro_id' and sell_with_category = '$sell_with_category'");
    $get_f = $get_data['data'];
    $get_r = $get_data['row'];

    $insert = "INSERT INTO `metal_type`( `product_id`, `sell_with_category`, `metal_name`) VALUES ('$pro_id','$sell_with_category','$metal_name')";


    $response_arr = array();
    $url =  $_SERVER["HTTP_REFERER"];


    if ($get_r == 0) {
        if (mysqli_query($conn, $insert)) {
            array_push($response_arr, 'true', 'Product Metal type Added Successfully', $url);
        } else {
            array_push($response_arr, 'false', 'Failed To Upload Data');
        }
    } else {
        array_push($response_arr, 'false', 'Metal Name is Already Exist For This Product');
    }

    echo json_encode($response_arr);
}
// <!-- ========== End Add Ring Metal Code ========== -->


// <!-- ========== Start Add Rind Code Section ========== -->
if (isset($_POST['isset_add_ring'])) {

    $product_id = realEscape('product_id');
    $category_id = realEscape('category');
    $sub_cat_id = realEscape('sub_cat');
    $metal_type = realEscape('metal_type');
    $price = realEscape('price');



    $get_sub_cat_data = fetch_data('sub_category', '*', "sub_cat_id='$sub_cat_id'");
    $get_sub_cat_f = $get_sub_cat_data['data'];
    $nav_id = $get_sub_cat_f[0]['nav_id'];
    $table = return_table_name($nav_id);

    $ringpic = $_FILES['ringpic']['name'];
    $ringpic_tmp = $_FILES['ringpic']['tmp_name'];

    $dir = "../files/" . $table . "/" . "ring/";

    $ring_id = uid_generator();

    $new_ring_img  = new_fileName($ringpic);

    $insert = "INSERT INTO `ring`(`category_id`, `sub_cat_id`, `product_id`, `ring_id`, `ring_image`, `price`, `metal_type`) VALUES ('$category_id','$sub_cat_id','$product_id','$ring_id','$new_ring_img','$price','$metal_type')";

    $response_arr = array();
    if (mysqli_query($conn, $insert)) {
        $url = 'rings.php?nav_id=' . $nav_id . '&pro_id=' . $product_id;
        move_uploaded_file($ringpic_tmp,  $dir . $new_ring_img);
        array_push($response_arr, 'true', 'Data Inserted Successfully', $url);
    } else {
        array_push($response_arr, 'false', 'Failed To Upload Data');
    }

    echo json_encode($response_arr);
}
// <!-- ========== End Add Rind Code Section ========== -->

// <!-- ========== Start Delete Ring Code Section ========== -->
if (isset($_POST['my_ring_delete'])) {
    $variables = $_POST['variables'];

    $data =  json_decode($variables, true);

    $col_id = $data[0]['col_id'];
    $nav_id = $data[0]['nav_id'];

    $table = return_table_name($nav_id);

    $check_row = get_num_row('ring', "col_id='$col_id'");

    if ($check_row != 0) {

        $get_data = fetch_data('ring', '*', "col_id='$col_id'");
        $get_f = $get_data['data'];
        $get_cake_id = $get_f[0]['product_id'];
        $file_path = '../files/' . $table . '/' . 'ring/';
        delete_single_img('ring', "col_id='$col_id'", 'ring_image', $file_path);


        $delete = "DELETE FROM `ring` WHERE col_id = '$col_id'";
        $response_arr = array();
        if (mysqli_query($conn, $delete)) {
            array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed To Delete Data', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }


    echo json_encode($response_arr);
}

// <!-- ========== End Delete Ring Code Section ========== -->




// <!-- ========== Start Add Pendant Code  Section ========== -->

// <!-- ========== Start Add Pendant Metal Code ========== -->
if (isset($_POST['isset_add_pendant_metal_type'])) {
    $pro_id = realEscape('product_id');
    $sell_with_category = realEscape('sell_with_category');
    $metal_name = realEscape('metal_name');

    $get_data =  fetch_data('metal_type', '*', "metal_name='$metal_name' and  product_id='$pro_id' and sell_with_category='$sell_with_category'");
    $get_f = $get_data['data'];
    $get_r = $get_data['row'];

    $insert = "INSERT INTO `metal_type`( `product_id`, `sell_with_category`, `metal_name`) VALUES ('$pro_id','$sell_with_category','$metal_name')";


    $response_arr = array();
    $url =  $_SERVER["HTTP_REFERER"];

    if ($get_r == 0) {
        if (mysqli_query($conn, $insert)) {
            array_push($response_arr, 'true', 'Product Metal type Added Successfully', $url);
        } else {
            array_push($response_arr, 'false', 'Failed To Upload Data');
        }
    } else {
        array_push($response_arr, 'false', 'Metal Name is Already Exist For This Product');
    }

    echo json_encode($response_arr);
}
// <!-- ========== End Add Pendant Metal Code ========== -->


// <!-- ========== Start Add Pendant Code Section ========== -->
if (isset($_POST['isset_add_pendant'])) {

    $product_id = realEscape('product_id');
    $category_id = realEscape('category');
    $sub_cat_id = realEscape('sub_cat');
    $metal_type = realEscape('metal_type');
    $price = realEscape('price');




    $get_sub_cat_data = fetch_data('sub_category', '*', "sub_cat_id='$sub_cat_id'");
    $get_sub_cat_f = $get_sub_cat_data['data'];
    $nav_id = $get_sub_cat_f[0]['nav_id'];
    $table = return_table_name($nav_id);


    $ringpic = $_FILES['ringpic']['name'];
    $ringpic_tmp = $_FILES['ringpic']['tmp_name'];

    $dir = "../files/" . $table . "/" . "pendant/";

    $ring_id = uid_generator();

    $new_ring_img  = new_fileName($ringpic);

    $insert = "INSERT INTO `pendant`(`category_id`, `sub_cat_id`, `product_id`, `pendant_id`, `pendant_image`, `price`, `metal_type`) VALUES ('$category_id','$sub_cat_id','$product_id','$ring_id','$new_ring_img','$price','$metal_type')";

    $response_arr = array();
    if (mysqli_query($conn, $insert)) {
        $url = 'pendant.php?nav_id=' . $nav_id . '&pro_id=' . $product_id;
        move_uploaded_file($ringpic_tmp,  $dir . $new_ring_img);
        array_push($response_arr, 'true', 'Data Inserted Successfully', $url);
    } else {
        array_push($response_arr, 'false', 'Failed To Upload Data');
    }

    echo json_encode($response_arr);
}
// <!-- ========== End Add Pendant Code Section ========== -->

// <!-- ========== Start Delete Pendant Code Section ========== -->
if (isset($_POST['my_pendant_delete'])) {
    $variables = $_POST['variables'];

    $data =  json_decode($variables, true);

    $col_id = $data[0]['col_id'];
    $nav_id = $data[0]['nav_id'];

    $table = return_table_name($nav_id);

    $check_row = get_num_row('pendant', "col_id='$col_id'");

    if ($check_row != 0) {

        $get_data = fetch_data('pendant', '*', "col_id='$col_id'");
        $get_f = $get_data['data'];
        $get_cake_id = $get_f[0]['product_id'];
        $file_path = '../files/' . $table . '/' . 'pendant/';

        delete_single_img('pendant', "col_id='$col_id'", 'pendant_image', $file_path);


        $delete = "DELETE FROM `pendant` WHERE col_id = '$col_id'";
        $response_arr = array();
        if (mysqli_query($conn, $delete)) {
            array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed To Delete Data', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }


    echo json_encode($response_arr);
}

// <!-- ========== End Delete Pendant Code Section ========== -->

// <!-- ========== End Add Pendant Code  Section ========== -->




// <!-- ========== Start Add bracelet Code  Section ========== -->

// <!-- ========== Start Add bracelet Metal Code ========== -->
if (isset($_POST['isset_add_bracelet_metal_type'])) {
    $pro_id = realEscape('product_id');
    $sell_with_category = realEscape('sell_with_category');
    $metal_name = realEscape('metal_name');

    $get_data =  fetch_data('metal_type', '*', "metal_name='$metal_name' and  product_id='$pro_id' and sell_with_category='$sell_with_category'");
    $get_f = $get_data['data'];
    $get_r = $get_data['row'];

    $insert = "INSERT INTO `metal_type`( `product_id`, `sell_with_category`, `metal_name`) VALUES ('$pro_id','$sell_with_category','$metal_name')";


    $response_arr = array();
    $url =  $_SERVER["HTTP_REFERER"];

    if ($get_r == 0) {
        if (mysqli_query($conn, $insert)) {
            array_push($response_arr, 'true', 'Product Metal type Added Successfully', $url);
        } else {
            array_push($response_arr, 'false', 'Failed To Upload Data');
        }
    } else {
        array_push($response_arr, 'false', 'Metal Name is Already Exist For This Product');
    }

    echo json_encode($response_arr);
}
// <!-- ========== End Add bracelet Metal Code ========== -->


// <!-- ========== Start Add bracelet Code Section ========== -->
if (isset($_POST['isset_add_bracelet'])) {

    $product_id = realEscape('product_id');
    $category_id = realEscape('category');
    $sub_cat_id = realEscape('sub_cat');
    $metal_type = realEscape('metal_type');
    $price = realEscape('price');


    $get_sub_cat_data = fetch_data('sub_category', '*', "sub_cat_id='$sub_cat_id'");
    $get_sub_cat_f = $get_sub_cat_data['data'];
    $nav_id = $get_sub_cat_f[0]['nav_id'];
    $table = return_table_name($nav_id);


    $ringpic = $_FILES['ringpic']['name'];
    $ringpic_tmp = $_FILES['ringpic']['tmp_name'];

    $dir = "../files/" . $table . "/" . "bracelet/";

    $ring_id = uid_generator();

    $new_ring_img  = new_fileName($ringpic);

    $insert = "INSERT INTO `bracelet`(`category_id`, `sub_cat_id`, `product_id`, `bracelet_id`, `bracelet_image`, `price`, `metal_type`) VALUES ('$category_id','$sub_cat_id','$product_id','$ring_id','$new_ring_img','$price','$metal_type')";

    $response_arr = array();
    if (mysqli_query($conn, $insert)) {
        $url = 'bracelet.php?nav_id=' . $nav_id . '&pro_id=' . $product_id;
        move_uploaded_file($ringpic_tmp,  $dir . $new_ring_img);
        array_push($response_arr, 'true', 'Data Inserted Successfully', $url);
    } else {
        array_push($response_arr, 'false', 'Failed To Upload Data');
    }

    echo json_encode($response_arr);
}
// <!-- ========== End Add bracelet Code Section ========== -->

// <!-- ========== Start Delete bracelet Code Section ========== -->
if (isset($_POST['my_bracelet_delete'])) {
    $variables = $_POST['variables'];

    $data =  json_decode($variables, true);

    $col_id = $data[0]['col_id'];
    $nav_id = $data[0]['nav_id'];
    $table = return_table_name($nav_id);

    $check_row = get_num_row('bracelet', "col_id='$col_id'");

    if ($check_row != 0) {

        $get_data = fetch_data('bracelet', '*', "col_id='$col_id'");
        $get_f = $get_data['data'];
        $get_cake_id = $get_f[0]['product_id'];
        $file_path = '../files/' . $table . '/' . 'bracelet/';

        delete_single_img('bracelet', "col_id='$col_id'", 'bracelet_image', $file_path);


        $delete = "DELETE FROM `bracelet` WHERE col_id = '$col_id'";
        $response_arr = array();
        if (mysqli_query($conn, $delete)) {
            array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed To Delete Data', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }


    echo json_encode($response_arr);
}

// <!-- ========== End Delete bracelet Code Section ========== -->

// <!-- ========== End Add bracelet Code  Section ========== -->


// <!-- ========== Start Size System Section ========== -->

if (isset($_POST['add_new_size_system'])) {
    $size_system_id = uid_generator();
    $size_system_name = realEscape('size_system_name');





    $response_arr = array();


    $cat_insert = "INSERT INTO `size_system`(`size_system_id`, `size_system_name`) 
            VALUES ('$size_system_id','$size_system_name')";

    if (get_num_row("size_system", "size_system_name='$size_system_name'") == 0) {
        if (mysqli_query($conn, $cat_insert)) {
            array_push($response_arr, 'true', 'Size System added successfully', 'add_size_system.php');
        } else {
            array_push($response_arr, 'false', 'Failed to add category', '#');
        }
    } else {
        array_push($response_arr, 'false', "Category '$size_system_name' is already present", '#');
    }


    echo json_encode($response_arr);
}
// <!-- ========== End Size System Section ========== -->

// <!-- ========== Start Size Code Section ========== -->
if (isset($_POST['add_new_sizes'])) {
    $size_system_id = realEscape('size_system');
    $size = realEscape('size');

    $response_arr = array();

    $size_insert = "INSERT INTO `sizes`(`size_system_id`, `sizes`) VALUES ('$size_system_id','$size')";

    if (get_num_row('sizes', "size_system_id='$size_system_id' and sizes='$size'") == 0) {
        if (mysqli_query($conn, $size_insert)) {
            array_push($response_arr, 'true', "Size Saved Successfully", 'add_sizes.php');
        } else {
            array_push($response_arr, 'false', 'Failed to Add Size', '#');
        }
    } else {
        array_push($response_arr, 'false', "Size `$size` is already present", '#');
    }

    echo json_encode($response_arr);
}
// <!-- ========== End Size Code Section ========== -->



// ------------------ Add plant Start ----- 
// ------------------ Add plant Start ----- 

if (isset($_POST['add_plants'])) {
    $pro_id = realEscape('pro_id');

    $category = realEscape('category');
    $sub_cat = realEscape('sub_cat');

    $plant_name = realEscape('plant_name');
    $des = realEscape('des');
    $new_short_des = htmlentities($des);
    $price = $_POST['price'];
    $off = $_POST['off'];
    $searck_key = realEscape('keywords');
    $description =  trim($_POST['description']);

    $mainpic = $_FILES['mainpic']['name'];
    $mainpic_tmp = $_FILES['mainpic']['tmp_name'];

    $pic = $_FILES['pic']['name'];
    $pic_tmp = $_FILES['pic']['tmp_name'];

    if (isset($_POST['time_slot'])) {
        $time_slot = $_POST['time_slot'];
    } else {
        $time_slot = [];
    }

    $new_time_slots = json_encode($time_slot);

    if (isset($_POST['dl_date'])) {
        $dl_date = $_POST['dl_date'];
    } else {
        $dl_date = 0;
    }


    // ---------------- directory ------------
    $dir = "../files/plants/";


    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    // ----------------- converting image name into json format --------------
    $new_img_name_arr = array();
    for ($i = 0; $i < count($pic); $i++) {
        $img_new_name = new_fileName($pic[$i]);
        array_push($new_img_name_arr, $img_new_name);
    }

    $new_other_img_json = json_encode($new_img_name_arr);

    //    ------------------------- Creating New name of main image ---------------

    $new_main_img  = new_fileName($mainpic);

    //    ----------------------- Converting description into htmlentities ----------------

    $new_description = htmlentities($description);



    $plant_uid = $pro_id;



    $insert = "INSERT INTO `plants`(`product_id`, `category`, `subcategory`, `name`, `price`, `discount`, `main_pic`, `other_pic`, `des`,`short_des`,`dl_date`,`dl_slot`) VALUES ('$plant_uid','$category','$sub_cat','$plant_name','$price','$off','$new_main_img','$new_other_img_json','$new_description','$new_short_des','$dl_date','$new_time_slots')";


    $insert_key = "INSERT INTO `search_keywords`(`table_name`, `product_id`, `search_keys`)
     VALUES ('plants','$plant_uid','$key_json')";

    $response_arr = array();

    if (mysqli_query($conn, $insert)) {
        for ($i = 0; $i < count($pic); $i++) {
            $new_tmp = $pic_tmp[$i];
            move_uploaded_file($new_tmp, $dir . $new_img_name_arr[$i]);
        }

        move_uploaded_file($mainpic_tmp,  $dir . $new_main_img);

        mysqli_query($conn, $insert_key);

        array_push($response_arr, 'true', 'Product Added Successfully', 'plants_category.php');
    } else {
        array_push($response_arr, 'false', 'Failed to add product');
    }

    echo json_encode($response_arr);
}



// ------------------ Add plant End --------- 
// ------------------ Add plant End --------- 


// // ------------------ Add Anniversary Start ----- 
// // ------------------ Add Anniversary Start ----- 

// if (isset($_POST['isset_add_'])) {

//     $pro_id = realEscape('pro_id');
//     $category = realEscape('category');
//     $sub_cat = realEscape('sub_cat');

//     $name = realEscape('name');

//     $des = realEscape('des');
//     $new_short_des = htmlentities($des);


//     $price = $_POST['price'];
//     $off = $_POST['off'];
//     $searck_key = realEscape('keywords');
//     $description =  trim($_POST['description']);

//     $mainpic = $_FILES['mainpic']['name'];
//     $mainpic_tmp = $_FILES['mainpic']['tmp_name'];

//     $pic = $_FILES['pic']['name'];
//     $pic_tmp = $_FILES['pic']['tmp_name'];

//     if (isset($_POST['time_slot'])) {
//         $time_slot = $_POST['time_slot'];
//     } else {
//         $time_slot = [];
//     }

//     $new_time_slots = json_encode($time_slot);

//     if (isset($_POST['dl_date'])) {
//         $dl_date = $_POST['dl_date'];
//     } else {
//         $dl_date = 0;
//     }




//     // ---------------- directory ------------
//     $dir = "../files/anniversary/";


//     // ----------------- converting keywords into array and then json format --------------

//     $new_search_key = str_replace("'", "*", $searck_key);

//     $key_arr = explode('/', $new_search_key);
//     $key_json = json_encode($key_arr);


//     // ----------------- converting image name into json format --------------
//     $new_img_name_arr = array();
//     for ($i = 0; $i < count($pic); $i++) {
//         $img_new_name = new_fileName($pic[$i]);
//         array_push($new_img_name_arr, $img_new_name);
//     }

//     $new_other_img_json = json_encode($new_img_name_arr);

//     //    ------------------------- Creating New name of main image ---------------

//     $new_main_img  = new_fileName($mainpic);

//     //    ----------------------- Converting description into htmlentities ----------------

//     $new_description = htmlentities($description);



//     $uid = $pro_id;


//     $insert = "INSERT INTO `anniversary`(`product_id`, `category`, `subcategory`, `name`, `price`, `discount`, `main_pic`, `other_pic`, `des`,`short_des`,`dl_date`,`dl_slot`) VALUES ('$uid','$category','$sub_cat','$name','$price','$off','$new_main_img','$new_other_img_json','$new_description','$new_short_des','$dl_date','$new_time_slots')";


//     $insert_key = "INSERT INTO `search_keywords`(`table_name`, `product_id`, `search_keys`)
//      VALUES ('anniversary','$uid','$key_json')";

//     $response_arr = array();

//     if (mysqli_query($conn, $insert)) {
//         for ($i = 0; $i < count($pic); $i++) {
//             $new_tmp = $pic_tmp[$i];
//             move_uploaded_file($new_tmp, $dir . $new_img_name_arr[$i]);
//         }

//         move_uploaded_file($mainpic_tmp,  $dir . $new_main_img);

//         mysqli_query($conn, $insert_key);

//         array_push($response_arr, 'true', 'Product Added Successfully', 'anniversary_category.php');
//     } else {
//         array_push($response_arr, 'false', 'Failed to add product');
//     }

//     echo json_encode($response_arr);
// }

// //------------------ Add Anniversay End --------- 
// //------------------ Add Anniversay End --------- 




// ------------------ Add Birthday Start ----- 
// ------------------ Add Birthday Start ----- 

if (isset($_POST['isset_add_birthday'])) {

    $pro_id = realEscape('pro_id');
    $category = realEscape('category');
    $sub_cat = realEscape('sub_cat');

    $name = realEscape('name');
    $des = realEscape('des');
    $new_short_des = htmlentities($des);


    $price = $_POST['price'];
    $off = $_POST['off'];
    $searck_key = realEscape('keywords');
    $description =  trim($_POST['description']);

    $mainpic = $_FILES['mainpic']['name'];
    $mainpic_tmp = $_FILES['mainpic']['tmp_name'];

    $pic = $_FILES['pic']['name'];
    $pic_tmp = $_FILES['pic']['tmp_name'];


    if (isset($_POST['time_slot'])) {
        $time_slot = $_POST['time_slot'];
    } else {
        $time_slot = [];
    }

    $new_time_slots = json_encode($time_slot);

    if (isset($_POST['dl_date'])) {
        $dl_date = $_POST['dl_date'];
    } else {
        $dl_date = 0;
    }

    // ---------------- directory ------------
    $dir = "../files/birthday/";


    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    // ----------------- converting image name into json format --------------
    $new_img_name_arr = array();
    for ($i = 0; $i < count($pic); $i++) {
        $img_new_name = new_fileName($pic[$i]);
        array_push($new_img_name_arr, $img_new_name);
    }

    $new_other_img_json = json_encode($new_img_name_arr);

    //    ------------------------- Creating New name of main image ---------------

    $new_main_img  = new_fileName($mainpic);

    //    ----------------------- Converting description into htmlentities ----------------

    $new_description = htmlentities($description);



    $uid = $pro_id;



    $insert = "INSERT INTO `birthday`(`product_id`, `category`, `subcategory`, `name`, `price`, `discount`, `main_pic`, `other_pic`, `des`,`short_des`,`dl_date`,`dl_slot`) VALUES ('$uid','$category','$sub_cat','$name','$price','$off','$new_main_img','$new_other_img_json','$new_description','$new_short_des','$dl_date','$new_time_slots')";


    $insert_key = "INSERT INTO `search_keywords`(`table_name`, `product_id`, `search_keys`)
     VALUES ('birthday','$uid','$key_json')";

    $response_arr = array();

    if (mysqli_query($conn, $insert)) {
        for ($i = 0; $i < count($pic); $i++) {
            $new_tmp = $pic_tmp[$i];
            move_uploaded_file($new_tmp, $dir . $new_img_name_arr[$i]);
        }

        move_uploaded_file($mainpic_tmp,  $dir . $new_main_img);

        mysqli_query($conn, $insert_key);

        array_push($response_arr, 'true', 'Product Added Successfully', 'birthday_category.php');
    } else {
        array_push($response_arr, 'false', 'Failed to add product');
    }

    echo json_encode($response_arr);
}

//------------------ Add Birthday End --------- 
//------------------ Add Birthday End --------- 



// ------------------ Add Choco Hamper Start ----- 
// ------------------ Add Choco Hamper Start ----- 

if (isset($_POST['isset_add_choco_hamper'])) {
    $pro_id = realEscape('pro_id');
    $category = realEscape('category');
    $sub_cat = realEscape('sub_cat');

    $name = realEscape('name');
    $des = realEscape('des');
    $new_short_des = htmlentities($des);


    $price = $_POST['price'];
    $off = $_POST['off'];
    $searck_key = realEscape('keywords');
    $description =  trim($_POST['description']);

    $mainpic = $_FILES['mainpic']['name'];
    $mainpic_tmp = $_FILES['mainpic']['tmp_name'];

    $pic = $_FILES['pic']['name'];
    $pic_tmp = $_FILES['pic']['tmp_name'];

    if (isset($_POST['time_slot'])) {
        $time_slot = $_POST['time_slot'];
    } else {
        $time_slot = [];
    }

    $new_time_slots = json_encode($time_slot);

    if (isset($_POST['dl_date'])) {
        $dl_date = $_POST['dl_date'];
    } else {
        $dl_date = 0;
    }


    // ---------------- directory ------------
    $dir = "../files/choco_hamper/";


    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    // ----------------- converting image name into json format --------------
    $new_img_name_arr = array();
    for ($i = 0; $i < count($pic); $i++) {
        $img_new_name = new_fileName($pic[$i]);
        array_push($new_img_name_arr, $img_new_name);
    }

    $new_other_img_json = json_encode($new_img_name_arr);

    //    ------------------------- Creating New name of main image ---------------

    $new_main_img  = new_fileName($mainpic);

    //    ----------------------- Converting description into htmlentities ----------------

    $new_description = htmlentities($description);



    $uid = $pro_id;


    $insert = "INSERT INTO `choco_hamper`(`product_id`, `category`, `subcategory`, `name`, `price`, `discount`, `main_pic`, `other_pic`, `des`,`short_des`,`dl_date`,`dl_slot`) VALUES ('$uid','$category','$sub_cat','$name','$price','$off','$new_main_img','$new_other_img_json','$new_description','$new_short_des','$dl_date','$new_time_slots')";


    $insert_key = "INSERT INTO `search_keywords`(`table_name`, `product_id`, `search_keys`)
     VALUES ('choco_hamper','$uid','$key_json')";

    $response_arr = array();

    if (mysqli_query($conn, $insert)) {
        for ($i = 0; $i < count($pic); $i++) {
            $new_tmp = $pic_tmp[$i];
            move_uploaded_file($new_tmp, $dir . $new_img_name_arr[$i]);
        }

        move_uploaded_file($mainpic_tmp,  $dir . $new_main_img);

        mysqli_query($conn, $insert_key);

        array_push($response_arr, 'true', 'Product Added Successfully', 'choco_hamper_category.php');
    } else {
        array_push($response_arr, 'false', 'Failed to add product');
    }

    echo json_encode($response_arr);
}

//------------------ Add Choco Hamper End --------- 
//------------------ Add Choco Hamper End --------- 


// ------------------ Add Occassions Start ----- 
// ------------------ Add Occassions Start ----- 

if (isset($_POST['isset_add_occasions'])) {
    $pro_id = realEscape('pro_id');
    $category = realEscape('category');
    $sub_cat = realEscape('sub_cat');

    $name = realEscape('name');
    $des = realEscape('des');
    $new_short_des = htmlentities($des);

    $price = $_POST['price'];
    $off = $_POST['off'];
    $searck_key = realEscape('keywords');
    $description =  trim($_POST['description']);

    $mainpic = $_FILES['mainpic']['name'];
    $mainpic_tmp = $_FILES['mainpic']['tmp_name'];

    $pic = $_FILES['pic']['name'];
    $pic_tmp = $_FILES['pic']['tmp_name'];


    if (isset($_POST['time_slot'])) {
        $time_slot = $_POST['time_slot'];
    } else {
        $time_slot = [];
    }

    $new_time_slots = json_encode($time_slot);

    if (isset($_POST['dl_date'])) {
        $dl_date = $_POST['dl_date'];
    } else {
        $dl_date = 0;
    }

    // ---------------- directory ------------
    $dir = "../files/occasions/";


    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    // ----------------- converting image name into json format --------------
    $new_img_name_arr = array();
    for ($i = 0; $i < count($pic); $i++) {
        $img_new_name = new_fileName($pic[$i]);
        array_push($new_img_name_arr, $img_new_name);
    }

    $new_other_img_json = json_encode($new_img_name_arr);

    //    ------------------------- Creating New name of main image ---------------

    $new_main_img  = new_fileName($mainpic);

    //    ----------------------- Converting description into htmlentities ----------------

    $new_description = htmlentities($description);



    $uid = $pro_id;

    $insert = "INSERT INTO `occasions`(`product_id`, `category`, `subcategory`, `name`, `price`, `discount`, `main_pic`, `other_pic`, `des`,`short_des`,`dl_date`,`dl_slot`) VALUES ('$uid','$category','$sub_cat','$name','$price','$off','$new_main_img','$new_other_img_json','$new_description','$new_short_des','$dl_date','$new_time_slots')";


    $insert_key = "INSERT INTO `search_keywords`(`table_name`, `product_id`, `search_keys`)
     VALUES ('occasions','$uid','$key_json')";

    $response_arr = array();

    if (mysqli_query($conn, $insert)) {
        for ($i = 0; $i < count($pic); $i++) {
            $new_tmp = $pic_tmp[$i];
            move_uploaded_file($new_tmp, $dir . $new_img_name_arr[$i]);
        }

        move_uploaded_file($mainpic_tmp,  $dir . $new_main_img);

        mysqli_query($conn, $insert_key);

        array_push($response_arr, 'true', 'Product Added Successfully', 'occassions_category.php');
    } else {
        array_push($response_arr, 'false', 'Failed to add product');
    }

    echo json_encode($response_arr);
}

//------------------ Add Occassions End --------- 
//------------------ Add Occassions End --------- 

// ------------------ Add Others Start ----- 
// ------------------ Add Others Start ----- 

if (isset($_POST['isset_add_other_products'])) {
    $pro_id = realEscape('pro_id');
    $category = realEscape('category');
    $sub_cat = realEscape('sub_cat');

    $name = realEscape('name');
    $des = realEscape('des');
    $new_short_des = htmlentities($des);

    $price = $_POST['price'];
    $off = $_POST['off'];
    $searck_key = realEscape('keywords');
    $description =  trim($_POST['description']);

    $mainpic = $_FILES['mainpic']['name'];
    $mainpic_tmp = $_FILES['mainpic']['tmp_name'];

    $pic = $_FILES['pic']['name'];
    $pic_tmp = $_FILES['pic']['tmp_name'];


    if (isset($_POST['time_slot'])) {
        $time_slot = $_POST['time_slot'];
    } else {
        $time_slot = [];
    }

    $new_time_slots = json_encode($time_slot);

    if (isset($_POST['dl_date'])) {
        $dl_date = $_POST['dl_date'];
    } else {
        $dl_date = 0;
    }

    // ---------------- directory ------------
    $dir = "../files/other/";


    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    // ----------------- converting image name into json format --------------
    $new_img_name_arr = array();
    for ($i = 0; $i < count($pic); $i++) {
        $img_new_name = new_fileName($pic[$i]);
        array_push($new_img_name_arr, $img_new_name);
    }

    $new_other_img_json = json_encode($new_img_name_arr);

    //    ------------------------- Creating New name of main image ---------------

    $new_main_img  = new_fileName($mainpic);

    //    ----------------------- Converting description into htmlentities ----------------

    $new_description = htmlentities($description);



    $uid = $pro_id;

    $insert = "INSERT INTO `other`(`product_id`, `category`, `subcategory`, `name`, `price`, `discount`, `main_pic`, `other_pic`, `des`,`short_des`,`dl_date`,`dl_slot`) VALUES ('$uid','$category','$sub_cat','$name','$price','$off','$new_main_img','$new_other_img_json','$new_description','$new_short_des','$dl_date','$new_time_slots')";


    $insert_key = "INSERT INTO `search_keywords`(`table_name`, `product_id`, `search_keys`)
     VALUES ('other','$uid','$key_json')";

    $response_arr = array();

    if (mysqli_query($conn, $insert)) {
        for ($i = 0; $i < count($pic); $i++) {
            $new_tmp = $pic_tmp[$i];
            move_uploaded_file($new_tmp, $dir . $new_img_name_arr[$i]);
        }

        move_uploaded_file($mainpic_tmp,  $dir . $new_main_img);

        mysqli_query($conn, $insert_key);

        array_push($response_arr, 'true', 'Product Added Successfully', 'others_category.php');
    } else {
        array_push($response_arr, 'false', 'Failed to add product');
    }

    echo json_encode($response_arr);
}

//------------------ Add Others End --------- 
//------------------ Add Others End --------- 




// ---------------------- Delete Cake Start -------------------
// ---------------------- Delete Cake Start -------------------

if (isset($_POST['my_product_delete_cakes'])) {
    $variables = $_POST['variables'];

    $data =  json_decode($variables, true);

    $col_id = $data[0]['col_id'];

    $check_row = get_num_row('cakes', "col_id='$col_id'");

    if ($check_row != 0) {

        $get_data = fetch_data('cakes', '*', "col_id='$col_id'");
        $get_f = $get_data['data'];
        $get_cake_id = $get_f[0]['product_id'];

        delete_single_img('cakes', "col_id='$col_id'", 'main_pic', '../files/cakes/');
        delete_json_type_img('cakes', "col_id='$col_id'", 'other_pic', '../files/cakes/');

        $delete = "DELETE FROM `cakes` WHERE col_id = '$col_id'";
        $response_arr = array();
        if (mysqli_query($conn, $delete)) {
            delete_single('search_keywords', "product_id='$get_cake_id'");
            array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed To Delete Data', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }


    echo json_encode($response_arr);
}

// ---------------------- Delete Cake End -------------------
// ---------------------- Delete Cake End -------------------




// ---------------------- Update chocolate start -----------------
// ---------------------- Update chocolate start -----------------


if (isset($_POST['Update_choco_details'])) {

    $col_id = realEscape('col_id');
    $choco_id = realEscape('choco_id');

    $choco_name = realEscape('choco_name');
    $des = realEscape('des');
    $new_short_des = htmlentities($des);
    $price = $_POST['price'];
    $off = $_POST['off'];
    $searck_key = realEscape('keywords');
    $description = realEscape('description');

    if (isset($_POST['time_slot'])) {
        $time_slot = $_POST['time_slot'];
    } else {
        $time_slot = [];
    }

    $new_time_slots = json_encode($time_slot);

    if (isset($_POST['dl_date'])) {
        $dl_date = $_POST['dl_date'];
    } else {
        $dl_date = 0;
    }

    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    //    --------------------- converting description into htmlentities------------

    $new_description = htmlentities($description);



    $updatable_fields_choco = "
    `name`='$choco_name',
    `price`='$price',
    `discount`='$off',
    `des`='$new_description',
    `dl_date`='$dl_date',
    `dl_slot`='$new_time_slots',
    `short_des`='$new_short_des'
    ";

    $updatable_fields_keywords = "
       `search_keys` = '$key_json'
    ";

    $update_choco_data =  update_data('chocolates', $updatable_fields_choco, "col_id='$col_id'");

    $response_arr = array();

    if ($update_choco_data) {
        $update_keys = update_data('search_keywords', $updatable_fields_keywords, "product_id='$choco_id'");

        array_push($response_arr, 'true', 'Data Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Data', '#');
    }

    echo json_encode($response_arr);
}




if (isset($_POST['brand_Update_main_pic'])) {
    $BrandCode = realEscape($_POST['BrandCode']);
    $img_name = realEscape($_POST['img_name']);
    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];
    
    $new_name = new_fileName($file);
    //$image_url = "https://gifftcard.com/files/card/$new_name";

    $update = update_image('brands', "`main_pic`='$new_name'", "BrandCode='$BrandCode'", '../files/card/', $img_name, $new_name, $file_tmp);

    $response_arr = array();
    var_dump($update);



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['choco_img_up_one'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('chocolates', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('chocolates', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/chocolate/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['choco_img_up_two'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('chocolates', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('chocolates', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/chocolate/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['choco_img_up_three'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('chocolates', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('chocolates', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/chocolate/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



// ---------------------- Update chocolate end -----------------
// ---------------------- Update chocolate end -----------------




// ------------------ Delete gemstone Start --------------------
// ------------------ Delete gemstone Start --------------------

if (isset($_POST['my_product_delete_gemstone'])) {
    $variables = $_POST['variables'];
    $data =  json_decode($variables, true);
    $col_id = $data[0]['col_id'];

    $check_row = get_num_row('gemstone', "col_id='$col_id'");

    if ($check_row != 0) {

        $get_data = fetch_data('gemstone', '*', "col_id='$col_id'");
        $get_f = $get_data['data'];
        $get_GemStone_id = $get_f[0]['product_id'];
        $sell_with_category = json_decode($get_f[0]['sell_with']);

        delete_single_img('gemstone', "col_id='$col_id'", 'main_pic', '../files/gemstone/');
        delete_json_type_img('gemstone', "col_id='$col_id'", 'other_pic', '../files/gemstone/');

        $delete_GemStone = delete_single('gemstone', "col_id='$col_id'");
        delete_single('metal_type', "product_id='$get_GemStone_id'");
        for ($i = 1; $i < count($sell_with_category); $i++) {
            $path = '../files/gemstone/' . $sell_with_category[$i] . '/';
            $column = $sell_with_category[$i] . '_image';
            delete_multiple_img($sell_with_category[$i], "product_id='$get_GemStone_id'", $column, $path);
            delete_single($sell_with_category[$i], "product_id='$get_GemStone_id'");
        }
        $response_arr = array();
        if ($delete_GemStone) {
            delete_single('search_keywords', "product_id='$get_GemStone_id'");
            array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed To Delete Data', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }


    echo json_encode($response_arr);
}

// ------------------ Delete GemStone End --------------------
// ------------------ Delete GemStone End --------------------

// ------------------ Delete Rudraksha Start --------------------
// ------------------ Delete Rudraksha Start --------------------

if (isset($_POST['my_product_delete_rudraksha'])) {
    $variables = $_POST['variables'];
    $data =  json_decode($variables, true);
    $col_id = $data[0]['col_id'];

    $check_row = get_num_row('rudraksha', "col_id='$col_id'");

    if ($check_row != 0) {

        $get_data = fetch_data('rudraksha', '*', "col_id='$col_id'");
        $get_f = $get_data['data'];
        $get_rudraksha_id = $get_f[0]['product_id'];
        $sell_with_category = json_decode($get_f[0]['sell_with']);

        delete_single_img('rudraksha', "col_id='$col_id'", 'main_pic', '../files/rudraksha/');
        delete_json_type_img('rudraksha', "col_id='$col_id'", 'other_pic', '../files/rudraksha/');

        $get_rudraksha = delete_single('rudraksha', "col_id='$col_id'");
        delete_single('metal_type', "product_id='$get_rudraksha_id'");
        for ($i = 1; $i < count($sell_with_category); $i++) {
            $path = '../files/rudraksha/' . $sell_with_category[$i] . '/';
            $column = $sell_with_category[$i] . '_image';
            delete_multiple_img($sell_with_category[$i], "product_id='$get_rudraksha_id'", $column, $path);
            delete_single($sell_with_category[$i], "product_id='$get_rudraksha_id'");
        }
        $response_arr = array();
        if ($get_rudraksha) {
            delete_single('search_keywords', "product_id='$get_rudraksha_id'");
            array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed To Delete Data', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }


    echo json_encode($response_arr);
}

// ------------------ Delete Rudraksha End --------------------
// ------------------ Delete Rudraksha End --------------------



// ------------------ Delete Yantra & Mala Start --------------------
// ------------------ Delete Yantra & Mala Start --------------------

if (isset($_POST['my_product_delete_yantra_mala'])) {
    $variables = $_POST['variables'];
    $data =  json_decode($variables, true);
    $col_id = $data[0]['col_id'];

    $check_row = get_num_row('yantra_mala', "col_id='$col_id'");

    if ($check_row != 0) {

        $get_data = fetch_data('yantra_mala', '*', "col_id='$col_id'");
        $get_f = $get_data['data'];
        $get_choco_id = $get_f[0]['product_id'];

        delete_single_img('yantra_mala', "col_id='$col_id'", 'main_pic', '../files/yantra_mala/');
        delete_json_type_img('yantra_mala', "col_id='$col_id'", 'other_pic', '../files/yantra_mala/');



        $delete_chocolate = delete_single('yantra_mala', "col_id='$col_id'");
        $response_arr = array();
        if ($delete_chocolate) {
            delete_single('search_keywords', "product_id='$get_choco_id'");
            array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed To Delete Data', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }


    echo json_encode($response_arr);
}

// ------------------ Delete Yantra & Mala End --------------------
// ------------------ Delete Yantra & Mala End --------------------



// ------------------ Delete Jewellery Start --------------------
// ------------------ Delete Jewellery Start --------------------

if (isset($_POST['my_product_delete_jewellery'])) {
    $variables = $_POST['variables'];
    $data =  json_decode($variables, true);
    $col_id = $data[0]['col_id'];

    $check_row = get_num_row('jewellery', "col_id='$col_id'");

    if ($check_row != 0) {

        $get_data = fetch_data('jewellery', '*', "col_id='$col_id'");
        $get_f = $get_data['data'];
        $get_choco_id = $get_f[0]['product_id'];

        delete_single_img('jewellery', "col_id='$col_id'", 'main_pic', '../files/jewellery/');
        delete_json_type_img('jewellery', "col_id='$col_id'", 'other_pic', '../files/jewellery/');



        $delete_chocolate = delete_single('jewellery', "col_id='$col_id'");
        $response_arr = array();
        if ($delete_chocolate) {
            delete_single('search_keywords', "product_id='$get_choco_id'");
            array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed To Delete Data', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }


    echo json_encode($response_arr);
}

// ------------------ Delete Jewellery End --------------------
// ------------------ Delete Jewellery End --------------------

// ------------------ Update Gemstone Code Start --------------------
// ------------------ Update Gemstone Code Start --------------------


if (isset($_POST['update_brand_details'])) {
    $id = realEscape($_POST['id']);
    $BrandCode = realEscape($_POST['BrandCode']);
    $BrandName = realEscape($_POST['BrandName']);
    $Brandtype = realEscape($_POST['Brandtype']);
    $Category = realEscape($_POST['Category']);
    $customer_dis = realEscape($_POST['customer_dis']);
    $maxPrice = realEscape($_POST['maxPrice']);
    $minPrice = realEscape($_POST['minPrice']);
    $offerdes = realEscape($_POST['offerdes']);
    $Description = htmlentities($_POST['Description'] ?? '');
    $searck_key = realEscape($_POST['keywords']);
    
 // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);

    //$new_category = str_replace("'", "*", $Category);

    //$cat_arr = explode('/', $new_category);
    //$cat_json = json_encode($cat_arr);

    $fields = "
        BrandCode='$BrandCode',
        BrandName='$BrandName',
        Brandtype='$Brandtype',
        Category='$Category',
        customer_dis='$customer_dis',
        maxPrice='$maxPrice',
        minPrice='$minPrice',
        Description='$Description',
        offerdes='$offerdes',
      
        updated_at=NOW()
    ";

     $updatable_fields_keywords = "
       `search_keys` = '$key_json'
    ";

    $update_brand_data =  update_data('brands', $fields, "id='$id'");

    $response_arr = array();

  // Ensure $conn is your mysqli connection object/variable
    if ($update_brand_data) {
        // Start transaction so both operations are atomic
        mysqli_begin_transaction($conn);

        try {
            $table = 'brands';
            $product_id = $BrandCode; // change to $id if product_id is numeric DB id

            // 1) Check if a row already exists
            $check_stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM search_keywords WHERE table_name = ? AND product_id = ?");
            if (!$check_stmt) throw new Exception('Prepare failed (check): ' . $conn->error);
            $check_stmt->bind_param('ss', $table, $product_id);
            $check_stmt->execute();
            $res = $check_stmt->get_result();
            $row = $res->fetch_assoc();
            $exists = ($row['cnt'] > 0);
            $check_stmt->close();

            if ($exists) {
                // 2a) UPDATE existing
                $upd = $conn->prepare("UPDATE search_keywords SET search_keys = ? WHERE table_name = ? AND product_id = ?");
                if (!$upd) throw new Exception('Prepare failed (update): ' . $conn->error);
                $upd->bind_param('sss', $key_json, $table, $product_id);
                if (!$upd->execute()) {
                    $err = $upd->error;
                    $upd->close();
                    throw new Exception('Update failed: ' . $err);
                }
                $upd->close();
                mysqli_commit($conn);
                $response_arr = ['true', 'Keywords Updated Successfully', ''];
            } else {
                // 2b) INSERT new
                $ins = $conn->prepare("INSERT INTO search_keywords (table_name, product_id, search_keys) VALUES (?, ?, ?)");
                if (!$ins) throw new Exception('Prepare failed (insert): ' . $conn->error);
                $ins->bind_param('sss', $table, $product_id, $key_json);
                if (!$ins->execute()) {
                    $err = $ins->error;
                    $ins->close();
                    throw new Exception('Insert failed: ' . $err);
                }
                $ins->close();
                mysqli_commit($conn);
                $response_arr = ['true', 'Keywords Inserted Successfully', ''];
            }
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $response_arr = ['false', 'Keywords insert/update failed: ' . $e->getMessage(), '#'];
        }
    } else {
        $response_arr = ['false', 'Failed To Update Data', '#'];
    }



    echo json_encode($response_arr);
}





if (isset($_POST['product_update_main_img'])) {
    $BrandCode = realEscape($_POST['BrandCode']);
    $img_name = realEscape($_POST['img_name']);

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);
    $image_url = "https://gifftcard.com/files/card/$new_name";

    $update = update_image('brands', "`Images`='$image_url'", "BrandCode='$BrandCode'", '../files/card/', $img_name, $new_name, $file_tmp);

    $response_arr = array();
    var_dump($update);


    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['product_img_up_one'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('products', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('products', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/card/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['product_img_up_two'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('products', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('products', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/card/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['product_img_up_three'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('products', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('products', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/card/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}

if (isset($_POST['product_img_up_four'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('products', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('products', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/card/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}

if (isset($_POST['product_img_up_five'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('products', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('products', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/card/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}

// ------------------ Update Gemstone Code End --------------------
// ------------------ Update Gemstone Code End --------------------

// ------------------ Update RUDRAKSHA Code Start --------------------
// ------------------ Update RUDRAKSHA Code Start --------------------



if (isset($_POST['update_rudraksha_details'])) {

    $col_id = realEscape('col_id');
    $category = realEscape('category');
    $sub_cat = realEscape('sub_cat');
    $product_id = realEscape('product_id');
    $product_name = realEscape('product_name');
    $price = realEscape('price');
    $discount= realEscape('discount');
    $des = realEscape('des');
    $stock = realEscape('stock');
    $search_key = realEscape('keywords');
    $description = realEscape('description');
    $new_short_des = htmlentities($des);

    $sell_with = array();
    foreach ($_POST['sell_with'] as $selected) {
        array_push($sell_with, $selected);
    }
    $all_sell_with_category = json_encode($sell_with);


    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $search_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    //    --------------------- converting description into htmlentities------------

    $new_description = htmlentities($description);


    $updatable_fields_rudraksha = "
        `product_id`='$product_id',
        `category`='$category',
        `subcategory`='$sub_cat',
        `name`='$product_name',
        `price`='$price',
        `discount`='$discount',
        `des`='$new_description',
        `short_des`='$new_short_des',
        `sell_with`= '$all_sell_with_category',
        `stock`='$stock'
    ";


    $updatable_fields_keywords = "
       `search_keys` = '$key_json'
    ";


    $update_cake_data =  update_data('rudraksha', $updatable_fields_rudraksha, "`col_id`='$col_id'");

    $response_arr = array();

    if ($update_cake_data) {
        $update_keys = update_data('search_keywords', $updatable_fields_keywords, "product_id='$product_id'");

        array_push($response_arr, 'true', 'Data Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Data', '#');
    }

    echo json_encode($response_arr);
}






if (isset($_POST['rudraksha_update_main_img'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $update = update_image('rudraksha', "`main_pic`='$new_name'", "col_id='$col_id'", '../files/rudraksha/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['rudraksha_img_up_one'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('rudraksha', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('rudraksha', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/rudraksha/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['rudraksha_img_up_two'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('rudraksha', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('rudraksha', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/rudraksha/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['rudraksha_img_up_three'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('rudraksha', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('rudraksha', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/rudraksha/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}

// ------------------ Update RUDRAKSHA Code End --------------------
// ------------------ Update RUDRAKSHA Code End --------------------



// ------------------ Update Jewellery Code Start --------------------
// ------------------ Update Jewellery Code Start --------------------



if (isset($_POST['update_jewellery_details'])) {

    $col_id = realEscape('col_id');
    $category = realEscape('category');
    $sub_cat = realEscape('sub_cat');
    $product_id = realEscape('product_id');
    $product_name = realEscape('product_name');
    $price = realEscape('price');
    $stock = realEscape('stock');
    $discount= realEscape('discount');
    $des = realEscape('des');
    $search_key = realEscape('keywords');
    $description = realEscape('description');
    $new_short_des = htmlentities($des);


    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $search_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    //    --------------------- converting description into htmlentities------------

    $new_description = htmlentities($description);

    // `product_id`='[value-2]',`category`='[value-3]',`subcategory`='[value-4]',`name`='[value-5]',`price`='[value-6]',`discount`='[value-7]',`main_pic`='[value-8]',`other_pic`='[value-9]',`des`='[value-10]',`short_des`='[value-11]',`sell_with`='[value-12]'

    $updatable_fields_jewellery = "
        `product_id`='$product_id',
        `category`='$category',
        `subcategory`='$sub_cat',
        `name`='$product_name',
        `price`='$price',
        `discount`='$discount',
        `des`='$new_description',
        `short_des`='$new_short_des',
        `stock`='$stock'
    ";


    $updatable_fields_keywords = "
       `search_keys` = '$key_json'
    ";

    // EchoPre($updatable_fields_jewellery);
    // EchoPre($updatable_fields_keywords);

    $update_cake_data =  update_data('jewellery', $updatable_fields_jewellery, "`col_id`='$col_id'");

    $response_arr = array();

    if ($update_cake_data) {
        $update_keys = update_data('search_keywords', $updatable_fields_keywords, "product_id='$product_id'");

        array_push($response_arr, 'true', 'Data Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Data', '#');
    }

    echo json_encode($response_arr);
}






if (isset($_POST['jewellery_update_main_img'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $update = update_image('jewellery', "`main_pic`='$new_name'", "col_id='$col_id'", '../files/jewellery/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['jewellery_img_up_one'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('jewellery', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('jewellery', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/jewellery/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['jewellery_img_up_two'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('jewellery', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('jewellery', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/jewellery/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['jewellery_img_up_three'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('jewellery', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('jewellery', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/jewellery/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}

// ------------------ Update Jewellery Code End --------------------
// ------------------ Update Jewellery Code End --------------------



// ------------------ Update Yantramala Code Start --------------------
// ------------------ Update Yantramala Code Start --------------------



if (isset($_POST['update_yantra_mala_details'])) {

    $col_id = realEscape('col_id');
    $category = realEscape('category');
    $sub_cat = realEscape('sub_cat');
    $product_id = realEscape('product_id');
    $product_name = realEscape('product_name');
    $price = realEscape('price');
    $stock = realEscape('stock');
    $discount= realEscape('discount');
    $des = realEscape('des');
    $search_key = realEscape('keywords');
    $description = realEscape('description');
    $new_short_des = htmlentities($des);


    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $search_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    //    --------------------- converting description into htmlentities------------

    $new_description = htmlentities($description);


    $updatable_fields_yantra_mala = "
        `product_id`='$product_id',
        `category`='$category',
        `subcategory`='$sub_cat',
        `name`='$product_name',
        `price`='$price',
        `discount`='$discount',
        `des`='$new_description',
        `short_des`='$new_short_des',
        `stock`='$stock'
    ";


    $updatable_fields_keywords = "
       `search_keys` = '$key_json'
    ";

    // EchoPre($updatable_fields_yantra_mala);
    // EchoPre($updatable_fields_keywords);

    $update_cake_data =  update_data('yantra_mala', $updatable_fields_yantra_mala, "`col_id`='$col_id'");

    $response_arr = array();

    if ($update_cake_data) {
        $update_keys = update_data('search_keywords', $updatable_fields_keywords, "product_id='$product_id'");

        array_push($response_arr, 'true', 'Data Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Data', '#');
    }

    echo json_encode($response_arr);
}






if (isset($_POST['yantra_mala_update_main_img'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $update = update_image('yantra_mala', "`main_pic`='$new_name'", "col_id='$col_id'", '../files/yantra_mala/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['yantra_mala_img_up_one'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('yantra_mala', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('yantra_mala', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/yantra_mala/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['yantra_mala_img_up_two'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('yantra_mala', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('yantra_mala', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/yantra_mala/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['yantra_mala_img_up_three'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('yantra_mala', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('yantra_mala', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/yantra_mala/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}

// ------------------ Update Yantra Mala Code End --------------------
// ------------------ Update Yantra Mala Code End --------------------



















// ------------------ Delete plants Start --------------------
// ------------------ Delete plants Start --------------------

if (isset($_POST['my_product_delete_plants'])) {
    $variables = $_POST['variables'];

    $data =  json_decode($variables, true);

    $col_id = $data[0]['col_id'];

    $check_row = get_num_row('plants', "col_id='$col_id'");

    if ($check_row != 0) {

        $get_data = fetch_data('plants', '*', "col_id='$col_id'");
        $get_f = $get_data['data'];
        $plant_id = $get_f[0]['product_id'];

        delete_single_img('plants', "col_id='$col_id'", 'main_pic', '../files/plants/');
        delete_json_type_img('plants', "col_id='$col_id'", 'other_pic', '../files/plants/');


        $delete_plant = delete_single('plants', "col_id='$col_id'");
        $response_arr = array();
        if ($delete_plant) {
            delete_single('search_keywords', "product_id='$plant_id'");
            array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed To Delete Data', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }


    echo json_encode($response_arr);
}

// ------------------ Delete plants End --------------------
// ------------------ Delete plants End --------------------




// ---------------------- Update plants start -----------------
// ---------------------- Update plants start -----------------


if (isset($_POST['Update_plants_details'])) {

    $col_id = realEscape('col_id');
    $plant_id = realEscape('plant_id');

    $plants_name = realEscape('plants_name');
    $des = realEscape('des');
    $new_short_des = htmlentities($des);
    $price = $_POST['price'];
    $off = $_POST['off'];
    $searck_key = realEscape('keywords');
    $description = realEscape('description');

    if (isset($_POST['time_slot'])) {
        $time_slot = $_POST['time_slot'];
    } else {
        $time_slot = [];
    }

    $new_time_slots = json_encode($time_slot);

    if (isset($_POST['dl_date'])) {
        $dl_date = $_POST['dl_date'];
    } else {
        $dl_date = 0;
    }

    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    //    --------------------- converting description into htmlentities------------

    $new_description = htmlentities($description);



    $updatable_fields_plants = "
    `name`='$plants_name',
    `price`='$price',
    `discount`='$off',
    `des`='$new_description',
    `dl_date`='$dl_date',
    `dl_slot`='$new_time_slots',
    `short_des`='$new_short_des'
    ";

    $updatable_fields_keywords = "
       `search_keys` = '$key_json'
    ";

    $update_plant_data =  update_data('plants', $updatable_fields_plants, "col_id='$col_id'");

    $response_arr = array();

    if ($update_plant_data) {
        $update_keys = update_data('search_keywords', $updatable_fields_keywords, "product_id='$plant_id'");

        array_push($response_arr, 'true', 'Data Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Data', '#');
    }

    echo json_encode($response_arr);
}




if (isset($_POST['plants_Update_main_pic'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $update = update_image('plants', "`main_pic`='$new_name'", "col_id='$col_id'", '../files/plants/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['plants_img_up_one'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('plants', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('plants', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/plants/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['plants_img_up_two'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('plants', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('plants', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/plants/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['plants_img_up_three'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('plants', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('plants', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/plants/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



// ---------------------- Update plants end -----------------
// ---------------------- Update plants end -----------------





// ------------------ Delete Anniversary Start --------------------
// ------------------ Delete Anniversary Start --------------------

if (isset($_POST['my_product_delete_anniversary'])) {
    $variables = $_POST['variables'];

    $data =  json_decode($variables, true);

    $col_id = $data[0]['col_id'];

    $check_row = get_num_row('anniversary', "col_id='$col_id'");

    if ($check_row != 0) {

        $get_data = fetch_data('anniversary', '*', "col_id='$col_id'");
        $get_f = $get_data['data'];
        $get_product_id = $get_f[0]['product_id'];

        delete_single_img('anniversary', "col_id='$col_id'", 'main_pic', '../files/anniversary/');
        delete_json_type_img('anniversary', "col_id='$col_id'", 'other_pic', '../files/anniversary/');


        $delete_product = delete_single('anniversary', "col_id='$col_id'");
        $response_arr = array();
        if ($delete_product) {
            delete_single('search_keywords', "product_id='$get_product_id'");
            array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed To Delete Data', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }


    echo json_encode($response_arr);
}

// ------------------ Delete Anniversary End --------------------
// ------------------ Delete Anniversary End --------------------

// ------------------ Delete Birthday Start --------------------
// ------------------ Delete Birthday Start --------------------

if (isset($_POST['my_product_delete_birthday'])) {
    $variables = $_POST['variables'];

    $data =  json_decode($variables, true);

    $col_id = $data[0]['col_id'];

    $check_row = get_num_row('birthday', "col_id='$col_id'");

    if ($check_row != 0) {

        $get_data = fetch_data('birthday', '*', "col_id='$col_id'");
        $get_f = $get_data['data'];
        $get_product_id = $get_f[0]['product_id'];

        delete_single_img('birthday', "col_id='$col_id'", 'main_pic', '../files/birthday/');
        delete_json_type_img('birthday', "col_id='$col_id'", 'other_pic', '../files/birthday/');


        $delete_product = delete_single('birthday', "col_id='$col_id'");
        $response_arr = array();
        if ($delete_product) {
            delete_single('search_keywords', "product_id='$get_product_id'");
            array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed To Delete Data', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }


    echo json_encode($response_arr);
}

// ------------------ Delete Birthday End --------------------
// ------------------ Delete Birthday End --------------------



// ------------------ Delete Choco Hamper Start --------------------
// ------------------ Delete Choco Hamper Start --------------------

if (isset($_POST['my_product_delete_choco_hamper'])) {
    $variables = $_POST['variables'];

    $data =  json_decode($variables, true);

    $col_id = $data[0]['col_id'];

    $check_row = get_num_row('choco_hamper', "col_id='$col_id'");

    if ($check_row != 0) {

        $get_data = fetch_data('choco_hamper', '*', "col_id='$col_id'");
        $get_f = $get_data['data'];
        $get_product_id = $get_f[0]['product_id'];

        delete_single_img('choco_hamper', "col_id='$col_id'", 'main_pic', '../files/choco_hamper/');
        delete_json_type_img('choco_hamper', "col_id='$col_id'", 'other_pic', '../files/choco_hamper/');


        $delete_product = delete_single('choco_hamper', "col_id='$col_id'");
        $response_arr = array();
        if ($delete_product) {
            delete_single('search_keywords', "product_id='$get_product_id'");
            array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed To Delete Data', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }


    echo json_encode($response_arr);
}

// ------------------ Delete Choco Hamper End --------------------
// ------------------ Delete Choco Hamper End --------------------


// ------------------ Delete Occassions Start --------------------
// ------------------ Delete Occassions Start --------------------

if (isset($_POST['my_product_delete_occasions'])) {
    $variables = $_POST['variables'];

    $data =  json_decode($variables, true);

    $col_id = $data[0]['col_id'];

    $check_row = get_num_row('occasions', "col_id='$col_id'");

    if ($check_row != 0) {

        $get_data = fetch_data('occasions', '*', "col_id='$col_id'");
        $get_f = $get_data['data'];
        $get_product_id = $get_f[0]['product_id'];

        delete_single_img('occasions', "col_id='$col_id'", 'main_pic', '../files/occasions/');
        delete_json_type_img('occasions', "col_id='$col_id'", 'other_pic', '../files/occasions/');


        $delete_product = delete_single('occasions', "col_id='$col_id'");
        $response_arr = array();
        if ($delete_product) {
            delete_single('search_keywords', "product_id='$get_product_id'");
            array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed To Delete Data', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }
    echo json_encode($response_arr);
}

// ------------------ Delete Occassions End --------------------
// ------------------ Delete Occassions End --------------------


// ------------------ Delete Others Start --------------------
// ------------------ Delete Others Start --------------------

if (isset($_POST['my_product_delete_other'])) {
    $variables = $_POST['variables'];

    $data =  json_decode($variables, true);

    $col_id = $data[0]['col_id'];

    $check_row = get_num_row('other', "col_id='$col_id'");

    if ($check_row != 0) {

        $get_data = fetch_data('other', '*', "col_id='$col_id'");
        $get_f = $get_data['data'];
        $get_product_id = $get_f[0]['product_id'];

        delete_single_img('other', "col_id='$col_id'", 'main_pic', '../files/other/');
        delete_json_type_img('other', "col_id='$col_id'", 'other_pic', '../files/other/');


        $delete_product = delete_single('other', "col_id='$col_id'");
        $response_arr = array();
        if ($delete_product) {
            delete_single('search_keywords', "product_id='$get_product_id'");
            array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed To Delete Data', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }
    echo json_encode($response_arr);
}

// ------------------ Delete Others End --------------------
// ------------------ Delete Others End --------------------



// ---------------------- Update Anniversary start -----------------
// ---------------------- Update Anniversary start -----------------


if (isset($_POST['isset_update_anniversary_details'])) {

    $col_id = realEscape('col_id');
    $Product_id = realEscape('Product_id');
    $name = realEscape('name');
    $des = realEscape('des');
    $new_short_des = htmlentities($des);
    $price = $_POST['price'];
    $off = $_POST['off'];
    $searck_key = realEscape('keywords');
    $description = realEscape('description');

    if (isset($_POST['time_slot'])) {
        $time_slot = $_POST['time_slot'];
    } else {
        $time_slot = [];
    }

    $new_time_slots = json_encode($time_slot);

    if (isset($_POST['dl_date'])) {
        $dl_date = $_POST['dl_date'];
    } else {
        $dl_date = 0;
    }

    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    //    --------------------- converting description into htmlentities------------

    $new_description = htmlentities($description);



    $updatable_fields_anniversary = "
    `name`='$name',
    `price`='$price',
    `discount`='$off',
    `des`='$new_description',
    `dl_date`='$dl_date',
    `dl_slot`='$new_time_slots',
    `short_des`='$new_short_des'
    ";

    $updatable_fields_keywords = "
       `search_keys` = '$key_json'
    ";

    $update_anniversary_data =  update_data('anniversary', $updatable_fields_anniversary, "col_id='$col_id'");

    $response_arr = array();

    if ($update_anniversary_data) {
        $update_keys = update_data('search_keywords', $updatable_fields_keywords, "product_id='$Product_id'");

        array_push($response_arr, 'true', 'Data Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Data', '#');
    }

    echo json_encode($response_arr);
}




if (isset($_POST['isset_update_anniversary_main_pic'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $update = update_image('anniversary', "`main_pic`='$new_name'", "col_id='$col_id'", '../files/anniversary/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_anniversary_img_up_one'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('anniversary', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('anniversary', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/anniversary/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_anniversary_img_up_two'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('anniversary', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('anniversary', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/anniversary/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_anniversary_img_up_three'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('anniversary', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('anniversary', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/anniversary/', $img_name, $new_name, $file_tmp);

    $response_arr = array();


    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



// ---------------------- Update Anniversary end -----------------
// ---------------------- Update Anniversary end -----------------




// ---------------------- Update Birthday start -----------------
// ---------------------- Update Birthday start -----------------


if (isset($_POST['isset_update_birthday_details'])) {

    $col_id = realEscape('col_id');
    $Product_id = realEscape('Product_id');

    $name = realEscape('name');
    $des = realEscape('des');
    $new_short_des = htmlentities($des);

    $price = $_POST['price'];
    $off = $_POST['off'];
    $searck_key = realEscape('keywords');
    $description = realEscape('description');

    if (isset($_POST['time_slot'])) {
        $time_slot = $_POST['time_slot'];
    } else {
        $time_slot = [];
    }

    $new_time_slots = json_encode($time_slot);

    if (isset($_POST['dl_date'])) {
        $dl_date = $_POST['dl_date'];
    } else {
        $dl_date = 0;
    }

    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    //    --------------------- converting description into htmlentities------------

    $new_description = htmlentities($description);



    $updatable_fields_birthday = "
    `name`='$name',
    `price`='$price',
    `discount`='$off',
    `des`='$new_description',
    `dl_date`='$dl_date',
    `dl_slot`='$new_time_slots',
    `short_des`='$new_short_des'
    ";

    $updatable_fields_keywords = "
       `search_keys` = '$key_json'
    ";

    $update_birthday_data =  update_data('birthday', $updatable_fields_birthday, "col_id='$col_id'");

    $response_arr = array();

    if ($update_birthday_data) {
        $update_keys = update_data('search_keywords', $updatable_fields_keywords, "product_id='$Product_id'");

        array_push($response_arr, 'true', 'Data Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Data', '#');
    }

    echo json_encode($response_arr);
}




if (isset($_POST['isset_update_birthday_main_pic'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $update = update_image('birthday', "`main_pic`='$new_name'", "col_id='$col_id'", '../files/birthday/', $img_name, $new_name, $file_tmp);

    $response_arr = array();

    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_birthday_img_up_one'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('birthday', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('birthday', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/birthday/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_birthday_img_up_two'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('birthday', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('birthday', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/birthday/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_birthday_img_up_three'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('birthday', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('birthday', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/birthday/', $img_name, $new_name, $file_tmp);

    $response_arr = array();


    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



// ---------------------- Update Birthday end -----------------
// ---------------------- Update Birthday end -----------------

// ---------------------- Update choco_hamper start -----------------
// ---------------------- Update choco_hamper start -----------------


if (isset($_POST['isset_update_choco_hamper_details'])) {

    $col_id = realEscape('col_id');
    $Product_id = realEscape('Product_id');

    $name = realEscape('name');
    $des = realEscape('des');
    $new_short_des = htmlentities($des);
    $price = $_POST['price'];
    $off = $_POST['off'];
    $searck_key = realEscape('keywords');
    $description = realEscape('description');

    if (isset($_POST['time_slot'])) {
        $time_slot = $_POST['time_slot'];
    } else {
        $time_slot = [];
    }

    $new_time_slots = json_encode($time_slot);

    if (isset($_POST['dl_date'])) {
        $dl_date = $_POST['dl_date'];
    } else {
        $dl_date = 0;
    }

    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    //    --------------------- converting description into htmlentities------------

    $new_description = htmlentities($description);



    $updatable_fields = "
    `name`='$name',
    `price`='$price',
    `discount`='$off',
    `des`='$new_description',
    `dl_date`='$dl_date',
    `dl_slot`='$new_time_slots',
    `short_des`='$new_short_des'
    ";

    $updatable_fields_keywords = "
       `search_keys` = '$key_json'
    ";

    $update_data =  update_data('choco_hamper', $updatable_fields, "col_id='$col_id'");

    $response_arr = array();

    if ($update_data) {
        $update_keys = update_data('search_keywords', $updatable_fields_keywords, "product_id='$Product_id'");

        array_push($response_arr, 'true', 'Data Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Data', '#');
    }

    echo json_encode($response_arr);
}




if (isset($_POST['isset_update_choco_hamper_main_pic'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $update = update_image('choco_hamper', "`main_pic`='$new_name'", "col_id='$col_id'", '../files/choco_hamper/', $img_name, $new_name, $file_tmp);

    $response_arr = array();

    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_choco_hamper_img_up_one'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('choco_hamper', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('choco_hamper', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/choco_hamper/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_choco_hamper_img_up_two'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('choco_hamper', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('choco_hamper', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/choco_hamper/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_choco_hamper_img_up_three'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('choco_hamper', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('choco_hamper', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/choco_hamper/', $img_name, $new_name, $file_tmp);

    $response_arr = array();


    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



// ---------------------- Update choco_hamper end -----------------
// ---------------------- Update choco_hamper end -----------------




// ---------------------- Update Occasions start -----------------
// ---------------------- Update Occasions start -----------------


if (isset($_POST['isset_update_occassion_details'])) {

    $col_id = realEscape('col_id');
    $Product_id = realEscape('Product_id');

    $name = realEscape('name');
    $des = realEscape('des');
    $new_short_des = htmlentities($des);
    $price = $_POST['price'];
    $off = $_POST['off'];
    $searck_key = realEscape('keywords');
    $description = realEscape('description');

    if (isset($_POST['time_slot'])) {
        $time_slot = $_POST['time_slot'];
    } else {
        $time_slot = [];
    }

    $new_time_slots = json_encode($time_slot);

    if (isset($_POST['dl_date'])) {
        $dl_date = $_POST['dl_date'];
    } else {
        $dl_date = 0;
    }

    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    //    --------------------- converting description into htmlentities------------

    $new_description = htmlentities($description);



    $updatable_fields = "
    `name`='$name',
    `price`='$price',
    `discount`='$off',
    `des`='$new_description',
    `dl_date`='$dl_date',
    `dl_slot`='$new_time_slots',
    `short_des`='$new_short_des'
    ";

    $updatable_fields_keywords = "
       `search_keys` = '$key_json'
    ";

    $update_data =  update_data('occasions', $updatable_fields, "col_id='$col_id'");

    $response_arr = array();

    if ($update_data) {
        $update_keys = update_data('search_keywords', $updatable_fields_keywords, "product_id='$Product_id'");

        array_push($response_arr, 'true', 'Data Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Data', '#');
    }

    echo json_encode($response_arr);
}




if (isset($_POST['isset_update_occasions_main_pic'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $update = update_image('occasions', "`main_pic`='$new_name'", "col_id='$col_id'", '../files/occasions/', $img_name, $new_name, $file_tmp);

    $response_arr = array();

    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_occasions_img_up_one'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('occasions', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('occasions', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/occasions/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_occasions_img_up_two'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('occasions', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('occasions', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/occasions/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_occasions_img_up_three'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('occasions', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('occasions', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/occasions/', $img_name, $new_name, $file_tmp);

    $response_arr = array();


    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



// ---------------------- Update occasions end -----------------
// ---------------------- Update occasions end -----------------


// ---------------------- Update other start -----------------
// ---------------------- Update other start -----------------


if (isset($_POST['isset_update_other_details'])) {

    $col_id = realEscape('col_id');
    $Product_id = realEscape('Product_id');

    $name = realEscape('name');
    $des = realEscape('des');
    $new_short_des = htmlentities($des);
    $price = $_POST['price'];
    $off = $_POST['off'];
    $searck_key = realEscape('keywords');
    $description = realEscape('description');


    if (isset($_POST['time_slot'])) {
        $time_slot = $_POST['time_slot'];
    } else {
        $time_slot = [];
    }

    $new_time_slots = json_encode($time_slot);

    if (isset($_POST['dl_date'])) {
        $dl_date = $_POST['dl_date'];
    } else {
        $dl_date = 0;
    }
    // ----------------- converting keywords into array and then json format --------------

    $new_search_key = str_replace("'", "*", $searck_key);

    $key_arr = explode('/', $new_search_key);
    $key_json = json_encode($key_arr);


    //    --------------------- converting description into htmlentities------------

    $new_description = htmlentities($description);



    $updatable_fields = "
    `name`='$name',
    `price`='$price',
    `discount`='$off',
    `des`='$new_description',
    `dl_date`='$dl_date',
    `dl_slot`='$new_time_slots',
    `short_des`='$new_short_des'
    ";

    $updatable_fields_keywords = "
       `search_keys` = '$key_json'
    ";

    $update_data =  update_data('other', $updatable_fields, "col_id='$col_id'");

    $response_arr = array();

    if ($update_data) {
        $update_keys = update_data('search_keywords', $updatable_fields_keywords, "product_id='$Product_id'");

        array_push($response_arr, 'true', 'Data Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Data', '#');
    }

    echo json_encode($response_arr);
}




if (isset($_POST['isset_update_other_main_pic'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $update = update_image('other', "`main_pic`='$new_name'", "col_id='$col_id'", '../files/other/', $img_name, $new_name, $file_tmp);

    $response_arr = array();

    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_other_img_up_one'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('other', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('other', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/other/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_other_img_up_two'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('other', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('other', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/other/', $img_name, $new_name, $file_tmp);

    $response_arr = array();



    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_other_img_up_three'])) {
    $col_id = realEscape('col_id');
    $img_name = realEscape('img_name');
    $index_value = realEscape('index_value');

    $file = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];

    $new_name = new_fileName($file);

    $get_data = fetch_data('other', '*', "col_id='$col_id'");
    $get_data_f = $get_data['data'];

    $get_other_img =  $get_data_f[0]['other_pic'];
    $other_img_json = json_decode($get_other_img, true);

    $other_img_json[$index_value] = $new_name;

    $new_img_json = json_encode($other_img_json);

    $update = update_image('other', "`other_pic`='$new_img_json'", "col_id='$col_id'", '../files/other/', $img_name, $new_name, $file_tmp);

    $response_arr = array();


    if ($update) {
        array_push($response_arr, 'true', 'Image Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Image', '#');
    }

    echo json_encode($response_arr);
}



// ---------------------- Update other end -----------------
// ---------------------- Update other end -----------------






// --------------------------- Product Section End ---------------------
// --------------------------- Product Section End ---------------------
// --------------------------- Product Section End ---------------------
// --------------------------- Product Section End ---------------------
// --------------------------- Product Section End ---------------------



// --------------------------- Product Stock Start ---------------------
// --------------------------- Product Stock Start ---------------------
// --------------------------- Product Stock Start ---------------------
// --------------------------- Product Stock Start ---------------------
// --------------------------- Product Stock Start ---------------------


if (isset($_POST['isset_upload_stock_data'])) {

    $navigation = realEscape('navigation');
    $cat_id = realEscape('cat_id');
    $sub_cat_name = realEscape('sub_cat_name');
    $pro_id = realEscape('pro_id');
    $stock = realEscape('stock');

    $insert_column = "`nav_id`, `cat_id`, `sub_cat_id`, `product_id`, `stock`";
    $insert_value = " '$navigation', '$cat_id', '$sub_cat_name', '$pro_id' , '$stock' ";


    $insert_status = insert('product_stock', $insert_column, $insert_value);

    $response_arr = array();

    if ($insert_status) {
        array_push($response_arr, 'true', 'Data Added Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Add Data', '#');
    }

    echo json_encode($response_arr);
}


if (isset($_POST['isset_Update_instock_details'])) {

    $col_id = realEscape('col_id');
    $navigation = realEscape('navigation');
    $cat_id = realEscape('cat_id');
    $sub_cat_name = realEscape('sub_cat_name');
    $pro_id = realEscape('pro_id');
    $stock = realEscape('stock');


    $updatable_fields = "
    `nav_id`='$navigation',
    `cat_id`='$cat_id',
    `sub_cat_id`='$sub_cat_name',
    `product_id`='$pro_id',
    `stock`='$stock'
    ";

    $update_status = update_data('product_stock', $updatable_fields, "col_id='$col_id'");

    $response_arr = array();
    if ($update_status) {
        array_push($response_arr, 'true', 'Data Updated Successfully', '');
    } else {
        array_push($response_arr, 'false', 'Failed To Update Data', '#');
    }

    echo json_encode($response_arr);
}



// --------------------------- Product Stock End ---------------------
// --------------------------- Product Stock End ---------------------
// --------------------------- Product Stock End ---------------------
// --------------------------- Product Stock End ---------------------
// --------------------------- Product Stock End ---------------------


// ------------------------ Location Start -----------------
// ------------------------ Location Start -----------------
// ------------------------ Location Start -----------------


if (isset($_POST['isset_add_location'])) {

    $state = realEscape('state');
    $city = realEscape('city');
    $region = realEscape('region');
    $pincode = realEscape('pincode');

    $get_loc_r =  get_num_row('location', "pincode='$pincode'");

    $response_arr = array();
    if ($get_loc_r == 0) {
        $insert_col = "`state`, `city`, `region`, `pincode`";
        $insert_val = "'$state','$city','$region','$pincode'";

        $inser_status = insert('location', $insert_col, $insert_val);
        if ($inser_status) {
            array_push($response_arr, 'true', 'Location Added Successfully', 'add_location.php');
        } else {
            array_push($response_arr, 'false', 'Failed To Add Location', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Location Already Added.', '#');
    }

    echo json_encode($response_arr);
}



if (isset($_POST['isset_import_location'])) {

    $file = $_FILES['File']['name'];
    $file_tmp = $_FILES['File']['tmp_name'];

    $response_arr = array();
    $failed_row = array();

    if (file_format($file, $excel)) {
        $Loc_data = ImportFiles($file_tmp);
        $Loc_data = remove_empty_cell($Loc_data);
        $n = 0;
        for ($i = 1; $i < count($Loc_data); $i++) {
            $state = trim($Loc_data[$i]['0']);
            $city = trim($Loc_data[$i]['1']);
            $region = trim($Loc_data[$i]['2']);
            $pin = trim($Loc_data[$i]['3']);

            $pin_code_r = get_num_row('location', "pincode='$pin'");
            if ($pin_code_r == 0) {
                $insert_col = "`state`, `city`, `region`, `pincode`";
                $insert_val = "'$state','$city','$region','$pin'";

                if (insert('location', $insert_col, $insert_val)) {
                    $n++;
                } else {
                    array_push($failed_row, $i);
                }
            } else {
                array_push($failed_row, $i);
            }
        }
        if ($n == 0) {
            array_push($response_arr, 'false', 'Failed to import data.', '#');
        } elseif (count($failed_row) != 0) {
            $failed_row_str = implode(', ', $failed_row);
            array_push($response_arr, 'false', 'Failed To Import Following Row :  ' . $failed_row_str, 'add_location.php');
        } elseif ($n != 0 && count($failed_row) == 0) {
            array_push($response_arr, 'true', 'Locations imported successfully.', 'add_location.php');
        }
    } else {
        array_push($response_arr, 'false', 'Invalid File Format.', '#');
    }
    echo json_encode($response_arr);
}


if (isset($_POST['isset_update_location'])) {
    $col_id = realEscape('col_id');
    $state = realEscape('state');
    $city = realEscape('city');
    $region = realEscape('region');
    $pincode = realEscape('pincode');

    $fields = "
     `state`='$state',
     `city`='$city',
     `region`='$region',
     `pincode`='$pincode' 
     ";
    $update_status = update_data('location', $fields, "col_id='$col_id'");

    $response_arr = array();
    if ($update_status) {
        array_push($response_arr, 'true', 'Location Updated Successfully', 'all_locations.php');
    } else {
        array_push($response_arr, 'false', 'Failed to update location', '#');
    }

    echo json_encode($response_arr);
}

if (isset($_POST['isset_lock_location'])) {
    $col_id = realEscape('col_id');

    $response_arr = array();

    $location = fetch_data('location', '*', "col_id='$col_id'");
    $get_r = $location['row'];
    $get_f = $location['data'];

    if ($get_f[0]['status'] == 'Unlocked') {
        $fields = "
        `status`='Locked'
        ";
        if (update_data('location', $fields, "col_id='$col_id'")) {
            array_push($response_arr, 'true', 'Location locked successfully', 'all_locations.php');
        } else {
            array_push($response_arr, 'false', 'Failed to lock location', '#');
        }
    } else {
        $fields = "
        `status`='Unlocked'
        ";
        if (update_data('location', $fields, "col_id='$col_id'")) {
            array_push($response_arr, 'true', 'Location Unlocked successfully', 'all_locations.php');
        } else {
            array_push($response_arr, 'false', 'Failed to unlock location', '#');
        }
    }

    echo json_encode($response_arr);
}


// ------------------------------- More Product start -------------------
// ------------------------------- More Product start -------------------
// ------------------------------- More Product start -------------------

if (isset($_POST['isset_delete_more_product'])) {
    $variables = $_POST['variables'];

    $data =  json_decode($variables, true);

    $col_id = $data[0]['col_id'];



    $get_data = fetch_data('more_product', '*', "col_id='$col_id'");
    $get_f = $get_data['data'];
    $get_pro_id = $get_f[0]['product_id'];

    delete_single_img('more_product', "col_id='$col_id'", 'img', '../files/more_products/');

    $response_arr = array();

    if (delete_single('more_product', "col_id='$col_id'")) {
        array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }

    echo json_encode($response_arr);
}


if (isset($_POST['isset_delete_slider_banner'])) {
    $variables = $_POST['variables'];

    $data =  json_decode($variables, true);

    $col_id = $data[0]['col_id'];

    $check_row = get_num_row('slider_banner', "col_id='$col_id'");

    if ($check_row != 0) {

        $get_data = fetch_data('slider_banner', '*', "col_id='$col_id'");
        $get_f = $get_data['data'];

        delete_single_img('slider_banner', "col_id='$col_id'", 'banner', '../files/banner/');

        $delete_banner = delete_single('slider_banner', "col_id='$col_id'");
        $response_arr = array();
        if ($delete_banner) {
            array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed To Delete Data', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }
    echo json_encode($response_arr);
}

if (isset($_POST['isset_delete_shop_banner'])) {
    $variables = $_POST['variables'];

    $data =  json_decode($variables, true);

    $col_id = $data[0]['col_id'];

    $check_row = get_num_row('shop_banner', "col_id='$col_id'");

    if ($check_row != 0) {

        $get_data = fetch_data('shop_banner', '*', "col_id='$col_id'");
        $get_f = $get_data['data'];

        delete_single_img('shop_banner', "col_id='$col_id'", 'banner', '../files/banner/');

        $delete_banner = delete_single('shop_banner', "col_id='$col_id'");
        $response_arr = array();
        if ($delete_banner) {
            array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed To Delete Data', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }
    echo json_encode($response_arr);
}


if (isset($_POST['isset_top_selling'])) {
    $variables = $_POST['variables'];

    $data =  json_decode($variables, true);

    $pro_id = $data[0]['pro_id'];
    $table = 'brands';

    $response_arr = array();

    if (get_num_row('top_selling', "product_id='$pro_id'") != 0) {
        delete_single('top_selling', "product_id='$pro_id'");
        array_push($response_arr, 'true', 'Romoved from top selling', '');
    } else {
        $insert_col = "`product_id`, `table`";
        $insert_val = "'$pro_id','$table'";

        if (insert('top_selling', $insert_col, $insert_val)) {
            array_push($response_arr, 'true', 'Added in top selling', '');
        } else {
            array_push($response_arr, 'false', 'Failed to add in top selling', '#');
        }
    }

    echo json_encode($response_arr);
}

if (isset($_POST['isset_top_searched'])) {
    $variables = $_POST['variables'];

    $data =  json_decode($variables, true);

    $pro_id = $data[0]['pro_id'];
    $table = 'brands';

    $response_arr = array();

    if (get_num_row('top_searched', "product_id='$pro_id'") != 0) {
        delete_single('top_searched', "product_id='$pro_id'");
        array_push($response_arr, 'true', 'Romoved from top searched', '');
    } else {
        $insert_col = "`product_id`, `table`";
        $insert_val = "'$pro_id','$table'";

        if (insert('top_searched', $insert_col, $insert_val)) {
            array_push($response_arr, 'true', 'Added in top searched', '');
        } else {
            array_push($response_arr, 'false', 'Failed to add in top searched', '#');
        }
    }

    echo json_encode($response_arr);
}


if (isset($_POST['isset_trending'])) {
    $variables = $_POST['variables'];

    $data =  json_decode($variables, true);

    $pro_id = $data[0]['pro_id'];
    $table = 'brands';

    $response_arr = array();

    if (get_num_row('trending', "product_id='$pro_id'") != 0) {
        delete_single('trending', "product_id='$pro_id'");
        array_push($response_arr, 'true', 'Romoved from trending', '');
    } else {
        $insert_col = "`product_id`, `table`";
        $insert_val = "'$pro_id','$table'";

        if (insert('trending', $insert_col, $insert_val)) {
            array_push($response_arr, 'true', 'Added in trending', '');
        } else {
            array_push($response_arr, 'false', 'Failed to add in trending', '#');
        }
    }

    echo json_encode($response_arr);
}

if (isset($_POST['isset_brand_status'])) {
    $variables = $_POST['variables'];
    $data = json_decode($variables, true);

    $pro_id = $data[0]['pro_id'];

    $response_arr = array();

    // current status fetch karo
    $get_status = fetch_data('brands', 'status', "BrandCode='$pro_id'");
    $current_status = $get_status['data'][0]['status'];

    // toggle logic
    if ($current_status == 1) {
        // Deactivate
        if (update('brands', "status='0'", "BrandCode='$pro_id'")) {
            array_push($response_arr, 'true', 'Brand Deactivated', '');
        } else {
            array_push($response_arr, 'false', 'Failed to deactivate brand', '#');
        }
    } else {
        // Activate
        if (update('brands', "status='1'", "BrandCode='$pro_id'")) {
            array_push($response_arr, 'true', 'Brand Activated', '');
        } else {
            array_push($response_arr, 'false', 'Failed to activate brand', '#');
        }
    }

    echo json_encode($response_arr);
}


if (isset($_POST['isset_delete_sub_category_from_define_sub_cat'])) {
    $pro_id = realEscape('pro_id');
    $sub_cat_id = realEscape('sub_id');
    $response_arr = array();
    if (delete_single('define_sub_category', "product_id='$pro_id' and sub_cat_id = '$sub_cat_id'")) {
        array_push($response_arr, 'true');
    } else {
        array_push($response_arr, 'false');
    }
    echo json_encode($response_arr);
}


if (isset($_POST['isset_check_product_id'])) {
    $table = realEscape('table');
    $pro_id = realEscape('pro_id');
    $response_arr = array();

    if ($pro_id != '') {
        if (get_num_row($table, "product_id = '$pro_id'") != 0) {
            array_push($response_arr, 'false', 'Product id has been used. Please enter another product id');
        } else {
            array_push($response_arr, 'true', 'Product id is available for use');
        }
    } else {
        array_push($response_arr, 'false', 'Please enter a unique product id');
    }



    echo json_encode($response_arr);
}




if (isset($_POST['delete_blogs'])) {
    $variables = $_POST['variables'];

    $data =  json_decode($variables, true);

    $col_id = $data[0]['col_id'];

    $check_row = get_num_row('blogs', "col_id='$col_id'");

    if ($check_row != 0) {

        $get_data = fetch_data('blogs', '*', "col_id='$col_id'");
        $get_f = $get_data['data'];


        delete_single_img('blogs', "col_id='$col_id'", 'main_pic', '../files/blog/');

        $delete = "DELETE FROM `blogs` WHERE col_id = '$col_id'";
        $response_arr = array();
        if (mysqli_query($conn, $delete)) {
            array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed To Delete Data', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }


    echo json_encode($response_arr);
}




if (isset($_POST['delete_product_review'])) {
    $variables = $_POST['variables'];

    $data =  json_decode($variables, true);

    $col_id = $data[0]['col_id'];

    $check_row = get_num_row('reviews', "col_id='$col_id'");

    if ($check_row != 0) {

        $get_data = fetch_data('reviews', '*', "col_id='$col_id'");
        $get_f = $get_data['data'];


        delete_single_img('reviews', "col_id='$col_id'", 'file', '../files/reviews/');

        $delete = "DELETE FROM `reviews` WHERE col_id = '$col_id'";
        $response_arr = array();
        if (mysqli_query($conn, $delete)) {
            array_push($response_arr, 'true', 'Data Deleted Successfully', '#');
        } else {
            array_push($response_arr, 'false', 'Failed To Delete Data', '#');
        }
    } else {
        array_push($response_arr, 'false', 'Failed To Delete Data', '#');
    }


    echo json_encode($response_arr);
}


if (isset($_POST['change_ven_status'])) {

    $response_arr = array();

    $table = realEscape('table');
    $col_id = realEscape('col_id');

    $update = "`ven_status` = 'Verified'";
    if (update_data($table, $update, "col_id='$col_id'")) {
        array_push($response_arr, 'true', 'Product verified successfully', '');
    } else {
        array_push($response_arr, 'false', 'Product not verified', '#');
    }

    echo json_encode($response_arr);
}




// <!-- ========== Start sub category Description Section ========== -->
if (isset($_POST['isset_sub_cat_description'])) {

    $category = realEscape('category');
    $sub_cat = realEscape('sub_cat');
    $short_desc = htmlentities(realEscape('short_desc'));
    $whoshouldwear =  htmlentities(realEscape('whoshouldwear'));
    $benefits = htmlentities(realEscape('benefit'));
    $quality_price = htmlentities(realEscape('quality_price'));

    $response_arr = array();

    if (get_num_row('sub_category_details', "sub_cat_id='$sub_cat'") == 0) {
        $insert_col = "`cat_id`, `sub_cat_id`, `short_des`, `whoshouldwear`, `benefits`, `quality_price`";
        $insert_val = "'$category','$sub_cat','$short_desc','$whoshouldwear','$benefits','$quality_price'";
        if (insert('sub_category_details', $insert_col, $insert_val)) {
            array_push($response_arr, 'true', 'Sub Category Detail Description Inserted Successfully.');
        } else {
            array_push($response_arr, 'false', 'Failed to Insert the Sub Category Details ');
        }
    } else {
        array_push($response_arr, 'false', 'Sub Category Description is Already Inserted');
    }

    echo json_encode($response_arr);
}


if (isset($_POST['isset_update_sub_cat_description'])) {

    $col_id = realEscape('col_id');
    $category = realEscape('category');
    $sub_cat = realEscape('sub_cat');
    $short_desc = htmlentities(realEscape('short_desc'));
    $whoshouldwear =  htmlentities(realEscape('whoshouldwear'));
    $benefits = htmlentities(realEscape('benefit'));
    $quality_price = htmlentities(realEscape('quality_price'));

    $response_arr = array();


    $updatable_fields_sub_category_details = "
    `cat_id`='$category',
    `sub_cat_id`='$sub_cat',
    `short_des`='$short_desc',
    `whoshouldwear`='$whoshouldwear',
    `benefits`='$benefits',
    `quality_price`='$quality_price'
    ";

    if (get_num_row('sub_category_details', "sub_cat_id='$sub_cat'") != 0) {
        if (update_data('sub_category_details', $updatable_fields_sub_category_details, "col_id='$col_id'")) {
            array_push($response_arr, 'true', 'Sub Category Detail Description Updated Successfully.');
        } else {
            array_push($response_arr, 'false', 'Failed to Update the Sub Category Details ');
        }
    } else {
        array_push($response_arr, 'false', 'Unable To Update the Sub Category Details');
    }

    echo json_encode($response_arr);
}
// <!-- ========== End sub category Description Section ========== -->

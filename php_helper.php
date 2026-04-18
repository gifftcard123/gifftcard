    <?php
    require('connection.php');

    date_default_timezone_set('asia/kolkata');

    $conection = $conn;

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';

    // ---------------------- File upload start ------------------------
    require 'phpspreadsheet/vendor/autoload.php';

    use PhpOffice\PhpSpreadsheet\Spreadsheet;
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
    use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
    // ---------------------- File upload end ------------------------


    function get_state()
    {
        $states  = array(
            'Andhra Pradesh',
            'Arunachal Pradesh',
            'Assam',
            'Bihar',
            'Chhattisgarh',
            'Goa',
            'Gujarat',
            'Haryana',
            'Himachal Pradesh',
            'Jammu & Kashmir',
            'Jharkhand',
            'Karnataka',
            'Kerala',
            'Madhya Pradesh',
            'Maharashtra',
            'Manipur',
            'Meghalaya',
            'Mizoram',
            'Nagaland',
            'Odisha',
            'Punjab',
            'Rajasthan',
            'Sikkim',
            'Tamil Nadu',
            'Tripura',
            'Uttarakhand',
            'Uttar Pradesh',
            'West Bengal',
            'Andaman & Nicobar',
            'Chandigarh',
            'Dadra and Nagar Haveli',
            'Daman & Diu',
            'Delhi',
            'Lakshadweep',
            'Puducherry'
        );

        $str = "";
        for ($i = 0; $i < count($states); $i++) {
            $str .= "<option value='$states[$i]'>$states[$i]</option>";
        }
        return $str;
    }


   function send_mail($receiver, $body, $sub)
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        require_once __DIR__ . '/env.php';

        $mail->Host = env_value('SMTP_HOST', 'smtp.zoho.in');
        $mail->SMTPAuth = true;
        $mail->Username = env_value('SMTP_USER');
        $mail->Password = env_value('SMTP_PASS');
        $mail->SMTPSecure = 'tls';
        $mail->Port       = (int) env_value('SMTP_PORT', '587');

        $mail->SetFrom(env_value('SMTP_FROM_EMAIL'), env_value('SMTP_FROM_NAME', 'Giftcard'));
        $mail->addAddress($receiver);

        $mail->isHTML(true);
        $mail->Subject = $sub;
        $mail->Body    = $body;
        $mail->CharSet = 'UTF-8';

        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        $mail->send();
        return true;

    } catch (Exception $e) {
        // echo "Mailer Error: {$mail->ErrorInfo}";
        return false;
    }
}

    // function send_mail($receiver, $body, $sub)
    // {
    //     $mail = new PHPMailer();
    //     // $mail->SMTPDebug=3;
    //     $mail->IsSMTP();
    //     $mail->SMTPAuth = true;
    //     $mail->Host = "smtp.gmail.com";
    //     $mail->Port = "465";
    //     $mail->IsHTML(true);
    //     $mail->CharSet = 'UTF-8';
    //     $mail->Username = "testinglifeinfotech@gmail.com";
    //     $mail->Password = "rawvcmvearakmkir";
    //     $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    //     $mail->SetFrom("testinglifeinfotech@gmail.com", "Khatri");
    //     $mail->Subject = $sub;
    //     $mail->Body = $body;
    //     $mail->AddAddress($receiver);
    //     $mail->SMTPOptions = array('ssl' => array(
    //         'verify_peer' => false,
    //         'verify_peer_name' => false,
    //         'allow_self_signed' => false
    //     ));
    //     if (!$mail->Send()) {
    //         return false;
    //     } else {
    //         return true;
    //     }
    // }


    // ---------------------------- Message Function Start--------------------
    function  SuccessFun($Message)
    {
        echo "
            <div class='alert alert-success alert-dismissible fade show' role='alert'>
            <strong>$Message</strong>  
            <button type='button' class='close' data-dismiss='alert' aria-label='Close'>&times;</button>
           </div>
            
            ";
        echo "<script>
                if (window.history.replaceState) {
                window.history.replaceState(null, null, window.location.href)
                }
                </script>";
    }
    function  DangerFun($Message)
    {
        echo "
            <div class='alert alert-danger alert-dismissible fade show' role='alert'>
            <strong>$Message</strong>  
            <button type='button' class='close' data-dismiss='alert' aria-label='Close'>&times; </button>
          
            </div>
            ";
        echo "<script>
                if (window.history.replaceState) {
                window.history.replaceState(null, null, window.location.href)
                }
                </script>";
    }

    // ---------------------------- Message Function end--------------------

    function ImportFiles($file_tmp)
    {
        $inputFileNamePath = $file_tmp;
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($inputFileNamePath);
        $data = $spreadsheet->getActiveSheet()->toArray();

        return $data;
    }


    function remove_empty_cell(array $data)
    {
        for ($i = count($data) - 1; $i >= 0; $i--) {
            $check = implode('', $data[$i]);
            if (empty($check)) {
                unset($data[$i]);
            }
        }
        return array_values($data);
    }

    // -------------------------------- Go back Start ----------------------
    function goback($id)
    {
        if (!isset($id)) {
            echo "<script>window.history.back()</script>";
        }
    }
    // -------------------------------- Go back end----------------------

    // ----------------------------------- Real_escape string start-------------
    function realEscape($data)
    {
        global $conection;
            return mysqli_real_escape_string($conection, trim($data));
    }

    // ----------------------------------- Real_escape string end-------------

    // <!-- ========== EchoPre Code  Start Section ========== -->
    function EchoPre($data)
    {
        echo "<pre>";
        print_r($data);
        echo "</pre>";
    }
    // <!-- ========== EchoPre Code  End Section ========== -->

function get_row($table, $where) {
    global $conection;
    $query = "SELECT * FROM $table WHERE $where LIMIT 1";
    $result = mysqli_query($conection, $query);
    return mysqli_fetch_assoc($result);
}

function update($table, $set, $where) {
    global $conection;
    $sql = "UPDATE $table SET $set WHERE $where";
    return mysqli_query($conection, $sql);
}
    // -----------------Some Pre-Defined Files Formate Array----------------

    $pdf_format = ['pdf', 'PDF'];
    $docx_format = ['docx', 'DOCX'];
    $excel = ['xls', 'xlsx'];
    $img_format = ['jpg', 'JPG', 'jpeg', 'JPEG', 'png', 'PNG', 'gif', 'GIF', 'tif', 'tiff', 'webp'];
    $img_pdf_format = ['pdf', 'PDF', 'jpg', 'JPG', 'jpeg', 'JPEG', 'png', 'PNG', 'gif', 'GIF', 'tif', 'tiff', 'webp'];
    function file_format($file, array $file_format)
    {
        $get_file_ext = pathinfo($file, PATHINFO_EXTENSION);

        if (!in_array($get_file_ext, $file_format)) {
            return false;
        } else {
            return true;
        }
    }

    function new_fileName($file_name)
    {
        $new_file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $new_name = substr(md5($file_name) . mt_rand(1000, 10000), 22) . '.' . $new_file_ext;
        return $new_name;
    }


    //    ------------------------------------------ Delete Start------------------  
    function delete_single($table, $where)
    {
        global $conection;
        $delete = "DELETE FROM `$table` WHERE  $where";
        if (mysqli_query($conection, $delete)) {
            return true;
        } else {
            return false;
        }
    }





    function delete_single_with_file($table_name, $where, array $file_arr, $path)
    {

        global $conection;

        $Delete = "DELETE FROM `$table_name` WHERE $where";
        $Select = "SELECT * FROM `$table_name` WHERE $where";

        $query = mysqli_query($conection, $Select);
        $Row = mysqli_num_rows($query);
        $fetch_data = mysqli_fetch_assoc($query);
        if ($Row != 0) {
            if (mysqli_query($conection, $Delete)) {
                $select_again = "SELECT * FROM `$table_name` WHERE $where";
                $query_again = mysqli_query($conection, $select_again);
                $Check_row = mysqli_num_rows($query_again);
                if ($Check_row == 0) {

                    for ($j = 0; $j < count($file_arr); $j++) {
                        if (file_exists($path . $fetch_data[$file_arr[$j]])) {
                            unlink($path . $fetch_data[$file_arr[$j]]);
                        }
                    }
                    return true;
                } else {
                    return false;
                }
            } else {
                return false;
            }
        } else {
            return false;
        }
    }




    function delete_multiple_with_file($table_name, array $col_ids, array $file_arr, $path)
    {
        //    add '/' in the path at last 

        global $conection;
        $success = 0;
        for ($i = 0; $i < count($col_ids); $i++) {
            $Delete = "DELETE FROM `$table_name` WHERE col_id = '$col_ids[$i]'";
            $Select = "SELECT * FROM `$table_name` WHERE col_id = '$col_ids[$i]'";

            $query = mysqli_query($conection, $Select);
            $Row = mysqli_num_rows($query);
            $fetch_data = mysqli_fetch_assoc($query);
            if ($Row != 0) {
                if (mysqli_query($conection, $Delete)) {
                    $select_again = "SELECT * FROM `$table_name` WHERE col_id = '$col_ids[$i]'";
                    $query_again = mysqli_query($conection, $select_again);
                    $Check_row = mysqli_num_rows($query_again);
                    if ($Check_row == 0) {
                        $success++;
                        for ($j = 0; $j < count($file_arr); $j++) {
                            if (file_exists($path . $fetch_data[$file_arr[$j]])) {
                                unlink($path . $fetch_data[$file_arr[$j]]);
                            }
                        }
                    }
                }
            }
        }


        if ($success == 0) {

            DangerFun('Failed To Delete Data');
        } else {
            SuccessFun('Total ' . $success . ' Data Deleted Successfully');
        }
    }


    function delete_single_img($table, $where, $column, $path)
    {
        global  $conection;

        $get_data = fetch_data($table, '*', $where);
        $get_r = $get_data['row'];
        $get_f = $get_data['data'];

        $img = $get_f[0][$column];

        if ($img != '') {
            if (file_exists($path . $img)) {
                unlink($path . $img);
            }
        }
    }

    function delete_multiple_img($table, $where, $column, $path)
    {
        $get_data = fetch_data($table, '*', $where);
        $get_r = $get_data['row'];
        $get_f = $get_data['data'];

        for ($i = 0; $i < $get_r; $i++) {
            $img = $get_f[$i][$column];

            if ($img != '') {
                if (file_exists($path . $img)) {
                    unlink($path . $img);
                }
            }
        }
    }

    function delete_json_type_img($table, $where, $column, $path)
    {
        global  $conection;

        $get_data = fetch_data($table, '*', $where);
        $get_r = $get_data['row'];
        $get_f = $get_data['data'];

        $img = $get_f[0][$column];
        $json_img = json_decode($img, true);

        for ($i = 0; $i < count($json_img); $i++) {

            if (file_exists($path . $json_img[$i])) {
                unlink($path . $json_img[$i]);
            }
        }
    }



    function delete_search_key($table, $where)
    {
        global  $conection;

        $get_r =  get_num_row($table, $where);
        if ($get_r != 0) {
            if (delete_single($table, $where)) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    //  ------------------------------------------ Delete End------------------  

    //   ---------------------------- Uid generator start-------------------------

    function uid_generator()
    {

        $gen_uid = strtoupper(substr(md5(mt_rand(10000, 10000000000)), 22));
        return $gen_uid;
    }

    function check_uid_availibility($uid, $table, $col)
    {
        global $conection;
        $check_uid = "SELECT * FROM `$table` where `$col` = '$uid'";
        $check_uid_q = mysqli_query($conection, $check_uid);
        $check_uid_r = mysqli_num_rows($check_uid_q);

        if ($check_uid_r != 0) {
            return false;
        } else {
            return true;
        }
    }
    //   ---------------------------- Uid generator end-------------------------


    // --------------------------------------- Indian Number System start--------------------------------
    function IND_num_format($number)
    {
        $decimal = (string)($number - floor($number));
        $money = floor($number);
        $length = strlen($money);
        $delimiter = '';
        $money = strrev($money);

        for ($i = 0; $i < $length; $i++) {
            if (($i == 3 || ($i > 3 && ($i - 1) % 2 == 0)) && $i != $length) {
                $delimiter .= ',';
            }
            $delimiter .= $money[$i];
        }

        $result = strrev($delimiter);
        $decimal = preg_replace("/0\./i", ".", $decimal);
        $decimal = substr($decimal, 0, 3);

        if ($decimal != '0') {
            $result = $result . $decimal;
        }

        return $result;
    }
    // --------------------------------------- Indian Number System end--------------------------------

    function get_num_row($table, $where)
    {
        global $conection;

        $select_data = mysqli_query($conection, "SELECT * FROM `$table` where $where");
        $get_row = mysqli_num_rows($select_data);
        return $get_row;
    }


    function insert($table, $col_name, $values)
    {
        global $conection;

        $insert_data = "INSERT INTO `$table` ($col_name) VALUES ($values)";
        if (mysqli_query($conection, $insert_data)) {
            return true;
        } else {
            return false;
        }
    }



    function fetch_data($table, $fields = '*', $conditions = '1=1')
    {
        global $conection;
        $select_data = mysqli_query($conection, "SELECT $fields FROM `$table` where $conditions");
        $get_row = mysqli_num_rows($select_data);

        $data = array();

        while ($get_data = mysqli_fetch_assoc($select_data)) {
            array_push($data, $get_data);
        }


        return array("row" => $get_row, "data" => $data);
    }



    function update_image($table, $field, $where, $path, $unlink_img, $img, $img_tmp)
    {
        global $conection;
        $update = "UPDATE `$table` SET $field Where $where";

        if (mysqli_query($conection, $update)) {
            move_uploaded_file($img_tmp, $path . $img);
            if ($unlink_img != '') {
                if (file_exists($path . $unlink_img)) {
                    unlink($path . $unlink_img);
                }
            }

            return true;
        } else {
            return false;
        }
    }


    function update_data($table, $field, $where)
    {
        global $conection;
        $update = "UPDATE `$table` SET $field Where $where";
        if (mysqli_query($conection, $update)) {
            return true;
        } else {
            return false;
        }
    }



    function back_btn($href, $btntext)
    {
        echo "<a href='$href' class='text-decoration-none font-weight-bold back-btn text-uppercase'><i class='fas fa-arrow-left'></i> $btntext</a>";
    }


    function Navigation()
    {
        global $conection;
        $get_data = fetch_data('navigation', '*', "1=1");
        $get_f = $get_data['data'];
        $get_r = $get_data['row'];
        $str = "";
        for ($i = 0; $i < $get_r; $i++) {
            $nav_id = $get_f[$i]['nav_id'];
            $nav_name = $get_f[$i]['nav_name'];
            $str .= "<option value='$nav_id'>$nav_name</option> ";
        }

        return $str;
    }

    function get_category()
    {

        $str = "";
        $get_data = fetch_data('product_category', '*', '1=1');
        $get_f = $get_data['data'];
        $get_r = $get_data['row'];
        for ($i = 0; $i < $get_r; $i++) {
            $value = $get_f[$i]['cat_name'];
            $cat_id = $get_f[$i]['cat_id'];
            $str .= "<option value='$cat_id'> $value</option>";
        }

        return $str;
    }
    function get_blog_category()
    {

        $str = "";
        $get_data = fetch_data('blog_category', '*', '1=1');
        $get_f = $get_data['data'];
        $get_r = $get_data['row'];
        for ($i = 0; $i < $get_r; $i++) {
            $value = $get_f[$i]['cat_name'];
            $cat_id = $get_f[$i]['cat_id'];
            $str .= "<option value='$cat_id'> $value</option>";
        }

        return $str;
    }



    function return_table_name($nav)
    {
        $arr = ['1' => 'home', '2' => 'products', '3' => 'rudraksha', '4' => 'yantra_mala', '5' => 'jewellery'];

        return $arr[$nav];
    }



    function get_navigation_name($nav_id)
    {
        $get_data =  fetch_data('navigation', '*', "nav_id='$nav_id'");
        $get_f = $get_data['data'];
        if ($get_data['row'] != 0) {
            $nav_name = $get_f[0]['nav_name'];
        } else {
            $nav_name = "Not Found";
        }
        return $nav_name;
    }

    function get_category_name($cat_id)
    {
        $get_data =  fetch_data('product_category', '*', "cat_id='$cat_id'");
        $get_f = $get_data['data'];
        if ($get_data['row'] != 0) {
            $name = $get_f[0]['cat_name'];
        } else {
            $name = "Not Found";
        }
        return $name;
    }

    function get_size_system_name($size_system_id)
    {
        $get_data =  fetch_data('size_system', '*', "size_system_id='$size_system_id'");
        $get_f = $get_data['data'];
        if ($get_data['row'] != 0) {
            $name = $get_f[0]['size_system_name'];
        } else {
            $name = "Not Found";
        }
        return $name;
    }


    function get_blog_category_name($cat_id)
    {
        $get_data =  fetch_data('blog_category', '*', "cat_id='$cat_id'");
        $get_f = $get_data['data'];
        $name = $get_f[0]['cat_name'];
        return $name;
    }
    function get_sub_category_name($sub_cat_id)
    {
        $get_data =  fetch_data('sub_category', '*', "sub_cat_id='$sub_cat_id'");
        $get_f = $get_data['data'];
        if ($get_data['row'] != 0) {
            $name = $get_f[0]['sub_cat_name'];
        } else {
            $name = "Not Found";
        }

        return $name;
    }
    function product_name($table, $pro_id)
    {
        $get_data =  fetch_data($table, '*', "product_id='$pro_id'");
        $get_f = $get_data['data'];
        $name = $get_f[0]['name'];
        return $name;
    }


    function get_header_navigation($nav_id, $href)
    {
        global $conection;
        $get_cat_data = fetch_data('product_category', '*', "nav_id='$nav_id'");
        $get_cat_r = $get_cat_data['row'];
        $get_cat_f = $get_cat_data['data'];

        for ($i = 0; $i < $get_cat_r; $i++) {
            $get_cat_id = $get_cat_f[$i]['cat_id'];
            $get_cat_name = $get_cat_f[$i]['cat_name'];

            echo "<div class='col-lg-4'><a href='#' class='nolink'>$get_cat_name</a>
                    <ul class='submenu'>
            ";

            $get_sub_cat_data = fetch_data('sub_category', '*', "nav_id='$nav_id' and cat_id='$get_cat_id'");
            $get_sub_cat_f = $get_sub_cat_data['data'];
            $get_sub_cat_r = $get_sub_cat_data['row'];

            for ($j = 0; $j < $get_sub_cat_r; $j++) {
                $sub_cat_id = $get_sub_cat_f[$j]['sub_cat_id'];
                $sub_cat_name = $get_sub_cat_f[$j]['sub_cat_name'];
                echo "
                  <li><a href='$href?sub_cat_id=$sub_cat_id'>$sub_cat_name</a></li>
                  ";
            }

            echo "
              </ul>
            </div>
            ";
        }
    }
function get_unique_brand_categories($href)
{
    global $conection;

    $sql = "SELECT Category FROM brands WHERE Category IS NOT NULL AND Category != ''";
    $result = mysqli_query($conection, $sql);

    $allCategories = [];

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $categoryData = trim($row['Category']);

            // Try to decode JSON
            $decoded = json_decode($categoryData, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                // Valid JSON array
                foreach ($decoded as $c) {
                    $allCategories[] = trim($c);
                }
            } else {
                // Not JSON — treat as comma-separated list
                $parts = explode(',', $categoryData);
                foreach ($parts as $c) {
                    $allCategories[] = trim($c);
                }
            }
        }
    }

    // Remove duplicates & empty values
    $uniqueCategories = array_unique(array_filter($allCategories));

    echo "<div class='col-lg-4'>
            <ul class='submenu'>";

    if (!empty($uniqueCategories)) {
        foreach ($uniqueCategories as $category) {
            $category_safe = htmlspecialchars($category);
            $category_name = ucfirst(str_replace('_', ' ', $category));
            echo "<li><a href='{$href}?category={$category_safe}'>{$category_name}</a></li>";
        }
    } else {
        echo "<li>No Categories Found</li>";
    }

    echo "  </ul>
          </div>";
}




    function get_header_navigation_yantra_mala($nav_id, $href)
    {
        global $conection;
        $get_cat_data = fetch_data('product_category', '*', "nav_id='$nav_id'");
        $get_cat_r = $get_cat_data['row'];
        $get_cat_f = $get_cat_data['data'];
        // EchoPre($get_cat_f);


        for ($i = 0; $i < $get_cat_r; $i++) {
            $get_cat_id = $get_cat_f[$i]['cat_id'];
            $get_cat_name = $get_cat_f[$i]['cat_name'];
            // EchoPre($get_cat_name);

            echo "
             <div class='col-lg-6'>
             <div class='megamenu-wrap'>
                <h5 class='megamenu-title' style='text-align:center;'>$get_cat_name</h5>
                <ul class='megamenu-list'>
                <div class='row'>
            ";

            $get_sub_cat_data = fetch_data('sub_category', '*', "nav_id='$nav_id' and cat_id='$get_cat_id'");
            $get_sub_cat_f = $get_sub_cat_data['data'];
            $get_sub_cat_r = $get_sub_cat_data['row'];

            for ($j = 0; $j < $get_sub_cat_r; $j++) {
                $sub_cat_id = $get_sub_cat_f[$j]['sub_cat_id'];
                $sub_cat_name = $get_sub_cat_f[$j]['sub_cat_name'];
                echo "
                <div class='col-lg-6'>
                <li><a href='$href?sub_cat_id=$sub_cat_id'>$sub_cat_name</a></li>
                </div>
                  ";
            }

            echo "</div>
            </ul>
            </div>
         </div>
            ";
        }
    }


    function get_header_navigation_without_mega_menu($nav_id, $href)
    {
        $get_cat_data = fetch_data('product_category', '*', "nav_id='$nav_id'");
        $get_cat_r = $get_cat_data['row'];
        $get_cat_f = $get_cat_data['data'];


        for ($i = 0; $i < $get_cat_r; $i++) {
            $get_cat_id = $get_cat_f[$i]['cat_id'];
            $get_cat_name = $get_cat_f[$i]['cat_name'];

            $get_sub_cat_data = fetch_data('sub_category', '*', "nav_id='$nav_id' and cat_id='$get_cat_id'");
            $get_sub_cat_f = $get_sub_cat_data['data'];
            $get_sub_cat_r = $get_sub_cat_data['row'];

            for ($j = 0; $j < $get_sub_cat_r; $j++) {
                $sub_cat_id = $get_sub_cat_f[$j]['sub_cat_id'];
                $sub_cat_name = $get_sub_cat_f[$j]['sub_cat_name'];
                echo "
                  <li><a href='$href?sub_cat_id=$sub_cat_id'>$sub_cat_name</a></li>
                  ";
            }
        }
    }


    function get_header_navigation_without_subcategory($nav_id, $href)
    {
        $get_cat_data = fetch_data('product_category', '*', "nav_id='$nav_id'");
        $get_cat_r = $get_cat_data['row'];
        $get_cat_f = $get_cat_data['data'];
        for ($i = 0; $i < $get_cat_r; $i++) {
            $get_cat_id = $get_cat_f[$i]['cat_id'];
            $get_cat_name = $get_cat_f[$i]['cat_name'];
            echo "<li><a href='$href?cat_id=$get_cat_id'>$get_cat_name</a></li>";
        }
    }


    function get_mobile_navigation($nav_id, $href)
    {
        global $conection;
        $get_cat_data = fetch_data('product_category', '*', "nav_id='$nav_id'");
        $get_cat_r = $get_cat_data['row'];
        $get_cat_f = $get_cat_data['data'];

        for ($i = 0; $i < $get_cat_r; $i++) {
            $get_cat_id = $get_cat_f[$i]['cat_id'];
            $get_cat_name = $get_cat_f[$i]['cat_name'];

           
            $get_sub_cat_data = fetch_data('sub_category', '*', "nav_id='$nav_id' and cat_id='$get_cat_id'");
            $get_sub_cat_f = $get_sub_cat_data['data'];
            $get_sub_cat_r = $get_sub_cat_data['row'];

            for ($j = 0; $j < $get_sub_cat_r; $j++) {
                $sub_cat_id = $get_sub_cat_f[$j]['sub_cat_id'];
                $sub_cat_name = $get_sub_cat_f[$j]['sub_cat_name'];
                echo "
                  <li class='category-link category-item'><a href='$href?sub_cat_id=$sub_cat_id'>$sub_cat_name</a></li>
                  ";
            }

           
        }
    }



    function percentage_calculator($actual_price, $discount)
    {

        $discount_amount = (floatval($actual_price) * floatval($discount))  / 100;
        $price_after_discount = ceil(($actual_price - $discount_amount));
        return $price_after_discount;
    }

    function get_add_to_cart_path($nav_id)
    {
        $arr = ['1' => 'index.php', '2' => 'product.php', '3' => 'cart-rudraksha.php', '4' => 'cart-yantra_mala.php', '5' => 'cart-jewellery.php'];

        return $arr[$nav_id];
    }


    function sub_cat_product_details($sub_cat_id)
    {
        global $conection;
        // -------------- getting subcategory data -----------
        //$get_sub_cat_data = fetch_data('sub_category', '*', "sub_cat_id='$sub_cat_id'");
        //$get_sub_cat_r = $get_sub_cat_data['row'];
        //$get_sub_cat_f = $get_sub_cat_data['data'];
        // EchoPre($get_sub_cat_data);
        //$get_nav_id = $get_sub_cat_f[0]['nav_id'];
        //$get_cat_id = $get_sub_cat_f[0]['cat_id'];
        //$get_sub_cat_name = $get_sub_cat_f[0]['sub_cat_name'];

        // --------------------- getting table name ------------------
        //$get_table_name = return_table_name($get_nav_id);
        // ---------------------getting product datails---------------
        $get_product_data = fetch_data("brands", "*", "Category LIKE '%$sub_cat_id%'", "ORDER BY CAST(sort_order AS UNSIGNED) ASC");
        // EchoPre($get_product_data);
        $get_product_r = $get_product_data['row'];
        $get_product_f = $get_product_data['data'];
        // EchoPre($get_product_f);

        //$get_img_path = product_img_path($get_nav_id);
        //$cart_path = get_add_to_cart_path($get_nav_id);
        // ---------------------- array to store product data ---------
        $product_arr = array();
        $j = 0;
        for ($i = 0; $i < $get_product_r; $i++) {
            $get_pro_name = $get_product_f[$i]['BrandName'];
            $get_pro_id = $get_product_f[$i]['BrandCode'];
            $get_pro_main_pic = $get_product_f[$i]['Images'];
            $get_pro_customer_dis = $get_product_f[$i]['customer_dis'];
            $get_pro_discount_j_str = $get_product_f[$i]['Discount'];
            $get_pro_new_pic = $get_product_f[$i]['main_pic'];
            $get_pro_sort_order = $get_product_f[$i]['sort_order'];

            //$first_price = $get_pro_price_j_str;
            //$first_discount = $get_pro_discount_j_str;


            //$price_after_discount = percentage_calculator($first_price, $first_discount);

            $product_arr[$i]['BrandName'] = $get_pro_name;
            $product_arr[$i]['BrandCode'] = $get_pro_id;
            $product_arr[$i]['Images'] = $get_pro_main_pic;
            $product_arr[$i]['customer_dis'] = $get_pro_customer_dis;
            $product_arr[$i]['Discount'] = $get_pro_discount_j_str;
            $product_arr[$i]['main_pic'] = $get_pro_new_pic;
            //$product_arr[$i]['short_des'] = $get_pro_short_des;
            $product_arr[$i]['sort_order'] = $get_pro_sort_order;
            //$product_arr[$i]['path'] = $get_img_path;
            //$product_arr[$i]['cart_path'] = $cart_path;

            $j = $i;
        }

        // EchoPre($product_arr);

        $get_define_sub_cat  = fetch_data('define_sub_category', '*', "sub_cat_id='$sub_cat_id'");

        if ($get_define_sub_cat['row'] != 0) {
            foreach ($get_define_sub_cat['data'] as $get_define_sub_cat_f) {
                $get_define_sub_cat_pro_id = $get_define_sub_cat_f['product_id'];
                $get_define_sub_cat_nav_id = $get_define_sub_cat_f['nav_id'];
                $get_define_table_name = return_table_name($get_define_sub_cat_nav_id);
                $get_def_path = product_img_path($get_define_sub_cat_nav_id);
                $def_cart_path = get_add_to_cart_path($get_define_sub_cat_nav_id);
                $get_def_pro_data = fetch_data($get_define_table_name, '*', "product_id='$get_define_sub_cat_pro_id'");

                if ($get_def_pro_data['row'] != 0) {

                    $get_def_pro_data_f =  $get_def_pro_data['data'];
                    $get_def_pro_name = $get_def_pro_data_f[0]['name'];
                    $get_def_pro_id = $get_def_pro_data_f[0]['product_id'];
                    $get_def_pro_main_pic = $get_def_pro_data_f[0]['main_pic'];
                    $get_def_pro_price_j_str = $get_def_pro_data_f[0]['price'];
                    $get_def_pro_discount_j_str = $get_def_pro_data_f[0]['discount'];
                    $get_def_pro_short_des = $get_def_pro_data_f[0]['short_des'];
                    $get_def_pro_wholesale = $get_def_pro_data_f[0]['wholesale'];
                    if ($get_define_sub_cat_nav_id == 5) {
                        $def_price_arr = json_decode($get_def_pro_price_j_str, true);
                        $def_discount_arr = json_decode($get_def_pro_discount_j_str, true);

                        $def_first_price = $def_price_arr['0.5'];
                        $def_first_discount = $def_discount_arr['0.5'];
                    } else {
                        $def_first_price = $get_def_pro_price_j_str;
                        $def_first_discount = $get_def_pro_discount_j_str;
                    }

                    $def_price_after_discount = percentage_calculator($def_first_price, $def_first_discount);

                    $product_arr[$j]['name'] = $get_def_pro_name;
                    $product_arr[$j]['product_id'] = $get_def_pro_id;
                    $product_arr[$j]['main_pic'] = $get_def_pro_main_pic;
                    $product_arr[$j]['price'] = $def_first_price;
                    $product_arr[$j]['discount'] = $def_first_discount;
                    $product_arr[$j]['price_after_discount'] = $def_price_after_discount;
                    $product_arr[$j]['short_des'] = $get_def_pro_short_des;
                    $product_arr[$j]['wholesale'] = $get_def_pro_wholesale;
                    $product_arr[$j]['path'] = $get_def_path;
                    $product_arr[$j]['cart_path'] = $def_cart_path;
                }
                $j++;
            }
        }
        usort($product_arr, function ($a, $b) {
        return intval($a['sort_order']) <=> intval($b['sort_order']);
        });
        return $product_arr;
    }


    function get_location()
    {
        global $conection;
        $get_data = fetch_data('location', '*', '1 order by state asc');
        $get_f = $get_data['data'];
        $str = "";
        for ($i = 0; $i < count($get_f); $i++) {
            $state = $get_f[$i]['state'];
            $city = $get_f[$i]['city'];
            $region = $get_f[$i]['region'];
            $pin = $get_f[$i]['pincode'];
            $str .= "<label for='s$i'><input type='checkbox' class='mul-check' value='$pin'  id='s$i' /> $state, $city, $region, $pin</label>";
        }

        return $str;
    }


    function get_ship_slot()
    {
        global $conection;
        $get_data = fetch_data('ship_slot', '*', '1 order by slot asc');
        $get_f = $get_data['data'];
        $str = "";

        for ($i = 0; $i < count($get_f); $i++) {
            $slot = $get_f[$i]['slot'];
            $slot_id = $get_f[$i]['col_id'];

            $str .= "<option value='$slot_id'>$slot</option>";
        }

        return $str;
    }

    function redirect($url)
    {
        echo "<script>window.location.href='$url'</script>";
    }


    function show_date($date)
    {
        return  date_format(date_create($date), 'd-M-Y');
    }
    function show_time($date)
    {
        return  date_format(date_create($date), 'g:i A');
    }


    function slot_name($slot_id)
    {
        $get_data = fetch_data('ship_slot', "*", "col_id='$slot_id'");
        $get_f = $get_data['data'];
        return $get_f[0]['slot'];
    }
    function time_slot($slot_id)
    {
        $get_data = fetch_data('time_slot', "*", "col_id='$slot_id'");
        $get_f = $get_data['data'];
        $time = $get_f[0]['time_from'] . ' - ' . $get_f[0]['time_to'];
        return $time;
    }


    function product_img_path($nav_id)
    {
        $arr = ['1' => 'home', '2' => 'products', '3' => 'rudraksha', '4' => 'yantra_mala', '5' => 'jewellery'];

        return $arr[$nav_id];
    }

    function get_more_category()
    {

        $str = "";
        $get_data = fetch_data('more_category', '*', '1=1');
        $get_f = $get_data['data'];
        $get_r = $get_data['row'];
        for ($i = 0; $i < $get_r; $i++) {
            $value = $get_f[$i]['cat_name'];
            $cat_id = $get_f[$i]['m_cat_id'];
            $str .= "<option value='$cat_id'> $value</option>";
        }

        return $str;
    }

    function get_more_category_name($cat_id)
    {
        $get_data =  fetch_data('more_category', '*', "m_cat_id='$cat_id'");
        $get_f = $get_data['data'];
        $name = $get_f[0]['cat_name'];
        return $name;
    }


    function show_review($pro_id)
    {
        $get_review_data = fetch_data('reviews', "*", "product_id = '$pro_id'");
        if ($get_review_data['row'] != 0) {
            foreach ($get_review_data['data'] as $key => $get_review_data_f) {
                $name = $get_review_data_f['name'];
                $email = $get_review_data_f['email'];
                $stars = $get_review_data_f['stars'];
                $review_percentage = ($stars * 20);
                $comment = $get_review_data_f['comment'];
                $file = $get_review_data_f['file'];
                $date = $get_review_data_f['date'];
                $reply = $get_review_data_f['reply'];
                $reply_date = $get_review_data_f['reply_date'];


                if ($file != '') {
                    $Img = "<img src='files/reviews/$file' alt='review'>";
                } else {
                    $Img = '';
                }

                $str = "";

                $str .= "  <div class='reply-comment-wrap'><div class='reply-comment-item'>
                                            <div class='user'>
                                                <div class='image'>
                                                   $Img
                                                </div>
                                                <div>
                                                    <h6>
                                                        <a href='#' class='link'>$name</a>
                                                    </h6>

                                                    <div class='day text-secondary-2 text-caption-1'>$date
                                                        &nbsp;&nbsp;&nbsp;-</div>
                                                </div>
                                                <div style='display:-webkit-box;margin-bottom:10px;'>
                    <div class='star-ratings'>
                        <div class='fill-ratings' style='width: $review_percentage%;'>
                            <span>★★★★★</span>
                        </div>
                        <div class='empty-ratings'>
                            <span>★★★★★</span>
                        </div>
                    </div>
                </div>
                                            </div>
                                            <p class='text-secondary'>$comment</p>
                                        </div>";
                
                if ($reply != '') {
                    $str .= "<div class='reply-comment-item type-reply'>
                    <div class='user'>
                        <div class='image'>
                            <img src='images/avatar/user-modave.jpg' alt=''>
                        </div>
                        <div>
                            <h6>
                                <a href='#' class='link'>Reply from Love Stone</a>
                            </h6>
                            <div class='day text-secondary-2 text-caption-1'>$reply_date
                                &nbsp;&nbsp;&nbsp;-</div>
                        </div>
                    </div>
                    <p class='text-secondary'>$reply</p>
                </div>";
                }

                $str .= "         
                </div>
        ";

                echo $str;
            }
        } else {
            echo "<p class='text-center p-3'>No reviews for this product</p>";
        }
    }



    function send_otp($mobileNumber, $otp, $country)
    {

        //Your authentication key
        $authKey = "20455Ak8Rpmif62cea549P15";
        //Multiple mobiles numbers separated by comma

        //Sender ID,While using route4 sender id should be 6 characters long.
        $senderId = "DEVEGO";

        //Your message to send, Add URL encoding here.
        // $message = urlencode("Test message");
        $message =  "Dear customer your OTP for registration is $otp DEVEGO";

        //Define route 
        $route = 14;
        //Prepare you post parameters
        $postData = array(
            'authkey' => $authKey,
            'mobiles' => $mobileNumber,
            'message' => $message,
            'sender' => $senderId,
            'route' => $route,
            'country' => $country,
            'response' => 'json'
        );

        //API URL
        $url = "https://login.yourbulksms.net/api/sendhttp.php";


        // init the resource
        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postData
        ));



        //Ignore SSL certificate verification
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);


        //get response

        $output = curl_exec($ch);

        //Print error if any
        if (curl_errno($ch)) {
            echo 'error:' . curl_error($ch);
        }


        curl_close($ch);
        // echo $output;

        return $output;
    }


    function get_country_with_phone()
    {


        $str = "";
        $get_data = fetch_data('country', '*', "1 order by name ASC");
        if ($get_data['row'] != 0) {
            foreach ($get_data['data'] as $data) {
                $name = $data['name'];
                $phonecode = $data['phonecode'];
                $str .= "<option value='$name'>$name</option>";
            }
        }
        return $str;
    }


    function get_country_code($country)
    {

        $get_data = fetch_data('country', '*', "name='$country'");
        if ($get_data['row'] != 0) {
            $get_data_f = $get_data['data'];
            $phone_code = $get_data_f[0]['phonecode'];
            return $phone_code;
        }
    }


    function review_calculation($pro_id)
    {
        if (get_num_row('reviews', "product_id = '$pro_id'") != 0) {

            $total_review = get_num_row('reviews', "product_id = '$pro_id'");
            $five_star = get_num_row('reviews', "product_id = '$pro_id' and stars = '5'");
            $four_star = get_num_row('reviews', "product_id = '$pro_id' and stars = '4'");
            $three_star = get_num_row('reviews', "product_id = '$pro_id' and stars = '3'");
            $two_star = get_num_row('reviews', "product_id = '$pro_id' and stars = '2'");
            $one_star = get_num_row('reviews', "product_id = '$pro_id' and stars = '1'");

            $five_star_per = round((($five_star * 100) / $total_review), 2);
            $four_star_per = round((($four_star * 100) / $total_review), 2);
            $three_star_per = round((($three_star * 100) / $total_review), 2);
            $two_star_per = round((($two_star * 100) / $total_review), 2);
            $one_star_per = round((($one_star * 100) / $total_review), 2);


            $overall_rating = round((((1 * $one_star) + (2 * $two_star) + (3 * $three_star) + (4 * $four_star) + (5 * $five_star)) / $total_review), 1);

            $overall_rating_per = round((($overall_rating * 100) / 5), 1);

            $reviews = array();

            $reviews['total_review'] = $total_review;
            $reviews['five_star'] = $five_star;
            $reviews['four_star'] = $four_star;
            $reviews['three_star'] = $three_star;
            $reviews['two_star'] = $two_star;
            $reviews['one_star'] = $one_star;
            $reviews['five_star_per'] = $five_star_per;
            $reviews['four_star_per'] = $four_star_per;
            $reviews['three_star_per'] = $three_star_per;
            $reviews['two_star_per'] = $two_star_per;
            $reviews['one_star_per'] = $one_star_per;
            $reviews['overall_rating'] = $overall_rating;
            $reviews['overall_rating_per'] = $overall_rating_per;




            return $reviews;
        } else {
            $total_review = 0;
            $five_star = 0;
            $four_star = 0;
            $three_star = 0;
            $two_star = 0;
            $one_star = 0;
            $five_star_per = 0;
            $four_star_per = 0;
            $three_star_per = 0;
            $two_star_per = 0;
            $one_star_per = 0;
            $overall_rating  = 0;
            $overall_rating_per = 0;
            $reviews = array();

            $reviews['total_review'] = $total_review;
            $reviews['five_star'] = $five_star;
            $reviews['four_star'] = $four_star;
            $reviews['three_star'] = $three_star;
            $reviews['two_star'] = $two_star;
            $reviews['one_star'] = $one_star;
            $reviews['five_star_per'] = $five_star_per;
            $reviews['four_star_per'] = $four_star_per;
            $reviews['three_star_per'] = $three_star_per;
            $reviews['two_star_per'] = $two_star_per;
            $reviews['one_star_per'] = $one_star_per;
            $reviews['overall_rating'] = $overall_rating;
            $reviews['overall_rating_per'] = $overall_rating_per;
            return $reviews;
        }
    }


    function get_coupon_price($cpn_id)
    {
        $get_data = fetch_data('discount_coupon', "*", "coupon_code='$cpn_id'");
        $get_r = $get_data['row'];
        $get_f = $get_data['data'];

        $amount = $get_f[0]['amount'];
        return $amount;
    }


    function show_slider()
    {
        $get_data = fetch_data('slider_banner', '*', "1 order by pos ASC");
        if ($get_data['row'] != 0) {
            foreach ($get_data['data'] as $data) {
                // echo "<div class='swiper-slide'> <a href='$data[link]' target = '_blank'> <img src='files/banner/$data[banner]'> </a></div>";
                echo "<div class='swiper-slide'><div class='wrap-slider'><a href='$data[link]' target='_blank'><img src='files/banner/$data[banner]' alt='fashion-slideshow'></a></div></div>";
            }
        }
    }

    function verify_captcha($gcaptcha)
    {
        $secrect = '6LdvQfYiAAAAANjhwKGClqUEct-oVPxC5WUSGgNU';
        $ip = $_SERVER['REMOTE_ADDR'];
        $url = 'https://www.google.com/recaptcha/api/siteverify?secret=' . urlencode($secrect) .  '&response=' . urlencode($gcaptcha) . '&remoteip=' . $ip;

        $api_content = file_get_contents($url);
        $api_response = json_decode($api_content);


        if ($api_response->success == true) {
            return true;
        } else {
            return false;
        }
    }


    function get_page_banner($sub_cat_id)
    {
        $get_data = fetch_data('shop_banner', '*', "sub_cat_id = '$sub_cat_id'");
        $get_r = $get_data['row'];
        if ($get_r != 0) {
            $get_f = $get_data['data'];
            $get_banner = $get_f[0]['banner'];
        } else {
            $get_banner = '';
        }
        return $get_banner;
    }


    $flower_icon_arr = ['icon-flower-1.png', 'icon-flower-2.png', 'icon-flower-3.png', 'icon-flower-4.png', 'icon-flower-5.png', 'icon-flower-6.png'];
    $anniversary_icon_arr = ['icon-flower-1.png', 'icon-birth-1.png', 'icon-cake-2.png', 'icon-gift-4.png', 'icon-flower-4.png', 'icon-choco-1.png', 'icon-cake-4.png', 'icon-flower-1.png', 'icon-gift.png'];
    function flower_icons($arr)
    {

        $icon = $arr[0];
        unset($arr[0]);
        array_push($arr, $icon);
        $arr = array_values($arr);
        return array($icon, $arr);
    }



    function total_category()
    {
        $get_data = fetch_data('product_category', '*', "1");
        $get_r = $get_data['row'];
        return $get_r;
    }
    function total_sub_category()
    {
        $get_data = fetch_data('sub_category', '*', "1");
        $get_r = $get_data['row'];
        return $get_r;
    }
    function total_reg_user()
    {
        $get_data = fetch_data('users', '*', "1");
        $get_r = $get_data['row'];
        return $get_r;
    }
    function total_top_selling()
    {
        $get_data = fetch_data('top_selling', '*', "1");
        $get_r = $get_data['row'];
        return $get_r;
    }
    function total_top_searched()
    {
        $get_data = fetch_data('top_searched', '*', "1");
        $get_r = $get_data['row'];
        return $get_r;
    }
    function total_trending()
    {
        $get_data = fetch_data('trending', '*', "1");
        $get_r = $get_data['row'];
        return $get_r;
    }


    function get_trending_top_pro($type)
    {


        if ($type == 'Trending') {
            $get_data = fetch_data('trending', '*', '1');
        } elseif ($type == 'TopSearched') {
            $get_data = fetch_data('top_searched', '*', '1');
        } elseif ($type == 'TopSelling') {
            $get_data = fetch_data('top_selling', '*', '1');
        }

        $str = "";

        $pro_data_arr = array();
        if ($get_data['row'] != 0) {
            foreach ($get_data['data'] as $data) {
                $product_id = $data['product_id'];
                $table = 'brands';

                $get_pro_data = fetch_data($table, '*', "BrandCode = '$product_id'");
                if ($get_pro_data['row'] != 0) {
                    $get_pro_data_f = $get_pro_data['data'];
                    $product_details =  $get_pro_data_f[0];

                    $sub_cat_id = $product_details['subcategory'];

                       $name = $product_details['BrandName'];
   $product_id = $product_details['BrandCode'];
   $main_pic = $product_details['Images'];
   $new_pic =  $product_details['main_pic'];
   $discount = $product_details['Discount'];
   $customer_dis = $product_details['customer_dis'];
   $look_discount = number_format($discount, 1) . '%';
   $reviews = review_calculation($product_id);
   $overall_rating_per  = $reviews['overall_rating_per'];
   $overall_rating   = $reviews['overall_rating'];
   if (!empty($new_pic)) {
    $img_src = "'files/card/$new_pic'";
} else {
    $img_src = $main_pic;
}

 if (!empty($customer_dis) && floatval($customer_dis) > 0) {
    $show_discount = "
        <div class='label-group'>
            <div class='product-label label-hot'> {$customer_dis}% OFF</div>
        </div>";
} else {
    $show_discount = "";
}

                    $str .= "<div class='product-default appear-animate' data-animation-name='fadeInRightShorter'>
                            <figure>
                                <a href='card.php?brand=$product_id'>
                                    <img src=$img_src width='280' height='280' alt='product'>
                                    <img src=$img_src width='280' height='280' alt='product'>
                                </a>
                                $show_discount
                            </figure>
                            <div class='product-details'>
                                <div class='category-list'>
                                    <a href='card.php?brand=$product_id' class='product-category'>$name</a>
                                </div>
                                <h3 class='product-title'>
                                    <a href='card.php?brand=$product_id'>Flat $customer_dis% OFF | Applicable on payment via UPI. | Use Code : BIGBASKET504</a>
                                </h3>
                               
                                <div class='product-action'>
                                    
                                    <a href='card.php?brand=$product_id' class='btn-icon btn-add-cart'><i
											class='fa fa-arrow-right'></i><span>Buy Now</span></a>
                                    
                                </div>
                            </div>
                        </div>";
                        
                        
                }
            }
        }
        return $str;
    }
    function get_trending_top_pro_by_nav($type, $my_table)
    {

        if ($type == 'Trending') {
            $get_data = fetch_data('trending', '*', "`table` = '$my_table'");
        } elseif ($type == 'TopSearched') {
            $get_data = fetch_data('top_searched', '*', "`table` ='$my_table'");
        } elseif ($type == 'TopSelling') {
            $get_data = fetch_data('top_selling', '*', "`table` = '$my_table'");
        }

        $str = "";

        $pro_data_arr = array();
        if ($get_data['row'] != 0) {
            foreach ($get_data['data'] as $data) {
                $product_id = $data['product_id'];
                $table = $data['table'];
                $get_pro_data = fetch_data($table, '*', "product_id = '$product_id'");
                if ($get_pro_data['row'] != 0) {
                    $get_pro_data_f = $get_pro_data['data'];
                    $product_details =  $get_pro_data_f[0];

                    $sub_cat_id = $product_details['subcategory'];
                    $get_sub_cat_data = fetch_data('sub_category', '*', "sub_cat_id = '$sub_cat_id'");
                    $get_sub_cat_data_f  = $get_sub_cat_data['data'];

                    $nav_id = $get_sub_cat_data_f[0]['nav_id'];
                    $sub_cat_name = $get_sub_cat_data_f[0]['sub_cat_name'];
                    $pro_cart_path =  get_add_to_cart_path($nav_id);
                    $pro_main_pic = $product_details['main_pic'];
                    $des = $product_details['short_des'];
                    $pro_name =  $product_details['name'];

                    $reviews = review_calculation($product_id);
                    $overall_rating_per  = $reviews['overall_rating_per'];
                    $overall_rating   = $reviews['overall_rating'];

                    $get_pro_price_j_str = $product_details['price'];
                    $get_pro_discount_j_str = $product_details['discount'];


                    if ($nav_id == 5) {

                        $price_arr = json_decode($get_pro_price_j_str, true);
                        $discount_arr = json_decode($get_pro_discount_j_str, true);

                        $first_price = $price_arr['0.5'];
                        $first_discount = $discount_arr['0.5'];
                    } else {
                        $first_price = $get_pro_price_j_str;
                        $first_discount = $get_pro_discount_j_str;
                    }

                    $price_after_discount = percentage_calculator($first_price, $first_discount);

                    $img_path = product_img_path($nav_id);

                    $str .= "
                    <div class='product-cart-wrap'>
                      <div class='product-img-action-wrap'>
                          <div class='product-img product-img-zoom'>
                              <a href='$pro_cart_path?pro_id=$product_id&sub_cat_id=$sub_cat_id'>
                                  <img class='default-img' src='files/$img_path/$pro_main_pic' />
                              </a>
                          </div>
                          <div class=' product-action-1'> 
                              <a href='$pro_cart_path?pro_id=$product_id&sub_cat_id=$sub_cat_id' aria-label='Add To Cart' class='action-btn'><i class='fi-rs-add'></i></a>
                              <a href='#' aria-label='$des' class='action-btn action-btn-2'><i class='fi-rs-info font-md'></i> </a>
                          </div>                          
                      </div>
                       <div class='product-content-wrap'>
                             <div class='product-category'>
                                 <a href='$pro_cart_path?pro_id=$product_id&sub_cat_id=$sub_cat_id'>$sub_cat_name</a>
                             </div>
                             <h2><a href='$pro_cart_path?pro_id=$product_id&sub_cat_id=$sub_cat_id'>$pro_name</a></h2>
                             <div class='product-rate-cover'>
                                    <div class='product-rate d-inline-block'>
                                        <div class='product-rating' style='width:$overall_rating_per%'></div>
                                    </div>
                                    <span class='font-small ml-5 text-muted'>($overall_rating)</span>
                             </div>
                             <div class='product-price mt-10'>
                                 <span>Rs. $price_after_discount </span>
                                 <span class='old-price'>Rs. $first_price</span>
                             </div>
                            <a href='$pro_cart_path?pro_id=$product_id&sub_cat_id=$sub_cat_id' class='btn w-100 hover-up'><i class='fi-rs-shopping-cart mr-5'></i>Add To Cart</a>
                       </div>
                   </div>
                    ";
                }
            }
        }
        return $str;
    }


    function pages()
    {
        $str = "";
        $str .= "
           <option value='/index.php'>Index</option>
           <option value='/all-flowers.php'>Flowers</option>
           <option value='/all-anniversary.php'>Anniversary</option>
           <option value='/all-birthday.php'>Birthday</option>
           <option value='/all-plants.php'>Plants</option>
           <option value='/all-cake.php'>Cakes</option>
           <option value='/all-chocolates.php'>Chocolates</option>
           <option value='/all-choco-hamper.php'>Choco-Hamper</option>
           <option value='/all-occassions.php'>Occassions</option>
           <option value='/all-decors.php'>Decors</option>
           <option value='/cart.php'>Cart</option>
           <option value='/user_account.php'>User Account</option>
           <option value='/blog.php'>Blogs</option>
         ";
        return $str;
    }


    function websiteUrl()
    {
        if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
            $url = "https://";
        } else {
            $url = "http://";
        }
        $url .= $_SERVER['HTTP_HOST'];
        return $url;
    }

    function get_og_image_subcategory($sub_cat_id)
    {
        $og_img = "";
        $og_img_url = "";

        $get_banner = fetch_data('shop_banner', '*', "sub_cat_id = '$sub_cat_id'");
        if ($get_banner['row'] != 0) {
            $get_banner_data = $get_banner['data'];
            $og_img = $get_banner_data[0]['banner'];
            $og_img_url =  "/files/banner/$og_img";
        }
        return $og_img_url;
    }
    function get_og_image_product($sub_cat_id, $pro_id)
    {
        $og_img = "";
        $og_img_url = "";

        $get_data = fetch_data('sub_category', "*", "sub_cat_id = '$sub_cat_id'");
        if ($get_data['row'] != 0) {
            $get_data_f = $get_data['data'];
            $get_nav_id = $get_data_f[0]['nav_id'];
            $table_name = return_table_name($get_nav_id);
            $get_pro_data = fetch_data($table_name, '*', "product_id = '$pro_id'");
            if ($get_pro_data['row'] != 0) {
                $get_pro_data_f = $get_pro_data['data'];
                $img_path = product_img_path($get_nav_id);
                $og_img = $get_pro_data_f[0]['main_pic'];
                $og_img_url = "/files/$img_path/$og_img";
            }
        }
        return $og_img_url;
    }


    function get_og_image_blog($blog_id)
    {
        $og_img = "";
        $og_img_url = "";

        $get_data = fetch_data('blogs', '*', "col_id= '$blog_id'");
        if ($get_data['row'] != 0) {
            $get_data_f = $get_data['data'];
            $og_img =  $get_data_f[0]['main_pic'];
            $og_img_url = "/files/blog/$og_img";
        }

        return $og_img_url;
    }

    function get_flavour($pro_id)
    {

        $get_pro_data = fetch_data('cakes', "*", "product_id = '$pro_id'");
        $get_pro_data_f = $get_pro_data['data'];
        $pro_flavour  = json_decode($get_pro_data_f[0]['flavour']);

        $str = "";
        if (!is_null($pro_flavour)) {

            $str .= " 
            <div class='cart-location'>
            <label for='location-select'><span class='material-symbols-outlined'>
                    cake
                </span></label>
            <select name='flavour' class='enter-text border' style='width:260px'>
            <option value=''>Select flavour</option>
            ";
            for ($i = 0; $i < count($pro_flavour); $i++) {
                $str .= "<option value='$pro_flavour[$i]'>$pro_flavour[$i]</option>";
            }
            $str .= "
            </select>
            </div>";
        }


        return $str;
    }


    $helper_flavour_arr = ['CHOCOLATE TRUFFLE', 'BLACK FOREST', 'VANILLA', 'PINEAPPLE', 'RED VELVET', 'BUTTERSCOTCH', 'FRESH FRUITS'];


    function get_table_name_using_pro_id($pro_id)
    {
        $arr = ['products', 'jewellery',  'rudraksha',  'yantra_mala'];
        foreach ($arr as $table) {
            $row = get_num_row($table, "product_id = '$pro_id'");
            if ($row != 0) {
                return $table;
                break;
            }
        }
    }



    // function get_stock($pro_id, $nav_id)
    // {
    //     $table = return_table_name($nav_id);
    //     $get_data = fetch_data($table, '*', "product_id = '$pro_id'");
    //     $get_data_f = $get_data['data'][0];

    //     return $get_data_f['stock'];

    // }



    function update_stock($product_id, $quantity, $type)
    {
        $get_table_name = get_table_name_using_pro_id($product_id);
        $pro_data = fetch_data($get_table_name, '*', "product_id = '$product_id'");
        $pro_data_f = $pro_data['data'][0];
        $stock = $pro_data_f['stock'];

        if ($type == 'minus') {
            $new_stock = $stock - $quantity;
        } elseif ($type == 'plus') {
            $new_stock = $stock + $quantity;
        }


        $update_stock =  "`stock`='$new_stock'";
        $status = update_data($get_table_name, $update_stock, "product_id = '$product_id'");
        if ($status === true) {
            return true;
        } else {
            return false;
        }
    }










    function SizeSystems()
    {
        global $conection;
        $get_data = fetch_data('size_system', '*', "1=1");
        $get_f = $get_data['data'];
        $get_r = $get_data['row'];
        $str = "";
        for ($i = 0; $i < $get_r; $i++) {
            $size_system_id = $get_f[$i]['size_system_id'];
            $size_system_name = $get_f[$i]['size_system_name'];
            $str .= "<option value='$size_system_id'>$size_system_name</option> ";
        }

        return $str;
    }



    function Sell_with_product_image($category, $table, $sell_with_product_id)
    {
        if ($table == 'ring') {
            $get_data = fetch_data($table, "*", "`ring_id`='$sell_with_product_id'");
            $image_target = "files/" . $category . "/" . $table . "/" . $get_data['data'][0]['ring_image'];
        } else if ($table == 'bracelet') {
            $get_data = fetch_data($table, "*", "`bracelet_id`='$sell_with_product_id'");
            $image_target = "files/" . $category . "/" . $table . "/" . $get_data['data'][0]['bracelet_image'];
        } else if ($table == 'pendant') {
            $get_data = fetch_data($table, "*", "`pendant_id`='$sell_with_product_id'");
            $image_target = "files/" . $category . "/" . $table . "/" . $get_data['data'][0]['pendant_image'];
        }

        return $image_target;
    }


    function sell_with_category_product_details($table, $sell_with_product_id)
    {
        if ($table == 'ring') {
            $get_data = fetch_data($table, "*", "`ring_id`='$sell_with_product_id'");
        } else if ($table == 'bracelet') {
            $get_data = fetch_data($table, "*", "`bracelet_id`='$sell_with_product_id'");
        } else if ($table == 'pendant') {
            $get_data = fetch_data($table, "*", "`pendant_id`='$sell_with_product_id'");
        }

        return $get_data;
    }


    function return_table_name_with_sub_id($sub_cat_id)
    {
        $get_sub_cat_data = fetch_data('sub_category', '*', "sub_cat_id='$sub_cat_id'");
        $get_sub_cat_f = $get_sub_cat_data['data'];
        $nav_id = $get_sub_cat_f[0]['nav_id'];
        $table = return_table_name($nav_id);
        return $table;
    }




    function out_of_stock_products()
    {
        $out_of_stock = 0;
        $low_stock = 0;
        $nav_id_data = fetch_data('navigation', '*', "1 order by nav_id asc");
        foreach ($nav_id_data['data'] as $nav_id_arr) {
            $nav_id = $nav_id_arr['nav_id'];
            $table = return_table_name($nav_id);
            $get_data = fetch_data($table, '*', "1 order by col_id desc");
            foreach ($get_data['data'] as $pro_data) {
                $pro_stock = $pro_data['stock'];
                if ($pro_stock <= 0) {
                    $out_of_stock++;
                } elseif ($pro_stock <= 5 && $pro_stock > 0) {
                    $low_stock++;
                }
            }
        }
        return array("outofstock" => $out_of_stock, "lowstock" => $low_stock);
    }



    // function get_nav_id($sub_cat_id)
    // {
    //     $get_sub_cat_data = fetch_data('sub_category', '*', "sub_cat_id = '$sub_cat_id'");
    //     $get_sub_cat_data_f  = $get_sub_cat_data['data'];
    //     $nav_id = $get_sub_cat_data_f[0]['nav_id'];
    // }


    function get_nav_Id($sub_cat_id)
    {
        $get_data =  fetch_data('sub_category', '*', "sub_cat_id = '$sub_cat_id'");
        $get_f = $get_data['data'];
        if ($get_data['row'] != 0) {
            $nav_id = $get_f[0]['nav_id'];
        } else {
            $nav_Id = "Not Found";
        }
        return $nav_id;
    }



    function validShipRocketToken()
    {
        date_default_timezone_set('Asia/Kolkata');
        $token_data = fetch_data('shiprockettoken', '*', "1");
        $token_data_f = $token_data['data'];


        $added_on = strtotime($token_data_f[0]['added_on']);
        $current_time = strtotime(date('Y-m-d h:i:s'));
        $diff_time = $current_time - $added_on;
        if ($diff_time > 86400) {
            $token = generateShipRocketToken();
        } else {
            $token = $token_data_f[0]['token'];
        }
        return $token;
    }

    function generateShipRocketToken()
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://apiv2.shiprocket.in/v1/external/auth/login',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{
            "email": "varsha415jd@gmail.com",
            "password": "egipeoloxcljrucg"
        }',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $SR_login_response_out = json_decode($response);
        $token = $SR_login_response_out->{'token'};
        $added_on = date('Y-m-d h:i:s');
        $updatable_fields = "
        `token`='$token',
        `added_on`='$added_on'
        ";

        update_data('shiprockettoken', $updatable_fields, " `col_id`= '1'");
        return $token;
    }


    function  placeShipRocketOrder($token, $order_id, $length, $breath, $height, $weight)
    {
        $order_data = fetch_data('product_orders', "*", "raz_order_id='$order_id'");
        $order_data_r = $order_data['row'];
        $order_data_f = $order_data['data'];
        $order_date = '';
        $user_id = '';
        $total_amount = 0;
        if ($order_data_r != 0) {

            $html = '';
            for ($i = 0; $i < $order_data_r; $i++) {
                $order_date = $order_data_f[$i]['date'];
                $user_id = $order_data_f[$i]['user_id'];
                $product_id = $order_data_f[$i]['product_id'];
                $table = get_table_name_using_pro_id($product_id);
                $product_name = product_name($table, $product_id);
                $qty = $order_data_f[$i]['quantity'];
                $selling_price = $order_data_f[$i]['amount'];
                $total_amount += $selling_price;


                if ($i == ($order_data_r - 1)) {
                    $html .= '{
                        "name": "' . $product_name . '",
                        "sku": "' . $product_id . '",
                        "units": ' . $qty . ',
                        "selling_price": "' . $selling_price . '",
                        "discount": "",
                        "tax": "",
                        "hsn": ""
                      }';
                } else {
                    $html .= '{
                        "name": "' . $product_name . '",
                        "sku": "' . $product_id . '",
                        "units": ' . $qty . ',
                        "selling_price": "' . $selling_price . '",
                        "discount": "",
                        "tax": "",
                        "hsn": ""
                      },';
                }
            }
        }



        $user_data = fetch_data('users', '*', "user_id = '$user_id'");
        $user_data_r = $user_data['row'];
        $user_data_f = $user_data['data'];

        $user_name  = '';
        $user_email = '';
        $user_phone = '';

        if ($user_data_r != 0) {
            for ($i = 0; $i < $user_data_r; $i++) {
                $user_name = $user_data_f[$i]['name'];
                $user_email = $user_data_f[$i]['email'];
                $user_phone = $user_data_f[$i]['phone'];
            }
        }

        $shipping_details = fetch_data('user_shipping_add', '*', "user_id = '$user_id'");
        $shipping_details_r = $shipping_details['row'];
        $shipping_details_f = $shipping_details['data'];
        $dl_address = '';
        $pincode = '';
        $dl_city = '';
        if ($shipping_details_r != 0) {
            for ($i = 0; $i < $shipping_details_r; $i++) {
                $dl_address = $shipping_details_f[$i]['dl_address'];
                $pincode = $shipping_details_f[$i]['pincode'];
                $dl_city = $shipping_details_f[$i]['dl_city'];
            }
        }




        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://apiv2.shiprocket.in/v1/external/orders/create/adhoc',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{
            "order_id": "' . $order_id . '",
            "order_date": "' . $order_date . '",
            "pickup_location": "Khatri g",
            "channel_id": "",
            "comment": "Reseller: Love stone Fashion",
            "billing_customer_name": "' . $user_name . '",
            "billing_last_name": " ",
            "billing_address": "' . $dl_address . '",
            "billing_address_2": "' . $dl_address . '",
            "billing_city": "' . $dl_city . '",
            "billing_pincode": "' . $pincode . '",
            "billing_state": "UP",
            "billing_country": "India",
            "billing_email": "' . $user_email . '",
            "billing_phone": "' . $user_phone . '",
            "shipping_is_billing": true,
            "shipping_customer_name": "",
            "shipping_last_name": "",
            "shipping_address": "",
            "shipping_address_2": "",
            "shipping_city": "",
            "shipping_pincode": "",
            "shipping_country": "",
            "shipping_state": "",
            "shipping_email": "",
            "shipping_phone": "",
            "order_items": [
                ' . $html . '
            ],
            "payment_method": "Prepaid",
            "shipping_charges": 0,
            "giftwrap_charges": 0,
            "transaction_charges": 0,
            "total_discount": 0,
            "sub_total": "' . $total_amount . '",
            "length": "' . $length . '",
            "breadth": "' . $breath . '",
            "height": "' . $height . '",
            "weight": "' . $weight . '"
            }',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                "Authorization: Bearer $token"
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        $SR_place_response_out = json_decode($response);
        $ship_order_id = $SR_place_response_out->{'order_id'};
        $shipment_id = $SR_place_response_out->{'shipment_id'};
        $status = $SR_place_response_out->{'status'};
        $status_code = $SR_place_response_out->{'status_code'};
        $onboarding_completed_now = $SR_place_response_out->{'onboarding_completed_now'};
        $awb_code = $SR_place_response_out->{'awb_code'};
        $insertable_col = "`ship_order_id`, `shipment_id`, `status`, `status_code`, `onboarding_completed_now`, `awb_code`";
        $insertable_values = "'$ship_order_id','$shipment_id','$status','$status_code','$onboarding_completed_now','$awb_code'";

        $shiprocketdata = fetch_data('shiprocketorderdetails', '*', "ship_order_id='$ship_order_id'");
        $shiprocketdata_r = $shiprocketdata['row'];
        if ($shiprocketdata_r == 0) {
            insert('shiprocketorderdetails', $insertable_col, $insertable_values);
        }
    }



    function orderTrackShipRocket($token)
    {

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://apiv2.shiprocket.in/v1/external/courier/track/shipment/16104408',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                "Authorization: Bearer $token"
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        echo $response;
    }



    function generateOtpForUser($email) {
    $otp = rand(100000, 999999);
    $otp_created_at = date('Y-m-d H:i:s');
    update('users', "otp='$otp', otp_created_at='$otp_created_at'", "email='$email'");
    mail($email, "Your OTP", "Your OTP is: $otp");
}
function decryptAPIJSON(string $encrypted_b64, string $key_hex): ?array {
    $key = hex2bin($key_hex);

    $combined = base64_decode($encrypted_b64);
    if (!$combined || strlen($combined) < 12 + 16) return null;

    $iv_length = 12; // GCM standard
    $tag_length = 16;

    $iv = substr($combined, 0, $iv_length);
    $tag = substr($combined, -$tag_length);
    $ciphertext = substr($combined, $iv_length, -$tag_length);

    $plaintext = openssl_decrypt(
        $ciphertext,
        'aes-256-gcm',
        $key,
        OPENSSL_RAW_DATA,
        $iv,
        $tag
    );

    if ($plaintext === false) return null;

    return json_decode($plaintext, true);
}

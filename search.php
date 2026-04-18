<?php
require('php_helper.php');
// ------------------ Fetching all keywords data -----------------
// $get_all_search_keys = mysqli_query($conn, "SELECT * FROM `search_keywords` ");
// $r = mysqli_num_rows($get_all_search_keys);

$get_all_search_keys  = fetch_data('search_keywords', "*", "1");
$r = $get_all_search_keys['row'];

// --------------- storing keyword in array ----------------
$key_word_arr = array();


foreach ($get_all_search_keys['data'] as $search_keywords) {
    $keys = $search_keywords['search_keys'];
    $keys_json = json_decode($keys, true);
    $keys_arr = explode(',', $keys_json[0]);

    $search_key_col = $search_keywords['col_id'];
    $search_key_table = $search_keywords['table_name'];

    for ($i = 0; $i < count($keys_arr); $i++) {
        array_push($key_word_arr, array($search_key_col, $search_key_table,  trim($keys_arr[$i])));
    }
}

if (isset($_POST['isset_search'])) {
    $tobe_compare  = $_POST['isset_search'];

    // getting length of string 
    $str_length = strlen(trim($tobe_compare));

    //  ------------------- storing category table and id into array -----------------
    $matching_arr = array();

    for ($i = 0; $i < count($key_word_arr); $i++) {
        $k_arr = $key_word_arr[$i];
        $col_id =  $k_arr[0];
        $table = $k_arr[1];
        $key_word = $k_arr[2];

        $status = substr_compare($key_word, $tobe_compare, 0, $str_length, TRUE);

        //  substr_compare return 0 if strings are equal

        if ($status == 0) {
            $matching_arr[$col_id] =  $table;
        }
    }
    // storing ids into array 
    $col_ids_arr = array_keys($matching_arr);


    if (count($col_ids_arr) != 0) {
        // storing search data into array
        $search_data_arr = array();
        for ($i = 0; $i < count($col_ids_arr); $i++) {
            $get_id = $col_ids_arr[$i];
            $get_table_name = $matching_arr[$get_id];

            $get_searched_data = fetch_data('search_keywords', '*', "col_id = '$get_id' and table_name = '$get_table_name'");
            if ($get_searched_data['row'] != 0) {
                $get_searched_data_f = $get_searched_data['data'];
                $get_product_id = $get_searched_data_f[0]['product_id'];
                $get_product_data = fetch_data('brands', "*", "BrandCode = '$get_product_id'");
                if ($get_product_data['row'] != 0) {
                    $get_product_data_f = $get_product_data['data'];
                    $product_name = $get_product_data_f[0]['BrandName'];
                    
                    echo  $create_link = "<li><a href = 'card.php?brand=$get_product_id'>$product_name</a></li>";
                    }
                
            }
        }
    } else {
        echo "0 search result";
    }
}

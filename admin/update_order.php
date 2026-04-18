<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
include '../connection.php'; // database connection

if (!empty($_POST['order'])) {
    $order = $_POST['order']; // array of product IDs in new order
    $position = 1;
    foreach ($order as $id) {
        $query = "UPDATE brands SET sort_order = $position WHERE id = $id";
        mysqli_query($conn, $query);
        $position++;
    }
    echo "success";
}
?>

<?php
require('../mpdf/autoload.php');
ob_start();
require('../php_helper.php');
$order_id = $_GET['order_id'];
$get_pro_data = fetch_data('product_orders', '*', "raz_order_id= '$order_id'");
$get_pro_data_f = $get_pro_data['data'];

$msg = $get_pro_data_f[0]['msg'];


?>

<html>

<head>
    <link rel="stylesheet" href="download_order_invoice.css" />
</head>

<body>
    <section class="invoice_box">
        <table style="width:100%">
            <tr>
                <th>Message</th>
            </tr>
            <tr>
                <td style="text-align:justify;padding:20px">
                    <?php echo $msg ?>
                </td>
            </tr>

        </table>

    </section>
</body>

</html>

<?php
$html = ob_get_contents();
ob_end_clean();

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'margin_top' => 35,
    'margin_left' => 0,
    'margin_right' => 0,
    'margin_bottom' => 30,
    'margin_header' => 0,
    'margin_footer' => 0,
    'default_font' => 'dejavusanscondensed'
]);
$mpdf->DefHTMLHeaderByName('header1', "<img src='header.jpg' style='margin:0'>");
$mpdf->DefHTMLFooterByName('footer1', "<img src='footer.jpg' style='margin:0'>");
$mpdf->SetHTMLHeaderByName('header1');
$mpdf->SetHTMLFooterByName('footer1');
$mpdf->WriteHTML($html);
$file =  time() . '.pdf';
$mpdf->Output($file, 'I');


?>
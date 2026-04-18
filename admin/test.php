<?php
require('../mpdf/autoload.php');
ob_start();
require('../php_helper.php');

?>
 
<html>

<head>
    <link rel="stylesheet" href="">
</head>

<body>
    
  <h1>Hello</h1>
   
</body>

</html>

<?php
$html = ob_get_contents();
ob_end_clean();
$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'margin_top' => 0,
    'margin_left' => 0,
    'margin_right' => 0,
    'margin_bottom' => 0,
    'default_font' => 'dejavusanscondensed'
]);



$mpdf->WriteHTML($html);
$file =  time() . '.pdf';
$mpdf->Output($file, 'I');
?>